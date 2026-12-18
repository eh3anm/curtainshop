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
            if ($action === 'add_curtain') {
                $id = (int) ($_POST['id'] ?? 0);
                $type = trim((string) ($_POST['Type'] ?? ''));
                $color = trim((string) ($_POST['Color'] ?? ''));
                $material = trim((string) ($_POST['Material'] ?? ''));
                $dimensions = trim((string) ($_POST['Dimensions'] ?? ''));
                $price = (int) ($_POST['Price'] ?? 0);

                $stmt = $conn->prepare('CALL AddCurtain(?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('issssi', $id, $type, $color, $material, $dimensions, $price);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'پرده جدید با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_curtain') {
                $id = (int) ($_POST['id'] ?? 0);
                $type = trim((string) ($_POST['Type'] ?? ''));
                $color = trim((string) ($_POST['Color'] ?? ''));
                $material = trim((string) ($_POST['Material'] ?? ''));
                $dimensions = trim((string) ($_POST['Dimensions'] ?? ''));
                $price = (int) ($_POST['Price'] ?? 0);

                $stmt = $conn->prepare('CALL EditCurtain(?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('issssi', $id, $type, $color, $material, $dimensions, $price);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات پرده با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_curtain') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL DeleteCurtain(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'پرده با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$curtains = fetch_proc($conn, 'CALL GetCurtains()');
$conn->close();

render_page_start('مدیریت پرده‌ها', 'curtain');
?>
<div class="page-header">
  <div>
    <h1>کاتالوگ و مدیریت پرده‌ها</h1>
    <p>ثبت مدل، رنگ‌بندی، جنس پارچه، ابعاد و قیمت انواع پرده</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن پرده جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_curtain">
    <div class="row g-3">
      <div class="col-md-2">
        <label for="id" class="form-label">کد پرده</label>
        <input type="number" class="form-control" id="id" name="id" required>
      </div>
      <div class="col-md-3">
        <label for="Type" class="form-label">نوع / مدل</label>
        <input type="text" class="form-control" id="Type" name="Type" placeholder="مخمل / حریر / زبرا" required>
      </div>
      <div class="col-md-2">
        <label for="Color" class="form-label">رنگ</label>
        <input type="text" class="form-control" id="Color" name="Color" required>
      </div>
      <div class="col-md-2">
        <label for="Material" class="form-label">جنس پارچه</label>
        <input type="text" class="form-control" id="Material" name="Material" required>
      </div>
      <div class="col-md-3">
        <label for="Dimensions" class="form-label">ابعاد</label>
        <input type="text" class="form-control" id="Dimensions" name="Dimensions" placeholder="300x280 سانتی‌متر" required>
      </div>
      <div class="col-md-3">
        <label for="Price" class="form-label">قیمت (تومان)</label>
        <input type="number" min="0" class="form-control" id="Price" name="Price" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-1"></i> ثبت پرده</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست پرده‌ها (<?php echo count($curtains); ?>)</h2>
    <input id="curtainSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در پرده‌ها..." oninput="filterTable('curtainSearch','curtainTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="curtainTable">
      <thead>
        <tr>
          <th>کد</th>
          <th>نوع / مدل</th>
          <th>رنگ</th>
          <th>جنس پارچه</th>
          <th>ابعاد</th>
          <th>قیمت</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($curtains) > 0): ?>
        <?php foreach ($curtains as $cur): ?>
          <tr>
            <td class="fw-semibold"><?php echo e($cur['CurtainID']); ?></td>
            <td class="fw-semibold"><?php echo e($cur['Type']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($cur['Color']); ?></span></td>
            <td><?php echo e($cur['Material']); ?></td>
            <td><?php echo e($cur['Dimensions']); ?></td>
            <td class="fw-bold"><?php echo number_format((float) $cur['Price']); ?> تومان</td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($cur, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="bi bi-pencil-fill"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_curtain">
                <input type="hidden" name="id" value="<?php echo e($cur['CurtainID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این پرده مطمئن هستید؟')">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-muted py-4">هیچ پرده‌ای ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش مشخصات پرده</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_curtain">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نوع / مدل</label><input type="text" class="form-control" id="edit-Type" name="Type" required></div>
    <div class="mb-2"><label class="form-label">رنگ</label><input type="text" class="form-control" id="edit-Color" name="Color" required></div>
    <div class="mb-2"><label class="form-label">جنس پارچه</label><input type="text" class="form-control" id="edit-Material" name="Material" required></div>
    <div class="mb-2"><label class="form-label">ابعاد</label><input type="text" class="form-control" id="edit-Dimensions" name="Dimensions" required></div>
    <div class="mb-3"><label class="form-label">قیمت (تومان)</label><input type="number" min="0" class="form-control" id="edit-Price" name="Price" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(c) {
  document.getElementById('edit-id').value = c.CurtainID ?? '';
  document.getElementById('edit-Type').value = c.Type || '';
  document.getElementById('edit-Color').value = c.Color || '';
  document.getElementById('edit-Material').value = c.Material || '';
  document.getElementById('edit-Dimensions').value = c.Dimensions || '';
  document.getElementById('edit-Price').value = c.Price ?? 0;
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
