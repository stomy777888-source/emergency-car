<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="container wide">
  <?php if (empty($cars)): ?>
    <p class="muted" style="text-align:center;">لا توجد مركبات مسجّلة بعد.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>رقم اللوحة</th>
          <th>اسم المركبة</th>
          <th>سنة الصنع</th>
          <th>الحالة</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cars as $car): ?>
          <tr>
            <td><?= esc($car['plate_no']) ?></td>
            <td><?= esc($car['car_type']) ?></td>
            <td><?= esc($car['model_year']) ?></td>
            <td>
              <span class="badge <?= (int) $car['status_id'] === 2 ? 'out' : '' ?>">
                <?= esc($car['CarStatusAr'] ?? '—') ?>
              </span>
            </td>
            <td><a href="<?= site_url('car_details/' . $car['id']) ?>">التفاصيل</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <a class="btn btn-secondary" href="<?= site_url('form') ?>">+ إضافة مركبة</a>
</div>
<?= $this->endSection() ?>
