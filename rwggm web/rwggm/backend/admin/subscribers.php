<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();

if (isset($_GET['toggle'], $_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['toggle'] === 'deactivate' ? 0 : 1;
    $query = "UPDATE subscribers SET is_active = :active WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':active', $action, PDO::PARAM_BOOL);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    header('Location: subscribers.php');
    exit;
}

$query = "SELECT * FROM subscribers ORDER BY subscribed_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribers | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('subscribers.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Subscribers</h1>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Name</th>
                            <th>Active</th>
                            <th>Subscribed At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($subscribers) === 0): ?>
                            <tr><td colspan="5">No subscribers found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($subscribers as $subscriber): ?>
                                <tr>
                                    <td><?php echo escape($subscriber['email']); ?></td>
                                    <td><?php echo escape($subscriber['name']); ?></td>
                                    <td><?php echo $subscriber['is_active'] ? 'Yes' : 'No'; ?></td>
                                    <td><?php echo escape(date('M d, Y H:i', strtotime($subscriber['subscribed_at']))); ?></td>
                                    <td>
                                        <?php if ($subscriber['is_active']): ?>
                                            <a class="button button-secondary" href="subscribers.php?toggle=deactivate&id=<?php echo intval($subscriber['id']); ?>">Deactivate</a>
                                        <?php else: ?>
                                            <a class="button button-primary" href="subscribers.php?toggle=activate&id=<?php echo intval($subscriber['id']); ?>">Activate</a>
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
