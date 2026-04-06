<?php
// ============================================
// get_dashboard.php — Returns real stats as JSON
// ============================================
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$userId = (int) $_SESSION['user_id'];

// ---- Alerts today ----
$todayQuery = $conn->prepare(
    "SELECT COUNT(*) AS cnt FROM alerts WHERE user_id = ? AND DATE(alert_time) = CURDATE()"
);
$todayQuery->bind_param('i', $userId);
$todayQuery->execute();
$todayResult = $todayQuery->get_result()->fetch_assoc();
$alertsToday = (int) $todayResult['cnt'];

// ---- Weekly data (last 7 days, grouped by day) ----
$weeklyQuery = $conn->prepare("
    SELECT DAYNAME(alert_time) AS day_name, COUNT(*) AS cnt
    FROM alerts
    WHERE user_id = ?
      AND alert_time >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(alert_time), DAYNAME(alert_time)
    ORDER BY DATE(alert_time) ASC
");
$weeklyQuery->bind_param('i', $userId);
$weeklyQuery->execute();
$weeklyRows = $weeklyQuery->get_result()->fetch_all(MYSQLI_ASSOC);

// Build ordered Mon-Sun arrays
$dayOrder  = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$weekMap   = array_fill_keys($dayOrder, 0);
foreach ($weeklyRows as $row) {
    $weekMap[$row['day_name']] = (int) $row['cnt'];
}
$weeklyLabels = array_keys($weekMap);
$weeklyData   = array_values($weekMap);

// ---- Monthly data (current month, grouped by week period) ----
$monthlyQuery = $conn->prepare("
    SELECT
        CASE
            WHEN DAY(alert_time) BETWEEN 1  AND 7  THEN 'Week 1'
            WHEN DAY(alert_time) BETWEEN 8  AND 14 THEN 'Week 2'
            WHEN DAY(alert_time) BETWEEN 15 AND 21 THEN 'Week 3'
            WHEN DAY(alert_time) BETWEEN 22 AND 28 THEN 'Week 4'
            ELSE 'Week 5'
        END AS period,
        COUNT(*) AS cnt
    FROM alerts
    WHERE user_id = ?
      AND MONTH(alert_time) = MONTH(CURDATE())
      AND YEAR(alert_time)  = YEAR(CURDATE())
    GROUP BY period
    ORDER BY MIN(alert_time)
");
$monthlyQuery->bind_param('i', $userId);
$monthlyQuery->execute();
$monthlyRows = $monthlyQuery->get_result()->fetch_all(MYSQLI_ASSOC);

$monthlyLabels = array_column($monthlyRows, 'period');
$monthlyData   = array_map('intval', array_column($monthlyRows, 'cnt'));

// Defaults if no data yet
if (empty($monthlyLabels)) {
    $monthlyLabels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
    $monthlyData   = [0, 0, 0, 0];
}

echo json_encode([
    'success'        => true,
    'user_name'      => $_SESSION['user_name'],
    'alerts_today'   => $alertsToday,
    'drowsy_minutes' => round($alertsToday * 0.5, 1), // ~30s per alert
    'weekly_labels'  => $weeklyLabels,
    'weekly_data'    => $weeklyData,
    'monthly_labels' => $monthlyLabels,
    'monthly_data'   => $monthlyData,
]);

$conn->close();
?>
