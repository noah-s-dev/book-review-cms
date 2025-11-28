<?php
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!validateCSRFToken($csrf_token)) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize and validate input
        $form_data['username'] = sanitizeInput($_POST['username']);
        $form_data['email'] = sanitizeInput($_POST['email']);
        $form_data['first_name'] = sanitizeInput($_POST['first_name']);
        $form_data['last_name'] = sanitizeInput($_POST['last_name']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validation
        if (empty($form_data['username'])) {
            $errors[] = 'Username is required.';
        } elseif (!validateUsername($form_data['username'])) {
            $errors[] = 'Username must be 3-20 characters long and contain only letters, numbers, and underscores.';
        }
        
        if (empty($form_data['email'])) {
            $errors[] = 'Email is required.';
        } elseif (!validateEmail($form_data['email'])) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        if (empty($form_data['first_name'])) {
            $errors[] = 'First name is required.';
        }
        
        if (empty($form_data['last_name'])) {
            $errors[] = 'Last name is required.';
        }
        
        if (empty($password)) {
            $errors[] = 'Password is required.';
        } elseif (!validatePassword($password)) {
            $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
        }
        
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }
        
        // Check for existing username/email
        if (empty($errors)) {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$form_data['username'], $form_data['email']]);
            if ($stmt->fetch()) {
                $errors[] = 'Username or email already exists.';
            }
        }
        
        // Create user if no errors
        if (empty($errors)) {
            $password_hash = hashPassword($password);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$form_data['username'], $form_data['email'], $password_hash, $form_data['first_name'], $form_data['last_name']])) {
                setFlashMessage('Registration successful! Please log in.', 'success');
                redirect('login.php');
            } else {
                $errors[] = 'Registration failed. Please try again.';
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
    <title>Register - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo SITE_NAME; ?></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card fade-in">
                    <div class="card-header text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-plus" style="font-size: 3rem; color: var(--primary-color);"></i>
                        </div>
                        <h4 class="mb-0 text-gradient">Join Our Community</h4>
                        <p class="text-muted mb-0">Create your account to start sharing book reviews</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">
                                            <i class="fas fa-user"></i> First Name
                                        </label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" 
                                               placeholder="Enter your first name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">
                                            <i class="fas fa-user"></i> Last Name
                                        </label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>" 
                                               placeholder="Enter your last name" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-at"></i> Username
                                </label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>" 
                                       placeholder="Choose a username" required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle"></i> 3-20 characters, letters, numbers, and underscores only.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" 
                                       placeholder="Enter your email address" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">
                                            <i class="fas fa-lock"></i> Password
                                        </label>
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Create a password" required>
                                        <div class="form-text">
                                            <i class="fas fa-shield-alt"></i> Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">
                                            <i class="fas fa-lock"></i> Confirm Password
                                        </label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                               placeholder="Confirm your password" required>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                <i class="fas fa-user-plus"></i> Create Account
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted">Already have an account? 
                                <a href="login.php" class="text-primary fw-semibold">Login here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                        <li><a href="login.php" class="text-white-50">Login</a></li>
                        <li><a href="register.php" class="text-white-50">Register</a></li>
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

