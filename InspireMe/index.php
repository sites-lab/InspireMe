<?php
require_once 'header.php';
require_once 'db.php';

$pdo = getDB();
$posts = [];

try {
    $stmt = $pdo->query("
        SELECT p.*, u.username, u.avatar 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC 
        LIMIT 20
    ");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error loading posts: " . $e->getMessage();
}
?>

<div class="main-content">
    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="create-post-card">
        <h3>Share Your Innovation</h3>
        <form action="post.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <input type="text" name="title" class="form-input" placeholder="Title of your innovation..." required>
            </div>
            <div class="form-group">
                <textarea name="content" class="form-input post-textarea" placeholder="Describe your innovation..." required></textarea>
            </div>
            <div class="form-group">
                <select name="category" class="form-input">
                    <option value="technology">Technology</option>
                    <option value="business">Business</option>
                    <option value="design">Design</option>
                    <option value="science">Science</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <input type="file" name="media" accept="image/*">
                <small>Max 8MB - JPG, PNG, GIF</small>
            </div>
            <button type="submit" class="btn btn-primary">Share Innovation</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="posts-container">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <div class="post-header">
                    <img src="assets/images/<?php echo htmlspecialchars($post['avatar']); ?>" alt="Avatar" class="user-avatar">
                    <div class="user-info">
                        <a href="profile.php?user=<?php echo urlencode($post['username']); ?>" class="username">
                            @<?php echo htmlspecialchars($post['username']); ?>
                        </a>
                        <div class="timestamp">
                            <?php echo date('M j, Y g:i A', strtotime($post['created_at'])); ?>
                        </div>
                    </div>
                    <span class="post-category"><?php echo ucfirst($post['category']); ?></span>
                </div>

                <?php if (!empty($post['title'])): ?>
                <h3 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                <?php endif; ?>

                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>

                <?php if (!empty($post['media_url']) && $post['media_type'] == 'image'): ?>
                <div class="post-media">
                    <img src="uploads/posts/<?php echo htmlspecialchars($post['media_url']); ?>" alt="Post image">
                </div>
                <?php endif; ?>

                <div class="post-actions">
                    <button class="action-btn like-btn" data-post-id="<?php echo $post['id']; ?>">
                        <i class="fas fa-heart"></i>
                        <span class="like-count"><?php echo $post['likes_count']; ?></span> Likes
                    </button>
                    <button class="action-btn comment-btn" onclick="focusComment(<?php echo $post['id']; ?>)">
                        <i class="fas fa-comment"></i> Comment
                    </button>
                    <button class="action-btn share-btn">
                        <i class="fas fa-share"></i> Share
                    </button>
                </div>

                <div class="comments-section" id="comments-<?php echo $post['id']; ?>" style="display: none;">
                    <!-- Comments will load here -->
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-lightbulb fa-3x"></i>
                <h3>No innovations yet</h3>
                <p>Be the first to share your amazing ideas!</p>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn btn-primary">Join InspireMe</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="sidebar">
    <div class="sidebar-card">
        <h3 class="sidebar-title">Categories</h3>
        <div class="category-list">
            <a href="?category=technology" class="category-item">
                <span class="category-icon category-tech"><i class="fas fa-microchip"></i></span>
                <span>Technology</span>
            </a>
            <a href="?category=business" class="category-item">
                <span class="category-icon category-business"><i class="fas fa-chart-line"></i></span>
                <span>Business</span>
            </a>
            <a href="?category=design" class="category-item">
                <span class="category-icon category-design"><i class="fas fa-palette"></i></span>
                <span>Design</span>
            </a>
            <a href="?category=science" class="category-item">
                <span class="category-icon category-science"><i class="fas fa-flask"></i></span>
                <span>Science</span>
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="sidebar-card">
        <h3 class="sidebar-title">Quick Actions</h3>
        <a href="profile.php" class="btn btn-primary" style="width: 100%; margin-bottom: 0.5rem;">
            <i class="fas fa-user"></i> My Profile
        </a>
        <a href="explore.php" class="btn btn-outline" style="width: 100%;">
            <i class="fas fa-compass"></i> Explore
        </a>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>