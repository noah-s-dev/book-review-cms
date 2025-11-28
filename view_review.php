<?php
require_once 'includes/functions.php';

// Get review ID
$review_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$review_id) {
    setFlashMessage('Invalid review ID.', 'error');
    redirect('index.php');
}

// Get review data with user information
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT r.*, u.username, u.first_name, u.last_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.id = ?");
$stmt->execute([$review_id]);
$review = $stmt->fetch();

if (!$review) {
    setFlashMessage('Review not found.', 'error');
    redirect('index.php');
}

// Check if current user owns this review
$is_owner = isLoggedIn() && $_SESSION['user_id'] == $review['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($review['book_title']); ?> - Review - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo SITE_NAME; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="index.php">Home</a>
                    <?php if (isLoggedIn()): ?>
                        <a class="nav-link" href="my_reviews.php">My Reviews</a>
                        <a class="nav-link" href="add_review.php">Add Review</a>
                    <?php endif; ?>
                </div>
                <div class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                        <a class="nav-link" href="logout.php">Logout</a>
                    <?php else: ?>
                        <a class="nav-link" href="login.php">Login</a>
                        <a class="nav-link" href="register.php">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Review</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h2 class="mb-1"><?php echo htmlspecialchars($review['book_title']); ?></h2>
                                <h5 class="text-muted mb-0">by <?php echo htmlspecialchars($review['book_author']); ?></h5>
                            </div>
                            <div class="rating-large">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= $review['rating'] ? 'filled' : ''; ?>">★</span>
                                <?php endfor; ?>
                                <span class="ms-2 text-muted">(<?php echo $review['rating']; ?>/5)</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="review-text">
                            <?php echo nl2br(htmlspecialchars($review['review_text'])); ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    Reviewed by <strong><?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></strong>
                                    on <?php echo formatDate($review['created_at']); ?>
                                    <?php if ($review['updated_at'] != $review['created_at']): ?>
                                        <br>Last updated: <?php echo formatDate($review['updated_at']); ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                            <?php if ($is_owner): ?>
                                <div>
                                    <a href="edit_review.php?id=<?php echo $review['id']; ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                    <a href="my_reviews.php?delete=<?php echo $review['id']; ?>&token=<?php echo generateCSRFToken(); ?>" 
                                       class="btn btn-outline-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to delete this review?')">Delete</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">About This Review</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-4">Book:</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($review['book_title']); ?></dd>
                            
                            <dt class="col-sm-4">Author:</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($review['book_author']); ?></dd>
                            
                            <dt class="col-sm-4">Rating:</dt>
                            <dd class="col-sm-8">
                                <div class="rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="star <?php echo $i <= $review['rating'] ? 'filled' : ''; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            </dd>
                            
                            <dt class="col-sm-4">Reviewer:</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></dd>
                            
                            <dt class="col-sm-4">Posted:</dt>
                            <dd class="col-sm-8"><?php echo formatDate($review['created_at']); ?></dd>
                        </dl>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="index.php" class="btn btn-outline-primary">← Back to All Reviews</a>
                            <a href="index.php?author=<?php echo urlencode($review['book_author']); ?>" class="btn btn-outline-secondary">More by This Author</a>
                            <?php if (isLoggedIn()): ?>
                                <a href="add_review.php" class="btn btn-primary">Write Your Own Review</a>
                            <?php else: ?>
                                <a href="register.php" class="btn btn-primary">Join to Write Reviews</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-light mt-5 py-4">
        <div class="container text-center">
            <p class="text-muted mb-0">&copy; 2024 <?php echo SITE_NAME; ?>. Built with PHP and MySQL.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

