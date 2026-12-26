<?php
use App\Models\StatusModel;

$url      = site_url('vehicles/' . $vehicle['id']);
$isOut    = (int) $vehicle['status_id'] === StatusModel::OUT_OF_SERVICE;
$selected = (int) old('status_id', $vehicle['status_id'], false);
?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="page-bar">
  <a class="back" href="<?= site_url('vehicles') ?>">العودة إلى لوحة الأسطول</a>
  <div class="page-bar__actions">
    <a class="btn btn--quiet btn--small" href="<?= $url ?>/edit">تعديل البيانات</a>
    <button class="btn btn--quiet btn--small btn--delete" type="button" popovertarget="confirm-delete">حذف المركبة</button>
  </div>
</div>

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
  <form class="card" method="POST" action="<?= $url ?>/status" novalidate>
    <?= csrf_field() ?>
    <h2>تحديث الحالة</h2>

    <fieldset class="field <?= has_error('status_id') ? 'has-error' : '' ?>">
      <legend class="sr">حالة المركبة</legend>
      <div class="choices">
        <?php foreach ($statuses as $status): ?>
          <label class="choice">
            <input type="radio" name="status_id" value="<?= (int) $status['id'] ?>" <?= $selected === (int) $status['id'] ? 'checked' : '' ?>>
            <span><i class="dot <?= (int) $status['id'] === StatusModel::OUT_OF_SERVICE ? 'dot--out' : '' ?>"></i><?= esc($status['CarStatusAr']) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <?= field_error('status_id') ?>
    </fieldset>

    <div class="field <?= has_error('notes') ? 'has-error' : '' ?>">
      <label for="notes">ملاحظة جديدة <span class="hint">(اختياري)</span></label>
      <textarea id="notes" name="notes" <?= invalid_attrs('notes') ?>><?= form_value('notes') ?></textarea>
      <?= field_error('notes') ?>
    </div>

    <div class="form-actions">
      <button class="btn" type="submit">حفظ التحديث</button>
    </div>
  </form>

  <section class="card" aria-labelledby="log-title">
    <h2 id="log-title">سجل المركبة</h2>
    <?php if ($log === []): ?>
      <p class="timeline-empty">السجل فارغ. كل تغيير في الحالة وكل ملاحظة تظهر هنا بتاريخها.</p>
    <?php else: ?>
      <ol class="timeline">
        <?php foreach ($log as $entry): ?>
          <li>
            <?php if ($entry['status_id'] !== null): ?>
              <span class="badge <?= (int) $entry['status_id'] === StatusModel::OUT_OF_SERVICE ? 'badge--out' : '' ?>"><?= esc($entry['CarStatusAr']) ?></span>
            <?php endif; ?>
            <?php if ($entry['note_text'] !== ''): ?>
              <p><?= esc($entry['note_text']) ?></p>
            <?php endif; ?>
            <time datetime="<?= esc($entry['created_at'], 'attr') ?>"><?= esc(ar_datetime($entry['created_at'])) ?></time>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </section>
</div>

<div class="confirm" id="confirm-delete" popover role="dialog" aria-labelledby="confirm-title">
  <h2 id="confirm-title">حذف المركبة <?= esc($vehicle['plate_no']) ?>؟</h2>
  <p>سيُحذف معها سجلها كاملاً، ولا يمكن التراجع عن الحذف.</p>
  <form class="form-actions" method="POST" action="<?= $url ?>/delete">
    <?= csrf_field() ?>
    <button class="btn btn--danger" type="submit">حذف نهائي</button>
    <button class="btn btn--quiet" type="button" popovertarget="confirm-delete" popovertargetaction="hide" autofocus>إلغاء</button>
  </form>
</div>
<?= $this->endSection() ?>
