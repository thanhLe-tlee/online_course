<?php
$page_title = isset($page_title) ? $page_title : 'Course Detail';
include VIEWS_PATH . '/layouts/header.php';

$course = isset($course) ? $course : null;
$breadcrumbs = isset($breadcrumbs) ? $breadcrumbs : '';

if (!$course) {
    echo '<div class="alert alert-warning">Course not found.</div>';
    include VIEWS_PATH . '/layouts/footer.php';
    exit;
}

$mapsEmbedUrl = get_google_maps_embed_url($course['location_address'] ?? '', $course['map_link'] ?? '');
$thumbPath = !empty($course['thumbnail_url']) ? $course['thumbnail_url'] : 'images/course.svg';
$thumbUrl = BASE_URL . '/' . ltrim($thumbPath, '/');
?>

<main class="min-vh-100">
    <div class="container py-4">
        <!-- Breadcrumb Navigation -->
        <div class="mb-4">
            <?php echo $breadcrumbs; ?>
        </div>

        <!-- Back Button -->
        <a href="<?php echo route_url('courses'); ?>" class="btn btn-outline-secondary mb-4">
            <i class="fas fa-arrow-left me-2"></i>Back to Courses
        </a>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="badge bg-primary me-2"><?php echo htmlspecialchars($course['category_name'] ?? 'Uncategorized'); ?></span>
                            <span class="badge bg-info">
                                <i class="fas fa-star"></i> <?php echo htmlspecialchars($course['rating'] ?? '0'); ?>
                            </span>
                        </div>

                        <img src="<?php echo htmlspecialchars($thumbUrl); ?>" class="img-fluid rounded mb-3 course-thumb-lg" alt="<?php echo htmlspecialchars($course['title']); ?>">

                        <h1 class="mb-3"><?php echo htmlspecialchars($course['title']); ?></h1>

                        <div class="d-flex align-items-center mb-4">
                            <span class="h3 text-primary me-3 mb-0">$<?php echo number_format((float)$course['price'], 2); ?></span>
                            <button class="btn btn-lg btn-primary">
                                Enroll Now
                            </button>
                        </div>

                        <hr>

                        <h5 class="mb-3">Course Description</h5>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>

                        <hr>

                        <!-- Course Information -->
                        <div class="row mt-4 mb-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-calendar text-primary me-2"></i>Created
                                </h6>
                                <p class="text-muted">
                                    <?php echo date('F d, Y', strtotime($course['created_at'])); ?>
                                </p>
                            </div>

                            <div class="col-md-6">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-video text-primary me-2"></i>Format
                                </h6>
                                <p class="text-muted">Online with Live Sessions</p>
                            </div>
                        </div>

                        <hr>

                        <!-- Instructor Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-user text-primary me-2"></i>Instructor
                                </h6>
                                <p class="text-muted">
                                    <?php echo htmlspecialchars($course['instructor_email'] ?? 'Instructor'); ?>
                                </p>
                            </div>

                            <div class="col-md-6">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-phone text-primary me-2"></i>Support
                                </h6>
                                <p class="text-muted">support@eduvn.com</p>
                            </div>
                        </div>

                        <hr>

                        <!-- Location & Google Maps Section -->
                        <h5 class="mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>Support Center / Offline Location
                        </h5>

                        <div class="row">
                            <!-- Google Maps Embed -->
                            <?php if ($mapsEmbedUrl): ?>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body p-0">
                                            <iframe 
                                                width="100%" 
                                                height="300" 
                                                style="border:0; border-radius: 8px;" 
                                                loading="lazy" 
                                                allowfullscreen="" 
                                                referrerpolicy="no-referrer-when-downgrade"
                                                src="<?php echo htmlspecialchars($mapsEmbedUrl); ?>">
                                            </iframe>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body">
                        <h5 class="mb-3">Course Summary</h5>

                        <div class="mb-3">
                            <p class="text-muted small mb-1">Price</p>
                            <h4 class="text-primary">$<?php echo number_format((float)$course['price'], 2); ?></h4>
                        </div>

                        <button class="btn btn-primary btn-lg w-100 mb-2">
                            Enroll Now
                        </button>

                        <button class="btn btn-outline-secondary w-100 mb-3">
                            <i class="fas fa-heart me-2"></i>Add to Wishlist
                        </button>

                        <hr>

                        <h6 class="fw-bold mb-2">What You'll Learn</h6>
                        <ul class="small text-muted">
                            <li>Master the fundamentals</li>
                            <li>Work on real projects</li>
                            <li>Get certified</li>
                            <li>24/7 support</li>
                        </ul>

                        <hr>

                        <h6 class="fw-bold mb-2">Course Details</h6>
                        <div class="small text-muted">
                            <p class="mb-2">
                                <strong>Category:</strong><br>
                                <?php echo htmlspecialchars($course['category_name'] ?? 'Uncategorized'); ?>
                            </p>
                            <p class="mb-2">
                                <strong>Rating:</strong><br>
                                <span class="text-warning">
                                    <i class="fas fa-star"></i> <?php echo htmlspecialchars($course['rating'] ?? '0'); ?>/5
                                </span>
                            </p>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-2">Share This Course</h6>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-sm btn-outline-primary" title="Share on Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-primary" title="Share on Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-primary" title="Share on LinkedIn">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Courses Section -->
        <?php 
        $relatedCourses = isset($relatedCourses) ? $relatedCourses : [];
        if (!empty($relatedCourses)): 
        ?>
        <div class="row mt-5">
            <div class="col-12">
                <h5 class="mb-4">More from <?php echo htmlspecialchars($course['category_name'] ?? 'This Category'); ?></h5>
            </div>
            <?php foreach ($relatedCourses as $related): ?>
                <?php $thumbPath = !empty($related['thumbnail_url']) ? $related['thumbnail_url'] : 'images/course.svg'; ?>
                <?php $thumbUrl = BASE_URL . '/' . ltrim($thumbPath, '/'); ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <img src="<?php echo htmlspecialchars($thumbUrl); ?>" class="card-img-top course-thumb" alt="<?php echo htmlspecialchars($related['title']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-2 small"><?php echo htmlspecialchars($related['title']); ?></h6>
                            <p class="card-text text-muted small mb-2">
                                <?php echo htmlspecialchars(substr($related['description'], 0, 80)); ?><?php echo strlen($related['description']) > 80 ? '...' : ''; ?>
                            </p>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-primary fw-bold">$<?php echo number_format((float)$related['price'], 2); ?></small>
                                    <small class="text-warning">
                                        <i class="fas fa-star"></i> <?php echo htmlspecialchars($related['rating'] ?? '0'); ?>
                                    </small>
                                </div>
                                <a href="<?php echo route_url('course/detail/' . (int)$related['id']); ?>" class="btn btn-sm btn-outline-primary w-100">View</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
