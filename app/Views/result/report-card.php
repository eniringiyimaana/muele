<?php
$this->extends('app');
?>
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6 no-print">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">Report Card</h2>
        <button onclick="window.print()" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">Print</button>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-8">
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Report Card</h3>
            <p class="text-gray-500 dark:text-gray-400">Student ID: <?= e($studentId ?? 0) ?></p>
        </div>
        <p class="text-center text-gray-500 dark:text-gray-400">Detailed report card generation is under development.</p>
    </div>
</div>
