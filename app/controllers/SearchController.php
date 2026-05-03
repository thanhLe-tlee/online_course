<?php
/**
 * Search Controller
 * Handles AJAX search requests and returns JSON results
 */

class SearchController extends Controller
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
     * Search courses via AJAX
     * Returns JSON array of courses
     */
    public function courseApi()
    {
        // Only handle POST requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }

        // Get search query
        $query = isset($_POST['q']) ? trim($_POST['q']) : '';

        // Validate query length
        if (empty($query) || strlen($query) < 2) {
            header('Content-Type: application/json');
            echo json_encode(['results' => []]);
            exit;
        }

        // Search courses
        $courses = $this->courseModel->searchCourses($query, 8);

        // Format results for frontend
        $results = [];
        foreach ($courses as $course) {
            $results[] = [
                'id' => (int)$course['id'],
                'title' => $course['title'],
                'category' => $course['category_name'] ?? 'Uncategorized',
                'price' => number_format((float)$course['price'], 2),
                'rating' => (float)$course['rating'],
                'url' => route_url('course/detail/' . (int)$course['id']),
                'thumbnail' => $course['thumbnail_url'] ?? '',
                'description' => isset($course['description']) ? mb_substr(strip_tags($course['description']), 0, 140) : ''
            ];
        }

        // Return JSON
        header('Content-Type: application/json');
        echo json_encode(['results' => $results]);
        exit;
    }

    /**
     * Render search results page
     */
    public function results()
    {
        // Accept GET requests for full results page
        $query = isset($_GET['q']) ? trim($_GET['q']) : '';

        if (empty($query) || strlen($query) < 2) {
            $courses = [];
        } else {
            // Return more results for full page
            $courses = $this->courseModel->searchCourses($query, 100);
        }

        // Pass data to view
        $this->view('search/results', [
            'query' => $query,
            'results' => $courses
        ]);
    }
}
?>
