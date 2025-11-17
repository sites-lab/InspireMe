// Like/Unlike functionality
document.addEventListener('DOMContentLoaded', function() {
    // Like buttons
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const postId = this.dataset.postId;
            likePost(postId, this);
        });
    });

    // Flash messages auto-hide
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Tab functionality
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const tabName = this.dataset.tab;
            
            // Remove active class from all tabs and contents
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            // Add active class to current tab and content
            this.classList.add('active');
            document.getElementById(tabName + '-tab').classList.add('active');
        });
    });
});

async function likePost(postId, button) {
    try {
        const response = await fetch('like.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'post_id=' + postId
        });
        
        const data = await response.json();
        
        if (data.success) {
            const likeCount = button.querySelector('.like-count');
            const icon = button.querySelector('i');
            
            if (data.action === 'liked') {
                button.classList.add('liked');
                likeCount.textContent = parseInt(likeCount.textContent) + 1;
                icon.className = 'fas fa-heart';
            } else {
                button.classList.remove('liked');
                likeCount.textContent = parseInt(likeCount.textContent) - 1;
                icon.className = 'far fa-heart';
            }
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while processing your request.');
    }
}

function focusComment(postId) {
    const commentsSection = document.getElementById('comments-' + postId);
    const commentInput = commentsSection.querySelector('.comment-input');
    
    if (commentsSection.style.display === 'none') {
        loadComments(postId);
        commentsSection.style.display = 'block';
    }
    
    if (commentInput) {
        commentInput.focus();
    }
}

async function loadComments(postId) {
    try {
        const response = await fetch('get_comments.php?post_id=' + postId);
        const comments = await response.json();
        
        const commentsSection = document.getElementById('comments-' + postId);
        commentsSection.innerHTML = comments.map(comment => `
            <div class="comment">
                <div class="comment-header">
                    <strong>@${comment.username}</strong>
                    <span class="comment-time">${comment.time}</span>
                </div>
                <div class="comment-content">${comment.content}</div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading comments:', error);
    }
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
});

// File upload preview
document.addEventListener('DOMContentLoaded', function() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Create preview if needed
                    const preview = document.getElementById(this.dataset.preview);
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });
});

// Form validation
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    let valid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#ef4444';
            valid = false;
        } else {
            input.style.borderColor = '';
        }
    });
    
    return valid;
}

// Auto-resize textarea
function autoResize(textarea) {
    textarea.style.height = 'auto';
    textarea.style.height = textarea.scrollHeight + 'px';
}