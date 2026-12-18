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
            if ($action === 'add_order') {
                $id = (int) ($_POST['id'] ?? 0);
                $customerId = (int) ($_POST['CustomerID'] ?? 0);
                $employeeId = (int) ($_POST['EmployeeID'] ?? 0);
                $paymentId = (int) ($_POST['PeymentID'] ?? 0);
                $orderDate = trim((string) ($_POST['OrderDate'] ?? ''));
                $orderStatus = trim((string) ($_POST['Status'] ?? ''));
                $selectedCurtains = array_map('intval', (array) ($_POST['curtains'] ?? []));
                $curtainsJson = json_encode(array_values($selectedCurtains), JSON_THROW_ON_ERROR);

                $stmt = $conn->prepare('CALL AddOrder(?, ?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('iiiisss', $id, $customerId, $employeeId, $paymentId, $orderDate, $orderStatus, $curtainsJson);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'سفارش جدید با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_order') {
                $id = (int) ($_POST['id'] ?? 0);
                $customerId = (int) ($_POST['CustomerID'] ?? 0);
                $employeeId = (int) ($_POST['EmployeeID'] ?? 0);
                $paymentId = (int) ($_POST['PeymentID'] ?? 0);
                $orderDate = trim((string) ($_POST['OrderDate'] ?? ''));
                $orderStatus = trim((string) ($_POST['Status'] ?? ''));
                $selectedCurtains = array_map('intval', (array) ($_POST['curtains'] ?? []));
                $curtainsJson = json_encode(array_values($selectedCurtains), JSON_THROW_ON_ERROR);

                $stmt = $conn->prepare('CALL EditOrder(?, ?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('iiiisss', $id, $customerId, $employeeId, $paymentId, $orderDate, $orderStatus, $curtainsJson);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات سفارش با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_order') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL DeleteOrder(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'سفارش با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$employees = fetch_proc($conn, 'CALL GetEmployees4()');
$customers = fetch_proc($conn, 'CALL GetCustomers4()');
$payments = fetch_proc($conn, 'CALL GetPeyments4()');
$curtains = fetch_proc($conn, 'CALL GetCurtains4()');
$orders = fetch_proc($conn, 'CALL GetOrders()');
$conn->close();

render_page_start('مدیریت سفارش‌ها', 'order');
?>
<div class="page-header">
  <div>
    <h1>مدیریت سفارش‌ها</h1>
    <p>ثبت سفارش‌های چندپرده با ارسال آرایه JSON به رویه ذخیره‌شده MySQL</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>ثبت سفارش جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_order">
    <div class="row g-3">
      <div class="col-md-2">
        <label for="id" class="form-label">کد سفارش</label>
        <input type="number" class="form-control" id="id" name="id" required>
      </div>
      <div class="col-md-3">
        <label for="CustomerID" class="form-label">مشتری</label>
        <select class="form-select" id="CustomerID" name="CustomerID" required>
          <option value="">انتخاب مشتری...</option>
          <?php foreach ($customers as $c): ?>
            <option value="<?php echo e($c['CustomerID']); ?>"><?php echo e('#' . $c['CustomerID'] . ' — ' . $c['Address']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label for="EmployeeID" class="form-label">کارمند</label>
        <select class="form-select" id="EmployeeID" name="EmployeeID" required>
          <option value="">انتخاب کارمند...</option>
          <?php foreach ($employees as $emp): ?>
            <option value="<?php echo e($emp['EmployeeID']); ?>"><?php echo e('#' . $emp['EmployeeID'] . ' — ' . $emp['Role']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label for="PeymentID" class="form-label">تراکنش پرداخت</label>
        <select class="form-select" id="PeymentID" name="PeymentID" required>
          <option value="">انتخاب پرداخت...</option>
          <?php foreach ($payments as $pay): ?>
            <option value="<?php echo e($pay['PeymentID']); ?>"><?php echo e('#' . $pay['PeymentID'] . ' — ' . $pay['Type'] . ' (' . number_format((float) $pay['Amount']) . ' ت)'); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label for="OrderDate" class="form-label">تاریخ سفارش</label>
        <input type="date" class="form-control" id="OrderDate" name="OrderDate" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
      <div class="col-md-3">
        <label for="Status" class="form-label">وضعیت</label>
        <select class="form-select" id="Status" name="Status" required>
          <option value="در انتظار">در انتظار</option>
          <option value="در حال دوخت">در حال دوخت</option>
          <option value="آماده ارسال">آماده ارسال</option>
          <option value="نصب شده">نصب شده</option>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label d-block">انتخاب پرده‌های سفارش</label>
        <div class="curtain-checks">
          <?php foreach ($curtains as $cur): ?>
            <label class="curtain-pill">
              <input type="checkbox" class="form-check-input m-0" name="curtains[]" value="<?php echo e($cur['CurtainID']); ?>">
              <span><?php echo e($cur['Type'] . ' - ' . $cur['Color']); ?> <small class="text-muted">(<?php echo number_format((float) $cur['Price']); ?> ت)</small></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-1"></i> ثبت سفارش</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست سفارش‌ها (<?php echo count($orders); ?>)</h2>
    <input id="ordSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در سفارش‌ها..." oninput="filterTable('ordSearch','ordTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="ordTable">
      <thead>
        <tr>
          <th>کد سفارش</th>
          <th>کد مشتری</th>
          <th>کد کارمند</th>
          <th>کد پرداخت</th>
          <th>تاریخ</th>
          <th>وضعیت</th>
          <th>پرده‌های انتخابی</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $ord): ?>
          <tr>
            <td class="fw-semibold">#<?php echo e($ord['OrderID']); ?></td>
            <td><?php echo e($ord['CustomerID']); ?></td>
            <td><?php echo e($ord['EmployeeID']); ?></td>
            <td><?php echo e($ord['PeymentID']); ?></td>
            <td><?php echo e($ord['OrderDate']); ?></td>
            <td><span class="badge text-bg-success"><?php echo e($ord['Status']); ?></span></td>
            <td><?php echo e($ord['Curtains'] ?: '—'); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($ord, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="bi bi-pencil-fill"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_order">
                <input type="hidden" name="id" value="<?php echo e($ord['OrderID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این سفارش مطمئن هستید؟')">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center text-muted py-4">هیچ سفارشی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش سفارش</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_order">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2">
      <label class="form-label">مشتری</label>
      <select class="form-select" id="edit-CustomerID" name="CustomerID" required>
        <?php foreach ($customers as $c): ?>
          <option value="<?php echo e($c['CustomerID']); ?>"><?php echo e('#' . $c['CustomerID'] . ' — ' . $c['Address']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label">کارمند</label>
      <select class="form-select" id="edit-EmployeeID" name="EmployeeID" required>
        <?php foreach ($employees as $emp): ?>
          <option value="<?php echo e($emp['EmployeeID']); ?>"><?php echo e('#' . $emp['EmployeeID'] . ' — ' . $emp['Role']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label">پرداخت</label>
      <select class="form-select" id="edit-PeymentID" name="PeymentID" required>
        <?php foreach ($payments as $pay): ?>
          <option value="<?php echo e($pay['PeymentID']); ?>"><?php echo e('#' . $pay['PeymentID'] . ' — ' . $pay['Type']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2"><label class="form-label">تاریخ</label><input type="date" class="form-control" id="edit-OrderDate" name="OrderDate" required></div>
    <div class="mb-2">
      <label class="form-label">وضعیت</label>
      <select class="form-select" id="edit-Status" name="Status" required>
        <option value="در انتظار">در انتظار</option>
        <option value="در حال دوخت">در حال دوخت</option>
        <option value="آماده ارسال">آماده ارسال</option>
        <option value="نصب شده">نصب شده</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label d-block">پرده‌ها</label>
      <div class="curtain-checks">
        <?php foreach ($curtains as $cur): ?>
          <label class="curtain-pill">
            <input type="checkbox" class="form-check-input m-0 edit-curtain" name="curtains[]" value="<?php echo e($cur['CurtainID']); ?>" data-label="<?php echo e($cur['Type'] . ' - ' . $cur['Color']); ?>">
            <span><?php echo e($cur['Type'] . ' - ' . $cur['Color']); ?></span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(order) {
  document.getElementById('edit-id').value = order.OrderID ?? '';
  document.getElementById('edit-CustomerID').value = order.CustomerID ?? '';
  document.getElementById('edit-EmployeeID').value = order.EmployeeID ?? '';
  document.getElementById('edit-PeymentID').value = order.PeymentID ?? '';
  document.getElementById('edit-OrderDate').value = order.OrderDate || '';
  document.getElementById('edit-Status').value = order.Status || 'در انتظار';
  const labels = String(order.Curtains || '').split(', ').map(s => s.trim()).filter(Boolean);
  document.querySelectorAll('.edit-curtain').forEach((cb) => {
    cb.checked = labels.includes(cb.dataset.label);
  });
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
