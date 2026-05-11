<?php
// api/branches.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

try {
    $query = "SELECT * FROM branches ORDER BY name ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        "status" => "success",
        "data" => $branches,
        "count" => count($branches)
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}