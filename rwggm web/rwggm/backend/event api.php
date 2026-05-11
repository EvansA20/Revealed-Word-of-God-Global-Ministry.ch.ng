<?php
// api/events.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Get events
        if (isset($_GET['type'])) {
            $type = htmlspecialchars(strip_tags($_GET['type']));
            $query = "SELECT * FROM events WHERE event_type = :type AND event_date >= CURDATE() ORDER BY event_date ASC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":type", $type);
        } elseif (isset($_GET['month'])) {
            $month = htmlspecialchars(strip_tags($_GET['month']));
            $year = isset($_GET['year']) ? htmlspecialchars(strip_tags($_GET['year'])) : date('Y');
            $query = "SELECT * FROM events WHERE MONTH(event_date) = :month AND YEAR(event_date) = :year ORDER BY event_date ASC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":month", $month);
            $stmt->bindParam(":year", $year);
        } else {
            $query = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 10";
            $stmt = $db->prepare($query);
        }
        
        $stmt->execute();
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            "status" => "success",
            "data" => $events,
            "count" => count($events)
        ]);
        break;
        
    case 'POST':
        // Add event (requires authentication in production)
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->title) && !empty($data->event_date)) {
            $title = htmlspecialchars(strip_tags($data->title));
            $event_date = htmlspecialchars(strip_tags($data->event_date));
            $event_time = htmlspecialchars(strip_tags($data->event_time ?? '10:00:00'));
            $description = htmlspecialchars(strip_tags($data->description ?? ''));
            $event_type = htmlspecialchars(strip_tags($data->event_type ?? 'special'));
            $live_stream_url = htmlspecialchars(strip_tags($data->live_stream_url ?? ''));
            
            $query = "INSERT INTO events (title, event_date, event_time, description, event_type, live_stream_url) 
                     VALUES (:title, :event_date, :event_time, :description, :event_type, :live_stream_url)";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":title", $title);
            $stmt->bindParam(":event_date", $event_date);
            $stmt->bindParam(":event_time", $event_time);
            $stmt->bindParam(":description", $description);
            $stmt->bindParam(":event_type", $event_type);
            $stmt->bindParam(":live_stream_url", $live_stream_url);
            
            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["status" => "success", "message" => "Event created."]);
            } else {
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Unable to create event."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Title and date are required."]);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed."]);
}