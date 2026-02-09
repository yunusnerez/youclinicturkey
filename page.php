<?php
require_once 'functions.php';
$data = get_data();
$settings = $data['settings'] ?? [];

$page_slug = $_GET['id'] ?? null;
if (!$page_slug || !isset($data['pages'][$page_slug])) {
    // 404 or redirect
    header("HTTP/1.0 404 Not Found");
    echo "Page not found.";
    exit;
}

$page = $data['pages'][$page_slug];
$page_title = $page['title'];
$sections = $page['sections'] ?? [];

// Sort sections by order
usort($sections, function($a, $b) {
    return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
});

// Styles
$logo_type = $settings['logo_type'] ?? 'text';
$logo_text = $settings['logo_text'] ?? 'YouClinic';
$logo_image = $settings['logo_image'] ?? '';
$site_title = $settings['title'] ?? 'YouClinic';
$whatsapp = $settings['whatsapp'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title . ' - ' . $site_title); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '<?php echo $settings['primary_color'] ?? '#2563EB'; ?>',
                        secondary: '<?php echo $settings['secondary_color'] ?? '#1E40AF'; ?>',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="index.php" class="flex items-center gap-2 font-bold text-2xl text-primary">
                        <?php if($logo_type === 'image' && !empty($logo_image)): ?>
                            <img src="<?php echo $logo_image; ?>" alt="<?php echo htmlspecialchars($logo_text); ?>" class="h-10 w-auto">
                        <?php else: ?>
                            <i class="fas fa-heartbeat"></i>
                            <span><?php echo htmlspecialchars($logo_text); ?></span>
                        <?php endif; ?>
                    </a>
                </div>
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <?php 
                    $header_links = $settings['header_links'] ?? [];
                    if (empty($header_links)) {
                         // Fallback logic for header links is mostly primarily for index.php anchor jumps.
                         // For pages, we still show the same menu, but anchor links might not work if they are #ids.
                         // Ideally, we should fix the links to be absolute /#id if we are on a different page.
                         // For now, let's just render them as configured.
                    }
                    foreach($header_links as $link): 
                        $url = $link['url'];
                        // If url starts with #, prepend index.php
                        if(strpos($url, '#') === 0) {
                            $url = 'index.php' . $url;
                        }
                    ?>
                        <a href="<?php echo htmlspecialchars($url); ?>" class="text-gray-600 hover:text-primary font-medium transition"><?php echo htmlspecialchars($link['text']); ?></a>
                    <?php endforeach; ?>
                </div>
                
                <!-- Mobile menu button (Hamburger) - Simplified for this view, or we can copy full logic -->
                <div class="md:hidden flex items-center">
                    <button class="text-gray-600 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <?php include 'components/render.php'; ?>

    <!-- Sticky WhatsApp -->
    <?php if(!empty($whatsapp)): ?>
    <a href="https://wa.me/<?php echo $whatsapp; ?>" class="fixed bottom-6 right-6 bg-green-500 text-white p-4 rounded-full shadow-lg hover:bg-green-600 transition z-50 flex items-center justify-center w-16 h-16">
        <i class="fab fa-whatsapp text-3xl"></i>
    </a>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center md:text-left">
                <!-- Brand -->
                <div>
                    <h3 class="text-2xl font-bold mb-4">
                        <?php if($logo_type === 'image' && !empty($logo_image)): ?>
                            <img src="<?php echo $logo_image; ?>" alt="<?php echo htmlspecialchars($logo_text); ?>" class="h-8 w-auto inline-block bg-white rounded p-1">
                        <?php else: ?>
                            <?php echo htmlspecialchars($logo_text); ?>
                        <?php endif; ?>
                    </h3>
                    <p class="text-gray-400"><?php echo htmlspecialchars($site_title); ?></p>
                </div>

                 <!-- Dynamic Columns -->
                <?php 
                $footer_cols = $settings['footer']['columns'] ?? [];
                if (empty($footer_cols)) {
                    // Fallback
                    echo '<div><h4 class="text-lg font-semibold mb-4">Contact</h4><p class="text-gray-400 mb-2">'. nl2br(htmlspecialchars($settings['footer']['col3_text'] ?? 'info@youclinic.org')) . '</p></div>';
                } else {
                    foreach($footer_cols as $col): 
                ?>
                <div>
                    <h4 class="text-lg font-semibold mb-4"><?php echo htmlspecialchars($col['title']); ?></h4>
                    <?php if(($col['type'] ?? 'text') === 'text'): ?>
                        <p class="text-gray-400"><?php echo nl2br(htmlspecialchars(is_string($col['content']) ? $col['content'] : '')); ?></p>
                    <?php elseif(($col['type'] ?? 'text') === 'links' && is_array($col['content'] ?? null)): ?>
                        <ul class="space-y-2 text-gray-400">
                            <?php foreach(($col['content'] ?? []) as $link): 
                                $url = $link['url'];
                                if(strpos($url, '#') === 0) $url = 'index.php' . $url;
                            ?>
                            <li><a href="<?php echo htmlspecialchars($url); ?>" class="hover:text-white"><?php echo htmlspecialchars($link['text']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <?php endforeach; } ?>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400 text-sm">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_title); ?>. <?php echo htmlspecialchars($settings['footer']['copyright'] ?? 'All rights reserved.'); ?>
            </div>
        </div>
    </footer>

</body>
</html>
