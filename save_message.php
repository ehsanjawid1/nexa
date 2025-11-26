<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['loggedin'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);
    
    $sql = "INSERT INTO messages (name, email, message, created_at) 
            VALUES ('$name', '$email', '$message', NOW())";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'پیام با موفقیت ذخیره شد.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطا در ذخیره پیام: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'دسترسی غیرمجاز.']);
}

$conn->close();
?>