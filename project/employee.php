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
            if ($action === 'add_employee') {
                $id = (int) ($_POST['id'] ?? 0);
                $role = trim((string) ($_POST['Role'] ?? ''));
                $salary = (int) ($_POST['Salary'] ?? 0);

                $stmt = $conn->prepare('CALL AddEmployee(?, ?, ?)');
                $stmt->bind_param('isi', $id, $role, $salary);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'کارمند با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_employee') {
                $id = (int) ($_POST['id'] ?? 0);
                $role = trim((string) ($_POST['Role'] ?? ''));
                $salary = (int) ($_POST['Salary'] ?? 0);

                $stmt = $conn->prepare('CALL EditEmployee(?, ?, ?)');
                $stmt->bind_param('isi', $id, $role, $salary);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات کارمند با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_employee') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL DeleteEmployee(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'کارمند با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$employees = fetch_proc($conn, 'CALL GetEmployees2()');
$persons = fetch_proc($conn, 'CALL GetPersons2()');
$conn->close();

render_page_start('مدیریت کارمندان', 'employee');
?>
<div class="page-header">
  <div>
    <h1>مدیریت کارمندان</h1>
    <p>تعیین نقش شغلی و حقوق پرسنل پرده‌سرا</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن کارمند جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_employee">
    <div class="row g-3">
      <div class="col-md-5">
        <label for="id" class="form-label">انتخاب شخص</label>
        <select class="form-select" id="id" name="id" required>
          <option value="">انتخاب کنید...</option>
          <?php foreach ($persons as $p): ?>
            <option value="<?php echo e($p['PersonID']); ?>"><?php echo e($p['PersonID'] . ' — ' . $p['FirstName'] . ' ' . $p['LastName']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label for="Role" class="form-label">نقش / سمت</label>
        <input type="text" class="form-control" id="Role" name="Role" placeholder="مثلاً طراح / نصاب" required>
      </div>
      <div class="col-md-3">
        <label for="Salary" class="form-label">حقوق (تومان)</label>
        <input type="number" min="0" class="form-control" id="Salary" name="Salary" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-1"></i> ثبت کارمند</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست کارمندان (<?php echo count($employees); ?>)</h2>
    <input id="empSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در کارمندان..." oninput="filterTable('empSearch','empTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="empTable">
      <thead>
        <tr>
          <th>شناسه</th>
          <th>نام و نام خانوادگی</th>
          <th>سمت</th>
          <th>حقوق</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($employees) > 0): ?>
        <?php foreach ($employees as $emp): ?>
          <tr>
            <td class="fw-semibold"><?php echo e($emp['EmployeeID']); ?></td>
            <td class="fw-semibold"><?php echo e($emp['FirstName'] . ' ' . $emp['LastName']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($emp['Role']); ?></span></td>
            <td class="fw-bold"><?php echo number_format((float) $emp['Salary']); ?> تومان</td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($emp, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="bi bi-pencil-fill"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_employee">
                <input type="hidden" name="id" value="<?php echo e($emp['EmployeeID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این کارمند مطمئن هستید؟')">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center text-muted py-4">هیچ کارمندی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش اطلاعات کارمند</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_employee">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام کارمند</label><input type="text" class="form-control" id="edit-fullname" readonly></div>
    <div class="mb-2"><label class="form-label">سمت</label><input type="text" class="form-control" id="edit-Role" name="Role" required></div>
    <div class="mb-3"><label class="form-label">حقوق (تومان)</label><input type="number" min="0" class="form-control" id="edit-Salary" name="Salary" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(emp) {
  document.getElementById('edit-id').value = emp.EmployeeID ?? '';
  document.getElementById('edit-fullname').value = (emp.FirstName || '') + ' ' + (emp.LastName || '');
  document.getElementById('edit-Role').value = emp.Role || '';
  document.getElementById('edit-Salary').value = emp.Salary ?? 0;
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
