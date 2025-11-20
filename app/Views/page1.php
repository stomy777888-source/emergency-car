<?php
// تأكد أن الصفحة تستخدم UTF-8
header('Content-Type: text/html; charset=UTF-8');

// مصفوفة لتجميع الأخطاء
$errors = [];
$success = false;

// دالة مساعدة لتنظيف المدخلات
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// معالجة الطلب عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plate  = isset($_POST['plate'])  ? clean($_POST['plate'])  : '';
    $name   = isset($_POST['name'])   ? clean($_POST['name'])   : '';
    $year   = isset($_POST['year'])   ? (int)$_POST['year']     : 0;
    $status = isset($_POST['status']) ? clean($_POST['status']) : '';
    $notes  = isset($_POST['notes'])  ? clean($_POST['notes'])  : '';

    // التحقق من الحقول المطلوبة
    if ($plate === '') { $errors[] = 'رقم اللوحة مطلوب.'; }
    if ($name === '')  { $errors[] = 'اسم المركبة مطلوب.'; }

    // التحقق من سنة الصنع (منطقياً بين 1970 والسنة الحالية + 1)
    $currentYear = (int)date('Y') + 1;
    if ($year < 1970 || $year > $currentYear) {
        $errors[] = 'الرجاء إدخال سنة صنع صحيحة.';
    }

    // التحقق من حالة المركبة (يجب أن تكون أحد الخيارين)
    $allowedStatuses = ['داخل الخدمة', 'خارج الخدمة'];
    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'الرجاء اختيار حالة المركبة من القائمة.';
    }

    // إذا لا توجد أخطاء: هنا يمكنك الحفظ في قاعدة البيانات
    if (empty($errors)) {
        // مثال: عملية حفظ (وهمية) — استبدلها بعملية الإدخال لقاعدة البيانات (PDO/CodeIgniter/الخ)
        // saveVehicle($plate, $name, $year, $status, $notes);

        $success = true;

        // خيار: تفريغ الحقول بعد النجاح
        // لتبقى القيم في الحقول احذف السطور التالية
        $plate = $name = $notes = '';
        $year = 0;
        $status = '';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إدخال بيانات المركبة</title>
<style>
  body { font-family:"Tahoma", Arial, sans-serif; background-color:#f6f9fb; margin:0; padding:0; }
  header { background-color:#1B3D4D; color:white; text-align:center; padding:20px 0; }
  form { background-color:white; max-width:600px; margin:30px auto; padding:25px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
  label { display:block; margin-bottom:8px; font-weight:bold; }
  input, textarea, select { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px; font-size:15px; background:#fff; box-sizing: border-box; }
  button { background-color:#1B3D4D; color:white; border:none; padding:12px 25px; border-radius:6px; font-size:16px; cursor:pointer; width:100%; }
  button:hover { background-color:#224b5f; }
  textarea { height:80px; resize:none; }
  .alert { max-width:600px; margin:20px auto; padding:12px 16px; border-radius:8px; }
  .alert.error { background:#ffe9e9; color:#8a1f1f; border:1px solid #f3c0c0; }
  .alert.success { background:#e9f9ef; color:#1e6b3a; border:1px solid #bfe7cc; }
  ul { margin:0 0 0 18px; padding:0; }
</style>
</head>
<body>

<header>
  <h1>إدخال بيانات المركبة</h1>
</header>

<?php if (!empty($errors)): ?>
  <div class="alert error">
    <strong>حدثت أخطاء:</strong>
    <ul>
      <?php foreach ($errors as $e): ?>
        <li><?= $e; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php elseif ($success): ?>
  <div class="alert success">
    ✅ تم حفظ البيانات بنجاح.
  </div>
<?php endif; ?>

<form method="POST" action="">
  <label for="plate">رقم اللوحة</label>
  <input type="text" id="plate" name="plate" value="<?= isset($plate) ? $plate : '' ?>" required>

  <label for="name">اسم المركبة</label>
  <input type="text" id="name" name="name" value="<?= isset($name) ? $name : '' ?>" required>

  <label for="year">سنة الصنع</label>
  <input type="number" id="year" name="year" value="<?= isset($year) && $year > 0 ? $year : '' ?>" required>

  <label for="status">حالة المركبة</label>
  <select id="status" name="status_id" required>
	<option value="">اختر حالة المركبة</option>
	<?php foreach ($car_status as $status): ?>
		<option value="<?= esc($status['id']); ?>"><?= esc($status['CarStatusAr']); ?></option>
    <?php endforeach; ?>
    
  </select>

  <label for="notes">الملاحظات</label>
  <textarea id="notes" name="notes" placeholder="أدخل الملاحظات هنا..."><?= isset($notes) ? $notes : '' ?></textarea>

  <button type="submit">إرسال البيانات</button>
</form>

<!-- كود live-server (اختياري) -->
<script>
  // <![CDATA[  <-- For SVG support
  if ('WebSocket' in window) {
    (function () {
      function refreshCSS() {
        var sheets = [].slice.call(document.getElementsByTagName("link"));
        var head = document.getElementsByTagName("head")[0];
        for (var i = 0; i < sheets.length; ++i) {
          var elem = sheets[i];
          var parent = elem.parentElement || head;
          parent.removeChild(elem);
          var rel = elem.rel;
          if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
            var url = elem.href.replace(/(&|\\?)_cacheOverride=\\d+/, '');
            elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
          }
          parent.appendChild(elem);
        }
      }
      var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
      var address = protocol + window.location.host + window.location.pathname + '/ws';
      var socket = new WebSocket(address);
      socket.onmessage = function (msg) {
        if (msg.data == 'reload') window.location.reload();
        else if (msg.data == 'refreshcss') refreshCSS();
      };
      if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
        console.log('Live reload enabled.');
        sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
      }
    })();
  }
  else {
    console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
  }
  // ]]>
</script>
</body>
</html>
