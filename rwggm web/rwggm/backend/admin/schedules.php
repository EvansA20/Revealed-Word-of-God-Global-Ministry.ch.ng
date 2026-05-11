<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day_of_week = trim($_POST['day_of_week'] ?? '');
    $program_name = trim($_POST['program_name'] ?? '');
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $schedule_type = trim($_POST['schedule_type'] ?? 'regular');

    if ($day_of_week === '' || $program_name === '' || $start_time === '') {
        $message = 'Day, program name, and start time are required.';
    } else {
        $query = "INSERT INTO schedules (day_of_week, program_name, start_time, end_time, location, schedule_type) VALUES (:day_of_week, :program_name, :start_time, :end_time, :location, :schedule_type)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':day_of_week', $day_of_week);
        $stmt->bindParam(':program_name', $program_name);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':schedule_type', $schedule_type);
        $stmt->execute();
        $message = 'Schedule item added successfully.';
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = "DELETE FROM schedules WHERE id = :id";
    $deleteStmt = $db->prepare($delete);
    $deleteStmt->bindParam(':id', $id);
    $deleteStmt->execute();
    header('Location: schedules.php');
    exit;
}

$query = "SELECT * FROM schedules ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedules | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('schedules.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Schedules</h1>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo escape($message); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Add Schedule</h2>
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label for="day_of_week">Day / Period</label>
                    <input type="text" id="day_of_week" name="day_of_week" placeholder="Sunday or 1st Day" required>
                </div>
                <div class="form-group">
                    <label for="program_name">Program Name</label>
                    <input type="text" id="program_name" name="program_name" required>
                </div>
                <div class="form-group">
                    <label for="start_time">Start Time</label>
                    <input type="time" id="start_time" name="start_time" required>
                </div>
                <div class="form-group">
                    <label for="end_time">End Time</label>
                    <input type="time" id="end_time" name="end_time">
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location">
                </div>
                <div class="form-group">
                    <label for="schedule_type">Schedule Type</label>
                    <select id="schedule_type" name="schedule_type">
                        <option value="regular">Regular</option>
                        <option value="monthly">Monthly</option>
                        <option value="broadcast">Broadcast</option>
                    </select>
                </div>
                <button type="submit" class="button button-primary">Add Schedule</button>
            </form>
        </div>

        <div class="card">
            <h2>Schedule List</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Program</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($schedules) === 0): ?>
                            <tr><td colspan="7">No schedules found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($schedules as $schedule): ?>
                                <tr>
                                    <td><?php echo escape($schedule['day_of_week']); ?></td>
                                    <td><?php echo escape($schedule['program_name']); ?></td>
                                    <td><?php echo escape($schedule['start_time']); ?></td>
                                    <td><?php echo escape($schedule['end_time'] ?: '-'); ?></td>
                                    <td><?php echo escape($schedule['schedule_type']); ?></td>
                                    <td><?php echo escape($schedule['location']); ?></td>
                                    <td>
                                        <a class="button button-secondary" href="schedules.php?delete=<?php echo intval($schedule['id']); ?>" onclick="return confirm('Delete this schedule?');">Delete</a>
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
