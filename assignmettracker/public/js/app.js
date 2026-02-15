/**
 * Panda Manager - Main JavaScript
 * Elegant minimalist design with calendar and import/export
 */

(function() {
    'use strict';

    // ============================================
    // Dark Mode Toggle
    // ============================================

    function initDarkMode() {
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle?.querySelector('.theme-icon');
        const themeText = document.getElementById('themeToggleText');
        const html = document.documentElement;

        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme, themeIcon, themeText);

        themeToggle?.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme, themeIcon, themeText);
        });
    }

    function updateThemeIcon(theme, icon, text) {
        if (icon) icon.textContent = theme === 'dark' ? '☀️' : '🌙';
        if (text) text.textContent = theme === 'dark' ? 'Light Mode' : 'Dark Mode';
    }

    // ============================================
    // Calendar
    // ============================================

    let currentCalendarDate = new Date();

    function initCalendar() {
        const prevBtn = document.getElementById('prevMonth');
        const nextBtn = document.getElementById('nextMonth');
        const monthYearEl = document.getElementById('calendarMonthYear');
        const calendarGrid = document.getElementById('calendarGrid');

        if (!prevBtn || !nextBtn || !monthYearEl || !calendarGrid) return;

        prevBtn.addEventListener('click', () => {
            currentCalendarDate.setMonth(currentCalendarDate.getMonth() - 1);
            renderCalendar();
        });

        nextBtn.addEventListener('click', () => {
            currentCalendarDate.setMonth(currentCalendarDate.getMonth() + 1);
            renderCalendar();
        });

        renderCalendar();
    }

    function renderCalendar() {
        const monthYearEl = document.getElementById('calendarMonthYear');
        const calendarGrid = document.getElementById('calendarGrid');
        if (!monthYearEl || !calendarGrid) return;

        const year = currentCalendarDate.getFullYear();
        const month = currentCalendarDate.getMonth();
        
        monthYearEl.textContent = currentCalendarDate.toLocaleDateString('en-US', { 
            month: 'long', 
            year: 'numeric' 
        });

        // Get first day of month and number of days
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();
        const startingDayOfWeek = firstDay.getDay();

        // Get tasks for this month
        const tasks = getTasksForCalendar();
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        // Clear calendar
        calendarGrid.innerHTML = '';

        // Day headers
        const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        dayHeaders.forEach(day => {
            const header = document.createElement('div');
            header.className = 'calendar-day-header';
            header.textContent = day;
            calendarGrid.appendChild(header);
        });

        // Empty cells for days before month starts
        for (let i = 0; i < startingDayOfWeek; i++) {
            const emptyDay = document.createElement('div');
            emptyDay.className = 'calendar-day other-month';
            calendarGrid.appendChild(emptyDay);
        }

        // Days of the month
        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const dateStr = formatDateForCalendar(date);
            const dayTasks = tasks.filter(task => {
                const taskDate = new Date(task.due_date);
                taskDate.setHours(0, 0, 0, 0);
                return taskDate.getTime() === date.getTime();
            });

            const dayEl = document.createElement('div');
            dayEl.className = 'calendar-day';
            
            if (date.getTime() === today.getTime()) {
                dayEl.classList.add('today');
            }
            
            if (dayTasks.length > 0) {
                dayEl.classList.add('has-task');
                dayEl.setAttribute('title', `${dayTasks.length} task(s) on this day`);
                dayEl.style.cursor = 'pointer';
                dayEl.addEventListener('click', () => showTasksForDate(date, dayTasks));
            }

            const dayNumber = document.createElement('div');
            dayNumber.className = 'calendar-day-number';
            dayNumber.textContent = day;
            dayEl.appendChild(dayNumber);

            if (dayTasks.length > 0) {
                const taskCount = document.createElement('div');
                taskCount.className = 'calendar-day-task-count';
                taskCount.textContent = `${dayTasks.length}`;
                dayEl.appendChild(taskCount);
            }

            calendarGrid.appendChild(dayEl);
        }
    }

    // Tasks data from PHP (injected in dashboard)
    let calendarTasks = [];

    // Make setCalendarTasks globally available
    window.setCalendarTasks = function(tasks) {
        calendarTasks = tasks || [];
        // Re-render calendar if it exists
        if (document.getElementById('calendarGrid')) {
            renderCalendar();
        }
    };

    function getTasksForCalendar() {
        return calendarTasks;
    }

    function formatDateForCalendar(date) {
        return date.toISOString().split('T')[0];
    }

    // ============================================
    // Modal Management
    // ============================================

    function initModals() {
        const createBtn = document.getElementById('createTaskBtn');
        const importBtn = document.getElementById('importBtn');
        const exportBtn = document.getElementById('exportBtn');
        const taskModal = document.getElementById('taskModal');
        const taskForm = document.getElementById('taskForm');

        createBtn?.addEventListener('click', () => {
            openCreateModal();
        });

        importBtn?.addEventListener('click', () => {
            openImportModal();
        });

        exportBtn?.addEventListener('click', () => {
            exportTasks();
        });

        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    closeModal();
                }
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeDeleteModal();
                closeImportModal();
            }
        });

        taskForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            handleFormSubmit(e);
        });
    }

    function openCreateModal() {
        const modal = document.getElementById('taskModal');
        const form = document.getElementById('taskForm');
        const modalTitle = document.getElementById('modalTitle');
        
        if (!modal || !form) return;

        form.reset();
        form.action = 'index.php?action=create';
        form.method = 'POST';
        const taskIdInput = document.getElementById('taskId');
        if (taskIdInput) taskIdInput.value = '';
        if (modalTitle) modalTitle.textContent = 'Create New Task';
        
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        tomorrow.setHours(12, 0, 0, 0);
        const dueDateInput = document.getElementById('due_date');
        if (dueDateInput) {
            dueDateInput.value = tomorrow.toISOString().slice(0, 16);
        }

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('taskModal');
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    function openImportModal() {
        const modal = document.getElementById('importModal');
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeImportModal() {
        const modal = document.getElementById('importModal');
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    function handleFormSubmit(e) {
        const form = e.target;
        const formData = new FormData(form);
        const taskId = formData.get('id');
        
        if (!validateForm(formData)) {
            return;
        }

        if (taskId && taskId.trim() !== '') {
            form.action = `index.php?action=edit&id=${taskId}`;
        } else {
            form.action = 'index.php?action=create';
        }

        form.submit();
    }

    function validateForm(formData) {
        const title = formData.get('title');
        const course = formData.get('course');
        const dueDate = formData.get('due_date');

        if (!title || title.trim().length === 0) {
            alert('Title is required');
            return false;
        }

        if (!course || course.trim().length === 0) {
            alert('Course is required');
            return false;
        }

        if (!dueDate) {
            alert('Due date is required');
            return false;
        }

        return true;
    }

    // ============================================
    // Task Actions
    // ============================================

    function initTaskActions() {
        window.editTask = function(taskId) {
            window.location.href = `index.php?action=edit&id=${taskId}`;
        };

        window.deleteTask = function(taskId) {
            const modal = document.getElementById('deleteModal');
            const deleteTaskId = document.getElementById('deleteTaskId');
            
            if (modal && deleteTaskId) {
                deleteTaskId.value = taskId;
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        };
    }

    // ============================================
    // Toggle Task Status
    // ============================================

    function initStatusToggle() {
        window.toggleTaskStatus = function(taskId, isCompleted) {
            const status = isCompleted ? 'completed' : 'pending';
            
            fetch('index.php?action=toggle-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: taskId,
                    status: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const taskCard = document.querySelector(`[data-task-id="${taskId}"]`);
                    if (taskCard) {
                        if (isCompleted) {
                            taskCard.classList.add('task-completed');
                        } else {
                            taskCard.classList.remove('task-completed');
                        }
                        
                        const toggleLabel = taskCard.querySelector('.toggle-label');
                        if (toggleLabel) {
                            toggleLabel.textContent = isCompleted ? 'Completed' : 'Mark as completed';
                        }

                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    }
                } else {
                    alert('Failed to update status: ' + (data.message || 'Unknown error'));
                    const checkbox = document.querySelector(`[data-task-id="${taskId}"].status-checkbox`);
                    if (checkbox) {
                        checkbox.checked = !isCompleted;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the status');
                const checkbox = document.querySelector(`[data-task-id="${taskId}"].status-checkbox`);
                if (checkbox) {
                    checkbox.checked = !isCompleted;
                }
            });
        };
    }

    // ============================================
    // Search
    // ============================================

    function initSearch() {
        const searchInput = document.getElementById('searchInput');
        
        searchInput?.addEventListener('input', debounce(() => {
            applySearch();
        }, 300));
    }

    function applySearch() {
        const searchInput = document.getElementById('searchInput');
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const taskCards = document.querySelectorAll('.task-card');

        taskCards.forEach(card => {
            const title = card.querySelector('.task-title')?.textContent.toLowerCase() || '';
            const course = card.getAttribute('data-course')?.toLowerCase() || '';
            const description = card.querySelector('p')?.textContent.toLowerCase() || '';

            if (title.includes(searchTerm) || course.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // ============================================
    // Export Tasks
    // ============================================

    function exportTasks() {
        fetch('index.php?action=export')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.tasks) {
                    // Export as JSON
                    const jsonStr = JSON.stringify(data.tasks, null, 2);
                    const blob = new Blob([jsonStr], { type: 'application/json' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `tasks_export_${new Date().toISOString().split('T')[0]}.json`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                } else {
                    alert('Failed to export tasks');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while exporting tasks');
            });
    }

    // ============================================
    // Utility Functions
    // ============================================

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // ============================================
    // Flash Message Auto-hide
    // ============================================

    function initFlashMessages() {
        const flashMessages = document.querySelectorAll('.flash-message');
        flashMessages.forEach(message => {
            setTimeout(() => {
                message.style.opacity = '0';
                message.style.transform = 'translateY(-10px)';
                message.style.transition = 'all 0.3s ease';
                setTimeout(() => {
                    message.remove();
                }, 300);
            }, 5000);
        });
    }

    // ============================================
    // Sidebar Toggle
    // ============================================

    function initSidebar() {
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        function openSidebar() {
            sidebar?.classList.add('open');
            sidebarOverlay?.classList.add('active');
            document.body.style.overflow = 'hidden';
            updateMenuIcon(true);
        }

        function closeSidebar() {
            sidebar?.classList.remove('open');
            sidebarOverlay?.classList.remove('active');
            document.body.style.overflow = '';
            updateMenuIcon(false);
        }

        function updateMenuIcon(isOpen) {
            const menuIcon = document.getElementById('menuIcon');
            if (menuIcon) {
                menuIcon.textContent = isOpen ? '✕' : '☰';
            }
        }

        mobileMenuBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (sidebar?.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        sidebarCloseBtn?.addEventListener('click', () => {
            closeSidebar();
        });

        sidebarOverlay?.addEventListener('click', () => {
            closeSidebar();
        });

        // Close sidebar when clicking outside
        document.addEventListener('click', (e) => {
            if (sidebar?.classList.contains('open') && 
                !sidebar.contains(e.target) && 
                !mobileMenuBtn?.contains(e.target) &&
                window.innerWidth <= 1024) {
                closeSidebar();
            }
        });

        // Close sidebar on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sidebar?.classList.contains('open')) {
                closeSidebar();
            }
        });
    }

    // ============================================
    // Task Details Modal
    // ============================================

    function showTasksForDate(date, tasks) {
        const modal = document.getElementById('taskDetailsModal');
        const titleEl = document.getElementById('taskDetailsTitle');
        const dateEl = document.getElementById('taskDetailsDate');
        const contentEl = document.getElementById('taskDetailsContent');
        
        if (!modal || !titleEl || !dateEl || !contentEl) return;

        dateEl.textContent = date.toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });

        contentEl.innerHTML = '';
        
        if (tasks.length === 0) {
            contentEl.innerHTML = '<p>No tasks for this day.</p>';
        } else {
            tasks.forEach(task => {
                const taskEl = document.createElement('div');
                taskEl.className = 'task-card';
                taskEl.style.marginBottom = '1rem';
                taskEl.innerHTML = `
                    <div class="task-header">
                        <h3 class="task-title">${escapeHtml(task.title || 'Untitled')}</h3>
                    </div>
                    <div class="task-meta">
                        <span class="task-priority priority-${task.priority || 'medium'}">${(task.priority || 'medium').charAt(0).toUpperCase() + (task.priority || 'medium').slice(1)}</span>
                        ${task.course_name ? `<span>📖 ${escapeHtml(task.course_name)}</span>` : ''}
                    </div>
                    ${task.description ? `<p style="margin-top: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">${escapeHtml(task.description)}</p>` : ''}
                `;
                contentEl.appendChild(taskEl);
            });
        }

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeTaskDetailsModal() {
        const modal = document.getElementById('taskDetailsModal');
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ============================================
    // Initialize Everything
    // ============================================

    function init() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
            return;
        }

        initDarkMode();
        initCalendar();
        initModals();
        initTaskActions();
        initStatusToggle();
        initSearch();
        initFlashMessages();
        initSidebar();
    }

    init();

})();
