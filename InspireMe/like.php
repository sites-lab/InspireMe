<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to like posts']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
    $pdo = getDB();
    $user_id = $_SESSION['user_id'];
    $post_id = (int)$_POST['post_id'];
    
    try {
        // Check if already liked
        $stmt = $pdo->prepare('SELECT id FROM likes WHERE user_id = ? AND post_id = ?');
        $stmt->execute([$user_id, $post_id]);
        $existing_like = $stmt->fetch();
        
        if ($existing_like) {
            // Unlike
            $stmt = $pdo->prepare('DELETE FROM likes WHERE user_id = ? AND post_id = ?');
            $stmt->execute([$user_id, $post_id]);
            
            $stmt = $pdo->prepare('UPDATE posts SET likes_count = likes_count - 1 WHERE id = ?');
            $stmt->execute([$post_id]);
            
            echo json_encode(['success' => true, 'action' => 'unliked']);
        } else {
            // Like
            $stmt = $pdo->prepare('INSERT INTO likes (user_id, post_id) VALUES (?, ?)');
            $stmt->execute([$user_id, $post_id]);
            
            $stmt = $pdo->prepare('UPDATE posts SET likes_count = likes_count + 1 WHERE id = ?');
            $stmt->execute([$post_id]);
            
            echo json_encode(['success' => true, 'action' => 'liked']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>