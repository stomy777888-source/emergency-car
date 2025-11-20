<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>جدول بيانات المركبات</title>
<style>
body { font-family:"Tahoma"; background-color:#f6f9fb; margin:0; padding:0; }
header { background-color:#1B3D4D; color:white; text-align:center; padding:20px 0; }
table { width:90%; margin:30px auto; border-collapse:collapse; background-color:white; box-shadow:0 0 10px rgba(0,0,0,0.1); }
th, td { padding:12px; border:1px solid #ccc; text-align:center; }
th { background-color:#1B3D4D; color:white; }
tr:nth-child(even) { background-color:#f1f5f8; }
button { background-color:#1B3D4D; color:white; border:none; padding:10px 20px; border-radius:6px; font-size:15px; cursor:pointer; margin:20px auto; display:block; }
button:hover { background-color:#224b5f; }
</style>
</head>
<body>

<header>
<h1>جدول بيانات المركبات</h1>
</header>

<!-- عرض رسالة النجاح من خلال JavaScript إذا كانت موجودة -->
<?php if (session()->getFlashdata('success')): ?>
    <script>
        // نافذة منبثقة لعرض رسالة النجاح
        alert("<?= session()->getFlashdata('success'); ?>");
    </script>
<?php endif; ?>

<!-- عرض جدول البيانات -->
<table>
    <thead>
        <tr>
            <th>رقم اللوحة</th>
            <th>اسم المركبة</th>
            <th>سنة الصنع</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cars as $car): ?>
        <tr>
            <td><?= esc($car['plate_no']); ?></td>
            <td><?= esc($car['car_type']); ?></td>
            <td><?= esc($car['model_year']); ?></td>
            <td><a href="<?= site_url('car_details/'.$car['id']); ?>">التفاصيل</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
