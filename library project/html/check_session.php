<?php
// Start session
session_start();

// Check if user is logged in
if (isset($_SESSION['username'])) {
    echo json_encode([
        'logged_in' => true,
        'username' => $_SESSION['username'],
        'is_admin' => isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true
    ]);
} else {
    echo json_encode([
        'logged_in' => false
    ]);
}
exit();
?>
