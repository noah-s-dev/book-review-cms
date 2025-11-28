<?php
require_once 'includes/functions.php';

// Require login
requireLogin();

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $review_id = (int)$_GET['delete'];
    $csrf_token = $_GET['token'] ?? '';
    
    if (validateCSRFToken($csrf_token)) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$review_id, $_SESSION['user_id']])) {
            setFlashMessage('Review deleted successfully.', 'success');
        } else {
            setFlashMessage('Failed to delete review.', 'error');
        }
    } else {
        setFlashMessage('Invalid request.', 'error');
    }
    redirect('my_reviews.php');
}

// Get user's reviews
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM reviews WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$reviews = $stmt->fetchAll();

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reviews - <?php echo SITE_NAME; ?></title>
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
                    <a class="nav-link active" href="my_reviews.php">My Reviews</a>
                    <a class="nav-link" href="add_review.php">Add Review</a>
                </div>
                <div class="navbar-nav">
                    <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <a class="nav-link" href="logout.php">Logout</a>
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

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>My Reviews</h2>
            <a href="add_review.php" class="btn btn-primary">Add New Review</a>
        </div>

        <?php if (empty($reviews)): ?>
            <div class="text-center py-5">
                <h4>No reviews yet</h4>
                <p class="text-muted">You haven't written any reviews yet. Start by adding your first review!</p>
                <a href="add_review.php" class="btn btn-primary">Add Your First Review</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($reviews as $review): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><?php echo htmlspecialchars($review['book_title']); ?></h5>
                                <div class="rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="star <?php echo $i <= $review['rating'] ? 'filled' : ''; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-2">by <?php echo htmlspecialchars($review['book_author']); ?></p>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars(truncateText($review['review_text'], 200))); ?></p>
                                <small class="text-muted">Posted on <?php echo formatDate($review['created_at']); ?></small>
                            </div>
                            <div class="card-footer">
                                <div class="btn-group w-100">
                                    <a href="edit_review.php?id=<?php echo $review['id']; ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                    <a href="view_review.php?id=<?php echo $review['id']; ?>" class="btn btn-outline-info btn-sm">View</a>
                                    <a href="my_reviews.php?delete=<?php echo $review['id']; ?>&token=<?php echo generateCSRFToken(); ?>" 
                                       class="btn btn-outline-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to delete this review?')">Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

