<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="container">
  <form method="POST" action="<?= site_url('update_status/' . $cars['id']) ?>">
    <div class="field">
      <span class="label">رقم اللوحة</span>
      <div class="value"><?= esc($cars['plate_no']) ?></div>
    </div>

    <div class="field">
      <span class="label">اسم المركبة</span>
      <div class="value"><?= esc($cars['car_type']) ?></div>
    </div>

    <div class="field">
      <span class="label">سنة الصنع</span>
      <div class="value"><?= esc($cars['model_year']) ?></div>
    </div>

    <label for="status_id">حالة المركبة</label>
    <select id="status_id" name="status_id" required>
      <option value="">اختر حالة المركبة</option>
      <?php foreach ($car_status as $status): ?>
        <option value="<?= esc($status['id']) ?>" <?= (string) $cars['status_id'] === (string) $status['id'] ? 'selected' : '' ?>>
          <?= esc($status['CarStatusAr']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>سجل الملاحظات</label>
    <?php if (empty($notes)): ?>
      <p class="muted">لا توجد ملاحظات لهذه المركبة.</p>
    <?php else: ?>
      <ul class="notes">
        <?php foreach ($notes as $note): ?>
          <li>
            <?= nl2br(esc($note['note_text'])) ?>
            <small dir="ltr" style="text-align:right"><?= esc($note['created_at']) ?></small>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <label for="notes">إضافة ملاحظة جديدة</label>
    <textarea id="notes" name="notes" placeholder="أدخل الملاحظة هنا..."><?= esc(old('notes')) ?></textarea>

    <button type="submit">تحديث البيانات</button>
  </form>

  <a class="btn btn-secondary" href="<?= site_url('test') ?>">العودة إلى الجدول</a>
</div>
<?= $this->endSection() ?>
