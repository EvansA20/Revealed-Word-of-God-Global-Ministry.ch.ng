<?php
header('Location: admin/index.php');
exit;

$msg_query = "SELECT COUNT(*) as count FROM messages WHERE is_read = FALSE";
$msg_stmt = $db->prepare($msg_query);
$msg_stmt->execute();
$unread_messages = $msg_stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get prayer request count
$prayer_query = "SELECT COUNT(*) as count FROM prayer_requests WHERE status = 'received'";
$prayer_stmt = $db->prepare($prayer_query);
$prayer_stmt->execute();
$new_prayers = $prayer_stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get subscriber count
$sub_query = "SELECT COUNT(*) as count FROM subscribers WHERE is_active = TRUE";
$sub_stmt = $db->prepare($sub_query);
$sub_stmt->execute();
$total_subscribers = $sub_stmt->fetch(PDO::FETCH_ASSOC)['count'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Revealed Word Ministry</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
    }

    .sidebar {
        width: 250px;
        height: 100vh;
        background: #1a5fb4;
        position: fixed;
        left: 0;
        top: 0;
        padding: 20px;
        color: white;
    }

    .sidebar h2 {
        margin-bottom: 30px;
    }

    .sidebar a {
        color: white;
        text-decoration: none;
        display: block;
        padding: 10px;
        margin: 5px 0;
        border-radius: 5px;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .main-content {
        margin-left: 250px;
        padding: 30px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .stat-card h3 {
        color: #1a5fb4;
        margin-bottom: 10px;
    }

    .stat-card .number {
        font-size: 2rem;
        font-weight: bold;
        color: #e63946;
    }

    .recent-activity {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .logout-btn {
        position: absolute;
        bottom: 20px;
        background: #e63946;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="index.php">Dashboard</a>
        <a href="messages.php">Messages (<?php echo $unread_messages; ?>)</a>
        <a href="events.php">Events</a>
        <a href="gallery.php">Gallery</a>
        <a href="schedules.php">Schedules</a>
        <a href="prayer-requests.php">Prayer Requests (<?php echo $new_prayers; ?>)</a>
        <a href="subscribers.php">Subscribers (<?php echo $total_subscribers; ?>)</a>
        <a href="branches.php">Branches</a>
        <a href="settings.php">Settings</a>
        <button class="logout-btn" onclick="logout()">Logout</button>
    </div>

    <div class="main-content">
        <h1>Dashboard</h1>

        <div class="stats">
            <div class="stat-card">
                <h3>Unread Messages</h3>
                <div class="number"><?php echo $unread_messages; ?></div>
            </div>
            <div class="stat-card">
                <h3>New Prayer Requests</h3>
                <div class="number"><?php echo $new_prayers; ?></div>
            </div>
            <div class="stat-card">
                <h3>Active Subscribers</h3>
                <div class="number"><?php echo $total_subscribers; ?></div>
            </div>
        </div>

        <div class="recent-activity">
            <h2>Recent Messages</h2>
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr style="background: #1a5fb4; color: white;">
                        <th style="padding: 12px; text-align: left;">Name</th>
                        <th style="padding: 12px; text-align: left;">Email</th>
                        <th style="padding: 12px; text-align: left;">Subject</th>
                        <th style="padding: 12px; text-align: left;">Date</th>
                        <th style="padding: 12px; text-align: left;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recent_query = "SELECT * FROM messages ORDER BY created_at DESC LIMIT 5";
                    $recent_stmt = $db->prepare($recent_query);
                    $recent_stmt->execute();
                    
                    while ($row = $recent_stmt->fetch(PDO::FETCH_ASSOC)) {
                        $status = $row['is_read'] ? 'Read' : 'Unread';
                        $statusColor = $row['is_read'] ? '#28a745' : '#e63946';
                        echo "<tr style='border-bottom: 1px solid #ddd;'>
                            <td style='padding: 12px;'>{$row['name']}</td>
                            <td style='padding: 12px;'>{$row['email']}</td>
                            <td style='padding: 12px;'>{$row['subject']}</td>
                            <td style='padding: 12px;'>" . date('M d, Y', strtotime($row['created_at'])) . "</td>
                            <td style='padding: 12px;'><span style='color: {$statusColor}; font-weight: bold;'>{$status}</span></td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function logout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = 'logout.php';
        }
    }
    </script>
</body>

</html>