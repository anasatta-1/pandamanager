<?php
/**
 * Task Model
 * Handles all database operations for tasks
 */

require_once __DIR__ . '/../config/database.php';

class Task {
    private $conn;
    private $table = 'tasks';

    public $id;
    public $title;
    public $description;
    public $type;
    public $course_id;
    public $priority;
    public $due_date;
    public $status;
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
     * Get all tasks with optional filters
     * @param array $filters
     * @return array
     */
    public function getAll($filters = []) {
        $query = "SELECT t.*, c.name as course_name, c.color as course_color, c.code as course_code 
                  FROM " . $this->table . " t 
                  LEFT JOIN courses c ON t.course_id = c.id 
                  WHERE 1=1";
        $params = [];

        // Apply filters
        if (!empty($filters['type'])) {
            $query .= " AND t.type = :type";
            $params[':type'] = $filters['type'];
        }

        if (!empty($filters['course_id'])) {
            $query .= " AND t.course_id = :course_id";
            $params[':course_id'] = $filters['course_id'];
        }

        if (!empty($filters['priority'])) {
            $query .= " AND t.priority = :priority";
            $params[':priority'] = $filters['priority'];
        }

        if (!empty($filters['status'])) {
            $query .= " AND t.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $query .= " AND (t.title LIKE :search OR c.name LIKE :search OR t.description LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        // Default sort by nearest deadline
        $query .= " ORDER BY t.due_date ASC";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Error fetching tasks: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get single task by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT t.*, c.name as course_name, c.color as course_color, c.code as course_code 
                  FROM " . $this->table . " t 
                  LEFT JOIN courses c ON t.course_id = c.id 
                  WHERE t.id = :id LIMIT 1";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch(PDOException $e) {
            error_log("Error fetching task: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create new task
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (title, description, type, course_id, priority, due_date, status) 
                  VALUES (:title, :description, :type, :course_id, :priority, :due_date, :status)";

        try {
            $stmt = $this->conn->prepare($query);
            
            // Sanitize and bind
            $stmt->bindParam(':title', $this->title);
            $stmt->bindParam(':description', $this->description);
            $stmt->bindParam(':type', $this->type);
            $stmt->bindParam(':course_id', $this->course_id, PDO::PARAM_INT);
            $stmt->bindParam(':priority', $this->priority);
            $stmt->bindParam(':due_date', $this->due_date);
            $stmt->bindParam(':status', $this->status);

            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error creating task: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update existing task
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, 
                      description = :description, 
                      type = :type, 
                      course_id = :course_id, 
                      priority = :priority, 
                      due_date = :due_date, 
                      status = :status 
                  WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $this->title);
            $stmt->bindParam(':description', $this->description);
            $stmt->bindParam(':type', $this->type);
            $stmt->bindParam(':course_id', $this->course_id, PDO::PARAM_INT);
            $stmt->bindParam(':priority', $this->priority);
            $stmt->bindParam(':due_date', $this->due_date);
            $stmt->bindParam(':status', $this->status);

            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error updating task: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete task
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error deleting task: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Toggle task status
     * @param int $id
     * @param string $status
     * @return bool
     */
    public function toggleStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':status', $status);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error toggling status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get statistics
     * @return array
     */
    public function getStats() {
        $stats = [
            'total' => 0,
            'pending' => 0,
            'completed' => 0,
            'overdue' => 0,
            'upcoming' => 0
        ];

        try {
            // Total tasks
            $stmt = $this->conn->query("SELECT COUNT(*) as count FROM " . $this->table);
            $stats['total'] = $stmt->fetch()['count'];

            // Pending tasks
            $stmt = $this->conn->query("SELECT COUNT(*) as count FROM " . $this->table . " WHERE status = 'pending'");
            $stats['pending'] = $stmt->fetch()['count'];

            // Completed tasks
            $stmt = $this->conn->query("SELECT COUNT(*) as count FROM " . $this->table . " WHERE status = 'completed'");
            $stats['completed'] = $stmt->fetch()['count'];

            // Overdue tasks (pending tasks with due_date < now)
            $stmt = $this->conn->query("SELECT COUNT(*) as count FROM " . $this->table . " 
                                       WHERE status = 'pending' AND due_date < NOW()");
            $stats['overdue'] = $stmt->fetch()['count'];

            // Upcoming tasks (next 7 days)
            $stmt = $this->conn->query("SELECT COUNT(*) as count FROM " . $this->table . " 
                                       WHERE status = 'pending' AND due_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)");
            $stats['upcoming'] = $stmt->fetch()['count'];

        } catch(PDOException $e) {
            error_log("Error fetching stats: " . $e->getMessage());
        }

        return $stats;
    }

    /**
     * Get all courses (from courses table)
     * @return array
     */
    public function getCourses() {
        require_once __DIR__ . '/Course.php';
        $course = new Course();
        return $course->getAll();
    }
}

