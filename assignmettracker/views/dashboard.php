<?php
$page_title = 'Dashboard - Panda Manager';
require_once __DIR__ . '/header.php';

// Display flash messages
if (isset($_SESSION['success'])) {
    echo '<div class="flash-message flash-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo '<div class="flash-message flash-error">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

<!-- Dashboard Header -->
<div class="dashboard-header">
    <h1 class="dashboard-title">Calendar</h1>
    <p class="dashboard-subtitle">View all your tasks on the calendar</p>
</div>

<!-- Calendar Section -->
<section class="calendar-section">
    <div class="calendar-header">
        <button class="calendar-nav-btn" id="prevMonth">‹</button>
        <h2 class="calendar-month-year" id="calendarMonthYear"></h2>
        <button class="calendar-nav-btn" id="nextMonth">›</button>
    </div>
    <div class="calendar-grid" id="calendarGrid"></div>
</section>

<script>
// Pass tasks data to JavaScript
const tasksData = <?php echo json_encode($tasks); ?>;
if (typeof setCalendarTasks === 'function') {
    setCalendarTasks(tasksData);
}
</script>

<!-- Task Details Modal (shown when clicking calendar day) -->
<div class="modal" id="taskDetailsModal">
    <div class="modal-overlay" onclick="closeTaskDetailsModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="taskDetailsTitle">Tasks for <span id="taskDetailsDate"></span></h2>
            <button class="modal-close" onclick="closeTaskDetailsModal()" aria-label="Close modal">×</button>
        </div>
        <div id="taskDetailsContent"></div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal" id="taskModal">
    <div class="modal-overlay" onclick="closeModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Create New Task</h2>
            <button class="modal-close" onclick="closeModal()" aria-label="Close modal">×</button>
        </div>
        <form id="taskForm" class="task-form" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <input type="hidden" name="id" id="taskId">

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required class="form-input">
            </div>

            <div class="form-group">
                <label for="course_id">Course *</label>
                <select id="course_id" name="course_id" required class="form-select">
                    <option value="">Select a course</option>
                    <?php 
                    require_once __DIR__ . '/../models/Course.php';
                    $courseModel = new Course();
                    $courses = $courseModel->getAll();
                    foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="type">Type *</label>
                    <select id="type" name="type" required class="form-select">
                        <option value="assignment">Assignment</option>
                        <option value="exam">Exam</option>
                        <option value="task">Task</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="priority">Priority *</label>
                    <select id="priority" name="priority" required class="form-select">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date *</label>
                <input type="datetime-local" id="due_date" name="due_date" required class="form-input">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" class="form-textarea"></textarea>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Task</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
