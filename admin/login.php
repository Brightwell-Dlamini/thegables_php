<?php
require_once __DIR__ . '/_bootstrap.php';

// Already logged in? Go to dashboard.
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . '/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare("
            SELECT id, username, password_hash, full_name, role, is_active
            FROM admin_users
            WHERE username = ?
            LIMIT 1
        ");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            $error = 'Invalid username or password.';
        } elseif ((int)$user['is_active'] !== 1) {
            $error = 'This account has been disabled.';
        } elseif (!password_verify($password, $user['password_hash'])) {
            $error = 'Invalid username or password.';
        } else {
            // Success
            session_regenerate_id(true);
            $_SESSION['admin_id']       = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_name']     = $user['full_name'] ?: $user['username'];
            $_SESSION['admin_role']     = $user['role'];
            $_SESSION['last_activity']  = time();

            // Update last_login
            $stmt = $conn->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
            $stmt->bind_param('i', $user['id']);
            $stmt->execute();
            $stmt->close();

            header('Location: ' . ADMIN_URL . '/dashboard.php');
            exit;
        }
    }
}

// Detect timeout message
$timeout = isset($_GET['timeout']);
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — The Gables</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Roboto', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="h-full bg-gradient-to-br from-green-50 via-white to-emerald-50 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo / brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-green-700 to-emerald-600 shadow-lg mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">The Gables</h1>
            <p class="text-sm text-gray-500 mt-1">Admin Dashboard</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Sign in</h2>

            <?php if ($timeout): ?>
                <div class="mb-4 px-4 py-3 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-sm">
                    You were logged out due to inactivity.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                    <input type="text" id="username" name="username" required autofocus autocomplete="username"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                  focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                           value="<?= e($_POST['username'] ?? '') ?>">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                  focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                </div>

                <button type="submit"
                        class="w-full px-4 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800 hover:to-emerald-700
                               text-white font-semibold rounded-lg text-sm shadow-sm hover:shadow-md
                               focus:ring-4 focus:ring-green-300/50 outline-none transition-all">
                    Sign in
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            &copy; <?= date('Y') ?> The Gables Shopping Centre
        </p>
    </div>

</body>
</html>