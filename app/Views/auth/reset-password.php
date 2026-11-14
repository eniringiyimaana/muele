<?php
/** @var string $title */
/** @var string $token */
/** @var array<string,string> $errors */
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Reset Password') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={darkMode:'class',theme:{extend:{colors:{primary:{50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81',950:'#1e1b4b'}}}}}</script>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="h-full bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
    <div class="min-h-full flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white text-center mb-2">Reset Password</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 text-center mb-6">Enter your new password below.</p>
                <?php $errors = $errors ?? []; ?>
                <form action="<?= url('auth/reset-password') ?>" method="POST" class="space-y-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New Password</label>
                        <input type="password" name="password" id="password" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500" placeholder="At least 8 characters">
                        <?php if (isset($errors['password'])): ?><p class="mt-1 text-sm text-red-600"><?= e($errors['password']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500" placeholder="Re-enter password">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>