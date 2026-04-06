<?php
require_once 'config.php';

// Already logged in → go to main page
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Drowsiness System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #0f2027, #2c5364);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: rgba(255,255,255,0.05);
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            backdrop-filter: blur(10px);
        }
        h2 { text-align: center; margin-bottom: 10px; }
        .subtitle {
            text-align: center;
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            outline: none;
            box-sizing: border-box;
            background: rgba(255,255,255,0.9);
            color: #333;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 20px;
            background: #1ecbe1;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
        }
        button:hover { background: #17a9bd; }
        .link { text-align: center; margin-top: 12px; }
        a { color: #1ecbe1; text-decoration: none; }
        .error {
            background: rgba(255,80,80,0.25);
            border: 1px solid #ff5050;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 12px;
            font-size: 14px;
            text-align: center;
        }
        .demo-box {
            background: rgba(255,255,255,0.07);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12px;
            margin-top: 14px;
            opacity: 0.8;
        }
        @media (max-width: 500px) { .container { width: 90%; } }
    </style>
</head>
<body>
<div class="container">
    <h2>🔐 Login</h2>
    <p class="subtitle">AI-Based Driver Monitoring System 🚗</p>

    <?php if ($error): ?>
        <div class="error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="email"    name="email"    placeholder="Enter Email"    required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>

    <div class="link">
        Don't have an account? <a href="register.php">Register</a>
    </div>

    <div class="demo-box">
        🧪 <strong>Demo account:</strong><br>
        Email: demo@drowsy.com<br>
        Password: password
    </div>
</div>
</body>
</html>
