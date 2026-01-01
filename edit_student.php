<?php
require "db.php";


$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) die("ID غير صحيح");


// جلب بيانات الطالب
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) die("الطالب غير موجود");

// حفظ التعديل
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$name = trim($_POST["name"]) ? $_POST["name"] : "";
$email = trim($_POST["email"]) ? $_POST["email"] : "";
$phone = trim($_POST["phone"]) ? $_POST["phone"] : "";

  if ($name === "" || $email === "") die("الاسم والإيميل مطلوبين");

  $up = $conn->prepare("UPDATE students SET name=?, email=?, phone=? WHERE id=?");
  $up->bind_param("sssi", $name, $email, $phone, $id);

  if ($up->execute()) {
    header("Location: students.php");
    exit;
  }
  die("فشل التعديل");
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>تعديل طالب</title>
<style>
body{font-family:Arial;background:#f2f2f2}
.box{width:360px;margin:40px auto;background:#fff;padding:18px;border-radius:10px}
input,button{width:100%;padding:10px;margin-top:10px}
button{background:#28a745;color:#fff;border:0;border-radius:8px;cursor:pointer}
a{display:block;text-align:center;margin-top:12px;text-decoration:none}
</style>
</head>
<body>
<div class="box">
  <h3>تعديل طالب</h3>

  <form method="post">
    <input name="name" value="<?= htmlspecialchars($student["name"]) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($student["email"]) ?>" required>
    <input name="phone" value="<?= htmlspecialchars($student["phone"]) ?>">
    <button type="submit">حفظ التعديل</button>
  </form>

  <a href="students.php">رجوع</a>
</div>
</body>
</html>
