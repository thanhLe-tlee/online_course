<?php
$page_title = 'Home';
include_once(VIEWS_PATH . '/layouts/header.php');

$popularCourses = $popularCourses ?? [];
$newCourses = $newCourses ?? [];
$trendingCourses = $trendingCourses ?? [];
$categories = $categories ?? [];
$collectionCourses = $collectionCourses ?? [];
$businessCourses = $businessCourses ?? [];
$dataCourses = $dataCourses ?? [];
$techCourses = $techCourses ?? [];
$aiCourses = $aiCourses ?? [];
?>

<section class="hero-showcase">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <div class="hero-card hero-card--primary">
                    <div class="hero-card__content">
                        <div class="hero-card__tag">EduVN Plus</div>
                        <h1>Learn more advanced courses, improve your skills</h1>
                        <p class="hero-card__copy">Grow with courses from top organizations and build job-ready skills with flexible schedules.</p>
                        <a href="#" class="btn hero-btn">Join for Free <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card hero-card--secondary">
                    <div class="hero-card__content">
                        <h2>Cheaper courses for students.</h2>
                        <p class="hero-card__copy">Access high-quality education at a fraction of the cost with our student-focused pricing.</p>
                        <a href="#" class="btn hero-btn hero-btn--dark">Try EduVN for Students <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-dots" aria-hidden="true">
            <span class="is-active"></span>
            <span></span>
            <span></span>
        </div>
    </div>
</section>

<section class="popular-section">
    <div class="container">
        <div class="section-head">
            <h3>New and popular</h3>
            <a href="#" class="section-link">Explore all</a>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="category-panel">
                    <div class="category-panel__head">
                        <h5>Most popular</h5>
                        <a href="#" class="category-panel__link">See all <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <?php if (empty($popularCourses)): ?>
                        <div class="text-muted small">No courses yet.</div>
                    <?php else: ?>
                        <?php foreach ($popularCourses as $course): ?>
                            <?php
                                $thumbUrl = course_thumb($course);
                                $hasThumb = !empty($course['thumbnail_url']);
                            ?>
                            <div class="course-mini" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                                <div class="course-mini__image" style="background-image: url('<?php echo htmlspecialchars($thumbUrl); ?>');">
                                    <?php if (!$hasThumb): ?>
                                        <?php echo htmlspecialchars(course_initial($course['title'] ?? '')); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="course-mini__body">
                                    <div class="course-mini__provider"><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></div>
                                    <div class="course-mini__title"><?php echo htmlspecialchars($course['title'] ?? ''); ?></div>
                                    <div class="course-mini__meta">
                                        <span>Course</span>
                                        <span class="course-mini__rating"><i class="fas fa-star"></i> <?php echo htmlspecialchars($course['rating'] ?? '0'); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="category-panel">
                    <div class="category-panel__head">
                        <h5>Hot new releases</h5>
                        <a href="#" class="category-panel__link">See all <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <?php if (empty($newCourses)): ?>
                        <div class="text-muted small">No courses yet.</div>
                    <?php else: ?>
                        <?php foreach ($newCourses as $course): ?>
                            <?php
                                $thumbUrl = course_thumb($course);
                                $hasThumb = !empty($course['thumbnail_url']);
                            ?>
                            <div class="course-mini" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                                <div class="course-mini__image" style="background-image: url('<?php echo htmlspecialchars($thumbUrl); ?>');">
                                    <?php if (!$hasThumb): ?>
                                        <?php echo htmlspecialchars(course_initial($course['title'] ?? '')); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="course-mini__body">
                                    <div class="course-mini__provider"><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></div>
                                    <div class="course-mini__title"><?php echo htmlspecialchars($course['title'] ?? ''); ?></div>
                                    <div class="course-mini__meta">
                                        <span>Course</span>
                                        <span class="course-mini__rating"><i class="fas fa-star"></i> <?php echo htmlspecialchars($course['rating'] ?? '0'); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="category-panel">
                    <div class="category-panel__head">
                        <h5>Trending now</h5>
                        <a href="#" class="category-panel__link">See all <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <?php if (empty($trendingCourses)): ?>
                        <div class="text-muted small">No courses yet.</div>
                    <?php else: ?>
                        <?php foreach ($trendingCourses as $course): ?>
                            <?php
                                $thumbUrl = course_thumb($course);
                                $hasThumb = !empty($course['thumbnail_url']);
                            ?>
                            <div class="course-mini" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                                <div class="course-mini__image" style="background-image: url('<?php echo htmlspecialchars($thumbUrl); ?>');">
                                    <?php if (!$hasThumb): ?>
                                        <?php echo htmlspecialchars(course_initial($course['title'] ?? '')); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="course-mini__body">
                                    <div class="course-mini__provider"><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></div>
                                    <div class="course-mini__title"><?php echo htmlspecialchars($course['title'] ?? ''); ?></div>
                                    <div class="course-mini__meta">
                                        <span>Course</span>
                                        <span class="course-mini__rating"><i class="fas fa-star"></i> <?php echo htmlspecialchars($course['rating'] ?? '0'); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- <section class="quick-actions">
    <div class="container">
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="quick-card">
                    <div>
                        <h5>Launch a new career</h5>
                        <p>Start with guided programs and hands-on projects.</p>
                    </div>
                    <span class="quick-icon"><i class="fas fa-rocket"></i></span>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="quick-card">
                    <div>
                        <h5>Try EduVN for Business</h5>
                        <p>Upskill teams with enterprise-ready learning paths.</p>
                    </div>
                    <span class="quick-icon"><i class="fas fa-briefcase"></i></span>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="quick-card">
                    <div>
                        <h5>Earn a degree</h5>
                        <p>Learn from top universities and earn credentials.</p>
                    </div>
                    <span class="quick-icon"><i class="fas fa-graduation-cap"></i></span>
                </div>
            </div>
        </div>
    </div>
</section> -->

<section class="category-section">
    <div class="container">
        <div class="section-head">
            <h3>Explore categories</h3>
        </div>
        <div class="chip-row">
            <?php if (empty($categories)): ?>
                <a href="<?php echo route_url('courses'); ?>" class="chip">General</a>
            <?php else: ?>
                <?php foreach ($categories as $category): ?>
                    <a href="<?php echo route_url('courses/byCategory/' . urlencode($category['name'])); ?>" class="chip"><?php echo htmlspecialchars($category['name']); ?></a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="collection-section">
    <div class="container">
        <div class="collection-grid">
            <div class="collection-hero">
                <h4>AI for Professionals Collection</h4>
                <p>Harness AI to improve the speed, quality, and consistency of your work.</p>
                <a href="#" class="collection-link">Learn more</a>
            </div>
            <div class="collection-cards">
                <?php if (empty($collectionCourses)): ?>
                    <div class="text-muted small">No courses yet.</div>
                <?php else: ?>
                    <?php foreach ($collectionCourses as $course): ?>
                        <div class="collection-card" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                            <div class="collection-card__image" style="background-image: url('<?php echo htmlspecialchars(course_thumb($course)); ?>');"></div>
                            <div class="collection-card__body">
                                <span><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></span>
                                <h6><?php echo htmlspecialchars($course['title'] ?? ''); ?></h6>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="roles-section">
    <div class="container">
        <div class="section-head">
            <h3>Prepare for an in-demand career</h3>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="role-panel">
                    <div class="role-panel__head">Business Roles <i class="fas fa-arrow-right"></i></div>
                    <?php if (empty($businessCourses)): ?>
                        <div class="text-muted small">No courses yet.</div>
                    <?php else: ?>
                        <?php foreach ($businessCourses as $course): ?>
                            <div class="role-course" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                                <div class="role-course__image" style="background-image: url('<?php echo htmlspecialchars(course_thumb($course)); ?>');"></div>
                                <div>
                                    <h6><?php echo htmlspecialchars($course['title'] ?? ''); ?></h6>
                                    <p><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="role-panel">
                    <div class="role-panel__head">Data Roles <i class="fas fa-arrow-right"></i></div>
                    <?php if (empty($dataCourses)): ?>
                        <div class="text-muted small">No courses yet.</div>
                    <?php else: ?>
                        <?php foreach ($dataCourses as $course): ?>
                            <div class="role-course" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                                <div class="role-course__image" style="background-image: url('<?php echo htmlspecialchars(course_thumb($course)); ?>');"></div>
                                <div>
                                    <h6><?php echo htmlspecialchars($course['title'] ?? ''); ?></h6>
                                    <p><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="role-panel">
                    <div class="role-panel__head">Tech Roles <i class="fas fa-arrow-right"></i></div>
                    <?php if (empty($techCourses)): ?>
                        <div class="text-muted small">No courses yet.</div>
                    <?php else: ?>
                        <?php foreach ($techCourses as $course): ?>
                            <div class="role-course" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                                <div class="role-course__image" style="background-image: url('<?php echo htmlspecialchars(course_thumb($course)); ?>');"></div>
                                <div>
                                    <h6><?php echo htmlspecialchars($course['title'] ?? ''); ?></h6>
                                    <p><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ai-collection">
    <div class="container">
        <div class="ai-collection__inner">
            <div class="ai-collection__copy">
                <h4>AI Engineering Collection</h4>
                <p>Develop real-world skills to shine in AI engineering roles.</p>
                <a href="#" class="btn ai-cta">Start a 7-day free trial</a>
            </div>
            <div class="ai-collection__cards">
                <?php if (empty($aiCourses)): ?>
                    <div class="text-white-50 small">No courses yet.</div>
                <?php else: ?>
                    <?php foreach ($aiCourses as $course): ?>
                        <div class="ai-card" data-course-url="<?php echo route_url('course/detail/' . (int)$course['id']); ?>">
                            <div class="ai-card__image" style="background-image: url('<?php echo htmlspecialchars(course_thumb($course)); ?>');"></div>
                            <div class="ai-card__body">
                                <span><?php echo htmlspecialchars($course['category_name'] ?? 'Course'); ?></span>
                                <h6><?php echo htmlspecialchars($course['title'] ?? ''); ?></h6>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="intent-section">
    <div class="container">
        <div class="intent-card">
            <h4>What brings you to EduVN today?</h4>
            <div class="intent-buttons">
                <button class="intent-btn"><i class="fas fa-rocket"></i> Start my career</button>
                <button class="intent-btn"><i class="fas fa-route"></i> Change my career</button>
                <button class="intent-btn"><i class="fas fa-chart-line"></i> Grow in my current role</button>
                <button class="intent-btn"><i class="fas fa-compass"></i> Explore topics outside of work</button>
            </div>
        </div>
    </div>
</section>

<?php
include_once(VIEWS_PATH . '/layouts/footer.php');
?>
