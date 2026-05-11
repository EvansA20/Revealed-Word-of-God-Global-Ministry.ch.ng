<?php
// api/gallery.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");

include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
        $category = isset($_GET['category']) ? htmlspecialchars(strip_tags($_GET['category'])) : null;
        
        $query = "SELECT * FROM gallery";
        $params = [];
        
        if ($category) {
            $query .= " WHERE category = :category";
            $params[':category'] = $category;
        }
        
        $query .= " ORDER BY created_at DESC LIMIT :limit";
        
        $stmt = $db->prepare($query);
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        
        if ($category) {
            $stmt->bindValue(":category", $category);
        }
        
        $stmt->execute();
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            "status" => "success",
            "data" => $images
        ]);
        break;
        
    case 'POST':
        // Handle file upload and insert record
        if (isset($_FILES['image'])) {
            $target_dir = UPLOAD_DIR . "gallery/";
            
            // Create directory if it doesn't exist
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            $unique_filename = uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $unique_filename;
            
            // Validate file type
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($file_extension, $allowed_types)) {
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "Invalid file type."]);
                exit;
            }
            
            // Validate file size
            if ($_FILES["image"]["size"] > MAX_UPLOAD_SIZE) {
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "File too large."]);
                exit;
            }
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $title = $_POST['title'] ?? 'Gallery Image';
                $description = $_POST['description'] ?? '';
                $category = $_POST['category'] ?? 'General';
                $image_url = '/uploads/gallery/' . $unique_filename;
                
                $query = "INSERT INTO gallery (title, image_url, description, category) 
                         VALUES (:title, :image_url, :description, :category)";
                
                $stmt = $db->prepare($query);
                $stmt->bindParam(":title", $title);
                $stmt->bindParam(":image_url", $image_url);
                $stmt->bindParam(":description", $description);
                $stmt->bindParam(":category", $category);
                
                if ($stmt->execute()) {
                    http_response_code(201);
                    echo json_encode(["status" => "success", "message" => "Image uploaded."]);
                } else {
                    http_response_code(500);
                    echo json_encode(["status" => "error", "message" => "Database error."]);
                }
            } else {
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Upload failed."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "No image provided."]);
        }
        break;
}