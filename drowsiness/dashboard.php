<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userName = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Drowsiness System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #0f2027, #2c5364);
            color: white;
            padding: 20px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .topbar a {
            color: #1ecbe1;
            text-decoration: none;
            font-size: 14px;
            margin-left: 14px;
        }
        h1 { text-align: center; margin-bottom: 20px; }
        .cards {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .card {
            background: rgba(255,255,255,0.08);
            padding: 20px;
            border-radius: 12px;
            width: 200px;
            text-align: center;
            margin: 10px;
        }
        .card h2 { margin: 10px 0; font-size: 28px; }
        .graph-container {
            margin: 20px auto;
            width: 90%;
            max-width: 800px;
        }
        canvas {
            background: rgba(255,255,255,0.05);
            padding: 10px;
            border-radius: 10px;
        }
        .back-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 25px;
            border: none;
            border-radius: 20px;
            background: #1ecbe1;
            cursor: pointer;
            color: #0f2027;
            font-weight: bold;
            font-size: 15px;
        }
        .back-btn:hover { background: #17a9bd; }
        .loading { text-align: center; opacity: 0.6; font-size: 14px; }
        @media (max-width: 600px) {
            .cards { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <span>👤 <?= $userName ?></span>
    <div>
        <a href="index.php">🚗 Monitoring</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<h1>📊 User Dashboard</h1>

<!-- DAILY REPORT -->
<div class="cards">
    <div class="card">
        <h3>🚨 Alerts Today</h3>
        <h2 id="alertsToday">…</h2>
    </div>
    <div class="card">
        <h3>😴 Drowsy Time</h3>
        <h2 id="drowsyTime">…</h2>
    </div>
    <div class="card">
        <h3>🟢 Status</h3>
        <h2>Active</h2>
    </div>
</div>

<!-- WEEKLY GRAPH -->
<div class="graph-container">
    <h2>📈 Weekly Report</h2>
    <p class="loading" id="weeklyLoading">Loading data…</p>
    <canvas id="weeklyChart" style="display:none;"></canvas>
</div>

<!-- MONTHLY GRAPH -->
<div class="graph-container">
    <h2>📉 Monthly Report</h2>
    <p class="loading" id="monthlyLoading">Loading data…</p>
    <canvas id="monthlyChart" style="display:none;"></canvas>
</div>

<button class="back-btn" onclick="window.location.href='index.php'">⬅ Back to Monitoring</button>

<script>
async function loadDashboard() {
    try {
        const res  = await fetch('get_dashboard.php');
        const data = await res.json();

        if (!data.success) {
            console.error(data.message);
            return;
        }

        // Cards
        document.getElementById('alertsToday').textContent = data.alerts_today;
        document.getElementById('drowsyTime').textContent  = data.drowsy_minutes + ' min';

        // Weekly chart
        document.getElementById('weeklyLoading').style.display  = 'none';
        document.getElementById('weeklyChart').style.display    = 'block';
        new Chart(document.getElementById('weeklyChart'), {
            type: 'line',
            data: {
                labels:   data.weekly_labels,
                datasets: [{
                    label:       'Drowsy Alerts',
                    data:        data.weekly_data,
                    borderColor: '#1ecbe1',
                    backgroundColor: 'rgba(30,203,225,0.15)',
                    borderWidth: 2,
                    tension:     0.3,
                    fill: true
                }]
            },
            options: {
                plugins: { legend: { labels: { color: 'white' } } },
                scales: {
                    x: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                    y: { ticks: { color: 'white', stepSize: 1 }, grid: { color: 'rgba(255,255,255,0.1)' }, beginAtZero: true }
                }
            }
        });

        // Monthly chart
        document.getElementById('monthlyLoading').style.display = 'none';
        document.getElementById('monthlyChart').style.display   = 'block';
        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels:   data.monthly_labels,
                datasets: [{
                    label:           'Drowsy Alerts',
                    data:            data.monthly_data,
                    backgroundColor: 'rgba(30,203,225,0.5)',
                    borderColor:     '#1ecbe1',
                    borderWidth:     2,
                    borderRadius:    6
                }]
            },
            options: {
                plugins: { legend: { labels: { color: 'white' } } },
                scales: {
                    x: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                    y: { ticks: { color: 'white', stepSize: 1 }, grid: { color: 'rgba(255,255,255,0.1)' }, beginAtZero: true }
                }
            }
        });

    } catch (err) {
        console.error('Dashboard load failed:', err);
    }
}

loadDashboard();
</script>

</body>
</html>
