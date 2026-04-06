<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name           = trim($_POST['name'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $password       = $_POST['password'] ?? '';
    $phone          = trim($_POST['phone'] ?? '');
    $emergencyEmail = trim($_POST['emergency_email'] ?? '');

    // Validate
    if (!$name || !$email || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            // Hash password and insert
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt2 = $conn->prepare(
                "INSERT INTO users (name, email, password, phone, emergency_email) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt2->bind_param('sssss', $name, $email, $hashedPassword, $phone, $emergencyEmail);

            if ($stmt2->execute()) {
                $success = 'Registration successful! You can now log in.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Drowsiness System</title>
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
            min-height: 100vh;
        }
        .container {
            background: rgba(255,255,255,0.05);
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            backdrop-filter: blur(10px);
        }
        h2 { text-align: center; margin-bottom: 20px; }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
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
        .link { text-align: center; margin-top: 10px; }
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
        .success {
            background: rgba(30,203,100,0.2);
            border: 1px solid #1ecb64;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 12px;
            font-size: 14px;
            text-align: center;
        }
        label { font-size: 12px; opacity: 0.7; margin-top: 6px; display: block; }
        @media (max-width: 500px) { .container { width: 90%; } }
    </style>
</head>
<body>
<div class="container">
    <h2>🚗 Register</h2>

    <?php if ($error): ?>
        <div class="error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success">✅ <?= htmlspecialchars($success) ?> <a href="login.php">Login →</a></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <input type="text"     name="name"             placeholder="Full Name *"          required>
        <input type="email"    name="email"            placeholder="Email *"              required>
        <input type="password" name="password"         placeholder="Password (min 6) *"  required>

        <label>Emergency Contact Info</label>
        <input type="tel"      name="phone"            placeholder="Emergency Phone Number">
        <input type="email"    name="emergency_email"  placeholder="Emergency Email">

        <button type="submit">Register</button>
    </form>

    <div class="link">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>
</body>
</html>
