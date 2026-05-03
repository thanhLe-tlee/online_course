<?php
/**
 * Courses Controller
 * Shows course catalog with sorting and pagination
 */

class CoursesController extends Controller
{
    private $courseModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->courseModel = $this->model('Course');
    }

    /**
     * Display courses list with sorting and pagination
     */
    public function index()
    {
        // Get all courses grouped by category
        $coursesByCategory = $this->courseModel->getCoursesByCategories();

        // Pass to view
        $this->view('courses/index', [
            'coursesByCategory' => $coursesByCategory
        ]);
    }

    /**
     * Display single course detail page
     * @param int $id Course ID
     */
    public function show($id)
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

        $this->view('courses/show', [
            'course' => $course,
            'breadcrumbs' => $breadcrumbsHtml,
            'page_title' => $course['title']
        ]);
    }

    /**
     * Display courses by category with sorting and pagination
     * @param string $categoryName Category name
     */
    public function byCategory($categoryName)
    {
        // Decode category name from URL
        $categoryName = urldecode($categoryName);
        
        // Get query params
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $sort = isset($_GET['sort']) ? $_GET['sort'] : '';

        // Ensure valid page
        if ($page < 1) $page = 1;

        // Items per page from constants
        $perPage = defined('ITEMS_PER_PAGE') ? (int)ITEMS_PER_PAGE : 12;

        $total = $this->courseModel->getTotalCountByCategory($categoryName);
        $totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;

        if ($page > $totalPages) $page = $totalPages;

        $offset = ($page - 1) * $perPage;

        $courses = $this->courseModel->getCoursesByCategory($categoryName, $perPage, $offset, $sort);

        // Prepare pagination data
        $pagination = [
            'current' => $page,
            'total' => $total,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
        ];

        // Generate breadcrumbs
        $breadcrumbs = [
            ['label' => 'Home', 'url' => route_url('')],
            ['label' => 'Courses', 'url' => route_url('courses')],
            ['label' => $categoryName, 'url' => null]
        ];

        $breadcrumbsHtml = $this->generateBreadcrumbs($breadcrumbs);

        // Pass to view
        $this->view('courses/category', [
            'courses' => $courses,
            'pagination' => $pagination,
            'sort' => $sort,
            'categoryName' => $categoryName,
            'breadcrumbs' => $breadcrumbsHtml,
            'page_title' => $categoryName . ' Courses'
        ]);
    }
}
?>