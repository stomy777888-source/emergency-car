<?php
$path   = trim(uri_string(), '/');
$onForm = $path === 'form';
$onBoard = ! $onForm;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title ?? 'لوحة الأسطول') ?> | أسطول الإسعاف</title>
<link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<a class="skip" href="#main">انتقل إلى المحتوى</a>

<header class="topbar">
  <div class="topbar__inner">
    <a class="brand" href="<?= site_url('test') ?>">
      <span class="brand__mark" aria-hidden="true"></span>
      أسطول الإسعاف
    </a>
    <nav class="nav" aria-label="التنقل الرئيسي">
      <a href="<?= site_url('test') ?>" <?= $onBoard ? 'aria-current="page"' : '' ?>>لوحة الأسطول</a>
    </nav>
    <?php if (! $onForm): ?>
      <a class="btn btn--small" href="<?= site_url('form') ?>">تسجيل مركبة</a>
    <?php endif; ?>
  </div>
</header>

<main id="main" class="page<?= $onForm ? ' page--narrow' : '' ?>">
  <?php if (session()->getFlashdata('success')): ?>
    <div class="banner banner--ok" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="banner banner--error" role="alert">لم يُحفظ شيء. صحّح الحقول المشار إليها ثم أعد المحاولة.</div>
  <?php endif; ?>

  <?= $this->renderSection('content') ?>
</main>

</body>
</html>
