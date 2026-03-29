<?php
// Include database connection
require_once 'connect.php';

// Get form data
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']);
$message = $conn->real_escape_string($_POST['message']);
$submission_date = date('Y-m-d H:i:s');

// Insert into database
$sql = "INSERT INTO contact_submissions (name, email, phone, message, submission_date, status) 
        VALUES ('$name', '$email', '$phone', '$message', '$submission_date', 'new')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}

$conn->close();
?>