<?php use App\Models\StatusModel; ?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<a class="back" href="<?= site_url('vehicles') ?>">العودة إلى لوحة الأسطول</a>

<div class="page__head">
  <h1>تسجيل مركبة جديدة</h1>
  <p>أدخل بيانات المركبة وحالتها الحالية.</p>
</div>

<form class="card" method="POST" action="<?= site_url('vehicles') ?>" novalidate>
  <?= csrf_field() ?>
  <div class="field <?= has_error('plate') ? 'has-error' : '' ?>">
    <label for="plate">رقم اللوحة</label>
    <input type="text" id="plate" name="plate" value="<?= esc(old('plate'), 'attr') ?>" maxlength="50" autocomplete="off" <?= invalid_attrs('plate') ?>>
    <?= has_error('plate') ? field_error('plate') : '<p class="hint">اكتبها كما تظهر على اللوحة، مثل: ح ب م 7347</p>' ?>
  </div>

  <div class="field <?= has_error('name') ? 'has-error' : '' ?>">
    <label for="name">اسم المركبة</label>
    <input type="text" id="name" name="name" value="<?= esc(old('name'), 'attr') ?>" maxlength="50" autocomplete="off" <?= invalid_attrs('name') ?>>
    <?= field_error('name') ?>
  </div>

  <div class="field <?= has_error('year') ? 'has-error' : '' ?>">
    <label for="year">سنة الصنع</label>
    <input type="text" id="year" name="year" inputmode="numeric" maxlength="4" autocomplete="off" value="<?= esc(old('year'), 'attr') ?>" <?= invalid_attrs('year') ?>>
    <?= field_error('year') ?>
  </div>

  <?php $selected = (string) (old('status_id') !== null && old('status_id') !== '' ? old('status_id') : '1'); ?>
  <fieldset class="field <?= has_error('status_id') ? 'has-error' : '' ?>">
    <legend>الحالة</legend>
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
    <label for="notes">ملاحظة <span class="hint">(اختياري)</span></label>
    <textarea id="notes" name="notes" <?= invalid_attrs('notes') ?>><?= esc(old('notes')) ?></textarea>
    <?= field_error('notes') ?>
  </div>

  <div class="form-actions">
    <button class="btn" type="submit">حفظ المركبة</button>
    <a class="btn btn--quiet" href="<?= site_url('vehicles') ?>">إلغاء</a>
  </div>
</form>
<?= $this->endSection() ?>
