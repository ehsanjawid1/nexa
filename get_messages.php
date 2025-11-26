<?php
session_start();
include 'config.php';

if (isset($_SESSION['loggedin'])) {
    $sql = "SELECT id, name, email, message, created_at, is_read FROM messages ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $messages = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'messages' => $messages]);
} else {
    echo json_encode(['success' => false, 'message' => 'دسترسی غیرمجاز.']);
}

$conn->close();
?>