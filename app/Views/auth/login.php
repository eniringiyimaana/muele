<?php
/** @var string $title */
/** @var array<string,string> $errors */
/** @var array<string,mixed> $old */
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Login') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { primary: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81',950:'#1e1b4b' } } } }
        }
    </script>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="h-full bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
    <div class="min-h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Logo & Title -->
            <div class="text-center">
                <div class="mx-auto h-16 w-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-white"><?= e(config('APP_NAME')) ?></h2>
                <p class="mt-2 text-sm text-primary-200">E-Learning Management System</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8">
                <?php if ($success = \App\Core\Session::getFlash('success')): ?>
                    <div class="mb-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-200 px-4 py-3 rounded-lg text-sm">
                        <?= e($success) ?>
                    </div>
                <?php endif; ?>
                <?php if ($error = \App\Core\Session::getFlash('error')): ?>
                    <div class="mb-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-200 px-4 py-3 rounded-lg text-sm">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>
                <?php if ($info = \App\Core\Session::getFlash('info')): ?>
                    <div class="mb-4 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 text-blue-700 dark:text-blue-200 px-4 py-3 rounded-lg text-sm break-all">
                        <?= e($info) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= url('auth/login') ?>" method="POST" class="space-y-5">
                    <?= csrf_field() ?>
                    <div>
                        <label for="identifier" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email or Username</label>
                        <input type="text" id="identifier" name="identifier" value="<?= e($old['identifier'] ?? '') ?>" required autofocus
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition"
                            placeholder="Enter your email or username">
                        <?php if (isset($errors['identifier'])): ?>
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?= e($errors['identifier']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition"
                            placeholder="Enter your password">
                        <?php if (isset($errors['password'])): ?>
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?= e($errors['password']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Remember me</span>
                        </label>
                        <a href="<?= url('auth/forgot-password') ?>" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">Forgot password?</a>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        Sign In
                    </button>
                </form>

                <!-- Demo Credentials -->
                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 text-center mb-2">Demo Accounts (Password: <code class="bg-gray-100 dark:bg-gray-700 px-1 rounded">Admin@123</code>)</p>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <button onclick="document.getElementById('identifier').value='admin@muele.com';document.getElementById('password').value='Admin@123'" class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Super Admin</button>
                        <button onclick="document.getElementById('identifier').value='admin@mueleschool.com';document.getElementById('password').value='Admin@123'" class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">School Admin</button>
                        <button onclick="document.getElementById('identifier').value='teacher@mueleschool.com';document.getElementById('password').value='Admin@123'" class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Teacher</button>
                        <button onclick="document.getElementById('identifier').value='student@mueleschool.com';document.getElementById('password').value='Admin@123'" class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Student</button>
                        <button onclick="document.getElementById('identifier').value='parent@mueleschool.com';document.getElementById('password').value='Admin@123'" class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Parent</button>
                        <button onclick="document.getElementById('identifier').value='accountant@mueleschool.com';document.getElementById('password').value='Admin@123'" class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Accountant</button>
                    </div>
                </div>
            </div>

            <p class="text-center text-sm text-primary-200">&copy; <?= date('Y') ?> <?= e(config('APP_NAME')) ?>. All rights reserved.</p>
        </div>
    </div>
</body>
</html>