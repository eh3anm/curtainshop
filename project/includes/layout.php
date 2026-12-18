<?php
declare(strict_types=1);

function render_page_start(string $title, string $active): void
{
    $nav = [
        ['href' => 'index.html',   'key' => 'home',     'icon' => 'bi-house-door-fill',   'label' => 'صفحه اصلی'],
        ['href' => 'person.php',   'key' => 'person',   'icon' => 'bi-people-fill',       'label' => 'اشخاص'],
        ['href' => 'employee.php', 'key' => 'employee', 'icon' => 'bi-person-badge-fill', 'label' => 'کارمندان'],
        ['href' => 'customer.php', 'key' => 'customer', 'icon' => 'bi-person-heart',      'label' => 'مشتریان'],
        ['href' => 'curtain.php',  'key' => 'curtain',  'icon' => 'bi-grid-1x2-fill',     'label' => 'پرده‌ها'],
        ['href' => 'peyment.php',  'key' => 'peyment',  'icon' => 'bi-credit-card-fill',  'label' => 'پرداخت‌ها'],
        ['href' => 'order.php',    'key' => 'order',    'icon' => 'bi-bag-check-fill',    'label' => 'سفارش‌ها'],
    ];
    ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($title); ?> | پرده‌سرا</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand text-decoration-none" href="index.html">
      <div class="brand-icon"><i class="bi bi-grid-1x2-fill"></i></div>
      <div>
        <div class="brand-title">پرده‌سرا</div>
        <div class="brand-sub">Curtain Shop Admin</div>
      </div>
    </a>
    <nav class="nav-list">
      <?php foreach ($nav as $item): ?>
        <a class="nav-link-item <?php echo $active === $item['key'] ? 'active' : ''; ?>" href="<?php echo e($item['href']); ?>">
          <i class="bi <?php echo e($item['icon']); ?>"></i>
          <span><?php echo e($item['label']); ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">PHP 8 &bull; MySQL Stored Procedures</div>
  </aside>
  <main class="main-content">
<?php
}

function render_flash(string $message, string $status): void
{
    if ($message === '') {
        return;
    }
    $cls = $status === 'success' ? 'alert-success' : 'alert-danger';
    $icon = $status === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    echo '<div class="alert ' . $cls . ' alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">';
    echo '<i class="bi ' . $icon . '"></i>';
    echo '<span>' . e($message) . '</span>';
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
}

function render_page_end(): void
{
    ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
<?php
}
