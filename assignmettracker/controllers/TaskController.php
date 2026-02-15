<?php
/**
 * Task Controller
 * Handles all task-related requests and responses
 */

require_once __DIR__ . '/../models/Task.php';

class TaskController {
    private $task;

    /**
     * Constructor
     */
    public function __construct() {
        $this->task = new Task();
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
     * Validate task data
     * @param array $data
     * @return array Errors array
     */
    private function validate($data) {
        $errors = [];

        if (empty($data['title'])) {
            $errors[] = 'Title is required';
        } elseif (strlen($data['title']) > 255) {
            $errors[] = 'Title must be less than 255 characters';
        }

        if (empty($data['course_id'])) {
            $errors[] = 'Course is required';
        } elseif (!is_numeric($data['course_id'])) {
            $errors[] = 'Invalid course selected';
        }

        if (empty($data['type']) || !in_array($data['type'], ['assignment', 'exam', 'task'])) {
            $errors[] = 'Valid type is required';
        }

        if (empty($data['priority']) || !in_array($data['priority'], ['low', 'medium', 'high'])) {
            $errors[] = 'Valid priority is required';
        }

        if (empty($data['due_date'])) {
            $errors[] = 'Due date is required';
        } else {
            $due_date = strtotime($data['due_date']);
            if ($due_date === false) {
                $errors[] = 'Invalid due date format';
            }
        }

        if (isset($data['status']) && !in_array($data['status'], ['pending', 'completed'])) {
            $errors[] = 'Valid status is required';
        }

        return $errors;
    }

    /**
     * Handle dashboard request
     */
    public function dashboard() {
        // Get all tasks for calendar
        $tasks = $this->task->getAll([]);
        $csrf_token = $this->generateCSRFToken();

        require_once __DIR__ . '/../views/dashboard.php';
    }

    /**
     * Handle analytics request
     */
    public function analytics() {
        $stats = $this->task->getStats();
        $tasks = $this->task->getAll([]);
        $courses = $this->task->getCourses();
        
        // Calculate course statistics
        $courseStats = [];
        foreach ($courses as $course) {
            $courseTasks = array_filter($tasks, function($task) use ($course) {
                return isset($task['course_id']) && $task['course_id'] == $course['id'];
            });
            
            $courseStats[$course['id']] = [
                'name' => $course['name'],
                'color' => $course['color'],
                'total' => count($courseTasks),
                'pending' => count(array_filter($courseTasks, fn($t) => $t['status'] === 'pending')),
                'completed' => count(array_filter($courseTasks, fn($t) => $t['status'] === 'completed'))
            ];
        }

        require_once __DIR__ . '/../views/analytics.php';
    }

    /**
     * Handle create task request
     */
    public function create() {
        $csrf_token = $this->generateCSRFToken();
        $courses = $this->task->getCourses();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF token
            if (!isset($_POST['csrf_token']) || !$this->verifyCSRFToken($_POST['csrf_token'])) {
                $_SESSION['error'] = 'Invalid security token. Please try again.';
                header('Location: index.php');
                exit;
            }

            // Sanitize input
            $data = $this->sanitize($_POST);

            // Validate
            $errors = $this->validate($data);

            if (empty($errors)) {
                // Set task properties
                $this->task->title = $data['title'];
                $this->task->description = $data['description'] ?? '';
                $this->task->type = $data['type'];
                $this->task->course_id = (int)$data['course_id'];
                $this->task->priority = $data['priority'];
                $this->task->due_date = $data['due_date'];
                $this->task->status = $data['status'] ?? 'pending';

                if ($this->task->create()) {
                    $_SESSION['success'] = 'Task created successfully!';
                    header('Location: index.php');
                    exit;
                } else {
                    $_SESSION['error'] = 'Failed to create task. Please try again.';
                }
            } else {
                $_SESSION['error'] = implode('<br>', $errors);
            }
        }

        require_once __DIR__ . '/../views/create.php';
    }

    /**
     * Handle edit task request
     */
    public function edit() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            $_SESSION['error'] = 'Invalid task ID';
            header('Location: index.php');
            exit;
        }

        $task = $this->task->getById($id);

        if (!$task) {
            $_SESSION['error'] = 'Task not found';
            header('Location: index.php');
            exit;
        }

        $csrf_token = $this->generateCSRFToken();
        $courses = $this->task->getCourses();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF token
            if (!isset($_POST['csrf_token']) || !$this->verifyCSRFToken($_POST['csrf_token'])) {
                $_SESSION['error'] = 'Invalid security token. Please try again.';
                header('Location: index.php');
                exit;
            }

            // Sanitize input
            $data = $this->sanitize($_POST);

            // Validate
            $errors = $this->validate($data);

            if (empty($errors)) {
                // Set task properties
                $this->task->id = $id;
                $this->task->title = $data['title'];
                $this->task->description = $data['description'] ?? '';
                $this->task->type = $data['type'];
                $this->task->course_id = (int)$data['course_id'];
                $this->task->priority = $data['priority'];
                $this->task->due_date = $data['due_date'];
                $this->task->status = $data['status'] ?? 'pending';

                if ($this->task->update()) {
                    $_SESSION['success'] = 'Task updated successfully!';
                    header('Location: index.php');
                    exit;
                } else {
                    $_SESSION['error'] = 'Failed to update task. Please try again.';
                }
            } else {
                $_SESSION['error'] = implode('<br>', $errors);
            }
        }

        require_once __DIR__ . '/../views/edit.php';
    }

    /**
     * Handle delete task request
     */
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || !$this->verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token. Please try again.';
            header('Location: index.php');
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if (!$id) {
            $_SESSION['error'] = 'Invalid task ID';
            header('Location: index.php');
            exit;
        }

        if ($this->task->delete($id)) {
            $_SESSION['success'] = 'Task deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete task. Please try again.';
        }

        header('Location: index.php');
        exit;
    }

    /**
     * Handle toggle status request (AJAX)
     */
    public function toggleStatus() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['id']) || !isset($input['status'])) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit;
        }

        $id = (int)$input['id'];
        $status = $input['status'];

        if (!in_array($status, ['pending', 'completed'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            exit;
        }

        if ($this->task->toggleStatus($id, $status)) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
        exit;
    }

    /**
     * Handle export tasks request
     */
    public function export() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $tasks = $this->task->getAll();
        
        // Format tasks for export
        $exportData = array_map(function($task) {
            return [
                'title' => $task['title'],
                'description' => $task['description'] ?? '',
                'type' => $task['type'],
                'course' => $task['course_name'] ?? '',
                'priority' => $task['priority'],
                'due_date' => $task['due_date'],
                'status' => $task['status']
            ];
        }, $tasks);

        echo json_encode(['success' => true, 'tasks' => $exportData]);
        exit;
    }

    /**
     * Handle import tasks request
     */
    public function import() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error'] = 'Invalid request method';
            header('Location: index.php');
            exit;
        }

        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || !$this->verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token. Please try again.';
            header('Location: index.php');
            exit;
        }

        if (!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'No file uploaded or upload error occurred';
            header('Location: index.php');
            exit;
        }

        $file = $_FILES['import_file'];
        
        // Security checks
        if ($file['size'] > 10 * 1024 * 1024) { // 10MB limit
            $_SESSION['error'] = 'File size exceeds maximum allowed size (10MB)';
            header('Location: index.php');
            exit;
        }

        // Validate file extension
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['json', 'csv'];
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            $_SESSION['error'] = 'Invalid file type. Please upload a JSON or CSV file.';
            header('Location: index.php');
            exit;
        }

        // Validate MIME type
        $allowedMimeTypes = [
            'application/json',
            'text/json',
            'text/csv',
            'application/csv',
            'text/plain'
        ];
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            $_SESSION['error'] = 'Invalid file type detected.';
            header('Location: index.php');
            exit;
        }

        $fileContent = file_get_contents($file['tmp_name']);
        
        // Additional security: limit file content size
        if (strlen($fileContent) > 10 * 1024 * 1024) {
            $_SESSION['error'] = 'File content exceeds maximum allowed size';
            header('Location: index.php');
            exit;
        }
        $tasks = [];

        if ($fileExtension === 'json') {
            $tasks = json_decode($fileContent, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $_SESSION['error'] = 'Invalid JSON file format';
                header('Location: index.php');
                exit;
            }
        } elseif ($fileExtension === 'csv') {
            $tasks = $this->parseCSV($fileContent);
        }

        if (empty($tasks)) {
            $_SESSION['error'] = 'No tasks found in file';
            header('Location: index.php');
            exit;
        }

        $imported = 0;
        $failed = 0;

        require_once __DIR__ . '/../models/Course.php';
        $courseModel = new Course();
        $allCourses = $courseModel->getAll();
        $courseMap = [];
        foreach ($allCourses as $c) {
            $courseMap[strtolower($c['name'])] = $c['id'];
        }

        foreach ($tasks as $taskData) {
            // Sanitize and validate
            $data = $this->sanitize($taskData);
            
            // Convert course name to course_id if needed
            if (isset($data['course']) && !isset($data['course_id'])) {
                $courseName = strtolower($data['course']);
                if (isset($courseMap[$courseName])) {
                    $data['course_id'] = $courseMap[$courseName];
                } else {
                    $failed++;
                    continue;
                }
            }
            
            $errors = $this->validate($data);

            if (empty($errors)) {
                $this->task->title = $data['title'];
                $this->task->description = $data['description'] ?? '';
                $this->task->type = $data['type'];
                $this->task->course_id = (int)$data['course_id'];
                $this->task->priority = $data['priority'];
                $this->task->due_date = $data['due_date'];
                $this->task->status = $data['status'] ?? 'pending';

                if ($this->task->create()) {
                    $imported++;
                } else {
                    $failed++;
                }
            } else {
                $failed++;
            }
        }

        if ($imported > 0) {
            $_SESSION['success'] = "Successfully imported {$imported} task(s)" . ($failed > 0 ? ". {$failed} task(s) failed to import." : "");
        } else {
            $_SESSION['error'] = "Failed to import tasks. Please check your file format.";
        }

        header('Location: index.php');
        exit;
    }

    /**
     * Parse CSV content
     * @param string $content
     * @return array
     */
    private function parseCSV($content) {
        $lines = explode("\n", $content);
        $headers = [];
        $tasks = [];

        foreach ($lines as $index => $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $data = str_getcsv($line);

            if ($index === 0) {
                // First line is headers
                $headers = array_map('trim', $data);
            } else {
                // Map data to headers
                $task = [];
                foreach ($headers as $i => $header) {
                    $header = strtolower($header);
                    if (isset($data[$i])) {
                        $task[$header] = trim($data[$i]);
                    }
                }

                // Normalize field names
                if (isset($task['title']) || isset($task['name'])) {
                    $normalized = [
                        'title' => $task['title'] ?? $task['name'] ?? '',
                        'description' => $task['description'] ?? $task['desc'] ?? '',
                        'type' => $task['type'] ?? 'task',
                        'course' => $task['course'] ?? $task['subject'] ?? '',
                        'priority' => $task['priority'] ?? 'medium',
                        'due_date' => $task['due_date'] ?? $task['due date'] ?? $task['deadline'] ?? '',
                        'status' => $task['status'] ?? 'pending'
                    ];

                    if (!empty($normalized['title']) && !empty($normalized['due_date'])) {
                        $tasks[] = $normalized;
                    }
                }
            }
        }

        return $tasks;
    }
}

