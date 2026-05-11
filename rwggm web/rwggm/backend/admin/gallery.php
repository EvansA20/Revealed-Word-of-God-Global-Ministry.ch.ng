<?php
require_once __DIR__ . '/common.php';

$database = new Database();
$db = $database->getConnection();
$message = '';

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    if ($title === '') {
        $message = 'Title is required.';
    } elseif (empty($_FILES['image_file']['name']) && $image_url === '') {
        $message = 'Upload an image file or provide an image URL.';
    } else {
        if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $filename = basename($_FILES['image_file']['name']);
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $filename);
            $destination = UPLOAD_DIR . $filename;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $destination)) {
                $image_url = 'uploads/' . $filename;
            } else {
                $message = 'Unable to upload file.';
            }
        }

        if (!$message) {
            $query = "INSERT INTO gallery (title, image_url, description, category) VALUES (:title, :image_url, :description, :category)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':image_url', $image_url);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':category', $category);
            $stmt->execute();
            $message = 'Gallery item added successfully.';
        }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $query = "SELECT image_url FROM gallery WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $delete_id);
    $stmt->execute();
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item && strpos($item['image_url'], 'uploads/') === 0) {
        $path = __DIR__ . '/../' . $item['image_url'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $delete = "DELETE FROM gallery WHERE id = :id";
    $deleteStmt = $db->prepare($delete);
    $deleteStmt->bindParam(':id', $delete_id);
    $deleteStmt->execute();

    header('Location: gallery.php');
    exit;
}

$query = "SELECT * FROM gallery ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php renderSidebar('gallery.php'); ?>
    <main class="main-content">
        <div class="page-header">
            <h1>Gallery</h1>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo escape($message); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Add Gallery Item</h2>
            <form method="POST" enctype="multipart/form-data" class="form-grid">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="image_file">Upload Image</label>
                    <input type="file" id="image_file" name="image_file" accept="image/*">
                </div>
                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                <button type="submit" class="button button-primary">Add Gallery Item</button>
            </form>
        </div>

        <div class="card">
            <h2>Gallery Items</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($gallery) === 0): ?>
                            <tr><td colspan="5">No gallery items found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($gallery as $item): ?>
                                <tr>
                                    <td>
                                        <?php if ($item['image_url']): ?>
                                            <img src="<?php echo escape('../' . $item['image_url']); ?>" alt="<?php echo escape($item['title']); ?>" style="width:80px; height:auto; border-radius:8px;">
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo escape($item['title']); ?></td>
                                    <td><?php echo escape($item['category']); ?></td>
                                    <td><?php echo escape(date('M d, Y', strtotime($item['created_at']))); ?></td>
                                    <td>
                                        <a class="button button-secondary" href="gallery.php?delete=<?php echo intval($item['id']); ?>" onclick="return confirm('Delete this gallery item?');">Delete</a>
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
