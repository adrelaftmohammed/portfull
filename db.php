<?php
$conn = new mysqli("localhost", "root", "", "mnm_db");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات");
}
$conn->set_charset("utf8");
