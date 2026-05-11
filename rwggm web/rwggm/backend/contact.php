<?php
// api/contact.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get posted data
    $data = json_decode(file_get_contents("php://input"));
    
    // Validate
    if (!empty($data->name) && !empty($data->email) && !empty($data->subject) && !empty($data->message)) {
        
        // Sanitize input
        $name = htmlspecialchars(strip_tags($data->name));
        $email = htmlspecialchars(strip_tags($data->email));
        $subject = htmlspecialchars(strip_tags($data->subject));
        $message = htmlspecialchars(strip_tags($data->message));
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(["message" => "Invalid email format."]);
            exit;
        }
        
        try {
            // Insert into database
            $query = "INSERT INTO messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":subject", $subject);
            $stmt->bindParam(":message", $message);
            
            if ($stmt->execute()) {
                // Send email notification to admin
                $to = ADMIN_EMAIL;
                $admin_subject = "New Contact Form Message: " . $subject;
                $admin_message = "
                    <html>
                    <head><title>New Contact Form Message</title></head>
                    <body>
                        <h2>New Message from Website</h2>
                        <p><strong>Name:</strong> {$name}</p>
                        <p><strong>Email:</strong> {$email}</p>
                        <p><strong>Subject:</strong> {$subject}</p>
                        <p><strong>Message:</strong></p>
                        <p>{$message}</p>
                    </body>
                    </html>
                ";
                
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers .= "From: {$email}" . "\r\n";
                
                @mail($to, $admin_subject, $admin_message, $headers);
                
                // Send auto-reply to sender
                $auto_subject = "Thank you for contacting " . SITE_NAME;
                $auto_message = "
                    <html>
                    <head><title>Thank You</title></head>
                    <body>
                        <h2>Dear {$name},</h2>
                        <p>Thank you for contacting Revealed Word of God Global Ministry. We have received your message and will get back to you shortly.</p>
                        <p>God bless you!</p>
                        <br>
                        <p>Warm regards,</p>
                        <p><strong>" . SITE_NAME . "</strong></p>
                    </body>
                    </html>
                ";
                
                $auto_headers = "MIME-Version: 1.0" . "\r\n";
                $auto_headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $auto_headers .= "From: " . ADMIN_EMAIL . "\r\n";
                
                @mail($email, $auto_subject, $auto_message, $auto_headers);
                
                http_response_code(201);
                echo json_encode([
                    "message" => "Message sent successfully.",
                    "status" => "success"
                ]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to send message."]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "All fields are required."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed."]);
}
