<?php
require "db.php";

$name = isset($_POST["name"]) ? $_POST["name"] : "";
$email = isset($_POST["email"]) ? $_POST["email"] : "";/**$_POST = مصفوفة فيها القيم اللي المستخدم كتبها بالفورم (input).

isset($_POST["name"]) معناها: هل هذا الحقل موجود فعلًا وتم إرساله؟

لو موجود → خذ قيمته

لو مش موجود → حط قيمة فاضية "" عشان ما يطلع Error “Undefined index”

✅ الهدف: ما نخلي الصفحة تنهار لو المستخدم ما بعث حقل معيّن.

ملاحظة: هذا أسلوب قديم شوي، الأسهل غالباً:
$name = trim($_POST["name"] ?? "");
(بس كودك صحيح) */
$phone = isset($_POST["phone"]) ? $_POST["phone"] : "";

if ($name === "" || $email === "") die("الاسم والإيميل مطلوبين");/** 
الشرط يقول: لو الاسم فاضي أو الإيميل فاضي → اوقف التنفيذ فورًا.

die("..."):

تطبع الرسالة

وتوقف الكود مباشرة (يعني ما يكمل إدخال بالقاعدة) */

$stmt = $conn->prepare("INSERT INTO students (name,email,phone) VALUES (?,?,?)");/**تجهيز استعلام الإدخال باستخدام Prepared Statement
prepare() يحضّر الاستعلام “بدون” ما يحط القيم داخله مباشرة.

?,?,? اسمهم placeholders (أماكن فاضية) سيتم تعبئتها لاحقًا.

✅ ليش مهم؟ */
$stmt->bind_param("sss", $name, $email, $phone);/**
 * 
bind_param() يربط القيم مع ?,?,? بالترتيب.

"sss" معناها أنواع البيانات:

s = string (نص)

s = string

s = string

يعني:

أول ? ← $name

ثاني ? ← $email

ثالث ? ← $phone

لو عندك رقم (مثل id) كنت بتستخدم i بدل s.


 */

if ($stmt->execute()) {
  header("Location: students.php");
  exit;
}
die("فشل الإضافة");/**
execute() ينفّذ عملية الإدخال في قاعدة البيانات.

إذا نجح:

header("Location: students.php"); يحوّلك على صفحة عرض الطلاب

exit; مهم جدًا عشان يوقف الكود بعد التحويل وما يكمل أي output

إذا فشل التنفيذ:

ينفذ die("فشل الإضافة");

✅ هيك عندك نجاح → تحويل، فشل → رسالة.

 */
