<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);
    
    // جستجوی کاربر در دیتابیس
    $sql = "SELECT id, username, password, role FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // بررسی رمز عبور (در حالت واقعی باید از password_hash استفاده شود)
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['loggedin'] = true;
            
            echo json_encode(['success' => true, 'message' => 'ورود موفقیت‌آمیز!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'نام کاربری یا رمز عبور اشتباه است.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'نام کاربری یا رمز عبور اشتباه است.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'درخواست نامعتبر.']);
}

$conn->close();
?>