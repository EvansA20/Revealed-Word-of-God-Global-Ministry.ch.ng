<?php
// api/prayer-request.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!empty($data->name) && !empty($data->request)) {
        $name = htmlspecialchars(strip_tags($data->name));
        $email = !empty($data->email) ? htmlspecialchars(strip_tags($data->email)) : null;
        $phone = !empty($data->phone) ? htmlspecialchars(strip_tags($data->phone)) : null;
        $request = htmlspecialchars(strip_tags($data->request));
        $is_confidential = !empty($data->is_confidential) ? true : false;
        
        try {
            $query = "INSERT INTO prayer_requests (name, email, phone, request, is_confidential) 
                     VALUES (:name, :email, :phone, :request, :is_confidential)";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":request", $request);
            $stmt->bindParam(":is_confidential", $is_confidential, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                // Send notification to prayer team
                if (!$is_confidential) {
                    $to = "prayer@revealedwordministries.net";
                    $subject = "New Prayer Request from {$name}";
                    $prayer_message = "Name: {$name}\nEmail: {$email}\nRequest: {$request}";
                    mail($to, $subject, $prayer_message);
                }
                
                http_response_code(201);
                echo json_encode([
                    "status" => "success",
                    "message" => "Prayer request submitted. We are praying with you."
                ]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Name and prayer request are required."]);
    }
}