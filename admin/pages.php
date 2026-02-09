<?php
require_once '../functions.php';
check_auth();

$data = get_data();
$pages = $data['pages'] ?? [];
$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_page'])) {
        $title = trim($_POST['title']);
        $slug = trim($_POST['slug']);
        
        // Simple slugify
        $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $slug));
        
        if (empty($title) || empty($slug)) {
            $error = "Title and Slug are required.";
        } elseif (isset($pages[$slug])) {
            $error = "Page with this slug already exists.";
        } else {
            $pages[$slug] = [
                'title' => $title,
                'sections' => [] // Empty sections initially
            ];
            $data['pages'] = $pages;
            if (save_data($data)) {
                $success = "Page created successfully!";
            }
        }
    } elseif (isset($_POST['delete_page'])) {
        $slug = $_POST['slug'];
        if (isset($pages[$slug])) {
            unset($pages[$slug]);
            $data['pages'] = $pages;
            save_data($data);
            $success = "Page deleted.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pages Manager - Admin</title>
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
            <a href="/admin/pages.php" class="block py-2.5 px-4 bg-blue-50 text-blue-700 font-semibold border-r-4 border-blue-700">
                <i class="fas fa-file-alt mr-2"></i> Pages
            </a>
            <a href="/admin/messages.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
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
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Pages Manager</h1>
            
            <?php if($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Create New -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h2 class="text-lg font-bold mb-4">Create New Page</h2>
                <form method="POST" class="flex gap-4">
                    <input type="text" id="pageTitle" name="title" placeholder="Page Title (e.g. Privacy Policy)" class="flex-1 border p-2 rounded" required>
                    <input type="text" id="pageSlug" name="slug" placeholder="Slug (e.g. privacy-policy)" class="flex-1 border p-2 rounded" required>
                    <button type="submit" name="create_page" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Create</button>
                </form>
            </div>
            <script>
                document.getElementById('pageTitle').addEventListener('input', function() {
                    const title = this.value;
                    const slug = title.toLowerCase()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                    document.getElementById('pageSlug').value = slug;
                });
            </script>

            <!-- List -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-sm">
                        <tr>
                            <th class="py-3 px-6">Title</th>
                            <th class="py-3 px-6">Slug/URL</th>
                            <th class="py-3 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <!-- Home (Hardcoded) -->
                        <tr class="hover:bg-gray-50">
                            <td class="py-4 px-6 font-medium">Home Page</td>
                            <td class="py-4 px-6"><span class="bg-gray-100 text-gray-600 py-1 px-2 rounded text-xs">/</span></td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="/admin/index.php" class="text-blue-600 font-bold hover:underline">Edit Content</a>
                                <a href="/" target="_blank" class="text-gray-400 hover:text-gray-600"><i class="fas fa-external-link-alt"></i></a>
                            </td>
                        </tr>

                        <?php foreach($pages as $slug => $page): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-4 px-6 font-medium"><?php echo htmlspecialchars($page['title']); ?></td>
                            <td class="py-4 px-6"><span class="bg-gray-100 text-gray-600 py-1 px-2 rounded text-xs">/page.php?id=<?php echo $slug; ?></span></td>
                            <td class="py-4 px-6 text-right flex justify-end items-center gap-3">
                                <a href="/admin/index.php?page=<?php echo $slug; ?>" class="text-blue-600 font-bold hover:underline">Edit Content</a>
                                <a href="/page.php?id=<?php echo $slug; ?>" target="_blank" class="text-gray-400 hover:text-gray-600"><i class="fas fa-external-link-alt"></i></a>
                                <form method="POST" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="slug" value="<?php echo $slug; ?>">
                                    <button type="submit" name="delete_page" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($pages)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-gray-500">No custom pages created yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
