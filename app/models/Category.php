<?php
/**
 * Category Model
 * Provides methods to fetch categories for homepage
 */

class Category
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * Get categories
     * @param int $limit
     * @return array
     */
    public function getAll($limit = 12)
    {
        $sql = "SELECT id, name FROM categories ORDER BY name ASC";
        if ($limit > 0) {
            $sql .= " LIMIT :limit";
        }

        $this->db->query($sql);
        if ($limit > 0) {
            $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        }

        return $this->db->resultSet();
    }
}
?>
