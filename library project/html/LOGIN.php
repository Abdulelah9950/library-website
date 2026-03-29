<?php
// Include database connection
require_once 'connect.php';

// User registration functionality
function register($username, $email, $password) {
    global $conn;

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "registered successfully. Please log in."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
    }

    $stmt->close();
}

// User login functionality
function login($username, $password) {
    global $conn;

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    // Check if the user exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            // Store username in session
            $_SESSION['username'] = $username;
            // Set admin flag in session when the admin user logs in
            if ($username === "admin") {
                $_SESSION['is_admin'] = true;
            } else {
                // Ensure flag is unset for non-admins
                if (isset($_SESSION['is_admin'])) {
                    unset($_SESSION['is_admin']);
                }
            }

            // Return JSON response with username and redirect target
            if ($username === "admin") {
                // Admin user
                echo json_encode(["success" => true, "username" => $username, "redirect" => "admin.php"]);
            } else {
                // Regular user
                echo json_encode(["success" => true, "username" => $username, "redirect" => "index.html"]);
            }
            $stmt->close();
            exit(); // Exit after sending the response
        } else {
            echo json_encode(["success" => false, "message" => "Invalid password."]);
            $stmt->close();
            exit();
        }
    } else {
        echo json_encode(["success" => false, "message" => "No user found with that username."]);
        $stmt->close();
        exit();
    }
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    register($username, $email, $password);
    exit(); // ensure we stop here so only JSON is returned for AJAX
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    login($username, $password);
}

// Close the connection
$conn->close();
?>

<!-- Simple HTML form for registration and login -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration and Login</title>
    <style>
        /* Theme: navy primary color, white page background, black text where previously yellow */
        :root{--navy:#0a2340;--navy-2:#002a57;--card:#ffffff;--accent:#000000}
        *{box-sizing:border-box}
        html,body{height:100%;}
        body{
            margin:0;display:flex;align-items:center;justify-content:center;padding:24px;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
            background: #ffffff; /* white page background */
            color:#000000; /* main text black */
        }
        .auth-card{width:100%;max-width:420px;background:var(--card);border-radius:12px;padding:26px;border:1px solid rgba(0,0,0,0.06);box-shadow:0 6px 22px rgba(12,23,40,0.06)}
        h2#formTitle{margin:0 0 12px 0;font-size:20px;font-weight:700;color:var(--accent)}
        .brand-sub{color:rgba(0,0,0,0.7);margin-bottom:18px;font-size:14px}
        form{display:flex;flex-direction:column;gap:12px}
        input[type="text"],input[type="email"],input[type="password"]{height:44px;padding:8px 12px;border-radius:8px;border:1px solid rgba(0,0,0,0.12);background:transparent;color:#000}
        input::placeholder{color:rgba(0,0,0,0.45)}
        input:focus{outline:none;border-color:var(--navy);box-shadow:0 6px 18px rgba(10,34,64,0.06)}
        .btn-primary{height:44px;border-radius:8px;border:0;background:linear-gradient(90deg,var(--navy-2), #003f6b);color:#fff;font-weight:700;cursor:pointer}
        .btn-primary:active{transform:translateY(1px)}
        .toggle-button{background:none;border:none;color:var(--navy);text-decoration:underline;cursor:pointer;padding:6px 0;align-self:flex-start}
        .hidden{display:none}
        #form-feedback{margin-bottom:12px}
        .alert{padding:12px;border-radius:8px;margin-bottom:12px;font-size:14px}
        .alert.success{background:#e6f7ed;color:#0b5d3a}
        .alert.error{background:#ffe9e9;color:#8a1f1f}
        @media(max-width:420px){.auth-card{padding:18px}}
    </style>
    <script>
        function showLogin(){
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('registerForm').classList.add('hidden');
            document.getElementById('form-feedback').innerHTML = '';
        }
        function showRegister(){
            document.getElementById('registerForm').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('form-feedback').innerHTML = '';
        }
        // Login via AJAX
        function handleLogin(event){
            event.preventDefault();
            const username = document.querySelector('#loginForm input[name="username"]').value;
            const password = document.querySelector('#loginForm input[name="password"]').value;
            fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}&login=1`,cache:'no-store'})
            .then(r=>r.json())
            .then(data=>{if(data.success){window.location.href=data.redirect;}else{document.getElementById('form-feedback').innerHTML=`<div class="alert error">${data.message}</div>`}})
            .catch(err=>{document.getElementById('form-feedback').innerHTML=`<div class="alert error">Network error. Try again.</div>`;console.error(err)});
        }
        // AJAX registration with inline feedback
        function handleRegister(event){
            event.preventDefault();
            const form = document.getElementById('registerForm');
            const username = form.querySelector('input[name="username"]').value;
            const email = form.querySelector('input[name="email"]').value;
            const password = form.querySelector('input[name="password"]').value;
            const fb = document.getElementById('form-feedback');
            fb.innerHTML = '';
            fetch('',{
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:`username=${encodeURIComponent(username)}&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}&register=1`,
                cache:'no-store'
            }).then(r=>r.json()).then(data=>{
                if(data.success){
                    fb.innerHTML = `<div class="alert success">${data.message || 'Registered successfully.'}</div>`;
                    setTimeout(()=>{ showLogin(); document.querySelector('#loginForm input[name="username"]').value = username; fb.innerHTML=''; },1400);
                } else {
                    fb.innerHTML = `<div class="alert error">${data.message || 'Registration failed.'}</div>`;
                }
            }).catch(err=>{ fb.innerHTML = `<div class="alert error">Network error. Try again.</div>`; console.error(err); });
        }
    </script>
</head>
<body>
<div class="auth-card">
    <div id="form-feedback" aria-live="polite"></div>
    <h2 id="formTitle">YIC Library</h2>
    <div class="brand-sub">Access the library catalog and your account</div>

    <!-- Login Form -->
    <form id="loginForm" method="POST" action="" onsubmit="handleLogin(event)">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input class="btn-primary" type="submit" name="login" value="Login">
        <button type="button" class="toggle-button" onclick="showRegister()">New here? Register here</button>
    </form>

    <!-- Registration Form -->
    <form id="registerForm" method="POST" action="" class="hidden" onsubmit="handleRegister(event)">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input class="btn-primary" type="submit" name="register" value="Register">
        <button type="button" class="toggle-button" onclick="showLogin()">Already have an account? Login here</button>
    </form>
</div>
</body>
</html>