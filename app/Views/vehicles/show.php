<?php use App\Models\StatusModel; ?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
$isOut    = (int) $vehicle['status_id'] === StatusModel::OUT_OF_SERVICE;
$selected = (string) (old('status_id') !== null && old('status_id') !== '' ? old('status_id') : $vehicle['status_id']);
?>
<a class="back" href="<?= site_url('vehicles') ?>">العودة إلى لوحة الأسطول</a>

<section class="card vehicle-head" aria-label="بيانات المركبة">
  <div class="vehicle-head__meta">
    <h1 class="vehicle-head__name"><?= esc($vehicle['car_type']) ?></h1>
    <p class="vehicle-head__year">سنة الصنع <?= esc($vehicle['model_year']) ?></p>
  </div>
  <div class="vehicle-head__side">
    <span class="plate plate--lg"><?= esc($vehicle['plate_no']) ?></span>
    <span class="badge <?= $isOut ? 'badge--out' : '' ?>"><?= esc($vehicle['CarStatusAr'] ?? '—') ?></span>
  </div>
</section>

<div class="columns">
  <form class="card" method="POST" action="<?= site_url('vehicles/' . $vehicle['id'] . '/status') ?>" novalidate>
    <?= csrf_field() ?>
    <h2>تحديث الحالة</h2>

    <fieldset class="field <?= has_error('status_id') ? 'has-error' : '' ?>">
      <legend class="sr">حالة المركبة</legend>
      <div class="choices">
        <?php foreach ($statuses as $status): ?>
          <label class="choice">
            <input type="radio" name="status_id" value="<?= esc($status['id'], 'attr') ?>" <?= $selected === (string) $status['id'] ? 'checked' : '' ?>>
            <span><i class="dot <?= (int) $status['id'] === StatusModel::OUT_OF_SERVICE ? 'dot--out' : '' ?>"></i><?= esc($status['CarStatusAr']) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <?= field_error('status_id') ?>
    </fieldset>

    <div class="field <?= has_error('notes') ? 'has-error' : '' ?>">
      <label for="notes">ملاحظة جديدة <span class="hint">(اختياري)</span></label>
      <textarea id="notes" name="notes" <?= invalid_attrs('notes') ?>><?= esc(old('notes')) ?></textarea>
      <?= field_error('notes') ?>
    </div>

    <div class="form-actions">
      <button class="btn" type="submit">حفظ التحديث</button>
    </div>
  </form>

  <section class="card" aria-labelledby="notes-title">
    <h2 id="notes-title">سجل الملاحظات</h2>
    <?php if ($log === []): ?>
      <p class="timeline-empty">لا توجد ملاحظات بعد. أضف أول ملاحظة من النموذج.</p>
    <?php else: ?>
      <ol class="timeline">
        <?php foreach ($log as $entry): ?>
          <li>
            <p><?= esc($entry['note_text']) ?></p>
            <time datetime="<?= esc($entry['created_at'], 'attr') ?>"><?= esc(ar_datetime($entry['created_at'])) ?></time>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </section>
</div>
<?= $this->endSection() ?>
