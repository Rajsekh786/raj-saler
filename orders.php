<?php
// api/orders.php - Ordering and Booking endpoint

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

try {
    $db = getDBConnection();

    switch ($method) {
        case 'POST':
            // Create a new order
            if (empty($data->user_id) || empty($data->product_id)) {
                http_response_code(400);
                echo json_encode(["message" => "User ID and Product ID are required."]);
                break;
            }

            // Start transaction
            $db->beginTransaction();

            // 1. Get product price
            $stmt = $db->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$data->product_id]);
            $product = $stmt->fetch();

            if (!$product) {
                $db->rollBack();
                http_response_code(404);
                echo json_encode(["message" => "Product not found."]);
                break;
            }

            $quantity = $data->quantity ?? 1;
            $total_amount = $product['price'] * $quantity;

            // 2. Insert into orders table
            $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount, payment_method) VALUES (?, ?, ?)");
            $stmt->execute([$data->user_id, $total_amount, $data->payment_method ?? 'COD']);
            $order_id = $db->lastInsertId();

            // 3. Insert into order_items table
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $data->product_id, $quantity, $product['price']]);

            $db->commit();
            
            http_response_code(201);
            echo json_encode(["message" => "Order placed successfully.", "order_id" => $order_id]);
            break;

        case 'GET':
            // List orders
            $user_id = $_GET['user_id'] ?? null;
            $is_admin = $_GET['admin'] ?? false;

            if ($is_admin) {
                $stmt = $db->query("SELECT o.*, oi.product_id, oi.quantity, p.name as product_name 
                                     FROM orders o 
                                     JOIN order_items oi ON o.id = oi.order_id 
                                     JOIN products p ON oi.product_id = p.id 
                                     ORDER BY o.created_at DESC");
            } else if ($user_id) {
                $stmt = $db->prepare("SELECT o.*, oi.product_id, oi.quantity, p.name as product_name 
                                     FROM orders o 
                                     JOIN order_items oi ON o.id = oi.order_id 
                                     JOIN products p ON oi.product_id = p.id 
                                     WHERE o.user_id = ? 
                                     ORDER BY o.created_at DESC");
                $stmt->execute([$user_id]);
            } else {
                http_response_code(400);
                echo json_encode(["message" => "User ID or Admin flag is required."]);
                break;
            }
            echo json_encode($stmt->fetchAll());
            break;

        case 'PUT':
            // Update order status or payment status
            $data = json_decode(file_get_contents("php://input"));
            if (empty($data->id)) {
                http_response_code(400);
                echo json_encode(["message" => "Order ID is required."]);
                break;
            }

            $update_fields = [];
            $params = [];

            if (isset($data->status)) {
                $allowed_statuses = ['pending', 'approved', 'completed', 'cancelled'];
                if (!in_array($data->status, $allowed_statuses)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Invalid order status."]);
                    break;
                }
                $update_fields[] = "status = ?";
                $params[] = $data->status;
            }

            if (isset($data->payment_status)) {
                $allowed_payment_statuses = ['unpaid', 'paid'];
                if (!in_array($data->payment_status, $allowed_payment_statuses)) {
                    http_response_code(400);
                    echo json_encode(["message" => "Invalid payment status."]);
                    break;
                }
                $update_fields[] = "payment_status = ?";
                $params[] = $data->payment_status;
            }

            if (empty($update_fields)) {
                http_response_code(400);
                echo json_encode(["message" => "No fields to update."]);
                break;
            }

            $params[] = $data->id;
            $query = "UPDATE orders SET " . implode(", ", $update_fields) . " WHERE id = ?";
            $stmt = $db->prepare($query);
            if ($stmt->execute($params)) {
                echo json_encode(["message" => "Order updated successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to update order."]);
            }
            break;

        case 'DELETE':
            // Delete an order
            $data = json_decode(file_get_contents("php://input"));
            if (empty($data->id)) {
                http_response_code(400);
                echo json_encode(["message" => "Order ID is required."]);
                break;
            }

            $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
            if ($stmt->execute([$data->id])) {
                echo json_encode(["message" => "Order deleted successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to delete order."]);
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
