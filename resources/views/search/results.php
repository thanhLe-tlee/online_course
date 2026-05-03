<?php
$page_title = 'Search Results';
include VIEWS_PATH . '/layouts/header.php';

$query = isset($query) ? $query : '';
$results = isset($results) ? $results : [];
?>

<main class="min-vh-100">
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h3 class="h5 mb-0">All Results <small class="text-muted">for "<?php echo htmlspecialchars($query); ?>"</small></h3>
    </div>

    <?php if (empty($results)): ?>
      <div class="alert alert-info">No courses found for "<?php echo htmlspecialchars($query); ?>".</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($results as $course): ?>
          <?php $thumbPath = !empty($course['thumbnail_url']) ? $course['thumbnail_url'] : 'images/course.svg'; ?>
          <?php $thumbUrl = BASE_URL . '/' . ltrim($thumbPath, '/'); ?>
          <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm">
              <img src="<?php echo htmlspecialchars($thumbUrl); ?>" class="card-img-top" style="height:140px;object-fit:cover;border-radius:8px 8px 0 0;" alt="<?php echo htmlspecialchars($course['title']); ?>">
              <div class="card-body d-flex flex-column">
                <h6 class="card-title mb-2"><?php echo htmlspecialchars($course['title']); ?></h6>
                <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars(mb_substr(strip_tags($course['description'] ?? ''), 0, 120)); ?><?php echo strlen($course['description'] ?? '') > 120 ? '...' : ''; ?></p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <div class="text-primary fw-bold">$<?php echo number_format((float)($course['price'] ?? 0), 2); ?></div>
                  <div class="text-warning small"><i class="fas fa-star"></i> <?php echo htmlspecialchars($course['rating'] ?? '0'); ?></div>
                </div>
                <a href="<?php echo route_url('course/detail/' . (int)$course['id']); ?>" class="btn btn-sm btn-outline-primary w-100 mt-3">View</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php include VIEWS_PATH . '/layouts/footer.php';
