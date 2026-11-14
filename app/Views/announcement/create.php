<?php
$this->extends('app');
?>
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">Create Announcement</h2>
        <a href="<?= url('announcements') ?>" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">&larr; Back</a>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-primary-300 dark:text-primary-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Create Announcement</h3>
        <p class="text-gray-500 dark:text-gray-400 mb-4">This form is under development. The full CRUD interface will be available in the next iteration.</p>
        <a href="<?= url('announcements') ?>" class="inline-block px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">Back to List</a>
    </div>
</div>
