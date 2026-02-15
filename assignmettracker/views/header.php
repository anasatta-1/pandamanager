<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Panda Manager'; ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <span class="logo-icon" style="font-size: 2rem;">🐼</span>
                    <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Panda Manager</h1>
                </div>
                <button class="sidebar-close-btn" id="sidebarCloseBtn">✕ Close</button>
            </div>
            
            <nav class="sidebar-nav">
                <a href="index.php" class="sidebar-btn <?php echo (!isset($_GET['action']) || $_GET['action'] === 'dashboard') ? 'active' : ''; ?>">
                    <span class="sidebar-btn-icon">📅</span>
                    <span>Calendar</span>
                </a>
                <a href="index.php?action=analytics" class="sidebar-btn <?php echo (isset($_GET['action']) && $_GET['action'] === 'analytics') ? 'active' : ''; ?>">
                    <span class="sidebar-btn-icon">📊</span>
                    <span>Analytics</span>
                </a>
                <a href="index.php?action=courses" class="sidebar-btn <?php echo (isset($_GET['action']) && $_GET['action'] === 'courses') ? 'active' : ''; ?>">
                    <span class="sidebar-btn-icon">📚</span>
                    <span>Courses</span>
                </a>
                <button class="sidebar-btn" id="createTaskBtn">
                    <span class="sidebar-btn-icon">➕</span>
                    <span>New Task</span>
                </button>
                <button class="sidebar-btn" id="importBtn">
                    <span class="sidebar-btn-icon">📥</span>
                    <span>Import</span>
                </button>
                <button class="sidebar-btn" id="exportBtn">
                    <span class="sidebar-btn-icon">📤</span>
                    <span>Export</span>
                </button>
            </nav>

            <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid var(--border-color);">
                <button class="sidebar-btn" id="themeToggle">
                    <span class="theme-icon sidebar-btn-icon">🌙</span>
                    <span id="themeToggleText">Dark Mode</span>
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-wrapper">
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle sidebar">
                <span id="menuIcon">☰</span>
            </button>
            <header class="main-header">
                <div class="header-content">
                    <a href="index.php" class="logo">
                        <span class="logo-icon">🐼</span>
                        <span>Panda Manager</span>
                    </a>
                </div>
            </header>

            <main class="main-content">
