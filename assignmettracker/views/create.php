<?php
$page_title = 'Create Task - Panda Manager';
require_once __DIR__ . '/header.php';

// Display flash messages
if (isset($_SESSION['error'])) {
    echo '<div class="flash-message flash-error">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

<section class="form-section">
    <div class="form-container">
        <h2>Create New Task</h2>
        <form method="POST" action="index.php?action=create" class="task-form">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required class="form-input" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="course_id">Course *</label>
                <select id="course_id" name="course_id" required class="form-select">
                    <option value="">Select a course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>" <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="type">Type *</label>
                    <select id="type" name="type" required class="form-select">
                        <option value="assignment" <?php echo (isset($_POST['type']) && $_POST['type'] === 'assignment') ? 'selected' : ''; ?>>Assignment</option>
                        <option value="exam" <?php echo (isset($_POST['type']) && $_POST['type'] === 'exam') ? 'selected' : ''; ?>>Exam</option>
                        <option value="task" <?php echo (isset($_POST['type']) && $_POST['type'] === 'task' || !isset($_POST['type'])) ? 'selected' : ''; ?>>Task</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="priority">Priority *</label>
                    <select id="priority" name="priority" required class="form-select">
                        <option value="low" <?php echo (isset($_POST['priority']) && $_POST['priority'] === 'low') ? 'selected' : ''; ?>>Low</option>
                        <option value="medium" <?php echo (isset($_POST['priority']) && $_POST['priority'] === 'medium' || !isset($_POST['priority'])) ? 'selected' : ''; ?>>Medium</option>
                        <option value="high" <?php echo (isset($_POST['priority']) && $_POST['priority'] === 'high') ? 'selected' : ''; ?>>High</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date *</label>
                <input type="datetime-local" id="due_date" name="due_date" required class="form-input" value="<?php echo isset($_POST['due_date']) ? htmlspecialchars($_POST['due_date']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" class="form-textarea"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="pending" selected>Pending</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Task</button>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
