<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// Include database connection
require_once 'connect.php';

// Handle book borrowing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if required POST parameters are set
    if (empty($_POST['username']) || empty($_POST['quantity']) || empty($_POST['book_id'])) {
        echo json_encode(['success' => false, 'message' => "Required parameters are missing."]);
        exit;
    }

    $username = trim($_POST['username']);
    $quantity = intval($_POST['quantity']);
    $book_id = intval($_POST['book_id']);

    // Validate quantity
    if ($quantity <= 0 || $quantity > 8) {
        echo json_encode(['success' => false, 'message' => "Invalid quantity selected."]);
        exit;
    }

    // Start transaction for data consistency
    $conn->begin_transaction();

    try {
        // Validate if the book exists
        $stmt = $conn->prepare("SELECT name FROM products WHERE id = ?");
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("Book not found.");
        }

        $product = $result->fetch_assoc();
        $book_title = $product['name'];

        // Check if user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $user_id = $user['id'];
        } else {
            // Insert new user (with empty email since your table allows it)
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, '', '')");
            $stmt->bind_param("s", $username);
            if (!$stmt->execute()) {
                throw new Exception("Error creating user: " . $stmt->error);
            }
            $user_id = $conn->insert_id;
        }

        // Check if user already borrowed this book (prevent duplicates)
        $stmt = $conn->prepare("SELECT id FROM barrowed WHERE user_id = ? AND book_id = ?");
        $stmt->bind_param("ii", $user_id, $book_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            throw new Exception("You have already borrowed this book.");
        }

        // Insert into the barrowed table (note: using 'barrowed' not 'borrowed')
        $stmt = $conn->prepare("INSERT INTO barrowed (user_id, book_id, book_title, quantity) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisi", $user_id, $book_id, $book_title, $quantity);

        if ($stmt->execute()) {
            $conn->commit();
            echo json_encode([
                'success' => true, 
                'message' => "You have successfully borrowed $quantity copy(ies) of '$book_title'!"
            ]);
        } else {
            throw new Exception("Error borrowing the book: " . $stmt->error);
        }

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => "Invalid request method."]);
}

$conn->close();
?>