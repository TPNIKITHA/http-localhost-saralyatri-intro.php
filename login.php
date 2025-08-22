<?php
session_start();
require_once 'db.php';

$login_error = '';

if (isset($_POST['login'])) {
    $email = strtolower(trim($_POST['mail']));
    $password = $_POST['pass'];
    
    if (!empty($email) && !empty($password)) {
        // Debug: Show what we're searching for
        error_log("Attempting login for email: $email");
        
        $stmt = $con->prepare("SELECT * FROM users WHERE LOWER(email) = ?");
        if (!$stmt) {
            error_log("Prepare failed: " . $con->error);
            $login_error = 'Database error';
        } else {
            $stmt->bind_param("s", $email);
            if (!$stmt->execute()) {
                error_log("Execute failed: " . $stmt->error);
                $login_error = 'Database error';
            } else {
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    
                    // Debug output
                    error_log("User found: " . print_r($user, true));
                    error_log("Stored hash: " . $user['password']);
                    error_log("Verify result: " . (password_verify($password, $user['password']) ? 'true' : 'false'));
                    
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['name'] = $user['name'];
                        $_SESSION['phone'] = $user['phone'];
                        $_SESSION['user_type'] = $user['user_type'];
                        
                        // Debug: Verify session variables
                        error_log("Session set: " . print_r($_SESSION, true));
                        
                        header("Location:saral_yatri.php");
                        exit();
                    }
                }
                $login_error = 'Incorrect email or password';
            }
        }
    } else {
        $login_error = 'Please fill all fields';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Saral Yatri</title>
    <style>
        /* Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(rgba(182, 16, 166, 0.3), rgba(41, 27, 62, 0.3)),
                url('images/signup-bg.png');
            color: #333;
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 20px;
            animation: fadeIn 0.5s ease-out;
        }

        .login-container h1 {
            color: #10043c;
            font-size: 2rem;
            margin-bottom: 10px;
            text-align: center;
        }

        .login-container h4 {
            color: #666;
            font-weight: normal;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Form Elements */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: 500;
            color: #444;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #10043c;
            outline: none;
        }

        input[type="submit"] {
            background: #10043c;
            color: white;
            border: none;
            padding: 14px;
            margin-top: 25px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background: #1a0569;
        }

        .error-message {
            color: #dc3545;
            margin: 10px 0;
            text-align: center;
        }

        /* Footer Link */
        .login-container p {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
            text-align: center;
        }

        .login-container a {
            color: #10043c;
            text-decoration: none;
            font-weight: 500;
        }

        .login-container a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .login-container {
                padding: 20px;
                margin: 15px;
            }
            
            .login-container h1 {
                font-size: 1.8rem;
            }
            
            .login-container h4 {
                font-size: 1rem;
            }
            
            input[type="email"],
            input[type="password"],
            input[type="submit"] {
                padding: 10px;
                font-size: 14px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Login</h1>
        <?php if (!empty($login_error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label>Email</label>
            <input type="email" name="mail" required>
            <label>Password</label>
            <input type="password" name="pass" required>
            <input type="submit" name="login" value="Login">
        </form>
        <p>Don't have an account? <a href="signup.php">Sign Up here</a></p>
    </div>
</body>
</html>