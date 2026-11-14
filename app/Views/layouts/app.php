<?php
/** @var string $title */
/** @var array<string,mixed> $user */
/** @var string $role */
/** @var int $unreadNotifications */
use App\Core\Auth;
use App\Core\Database;

$auth = Auth::instance();
$currentUser = $user ?? $auth->user();
$currentRole = $role ?? $auth->role();
$schoolId = $auth->schoolId();

// Get school info for branding
$school = null;
if ($schoolId !== null) {
    $school = Database::fetch("SELECT * FROM schools WHERE id = :id", [':id' => $schoolId]);
}

// Navigation menu based on role
$navItems = [];
$navItems[] = ['url' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'];

if (in_array($currentRole, ['super_admin', 'school_admin'])) {
    $navItems[] = ['url' => 'students', 'label' => 'Students', 'icon' => 'users'];
    $navItems[] = ['url' => 'teachers', 'label' => 'Teachers', 'icon' => 'user-group'];
    $navItems[] = ['url' => 'classes', 'label' => 'Classes', 'icon' => 'academic-cap'];
    $navItems[] = ['url' => 'subjects', 'label' => 'Subjects', 'icon' => 'book-open'];
    $navItems[] = ['url' => 'lessons', 'label' => 'Lessons', 'icon' => 'document-text'];
    $navItems[] = ['url' => 'attendance', 'label' => 'Attendance', 'icon' => 'clipboard-check'];
    $navItems[] = ['url' => 'timetable', 'label' => 'Timetable', 'icon' => 'calendar'];
    $navItems[] = ['url' => 'results', 'label' => 'Results', 'icon' => 'chart-bar'];
    $navItems[] = ['url' => 'library', 'label' => 'Library', 'icon' => 'library'];
    $navItems[] = ['url' => 'fees', 'label' => 'Fees', 'icon' => 'currency'];
    $navItems[] = ['url' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone'];
    $navItems[] = ['url' => 'calendar', 'label' => 'Calendar', 'icon' => 'calendar-days'];
    $navItems[] = ['url' => 'messages', 'label' => 'Messages', 'icon' => 'mail'];
    $navItems[] = ['url' => 'reports', 'label' => 'Reports', 'icon' => 'document-report'];
}

if ($currentRole === 'super_admin') {
    array_unshift($navItems, ['url' => 'schools', 'label' => 'Schools', 'icon' => 'building-office']);
}

if ($currentRole === 'teacher') {
    $navItems[] = ['url' => 'lessons', 'label' => 'My Lessons', 'icon' => 'document-text'];
    $navItems[] = ['url' => 'assignments', 'label' => 'Assignments', 'icon' => 'clipboard'];
    $navItems[] = ['url' => 'quizzes', 'label' => 'Quizzes', 'icon' => 'question-mark-circle'];
    $navItems[] = ['url' => 'attendance', 'label' => 'Attendance', 'icon' => 'clipboard-check'];
    $navItems[] = ['url' => 'results', 'label' => 'Results', 'icon' => 'chart-bar'];
    $navItems[] = ['url' => 'library', 'label' => 'Library', 'icon' => 'library'];
    $navItems[] = ['url' => 'messages', 'label' => 'Messages', 'icon' => 'mail'];
    $navItems[] = ['url' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone'];
}

if ($currentRole === 'student') {
    $navItems[] = ['url' => 'lessons', 'label' => 'My Lessons', 'icon' => 'document-text'];
    $navItems[] = ['url' => 'assignments', 'label' => 'Assignments', 'icon' => 'clipboard'];
    $navItems[] = ['url' => 'quizzes', 'label' => 'Quizzes', 'icon' => 'question-mark-circle'];
    $navItems[] = ['url' => 'timetable', 'label' => 'Timetable', 'icon' => 'calendar'];
    $navItems[] = ['url' => 'results', 'label' => 'My Results', 'icon' => 'chart-bar'];
    $navItems[] = ['url' => 'library', 'label' => 'Library', 'icon' => 'library'];
    $navItems[] = ['url' => 'fees', 'label' => 'My Fees', 'icon' => 'currency'];
    $navItems[] = ['url' => 'messages', 'label' => 'Messages', 'icon' => 'mail'];
    $navItems[] = ['url' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone'];
}

if ($currentRole === 'parent') {
    $navItems[] = ['url' => 'students', 'label' => 'My Children', 'icon' => 'users'];
    $navItems[] = ['url' => 'results', 'label' => 'Report Cards', 'icon' => 'chart-bar'];
    $navItems[] = ['url' => 'attendance', 'label' => 'Attendance', 'icon' => 'clipboard-check'];
    $navItems[] = ['url' => 'fees', 'label' => 'Fees', 'icon' => 'currency'];
    $navItems[] = ['url' => 'messages', 'label' => 'Messages', 'icon' => 'mail'];
    $navItems[] = ['url' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone'];
    $navItems[] = ['url' => 'calendar', 'label' => 'Calendar', 'icon' => 'calendar-days'];
}

if ($currentRole === 'librarian') {
    $navItems[] = ['url' => 'library', 'label' => 'Library', 'icon' => 'library'];
    $navItems[] = ['url' => 'messages', 'label' => 'Messages', 'icon' => 'mail'];
    $navItems[] = ['url' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone'];
}

if ($currentRole === 'accountant') {
    $navItems[] = ['url' => 'fees', 'label' => 'Fee Management', 'icon' => 'currency'];
    $navItems[] = ['url' => 'students', 'label' => 'Students', 'icon' => 'users'];
    $navItems[] = ['url' => 'reports', 'label' => 'Reports', 'icon' => 'document-report'];
    $navItems[] = ['url' => 'messages', 'label' => 'Messages', 'icon' => 'mail'];
    $navItems[] = ['url' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone'];
}

if ($currentRole === 'exam_officer') {
    $navItems[] = ['url' => 'results', 'label' => 'Results', 'icon' => 'chart-bar'];
    $navItems[] = ['url' => 'students', 'label' => 'Students', 'icon' => 'users'];
    $navItems[] = ['url' => 'reports', 'label' => 'Reports', 'icon' => 'document-report'];
    $navItems[] = ['url' => 'messages', 'label' => 'Messages', 'icon' => 'mail'];
    $navItems[] = ['url' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone'];
}

$roleLabels = [
    'super_admin' => 'Super Administrator',
    'school_admin' => 'School Administrator',
    'teacher' => 'Teacher',
    'student' => 'Student',
    'parent' => 'Parent/Guardian',
    'librarian' => 'Librarian',
    'accountant' => 'Accountant',
    'exam_officer' => 'Examination Officer',
];

$themeColor = $school['theme_color'] ?? '#4f46e5';
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50 dark:bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? config('APP_NAME')) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81', 950: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <script>
        // Dark mode toggle
        if (localStorage.getItem('darkMode') === 'true' ||
            (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="h-full">
    <div class="min-h-full flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-primary-900 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
            <!-- Logo / School Name -->
            <div class="flex items-center justify-between px-4 py-4 border-b border-primary-800">
                <div class="flex items-center space-x-2">
                    <?php if ($school && $school['logo_path']): ?>
                        <img src="<?= asset($school['logo_path']) ?>" alt="Logo" class="h-8 w-8 rounded-full">
                    <?php else: ?>
                        <div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        </div>
                    <?php endif; ?>
                    <div>
                        <p class="text-sm font-semibold leading-tight"><?= e($school['name'] ?? config('APP_NAME')) ?></p>
                        <p class="text-xs text-primary-300"><?= e($roleLabels[$currentRole] ?? 'User') ?></p>
                    </div>
                </div>
                <button id="sidebar-close" class="lg:hidden text-primary-300 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
                <?php foreach ($navItems as $item): ?>
                    <a href="<?= url($item['url']) ?>" class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-primary-100 hover:bg-primary-800 transition <?= is_active_route('/' . $item['url']) ?>">
                        <span class="w-5 h-5 mr-3 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        </span>
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- User Menu -->
            <div class="border-t border-primary-800 p-2">
                <a href="<?= url('profile') ?>" class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-primary-100 hover:bg-primary-800 transition">
                    <div class="h-8 w-8 rounded-full bg-primary-600 flex items-center justify-center mr-3 flex-shrink-0">
                        <span class="text-xs font-bold"><?= e(strtoupper(substr($currentUser['first_name'] ?? 'U', 0, 1))) ?></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate"><?= e(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? '')) ?></p>
                        <p class="text-xs text-primary-300 truncate"><?= e($currentUser['email'] ?? '') ?></p>
                    </div>
                </a>
                <a href="<?= url('auth/logout') ?>" class="flex items-center px-3 py-2 mt-1 rounded-lg text-sm font-medium text-red-300 hover:bg-red-900/50 transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Sidebar overlay (mobile) -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">
            <!-- Top Navigation -->
            <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 sticky top-0 z-30">
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center space-x-4">
                        <button id="sidebar-open" class="lg:hidden text-gray-600 dark:text-gray-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <h1 class="text-lg font-semibold text-gray-800 dark:text-white"><?= e($title ?? 'Dashboard') ?></h1>
                    </div>
                    <div class="flex items-center space-x-3">
                        <!-- Dark mode toggle -->
                        <button id="dark-mode-toggle" class="p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg id="icon-sun" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <svg id="icon-moon" class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        </button>
                        <!-- Notifications -->
                        <a href="<?= url('messages') ?>" class="relative p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <?php if (($unreadNotifications ?? 0) > 0): ?>
                                <span class="absolute top-0 right-0 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center"><?= $unreadNotifications ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-4 pt-4 space-y-2">
                <?php if ($success = \App\Core\Session::getFlash('success')): ?>
                    <div class="bg-green-100 dark:bg-green-900/50 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-200 px-4 py-3 rounded-lg flex items-center justify-between">
                        <span><?= e($success) ?></span>
                        <button onclick="this.parentElement.remove()" class="text-green-500">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if ($error = \App\Core\Session::getFlash('error')): ?>
                    <div class="bg-red-100 dark:bg-red-900/50 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-200 px-4 py-3 rounded-lg flex items-center justify-between">
                        <span><?= e($error) ?></span>
                        <button onclick="this.parentElement.remove()" class="text-red-500">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if ($info = \App\Core\Session::getFlash('info')): ?>
                    <div class="bg-blue-100 dark:bg-blue-900/50 border border-blue-400 dark:border-blue-700 text-blue-700 dark:text-blue-200 px-4 py-3 rounded-lg flex items-center justify-between">
                        <span><?= e($info) ?></span>
                        <button onclick="this.parentElement.remove()" class="text-blue-500">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if ($warning = \App\Core\Session::getFlash('warning')): ?>
                    <div class="bg-yellow-100 dark:bg-yellow-900/50 border border-yellow-400 dark:border-yellow-700 text-yellow-700 dark:text-yellow-200 px-4 py-3 rounded-lg flex items-center justify-between">
                        <span><?= e($warning) ?></span>
                        <button onclick="this.parentElement.remove()" class="text-yellow-500">&times;</button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Page Content -->
            <main class="flex-1 p-4">
                <?= $content ?? '' ?>
            </main>

            <!-- Footer -->
            <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 py-3 px-4">
                <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                    &copy; <?= date('Y') ?> <?= e(config('APP_NAME')) ?>. All rights reserved.
                </p>
            </footer>
        </div>
    </div>

    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>