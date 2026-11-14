<?php
$this->extends('app');
$module = $module ?? 'item';
$item = $item ?? [];
$fields = $fields ?? [];
$title = $title ?? 'Details';
$editRoute = $editRoute ?? '/' . $module;
?>
<div class="px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= e($title) ?></h1>
            <a href="<?= url($module) ?>" class="mt-1 inline-block text-sm text-primary-600 dark:text-primary-400 hover:underline">&larr; Back to list</a>
        </div>
        <?php if (!empty($item['id'])): ?>
        <a href="<?= url($editRoute . '/' . $item['id'] . '/edit') ?>" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">Edit</a>
        <?php endif; ?>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Information</h2>
        </div>
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            <?php foreach ($fields as $field => $label): ?>
            <div class="px-6 py-4 flex items-center justify-between">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400"><?= e($label) ?></dt>
                <dd class="text-sm text-gray-900 dark:text-gray-200 ml-4 text-right">
                    <?php $val = $item[$field] ?? ''; if ($field === 'status') { $colors = ['active'=>'bg-green-100 text-green-800','inactive'=>'bg-gray-100 text-gray-800','draft'=>'bg-yellow-100 text-yellow-800','published'=>'bg-green-100 text-green-800','unpaid'=>'bg-red-100 text-red-800','paid'=>'bg-green-100 text-green-800','available'=>'bg-green-100 text-green-800']; $color = $colors[$val] ?? 'bg-gray-100 text-gray-800'; echo '<span class="px-2 py-1 text-xs rounded-full ' . e($color) . '">' . e(ucfirst($val)) . '</span>'; } else { echo e((string)$val ?: '-'); } ?>
                </dd>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>