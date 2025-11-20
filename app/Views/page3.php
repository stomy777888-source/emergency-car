<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تفاصيل المركبة</title>
<style>
  body { font-family:"Tahoma", Arial, sans-serif; background-color:#f6f9fb; margin:0; padding:0; }
  header { background-color:#1B3D4D; color:white; text-align:center; padding:20px 0; }
  .form-container { background-color:white; max-width:600px; margin:30px auto; padding:25px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
  .field-container { display: flex; justify-content: space-between; margin-bottom:15px; padding:5px; align-items: center; }
  .field-label { font-weight:bold; color:#333; }
  .field-value { font-size: 16px; color: #666; padding:8px 10px; width: 75%; background-color: #f0f0f0; border-radius: 6px; }
  .field-value:focus { outline: none; background-color: #fff; border: 1px solid #1B3D4D; }
  button { background-color:#1B3D4D; color:white; border:none; padding:12px 25px; border-radius:6px; font-size:16px; cursor:pointer; width:100%; margin-top:15px; }
  button:hover { background-color:#224b5f; }
</style>
</head>
<body>

<header>
  <h1>تفاصيل المركبة</h1>
</header>

<!-- عرض رسالة النجاح -->
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert success">
    <?= esc(session()->getFlashdata('success')); ?>
  </div>
<?php endif; ?>

<!-- نموذج التعديل -->
<div class="form-container">
<form method="POST" action="<?= base_url('update_status/'.$cars['id']) ?>">
    <div class="field-container">
      <label for="plate" class="field-label">رقم اللوحة</label>
      <div id="plate" class="field-value"><?= esc($cars['plate_no']); ?></div>
    </div>

    <div class="field-container">
      <label for="name" class="field-label">اسم المركبة</label>
      <div id="name" class="field-value"><?= esc($cars['car_type']); ?></div>
    </div>

    <div class="field-container">
      <label for="year" class="field-label">سنة الصنع</label>
      <div id="year" class="field-value"><?= esc($cars['model_year']); ?></div>
    </div>
<!--   // هنا المفروض نعرض الحالات من قاعدة البيانات//-->
    <div class="field-container">
      <label for="status_id" class="field-label">حالة المركبة</label>
      <select id="status_id" name="status_id" required class="field-value">
        <option value="">اختر حالة المركبة</option>
	      <?php foreach ($car_status as $status): ?>
	        <option value="<?= esc($status['id']); ?>" <?= $cars['status_id'] == esc($status['id']) ? 'selected' : '' ?>><?= esc($status['CarStatusAr']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- إضافة ملاحظة جديدة -->
    <div class="field-container">
      <label for="notes" class="field-label">إضافة ملاحظة جديدة</label>
      <!-- عرض الملاحظة إذا كانت موجودة، أو ترك الحقل فارغاً لإضافة ملاحظة جديدة -->
      <textarea id="notes" name="notes" class="field-value" placeholder="أدخل الملاحظة هنا..."><?= esc($cars['note_text'] ?? ''); ?></textarea>
    </div>

    <button type="submit">تحديث البيانات</button>
  </form>
</div>

<!-- العودة إلى صفحة الجداول -->
<div style="max-width:600px; margin:20px auto;">
  <a href="" style="text-decoration:none;">
    <button type="button">العودة إلى الجدول</button>
  </a>
</div>

</body>
</html>
