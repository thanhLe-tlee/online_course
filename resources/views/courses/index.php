<?php
$page_title = 'All Courses';
include VIEWS_PATH . '/layouts/header.php';

$coursesByCategory = isset($coursesByCategory) ? $coursesByCategory : [];
?>

<main class="min-vh-100">
    <div class="container py-5">
        <!-- Page Title Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="h3 fw-bold mb-2">All Courses</h2>
            </div>
        </div>

        <!-- Courses by Category -->
        <?php if (empty($coursesByCategory)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No courses available at this time.
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($coursesByCategory as $categoryName => $courses): ?>
                <div class="mb-5">
                    <!-- Category Section Title -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h3 class="h5 fw-bold mb-1"><?php echo htmlspecialchars($categoryName); ?></h3>
                            <small class="text-muted"><?php echo count($courses); ?> course<?php echo count($courses) !== 1 ? 's' : ''; ?></small>
                        </div>
                        <a href="<?php echo route_url('courses/byCategory/' . urlencode($categoryName)); ?>" class="btn btn-sm btn-outline-primary">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <!-- Courses Grid for this Category -->
                    <div class="row g-4 mb-4">
                        <?php 
                        // Show only first 4 courses per category
                        $displayed = 0;
                        foreach ($courses as $course): 
                            if ($displayed >= 4) break;
                            $displayed++;
                            $thumbPath = !empty($course['thumbnail_url']) ? $course['thumbnail_url'] : 'images/course.svg';
                            $thumbUrl = BASE_URL . '/' . ltrim($thumbPath, '/');
                        ?>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <div class="card h-100 shadow-sm">
                                    <img src="<?php echo htmlspecialchars($thumbUrl); ?>" class="card-img-top course-thumb" alt="<?php echo htmlspecialchars($course['title']); ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title mb-2 small"><?php echo htmlspecialchars($course['title']); ?></h6>
                                        <p class="card-text text-muted small mb-2">
                                            <?php echo htmlspecialchars(substr($course['description'], 0, 80)); ?><?php echo strlen($course['description']) > 80 ? '...' : ''; ?>
                                        </p>

                                        <div class="mt-auto">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <small class="text-primary fw-bold">$<?php echo number_format($course['price'], 2); ?></small>
                                                <small class="text-warning">
                                                    <i class="fas fa-star"></i> <?php echo htmlspecialchars($course['rating'] ?? '0'); ?>
                                                </small>
                                            </div>
                                            <a href="<?php echo route_url('course/detail/' . (int)$course['id']); ?>" class="btn btn-sm btn-outline-primary w-100">View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Divider -->
                    <hr class="my-5">
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
