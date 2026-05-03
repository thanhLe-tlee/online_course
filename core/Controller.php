<?php
/**
 * Base Controller Class
 * All controllers should extend this class
 */

class Controller
{
    /**
     * Load a Model
     */
    public function model($model)
    {
        require_once MODELS_PATH . '/' . $model . '.php';
        return new $model();
    }
    
    /**
     * Load a View
     */
    public function view($view, $data = [])
    {
        // Check if view file exists
        if (file_exists(VIEWS_PATH . '/' . $view . '.php')) {
            // Extract array data into variables
            extract($data);
            
            // Include the view file
            require_once VIEWS_PATH . '/' . $view . '.php';
        } else {
            die('View: ' . $view . ' does not exist.');
        }
    }
    
    /**
     * Redirect to a URL
     */
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
    
    /**
     * Set Flash Message
     */
    protected function setFlash($message, $type = 'success')
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }
    
    /**
     * Get Flash Message
     */
    protected function getFlash()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        
        return null;
    }
    
    /**
     * Check if User is Logged In
     */
    protected function isLoggedIn()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Require Login
     */
    protected function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            $this->setFlash('Please log in first.', 'warning');
            $this->redirect(route_url('auth/login'));
        }
    }

    /**
     * Generate Breadcrumb HTML
     * @param array $breadcrumbs Array of ['label' => 'Display Text', 'url' => 'URL or null for active']
     * @return string HTML breadcrumb navigation
     */
    protected function generateBreadcrumbs($breadcrumbs = [])
    {
        if (empty($breadcrumbs)) {
            return '';
        }

        $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">';

        foreach ($breadcrumbs as $index => $crumb) {
            $label = htmlspecialchars($crumb['label'] ?? '');
            $url = $crumb['url'] ?? null;
            $isActive = ($index === count($breadcrumbs) - 1);

            if ($isActive || !$url) {
                $html .= '<li class="breadcrumb-item active" aria-current="page">' . $label . '</li>';
            } else {
                $html .= '<li class="breadcrumb-item"><a href="' . htmlspecialchars($url) . '">' . $label . '</a></li>';
            }
        }

        $html .= '</ol></nav>';
        return $html;
    }
}
?>
