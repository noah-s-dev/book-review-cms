<?php
/**
 * Installation and System Check Script
 * This script helps verify that the Book Review CMS is properly installed
 */

// Prevent running this script in production
if (isset($_GET['disable']) && $_GET['disable'] === 'install') {
    die('Installation script has been disabled for security.');
}

$errors = [];
$warnings = [];
$success = [];

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    $errors[] = 'PHP 7.4 or higher is required. Current version: ' . PHP_VERSION;
} else {
    $success[] = 'PHP version is compatible: ' . PHP_VERSION;
}

// Check required PHP extensions
$required_extensions = ['pdo', 'pdo_mysql', 'session', 'filter'];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $errors[] = "Required PHP extension '$ext' is not loaded.";
    } else {
        $success[] = "PHP extension '$ext' is loaded.";
    }
}

// Check if config file exists
if (!file_exists('includes/config.php')) {
    $errors[] = 'Configuration file (includes/config.php) not found.';
} else {
    $success[] = 'Configuration file found.';
    
    // Include config and test database connection
    require_once 'includes/config.php';
    
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $success[] = 'Database connection successful.';
        
        // Check if tables exist
        $tables = ['users', 'reviews'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                $success[] = "Table '$table' exists.";
            } else {
                $errors[] = "Table '$table' does not exist. Please run the database.sql script.";
            }
        }
        
        // Check if sample data exists
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $user_count = $stmt->fetch()['count'];
        
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM reviews");
        $review_count = $stmt->fetch()['count'];
        
        if ($user_count > 0) {
            $success[] = "Found $user_count user(s) in database.";
        } else {
            $warnings[] = 'No users found in database. You may need to register the first user.';
        }
        
        if ($review_count > 0) {
            $success[] = "Found $review_count review(s) in database.";
        } else {
            $warnings[] = 'No reviews found in database. This is normal for a fresh installation.';
        }
        
    } catch (PDOException $e) {
        $errors[] = 'Database connection failed: ' . $e->getMessage();
    }
}

// Check file permissions
$writable_dirs = ['includes'];
foreach ($writable_dirs as $dir) {
    if (is_writable($dir)) {
        $success[] = "Directory '$dir' is writable.";
    } else {
        $warnings[] = "Directory '$dir' may not be writable. This could cause issues.";
    }
}

// Check if running on HTTPS (for production)
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    $success[] = 'Running on HTTPS (secure connection).';
} else {
    $warnings[] = 'Not running on HTTPS. Consider using SSL/TLS for production.';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Check - Book Review CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .check-item {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        .check-item:last-child {
            border-bottom: none;
        }
        .status-icon {
            width: 20px;
            display: inline-block;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">Book Review CMS - Installation Check</h3>
                    </div>
                    <div class="card-body">
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <h5><i class="fas fa-exclamation-triangle"></i> Critical Issues Found</h5>
                                <p>The following issues must be resolved before the system can function properly:</p>
                                <?php foreach ($errors as $error): ?>
                                    <div class="check-item">
                                        <span class="status-icon text-danger">✗</span>
                                        <?php echo htmlspecialchars($error); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($warnings)): ?>
                            <div class="alert alert-warning">
                                <h5><i class="fas fa-exclamation-circle"></i> Warnings</h5>
                                <p>The following issues should be addressed for optimal performance:</p>
                                <?php foreach ($warnings as $warning): ?>
                                    <div class="check-item">
                                        <span class="status-icon text-warning">⚠</span>
                                        <?php echo htmlspecialchars($warning); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success">
                                <h5><i class="fas fa-check-circle"></i> System Status</h5>
                                <p>The following components are working correctly:</p>
                                <?php foreach ($success as $item): ?>
                                    <div class="check-item">
                                        <span class="status-icon text-success">✓</span>
                                        <?php echo htmlspecialchars($item); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <h5>Installation Status</h5>
                            <?php if (empty($errors)): ?>
                                <div class="alert alert-success">
                                    <strong>✓ Installation Complete!</strong><br>
                                    Your Book Review CMS is ready to use. You can now:
                                    <ul class="mt-2 mb-0">
                                        <li><a href="index.php">Visit the homepage</a></li>
                                        <li><a href="register.php">Register a new account</a></li>
                                        <li><a href="login.php">Login with existing account</a></li>
                                    </ul>
                                </div>
                                <div class="alert alert-info">
                                    <strong>Security Note:</strong> For security reasons, consider removing or renaming this install.php file after installation is complete.
                                </div>
                            <?php else: ?>
                                <div class="alert alert-danger">
                                    <strong>✗ Installation Incomplete</strong><br>
                                    Please resolve the critical issues listed above before using the system.
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mt-4">
                            <h5>Quick Setup Guide</h5>
                            <ol>
                                <li>Import the database schema: <code>mysql -u username -p database_name &lt; database.sql</code></li>
                                <li>Update database credentials in <code>includes/config.php</code></li>
                                <li>Set appropriate file permissions</li>
                                <li>Visit your site and register the first user account</li>
                                <li>Remove this install.php file for security</li>
                            </ol>
                        </div>
                        
                        <div class="mt-4">
                            <h5>Default Admin Account</h5>
                            <p>A default admin account is included in the sample data:</p>
                            <ul>
                                <li><strong>Username:</strong> admin</li>
                                <li><strong>Password:</strong> admin123</li>
                            </ul>
                            <div class="alert alert-warning">
                                <strong>Important:</strong> Change this password immediately after logging in!
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary">Go to Homepage</a>
                            <a href="README.md" class="btn btn-outline-secondary">View Documentation</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

