<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: LOGIN.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "users";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user info
$user_username = $_SESSION['username'];
$user_query = $conn->query("SELECT id, email FROM users WHERE username = '$user_username'");
$user_data = $user_query->fetch_assoc();
$user_id = $user_data['id'];
$user_email = $user_data['email'];

// Get borrowed books
$borrowed_books = $conn->query("SELECT * FROM barrowed WHERE user_id = $user_id");

// Handle return book request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['return_book'])) {
    $borrow_id = $_POST['borrow_id'];
    $delete_query = "DELETE FROM barrowed WHERE id = $borrow_id AND user_id = $user_id";
    if ($conn->query($delete_query)) {
        $return_message = "Book returned successfully!";
        header("Refresh: 1"); // Refresh the page after 1 second
    } else {
        $return_message = "Error returning book. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .account-container {
            max-width: 1000px;
            margin: 40px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .user-info {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #007bff;
        }

        .user-info h2 {
            color: #333;
            margin-top: 0;
        }

        .info-item {
            margin: 10px 0;
            font-size: 16px;
            color: black;
        }

        .info-label {
            font-weight: bold;
            color: black;
        }

        .borrowed-books {
            margin-top: 30px;
        }

        .borrowed-books h3 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }

        .book-item {
            background-color: #f9f9f9;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }

        .book-item h4 {
            margin: 0 0 10px 0;
            color: #333;
        }

        .book-details {
            font-size: 14px;
            color: #666;
            margin: 8px 0;
        }

        .return-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .return-btn:hover {
            background-color: #c82333;
        }

        .no-books {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 18px;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<header>
    <div id="logo-container">
        <a href="index.html"><img src="css/img/OkhX2O-j_400x400.jpg" alt="Library Logo" class="logo"></a>
    </div>
    <div class="header-text">
        <h1>Yanbu Industrial College Library</h1>
        <span>Your Resource for Learning and Development</span>
    </div>
    <nav class="container gray highlightTextIn">
        <a href="index.html">HOME</a>
        <a href="https://forms.office.com/pages/responsepage.aspx?id=o5CmdboGAEyL2B8KfgzSoOGNGNQRJOVOsBl5x_A2kqhUMDlaREFCRkFVREo1RDlLTjMxOVJYMTRGTi4u">Room Reservation</a>
        <a href="BOOKS.php">BOOKS</a>
        <a href="about.html">ABOUT</a>
        <a href="contact.html">CONTACT</a>
        <span id="welcome-message"></span>
        <a href="LOGIN.php" id="login-link">LOGIN</a>
        <a href="javascript:void(0);" id="logout-link" style="display:none;" onclick="logout()">LOGOUT</a>
    </nav>
    <div class="search-container">
        <input type="search" placeholder="Search..." name="search" id="header-search">
        <button id="header-search-button" class="btn" type="button" onclick="searchBooks(document.getElementById('header-search').value)">
            <span class="material-symbols-outlined">search</span>
        </button>
    </div>
</header>

<div class="account-container">
    <?php if (isset($return_message)): ?>
        <div class="success-message"><?= $return_message ?></div>
    <?php endif; ?>

    <div class="user-info">
        <h2>Account Information</h2>
        <div class="info-item">
            <span class="info-label">Username:</span> <?= htmlspecialchars($user_username) ?>
        </div>
        <div class="info-item">
            <span class="info-label">Email:</span> <?= htmlspecialchars($user_email) ?>
        </div>
    </div>

    <div class="borrowed-books">
        <h3>Borrowed Books</h3>
        <?php if ($borrowed_books->num_rows > 0): ?>
            <?php while ($book = $borrowed_books->fetch_assoc()): ?>
                <div class="book-item">
                    <h4><?= htmlspecialchars($book['book_title']) ?></h4>
                    <div class="book-details">
                        <strong>Quantity:</strong> <?= $book['quantity'] ?>
                    </div>
                    <div class="book-details">
                        <strong>Borrow Date:</strong> <?= date('M d, Y', strtotime($book['borrow_date'])) ?>
                    </div>
                    <form method="POST" style="margin-top: 10px;">
                        <input type="hidden" name="borrow_id" value="<?= $book['id'] ?>">
                        <button type="submit" name="return_book" class="return-btn">Return Book</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-books">You haven't borrowed any books yet.</div>
        <?php endif; ?>
    </div>

    <a href="index.html" class="back-link">← Back to Home</a>
</div>

<footer class="content-footer">
    <p> Connect with us: </p>
    <ul class="social">
        <li> <a href="https://twitter.com/YICLibrary"> Twitter </a> </li>
        <li> <a href="https://www.facebook.com/YICLibrary"> Facebook </a> </li>
        <li> <a href="https://www.linkedin.com/school/yanbu-industrial-college/"> LinkedIn </a> </li>
    </ul>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/dropdown.js"></script>
<script>
function logout() {
    window.location.href = 'logout.php'; // Redirect to logout.php
}
</script>
</body>
</html>
<?php $conn->close(); ?>
