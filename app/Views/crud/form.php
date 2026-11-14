<?php
$this->extends('app');
$module = $module ?? 'item';
$fields = $fields ?? [];
$item = $item ?? [];
$title = $title ?? 'Form';
$action = $action ?? '/' . $module;
$method = $method ?? 'POST';
?>
<div class="px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= e($title) ?></h1>
        <a href="<?= url($module) ?>" class="mt-1 inline-block text-sm text-primary-600 dark:text-primary-400 hover:underline">&larr; Back to list</a>
    </div>

    <?php $flashErr = \App\Core\Session::getFlash('error'); if ($flashErr): ?>
    <div class="mb-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg p-4 text-sm text-red-700 dark:text-red-300"><?= e($flashErr) ?></div>
    <?php endif; ?>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
        <form method="POST" action="<?= url($action) ?>" enctype="multipart/form-data" class="space-y-5">
            <?= csrf_field() ?>
            <?php if ($method !== 'POST'): ?>
            <input type="hidden" name="_method" value="<?= e($method) ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <?php foreach ($fields as $name => $config):
                    $label = $config['label'] ?? ucfirst(str_replace('_', ' ', $name));
                    $type = $config['type'] ?? 'text';
                    $value = $item[$name] ?? '';
                    $required = $config['required'] ?? false;
                    $options = $config['options'] ?? [];
                ?>
                <div>
                    <label for="<?= e($name) ?>" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?= e($label) ?><?php if ($required): ?> <span class="text-red-500">*</span><?php endif; ?>
                    </label>
                    <?php if ($type === 'textarea'): ?>
                    <textarea id="<?= e($name) ?>" name="<?= e($name) ?>" rows="4"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition"
                        <?= $required ? 'required' : '' ?>><?= e((string)$value) ?></textarea>
                    <?php elseif ($type === 'select'): ?>
                    <select id="<?= e($name) ?>" name="<?= e($name) ?>"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition"
                        <?= $required ? 'required' : '' ?>>
                        <option value="">-- Select --</option>
                        <?php foreach ($options as $optVal => $optLabel): ?>
                        <option value="<?= e((string)$optVal) ?>" <?= (string)$value === (string)$optVal ? 'selected' : '' ?>><?= e($optLabel) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php elseif ($type === 'checkbox'): ?>
                    <label class="flex items-center mt-2">
                        <input type="checkbox" id="<?= e($name) ?>" name="<?= e($name) ?>" value="1"
                            class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                            <?= $value ? 'checked' : '' ?>>
                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Yes</span>
                    </label>
                    <?php else: ?>
                    <input type="<?= e($type) ?>" id="<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e((string)$value) ?>"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition"
                        <?= $required ? 'required' : '' ?>>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                <a href="<?= url($module) ?>" class="mr-3 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>