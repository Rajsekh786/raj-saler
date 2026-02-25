<?php
// api/reviews.php - Product Reviews and Ratings endpoint

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDBConnection();

    switch ($method) {
        case 'GET':
            // Fetch reviews for a product
            $product_id = $_GET['product_id'] ?? null;
            if (!$product_id) {
                http_response_code(400);
                echo json_encode(["message" => "Product ID is required."]);
                break;
            }

            $stmt = $db->prepare("SELECT r.*, u.username 
                                 FROM reviews r 
                                 JOIN users u ON r.user_id = u.id 
                                 WHERE r.product_id = ? 
                                 ORDER BY r.created_at DESC");
            $stmt->execute([$product_id]);
            $reviews = $stmt->fetchAll();

            // Calculate average rating
            $stmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = ?");
            $stmt->execute([$product_id]);
            $stats = $stmt->fetch();

            echo json_encode([
                "reviews" => $reviews,
                "stats" => [
                    "average" => round($stats['avg_rating'], 1) ?: 0,
                    "count" => $stats['count']
                ]
            ]);
            break;

        case 'POST':
            // Submit a new review
            $user_id = $_POST['user_id'] ?? null;
            $product_id = $_POST['product_id'] ?? null;
            $rating = $_POST['rating'] ?? null;
            $comment = $_POST['comment'] ?? '';

            if (!$user_id || !$product_id || !$rating) {
                http_response_code(400);
                echo json_encode(["message" => "User ID, Product ID, and Rating are required."]);
                break;
            }

            $image_url = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../uploads/reviews/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $file_name = uniqid('rev_') . '.' . $file_extension;
                $target_path = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_url = 'uploads/reviews/' . $file_name;
                }
            }

            $stmt = $db->prepare("INSERT INTO reviews (product_id, user_id, rating, comment, image_url) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$product_id, $user_id, $rating, $comment, $image_url])) {
                echo json_encode(["message" => "Review submitted successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to submit review."]);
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
