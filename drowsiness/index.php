<?php
require_once 'config.php';
// Protect this page — redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userName = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Drowsiness Detection</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: rgba(255,255,255,0.07);
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .topbar span { font-size: 14px; opacity: 0.85; }
        .topbar a {
            color: #1ecbe1;
            text-decoration: none;
            font-size: 14px;
            margin-left: 16px;
        }
        .topbar a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="topbar">
    <span>👤 Welcome, <strong><?= $userName ?></strong></span>
    <div>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<h1>😴 Drowsiness Detection System</h1>
<p>AI-Powered Real-Time Driver Monitoring 🚗</p>

<div class="video-container">
    <video id="video" autoplay></video>
    <canvas id="canvas"></canvas>
</div>

<p id="earValue">Eye Distance: 0</p>
<h2 id="status">Status: Loading...</h2>

<button onclick="startCamera()">Start</button>
<button onclick="stopCamera()">Stop</button>
<button onclick="window.location.href='dashboard.php'">📊 View Dashboard</button>

<!-- MediaPipe Scripts -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh"></script>

<!-- Pass user ID to JS -->
<script>
    const SESSION_USER_ID = <?= (int) $_SESSION['user_id'] ?>;
</script>

<!-- Your JS -->
<script src="script.js"></script>

</body>
</html>
