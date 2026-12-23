<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
$base    = site_url('test');
$filter  = static fn (int $s) => $base . ($q !== '' || $s > 0 ? '?' . http_build_query(array_filter(['q' => $q, 'status' => $s])) : '');
$percent = $total > 0 ? (int) round($ready / $total * 100) : 0;
?>

<?php if ($total === 0): ?>
  <section class="board board--empty">
    <h2>لم تُسجَّل أي مركبة بعد</h2>
    <p>سجّل أول مركبة لتظهر هنا حالة الأسطول.</p>
    <a class="btn" href="<?= site_url('form') ?>">تسجيل مركبة</a>
  </section>
<?php else: ?>
  <section class="board" aria-labelledby="board-title">
    <div class="board__top">
      <div>
        <h1 class="board__title" id="board-title">جاهزية الأسطول</h1>
        <p class="board__figure">
          <strong><?= $ready ?></strong>
          <span>من <?= esc(ar_vehicles($total)) ?> داخل الخدمة</span>
        </p>
      </div>
      <p class="board__percent" aria-label="نسبة الجاهزية"><?= $percent ?>%</p>
    </div>

    <ul class="strip<?= $total > 12 ? ' strip--many' : '' ?>" style="--n: <?= (int) $total ?>" aria-label="حالة كل مركبة">
      <?php foreach ($fleet as $car): ?>
        <?php $isOut = (int) $car['status_id'] === $statusOut; ?>
        <li>
          <a href="<?= site_url('car_details/' . $car['id']) ?>"
             class="<?= $isOut ? 'is-out' : '' ?>"
             title="<?= esc($car['plate_no'] . ' — ' . $car['car_type'], 'attr') ?>"
             aria-label="<?= esc($car['plate_no'] . '، ' . $car['car_type'] . '، ' . ($isOut ? 'خارج الخدمة' : 'داخل الخدمة'), 'attr') ?>"></a>
        </li>
      <?php endforeach; ?>
    </ul>

    <p class="legend">
      <span><i class="dot"></i>داخل الخدمة <?= $ready ?></span>
      <span><i class="dot dot--out"></i>خارج الخدمة <?= $out ?></span>
    </p>
  </section>

  <section class="panel" aria-label="جدول المركبات">
    <div class="toolbar">
      <form class="search" method="GET" action="<?= $base ?>" role="search">
        <?php if ($status > 0): ?><input type="hidden" name="status" value="<?= (int) $status ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="ابحث برقم اللوحة أو اسم المركبة" aria-label="بحث في المركبات">
        <button class="btn btn--quiet btn--small" type="submit">بحث</button>
      </form>

      <nav class="filters" aria-label="تصفية حسب الحالة">
        <a href="<?= $filter(0) ?>" <?= $status === 0 ? 'aria-current="true"' : '' ?>>الكل <span class="count"><?= $total ?></span></a>
        <a href="<?= $filter($statusReady) ?>" <?= $status === $statusReady ? 'aria-current="true"' : '' ?>>داخل الخدمة <span class="count"><?= $ready ?></span></a>
        <a href="<?= $filter($statusOut) ?>" <?= $status === $statusOut ? 'aria-current="true"' : '' ?>>خارج الخدمة <span class="count"><?= $out ?></span></a>
      </nav>
    </div>

    <table class="vehicles">
      <thead>
        <tr>
          <th>اللوحة</th>
          <th>المركبة</th>
          <th>سنة الصنع</th>
          <th>الحالة</th>
          <th><span class="sr">الإجراء</span></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($cars)): ?>
          <tr>
            <td class="empty-row" colspan="5">
              لا توجد مركبات مطابقة. <a href="<?= $base ?>">عرض كل المركبات</a>
            </td>
          </tr>
        <?php endif; ?>

        <?php foreach ($cars as $car): ?>
          <?php $isOut = (int) $car['status_id'] === $statusOut; ?>
          <tr>
            <td data-label="اللوحة"><span class="plate"><?= esc($car['plate_no']) ?></span></td>
            <td data-label="المركبة"><?= esc($car['car_type']) ?></td>
            <td data-label="سنة الصنع"><?= esc($car['model_year']) ?></td>
            <td data-label="الحالة"><span class="badge <?= $isOut ? 'badge--out' : '' ?>"><?= esc($car['CarStatusAr'] ?? '—') ?></span></td>
            <td class="cell-action"><a href="<?= site_url('car_details/' . $car['id']) ?>">التفاصيل<span class="sr"> — <?= esc($car['plate_no']) ?></span></a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
<?php endif; ?>
<?= $this->endSection() ?>
