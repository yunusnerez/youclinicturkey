<?php
require_once '../functions.php';
check_auth();
$data = get_data();
$sections = get_sorted_sections($data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <style>
        .sortable-ghost { opacity: 0.4; background: #eee; }
        .drag-handle { cursor: grab; }
        .drag-handle:active { cursor: grabbing; }
    </style>
</head>
<body class="bg-gray-100 flex min-h-screen">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md hidden md:block">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-blue-600">Admin</h2>
        </div>
        <nav class="mt-4">
            <a href="/admin/index.php" class="block py-2.5 px-4 bg-blue-50 text-blue-700 font-semibold border-r-4 border-blue-700">
                <i class="fas fa-th-large mr-2"></i> Dashboard
            </a>
            <a href="/admin/pages.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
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

    <?php
    // Determine context (Home or Custom Page)
    $page_slug = $_GET['page'] ?? null;
    $sections = [];
    $page_title_text = "Home Page";

    if ($page_slug && isset($data['pages'][$page_slug])) {
        $page_data = $data['pages'][$page_slug];
        $sections = $page_data['sections'] ?? [];
        // Sort sections manually if get_sorted_sections doesn't support generic arrays (it usually expects the whole data and specific keys). 
        // As per functions.php likely logic, let's just sort by order here.
        usort($sections, function($a, $b) {
            return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
        });
        $page_title_text = $page_data['title'];
    } else {
        $sections = get_sorted_sections($data);
    }
    
    // Helper to append page param
    $page_param = $page_slug ? "&page=" . urlencode($page_slug) : "";
    ?>
    <!-- Main Content -->
    <main class="flex-1 p-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Page Sections</h1>
                <p class="text-gray-500">Managing: <span class="font-bold text-blue-600"><?php echo htmlspecialchars($page_title_text); ?></span></p>
            </div>
            <div class="space-x-2">
                <a href="/admin/edit.php?new=true&type=content<?php echo $page_param; ?>" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-file-alt mr-2"></i> Add Content
                </a>
                <a href="/admin/edit.php?new=true&type=cta<?php echo $page_param; ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-mouse-pointer mr-2"></i> Add Button
                </a>
                <a href="/admin/edit.php?new=true<?php echo $page_param; ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus mr-2"></i> Add Section
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600 w-10"></th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Type</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Title / Preview</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="sortable-list" class="divide-y divide-gray-100">
                    <?php if(empty($sections)): ?>
                        <tr><td colspan="4" class="text-center py-8 text-gray-400">No sections found. Add one above!</td></tr>
                    <?php endif; ?>
                    <?php foreach($sections as $section): ?>
                    <tr class="hover:bg-gray-50 transition bg-white" data-id="<?php echo $section['id']; ?>">
                        <td class="px-6 py-4 text-gray-400 drag-handle cursor-grab active:cursor-grabbing text-xl font-bold" title="Drag to reorder">
                            <span class="mr-2">☰</span> <i class="fas fa-grip-vertical text-xs hidden"></i>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 uppercase">
                                <?php echo $section['type']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-800 font-medium">
                            <?php 
                                $title = $section['data']['title'] ?? '';
                                if(empty($title) && isset($section['data']['text'])) $title = $section['data']['text']; 
                                echo htmlspecialchars(mb_strimwidth($title, 0, 50, "...")); 
                            ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="/admin/edit.php?id=<?php echo $section['id'] . $page_param; ?>" class="inline-flex items-center text-blue-600 hover:text-blue-800 mx-2 font-bold">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <a href="api/delete.php?id=<?php echo $section['id'] . $page_param; ?>" onclick="return confirm('Are you sure you want to delete this section?')" class="inline-flex items-center text-red-500 hover:text-red-700 font-bold">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-sm text-gray-500"><i class="fas fa-info-circle mr-1"></i> Drag and drop rows to reorder sections.</p>
    </main>

    <script>
        const el = document.getElementById('sortable-list');
        Sortable.create(el, {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'sortable-ghost',
            onEnd: function (evt) {
                // Get new order
                const rows = el.querySelectorAll('tr');
                const order = Array.from(rows).map(row => row.getAttribute('data-id'));
                
                // Save to server
                const pageSlug = '<?php echo $page_slug ?? ''; ?>';
                fetch('/admin/api/reorder.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ order: order, page: pageSlug })
                }).then(res => res.json())
                .then(data => {
                    if(!data.success) alert('Error saving order');
                });
            }
        });
    </script>
</body>
</html>
