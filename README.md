# 📚 Book Review CMS

A modern, elegant Content Management System for book reviews built with PHP and MySQL. This system provides a beautiful, responsive interface for users to share and discover book reviews with advanced search and filtering capabilities.

## 🛠️ Technologies Used

### Backend
- **PHP 7.4+** - Server-side scripting language
- **MySQL 5.7+** - Relational database management system
- **PDO** - Database abstraction layer for secure database operations

### Frontend
- **HTML5** - Semantic markup structure
- **CSS3** - Modern styling with CSS variables and animations
- **Bootstrap 5.1.3** - Responsive UI framework
- **Font Awesome 6.0** - Icon library for enhanced UX
- **JavaScript** - Interactive functionality

### Development & Deployment
- **Apache/Nginx** - Web server
- **Git** - Version control
- **XAMPP/WAMP** - Local development environment

## 📋 Project Overview

The Book Review CMS is a comprehensive web application that allows users to create accounts, share book reviews, and discover new books through an intuitive search and filtering system. The platform features a modern, responsive design with smooth animations and a user-friendly interface.

### Core Purpose
- Enable book enthusiasts to share their reading experiences
- Provide a platform for discovering new books through community reviews
- Create a social reading community with user-generated content
- Offer advanced search and filtering capabilities for finding specific books

## ✨ Key Features

### 🔐 User Authentication
- Secure user registration with email validation
- Password hashing using PHP's `password_hash()` function
- Session management with automatic timeout
- CSRF protection on all forms

### 📖 Review Management
- **Create Reviews**: Add detailed book reviews with ratings (1-5 stars)
- **Edit Reviews**: Modify existing reviews with full editing capabilities
- **Delete Reviews**: Remove reviews with confirmation
- **View Reviews**: Read full review content with author information

### 🔍 Search & Discovery
- **Title Search**: Find books by title with partial matching
- **Author Search**: Search for books by specific authors
- **Advanced Filtering**: Sort by newest, oldest, rating, title, or author
- **Real-time Results**: Instant search results with clear feedback

### 🎨 Modern UI/UX
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile
- **Modern Animations**: Smooth fade-in and slide-in effects
- **Interactive Elements**: Hover effects and visual feedback
- **Beautiful Typography**: Google Fonts (Inter & Poppins) integration
- **Icon Integration**: Font Awesome icons throughout the interface

### 🛡️ Security Features
- **Input Validation**: Comprehensive validation for all user inputs
- **SQL Injection Prevention**: Prepared statements for all database queries
- **XSS Protection**: Output escaping using `htmlspecialchars()`
- **Session Security**: Secure session handling with timeout
- **Password Security**: Strong password requirements and hashing

## 👥 User Roles

### 🚶 Visitors (Non-authenticated)
- Browse all published book reviews
- Search for books by title or author
- Filter and sort reviews by various criteria
- View detailed review content
- Access registration and login pages

### 👤 Registered Users
- All visitor capabilities
- Create and publish book reviews
- Edit and delete their own reviews
- Manage personal review collection
- Update profile information
- Access personalized dashboard

### 🔧 Administrator (Future Enhancement)
- All user capabilities
- Moderate user-generated content
- Manage user accounts
- View system statistics
- Configure system settings

## 📁 Project Structure

```
book-review-cms/
├── 📁 css/
│   └── style.css                 # Modern CSS with animations and responsive design
├── 📁 includes/
│   ├── config.php               # Database configuration and site settings
│   └── functions.php            # Common functions and utilities
├── 📄 .htaccess                 # Apache configuration for clean URLs
├── 📄 database.sql              # Database schema and sample data
├── 📄 index.php                 # Homepage with review browsing and search
├── 📄 login.php                 # User authentication page
├── 📄 register.php              # User registration page
├── 📄 logout.php                # Session termination
├── 📄 add_review.php            # Create new book review
├── 📄 edit_review.php           # Edit existing review
├── 📄 my_reviews.php            # User's review management dashboard
├── 📄 view_review.php           # Individual review display page
├── 📄 install.php               # Database installation script
└── 📄 README.md                 # Project documentation
```

## 🚀 Setup Instructions

### Prerequisites
- **PHP 7.4 or higher** with PDO MySQL extension
- **MySQL 5.7 or higher** (or MariaDB 10.2+)
- **Web server** (Apache, Nginx, or built-in PHP server)
- **Composer** (optional, for dependency management)

### Step 1: Download and Extract
```bash
# Clone or download the project
git clone https://github.com/noah-s-dev/book-review-cms.git
cd book-review-cms
```

### Step 2: Database Setup
1. **Create Database**:
```sql
CREATE DATABASE book_review_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Import Schema**:
```bash
mysql -u your_username -p book_review_cms < database.sql
```

### Step 3: Configuration
Edit `includes/config.php`:
```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'book_review_cms');
define('DB_USER', 'your_mysql_username');
define('DB_PASS', 'your_mysql_password');

// Site Configuration
define('SITE_NAME', 'Book Review CMS');
define('SITE_URL', 'http://localhost/book-review-cms');
```

### Step 4: Web Server Configuration

#### Apache/XAMPP Setup (Recommended)
1. **Place project in web server directory**:
   - For XAMPP: Copy the `book-review-cms` folder to `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/` (Linux)
   - For Apache: Place in your web root directory (e.g., `/var/www/html/` on Linux)

2. Enable mod_rewrite (if not already enabled):
```bash
# Linux
sudo a2enmod rewrite
sudo systemctl restart apache2

# Windows (XAMPP) - Usually enabled by default
```

3. Set file permissions (Linux only):
```bash
chmod 755 /path/to/book-review-cms
chmod 644 /path/to/book-review-cms/*.php
```

#### Alternative: PHP Built-in Server
If you prefer using PHP's built-in server, note that you'll need to access it via the port:
```bash
cd book-review-cms
php -S localhost:8000
# Then access at http://localhost:8000
```

### Step 5: Initial Access
1. Visit `http://localhost/book-review-cms` (or your domain)
2. Register a new account or use the default admin:
   - Username: `admin`
   - Password: `admin123`
3. **Important**: Change the default password immediately!

## 📖 Usage Guide

### For New Users
1. **Registration**: Click "Register" and fill in your details
2. **Login**: Use your username/email and password to sign in
3. **First Review**: Click "Add Review" to share your first book review
4. **Explore**: Browse other reviews and discover new books

### For Existing Users
1. **Login**: Access your account from the homepage
2. **Manage Reviews**: Visit "My Reviews" to edit or delete your reviews
3. **Add More**: Continue sharing your reading experiences
4. **Search**: Use the search functionality to find specific books

### For Administrators
1. **Monitor**: Check user registrations and review submissions
2. **Moderate**: Review content for appropriateness (if needed)
3. **Maintain**: Regular database backups and system updates

## 🎯 Intended Use

### Primary Use Cases
- **Book Clubs**: Share and discuss book recommendations
- **Libraries**: Community-driven book discovery platform
- **Educational Institutions**: Student book review assignments
- **Personal Use**: Track and share personal reading experiences
- **Small Communities**: Local book enthusiast groups

### Target Audience
- **Book Enthusiasts**: People who love reading and sharing recommendations
- **Students**: Academic book review assignments and discussions
- **Book Clubs**: Organized reading groups and communities
- **Librarians**: Community engagement and book discovery
- **Authors**: Understanding reader feedback and preferences

### Business Applications
- **Independent Bookstores**: Community engagement and recommendations
- **Publishing Houses**: Reader feedback and market research
- **Educational Platforms**: Student engagement and learning tools
- **Content Creators**: Book review blogs and YouTube channels

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

## 🤝 Support & Contact

### Getting Help
1. **Documentation**: Review this README thoroughly
2. **Troubleshooting**: Check the troubleshooting section above
3. **Community**: Join our community forums for assistance
4. **Professional Support**: Contact RiverTheme for expert help

---

**Developed by RiverTheme**

*Empowering book lovers to share their passion for reading*

