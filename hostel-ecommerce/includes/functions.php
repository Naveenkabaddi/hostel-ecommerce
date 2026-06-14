<?php

function getProducts($pdo, $search = '', $category = null, $limit = null, $recent = false) {
    $sql = "SELECT p.*, c.name as category_name, c.icon as category_icon, u.name as seller_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            JOIN users u ON p.user_id = u.id 
            WHERE 1=1";
    
    $params = [];

    if ($search) {
        $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if ($category) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category;
    }

    if ($recent) {
        $sql .= " ORDER BY p.created_at DESC";
    } else {
        $sql .= " ORDER BY p.created_at DESC";
    }

    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProductById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.icon as category_icon, u.name as seller_name, u.email as seller_email 
                           FROM products p 
                           JOIN categories c ON p.category_id = c.id 
                           JOIN users u ON p.user_id = u.id 
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCategories($pdo) {
    $stmt = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count FROM categories c");
    return $stmt->fetchAll();
}

function getCartCount($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn() ?: 0;
}

function getCartItems($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.image, p.stock 
                           FROM cart c 
                           JOIN products p ON c.product_id = p.id 
                           WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getWishlistItems($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT w.*, p.name, p.price, p.image, p.rating, p.stock 
                           FROM wishlist w 
                           JOIN products p ON w.product_id = p.id 
                           WHERE w.user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function isInWishlist($pdo, $user_id, $product_id) {
    $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    return $stmt->fetch() ? true : false;
}

function getProductReviews($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT r.*, u.name as user_name 
                           FROM reviews r 
                           JOIN users u ON r.user_id = u.id 
                           WHERE r.product_id = ? 
                           ORDER BY r.created_at DESC");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

function getAverageRating($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT AVG(rating) FROM reviews WHERE product_id = ?");
    $stmt->execute([$product_id]);
    return round($stmt->fetchColumn() ?: 0, 1);
}

function getOrders($pdo, $user_id = null) {
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
    }
    return $stmt->fetchAll();
}

function getOrderItems($pdo, $order_id) {
    $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll();
}

function getImageUrl($image) {
    if (!$image) return null;
    // If it's already an external URL, use directly
    if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
        return $image;
    }
    // Check local uploads folder
    if (file_exists("uploads/" . $image)) {
        return "uploads/" . $image;
    }
    return null;
}

function uploadImage($file) {
    $target_dir = "uploads/";
    $image_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($image_extension, $allowed)) {
        return false;
    }

    $new_filename = uniqid() . '.' . $image_extension;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    }

    return false;
}

function displayStars($rating) {
    $output = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $output .= '<i class="fas fa-star"></i>';
        } elseif ($i - 0.5 <= $rating) {
            $output .= '<i class="fas fa-star-half-alt"></i>';
        } else {
            $output .= '<i class="far fa-star"></i>';
        }
    }
    return $output;
}

function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' mins ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('d M Y', $timestamp);
}
?>
