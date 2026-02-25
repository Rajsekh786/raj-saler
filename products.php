<?php
// api/products.php - Product management endpoint

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDBConnection();

    switch ($method) {
        case 'GET':
            // Fetch all products with average ratings
            $query = "SELECT p.*, 
                      COALESCE(r.avg_rating, 0) as avg_rating, 
                      COALESCE(r.review_count, 0) as review_count
                      FROM products p
                      LEFT JOIN (
                          SELECT product_id, AVG(rating) as avg_rating, COUNT(*) as review_count
                          FROM reviews
                          GROUP BY product_id
                      ) r ON p.id = r.product_id
                      ORDER BY p.created_at DESC";
            $stmt = $db->query($query);
            echo json_encode($stmt->fetchAll());
            break;

        case 'POST':
            // Add or Update a product (Ideally restricted to Admin)
            $id = $_POST['id'] ?? null;
            $name = $_POST['name'] ?? '';
            $price = $_POST['price'] ?? 0;
            $description = $_POST['description'] ?? '';
            $category = $_POST['category'] ?? 'General';
            $stock = $_POST['stock'] ?? 0;
            $image_url = $_POST['existing_image_url'] ?? '';

            if (empty($name) || empty($price)) {
                http_response_code(400);
                echo json_encode(["message" => "Name and Price are required."]);
                break;
            }

            // Handle file upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $image_url = 'uploads/' . $fileName;
                }
            }

            if ($id) {
                // UPDATE
                $query = "UPDATE products SET name = ?, description = ?, price = ?, category = ?, stock = ?, image_url = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $success = $stmt->execute([$name, $description, $price, $category, $stock, $image_url, $id]);
                $msg = "Product updated successfully.";
            } else {
                // INSERT
                $query = "INSERT INTO products (name, description, price, category, stock, image_url) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $db->prepare($query);
                $success = $stmt->execute([$name, $description, $price, $category, $stock, $image_url]);
                $msg = "Product added successfully.";
            }
            
            if ($success) {
                echo json_encode(["message" => $msg, "image_url" => $image_url]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Database error."]);
            }
            break;

        case 'PUT':
            // Fallback for non-file updates (JSON)
            $data = json_decode(file_get_contents("php://input"));
            if (empty($data->id) || empty($data->name) || empty($data->price)) {
                http_response_code(400);
                echo json_encode(["message" => "ID, Name and Price are required for JSON update."]);
                break;
            }

            $query = "UPDATE products SET name = ?, description = ?, price = ?, category = ?, stock = ?, image_url = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            if ($stmt->execute([
                $data->name, 
                $data->description ?? '', 
                $data->price, 
                $data->category ?? 'General',
                $data->stock ?? 0,
                $data->image_url ?? '',
                $data->id
            ])) {
                echo json_encode(["message" => "Product updated successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to update product."]);
            }
            break;

        case 'DELETE':
            // Delete a product
            $data = json_decode(file_get_contents("php://input"));
            if (empty($data->id)) {
                http_response_code(400);
                echo json_encode(["message" => "Product ID is required."]);
                break;
            }

            $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
            if ($stmt->execute([$data->id])) {
                echo json_encode(["message" => "Product deleted successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to delete product."]);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(["message" => "Method Not Allowed."]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Server error: " . $e->getMessage()]);
}
?>
