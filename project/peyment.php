<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/layout.php';

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        $message = 'توکن امنیتی فرم نامعتبر است.';
        $status = 'error';
    } else {
        $action = (string) $_POST['action'];
        try {
            if ($action === 'add_peyment') {
                $id = (int) ($_POST['id'] ?? 0);
                $type = trim((string) ($_POST['Type'] ?? ''));
                $amount = (int) ($_POST['Amount'] ?? 0);
                $desc = trim((string) ($_POST['Description'] ?? ''));

                $stmt = $conn->prepare('CALL AddPayment(?, ?, ?, ?)');
                $stmt->bind_param('isis', $id, $type, $amount, $desc);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'تراکنش پرداخت با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_peyment') {
                $id = (int) ($_POST['id'] ?? 0);
                $type = trim((string) ($_POST['Type'] ?? ''));
                $amount = (int) ($_POST['Amount'] ?? 0);
                $desc = trim((string) ($_POST['Description'] ?? ''));

                $stmt = $conn->prepare('CALL EditPayment(?, ?, ?, ?)');
                $stmt->bind_param('isis', $id, $type, $amount, $desc);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات پرداخت با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_peyment') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL DeletePayment(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'پرداخت با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$payments = fetch_proc($conn, 'CALL GetPeyments()');
$conn->close();

render_page_start('مدیریت پرداخت‌ها', 'peyment');
?>
<div class="page-header">
  <div>
    <h1>مدیریت پرداخت‌ها</h1>
    <p>ثبت و پیگیری تراکنش‌های مالی، روش پرداخت و توضیحات فاکتورها</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>ثبت پرداخت جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_peyment">
    <div class="row g-3">
      <div class="col-md-2">
        <label for="id" class="form-label">کد پرداخت</label>
        <input type="number" class="form-control" id="id" name="id" required>
      </div>
      <div class="col-md-3">
        <label for="Type" class="form-label">روش پرداخت</label>
        <select class="form-select" id="Type" name="Type" required>
          <option value="کارتخوان">کارتخوان</option>
          <option value="انتقال بانکی">انتقال بانکی</option>
          <option value="نقدی">نقدی</option>
          <option value="چک">چک</option>
        </select>
      </div>
      <div class="col-md-3">
        <label for="Amount" class="form-label">مبلغ (تومان)</label>
        <input type="number" min="0" class="form-control" id="Amount" name="Amount" required>
      </div>
      <div class="col-md-4">
        <label for="Description" class="form-label">توضیحات</label>
        <input type="text" class="form-control" id="Description" name="Description" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-1"></i> ثبت پرداخت</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست پرداخت‌ها (<?php echo count($payments); ?>)</h2>
    <input id="paySearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در پرداخت‌ها..." oninput="filterTable('paySearch','payTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="payTable">
      <thead>
        <tr>
          <th>کد پرداخت</th>
          <th>روش پرداخت</th>
          <th>مبلغ</th>
          <th>توضیحات</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($payments) > 0): ?>
        <?php foreach ($payments as $pay): ?>
          <tr>
            <td class="fw-semibold"><?php echo e($pay['PeymentID']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($pay['Type']); ?></span></td>
            <td class="fw-bold text-success"><?php echo number_format((float) $pay['Amount']); ?> تومان</td>
            <td><?php echo e($pay['Description']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($pay, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="bi bi-pencil-fill"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_peyment">
                <input type="hidden" name="id" value="<?php echo e($pay['PeymentID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این پرداخت مطمئن هستید؟')">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center text-muted py-4">هیچ پرداختی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش پرداخت</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_peyment">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">روش پرداخت</label><input type="text" class="form-control" id="edit-Type" name="Type" required></div>
    <div class="mb-2"><label class="form-label">مبلغ (تومان)</label><input type="number" min="0" class="form-control" id="edit-Amount" name="Amount" required></div>
    <div class="mb-3"><label class="form-label">توضیحات</label><input type="text" class="form-control" id="edit-Description" name="Description" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(p) {
  document.getElementById('edit-id').value = p.PeymentID ?? '';
  document.getElementById('edit-Type').value = p.Type || '';
  document.getElementById('edit-Amount').value = p.Amount ?? 0;
  document.getElementById('edit-Description').value = p.Description || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
