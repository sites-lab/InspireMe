<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $pdo = getDB();
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content']);
    $category = $_POST['category'] ?? 'technology';
    
    if (empty($content)) {
        $_SESSION['error'] = 'Post content cannot be empty!';
        header('Location: index.php');
        exit;
    }
    
    $media_url = '';
    $media_type = 'none';
    
    // Handle file upload
    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['media'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_ext, $allowed_types)) {
            if ($file['size'] <= MAX_FILE_SIZE) {
                $filename = uniqid() . '.' . $file_ext;
                $upload_path = UPLOAD_PATH . 'posts/' . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $media_url = $filename;
                    $media_type = 'image';
                }
            } else {
                $_SESSION['error'] = 'File too large! Maximum 8MB allowed.';
                header('Location: index.php');
                exit;
            }
        } else {
            $_SESSION['error'] = 'Invalid file type! Only JPG, PNG, GIF allowed.';
            header('Location: index.php');
            exit;
        }
    }
    
    try {
        $stmt = $pdo->prepare('
            INSERT INTO posts (user_id, title, content, media_url, media_type, category) 
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$user_id, $title, $content, $media_url, $media_type, $category]);
        
        $_SESSION['success'] = 'Post created successfully!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Failed to create post: ' . $e->getMessage();
    }
}

header('Location: index.php');
exit;
?>