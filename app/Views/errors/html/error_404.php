<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>الصفحة غير موجودة | أسطول الإسعاف</title>
<link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<main class="page page--narrow">
  <section class="board board--empty">
    <h1 class="error-title">الصفحة غير موجودة</h1>
    <p>قد يكون الرابط غير صحيح، أو أن المركبة حُذفت.</p>
    <a class="btn" href="<?= site_url('vehicles') ?>">العودة إلى لوحة الأسطول</a>
    <?php if (ENVIRONMENT !== 'production'): ?>
      <p class="error-detail" dir="auto"><?= esc($message) ?></p>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
