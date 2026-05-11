<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();

$msg_query = "SELECT COUNT(*) as count FROM messages WHERE is_read = FALSE";
$msg_stmt = $db->prepare($msg_query);
$msg_stmt->execute();
$unread_messages = $msg_stmt->fetch(PDO::FETCH_ASSOC)['count'];

$prayer_query = "SELECT COUNT(*) as count FROM prayer_requests WHERE status = 'received'";
$prayer_stmt = $db->prepare($prayer_query);
$prayer_stmt->execute();
$new_prayers = $prayer_stmt->fetch(PDO::FETCH_ASSOC)['count'];

$sub_query = "SELECT COUNT(*) as count FROM subscribers WHERE is_active = TRUE";
$sub_stmt = $db->prepare($sub_query);
$sub_stmt->execute();
$total_subscribers = $sub_stmt->fetch(PDO::FETCH_ASSOC)['count'];

$recent_query = "SELECT * FROM messages ORDER BY created_at DESC LIMIT 5";
$recent_stmt = $db->prepare($recent_query);
$recent_stmt->execute();
$recent_messages = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Revealed Word Ministry</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('index.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo escape($_SESSION['admin_name'] ?? $_SESSION['admin_username']); ?>.</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Unread Messages</h3>
                <div class="stat-number"><?php echo escape($unread_messages); ?></div>
            </div>
            <div class="stat-card">
                <h3>New Prayer Requests</h3>
                <div class="stat-number"><?php echo escape($new_prayers); ?></div>
            </div>
            <div class="stat-card">
                <h3>Active Subscribers</h3>
                <div class="stat-number"><?php echo escape($total_subscribers); ?></div>
            </div>
        </div>

        <div class="card">
            <h2>Recent Messages</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recent_messages) === 0): ?>
                            <tr><td colspan="5">No messages yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_messages as $row): ?>
                                <tr>
                                    <td><?php echo escape($row['name']); ?></td>
                                    <td><?php echo escape($row['email']); ?></td>
                                    <td><?php echo escape($row['subject']); ?></td>
                                    <td><?php echo escape(date('M d, Y', strtotime($row['created_at']))); ?></td>
                                    <td><?php echo $row['is_read'] ? 'Read' : 'Unread'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
