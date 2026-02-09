<?php
require_once '../functions.php';
check_auth();

$messagesFile = '../data/messages.json';
$messages = [];
if (file_exists($messagesFile)) {
    $messages = json_decode(file_get_contents($messagesFile), true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md hidden md:block">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-blue-600">Admin</h2>
        </div>
        <nav class="mt-4">
            <a href="/admin/index.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-th-large mr-2"></i> Dashboard
            </a>
            <a href="/admin/pages.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-file-alt mr-2"></i> Pages
            </a>
            <a href="/admin/messages.php" class="block py-2.5 px-4 bg-blue-50 text-blue-700 font-semibold border-r-4 border-blue-700">
                <i class="fas fa-envelope mr-2"></i> Messages
            </a>
            <a href="/admin/settings.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-cog mr-2"></i> Settings
            </a>
            <a href="/" target="_blank" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-external-link-alt mr-2"></i> View Site
            </a>
            <a href="/admin/logout.php" class="block py-2.5 px-4 text-red-600 hover:bg-red-50">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Messages</h1>
            
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <?php if (empty($messages)): ?>
                    <div class="p-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                        <p>No messages received yet.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-4 text-sm font-semibold text-gray-600">Date</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Name</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Contact</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Message</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($messages as $msg): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4 text-sm text-gray-500 whitespace-nowrap">
                                        <?php echo htmlspecialchars($msg['timestamp']); ?>
                                    </td>
                                    <td class="p-4 font-medium text-gray-900">
                                        <?php echo htmlspecialchars($msg['name']); ?>
                                    </td>
                                    <td class="p-4 text-sm">
                                        <div class="text-gray-900"><?php echo htmlspecialchars($msg['email']); ?></div>
                                        <div class="text-gray-500 text-xs"><?php echo htmlspecialchars($msg['phone']); ?></div>
                                    </td>
                                    <td class="p-4 text-sm text-gray-700 max-w-md break-words">
                                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
