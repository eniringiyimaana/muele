<?php
/** @var string $role */
/** @var array<string,mixed> $user */
/** @var array<string,mixed> $stats */
/** @var array<int,array<string,mixed>> $announcements */
/** @var array<int,array<string,mixed>> $events */
use App\Core\Auth;

$this->extends('app');
$stats = $stats ?? [];
?>

<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl p-6 mb-6 text-white">
    <h2 class="text-2xl font-bold">Welcome back, <?= e($user['first_name'] ?? 'User') ?>!</h2>
    <p class="text-primary-200 mt-1">Here's what's happening at your school today.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <?php
    $statCards = [];
    
    if ($role === 'super_admin') {
        $statCards = [
            ['label' => 'Total Schools', 'value' => $stats['total_schools'] ?? 0, 'icon' => 'building', 'color' => 'blue'],
            ['label' => 'Active Schools', 'value' => $stats['active_schools'] ?? 0, 'icon' => 'check', 'color' => 'green'],
            ['label' => 'Total Users', 'value' => $stats['total_users'] ?? 0, 'icon' => 'users', 'color' => 'purple'],
            ['label' => 'Total Students', 'value' => $stats['total_students'] ?? 0, 'icon' => 'academic', 'color' => 'orange'],
        ];
    } elseif ($role === 'school_admin') {
        $statCards = [
            ['label' => 'Students', 'value' => $stats['total_students'] ?? 0, 'icon' => 'users', 'color' => 'blue'],
            ['label' => 'Teachers', 'value' => $stats['total_teachers'] ?? 0, 'icon' => 'user-group', 'color' => 'green'],
            ['label' => 'Classes', 'value' => $stats['total_classes'] ?? 0, 'icon' => 'academic', 'color' => 'purple'],
            ['label' => 'Fee Collected', 'value' => money($stats['fee_collected'] ?? 0), 'icon' => 'currency', 'color' => 'orange'],
        ];
    } elseif ($role === 'teacher') {
        $statCards = [
            ['label' => 'My Lessons', 'value' => $stats['total_lessons'] ?? 0, 'icon' => 'document', 'color' => 'blue'],
            ['label' => 'Assignments', 'value' => $stats['total_assignments'] ?? 0, 'icon' => 'clipboard', 'color' => 'green'],
            ['label' => 'Quizzes', 'value' => $stats['total_quizzes'] ?? 0, 'icon' => 'question', 'color' => 'purple'],
            ['label' => 'Pending Grading', 'value' => $stats['pending_submissions'] ?? 0, 'icon' => 'clock', 'color' => 'orange'],
        ];
    } elseif ($role === 'student') {
        $statCards = [
            ['label' => 'Total Assignments', 'value' => $stats['total_assignments'] ?? 0, 'icon' => 'clipboard', 'color' => 'blue'],
            ['label' => 'Pending', 'value' => $stats['pending_assignments'] ?? 0, 'icon' => 'clock', 'color' => 'orange'],
            ['label' => 'Attendance', 'value' => ($stats['attendance_rate'] ?? 0) . '%', 'icon' => 'check', 'color' => 'green'],
            ['label' => 'Avg Score', 'value' => ($stats['average_score'] ?? 0), 'icon' => 'chart', 'color' => 'purple'],
        ];
    } elseif ($role === 'parent') {
        $statCards = [
            ['label' => 'My Children', 'value' => $stats['total_children'] ?? 0, 'icon' => 'users', 'color' => 'blue'],
        ];
    } elseif ($role === 'librarian') {
        $statCards = [
            ['label' => 'Library Items', 'value' => $stats['total_items'] ?? 0, 'icon' => 'library', 'color' => 'blue'],
        ];
    } elseif ($role === 'accountant') {
        $statCards = [
            ['label' => 'Total Collected', 'value' => money($stats['total_collected'] ?? 0), 'icon' => 'currency', 'color' => 'green'],
            ['label' => 'Outstanding', 'value' => money($stats['total_outstanding'] ?? 0), 'icon' => 'exclamation', 'color' => 'red'],
            ['label' => 'Invoices', 'value' => $stats['total_invoices'] ?? 0, 'icon' => 'document', 'color' => 'blue'],
        ];
    } elseif ($role === 'exam_officer') {
        $statCards = [
            ['label' => 'Total Exams', 'value' => $stats['total_exams'] ?? 0, 'icon' => 'document', 'color' => 'blue'],
            ['label' => 'Total Results', 'value' => $stats['total_results'] ?? 0, 'icon' => 'chart', 'color' => 'green'],
        ];
    }
    
    $colorMap = [
        'blue' => 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300',
        'green' => 'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-300',
        'purple' => 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-300',
        'orange' => 'bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300',
        'red' => 'bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-300',
    ];
    ?>
    
    <?php foreach ($statCards as $card): ?>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400"><?= e($card['label']) ?></p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white mt-1"><?= e($card['value']) ?></p>
                </div>
                <div class="h-12 w-12 rounded-xl <?= $colorMap[$card['color']] ?? $colorMap['blue'] ?> flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Announcements -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800 dark:text-white">Recent Announcements</h3>
            <a href="<?= url('announcements') ?>" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">View all</a>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php if (empty($announcements)): ?>
                <div class="p-5 text-center text-gray-500 dark:text-gray-400">No announcements yet.</div>
            <?php else: ?>
                <?php foreach ($announcements as $announcement): ?>
                    <div class="p-5 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <?php if ($announcement['is_pinned']): ?>
                                        <span class="text-yellow-500">📌</span>
                                    <?php endif; ?>
                                    <h4 class="font-medium text-gray-800 dark:text-white"><?= e($announcement['title']) ?></h4>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1"><?= e(truncate(strip_tags($announcement['content']), 120)) ?></p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">By <?= e($announcement['first_name'] . ' ' . $announcement['last_name']) ?> • <?= format_datetime($announcement['published_at']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800 dark:text-white">Upcoming Events</h3>
            <a href="<?= url('calendar') ?>" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">Calendar</a>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php if (empty($events)): ?>
                <div class="p-5 text-center text-gray-500 dark:text-gray-400">No upcoming events.</div>
            <?php else: ?>
                <?php foreach ($events as $event): ?>
                    <div class="p-4 flex items-start gap-3">
                        <div class="flex-shrink-0 h-12 w-12 rounded-lg bg-primary-50 dark:bg-primary-900/30 flex flex-col items-center justify-center">
                            <span class="text-xs text-primary-600 dark:text-primary-300"><?= date('M', strtotime($event['start_date'])) ?></span>
                            <span class="text-lg font-bold text-primary-700 dark:text-primary-200"><?= date('d', strtotime($event['start_date'])) ?></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-800 dark:text-white text-sm"><?= e($event['title']) ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs 
                                    <?= $event['type'] === 'exam' ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300' : '' ?>
                                    <?= $event['type'] === 'holiday' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : '' ?>
                                    <?= $event['type'] === 'event' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300' : '' ?>
                                    <?= $event['type'] === 'break' ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300' : '' ?>
                                "><?= ucfirst(str_replace('_', ' ', $event['type'])) ?></span>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Parent: Children List -->
<?php if ($role === 'parent' && !empty($children)): ?>
<div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
    <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
        <h3 class="font-semibold text-gray-800 dark:text-white">My Children</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700/50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Admission No</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Class</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach ($children as $child): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="px-5 py-3 text-sm text-gray-800 dark:text-white"><?= e($child['first_name'] . ' ' . $child['last_name']) ?></td>
                        <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-300"><?= e($child['admission_number']) ?></td>
                        <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-300"><?= e($child['class_name'] ?? 'N/A') ?></td>
                        <td class="px-5 py-3"><span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300"><?= ucfirst($child['status']) ?></span></td>
                        <td class="px-5 py-3 text-right">
                            <a href="<?= url('results/report-card/' . $child['id']) ?>" class="text-primary-600 dark:text-primary-400 hover:underline text-sm">Report Card</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Super Admin: Recent Schools -->
<?php if ($role === 'super_admin' && !empty($recent_schools)): ?>
<div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
    <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800 dark:text-white">Recent Schools</h3>
        <a href="<?= url('schools') ?>" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">View all</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700/50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">School Name</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Code</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Plan</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach ($recent_schools as $school): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="px-5 py-3 text-sm text-gray-800 dark:text-white"><?= e($school['name']) ?></td>
                        <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-300"><?= e($school['code']) ?></td>
                        <td class="px-5 py-3 text-sm"><span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300"><?= ucfirst($school['subscription_plan']) ?></span></td>
                        <td class="px-5 py-3"><span class="px-2 py-1 text-xs rounded-full <?= $school['status'] === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300' ?>"><?= ucfirst($school['status']) ?></span></td>
                        <td class="px-5 py-3 text-right"><a href="<?= url('schools/' . $school['id']) ?>" class="text-primary-600 dark:text-primary-400 hover:underline text-sm">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>