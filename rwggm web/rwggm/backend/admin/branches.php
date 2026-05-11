<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $service_times = trim($_POST['service_times'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');

    if ($name === '' || $location === '') {
        $message = 'Branch name and location are required.';
    } else {
        $query = "INSERT INTO branches (name, location, description, service_times, contact_phone) VALUES (:name, :location, :description, :service_times, :contact_phone)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':service_times', $service_times);
        $stmt->bindParam(':contact_phone', $contact_phone);
        $stmt->execute();
        $message = 'Branch added successfully.';
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $query = "DELETE FROM branches WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    header('Location: branches.php');
    exit;
}

$query = "SELECT * FROM branches ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branches | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('branches.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Branches</h1>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo escape($message); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Add Branch</h2>
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label for="name">Branch Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" required>
                </div>
                <div class="form-group">
                    <label for="contact_phone">Contact Phone</label>
                    <input type="text" id="contact_phone" name="contact_phone">
                </div>
                <div class="form-group">
                    <label for="service_times">Service Times</label>
                    <input type="text" id="service_times" name="service_times">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                <button type="submit" class="button button-primary">Add Branch</button>
            </form>
        </div>

        <div class="card">
            <h2>Branch List</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Contact</th>
                            <th>Service Times</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($branches) === 0): ?>
                            <tr><td colspan="5">No branches found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($branches as $branch): ?>
                                <tr>
                                    <td><?php echo escape($branch['name']); ?></td>
                                    <td><?php echo escape($branch['location']); ?></td>
                                    <td><?php echo escape($branch['contact_phone']); ?></td>
                                    <td><?php echo escape($branch['service_times']); ?></td>
                                    <td>
                                        <a class="button button-secondary" href="branches.php?delete=<?php echo intval($branch['id']); ?>" onclick="return confirm('Delete this branch?');">Delete</a>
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
