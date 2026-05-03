<?php
/**
 * Home Controller
 * Handles home page and general application logic
 */

class HomeController extends Controller
{
    public function __construct()
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Display Home Page
     */
    public function index()
    {
        // Get flash message if any
        $flash = $this->getFlash();
        
        // Get user data if logged in
        $user = null;
        if ($this->isLoggedIn()) {
            $userModel = $this->model('User');
            $user = $userModel->findById($_SESSION['user_id']);
        }
        
        $courseModel = $this->model('Course');
        $categoryModel = $this->model('Category');

        $popularCourses = $courseModel->getTopRatedCourses(3);
        $newCourses = $courseModel->getNewestCourses(3);
        $trendingCourses = $courseModel->getTrendingCourses(3);
        $categories = $categoryModel->getAll(12);

        $collectionCourses = $courseModel->getNewestCourses(4);
        $businessCourses = $courseModel->getCoursesByCategoryName('Business', 3);
        $dataCourses = $courseModel->getCoursesByCategoryName('Data Science', 3);
        $techCourses = $courseModel->getCoursesByCategoryName('Web Development', 3);
        $aiCourses = $courseModel->getCoursesByCategoryName('AI & Machine Learning', 4);

        // Load home view
        $this->view('home/index', [
            'flash' => $flash,
            'user' => $user,
            'popularCourses' => $popularCourses,
            'newCourses' => $newCourses,
            'trendingCourses' => $trendingCourses,
            'categories' => $categories,
            'collectionCourses' => $collectionCourses,
            'businessCourses' => $businessCourses,
            'dataCourses' => $dataCourses,
            'techCourses' => $techCourses,
            'aiCourses' => $aiCourses
        ]);
    }
}
?>
