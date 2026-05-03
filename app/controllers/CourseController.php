<?php

/**
 * CourseController - SEO-Friendly Singular Route Handler
 * 
 * Handles routes like:
 * - /course/detail/1      (SEO-friendly detail page)
 * - /course/show/1        (alias for courses/show)
 * 
 * This controller delegates to CoursesController for actual logic
 */
class CourseController extends Controller
{
    private $courseModel;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->courseModel = $this->model('Course');
    }

    /**
     * SEO-friendly detail route: /course/detail/{id}
     * @param int $id Course ID
     */
    public function detail($id)
    {
        $courseId = (int)$id;

        if ($courseId <= 0) {
            $this->setFlash('Invalid course ID.', 'danger');
            $this->redirect(route_url('courses'));
        }

        // Fetch course by ID
        $course = $this->courseModel->getCourseById($courseId);

        if (!$course) {
            $this->setFlash('Course not found.', 'warning');
            $this->redirect(route_url('courses'));
        }

        // Generate breadcrumbs
        $breadcrumbs = [
            ['label' => 'Home', 'url' => route_url('')],
            ['label' => 'Courses', 'url' => route_url('courses')],
            ['label' => $course['category_name'] ?? 'Uncategorized', 'url' => null],
            ['label' => $course['title'], 'url' => null]
        ];

        $breadcrumbsHtml = $this->generateBreadcrumbs($breadcrumbs);

        // Fetch related courses from same category
        $categoryId = $course['category_id'] ?? null;
        $relatedCourses = [];
        if ($categoryId) {
            $relatedCourses = $this->courseModel->getRelatedCourses($categoryId, $courseId, 4);
        }

        $this->view('courses/show', [
            'course' => $course,
            'breadcrumbs' => $breadcrumbsHtml,
            'relatedCourses' => $relatedCourses,
            'page_title' => $course['title']
        ]);
    }

    /**
     * Show course detail: /course/show/{id} (alias)
     * Redirects to SEO-friendly URL
     * @param int $id Course ID
     */
    public function show($id)
    {
        $this->redirect(route_url('course/detail/' . (int)$id));
    }
}
