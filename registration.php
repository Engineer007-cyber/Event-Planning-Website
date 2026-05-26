<?php 
include 'config.php'; 

$message = '';
$messageType = ''; // 'error' or 'success'

// Handle Login
if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM Users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['Password'])) {
            $_SESSION['User_id'] = $user['User_Id'];
            $_SESSION['Role'] = $user['Role'];
            $_SESSION['Full_Name'] = $user['Full_Name'];

            if ($user['Role'] === 'admin') {
                header("Location: AdminDashboard.php");
                exit();
            } else if ($user['Role'] === 'organizer') {
                header("Location: OrganizerDashboard.php");
                exit();
            }
            header("Location: Booking.php");
            exit();
        } else {
            $message = "Invalid email or password.";
            $messageType = "error";
        }
    } else {
        $message = "User not found. Please create an account.";
        $messageType = "error";
    }
}

// Handle Signup
if(isset($_POST['signup'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        $message = "Passwords do not match!";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare("SELECT * FROM Users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $checkResult = $stmt->get_result();

        if($checkResult->num_rows > 0){
            $message = "Email already exists!";
            $messageType = "error";
        } else {
            // Workaround for User_Id not being AUTO_INCREMENT: get the next ID
            $idResult = $conn->query("SELECT MAX(User_Id) as max_id FROM Users");
            $nextId = 1;
            if ($idRow = $idResult->fetch_assoc()) {
                $nextId = $idRow['max_id'] + 1;
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO Users (User_Id, Full_Name, Email, Phone, Password, Role) VALUES (?, ?, ?, ?, ?, 'attendee')");
            $stmt->bind_param("issss", $nextId, $username, $email, $phone, $hashed_password);

            if($stmt->execute()){
                $message = "Registration successful! You can now login.";
                $messageType = "success";
            } else {
                $message = "Error: " . $stmt->error;
                $messageType = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="fonts/css/all.css">
    <link rel="stylesheet" href="index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Login & Sign Up - Festive</title>
    <style>
        .registration {
            position: relative;
            min-height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2070&auto=format&fit=crop') no-repeat center center/cover;
            padding: 100px 20px 20px;
        }

        .register-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(13, 32, 95, 0.7);
        }

        .auth-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
        }

        .auth-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h1 {
            font-size: 2rem;
            color: rgba(13, 32, 95, 0.7);
            margin-bottom: 10px;
        }

        .auth-header p {
            color: gray;
            font-size: 0.95rem;
        }

        .auth-tabs {
            display: flex;
            margin-bottom: 30px;
            background: lavender;
            border-radius: 10px;
            padding: 5px;
        }

        .auth-tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            color: rgba(13, 32, 95, 0.7);
        }

        .auth-tab.active {
            background: white;
            color: coral;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .auth-form {
            display: none;
        }

        .auth-form.active {
            display: block;
        }

        .auth-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: rgba(13, 32, 95, 0.7);
        }

        .auth-form label i {
            margin-right: 8px;
            color: coral;
        }

        .auth-form input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .auth-form input:focus {
            outline: none;
            border-color: coral;
            box-shadow: 0 0 0 3px rgba(255, 127, 80, 0.1);
        }

        .auth-form input::placeholder {
            color: #aaa;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: gray;
        }

        .remember-me input {
            width: auto;
            margin-bottom: 0;
        }

        .forgot-password {
            color: coral;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .auth-submit {
            width: 100%;
            padding: 14px;
            background: coral;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .auth-submit:hover {
            background: rgb(255, 102, 0);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.4);
        }

        .auth-divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #aaa;
            font-size: 0.9rem;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }

        .auth-divider span {
            padding: 0 15px;
        }

        .social-login {
            display: flex;
            gap: 15px;
        }

        .social-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1rem;
        }

        .social-btn:hover {
            border-color: coral;
            background: rgba(255, 127, 80, 0.05);
        }

        .social-btn i {
            font-size: 1.2rem;
        }

        .social-btn.google i {
            color: #DB4437;
        }

        .social-btn.facebook i {
            color: #4267B2;
        }

        .auth-footer {
            text-align: center;
            margin-top: 25px;
            color: gray;
            font-size: 0.9rem;
        }

        .auth-footer a {
            color: coral;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .auth-card {
                padding: 30px 20px;
            }

            .auth-header h1 {
                font-size: 1.5rem;
            }

            .social-login {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    
<header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo"> Festive</a>
            <ul class="menu">
                <li class="item"><a href="#" class="link active">Home</a></li>
                <li class="item"><a href="event.php" class="link">Events</a></li>
                <li class="item"><a href="about.php" class="link">About</a></li>
                <li class="item"><a href="gallery.php" class="link">Gallery</a></li>
                <li class="item"><a href="contact.php" class="link">Contact</a></li>
            </ul>
            <div class="media-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    
    </header>


    <section class="registration">
        <div class="register-overlay"></div>
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <h1>Welcome to Festive</h1>
                    <p>Create unforgettable event experiences</p>
                </div>

                <div class="auth-tabs">
                    <div class="auth-tab active" data-tab="login">Login</div>
                    <div class="auth-tab" data-tab="signup">Sign Up</div>
                </div>

                <!-- Login Form -->
                <form class="auth-form active" id="login-form" method="POST">
                    <?php if($message && $messageType == 'error'): ?>
                        <div class="alert" style="color: #f87171; margin-bottom: 20px; text-align: center; font-size: 0.9rem;"><?php echo $message; ?></div>
                    <?php elseif($message && $messageType == 'success'): ?>
                        <div class="success" style="color: #4ade80; margin-bottom: 20px; text-align: center; font-size: 0.9rem;"><?php echo $message; ?></div>
                    <?php endif; ?>
                    
                    <label for="login-email"><i class="fa-solid fa-envelope"></i>Email</label>
                    <input type="email" id="login-email" name="email" placeholder="Enter your email" required>
                    <label for="login-password"><i class="fa-solid fa-key"></i>Password</label>
                    <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember">
                            Remember me
                        </label>
                        <a href="#" class="forgot-password">Forgot Password?</a>
                    </div>
                    <button type="submit" name="login" class="auth-submit">Login</button>
                </form>

                <!-- Sign Up Form -->
                <form class="auth-form" id="signup-form" method="POST">
                    <label for="signup-name"><i class="fa-solid fa-user"></i>Full Name</label>
                    <input type="text" id="signup-name" name="username" placeholder="Enter your full name" required>
                    <label for="signup-email"><i class="fa-solid fa-envelope"></i>Email</label>
                    <input type="email" id="signup-email" name="email" placeholder="Enter your email" required>
                    <label for="signup-phone"><i class="fa-solid fa-phone"></i>Phone Number</label>
                    <input type="tel" id="signup-phone" name="phone" placeholder="Enter your phone number">
                    <label for="signup-password"><i class="fa-solid fa-key"></i>Password</label>
                    <input type="password" id="signup-password" name="password" placeholder="Create a password" required>
                    <label for="signup-confirm-password"><i class="fa-solid fa-key"></i>Confirm Password</label>
                    <input type="password" id="signup-confirm-password" name="confirm_password" placeholder="Confirm your password" required>
                    <button type="submit" name="signup" class="auth-submit">Create Account</button>
                </form>

                <div class="auth-divider">
                    <span>or continue with</span>
                </div>

                <div class="social-login">
                    <button class="social-btn google">
                        <i class="fa-brands fa-google"></i>
                        Google
                    </button>
                    <button class="social-btn facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                        Facebook
                    </button>
                </div>

                <div class="auth-footer">
                    <p>By continuing, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></p>
                </div>
            </div>
        </div>
    </section>

    <script src="index.js"></script>
    <script>
        const authTabs = document.querySelectorAll('.auth-tab');
        const authForms = document.querySelectorAll('.auth-form');

        authTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetTab = tab.dataset.tab;

                authTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                authForms.forEach(form => {
                    form.classList.remove('active');
                    if (form.id === `${targetTab}-form`) {
                        form.classList.add('active');
                    }
                });
            });
        });

        document.getElementById('signup-form').addEventListener('submit', (e) => {
            const password = document.getElementById('signup-password').value;
            const confirmPassword = document.getElementById('signup-confirm-password').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return;
            }
        });
    </script>
</body>
</html>