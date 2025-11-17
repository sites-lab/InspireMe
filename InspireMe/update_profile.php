<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDB();
    $user_id = $_SESSION['user_id'];
    
    $bio = trim($_POST['bio'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    
    try {
        $stmt = $pdo->prepare('
            UPDATE users 
            SET bio = ?, location = ?, website = ?, skills = ?
            WHERE id = ?
        ');
        $stmt->execute([$bio, $location, $website, $skills, $user_id]);
        
        $_SESSION['success'] = 'Profile updated successfully!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Failed to update profile: ' . $e->getMessage();
    }
}

header('Location: profile.php');
exit;
?>