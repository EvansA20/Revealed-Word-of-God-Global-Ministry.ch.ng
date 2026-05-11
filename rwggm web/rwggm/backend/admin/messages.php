<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();

if (isset($_GET['action'], $_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] === 'mark_read') {
        $query = "UPDATE messages SET is_read = TRUE WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    } elseif ($_GET['action'] === 'mark_unread') {
        $query = "UPDATE messages SET is_read = FALSE WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
    header('Location: messages.php');
    exit;
}

$query = "SELECT * FROM messages ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('messages.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Messages</h1>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($messages) === 0): ?>
                            <tr><td colspan="7">No messages available.</td></tr>
                        <?php else: ?>
                            <?php foreach ($messages as $message): ?>
                                <tr>
                                    <td><?php echo escape($message['name']); ?></td>
                                    <td><?php echo escape($message['email']); ?></td>
                                    <td><?php echo escape($message['subject']); ?></td>
                                    <td><?php echo escape($message['message']); ?></td>
                                    <td><?php echo escape(date('M d, Y H:i', strtotime($message['created_at']))); ?></td>
                                    <td><?php echo $message['is_read'] ? 'Read' : 'Unread'; ?></td>
                                    <td>
                                        <?php if ($message['is_read']): ?>
                                            <a class="button button-secondary" href="messages.php?action=mark_unread&id=<?php echo intval($message['id']); ?>">Mark Unread</a>
                                        <?php else: ?>
                                            <a class="button button-primary" href="messages.php?action=mark_read&id=<?php echo intval($message['id']); ?>">Mark Read</a>
                                        <?php endif; ?>
                                    </td>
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
