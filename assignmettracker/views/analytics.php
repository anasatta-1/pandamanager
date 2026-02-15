<?php
$page_title = 'Analytics - Panda Manager';
require_once __DIR__ . '/header.php';
?>

<div class="dashboard-header">
    <h1 class="dashboard-title">Analytics</h1>
    <p class="dashboard-subtitle">Track your progress and statistics</p>
</div>

<!-- Overall Stats -->
<section class="stats-section">
    <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--text-primary);">Overview</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['total']; ?></div>
            <div class="stat-label">Total Tasks</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['pending']; ?></div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['completed']; ?></div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['overdue']; ?></div>
            <div class="stat-label">Overdue</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['upcoming']; ?></div>
            <div class="stat-label">Upcoming (7 days)</div>
        </div>
        <?php if ($stats['total'] > 0): ?>
            <div class="stat-card">
                <div class="stat-value"><?php echo round(($stats['completed'] / $stats['total']) * 100); ?>%</div>
                <div class="stat-label">Completion Rate</div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Course Statistics -->
<?php if (!empty($courseStats)): ?>
<section class="stats-section">
    <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--text-primary);">By Course</h2>
    <div class="courses-grid">
        <?php foreach ($courseStats as $course): ?>
            <div class="course-card" style="border-left: 4px solid <?php echo htmlspecialchars($course['color']); ?>">
                <div class="course-header">
                    <div>
                        <h3 class="course-name"><?php echo htmlspecialchars($course['name']); ?></h3>
                    </div>
                </div>
                <div style="margin-top: 1rem; display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem;">
                    <div style="text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?php echo $course['total']; ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">Total</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?php echo $course['pending']; ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">Pending</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?php echo $course['completed']; ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">Done</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>

