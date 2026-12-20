<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<form class="container" method="POST" action="<?= site_url('form') ?>">
  <label for="plate">رقم اللوحة</label>
  <input type="text" id="plate" name="plate" value="<?= esc(old('plate')) ?>" required>

  <label for="name">اسم المركبة</label>
  <input type="text" id="name" name="name" value="<?= esc(old('name')) ?>" required>

  <label for="year">سنة الصنع</label>
  <input type="number" id="year" name="year" min="1970" max="<?= (int) date('Y') + 1 ?>" value="<?= esc(old('year')) ?>" required>

  <label for="status_id">حالة المركبة</label>
  <select id="status_id" name="status_id" required>
    <option value="">اختر حالة المركبة</option>
    <?php foreach ($car_status as $status): ?>
      <option value="<?= esc($status['id']) ?>" <?= (string) old('status_id') === (string) $status['id'] ? 'selected' : '' ?>>
        <?= esc($status['CarStatusAr']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="notes">الملاحظات</label>
  <textarea id="notes" name="notes" placeholder="أدخل الملاحظات هنا..."><?= esc(old('notes')) ?></textarea>

  <button type="submit">إرسال البيانات</button>
</form>
<?= $this->endSection() ?>
