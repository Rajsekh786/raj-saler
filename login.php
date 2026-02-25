<?php
// api/login.php - User login endpoint

require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->email) && !empty($data->password)) {
    try {
        $db = getDBConnection();

        $query = "SELECT id, username, email, password, role FROM users WHERE email = ? LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->execute([$data->email]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();

            if (password_verify($data->password, $user['password'])) {
                // Remove password from response
                unset($user['password']);

                // In a production app, you would start a session or return a JWT here
                http_response_code(200);
                echo json_encode([
                    "message" => "Login successful",
                    "user" => $user
                ]);
            } else {
                http_response_code(401);
                echo json_encode(["message" => "Invalid email or password."]);
            }
        } else {
            http_response_code(401);
            echo json_encode(["message" => "Invalid email or password."]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["message" => "Server error: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data."]);
}
?>
