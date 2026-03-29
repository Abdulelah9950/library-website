<?php
// Include database connection
require_once 'connect.php';

// Retrieve product ID from query string
$productId = $_GET['id'];

// Fetch product details from the database
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <link rel="stylesheet" href="css/product.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/header.css">
    <title><?php echo htmlspecialchars($product['name']); ?> - YIC Library</title>
    <link rel="stylesheet" href="productss.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script>
        function searchBooks(query) {
            if (query) {
                window.location.href = "books.php?query=" + encodeURIComponent(query);
            } else {
                alert("Please enter a BOOK NAME.");
            }
        }
    </script>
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
        <a href="books.php">BOOKS</a>
        <a href="about.html">ABOUT</a>
        <a href="contact.html">CONTACT</a>
        <span id="welcome-message" style="position: relative;"></span>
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

<main class="page-wrapper">
    <section class="product-wrapper">
        <aside class="product-img-wrapper">
            <img id="mainImage" src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> Book Cover">
            <div class="thumbnails">
                <img class="thumbnail" src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> Book Cover">
            </div>
        </aside>
        <article style="color: black;" class="product-img-wrapper">
            <div class="eyelid">Now Available</div>
            <div class="product-heading">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            </div>
            <div class="tags"><?php echo htmlspecialchars($product['tags']); ?></div>
            <h5>Synopsis</h5>
            <p>
                "<?php echo htmlspecialchars($product['synopsis']); ?>"
                <br><br>
                Author: <?php echo htmlspecialchars($product['author']); ?>
                <br>
                Published: <?php echo htmlspecialchars($product['published']); ?>
                <br>
                ISBN: <?php echo htmlspecialchars($product['isbn']); ?>
            </p>
            
            <!-- Success Message (hidden by default) -->
            <div id="success-message" class="success-message"></div>
            
            <div class="ticket-sales-container">
                <div>
                    <label for="ticket-quantity">Quantity:</label>
                    <select id="ticket-quantity" name="ticket-quantity">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                    </select>
                </div>
                <button class="btn" id="add-to-cart" data-available="true">Borrow</button>
            </div>
        </article>
    </section>
</main>

<!-- Error Dialog -->
<dialog id="errorDialog">
    <img width="200px" src="https://i.ibb.co/B2S9rkV/on-no.png" alt="Error">
    <h3 id="error-message"></h3>
    <button class="btn" autofocus>Close</button>
</dialog>

<!-- Login Prompt Modal -->
<dialog id="loginPromptModal" class="login-modal">
    <img width="80px" src="https://cdn-icons-png.flaticon.com/512/1828/1828304.png" alt="Login Required">
    <h3>Login Required</h3>
    <p>You need to be logged in to borrow books from our library. Please login to continue with your borrowing process.</p>
    <div class="modal-buttons">
        <button class="btn-primary" onclick="redirectToLogin()">Login Now</button>
        <button class="btn-secondary" onclick="closeLoginPrompt()">Continue Browsing</button>
    </div>
</dialog>

<footer class="content-footer">
    <p>Connect with us:</p>
    <ul class="social">
        <li><a href="https://twitter.com/YICLibrary">Twitter</a></li>
        <li><a href="https://www.facebook.com/YICLibrary">Facebook</a></li>
        <li><a href="https://www.linkedin.com/school/yanbu-industrial-college/">LinkedIn</a></li>
    </ul>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // We'll check server-side session for login status
    let sessionUser = null;
    const welcomeMessage = document.getElementById('welcome-message');
    const loginLink = document.getElementById('login-link');
    const logoutLink = document.getElementById('logout-link');
    const loginPromptModal = document.getElementById('loginPromptModal');
    const errorDialog = document.getElementById('errorDialog');
    const successMessage = document.getElementById('success-message');

    // Query session state from server
    fetch('check_session.php')
        .then(res => res.json())
        .then(data => {
            if (data.logged_in) {
                sessionUser = { username: data.username };
                welcomeMessage.innerText = `Hello, ${data.username}`;
                loginLink.style.display = 'none';
                logoutLink.style.display = 'inline';
            } else {
                welcomeMessage.innerText = '';
                loginLink.style.display = 'inline';
                logoutLink.style.display = 'none';
            }
        })
        .catch(err => {
            console.error('Session check failed', err);
        });

    // Logout function (server-side)
    window.logout = () => {
        // Call logout.php which destroys the session and redirects
        window.location.href = 'logout.php';
    };

    // Login prompt functions
    window.redirectToLogin = () => {
        loginPromptModal.close();
        window.location.href = "LOGIN.php";
    };

    window.closeLoginPrompt = () => {
        loginPromptModal.close();
    };

    // Handle item borrowing with AJAX
    const isAvailable = document.querySelector("#add-to-cart").dataset.available === "true";
    const showButton = document.querySelector("#add-to-cart");
    const errorMessage = document.querySelector("#error-message");
    const closeButton = document.querySelector("#errorDialog button");

    showButton.addEventListener("click", () => {
        // Check if user is logged in via server session
        fetch('check_session.php')
            .then(res => res.json())
            .then(sess => {
                if (!sess.logged_in) {
                    loginPromptModal.showModal();
                    return;
                }

                // user is logged in, proceed with borrowing
                const quantity = document.getElementById("ticket-quantity").value;
                const username = sess.username;
                const bookId = <?php echo $product['id']; ?>;

                // Show loading state
                showButton.textContent = 'Borrowing...';
                showButton.disabled = true;

                fetch('borrow.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `username=${encodeURIComponent(username)}&quantity=${quantity}&book_id=${bookId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        successMessage.textContent = data.message;
                        successMessage.style.display = 'block';
                        successMessage.style.background = '#d4edda';
                        successMessage.style.color = '#155724';
                        successMessage.style.border = '1px solid #c3e6cb';

                        // Reset button after delay
                        setTimeout(() => {
                            showButton.textContent = 'Borrow';
                            showButton.disabled = false;
                        }, 2000);

                        // Hide success message after 5 seconds
                        setTimeout(() => {
                            successMessage.style.display = 'none';
                        }, 5000);

                    } else {
                        // Show error message
                        successMessage.textContent = data.message;
                        successMessage.style.display = 'block';
                        successMessage.style.background = '#f8d7da';
                        successMessage.style.color = '#721c24';
                        successMessage.style.border = '1px solid #f5c6cb';

                        // Reset button
                        showButton.textContent = 'Borrow';
                        showButton.disabled = false;

                        // Hide error message after 5 seconds
                        setTimeout(() => {
                            successMessage.style.display = 'none';
                        }, 5000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    errorMessage.textContent = "An unexpected error occurred. Please try again.";
                    errorDialog.showModal();

                    // Reset button
                    showButton.textContent = 'Borrow';
                    showButton.disabled = false;
                });

            })
            .catch(err => {
                console.error('Session check failed', err);
                loginPromptModal.showModal();
            });
    });

    // Close error dialog on button click
    closeButton.addEventListener("click", () => {
        errorDialog.close();
    });

    // Close modals when clicking outside
    loginPromptModal.addEventListener('click', (event) => {
        if (event.target === loginPromptModal) {
            loginPromptModal.close();
        }
    });

    errorDialog.addEventListener('click', (event) => {
        if (event.target === errorDialog) {
            errorDialog.close();
        }
    });
});

// Thumbnail switching functionality
document.querySelectorAll(".thumbnail").forEach((item) => {
    item.addEventListener("click", function () {
        document.querySelectorAll(".thumbnail").forEach((thumb) => {
            thumb.classList.remove("active");
        });
        this.classList.add("active");
        document.getElementById("mainImage").src = this.src;
    });
});

// Keyboard accessibility for modals
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.getElementById('loginPromptModal').close();
        document.getElementById('errorDialog').close();
    }
});

// Logout function
function logout() {
    window.location.href = 'logout.php'; // Redirect to logout.php
}
</script>
</body>
</html>