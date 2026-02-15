<?php
$page_title = 'Edit Task - Panda Manager';
require_once __DIR__ . '/header.php';

// Display flash messages
if (isset($_SESSION['error'])) {
    echo '<div class="flash-message flash-error">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

<section class="form-section">
    <div class="form-container">
        <h2>Edit Task</h2>
        <form method="POST" action="index.php?action=edit&id=<?php echo $task['id']; ?>" class="task-form">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required class="form-input" value="<?php echo htmlspecialchars($task['title']); ?>">
            </div>

            <div class="form-group">
                <label for="course_id">Course *</label>
                <select id="course_id" name="course_id" required class="form-select">
                    <option value="">Select a course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>" <?php echo (isset($task['course_id']) && $task['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="type">Type *</label>
                    <select id="type" name="type" required class="form-select">
                        <option value="assignment" <?php echo ($task['type'] === 'assignment') ? 'selected' : ''; ?>>Assignment</option>
                        <option value="exam" <?php echo ($task['type'] === 'exam') ? 'selected' : ''; ?>>Exam</option>
                        <option value="task" <?php echo ($task['type'] === 'task') ? 'selected' : ''; ?>>Task</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="priority">Priority *</label>
                    <select id="priority" name="priority" required class="form-select">
                        <option value="low" <?php echo ($task['priority'] === 'low') ? 'selected' : ''; ?>>Low</option>
                        <option value="medium" <?php echo ($task['priority'] === 'medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="high" <?php echo ($task['priority'] === 'high') ? 'selected' : ''; ?>>High</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date *</label>
                <input type="datetime-local" id="due_date" name="due_date" required class="form-input" 
                       value="<?php echo date('Y-m-d\TH:i', strtotime($task['due_date'])); ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" class="form-textarea"><?php echo htmlspecialchars($task['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="pending" <?php echo ($task['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="completed" <?php echo ($task['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Task</button>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
