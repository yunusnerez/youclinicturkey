<?php
require_once 'functions.php';
$data = get_data();
$settings = $data['settings'] ?? [];
$sections = get_sorted_sections($data);

// Defaults
$site_title = $settings['title'] ?? 'YouClinic';
$logo_type = $settings['logo_type'] ?? 'text';
$logo_text = $settings['logo_text'] ?? 'YouClinic';
$logo_image = $settings['logo_image'] ?? '';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_title); ?></title>
    
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TQ54J5WB');</script>
<!-- End Google Tag Manager -->

    <?php if(!empty($settings['favicon'])): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($settings['favicon']); ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1097451335286095');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1097451335286095&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
</head>
<body class="text-gray-800 antialiased">
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TQ54J5WB"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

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

    <!-- Header -->
    <header class="fixed w-full z-50 bg-white/90 backdrop-blur-sm shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <a href="#" class="flex items-center gap-2 font-bold text-2xl text-primary">
                        <?php if($logo_type === 'image' && !empty($logo_image)): ?>
                            <img src="<?php echo $logo_image; ?>" alt="<?php echo htmlspecialchars($logo_text); ?>" class="h-10 w-auto">
                        <?php endif; ?>
                        
                        <?php if($logo_type === 'text' || !empty($logo_text)): ?>
                            <span><?php echo htmlspecialchars($logo_text); ?></span>
                        <?php endif; ?>
                    </a>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <?php 
                    $header_links = $settings['header_links'] ?? [];
                    // Fallback if not set: Generate from sections (migration/backward compatibility)
                    if (!isset($settings['header_links'])) {
                        foreach($sections as $section) {
                            if($section['type'] !== 'hero' && isset($section['data']['title'])) {
                                $header_links[] = ['text' => $section['data']['title'], 'url' => '#' . $section['id']];
                            }
                        }
                    }
                    
                    foreach($header_links as $link): 
                    ?>
                        <a href="<?php echo htmlspecialchars($link['url']); ?>" class="text-gray-600 hover:text-primary font-medium transition">
                            <?php echo htmlspecialchars($link['text']); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <div class="hidden md:flex items-center">
                   <?php 
                   $cta_text = $settings['header_cta_text'] ?? 'Get Started';
                   $cta_link = $settings['header_cta_link'] ?? '#contact';
                   if (!empty($cta_text)):
                   ?>
                   <a href="<?php echo htmlspecialchars($cta_link); ?>" class="bg-primary text-white px-5 py-2 rounded-lg font-medium hover:opacity-90 transition">
                       <?php echo htmlspecialchars($cta_text); ?>
                   </a>
                   <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-20">
        <?php foreach($sections as $section): ?>
            <?php 
            $component_path = "components/{$section['type']}.php";
            if (file_exists($component_path)) {
                include $component_path;
            } else {
                echo "<div class='py-10 text-center text-red-500'>Component {$section['type']} not found</div>";
            }
            ?>
        <?php endforeach; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center md:text-left">
                <!-- Brand / Logo Column (Always First) -->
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
                
                // Fallback for unset settings (standard view)
                if (!isset($settings['footer']['columns'])) {
                    // Col 1 (About)
                    echo '<div><h4 class="text-lg font-semibold mb-4">About</h4><p class="text-gray-400">'. nl2br(htmlspecialchars($settings['footer']['col1_text'] ?? 'Your health journey starts here.')) . '</p></div>';
                    // Col 2 (Links)
                    echo '<div><h4 class="text-lg font-semibold mb-4">Quick Links</h4><ul class="space-y-2 text-gray-400">';
                    $f_links = $settings['header_links'] ?? [];
                     if (!isset($settings['header_links'])) {
                        foreach($sections as $section) {
                            if($section['type'] !== 'hero' && isset($section['data']['title'])) {
                                $f_links[] = ['text' => $section['data']['title'], 'url' => '#' . $section['id']];
                            }
                        }
                    }
                    foreach(array_slice($f_links, 0, 5) as $link) {
                        echo '<li><a href="'.htmlspecialchars($link['url']).'" class="hover:text-white">'.htmlspecialchars($link['text']).'</a></li>';
                    }
                    echo '</ul></div>';
                    // Col 3 (Contact)
                    echo '<div><h4 class="text-lg font-semibold mb-4">Contact</h4><p class="text-gray-400 mb-2">'. nl2br(htmlspecialchars($settings['footer']['col3_text'] ?? 'info@youclinic.org')) . '</p></div>';
                } else {
                    // Render Dynamic Columns
                    foreach($footer_cols as $col): 
                ?>
                <div>
                    <h4 class="text-lg font-semibold mb-4"><?php echo htmlspecialchars($col['title']); ?></h4>
                    <?php if(($col['type'] ?? 'text') === 'text'): ?>
                        <p class="text-gray-400"><?php echo nl2br(htmlspecialchars(is_string($col['content']) ? $col['content'] : '')); ?></p>
                        
                        <?php if($col['title'] === 'Address:'): ?>
                            <div class="mt-6">
                                <h4 class="text-lg font-semibold mb-4">Social Media</h4>
                                <div class="flex gap-4 justify-center md:justify-start">
                                    <?php if(!empty($settings['social_instagram'])): ?>
                                    <a href="<?php echo htmlspecialchars($settings['social_instagram']); ?>" target="_blank" class="text-gray-400 hover:text-pink-500 transition text-2xl">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($settings['social_facebook'])): ?>
                                    <a href="<?php echo htmlspecialchars($settings['social_facebook']); ?>" target="_blank" class="text-gray-400 hover:text-blue-600 transition text-2xl">
                                        <i class="fab fa-facebook"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($settings['social_youtube'])): ?>
                                    <a href="<?php echo htmlspecialchars($settings['social_youtube']); ?>" target="_blank" class="text-gray-400 hover:text-red-600 transition text-2xl">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php elseif(($col['type'] ?? 'text') === 'links' && is_array($col['content'] ?? null)): ?>
                        <ul class="space-y-2 text-gray-400">
                            <?php foreach(($col['content'] ?? []) as $link): ?>
                            <li><a href="<?php echo htmlspecialchars($link['url']); ?>" class="hover:text-white"><?php echo htmlspecialchars($link['text']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <?php 
                    endforeach; 
                }
                ?>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400 text-sm">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_title); ?>. <?php echo htmlspecialchars($settings['footer']['copyright'] ?? 'All rights reserved.'); ?>
            </div>
        </div>
    </footer>

    <!-- Sticky Elements -->
    <?php if(!empty($settings['whatsapp'])): ?>
    <a href="https://wa.me/<?php echo $settings['whatsapp']; ?>" target="_blank" class="fixed bottom-24 md:bottom-6 right-6 bg-green-500 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-3xl hover:bg-green-600 hover:scale-110 transition z-50">
        <i class="fab fa-whatsapp"></i>
    </a>
    <?php endif; ?>

    <!-- Sticky Mobile CTA -->
    <div class="md:hidden fixed bottom-0 w-full bg-white border-t p-4 z-40 flex justify-between items-center shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
        <div>
            <p class="text-xs text-gray-500">Need help?</p>
            <p class="font-bold text-blue-900">Free Consultation</p>
        </div>
        <a href="<?php echo $settings['header_cta_link'] ?? '#contact_1'; ?>" class="bg-blue-600 text-white px-6 py-2 rounded-full font-bold text-sm">Start Now</a>
    </div>

    <!-- Load Modal Component -->
    <?php include 'components/modal_contact.php'; ?>

    <script>
        // Use event delegation on the document to handle all clicks
        document.addEventListener('click', function(e) {
            // Find the closest anchor tag
            const link = e.target.closest('a');
            
            // If a link was clicked and it has a hash
            if (link && link.hash) {
                // Check if it points to contact (e.g. #contact, #contact_1)
                if (link.hash.startsWith('#contact')) {
                    // Only prevent default if the modal function exists
                    if (typeof openContactModal === 'function') {
                        e.preventDefault();
                        openContactModal();
                    }
                }
            }
        });

        // Create a function to handle hash checks
        function checkHashForModal() {
            if (window.location.hash && window.location.hash.startsWith('#contact')) {
                 // Small delay to ensure modal is ready
                setTimeout(function() {
                    if (typeof openContactModal === 'function') {
                        openContactModal();
                    }
                }, 100);
            }
        }

        // Open modal if page loads with #contact hash
        document.addEventListener('DOMContentLoaded', checkHashForModal);
        
        // Open modal if hash changes (e.g. back button or manual URL change)
        window.addEventListener('hashchange', checkHashForModal);
    </script>
</body>
</html>
