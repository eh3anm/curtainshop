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
            if ($action === 'add_person') {
                $id = (int) ($_POST['id'] ?? 0);
                $first = trim((string) ($_POST['FirstName'] ?? ''));
                $last = trim((string) ($_POST['LastName'] ?? ''));
                $phone = trim((string) ($_POST['PhoneNumber'] ?? ''));
                $email = trim((string) ($_POST['Email'] ?? ''));

                $stmt = $conn->prepare('CALL add_person(?, ?, ?, ?, ?)');
                $stmt->bind_param('issss', $id, $first, $last, $phone, $email);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات شخص با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_person') {
                $id = (int) ($_POST['id'] ?? 0);
                $first = trim((string) ($_POST['FirstName'] ?? ''));
                $last = trim((string) ($_POST['LastName'] ?? ''));
                $phone = trim((string) ($_POST['PhoneNumber'] ?? ''));
                $email = trim((string) ($_POST['Email'] ?? ''));

                $stmt = $conn->prepare('CALL edit_person(?, ?, ?, ?, ?)');
                $stmt->bind_param('issss', $id, $first, $last, $phone, $email);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات شخص با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_person') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL delete_person(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'شخص با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$persons = fetch_proc($conn, 'CALL GetPersons()');
$conn->close();

render_page_start('مدیریت اشخاص', 'person');
?>
<div class="page-header">
  <div>
    <h1>مدیریت اشخاص</h1>
    <p>ثبت مشخصات پایه اشخاص جهت تخصیص به‌عنوان کارمند یا مشتری</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن شخص جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_person">
    <div class="row g-3">
      <div class="col-md-2">
        <label for="id" class="form-label">شناسه</label>
        <input type="number" class="form-control" id="id" name="id" required>
      </div>
      <div class="col-md-3">
        <label for="FirstName" class="form-label">نام</label>
        <input type="text" class="form-control" id="FirstName" name="FirstName" required>
      </div>
      <div class="col-md-3">
        <label for="LastName" class="form-label">نام خانوادگی</label>
        <input type="text" class="form-control" id="LastName" name="LastName" required>
      </div>
      <div class="col-md-2">
        <label for="PhoneNumber" class="form-label">شماره تماس</label>
        <input type="text" class="form-control" id="PhoneNumber" name="PhoneNumber" placeholder="0912..." required>
      </div>
      <div class="col-md-2">
        <label for="Email" class="form-label">ایمیل</label>
        <input type="email" class="form-control" id="Email" name="Email" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-1"></i> ثبت شخص</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست اشخاص (<?php echo count($persons); ?>)</h2>
    <input id="personSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در اشخاص..." oninput="filterTable('personSearch','personTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="personTable">
      <thead>
        <tr>
          <th>شناسه</th>
          <th>نام</th>
          <th>نام خانوادگی</th>
          <th>شماره تماس</th>
          <th>ایمیل</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($persons) > 0): ?>
        <?php foreach ($persons as $p): ?>
          <tr>
            <td class="fw-semibold"><?php echo e($p['PersonID']); ?></td>
            <td><?php echo e($p['FirstName']); ?></td>
            <td><?php echo e($p['LastName']); ?></td>
            <td dir="ltr" class="text-end"><?php echo e($p['PhoneNumber']); ?></td>
            <td dir="ltr" class="text-end text-muted"><?php echo e($p['Email']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($p, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="bi bi-pencil-fill"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_person">
                <input type="hidden" name="id" value="<?php echo e($p['PersonID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این شخص مطمئن هستید؟')">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center text-muted py-4">هیچ شخصی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش اطلاعات شخص</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_person">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام</label><input type="text" class="form-control" id="edit-FirstName" name="FirstName" required></div>
    <div class="mb-2"><label class="form-label">نام خانوادگی</label><input type="text" class="form-control" id="edit-LastName" name="LastName" required></div>
    <div class="mb-2"><label class="form-label">شماره تماس</label><input type="text" class="form-control" id="edit-PhoneNumber" name="PhoneNumber" required></div>
    <div class="mb-3"><label class="form-label">ایمیل</label><input type="email" class="form-control" id="edit-Email" name="Email" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(person) {
  document.getElementById('edit-id').value = person.PersonID ?? '';
  document.getElementById('edit-FirstName').value = person.FirstName || '';
  document.getElementById('edit-LastName').value = person.LastName || '';
  document.getElementById('edit-PhoneNumber').value = person.PhoneNumber || '';
  document.getElementById('edit-Email').value = person.Email || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
