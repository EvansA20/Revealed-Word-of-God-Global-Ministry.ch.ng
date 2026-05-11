<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();

if (isset($_GET['action'], $_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['action'] === 'answered' ? 'answered' : 'praying';
    if ($status === 'answered' || $_GET['action'] === 'praying') {
        $query = "UPDATE prayer_requests SET status = :status WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
    header('Location: prayer-requests.php');
    exit;
}

$query = "SELECT * FROM prayer_requests ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prayer Requests | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('prayer-requests.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Prayer Requests</h1>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Request</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($requests) === 0): ?>
                            <tr><td colspan="7">No prayer requests found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td><?php echo escape($request['name']); ?></td>
                                    <td><?php echo escape($request['email']); ?></td>
                                    <td><?php echo escape($request['phone']); ?></td>
                                    <td><?php echo escape($request['request']); ?></td>
                                    <td><?php echo escape($request['status']); ?></td>
                                    <td><?php echo escape(date('M d, Y H:i', strtotime($request['created_at']))); ?></td>
                                    <td>
                                        <a class="button button-primary" href="prayer-requests.php?action=praying&id=<?php echo intval($request['id']); ?>">Praying</a>
                                        <a class="button button-secondary" href="prayer-requests.php?action=answered&id=<?php echo intval($request['id']); ?>">Answered</a>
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
