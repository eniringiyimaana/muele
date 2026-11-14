<?php
/** @var array<int,array<string,mixed>> $items */
$this->extends('app');
$items = $items ?? [];
$stats = $stats ?? [];
?>

<!-- Page Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white"><?= e('Announcements') ?></h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage Announcements</p>
    </div>
    <div class="flex items-center space-x-2">
        <?php if (!empty($stats)): ?>
            <div class="bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 px-4 py-2 rounded-lg text-sm font-medium">
                Total: <?= count($items) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Content -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700/50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">#</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Details</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            No records found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-300"><?= e($item['id'] ?? '') ?></td>
                            <td class="px-5 py-3 text-sm text-gray-800 dark:text-white">
                                <?= e($item['name'] ?? $item['title'] ?? $item['first_name'] ?? $item['admission_number'] ?? $item['invoice_number'] ?? 'N/A') ?>
                            </td>
                            <td class="px-5 py-3">
                                <?php if (isset($item['status'])): ?>
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?= $item['status'] === 'active' || $item['status'] === 'available' || $item['status'] === 'published' || $item['status'] === 'paid' || $item['status'] === 'present' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' ?>">
                                        <?= e(ucfirst(str_replace('_', ' ', $item['status']))) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-500 dark:text-gray-400"><?= format_date($item['created_at'] ?? null) ?></td>
                            <td class="px-5 py-3 text-right">
                                <a href="<?= url('announcement/' . ($item['id'] ?? '')) ?>" class="text-primary-600 dark:text-primary-400 hover:underline text-sm">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
