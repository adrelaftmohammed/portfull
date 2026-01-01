<?php
require "db.php";
$res = $conn->query("SELECT * FROM students ORDER BY id DESC");/**✅ require "db.php";

هذا الملف غالبًا فيه:

الاتصال بقاعدة البيانات $conn

إعدادات السيرفر/اليوزر/الباسورد

require = لازم يقرأ الملف، لو الملف ناقص أو فيه خطأ → الصفحة تتوقف فورًا (أقوى من include).

✅ تنفيذ الاستعلام:

SELECT * FROM students يعني: جيب كل الأعمدة من جدول students.

ORDER BY id DESC يعني: رتب النتائج حسب id من الأكبر للأصغر

وبالتالي أحدث طالب مضاف يظهر أول شيء.

الناتج يتخزن داخل $res (result set) وهو كائن فيه الصفوف.
 * 
 */
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>قائمة الطلاب</title>
<style>
body{font-family:Arial;background:#f2f2f2}
.box{width:92%;margin:30px auto;background:#fff;padding:18px;border-radius:10px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:center}
th{background:#eee}
a.btn{padding:6px 10px;border-radius:8px;color:#fff;text-decoration:none;margin:0 3px;display:inline-block}
.add{background:#007bff}
.edit{background:#28a745}
.del{background:#dc3545}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
</style>
</head>
<body>
<div class="box">
  <div class="top">
    <h3 style="margin:0">قائمة الطلاب</h3>
    <a class="btn add" href="add_student.html">➕ إضافة طالب</a>
  </div>

  <table>
    <tr>
      <th>ID</th><th>الاسم</th><th>الإيميل</th><th>الهاتف</th><th>التاريخ</th><th>إجراءات</th>
    </tr>

    <?php while($row = $res->fetch_assoc()): 
      /**
       fetch_assoc() تجيب صف واحد كل مرة على شكل Array مفهرس بأسماء الأعمدة:

$row["id"], $row["name"] …

داخل الصف
       */?>
    <tr>
      <td><?= (int)$row["id"] ?></td>
      <td><?= htmlspecialchars($row["name"]) /**
       ✅ ليش (int) للـ id؟

لضمان إنه رقم فقط (ويمنع أي حقن/كتابة غريبة).

✅ ليش htmlspecialchars؟

حماية من XSS
       */ ?>
    </td> 
       
      <td><?= htmlspecialchars($row["email"]) ?></td>
      <td><?= htmlspecialchars($row["phone"]) ?></td>
      <td><?= htmlspecialchars($row["created_at"]) ?></td>
      <td>
        <a class="btn edit" href="edit_student.php?id=<?= (int)$row["id"] 
        /*
        تعديل

يفتح صفحة edit_student.php ومعها id بالـ URL:

مثال: edit_student.php?id=5

صفحة التعديل لازم:

تقرأ id

تجيب بيانات الطالب

تعرض فورم

تحفظ UPDATE

حذف

يفتح delete_student.php?id=5

onclick="return confirm(...)":

يظهر مربع تأكيد

إذا المستخدم ضغط OK → يرجع true → يكمل للرابط ويحذف

إذا Cancel → يرجع false → يلغي الذهاب للرابط

ملاحظة أمنية مهمة: الأفضل الحذف يكون بـ POST مش GET عشان ما ينحذف بالغلط من رابط/بوت/محفوظات المتصفح. لكن كبداية مشروع بسيط OK.
        */?>">تعديل</a> 
        <a class="btn del" href="delete_student.php?id=<?= (int)$row["id"] ?>"
           onclick="return confirm('متأكد بدك تحذف الطالب؟');">حذف</a>
      </td>
    </tr>
    <?php endwhile; ?>

  </table>
</div>
</body>
</html>
