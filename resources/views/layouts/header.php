<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags for SEO -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EduVN - Online Course Platform - Learn and grow with our comprehensive courses">
    <meta name="keywords" content="online courses, education, learning platform">
    <meta name="author" content="EduVN - Online Course Platform">
    <meta property="og:title" content="EduVN - Online Course Platform">
    <meta property="og:description" content="Learn and grow with our comprehensive courses">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/images/course.svg">
    <link rel="shortcut icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/images/course.svg">
    
    <!-- Page Title -->
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - EduVN' : 'EduVN - Online Learning Platform'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/home.css">
</head>
<body>
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $isLoggedIn = isset($_SESSION['user_id']);
    $userEmail = $isLoggedIn ? (string)($_SESSION['user_email'] ?? '') : '';
    $userName = $isLoggedIn ? (string)($_SESSION['user_name'] ?? '') : '';
    if ($userName === '') {
        $userName = $userEmail !== '' ? strtok($userEmail, '@') : 'Account';
    }
    $userInitial = $userName !== '' ? strtoupper($userName[0]) : 'U';
    
    // Load categories for navbar
    $categoryModel = null;
    $categories = [];
    try {
        require_once MODELS_PATH . '/Category.php';
        $categoryModel = new Category();
        $categories = $categoryModel->getAll(0);
    } catch (Exception $e) {
        // Silently fail if categories can't be loaded
        error_log('Failed to load categories: ' . $e->getMessage());
    }
    ?>
    <!-- Set BASE_URL for JavaScript -->
    <script>
        window.BASE_URL = '<?php echo BASE_URL; ?>';
        window.ROUTE_URL_PREFIX = '<?php echo rtrim(BASE_URL, '/') . (php_sapi_name() === 'cli-server' ? '/index.php?url=' : '/'); ?>';
    </script>
    
    <!-- Header -->
    <header class="navbar-wrapper coursera-nav">
        <nav class="navbar navbar-expand-lg bg-white border-bottom">
            <div class="container-fluid px-4">
                <a class="navbar-brand coursera-brand" href="<?php echo route_url(''); ?>">EduVN</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        <a class="nav-link coursera-link" href="<?php echo route_url('courses'); ?>">
                            <span class="nav-link-text">All Courses</span>
                        </a>
                        
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle coursera-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="nav-link-text">Explore</span>
                                <i class="fas fa-chevron-down ms-1 small nav-link-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu p-4">
                                <div class="row g-4">
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mega-title">Explore roles</h6>
                                        <ul class="mega-list">
                                            <li><a href="#">Data Analyst</a></li>
                                            <li><a href="#">Project Manager</a></li>
                                            <li><a href="#">Cyber Security Analyst</a></li>
                                            <li><a href="#">Data Scientist</a></li>
                                            <li><a href="#">Business Intelligence Analyst</a></li>
                                            <li><a href="#">Digital Marketing Specialist</a></li>
                                            <li><a href="#">UI / UX Designer</a></li>
                                            <li><a href="#">Machine Learning Engineer</a></li>
                                            <li><a href="#">Social Media Specialist</a></li>
                                            <li><a href="#">Computer Support Specialist</a></li>
                                            <li><a href="#" class="mega-link">View all</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mega-title">Explore categories</h6>
                                        <ul class="mega-list">
                                            <?php foreach ($categories as $cat): ?>
                                                <li><a href="<?php echo route_url('courses/byCategory/' . urlencode($cat['name'])); ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                                            <?php endforeach; ?>
                                            <?php if (empty($categories)): ?>
                                                <li><a href="#">No categories available</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mega-title">Explore trending skills</h6>
                                        <ul class="mega-list">
                                            <li><a href="#">Python</a></li>
                                            <li><a href="#">Artificial Intelligence</a></li>
                                            <li><a href="#">Excel</a></li>
                                            <li><a href="#">Machine Learning</a></li>
                                            <li><a href="#">SQL</a></li>
                                            <li><a href="#">Project Management</a></li>
                                            <li><a href="#">Power BI</a></li>
                                            <li><a href="#">Marketing</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form class="coursera-search" role="search">
                            <input class="form-control" type="search" placeholder="What do you want to learn?" aria-label="Search">
                            <button class="btn coursera-search-btn" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                        <?php if ($isLoggedIn): ?>
                            <li class="nav-item dropdown user-menu">
                                <a class="nav-link d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="user-avatar" aria-hidden="true"><?php echo htmlspecialchars($userInitial); ?></span>
                                    <span class="user-name">Hi, <?php echo htmlspecialchars($userName); ?></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <span class="dropdown-item-text small text-muted">Signed in as <?php echo htmlspecialchars($userEmail); ?></span>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo route_url('auth/logout'); ?>">Log out</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link coursera-link" href="<?php echo route_url('auth/login'); ?>">
                                    <span class="nav-link-text">Log in</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="btn coursera-join" href="<?php echo route_url('auth/register'); ?>">Sign up</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content Wrapper -->
    <main class="main-content">
