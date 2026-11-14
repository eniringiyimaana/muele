<?php
$this->extends('app');
?>
<div class="flex flex-col items-center justify-center py-12">
    <div class="text-6xl font-bold text-red-500">403</div>
    <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mt-4">Access Forbidden</h2>
    <p class="text-gray-500 dark:text-gray-400 mt-2">You do not have permission to access this page.</p>
    <a href="<?= url('dashboard') ?>" class="mt-6 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">Back to Dashboard</a>
</div>