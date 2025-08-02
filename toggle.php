<?php
include 'db.php';

$id = $_GET['id'];
$current_status = $_GET['status'];

// تبديل الحالة
$new_status = $current_status == 1 ? 0 : 1;

$conn->query("UPDATE users SET status=$new_status WHERE id=$id");

header("Location: index.php"); // إعادة التوجيه للصفحة الرئيسية
exit;
?>