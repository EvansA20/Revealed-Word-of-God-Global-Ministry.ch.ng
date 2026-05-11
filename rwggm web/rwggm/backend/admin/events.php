<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $event_time = trim($_POST['event_time'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_type = trim($_POST['event_type'] ?? 'weekly');
    $status = trim($_POST['status'] ?? 'upcoming');
    $live_stream_url = trim($_POST['live_stream_url'] ?? '');

    if ($title === '' || $event_date === '') {
        $message = 'Title and date are required.';
    } else {
        $query = "INSERT INTO events (title, event_date, event_time, description, event_type, status, live_stream_url) VALUES (:title, :event_date, :event_time, :description, :event_type, :status, :live_stream_url)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':event_date', $event_date);
        $stmt->bindParam(':event_time', $event_time);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':event_type', $event_type);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':live_stream_url', $live_stream_url);
        $stmt->execute();
        $message = 'Event added successfully.';
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $query = "DELETE FROM events WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $delete_id);
    $stmt->execute();
    header('Location: events.php');
    exit;
}

$query = "SELECT * FROM events ORDER BY event_date DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <?php renderSidebar('events.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Events</h1>
        </div>

        <?php if ($message): ?>
        <div class="alert alert-success"><?php echo escape($message); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Add Event</h2>
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="event_date">Date</label>
                    <input type="date" id="event_date" name="event_date" required>
                </div>
                <div class="form-group">
                    <label for="event_time">Time</label>
                    <input type="time" id="event_time" name="event_time">
                </div>
                <div class="form-group">
                    <label for="event_type">Type</label>
                    <select id="event_type" name="event_type">
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                        <option value="special">Special</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="upcoming">Upcoming</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label for="live_stream_url">Live Stream URL (optional)</label>
                    <input type="url" id="live_stream_url" name="live_stream_url" placeholder="https://youtube.com/live/...">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                <button type="submit" class="button button-primary">Add Event</button>
            </form>
        </div>

        <div class="card">
            <h2>Event List</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Live Stream</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($events) === 0): ?>
                        <tr>
                            <td colspan="7">No events found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?php echo escape($event['title']); ?></td>
                            <td><?php echo escape($event['event_date']); ?></td>
                            <td><?php echo escape($event['event_time'] ?: '-'); ?></td>
                            <td><?php echo escape($event['event_type']); ?></td>
                            <td><?php echo escape($event['status']); ?></td>
                            <td><?php echo $event['live_stream_url'] ? '<a href="' . escape($event['live_stream_url']) . '" target="_blank">Watch Live</a>' : '-'; ?></td>
                            <td>
                                <a class="button button-secondary"
                                    href="events.php?delete=<?php echo intval($event['id']); ?>"
                                    onclick="return confirm('Delete this event?');">Delete</a>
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