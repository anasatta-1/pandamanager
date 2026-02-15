<?php
/**
 * Course Model
 * Handles all database operations for courses
 */

require_once __DIR__ . '/../config/database.php';

class Course {
    private $conn;
    private $table = 'courses';

    public $id;
    public $name;
    public $code;
    public $color;
    public $created_at;
    public $updated_at;

    /**
     * Constructor
     */
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Get all courses
     * @return array
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";

        try {
            $stmt = $this->conn->query($query);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Error fetching courses: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get single course by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch(PDOException $e) {
            error_log("Error fetching course: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create new course
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " (name, code, color) VALUES (:name, :code, :color)";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $this->name);
            $stmt->bindParam(':code', $this->code);
            $stmt->bindParam(':color', $this->color);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error creating course: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update existing course
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, code = :code, color = :color 
                  WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindParam(':name', $this->name);
            $stmt->bindParam(':code', $this->code);
            $stmt->bindParam(':color', $this->color);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error updating course: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete course
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        // Check if course is used by any tasks
        $checkQuery = "SELECT COUNT(*) as count FROM tasks WHERE course_id = :id";
        try {
            $stmt = $this->conn->prepare($checkQuery);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                return false; // Course is in use
            }
        } catch(PDOException $e) {
            error_log("Error checking course usage: " . $e->getMessage());
            return false;
        }

        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error deleting course: " . $e->getMessage());
            return false;
        }
    }
}

