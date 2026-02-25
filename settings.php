<?php
// api/settings.php - API for site-wide settings (e.g. store location)

require_once 'config.php';

header("Content-Type: application/json");

try {
    $db = getDBConnection();
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'GET':
            $key = $_GET['key'] ?? null;
            if ($key) {
                $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
                $stmt->execute([$key]);
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            } else {
                $stmt = $db->query("SELECT * FROM settings");
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            }
            break;

        case 'POST':
            // Update or create a setting
            $data = json_decode(file_get_contents("php://input"));
            if (empty($data->key) || !isset($data->value)) {
                http_response_code(400);
                echo json_encode(["message" => "Key and Value are required."]);
                break;
            }

            $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            if ($stmt->execute([$data->key, $data->value, $data->value])) {
                echo json_encode(["message" => "Setting updated successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to update setting."]);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(["message" => "Method Not Allowed."]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error: " . $e->getMessage()]);
}
?>
