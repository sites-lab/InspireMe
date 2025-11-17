<?php
require_once 'header.php';
require_once 'db.php';

$pdo = getDB();

// Get user from URL or current user
if (isset($_GET['user'])) {
    $username = $_GET['user'];
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
} elseif (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $username = $user['username'];
} else {
    header('Location: login.php');
    exit;
}

if (!$user) {
    header('Location: index.php');
    exit;
}

// Get user's posts
$stmt = $pdo->prepare('SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$posts = $stmt->fetchAll();

// Get stats
$stmt = $pdo->prepare('SELECT COUNT(*) as post_count FROM posts WHERE user_id = ?');
$stmt->execute([$user['id']]);
$post_count = $stmt->fetch()['post_count'];

$stmt = $pdo->prepare('SELECT COUNT(*) as follower_count FROM follows WHERE following_id = ?');
$stmt->execute([$user['id']]);
$follower_count = $stmt->fetch()['follower_count'];

$stmt = $pdo->prepare('SELECT COUNT(*) as following_count FROM follows WHERE follower_id = ?');
$stmt->execute([$user['id']]);
$following_count = $stmt->fetch()['following_count'];

// Check if current user follows this user
$is_following = false;
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $user['id']) {
    $stmt = $pdo->prepare('SELECT id FROM follows WHERE follower_id = ? AND following_id = ?');
    $stmt->execute([$_SESSION['user_id'], $user['id']]);
    $is_following = (bool)$stmt->fetch();
}

$is_own_profile = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id'];
?>

<div class="profile-container">
    <div class="profile-header">
        <div class="profile-avatar">
            <img src="assets/images/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Profile Picture">
            <?php if ($is_own_profile): ?>
            <button class="edit-avatar-btn" onclick="document.getElementById('avatar-upload').click()">
                <i class="fas fa-camera"></i>
            </button>
            <input type="file" id="avatar-upload" style="display: none;" accept="image/*">
            <?php endif; ?>
        </div>
        
        <div class="profile-info">
            <h1 class="profile-name">@<?php echo htmlspecialchars($user['username']); ?></h1>
            
            <?php if (!empty($user['bio'])): ?>
            <p class="profile-bio"><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
            <?php endif; ?>
            
            <div class="profile-meta">
                <?php if (!empty($user['location'])): ?>
                <span class="meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <?php echo htmlspecialchars($user['location']); ?>
                </span>
                <?php endif; ?>
                
                <?php if (!empty($user['website'])): ?>
                <span class="meta-item">
                    <i class="fas fa-globe"></i>
                    <a href="<?php echo htmlspecialchars($user['website']); ?>" target="_blank">Website</a>
                </span>
                <?php endif; ?>
                
                <span class="meta-item">
                    <i class="fas fa-calendar"></i>
                    Joined <?php echo date('F Y', strtotime($user['join_date'])); ?>
                </span>
            </div>
            
            <?php if (!empty($user['skills'])): ?>
            <div class="profile-skills">
                <h4>Skills & Interests</h4>
                <div class="skills-list">
                    <?php
                    $skills = explode(',', $user['skills']);
                    foreach ($skills as $skill): 
                        if (trim($skill)): 
                    ?>
                    <span class="skill-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="profile-stats">
            <div class="stat">
                <div class="stat-number"><?php echo $post_count; ?></div>
                <div class="stat-label">Posts</div>
            </div>
            <div class="stat">
                <div class="stat-number"><?php echo $follower_count; ?></div>
                <div class="stat-label">Followers</div>
            </div>
            <div class="stat">
                <div class="stat-number"><?php echo $following_count; ?></div>
                <div class="stat-label">Following</div>
            </div>
        </div>
        
        <div class="profile-actions">
            <?php if ($is_own_profile): ?>
            <button class="btn btn-primary" onclick="openEditModal()">
                <i class="fas fa-edit"></i> Edit Profile
            </button>
            <?php elseif (isset($_SESSION['user_id'])): ?>
            <button class="btn <?php echo $is_following ? 'btn-outline' : 'btn-primary'; ?>" id="follow-btn" 
                    onclick="toggleFollow(<?php echo $user['id']; ?>)">
                <i class="fas fa-<?php echo $is_following ? 'user-check' : 'user-plus'; ?>"></i>
                <?php echo $is_following ? 'Following' : 'Follow'; ?>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="profile-content">
        <div class="profile-tabs">
            <button class="tab-btn active" data-tab="posts">Posts</button>
            <button class="tab-btn" data-tab="about">About</button>
        </div>
        
        <div class="tab-content active" id="posts-tab">
            <?php if (!empty($posts)): ?>
                <div class="posts-container">
                    <?php foreach ($posts as $post): ?>
                    <div class="post-card">
                        <div class="post-header">
                            <span class="post-category"><?php echo ucfirst($post['category']); ?></span>
                            <div class="timestamp">
                                <?php echo date('M j, Y g:i A', strtotime($post['created_at'])); ?>
                            </div>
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
                            <button class="action-btn">
                                <i class="fas fa-comment"></i> 
                                <span><?php echo $post['comments_count']; ?> Comments</span>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-edit fa-3x"></i>
                    <h3>No posts yet</h3>
                    <p><?php echo $is_own_profile ? 'Share your first innovation!' : 'This user hasn\'t posted anything yet.'; ?></p>
                    <?php if ($is_own_profile): ?>
                        <a href="index.php" class="btn btn-primary">Create First Post</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="tab-content" id="about-tab">
            <!-- About content would go here -->
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2>Edit Profile</h2>
        <form id="editProfileForm" method="POST" action="update_profile.php">
            <div class="form-group">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-input" rows="4"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-input" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Website</label>
                <input type="url" name="website" class="form-input" value="<?php echo htmlspecialchars($user['website'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Skills (comma separated)</label>
                <input type="text" name="skills" class="form-input" value="<?php echo htmlspecialchars($user['skills'] ?? ''); ?>" 
                       placeholder="e.g., 3D Printing, Arduino, Business Development">
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-outline" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal() {
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function toggleFollow(userId) {
    // Follow/unfollow functionality
    console.log('Toggle follow:', userId);
}

// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab + '-tab').classList.add('active');
    });
});
</script>

<?php require_once 'footer.php'; ?>