<?php
require_once 'includes/functions.php';

// Require login
requireLogin();

// Get review ID
$review_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$review_id) {
    setFlashMessage('Invalid review ID.', 'error');
    redirect('my_reviews.php');
}

// Get review data
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM reviews WHERE id = ? AND user_id = ?");
$stmt->execute([$review_id, $_SESSION['user_id']]);
$review = $stmt->fetch();

if (!$review) {
    setFlashMessage('Review not found or you do not have permission to edit it.', 'error');
    redirect('my_reviews.php');
}

$errors = [];
$form_data = $review; // Pre-populate with existing data

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!validateCSRFToken($csrf_token)) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize and validate input
        $form_data['book_title'] = sanitizeInput($_POST['book_title']);
        $form_data['book_author'] = sanitizeInput($_POST['book_author']);
        $form_data['rating'] = (int)$_POST['rating'];
        $form_data['review_text'] = sanitizeInput($_POST['review_text']);
        
        // Validation
        if (empty($form_data['book_title'])) {
            $errors[] = 'Book title is required.';
        }
        
        if (empty($form_data['book_author'])) {
            $errors[] = 'Book author is required.';
        }
        
        if (!validateRating($form_data['rating'])) {
            $errors[] = 'Please select a valid rating (1-5 stars).';
        }
        
        if (empty($form_data['review_text'])) {
            $errors[] = 'Review text is required.';
        } elseif (strlen($form_data['review_text']) < 50) {
            $errors[] = 'Review must be at least 50 characters long.';
        }
        
        // Update review if no errors
        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE reviews SET book_title = ?, book_author = ?, rating = ?, review_text = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ?");
            
            if ($stmt->execute([$form_data['book_title'], $form_data['book_author'], $form_data['rating'], $form_data['review_text'], $review_id, $_SESSION['user_id']])) {
                setFlashMessage('Review updated successfully!', 'success');
                redirect('my_reviews.php');
            } else {
                $errors[] = 'Failed to update review. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Review - <?php echo SITE_NAME; ?></title>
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
                    <a class="nav-link" href="my_reviews.php">My Reviews</a>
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Edit Review</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="book_title" class="form-label">Book Title</label>
                                <input type="text" class="form-control" id="book_title" name="book_title" 
                                       value="<?php echo htmlspecialchars($form_data['book_title']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="book_author" class="form-label">Author</label>
                                <input type="text" class="form-control" id="book_author" name="book_author" 
                                       value="<?php echo htmlspecialchars($form_data['book_author']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating</label>
                                <select class="form-select" id="rating" name="rating" required>
                                    <option value="">Select a rating</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $form_data['rating'] == $i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="review_text" class="form-label">Review</label>
                                <textarea class="form-control" id="review_text" name="review_text" rows="6" 
                                          placeholder="Write your review here... (minimum 50 characters)" required><?php echo htmlspecialchars($form_data['review_text']); ?></textarea>
                                <div class="form-text">Share your thoughts about this book. What did you like or dislike?</div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="my_reviews.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Review</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

