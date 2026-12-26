<?php
use App\Models\StatusModel;

$isNew   = $vehicle === null;
$backUrl = site_url($isNew ? 'vehicles' : 'vehicles/' . $vehicle['id']);
?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<a class="back" href="<?= $backUrl ?>"><?= $isNew ? 'العودة إلى لوحة الأسطول' : 'العودة إلى تفاصيل المركبة' ?></a>

<div class="page__head">
  <h1><?= $isNew ? 'تسجيل مركبة جديدة' : 'تعديل بيانات المركبة' ?></h1>
  <p><?= $isNew ? 'أدخل بيانات المركبة وحالتها الحالية.' : 'صحّح بيانات المركبة. الحالة تتغيّر من صفحة التفاصيل.' ?></p>
</div>

<form class="card" method="POST" action="<?= $isNew ? site_url('vehicles') : $backUrl ?>" novalidate>
  <?= csrf_field() ?>

  <div class="field <?= has_error('plate') ? 'has-error' : '' ?>">
    <label for="plate">رقم اللوحة</label>
    <input type="text" id="plate" name="plate" value="<?= form_value('plate', $vehicle['plate_no'] ?? '') ?>" maxlength="50" autocomplete="off" <?= invalid_attrs('plate') ?>>
    <?= has_error('plate') ? field_error('plate') : '<p class="hint">اكتبها كما تظهر على اللوحة، مثل: أ ب ح 1234</p>' ?>
  </div>

  <div class="field <?= has_error('name') ? 'has-error' : '' ?>">
    <label for="name">اسم المركبة</label>
    <input type="text" id="name" name="name" value="<?= form_value('name', $vehicle['car_type'] ?? '') ?>" maxlength="50" autocomplete="off" <?= invalid_attrs('name') ?>>
    <?= field_error('name') ?>
  </div>

  <div class="field <?= has_error('year') ? 'has-error' : '' ?>">
    <label for="year">سنة الصنع</label>
    <input type="text" id="year" name="year" inputmode="numeric" maxlength="4" autocomplete="off" value="<?= form_value('year', $vehicle['model_year'] ?? '') ?>" <?= invalid_attrs('year') ?>>
    <?= field_error('year') ?>
  </div>

  <?php if ($isNew): ?>
    <?php $selected = (int) old('status_id', StatusModel::IN_SERVICE, false); ?>
    <fieldset class="field <?= has_error('status_id') ? 'has-error' : '' ?>">
      <legend>الحالة</legend>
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
      <label for="notes">ملاحظة <span class="hint">(اختياري)</span></label>
      <textarea id="notes" name="notes" <?= invalid_attrs('notes') ?>><?= form_value('notes') ?></textarea>
      <?= field_error('notes') ?>
    </div>
  <?php endif; ?>

  <div class="form-actions">
    <button class="btn" type="submit"><?= $isNew ? 'حفظ المركبة' : 'حفظ التعديلات' ?></button>
    <a class="btn btn--quiet" href="<?= $backUrl ?>">إلغاء</a>
  </div>
</form>
<?= $this->endSection() ?>
