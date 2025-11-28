<?php
require_once 'includes/functions.php';

// Get search parameters
$search_title = isset($_GET['title']) ? sanitizeInput($_GET['title']) : '';
$search_author = isset($_GET['author']) ? sanitizeInput($_GET['author']) : '';
$sort_by = isset($_GET['sort']) ? sanitizeInput($_GET['sort']) : 'newest';

// Build query
$where_conditions = [];
$params = [];

if (!empty($search_title)) {
    $where_conditions[] = "r.book_title LIKE ?";
    $params[] = "%$search_title%";
}

if (!empty($search_author)) {
    $where_conditions[] = "r.book_author LIKE ?";
    $params[] = "%$search_author%";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Sort options
$sort_options = [
    'newest' => 'r.created_at DESC',
    'oldest' => 'r.created_at ASC',
    'rating_high' => 'r.rating DESC',
    'rating_low' => 'r.rating ASC',
    'title' => 'r.book_title ASC',
    'author' => 'r.book_author ASC'
];

$order_by = isset($sort_options[$sort_by]) ? $sort_options[$sort_by] : $sort_options['newest'];

// Get reviews
$pdo = getDBConnection();
$sql = "SELECT r.*, u.username, u.first_name, u.last_name 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        $where_clause 
        ORDER BY $order_by";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Book Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                    <a class="nav-link active" href="index.php">Home</a>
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
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type'] == 'error' ? 'danger' : $flash['type']; ?> alert-dismissible fade show">
                <?php echo $flash['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Hero Section -->
        <div class="jumbotron mb-5 fade-in">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 mb-3">Welcome to <?php echo SITE_NAME; ?></h1>
                    <p class="lead mb-4">Discover great books through honest reviews from fellow readers. Share your own reading experiences and help others find their next favorite book.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <?php if (!isLoggedIn()): ?>
                            <a class="btn btn-primary btn-lg" href="register.php">
                                <i class="fas fa-user-plus"></i> Join Our Community
                            </a>
                            <a class="btn btn-outline-light btn-lg" href="login.php">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        <?php else: ?>
                            <a class="btn btn-primary btn-lg" href="add_review.php">
                                <i class="fas fa-pen"></i> Write a Review
                            </a>
                            <a class="btn btn-outline-light btn-lg" href="my_reviews.php">
                                <i class="fas fa-book"></i> My Reviews
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="hero-icon">
                        <i class="fas fa-book-open" style="font-size: 8rem; color: rgba(255, 255, 255, 0.8);"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="card search-card mb-4 fade-in">
            <div class="card-body">
                <h5 class="card-title mb-3 text-gradient">🔍 Search & Filter Reviews</h5>
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="title" class="form-label">📚 Search by Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($search_title); ?>" placeholder="Enter book title">
                    </div>
                    <div class="col-md-4">
                        <label for="author" class="form-label">✍️ Search by Author</label>
                        <input type="text" class="form-control" id="author" name="author" 
                               value="<?php echo htmlspecialchars($search_author); ?>" placeholder="Enter author name">
                    </div>
                    <div class="col-md-3">
                        <label for="sort" class="form-label">📊 Sort by</label>
                        <select class="form-select" id="sort" name="sort">
                            <option value="newest" <?php echo $sort_by == 'newest' ? 'selected' : ''; ?>>🆕 Newest First</option>
                            <option value="oldest" <?php echo $sort_by == 'oldest' ? 'selected' : ''; ?>>📅 Oldest First</option>
                            <option value="rating_high" <?php echo $sort_by == 'rating_high' ? 'selected' : ''; ?>>⭐ Highest Rating</option>
                            <option value="rating_low" <?php echo $sort_by == 'rating_low' ? 'selected' : ''; ?>>📉 Lowest Rating</option>
                            <option value="title" <?php echo $sort_by == 'title' ? 'selected' : ''; ?>>📖 Title A-Z</option>
                            <option value="author" <?php echo $sort_by == 'author' ? 'selected' : ''; ?>>👤 Author A-Z</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
                <?php if (!empty($search_title) || !empty($search_author)): ?>
                    <div class="mt-3">
                        <a href="index.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times"></i> Clear Search
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="d-flex justify-content-between align-items-center mb-4 slide-in-left">
            <h2 class="text-gradient">📚 Book Reviews</h2>
            <span class="badge bg-primary fs-6"><?php echo count($reviews); ?> review<?php echo count($reviews) != 1 ? 's' : ''; ?> found</span>
        </div>

        <?php if (empty($reviews)): ?>
            <div class="text-center py-5 fade-in">
                <div class="mb-4">
                    <i class="fas fa-book-open" style="font-size: 4rem; color: var(--text-muted);"></i>
                </div>
                <h4 class="text-gradient">No reviews found</h4>
                <?php if (!empty($search_title) || !empty($search_author)): ?>
                    <p class="text-muted">Try adjusting your search criteria or <a href="index.php" class="text-primary">view all reviews</a>.</p>
                <?php else: ?>
                    <p class="text-muted">Be the first to share a book review!</p>
                    <?php if (isLoggedIn()): ?>
                        <a href="add_review.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-pen"></i> Write the First Review
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i> Join to Write Reviews
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($reviews as $index => $review): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 slide-in-<?php echo $index % 2 == 0 ? 'left' : 'right'; ?>">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-truncate"><?php echo htmlspecialchars($review['book_title']); ?></h5>
                                <div class="rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="star <?php echo $i <= $review['rating'] ? 'filled' : ''; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-2">
                                    <i class="fas fa-user-edit"></i> by <?php echo htmlspecialchars($review['book_author']); ?>
                                </p>
                                <p class="card-text text-truncate-3"><?php echo nl2br(htmlspecialchars(truncateText($review['review_text'], 200))); ?></p>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?> 
                                        <br><i class="fas fa-calendar"></i> <?php echo formatDate($review['created_at']); ?>
                                    </small>
                                    <a href="view_review.php?id=<?php echo $review['id']; ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer class="mt-5">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="text-white mb-3">📚 About <?php echo SITE_NAME; ?></h5>
                    <p class="text-white-50">Discover great books through honest reviews from fellow readers. Share your reading experiences and help others find their next favorite book.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="text-white mb-3">🔗 Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50">Home</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="my_reviews.php" class="text-white-50">My Reviews</a></li>
                            <li><a href="add_review.php" class="text-white-50">Add Review</a></li>
                        <?php else: ?>
                            <li><a href="login.php" class="text-white-50">Login</a></li>
                            <li><a href="register.php" class="text-white-50">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="text-white mb-3">📞 Contact</h5>
                    <p class="text-white-50">
                        <i class="fas fa-envelope"></i> info@bookreviewcms.com<br>
                        <i class="fas fa-phone"></i> +1 (555) 123-4567<br>
                        <i class="fas fa-map-marker-alt"></i> Book Street, Reading City
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Copyright Section -->
        <div class="copyright-section">
            <div class="text-center my-2">
                <div>
                    <span>© 2025 . </span>
                    <span class="text-primary">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

