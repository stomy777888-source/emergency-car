<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'إدارة مركبات الإسعاف') ?></title>
<style>
  body { font-family:"Tahoma", Arial, sans-serif; background-color:#f6f9fb; margin:0; padding:0; }
  header { background-color:#1B3D4D; color:white; text-align:center; padding:20px 0; }
  header h1 { margin:0; font-size:26px; }
  nav { background:#224b5f; text-align:center; padding:10px 0; }
  nav a { color:#fff; text-decoration:none; margin:0 14px; font-size:15px; }
  nav a:hover { text-decoration:underline; }
  .container { max-width:600px; margin:30px auto; padding:25px; background:#fff; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); box-sizing:border-box; }
  .container.wide { max-width:900px; }
  label { display:block; margin-bottom:8px; font-weight:bold; }
  input, textarea, select { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px; font-size:15px; background:#fff; box-sizing:border-box; font-family:inherit; }
  textarea { height:80px; resize:vertical; }
  button, .btn { display:block; background-color:#1B3D4D; color:white; border:none; padding:12px 25px; border-radius:6px; font-size:16px; cursor:pointer; width:100%; text-align:center; text-decoration:none; box-sizing:border-box; }
  button:hover, .btn:hover { background-color:#224b5f; }
  .btn-secondary { background-color:#6b7c85; margin-top:12px; }
  .alert { max-width:600px; margin:20px auto; padding:12px 16px; border-radius:8px; box-sizing:border-box; }
  .alert.error { background:#ffe9e9; color:#8a1f1f; border:1px solid #f3c0c0; }
  .alert.success { background:#e9f9ef; color:#1e6b3a; border:1px solid #bfe7cc; }
  .alert ul { margin:6px 18px 0 0; padding:0; }
  table { width:100%; border-collapse:collapse; background:#fff; }
  th, td { padding:12px; border:1px solid #ccc; text-align:center; }
  th { background-color:#1B3D4D; color:white; }
  tr:nth-child(even) { background-color:#f1f5f8; }
  .badge { display:inline-block; padding:3px 10px; border-radius:12px; font-size:13px; background:#e9f9ef; color:#1e6b3a; }
  .badge.out { background:#ffe9e9; color:#8a1f1f; }
  .field { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
  .field .label { font-weight:bold; color:#333; }
  .field .value { width:75%; padding:8px 10px; background:#f0f0f0; border-radius:6px; color:#444; }
  .notes { list-style:none; margin:0 0 20px; padding:0; }
  .notes li { background:#f0f5f8; border-radius:6px; padding:10px 12px; margin-bottom:8px; }
  .notes small { display:block; color:#777; margin-top:4px; }
  .muted { color:#777; }
</style>
</head>
<body>

<header>
  <h1><?= esc($title ?? 'إدارة مركبات الإسعاف') ?></h1>
</header>

<nav>
  <a href="<?= site_url('test') ?>">جدول المركبات</a>
  <a href="<?= site_url('form') ?>">إضافة مركبة</a>
</nav>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert error">
    <strong>حدثت أخطاء:</strong>
    <ul>
      <?php foreach ((array) session()->getFlashdata('errors') as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<?= $this->renderSection('content') ?>

</body>
</html>
