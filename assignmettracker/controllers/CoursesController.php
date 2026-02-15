<?php
/**
 * Courses Controller
 * Handles all course-related requests and responses
 */

require_once __DIR__ . '/../models/Course.php';

class CoursesController {
    private $course;

    /**
     * Constructor
     */
    public function __construct() {
        $this->course = new Course();
    }

    /**
     * Generate CSRF token
     * @return string
     */
    private function generateCSRFToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     * @param string $token
     * @return bool
     */
    private function verifyCSRFToken($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Sanitize input
     * @param mixed $data
     * @return mixed
     */
    private function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Handle courses list request
     */
    public function index() {
        $courses = $this->course->getAll();
        $csrf_token = $this->generateCSRFToken();
        
        // Display flash messages
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../views/courses.php';
    }

    /**
     * Handle create course request
     */
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF token
            if (!isset($_POST['csrf_token']) || !$this->verifyCSRFToken($_POST['csrf_token'])) {
                $_SESSION['error'] = 'Invalid security token. Please try again.';
                header('Location: index.php?action=courses');
                exit;
            }

            // Sanitize input
            $data = $this->sanitize($_POST);

            // Validate
            if (empty($data['name'])) {
                $_SESSION['error'] = 'Course name is required';
                header('Location: index.php?action=courses');
                exit;
            }

            // Set course properties
            $this->course->name = $data['name'];
            $this->course->code = $data['code'] ?? '';
            $this->course->color = $data['color'] ?? '#dc2626';

            if ($this->course->create()) {
                $_SESSION['success'] = 'Course created successfully!';
            } else {
                $_SESSION['error'] = 'Failed to create course. Course name may already exist.';
            }

            header('Location: index.php?action=courses');
            exit;
        }
    }

    /**
     * Handle update course request
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=courses');
            exit;
        }

        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || !$this->verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token. Please try again.';
            header('Location: index.php?action=courses');
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if (!$id) {
            $_SESSION['error'] = 'Invalid course ID';
            header('Location: index.php?action=courses');
            exit;
        }

        // Sanitize input
        $data = $this->sanitize($_POST);

        // Validate
        if (empty($data['name'])) {
            $_SESSION['error'] = 'Course name is required';
            header('Location: index.php?action=courses');
            exit;
        }

        // Set course properties
        $this->course->id = $id;
        $this->course->name = $data['name'];
        $this->course->code = $data['code'] ?? '';
        $this->course->color = $data['color'] ?? '#dc2626';

        if ($this->course->update()) {
            $_SESSION['success'] = 'Course updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update course.';
        }

        header('Location: index.php?action=courses');
        exit;
    }

    /**
     * Handle delete course request
     */
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=courses');
            exit;
        }

        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || !$this->verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token. Please try again.';
            header('Location: index.php?action=courses');
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if (!$id) {
            $_SESSION['error'] = 'Invalid course ID';
            header('Location: index.php?action=courses');
            exit;
        }

        if ($this->course->delete($id)) {
            $_SESSION['success'] = 'Course deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete course. Course may be in use by tasks.';
        }

        header('Location: index.php?action=courses');
        exit;
    }
}

