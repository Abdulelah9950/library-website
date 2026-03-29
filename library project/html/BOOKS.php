<?php
// Start session (if you want login info)
session_start();

// Include database connection
require_once 'connect.php';

// Function to determine category from tags and name
function getCategory($name, $tags) {
    $name_lower = strtolower($name);
    $tags_lower = strtolower($tags);
    
    // CS Books - Programming, Data, Web, etc.
    if (strpos($tags_lower, 'programming') !== false || 
        strpos($tags_lower, 'java') !== false || 
        strpos($tags_lower, 'python') !== false ||
        strpos($tags_lower, 'web') !== false ||
        strpos($tags_lower, 'data') !== false ||
        strpos($tags_lower, 'database') !== false ||
        strpos($name_lower, 'java') !== false ||
        strpos($name_lower, 'python') !== false ||
        strpos($name_lower, 'web') !== false ||
        strpos($name_lower, 'data') !== false ||
        strpos($name_lower, 'database') !== false) {
        return 'cs';
    }
    
    // MIS Books - Management, Business, IT
    if (strpos($tags_lower, 'business') !== false || 
        strpos($tags_lower, 'management') !== false ||
        strpos($tags_lower, 'information technology') !== false ||
        strpos($name_lower, 'management') !== false ||
        strpos($name_lower, 'business') !== false) {
        return 'mis';
    }
    
    // Chemical Books - Chemistry
    if (strpos($tags_lower, 'chemistry') !== false ||
        strpos($name_lower, 'chemistry') !== false ||
        strpos($name_lower, 'organic') !== false ||
        strpos($name_lower, 'inorganic') !== false ||
        strpos($name_lower, 'physical') !== false ||
        strpos($name_lower, 'analytical') !== false) {
        return 'chemical';
    }
    
    return 'all';
}

// Fetch all books
$books = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/book.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Filter</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/dropdown.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
         /* Make the search bars translucent gray and clearly visible on the index page */
        #header-search,
        #body-search,
        .search-container input,
        .search-container1 input {
            /* translucent gray so input stands out on bright/dark hero */
            background: rgba(96, 96, 96, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #ffffff; /* readable text on the gray background */
            padding: 10px 16px; /* taller clickable area */
            height: 44px; /* consistent height */
            line-height: 22px;
            font-size: 16px;
            border-radius: 8px;
            backdrop-filter: blur(6px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
            outline: none;
        }
        #header-search:focus,
        #body-search:focus,
        .search-container input:focus,
        .search-container1 input:focus {
            border-color: rgba(255, 218, 68, 0.95); /* light accent on focus */
            box-shadow: 0 6px 18px rgba(0,0,0,0.45);
        }
        #header-search::placeholder,
        #body-search::placeholder {
            color: rgba(255,255,255,0.85);
        }
        /* ensure the search button aligns nicely with the taller input */
        .search-container .btn,
        .search-container1 .btn {
            margin-left: 8px;
            color: #ffffff;
            background: transparent;
            vertical-align: middle;
            height: 44px;
            line-height: 44px;
            padding: 0 10px;
        }
    </style>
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

    <div class="container">
        <div class="row">
            <div class="filter-list">
                <h3>Filter</h3>
                <button style="color: rgb(0, 0, 0);" class="btn btn-default filter-button active" data-filter="all">All</button>
                <button style="color: rgb(0, 0, 0);" class="btn btn-default filter-button" data-filter="cs">CS BOOKS</button>
                <button style="color: rgb(0, 0, 0);" class="btn btn-default filter-button" data-filter="mis">MIS BOOKS</button>
                <button style="color: rgb(0, 0, 0);" class="btn btn-default filter-button" data-filter="chemical">CHEMICAL BOOKS</button>
            </div>
        </div>
        <div class="row products" id="product-list">
            <?php if ($books && $books->num_rows > 0): ?>
                <?php while ($book = $books->fetch_assoc()): ?>
                <?php 
                    // Get category for this book
                    $category = getCategory($book['name'], $book['tags']);
                ?>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 product filter <?= htmlspecialchars($category) ?>">
                    <a href="product.php?id=<?= $book['id'] ?>">
                        <img src="<?= $book['image'] ?? 'css/img/default.jpg' ?>" title="<?= htmlspecialchars($book['name']) ?>" alt="<?= htmlspecialchars($book['name']) ?>">
                    </a>
                    <div class="info">
                        <div class="name"><?= htmlspecialchars($book['name']) ?></div>
                    </div>
                    <div class="links">
                        <a href="product.php?id=<?= $book['id'] ?>" class="more">See details</a>
                        <a href="#" class="add-to">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Ask to borrow
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- Fallback to hardcoded books if database is empty -->
                <!-- CS Books -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 product filter cs">
                    <a href="product.php?id=1">
                        <img src="css/img/java.jfif" title="Java Essentials" alt="Java Essentials">
                    </a>
                    <div class="info">
                        <div class="name">Java Essentials</div>
                    </div>
                    <div class="links">
                        <a href="product.php?id=1" class="more">See details</a>
                        <a href="#" class="add-to">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Ask to borrow
                        </a>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 product filter cs">
                    <a href="product.php?id=4">
                        <img src="css/img/data.jpg" title="Data Structures and Algorithms" alt="Data Structures and Algorithms">
                    </a>
                    <div class="info">
                        <div class="name">Data Structures and Algorithms</div>
                    </div>
                    <div class="links">
                        <a href="product.php?id=4" class="more">See details</a>
                        <a href="#" class="add-to">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Ask to borrow
                        </a>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 product filter cs">
                    <a href="product.php?id=2">
                        <img src="css/img/python.jpg" title="Python Programming" alt="Python Programming">
                    </a>
                    <div class="info">
                        <div class="name">Python Programming</div>
                    </div>
                    <div class="links">
                        <a href="product.php?id=2" class="more">See details</a>
                        <a href="#" class="add-to">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Ask to borrow
                        </a>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 product filter cs">
                    <a href="product.php?id=3">
                        <img src="css/img/webdev.jpg" title="Web Development Basics" alt="Web Development Basics">
                    </a>
                    <div class="info">
                        <div class="name">Web Development Basics</div>
                    </div>
                    <div class="links">
                        <a href="product.php?id=3" class="more">See details</a>
                        <a href="#" class="add-to">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Ask to borrow
                        </a>
                    </div>
                </div>

                <!-- MIS Books -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 product filter mis">
                    <a href="product.php?id=10">
                        <img src="css/img/mangment.jfif" title="Management Information Systems" alt="Management Information Systems">
                    </a>
                    <div class="info">
                        <div class="name">Management Information Systems</div>
                    </div>
                    <div class="links">
                        <a href="product.php?id=10" class="more">See details</a>
                        <a href="#" class="add-to">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Ask to borrow
                        </a>
                    </div>
                </div>
                <!-- Add more fallback books as needed -->
            <?php endif; ?>
        </div>
    </div>

    <footer class="content-footer">
        <p> Connect with us: </p>
        <ul class="social">
            <li> <a href="https://twitter.com/YICLibrary"> Twitter </a> </li>
            <li> <a href="https://www.facebook.com/YICLibrary"> Facebook </a> </li>
            <li> <a href="https://www.linkedin.com/school/yanbu-industrial-college/"> LinkedIn </a> </li>
        </ul>
    </footer>

    <script>
        $(document).ready(function () {
            // Filter functionality - using the working logic from your first code
            $(".filter-button").click(function () {
                var value = $(this).attr('data-filter');

                // Remove active class from all buttons and add it to the clicked one
                $(".filter-button").removeClass("active");
                $(this).addClass("active");

                if (value === "all") {
                    $(".product").show("1000"); // Show all products
                } else {
                    $(".product").hide("1000"); // Hide all products
                    $(".filter." + value).show("1000"); // Show products with the selected filter
                }
            });

            // Search functionality from the URL
            const urlParams = new URLSearchParams(window.location.search);
            const query = urlParams.get('query');

            if (query) {
                $("#search-bar").val(query); // Set the search input value to the query
                var value = query.toLowerCase(); // Get the search value

                // Hide all products first
                $(".product").hide();

                // Show only the matching products
                $(".product").filter(function() {
                    var productName = $(this).find(".info .name").text().toLowerCase();
                    return productName.indexOf(value) !== -1; // Check if the product name includes the query
                }).show(); // Make only matching products visible
            } 

            // Search functionality in the input
            $("#search-bar").on("keyup", function() {
                var value = $(this).val().toLowerCase(); // Get the search value
                $(".product").filter(function() {
                    var productName = $(this).find(".info .name").text().toLowerCase();
                    $(this).toggle(productName.indexOf(value) > -1); // Show/hide products based on the search term
                });
            });
        });
        // Logout function
        function logout() {
            window.location.href = 'logout.php'; // Redirect to logout.php
        }
    </script>
</body>
</html>
<?php 
if (isset($conn)) {
    $conn->close(); 
}
?>