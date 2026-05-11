<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();

// Load admin profile and site info from constants.
$adminQuery = "SELECT username, email, full_name, role, last_login FROM admin_users ORDER BY id DESC LIMIT 1";
$adminStmt = $db->prepare($adminQuery);
$adminStmt->execute();
$adminUser = $adminStmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('settings.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Settings</h1>
        </div>

        <div class="card">
            <h2>Site Configuration</h2>
            <p><strong>Site Name:</strong> <?php echo escape(SITE_NAME); ?></p>
            <p><strong>Site URL:</strong> <?php echo escape(SITE_URL); ?></p>
            <p><strong>Admin Email:</strong> <?php echo escape(ADMIN_EMAIL); ?></p>
            <p><em>To update these values, edit <code>backend/config.php</code> directly.</em></p>
        </div>

        <div class="card">
            <h2>Admin User</h2>
            <?php if ($adminUser): ?>
                <p><strong>Username:</strong> <?php echo escape($adminUser['username']); ?></p>
                <p><strong>Full Name:</strong> <?php echo escape($adminUser['full_name']); ?></p>
                <p><strong>Email:</strong> <?php echo escape($adminUser['email']); ?></p>
                <p><strong>Role:</strong> <?php echo escape($adminUser['role']); ?></p>
                <p><strong>Last Login:</strong> <?php echo escape($adminUser['last_login'] ?? 'Never'); ?></p>
            <?php else: ?>
                <p>No admin user found.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
