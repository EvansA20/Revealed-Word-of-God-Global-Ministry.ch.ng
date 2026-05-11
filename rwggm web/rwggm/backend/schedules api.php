<?php
// api/schedules.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

try {
    if (isset($_GET['type'])) {
        $type = htmlspecialchars(strip_tags($_GET['type']));
        $query = "SELECT * FROM schedules WHERE schedule_type = :type ORDER BY FIELD(day_of_week, 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), start_time";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":type", $type);
    } else {
        $query = "SELECT * FROM schedules ORDER BY FIELD(day_of_week, 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), start_time";
        $stmt = $db->prepare($query);
    }
    
    $stmt->execute();
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        "status" => "success",
        "data" => $schedules
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}