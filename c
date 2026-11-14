<?php
$this->extends('app');
$module = $module ?? 'item';
$items = $items ?? [];
$fields = $fields ?? [];
$createRoute = $createRoute ?? '/' . $module . '/create';
$showRoute = $showRoute ?? '/' . $module;
$editRoute = $editRoute ?? '/' . $module;
$deleteRoute = $deleteRoute ?? '/' . $module;
$title = $title ?? ucfirst($module);
$stats = $stats ?? [];
?>
<div class="px-4 sm:px-6 lg:px-8 py-6">
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= e($title) ?></h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage and view all <?= e(strtolower($title)) ?></p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="<?= url($createRoute) ?>" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create New
            </a>
        </div>
    </div>
    <?php if (!empty($stats)): ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
        <?php foreach ($stats as $label => $value): ?>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400"><?= e(ucwords(str_replace('_', ' ', $label))) ?></p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1"><?= e((string)$value) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php $flash = \App\Core\Session::getFlash('success'); if ($flash): ?>
    <div class="mb-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg p-4 text-sm text-green-700 dark:text-green-300"><?= e($flash) ?></div>
    <?php endif; ?>
    <?php $flashErr = \App\Core\Session::getFlash('error'); if ($flashErr): ?>
    <div class="mb-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg p-4 text-sm text-red-700 dark:text-red-300"><?= e($flashErr) ?></div>
    <?php endif; ?>
    <?php $flashInfo = \App\Core\Session::getFlash('info'); if ($flashInfo): ?>
    <div class="mb-4 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg p-4 text-sm text-blue-700 dark:text-blue-300"><?= e($flashInfo) ?></div>
    <?php endif; ?>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <?php foreach ($fields as $field => $label): ?>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= e($label) ?></th>
                        <?php endforeach; ?>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if (empty($items)): ?>
                    <tr><td colspan="<?= count($fields) + 1 ?>" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">No records found. Click "Create New" to add one.</td></tr>
                    <?php else: foreach ($items as $item): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <?php foreach ($fields as $field => $label): ?>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">
                            <?php
                            $val = $item[$field] ?? '';
                            if ($field === 'status') {
                                $colors = ['active' => 'bg-green-100 text-green-800', 'inactive' => 'bg-gray-100 text-gray-800', 'draft' => 'bg-yellow-100 text-yellow-800', 'published' => 'bg-green-100 text-green-800', 'unpaid' => 'bg-red-100 text-red-800', 'paid' => 'bg-green-100 text-green-800', 'suspended' => 'bg-red-100 text-red-800', 'available' => 'bg-green-100 text-green-800'];
                                $color = $colors[$val] ?? 'bg-gray-100 text-gray-800';
                                echo '<span class="px-2 py-1 text-xs rounded-full ' . e($color) . '">' . e(ucfirst($val)) . '</span>';
                            } elseif (strlen((string)$val) > 60) {
                                echo e(substr((string)$val, 0, 60) . '...');
                            } else {
                                echo e((string)$val);
                            }
                            ?>
                        </td>
                        <?php endforeach; ?>
                        <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                            <a href="<?= url($showRoute . '/' . ($item['id'] ?? 0)) ?>" class="text-primary-600 dark:text-primary-400 hover:text-primary-900 mr-3">View</a>
                            <a href="<?= url($editRoute . '/' . ($item['id'] ?? 0) . '/edit') ?>" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 mr-3">Edit</a>
                            <form method="POST" action="<?= url($deleteRoute . '/' . ($item['id'] ?? 0)) ?>" class="inline" onsubmit="return confirm('Delete this record?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>