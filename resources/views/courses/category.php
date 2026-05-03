<?php
$page_title = isset($page_title) ? $page_title : 'Courses';
include VIEWS_PATH . '/layouts/header.php';

$courses = isset($courses) ? $courses : [];
$categoryName = isset($categoryName) ? $categoryName : '';
$pagination = isset($pagination) ? $pagination : ['current'=>1,'totalPages'=>1,'perPage'=>12,'total'=>0];
$sort = isset($sort) ? $sort : '';
$breadcrumbs = isset($breadcrumbs) ? $breadcrumbs : '';
?>

<main class="min-vh-100">
    <div class="container py-5">
        <!-- Breadcrumbs -->
        <?php if (!empty($breadcrumbs)): ?>
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb small">
                    <?php echo $breadcrumbs; ?>
                </ol>
            </nav>
        <?php endif; ?>

        <!-- Category Title -->
        <div class="row mb-5">
            <div class="col-12">
                <h1 class="display-4 fw-bold mb-2"><?php echo htmlspecialchars($categoryName); ?></h1>
                <p class="text-muted lead">Explore <?php echo htmlspecialchars($categoryName); ?> courses - Total: <?php echo $pagination['total']; ?> courses</p>
            </div>
        </div>

        <!-- Sort Controls -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="text-muted small">
                Showing <?php echo (($pagination['current'] - 1) * $pagination['perPage']) + 1; ?> - <?php echo min($pagination['current'] * $pagination['perPage'], $pagination['total']); ?> of <?php echo $pagination['total']; ?> courses
            </div>

            <form method="get" action="<?php echo BASE_URL; ?>/index.php" class="d-flex align-items-center" id="sortForm">
                <input type="hidden" name="url" value="courses/byCategory/<?php echo htmlspecialchars($categoryName, ENT_QUOTES); ?>">
                <label for="sort" class="me-2 small text-muted mb-0">Sort by</label>
                <select name="sort" id="sort" class="form-select form-select-sm" onchange="document.getElementById('sortForm').submit()">
                    <option value="" <?php echo $sort==''? 'selected':''; ?>>Default</option>
                    <option value="price_asc" <?php echo $sort=='price_asc'? 'selected':''; ?>>Price: Low to High</option>
                    <option value="price_desc" <?php echo $sort=='price_desc'? 'selected':''; ?>>Price: High to Low</option>
                    <option value="rating_desc" <?php echo $sort=='rating_desc'? 'selected':''; ?>>Rating: High to Low</option>
                    <option value="rating_asc" <?php echo $sort=='rating_asc'? 'selected':''; ?>>Rating: Low to High</option>
                </select>
            </form>
        </div>

        <!-- Courses Grid -->
        <div class="row g-4">
            <?php if (empty($courses)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No courses found in this category.
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($courses as $course): ?>
                <?php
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

        <!-- Pagination -->
        <nav aria-label="Course pagination" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php $cur = $pagination['current']; $totalPages = $pagination['totalPages']; ?>

                <li class="page-item <?php echo ($cur<=1)?'disabled':''; ?>">
                    <a class="page-link" href="<?php echo htmlspecialchars(build_page_url(max(1,$cur-1), $sort, $categoryName)); ?>" aria-label="Previous">&laquo;</a>
                </li>

                <?php
                $start = max(1, $cur - 2);
                $end = min($totalPages, $cur + 2);
                if ($start > 1) {
                    echo '<li class="page-item"><a class="page-link" href="'.htmlspecialchars(build_page_url(1,$sort, $categoryName)).'">1</a></li>';
                    if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                for ($p = $start; $p <= $end; $p++) {
                    echo '<li class="page-item '.($p==$cur? 'active':'').'">';
                    echo '<a class="page-link" href="'.htmlspecialchars(build_page_url($p,$sort, $categoryName)).'">'.$p.'</a>';
                    echo '</li>';
                }
                if ($end < $totalPages) {
                    if ($end < $totalPages - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    echo '<li class="page-item"><a class="page-link" href="'.htmlspecialchars(build_page_url($totalPages,$sort, $categoryName)).'">'.$totalPages.'</a></li>';
                }
                ?>

                <li class="page-item <?php echo ($cur>=$totalPages)?'disabled':''; ?>">
                    <a class="page-link" href="<?php echo htmlspecialchars(build_page_url(min($totalPages,$cur+1), $sort, $categoryName)); ?>" aria-label="Next">&raquo;</a>
                </li>
            </ul>
        </nav>
    </div>
</main>

<?php
include VIEWS_PATH . '/layouts/footer.php';
?>
