<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إدخال بيانات المركبة</title>
<style>
body { font-family:"Tahoma"; background-color:#f6f9fb; margin:0; padding:0; }
header { background-color:#1B3D4D; color:white; text-align:center; padding:20px 0; }
form { background-color:white; max-width:600px; margin:30px auto; padding:25px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
label { display:block; margin-bottom:8px; font-weight:bold; }
input, textarea { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px; font-size:15px; }
button { background-color:#1B3D4D; color:white; border:none; padding:12px 25px; border-radius:6px; font-size:16px; cursor:pointer; width:100%; }
button:hover { background-color:#224b5f; }
textarea { height:80px; resize:none; }
</style>
</head>
<body>

<header>
<h1>إدخال بيانات المركبة</h1>
</header>

<form method="POST" action="">
    <label for="plate">رقم اللوحة</label>
    <input type="text" id="plate" name="plate" required>

    <label for="name">اسم المركبة</label>
    <input type="text" id="name" name="name" required>

    <label for="year">سنة الصنع</label>
    <input type="number" id="year" name="year" required>

    <label for="status">حالة المركبة</label>
    <input type="text" id="status" name="status" placeholder="صالحة / تحت الصيانة / إلخ">

    <label for="notes">الملاحظات</label>
    <textarea id="notes" name="notes" placeholder="أدخل الملاحظات هنا..."></textarea>

    <button type="submit">إرسال البيانات</button>
</form>

<!-- Code injected by live-server -->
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
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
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
