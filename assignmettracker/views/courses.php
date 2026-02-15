<?php
$page_title = 'Courses - Panda Manager';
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

<div class="dashboard-header">
    <h1 class="dashboard-title">Courses</h1>
    <p class="dashboard-subtitle">Manage your courses</p>
</div>

<div style="margin-bottom: 2rem;">
    <button class="btn btn-primary" id="createCourseBtn">
        <span>➕</span> Add New Course
    </button>
</div>

<div class="courses-grid">
    <?php if (empty($courses)): ?>
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3>No courses yet</h3>
            <p>Create your first course to get started!</p>
        </div>
    <?php else: ?>
        <?php foreach ($courses as $course): ?>
            <div class="course-card" style="border-left: 4px solid <?php echo htmlspecialchars($course['color']); ?>">
                <div class="course-header">
                    <div>
                        <h3 class="course-name"><?php echo htmlspecialchars($course['name']); ?></h3>
                        <?php if (!empty($course['code'])): ?>
                            <p class="course-code"><?php echo htmlspecialchars($course['code']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="course-actions">
                        <button class="task-action-btn" onclick="editCourse(<?php echo $course['id']; ?>)" title="Edit">✏️</button>
                        <button class="task-action-btn" onclick="deleteCourse(<?php echo $course['id']; ?>)" title="Delete">🗑️</button>
                    </div>
                </div>
                <div class="course-color" style="background-color: <?php echo htmlspecialchars($course['color']); ?>"></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Create/Edit Course Modal -->
<div class="modal" id="courseModal">
    <div class="modal-overlay" onclick="closeCourseModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="courseModalTitle">Add New Course</h2>
            <button class="modal-close" onclick="closeCourseModal()" aria-label="Close modal">×</button>
        </div>
        <form id="courseForm" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <input type="hidden" name="id" id="courseId">

            <div class="form-group">
                <label for="courseName">Course Name *</label>
                <input type="text" id="courseName" name="name" required class="form-input" placeholder="e.g., Mathematics 101">
            </div>

            <div class="form-group">
                <label for="courseCode">Course Code</label>
                <input type="text" id="courseCode" name="code" class="form-input" placeholder="e.g., MATH101">
            </div>

            <div class="form-group">
                <label for="courseColor">Color</label>
                <input type="color" id="courseColor" name="color" value="#dc2626" class="form-input" style="height: 50px; cursor: pointer;">
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeCourseModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Course</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteCourseModal">
    <div class="modal-overlay" onclick="closeDeleteCourseModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2>Confirm Delete</h2>
            <button class="modal-close" onclick="closeDeleteCourseModal()" aria-label="Close modal">×</button>
        </div>
        <div style="margin-bottom: 1.5rem;">
            <p>Are you sure you want to delete this course? This action cannot be undone. If the course has tasks, it cannot be deleted.</p>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-secondary" onclick="closeDeleteCourseModal()">Cancel</button>
            <form id="deleteCourseForm" method="POST" action="index.php?action=delete-course" style="display: inline;">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="id" id="deleteCourseId">
                <button type="submit" class="btn btn-primary">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('createCourseBtn')?.addEventListener('click', () => {
    document.getElementById('courseForm').reset();
    document.getElementById('courseId').value = '';
    document.getElementById('courseModalTitle').textContent = 'Add New Course';
    document.getElementById('courseForm').action = 'index.php?action=create-course';
    document.getElementById('courseModal').classList.add('active');
    document.body.style.overflow = 'hidden';
});

function editCourse(id) {
    // In a real implementation, you'd fetch course data via AJAX
    // For now, redirect to edit page
    window.location.href = `index.php?action=edit-course&id=${id}`;
}

function deleteCourse(id) {
    document.getElementById('deleteCourseId').value = id;
    document.getElementById('deleteCourseModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCourseModal() {
    document.getElementById('courseModal').classList.remove('active');
    document.body.style.overflow = '';
}

function closeDeleteCourseModal() {
    document.getElementById('deleteCourseModal').classList.remove('active');
    document.body.style.overflow = '';
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>

