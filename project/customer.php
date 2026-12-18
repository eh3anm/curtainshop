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
            if ($action === 'add_customer') {
                $id = (int) ($_POST['id'] ?? 0);
                $address = trim((string) ($_POST['Address'] ?? ''));
                $joinDate = trim((string) ($_POST['JoinDate'] ?? ''));

                $stmt = $conn->prepare('CALL add_customer(?, ?, ?)');
                $stmt->bind_param('iss', $id, $address, $joinDate);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'مشتری با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_customer') {
                $id = (int) ($_POST['id'] ?? 0);
                $address = trim((string) ($_POST['Address'] ?? ''));
                $joinDate = trim((string) ($_POST['JoinDate'] ?? ''));

                $stmt = $conn->prepare('CALL edit_customer(?, ?, ?)');
                $stmt->bind_param('iss', $id, $address, $joinDate);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات مشتری با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_customer') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL delete_customer(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'مشتری با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$customers = fetch_proc($conn, 'CALL GetCustomerInfo()');
$persons = fetch_proc($conn, 'CALL GetPersonInfo()');
$conn->close();

render_page_start('مدیریت مشتریان', 'customer');
?>
<div class="page-header">
  <div>
    <h1>مدیریت مشتریان</h1>
    <p>ثبت نشانی نصب و تاریخ عضویت مشتریان پرده‌سرا</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن مشتری جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_customer">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="id" class="form-label">انتخاب شخص</label>
        <select class="form-select" id="id" name="id" required>
          <option value="">انتخاب کنید...</option>
          <?php foreach ($persons as $p): ?>
            <option value="<?php echo e($p['PersonID']); ?>"><?php echo e($p['PersonID'] . ' — ' . $p['FirstName'] . ' ' . $p['LastName']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-5">
        <label for="Address" class="form-label">آدرس</label>
        <input type="text" class="form-control" id="Address" name="Address" required>
      </div>
      <div class="col-md-3">
        <label for="JoinDate" class="form-label">تاریخ عضویت</label>
        <input type="date" class="form-control" id="JoinDate" name="JoinDate" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-1"></i> ثبت مشتری</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست مشتریان (<?php echo count($customers); ?>)</h2>
    <input id="cusSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در مشتریان..." oninput="filterTable('cusSearch','cusTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="cusTable">
      <thead>
        <tr>
          <th>شناسه</th>
          <th>نام و نام خانوادگی</th>
          <th>آدرس</th>
          <th>تاریخ عضویت</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($customers) > 0): ?>
        <?php foreach ($customers as $c): ?>
          <tr>
            <td class="fw-semibold"><?php echo e($c['CustomerID']); ?></td>
            <td class="fw-semibold"><?php echo e($c['FirstName'] . ' ' . $c['LastName']); ?></td>
            <td><?php echo e($c['Address']); ?></td>
            <td><?php echo e($c['JoinDate']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($c, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="bi bi-pencil-fill"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_customer">
                <input type="hidden" name="id" value="<?php echo e($c['CustomerID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این مشتری مطمئن هستید؟')">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center text-muted py-4">هیچ مشتری‌ای ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش اطلاعات مشتری</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_customer">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام مشتری</label><input type="text" class="form-control" id="edit-fullname" readonly></div>
    <div class="mb-2"><label class="form-label">آدرس</label><input type="text" class="form-control" id="edit-Address" name="Address" required></div>
    <div class="mb-3"><label class="form-label">تاریخ عضویت</label><input type="date" class="form-control" id="edit-JoinDate" name="JoinDate" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(c) {
  document.getElementById('edit-id').value = c.CustomerID ?? '';
  document.getElementById('edit-fullname').value = (c.FirstName || '') + ' ' + (c.LastName || '');
  document.getElementById('edit-Address').value = c.Address || '';
  document.getElementById('edit-JoinDate').value = c.JoinDate || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
