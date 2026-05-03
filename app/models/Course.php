<?php
/**
 * Course Model
 * Provides methods to fetch courses with sorting and pagination
 */

class Course
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * Get total courses count
     * @return int
     */
    public function getTotalCount()
    {
        $this->db->query('SELECT COUNT(*) AS total FROM courses');
        $row = $this->db->single();
        return $row && isset($row['total']) ? (int)$row['total'] : 0;
    }

    /**
     * Get courses with pagination and sorting
     * @param int $limit
     * @param int $offset
     * @param string $sort
     * @return array
     */
    public function getCourses($limit = 12, $offset = 0, $sort = '')
    {
        // Determine ORDER BY clause
        switch ($sort) {
            case 'price_asc':
                $order = 'c.price ASC';
                break;
            case 'price_desc':
                $order = 'c.price DESC';
                break;
            case 'rating_asc':
                $order = 'c.rating ASC';
                break;
            case 'rating_desc':
                $order = 'c.rating DESC';
                break;
            default:
                $order = 'c.created_at DESC';
                break;
        }

        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count, c.created_at, 
                       cat.name AS category_name, loc.address AS location_address
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN locations loc ON c.location_id = loc.id
                ORDER BY {$order}
                LIMIT :limit OFFSET :offset";

        $this->db->query($sql);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get a single course by ID
     * @param int $id
     * @return array|false
     */
    public function getCourseById($id)
    {
        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count, c.created_at, 
                       cat.name AS category_name, cat.id AS category_id, loc.address AS location_address, loc.map_link,
                       u.email AS instructor_email
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN locations loc ON c.location_id = loc.id
                LEFT JOIN users u ON c.instructor_id = u.id
                WHERE c.id = :id LIMIT 1";

        $this->db->query($sql);
        $this->db->bind(':id', (int)$id, PDO::PARAM_INT);

        $result = $this->db->single();
        return $result ? $result : false;
    }

    /**
     * Search courses by title or description
     * @param string $query
     * @param int $limit
     * @return array
     */
    public function searchCourses($query, $limit = 8)
    {
        $searchTerm = '%' . trim($query) . '%';

        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count, 
                   cat.name AS category_name
            FROM courses c
            LEFT JOIN categories cat ON c.category_id = cat.id
            WHERE c.title LIKE :query OR c.description LIKE :query OR cat.name LIKE :query
            ORDER BY c.title ASC
            LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':query', $searchTerm);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get top rated courses
     * @param int $limit
     * @return array
     */
    public function getTopRatedCourses($limit = 3)
    {
        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count,
                       cat.name AS category_name
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                ORDER BY c.rating DESC, c.created_at DESC
                LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get newest courses
     * @param int $limit
     * @return array
     */
    public function getNewestCourses($limit = 3)
    {
        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count,
                       cat.name AS category_name
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                ORDER BY c.created_at DESC
                LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get trending courses (by enrollment count)
     * @param int $limit
     * @return array
     */
    public function getTrendingCourses($limit = 3)
    {
        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count,
                       cat.name AS category_name
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                ORDER BY c.enroll_count DESC, c.rating DESC
                LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get courses by category name
     * @param string $categoryName
     * @param int $limit
     * @return array
     */
    public function getCoursesByCategoryName($categoryName, $limit = 3)
    {
        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count,
                       cat.name AS category_name
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                WHERE cat.name = :categoryName
                ORDER BY c.created_at DESC
                LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':categoryName', $categoryName);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get total courses count by category
     * @param string $categoryName
     * @return int
     */
    public function getTotalCountByCategory($categoryName)
    {
        $sql = "SELECT COUNT(*) AS total FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                WHERE cat.name = :categoryName";
        
        $this->db->query($sql);
        $this->db->bind(':categoryName', $categoryName);
        
        $row = $this->db->single();
        return $row && isset($row['total']) ? (int)$row['total'] : 0;
    }

    /**
     * Get courses by category with pagination and sorting
     * @param string $categoryName
     * @param int $limit
     * @param int $offset
     * @param string $sort
     * @return array
     */
    public function getCoursesByCategory($categoryName, $limit = 12, $offset = 0, $sort = '')
    {
        // Determine ORDER BY clause
        switch ($sort) {
            case 'price_asc':
                $order = 'c.price ASC';
                break;
            case 'price_desc':
                $order = 'c.price DESC';
                break;
            case 'rating_asc':
                $order = 'c.rating ASC';
                break;
            case 'rating_desc':
                $order = 'c.rating DESC';
                break;
            default:
                $order = 'c.created_at DESC';
                break;
        }

        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count, c.created_at, 
                       cat.name AS category_name, loc.address AS location_address
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN locations loc ON c.location_id = loc.id
                WHERE cat.name = :categoryName
                ORDER BY {$order}
                LIMIT :limit OFFSET :offset";

        $this->db->query($sql);
        $this->db->bind(':categoryName', $categoryName);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get related courses by category ID (excluding current course)
     * @param int $categoryId
     * @param int $currentCourseId
     * @param int $limit
     * @return array
     */
    public function getRelatedCourses($categoryId, $currentCourseId, $limit = 4)
    {
        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count,
                       cat.name AS category_name
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                WHERE c.category_id = :categoryId AND c.id != :currentCourseId
                ORDER BY c.rating DESC, c.enroll_count DESC
                LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':categoryId', (int)$categoryId, PDO::PARAM_INT);
        $this->db->bind(':currentCourseId', (int)$currentCourseId, PDO::PARAM_INT);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    /**
     * Get all courses grouped by category
     * @return array Array with category names as keys and course arrays as values
     */
    public function getCoursesByCategories()
    {
        $sql = "SELECT c.id, c.title, c.description, c.thumbnail_url, c.price, c.rating, c.enroll_count, c.created_at, 
                       cat.name AS category_name, cat.id AS category_id, loc.address AS location_address
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN locations loc ON c.location_id = loc.id
                ORDER BY cat.name ASC, c.created_at DESC";

        $this->db->query($sql);
        $results = $this->db->resultSet();

        // Group courses by category
        $groupedCourses = [];
        foreach ($results as $course) {
            $categoryName = $course['category_name'] ?? 'Uncategorized';
            if (!isset($groupedCourses[$categoryName])) {
                $groupedCourses[$categoryName] = [];
            }
            $groupedCourses[$categoryName][] = $course;
        }

        return $groupedCourses;
    }
}
?>