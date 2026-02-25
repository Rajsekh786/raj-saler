<?php
// api/register.php - User registration endpoint

require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->username) &&
    !empty($data->email) &&
    !empty($data->password)
) {
    try {
        $db = getDBConnection();
        
        // Check if email or username already exists
        $check = $db->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $check->execute([$data->email, $data->username]);
        
        if ($check->rowCount() > 0) {
            http_response_code(400);
            echo json_encode(["message" => "User with this email or username already exists."]);
            exit();
        }

        // Hash password
        $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
        
        // Default role is customer
        $role = $data->role ?? 'customer';

        $query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($query);

        if ($stmt->execute([$data->username, $data->email, $password_hash, $role])) {
            http_response_code(201);
            echo json_encode(["message" => "User registered successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Unable to register user."]);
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
