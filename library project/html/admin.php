<?php
session_start();

// Include database connection
require_once 'connect.php';

// Handle admin actions
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['return_id'])) {
        $return_id = (int)$_POST['return_id'];
        $stmt = $conn->prepare("DELETE FROM barrowed WHERE id = ?");
        $stmt->bind_param("i", $return_id);
        
        if ($stmt->execute()) {
            $message = "<div class='alert success'>Book returned successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error returning book: " . $conn->error . "</div>";
        }
        $stmt->close();
    }
    
    if (isset($_POST['delete_book'])) {
        $book_id = (int)$_POST['delete_book'];
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $book_id);
        
        if ($stmt->execute()) {
            $message = "<div class='alert success'>Book deleted successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error deleting book: " . $conn->error . "</div>";
        }
        $stmt->close();
    }
    
    if (isset($_POST['delete_user'])) {
        $user_id = (int)$_POST['delete_user'];
        // First delete user's borrowed books
        $stmt = $conn->prepare("DELETE FROM barrowed WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        // Then delete user
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        
        if ($stmt->execute()) {
            $message = "<div class='alert success'>User deleted successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error deleting user: " . $conn->error . "</div>";
        }
        $stmt->close();
    }
    
    if (isset($_POST['add_book'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $synopsis = $conn->real_escape_string($_POST['synopsis']);
        $author = $conn->real_escape_string($_POST['author']);
        $published = $conn->real_escape_string($_POST['published']);
        $isbn = $conn->real_escape_string($_POST['isbn']);
        $image = $conn->real_escape_string($_POST['image']);
        $category = $conn->real_escape_string($_POST['category']);
        
        // Generate tags based on category
        $tags = '';
        if ($category === 'cs') {
            $tags = 'Programming, Education, Technology';
        } elseif ($category === 'mis') {
            $tags = 'Business, Management, Information Technology';
        } elseif ($category === 'chemical') {
            $tags = 'Chemistry, Education, Science';
        }
        
        $stmt = $conn->prepare("INSERT INTO products (name, synopsis, author, published, isbn, image, tags) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $synopsis, $author, $published, $isbn, $image, $tags);
        
        if ($stmt->execute()) {
            $message = "<div class='alert success'>Book added successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error adding book: " . $conn->error . "</div>";
        }
        $stmt->close();
    }
    
    // Handle add user
    if (isset($_POST['add_user'])) {
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        // Check if user already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = "<div class='alert error'>User with this username or email already exists!</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $password);
            
            if ($stmt->execute()) {
                $message = "<div class='alert success'>User added successfully!</div>";
            } else {
                $message = "<div class='alert error'>Error adding user: " . $conn->error . "</div>";
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
    
    // Handle edit user
    if (isset($_POST['edit_user'])) {
        $user_id = (int)$_POST['user_id'];
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        
        // Check if another user already has the same username or email
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $check_stmt->bind_param("ssi", $username, $email, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = "<div class='alert error'>Another user with this username or email already exists!</div>";
        } else {
            // Update user without password
            if (empty($_POST['password'])) {
                $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssi", $username, $email, $user_id);
            } else {
                // Update user with new password
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
                $stmt->bind_param("sssi", $username, $email, $password, $user_id);
            }
            
            if ($stmt->execute()) {
                $message = "<div class='alert success'>User updated successfully!</div>";
            } else {
                $message = "<div class='alert error'>Error updating user: " . $conn->error . "</div>";
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
    
    // Handle contact submission actions
    if (isset($_POST['update_contact_status'])) {
        $contact_id = (int)$_POST['contact_id'];
        $status = $conn->real_escape_string($_POST['status']);
        $admin_notes = $conn->real_escape_string($_POST['admin_notes']);
        
        $stmt = $conn->prepare("UPDATE contact_submissions SET status = ?, admin_notes = ? WHERE id = ?");
        $stmt->bind_param("ssi", $status, $admin_notes, $contact_id);
        
        if ($stmt->execute()) {
            $message = "<div class='alert success'>Contact submission updated successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error updating submission: " . $conn->error . "</div>";
        }
        $stmt->close();
    }

    if (isset($_POST['delete_contact'])) {
        $contact_id = (int)$_POST['delete_contact'];
        $stmt = $conn->prepare("DELETE FROM contact_submissions WHERE id = ?");
        $stmt->bind_param("i", $contact_id);
        
        if ($stmt->execute()) {
            $message = "<div class='alert success'>Contact submission deleted successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error deleting submission: " . $conn->error . "</div>";
        }
        $stmt->close();
    }
}

// Fetch statistics
$total_books = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$borrowed_books = $conn->query("SELECT COUNT(*) as count FROM barrowed")->fetch_assoc()['count'];
$available_books = $total_books - $borrowed_books;

// Fetch contact submissions
$new_contacts_count = $conn->query("SELECT COUNT(*) as count FROM contact_submissions WHERE status = 'new'")->fetch_assoc()['count'];
$total_contacts = $conn->query("SELECT COUNT(*) as count FROM contact_submissions")->fetch_assoc()['count'];

// Fetch borrowed books with book details
$borrowed_sql = "SELECT b.id, u.username, u.email, p.name as book_title, b.quantity, b.borrow_date 
                FROM barrowed b
                JOIN users u ON b.user_id = u.id
                JOIN products p ON b.book_id = p.id
                ORDER BY b.borrow_date DESC";
$borrowed_result = $conn->query($borrowed_sql);

// Fetch all books
$books_sql = "SELECT * FROM products ORDER BY id DESC";
$books_result = $conn->query($books_sql);

// Fetch all users
$users_sql = "SELECT id, username, email FROM users ORDER BY id DESC";
$users_result = $conn->query($users_sql);

// Fetch contact submissions
$contact_sql = "SELECT * FROM contact_submissions ORDER BY submission_date DESC";
$contact_result = $conn->query($contact_sql);

// Check if we're editing a user
$editing_user = null;
if (isset($_GET['edit_user'])) {
    $edit_user_id = (int)$_GET['edit_user'];
    $user_stmt = $conn->prepare("SELECT id, username, email FROM users WHERE id = ?");
    $user_stmt->bind_param("i", $edit_user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $editing_user = $user_result->fetch_assoc();
    $user_stmt->close();
}

$conn->close();

// Determine current tab
$current_tab = $_GET['tab'] ?? 'dashboard';
$valid_tabs = ['dashboard', 'borrowed-books', 'books-management', 'users-management', 'add-book', 'add-user', 'contact-submissions'];
if (!in_array($current_tab, $valid_tabs)) {
    $current_tab = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - YIC Library</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        /* Contact Submissions Styles */
        .contact-row.new-submission {
            background-color: #f0f8ff;
            font-weight: bold;
        }

        .message-preview {
            max-width: 200px;
        }

        .message-text {
            margin-bottom: 5px;
        }

        .btn-view-message {
            background: none;
            border: none;
            color: #007bff;
            cursor: pointer;
            text-decoration: underline;
            font-size: 12px;
        }

        .btn-view-message:hover {
            color: #0056b3;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-new {
            background-color: #ffeb3b;
            color: #333;
        }

        .status-read {
            background-color: #2196f3;
            color: white;
        }

        .status-replied {
            background-color: #4caf50;
            color: white;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 8px;
            width: 50%;
            max-width: 600px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
        }

        .close {
            font-size: 24px;
            cursor: pointer;
            color: #aaa;
        }

        .close:hover {
            color: #333;
        }

        .modal-body {
            padding: 20px;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #007bff;
        }

        .notification-badge {
            background-color: #ff4444;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            margin-left: 5px;
        }

        .stat-alert {
            background-color: #ff4444;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            margin-left: 8px;
        }
    </style>
</head>
<body>
    <!-- Admin Dashboard -->
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>YIC Library Admin</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="admin.php?tab=dashboard" class="nav-item <?php echo $current_tab === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
                <a href="admin.php?tab=borrowed-books" class="nav-item <?php echo $current_tab === 'borrowed-books' ? 'active' : ''; ?>">Borrowed Books</a>
                <a href="admin.php?tab=books-management" class="nav-item <?php echo $current_tab === 'books-management' ? 'active' : ''; ?>">Books Management</a>
                <a href="admin.php?tab=users-management" class="nav-item <?php echo $current_tab === 'users-management' ? 'active' : ''; ?>">Users Management</a>
                <a href="admin.php?tab=contact-submissions" class="nav-item <?php echo $current_tab === 'contact-submissions' ? 'active' : ''; ?>">
                    Contact Messages 
                    <?php if ($new_contacts_count > 0): ?>
                        <span class="notification-badge"><?php echo $new_contacts_count; ?></span>
                    <?php endif; ?>
                </a>
                <a href="admin.php?tab=add-book" class="nav-item <?php echo $current_tab === 'add-book' ? 'active' : ''; ?>">Add New Book</a>
                <a href="admin.php?tab=add-user" class="nav-item <?php echo $current_tab === 'add-user' ? 'active' : ''; ?>">Add New User</a>
                <a href="index.html" class="nav-item view-website" target="_blank">View Website</a>
                <a href="logout.php" class="nav-item logout">Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <header class="content-header">
                <h1>Library Management System</h1>
                <div class="user-info">
                    Welcome, <?php echo $_SESSION['username']; ?>
                </div>
            </header>

            <?php echo $message; ?>

            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content <?php echo $current_tab === 'dashboard' ? 'active' : ''; ?>">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📚</div>
                        <div class="stat-info">
                            <h3>Total Books</h3>
                            <span class="stat-number"><?php echo $total_books; ?></span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <h3>Total Users</h3>
                            <span class="stat-number"><?php echo $total_users; ?></span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📖</div>
                        <div class="stat-info">
                            <h3>Borrowed Books</h3>
                            <span class="stat-number"><?php echo $borrowed_books; ?></span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <div class="stat-info">
                            <h3>Available Books</h3>
                            <span class="stat-number"><?php echo $available_books; ?></span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📧</div>
                        <div class="stat-info">
                            <h3>Contact Messages</h3>
                            <span class="stat-number"><?php echo $total_contacts; ?></span>
                            <?php if ($new_contacts_count > 0): ?>
                                <span class="stat-alert"><?php echo $new_contacts_count; ?> new</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="recent-activity">
                    <h2>Recent Borrowing Activity</h2>
                    <div class="activity-list">
                        <?php 
                        $conn_temp = new mysqli('localhost', 'root', '', 'users');
                        $recent_sql = "SELECT b.id, u.username, p.name as book_title, b.quantity, b.borrow_date 
                                      FROM barrowed b
                                      JOIN users u ON b.user_id = u.id
                                      JOIN products p ON b.book_id = p.id
                                      ORDER BY b.borrow_date DESC LIMIT 5";
                        $recent_result = $conn_temp->query($recent_sql);
                        
                        if ($recent_result && $recent_result->num_rows > 0): ?>
                            <?php while($activity = $recent_result->fetch_assoc()): ?>
                                <div class='activity-item'>
                                    <span class='activity-text'><strong><?php echo htmlspecialchars($activity['username']); ?></strong> borrowed <em><?php echo htmlspecialchars($activity['book_title']); ?></em> (<?php echo $activity['quantity']; ?> copies)</span>
                                    <span class='activity-time'><?php echo $activity['borrow_date']; ?></span>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="activity-item">No recent borrowing activity</div>
                        <?php endif; 
                        $conn_temp->close();
                        ?>
                    </div>
                </div>

                <div class="recent-activity">
                    <h2>Recent Contact Messages</h2>
                    <div class="activity-list">
                        <?php 
                        $conn_temp = new mysqli('localhost', 'root', '', 'users');
                        $recent_contacts_sql = "SELECT name, email, message, submission_date, status 
                                               FROM contact_submissions 
                                               ORDER BY submission_date DESC LIMIT 5";
                        $recent_contacts_result = $conn_temp->query($recent_contacts_sql);
                        
                        if ($recent_contacts_result && $recent_contacts_result->num_rows > 0): ?>
                            <?php while($contact = $recent_contacts_result->fetch_assoc()): ?>
                                <div class='activity-item'>
                                    <span class='activity-text'>
                                        <strong><?php echo htmlspecialchars($contact['name']); ?></strong> 
                                        (<?php echo $contact['email']; ?>) - 
                                        <?php echo htmlspecialchars(substr($contact['message'], 0, 50)); ?>...
                                    </span>
                                    <span class='activity-time'>
                                        <?php echo $contact['submission_date']; ?>
                                        <span class="status-badge status-<?php echo $contact['status']; ?>">
                                            <?php echo ucfirst($contact['status']); ?>
                                        </span>
                                    </span>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="activity-item">No recent contact messages</div>
                        <?php endif; 
                        $conn_temp->close();
                        ?>
                    </div>
                </div>
            </div>

            <!-- Borrowed Books Tab -->
            <div id="borrowed-books" class="tab-content <?php echo $current_tab === 'borrowed-books' ? 'active' : ''; ?>">
                <div class="section-header">
                    <h2>Currently Borrowed Books</h2>
                    <div class="section-actions">
                        <input type="text" id="search-borrowed" placeholder="Search borrowed books...">
                    </div>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Book Title</th>
                                <th>Quantity</th>
                                <th>Borrow Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($borrowed_result && $borrowed_result->num_rows > 0): ?>
                                <?php while($row = $borrowed_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                        <td><?php echo $row['quantity']; ?></td>
                                        <td><?php echo $row['borrow_date']; ?></td>
                                        <td>
                                            <form method="post" class="action-form">
                                                <input type="hidden" name="return_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to mark this book as returned?')">Return</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7">No books currently borrowed</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Books Management Tab -->
            <div id="books-management" class="tab-content <?php echo $current_tab === 'books-management' ? 'active' : ''; ?>">
                <div class="section-header">
                    <h2>Books Management</h2>
                    <div class="section-actions">
                        <a href="admin.php?tab=add-book" class="btn btn-primary">Add New Book</a>
                        <input type="text" id="search-books" placeholder="Search books...">
                    </div>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cover</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Published</th>
                                <th>ISBN</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($books_result && $books_result->num_rows > 0): ?>
                                <?php while($book = $books_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $book['id']; ?></td>
                                        <td><img src="<?php echo $book['image']; ?>" alt="<?php echo htmlspecialchars($book['name']); ?>" class="book-thumbnail"></td>
                                        <td><?php echo htmlspecialchars($book['name']); ?></td>
                                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                                        <td><?php echo $book['published']; ?></td>
                                        <td><?php echo $book['isbn']; ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="admin.php?tab=add-book&edit=<?php echo $book['id']; ?>" class="btn btn-warning">Edit</a>
                                                <form method="post" class="action-form">
                                                    <input type="hidden" name="delete_book" value="<?php echo $book['id']; ?>">
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7">No books found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Users Management Tab -->
            <div id="users-management" class="tab-content <?php echo $current_tab === 'users-management' ? 'active' : ''; ?>">
                <div class="section-header">
                    <h2>Users Management</h2>
                    <div class="section-actions">
                        <a href="admin.php?tab=add-user" class="btn btn-primary">Add New User</a>
                        <input type="text" id="search-users" placeholder="Search users...">
                    </div>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($users_result && $users_result->num_rows > 0): ?>
                                <?php while($user = $users_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="admin.php?tab=add-user&edit_user=<?php echo $user['id']; ?>" class="btn btn-warning">Edit</a>
                                                <form method="post" class="action-form">
                                                    <input type="hidden" name="delete_user" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4">No users found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Contact Submissions Tab -->
            <div id="contact-submissions" class="tab-content <?php echo $current_tab === 'contact-submissions' ? 'active' : ''; ?>">
                <div class="section-header">
                    <h2>Contact Form Submissions</h2>
                    <div class="section-actions">
                        <input type="text" id="search-contacts" placeholder="Search messages...">
                    </div>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($contact_result && $contact_result->num_rows > 0): ?>
                                <?php while($contact = $contact_result->fetch_assoc()): ?>
                                    <tr class="contact-row <?php echo $contact['status'] === 'new' ? 'new-submission' : ''; ?>">
                                        <td><?php echo $contact['id']; ?></td>
                                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                        <td><a href="mailto:<?php echo $contact['email']; ?>"><?php echo $contact['email']; ?></a></td>
                                        <td><?php echo $contact['phone'] ?: 'N/A'; ?></td>
                                        <td class="message-preview">
                                            <div class="message-text"><?php echo htmlspecialchars(substr($contact['message'], 0, 100)); ?><?php echo strlen($contact['message']) > 100 ? '...' : ''; ?></div>
                                            <?php if (strlen($contact['message']) > 100): ?>
                                                <button type="button" class="btn-view-message" onclick="viewFullMessage(<?php echo $contact['id']; ?>, '<?php echo htmlspecialchars(addslashes($contact['message'])); ?>')">View Full</button>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $contact['submission_date']; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $contact['status']; ?>">
                                                <?php echo ucfirst($contact['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="btn btn-info" onclick="openContactModal(<?php echo $contact['id']; ?>, '<?php echo $contact['status']; ?>', `<?php echo htmlspecialchars($contact['admin_notes'] ?? ''); ?>`)">Manage</button>
                                                <form method="post" class="action-form">
                                                    <input type="hidden" name="delete_contact" value="<?php echo $contact['id']; ?>">
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this contact submission?')">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="8">No contact submissions found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Add Book Tab -->
            <div id="add-book" class="tab-content <?php echo $current_tab === 'add-book' ? 'active' : ''; ?>">
                <div class="section-header">
                    <h2><?php echo isset($_GET['edit']) ? 'Edit Book' : 'Add New Book'; ?></h2>
                </div>
                <div class="form-container">
                    <form method="post" class="book-form">
                        <div class="form-group">
                            <label for="name">Book Title *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="synopsis">Synopsis *</label>
                            <textarea id="synopsis" name="synopsis" rows="4" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="author">Author *</label>
                            <input type="text" id="author" name="author" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="published">Published Year *</label>
                                <input type="number" id="published" name="published" min="1900" max="2030" required>
                            </div>

                            <div class="form-group">
                                <label for="isbn">ISBN *</label>
                                <input type="text" id="isbn" name="isbn" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="image">Image URL *</label>
                            <input type="url" id="image" name="image" required>
                        </div>

                        <div class="form-group">
                            <label for="category">Book Category *</label>
                            <select id="category" name="category" required>
                                <option value="">-- Select Category --</option>
                                <option value="cs">CS BOOKS (Programming, Web, Data, Database)</option>
                                <option value="mis">MIS BOOKS (Business, Management, IT)</option>
                                <option value="chemical">CHEMICAL BOOKS (Chemistry)</option>
                            </select>
                        </div>

                        <button type="submit" name="add_book" class="btn btn-primary"><?php echo isset($_GET['edit']) ? 'Update Book' : 'Add Book'; ?></button>
                        <a href="admin.php?tab=books-management" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>

            <!-- Add User Tab -->
            <div id="add-user" class="tab-content <?php echo $current_tab === 'add-user' ? 'active' : ''; ?>">
                <div class="section-header">
                    <h2><?php echo $editing_user ? 'Edit User' : 'Add New User'; ?></h2>
                </div>
                <div class="form-container">
                    <form method="post" class="user-form">
                        <?php if ($editing_user): ?>
                            <input type="hidden" name="user_id" value="<?php echo $editing_user['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" 
                                   value="<?php echo $editing_user ? htmlspecialchars($editing_user['username']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo $editing_user ? htmlspecialchars($editing_user['email']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password"><?php echo $editing_user ? 'New Password (leave blank to keep current)' : 'Password *'; ?></label>
                            <input type="password" id="password" name="password" <?php echo $editing_user ? '' : 'required'; ?>>
                            <?php if ($editing_user): ?>
                                <small class="form-help">Leave password field empty if you don't want to change it</small>
                            <?php endif; ?>
                        </div>

                        <div class="form-actions">
                            <?php if ($editing_user): ?>
                                <button type="submit" name="edit_user" class="btn btn-primary">Update User</button>
                            <?php else: ?>
                                <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                            <?php endif; ?>
                            <a href="admin.php?tab=users-management" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Management Modal -->
    <div id="contactModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Manage Contact Submission</h3>
                <span class="close" onclick="closeContactModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="post" id="contactStatusForm">
                    <input type="hidden" name="contact_id" id="modal_contact_id">
                    
                    <div class="form-group">
                        <label for="modal_status">Status</label>
                        <select id="modal_status" name="status" class="form-control">
                            <option value="new">New</option>
                            <option value="read">Read</option>
                            <option value="replied">Replied</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="modal_notes">Admin Notes</label>
                        <textarea id="modal_notes" name="admin_notes" rows="4" class="form-control" placeholder="Add internal notes about this submission..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="update_contact_status" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" onclick="closeContactModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Message View Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Full Message</h3>
                <span class="close" onclick="closeMessageModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p id="fullMessageContent"></p>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('search-borrowed')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterTable('borrowed-books', searchTerm);
        });

        document.getElementById('search-books')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterTable('books-management', searchTerm);
        });

        document.getElementById('search-users')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterTable('users-management', searchTerm);
        });

        document.getElementById('search-contacts')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterTable('contact-submissions', searchTerm);
        });

        function filterTable(tabId, searchTerm) {
            const table = document.querySelector(`#${tabId} tbody`);
            if (!table) return;
            
            const rows = table.getElementsByTagName('tr');
            
            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        }

        function openContactModal(contactId, status, notes) {
            console.log('Opening modal for contact:', contactId, status, notes);
            document.getElementById('modal_contact_id').value = contactId;
            document.getElementById('modal_status').value = status;
            document.getElementById('modal_notes').value = notes || '';
            document.getElementById('contactModal').style.display = 'block';
        }

        function closeContactModal() {
            document.getElementById('contactModal').style.display = 'none';
        }

        function viewFullMessage(contactId, message) {
            document.getElementById('fullMessageContent').textContent = message;
            document.getElementById('messageModal').style.display = 'block';
        }

        function closeMessageModal() {
            document.getElementById('messageModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const contactModal = document.getElementById('contactModal');
            const messageModal = document.getElementById('messageModal');
            
            if (event.target === contactModal) {
                closeContactModal();
            }
            if (event.target === messageModal) {
                closeMessageModal();
            }
        }

        // Debug: Check if functions are available
        console.log('Modal functions loaded:', {
            openContactModal: typeof openContactModal,
            closeContactModal: typeof closeContactModal,
            viewFullMessage: typeof viewFullMessage,
            closeMessageModal: typeof closeMessageModal
        });
    </script>
</body>
</html>