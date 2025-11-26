<?php
// اطلاعات اتصال به پایگاه داده
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "nexa_db";

// ایجاد اتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// بررسی اتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// تنظیم کدگذاری UTF-8
$conn->set_charset("utf8");
?>