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
<html lang="en" class="scroll-smooth">
<head>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KVTZSCT3');</script>
<!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title . ' - ' . $site_title); ?></title>
    
    <?php if(!empty($settings['favicon'])): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($settings['favicon']); ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <?php 
    $primary_color = $settings['primary_color'] ?? '#575e72';
    $secondary_color = $settings['secondary_color'] ?? '#5d5d67';
    $bg_color = $settings['bg_color'] ?? '#f8f9ff';
    
    // Resolve all defaults/colors dynamically
    $theme = get_color_scheme_defaults($bg_color, $settings);
    $bg_light_color = $theme['bg_light_color'];
    $text_color = $theme['text_color'];
    $text_muted_color = $theme['text_muted_color'];
    $surface_lowest = $theme['surface_lowest'];
    $surface_low = $theme['surface_low'];
    $surface = $theme['surface'];
    $surface_high = $theme['surface_high'];
    $surface_highest = $theme['surface_highest'];
    $outline = $theme['outline'];
    $outline_variant = $theme['outline_variant'];
    ?>
    <style>
        :root {
            --primary-color: <?php echo htmlspecialchars($primary_color); ?>;
            --secondary-color: <?php echo htmlspecialchars($secondary_color); ?>;
            --bg-color: <?php echo htmlspecialchars($bg_color); ?>;
            --bg-light-color: <?php echo htmlspecialchars($bg_light_color); ?>;
            --text-color: <?php echo htmlspecialchars($text_color); ?>;
            --text-muted-color: <?php echo htmlspecialchars($text_muted_color); ?>;
            --surface-lowest: <?php echo htmlspecialchars($surface_lowest); ?>;
            --surface-low: <?php echo htmlspecialchars($surface_low); ?>;
            --surface: <?php echo htmlspecialchars($surface); ?>;
            --surface-high: <?php echo htmlspecialchars($surface_high); ?>;
            --surface-highest: <?php echo htmlspecialchars($surface_highest); ?>;
            --outline: <?php echo htmlspecialchars($outline); ?>;
            --outline-variant: <?php echo htmlspecialchars($outline_variant); ?>;
        }
        body { 
            font-family: 'Inter', 'Manrope', sans-serif; 
            background-color: var(--bg-color);
            color: var(--text-color);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        /* Dynamic color overrides */
        section.bg-white, div.bg-white, footer.bg-white, .site-bg-white {
            background-color: var(--bg-color) !important;
        }
        section.bg-gray-50, div.bg-gray-50, footer.bg-gray-50, .site-bg-gray {
            background-color: var(--bg-light-color) !important;
        }
        header[class*="bg-white"], header[class*="bg-surface"] {
            background-color: <?php echo hex_to_rgba_style($bg_color, 0.9); ?> !important;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 200, 'GRAD' 0, 'opsz' 24;
        }
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 1.2s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .reveal-on-scroll.active {
            opacity: 1;
            transform: translateY(0);
        }
        .hover-lift {
            transition: transform 0.6s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .hover-lift:hover {
            transform: translateY(-10px);
        }
        .editorial-img-container {
            position: relative;
            overflow: hidden;
        }
        .editorial-img-container::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.03);
            pointer-events: none;
        }
        
        /* Ethereal Mist Styles */
        .liquid-glass {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 40px -10px rgba(87, 94, 114, 0.08);
        }
        .glossy-primary {
            background: linear-gradient(135deg, #bfc6dd 0%, #575e72 100%);
            position: relative;
            overflow: hidden;
        }
        .glossy-primary::after {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: rotate(45deg);
            transition: 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glossy-primary:hover::after {
            left: 100%;
        }
        .liquid-blob {
            position: absolute;
            filter: blur(100px);
            z-index: -1;
            opacity: 0.35;
            border-radius: 50%;
        }
        .soft-shadow {
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.04);
        }
    </style>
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
<body class="text-on-surface bg-background antialiased font-body-md overflow-x-hidden selection:bg-primary/20">
    <!-- Animated Background Blobs -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="liquid-blob bg-surface-container-high w-[700px] h-[700px] -top-40 -left-40 animate-pulse"></div>
        <div class="liquid-blob bg-primary-fixed/40 w-[600px] h-[600px] top-1/2 -right-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="liquid-blob bg-secondary-fixed/30 w-[500px] h-[500px] bottom-0 left-1/4 animate-pulse" style="animation-delay: 4s;"></div>
    </div>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KVTZSCT3"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: 'var(--primary-color)',
                        secondary: 'var(--secondary-color)',
                        background: 'var(--bg-color)',
                        'surface-container-lowest': 'var(--surface-lowest)',
                        'surface-container-low': 'var(--surface-low)',
                        'surface-container': 'var(--surface)',
                        'surface-container-high': 'var(--surface-high)',
                        'surface-container-highest': 'var(--surface-highest)',
                        'on-surface': 'var(--text-color)',
                        'on-surface-variant': 'var(--text-muted-color)',
                        'outline': 'var(--outline)',
                        'outline-variant': 'var(--outline-variant)',
                        'primary-fixed': '#dbe2fa',
                        'primary-fixed-dim': '#bfc6dd',
                        'secondary-fixed': '#e3e1ed',
                        'secondary-fixed-dim': '#c7c5d1',
                    },
                    fontFamily: {
                        'display-xl': ['"Manrope"', 'sans-serif'],
                        'headline-lg': ['"Manrope"', 'sans-serif'],
                        'headline-lg-mobile': ['"Manrope"', 'sans-serif'],
                        'headline-md': ['"Manrope"', 'sans-serif'],
                        'body-lg': ['"Inter"', 'sans-serif'],
                        'body-md': ['"Inter"', 'sans-serif'],
                        'label-sm': ['"Inter"', 'sans-serif'],
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1.5rem",
                        "3xl": "2.5rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "component-gap": "16px",
                        "section-padding": "64px",
                        "gutter": "24px",
                        "container-margin": "32px",
                        "unit": "8px",
                        "stack-sm": "0.5rem",
                        "section-gap": "5rem",
                        "container-max": "1280px",
                        "margin-mobile": "1rem",
                        "margin-desktop": "2.5rem",
                        "stack-lg": "2rem",
                        "stack-md": "1rem"
                    }
                }
            }
        }
    </script>

    <!-- Header -->
    <header class="fixed top-0 w-full z-50 liquid-glass border-b border-white/60 h-20 transition-all duration-500 backdrop-blur-2xl flex items-center">
        <nav class="flex justify-between items-center w-full px-margin-desktop max-w-container-max mx-auto">
            <div class="flex items-center gap-3">
                <a href="index.php" class="font-headline-lg text-[24px] font-extrabold text-primary tracking-tight flex items-center gap-3">
                    <?php if($logo_type === 'image' && !empty($logo_image)): ?>
                        <img src="<?php echo $logo_image; ?>" alt="<?php echo htmlspecialchars($logo_text); ?>" class="h-12 w-auto object-contain">
                    <?php else: ?>
                        <span><?php echo htmlspecialchars($logo_text); ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <!-- Desktop Links -->
            <div class="hidden md:flex items-center gap-10">
                <?php 
                $header_links = $settings['header_links'] ?? [];
                
                foreach($header_links as $link): 
                    $has_dropdown = !empty($link['sub_links']);
                    $url = $link['url'];
                    if (strpos($url, '#') === 0) {
                        $url = 'index.php' . $url;
                    }
                ?>
                    <?php if ($has_dropdown): ?>
                        <div class="relative group">
                            <a class="flex items-center gap-1 text-on-surface-variant font-medium hover:text-primary transition-all duration-300 font-label-sm py-2" href="<?php echo htmlspecialchars($url); ?>">
                                <span><?php echo htmlspecialchars($link['text']); ?></span>
                                <span class="material-symbols-outlined text-[16px] transition-transform duration-300 group-hover:rotate-180">keyboard_arrow_down</span>
                            </a>
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute top-full left-1/2 -translate-x-1/2 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                                <div class="w-52 rounded-2xl bg-surface-container-lowest border border-outline-variant/10 shadow-2xl py-2 backdrop-blur-xl bg-opacity-95">
                                    <?php foreach($link['sub_links'] as $sub_link): 
                                        $sub_url = $sub_link['url'];
                                        if (strpos($sub_url, '#') === 0) {
                                            $sub_url = 'index.php' . $sub_url;
                                        }
                                    ?>
                                        <a href="<?php echo htmlspecialchars($sub_url); ?>" class="block px-5 py-2.5 text-on-surface-variant hover:text-primary hover:bg-surface-container-low rounded-lg transition-all duration-200 text-[13px] font-medium mx-2">
                                            <?php echo htmlspecialchars($sub_link['text']); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a class="text-on-surface-variant font-medium hover:text-primary transition-all duration-300 font-label-sm py-2" href="<?php echo htmlspecialchars($url); ?>">
                            <?php echo htmlspecialchars($link['text']); ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- Desktop CTA -->
            <div class="hidden md:flex items-center">
                <?php 
                $cta_text = $settings['header_cta_text'] ?? 'Randevu Al';
                $cta_link = $settings['header_cta_link'] ?? '#contact';
                if (strpos($cta_link, '#') === 0) {
                    $cta_link = 'index.php' . $cta_link;
                }
                if (!empty($cta_text)):
                ?>
                <a href="<?php echo htmlspecialchars($cta_link); ?>" class="glossy-primary text-on-primary px-7 py-3 rounded-full font-label-sm hover:scale-105 active:scale-95 transition-all shadow-2xl shadow-primary/20 font-bold">
                    <?php echo htmlspecialchars($cta_text); ?>
                </a>
                <?php endif; ?>
            </div>

            <!-- Hamburger Button for Mobile -->
            <button id="mobile-menu-btn" class="md:hidden text-primary focus:outline-none" aria-label="Toggle Menu">
                <span class="material-symbols-outlined text-3xl">menu</span>
            </button>
        </nav>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden md:hidden absolute top-full left-0 w-full bg-background border-b border-outline-variant/10 py-6 px-6 space-y-4 shadow-xl">
            <?php foreach($header_links as $link): 
                $has_dropdown = !empty($link['sub_links']);
                $url = $link['url'];
                if (strpos($url, '#') === 0) {
                    $url = 'index.php' . $url;
                }
            ?>
                <?php if ($has_dropdown): ?>
                    <div class="space-y-2">
                        <a class="block font-label-sm text-on-surface font-semibold hover:text-primary transition-all duration-300" href="<?php echo htmlspecialchars($url); ?>" onclick="toggleMobileMenu()">
                            <?php echo htmlspecialchars($link['text']); ?>
                        </a>
                        <div class="pl-4 border-l border-outline-variant/20 space-y-2">
                            <?php foreach($link['sub_links'] as $sub_link): 
                                $sub_url = $sub_link['url'];
                                if (strpos($sub_url, '#') === 0) {
                                    $sub_url = 'index.php' . $sub_url;
                                }
                            ?>
                                <a class="block font-label-sm text-on-surface-variant hover:text-primary transition-all duration-300" href="<?php echo htmlspecialchars($sub_url); ?>" onclick="toggleMobileMenu()">
                                    <?php echo htmlspecialchars($sub_link['text']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <a class="block font-label-sm text-on-surface-variant hover:text-primary transition-all duration-300" href="<?php echo htmlspecialchars($url); ?>" onclick="toggleMobileMenu()">
                        <?php echo htmlspecialchars($link['text']); ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (!empty($cta_text)): ?>
                <a href="<?php echo htmlspecialchars($cta_link); ?>" class="block text-center bg-primary text-black py-3 font-label-sm hover:opacity-90 transition-all font-bold w-full" onclick="toggleMobileMenu()">
                    <?php echo htmlspecialchars($cta_text); ?>
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Page Content -->
    <main class="pt-32 pb-20">
        <?php include 'components/render.php'; ?>
    </main>

    <!-- Sticky WhatsApp -->
    <?php if(!empty($whatsapp)): ?>
    <a href="https://wa.me/<?php echo $whatsapp; ?>" target="_blank" class="fixed bottom-24 md:bottom-6 right-6 bg-green-500 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-3xl hover:bg-green-600 hover:scale-110 transition z-50">
        <i class="fab fa-whatsapp"></i>
    </a>
    <?php endif; ?>

    <!-- Mobile Appointment Bar -->
    <div class="fixed bottom-0 left-0 w-full liquid-glass p-5 flex md:hidden items-center justify-between z-[100] border-t border-white/60 backdrop-blur-3xl">
        <div class="flex items-center gap-4">
            <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $settings['contact_phone'] ?? '444 0 333')); ?>" class="w-12 h-12 glossy-primary rounded-full flex items-center justify-center text-white shadow-xl">
                <span class="material-symbols-outlined text-[24px]">call</span>
            </a>
            <div>
                <p class="text-[10px] font-black text-primary uppercase tracking-[0.2em]">Şimdi Ara</p>
                <p class="font-bold text-on-surface text-lg"><?php echo htmlspecialchars($settings['contact_phone'] ?? '444 0 333'); ?></p>
            </div>
        </div>
        <button onclick="if(typeof openContactModal === 'function') { openContactModal(); } else { window.location.hash = '#contact'; }" class="glossy-primary text-white px-8 py-4 rounded-2xl font-bold text-label-md shadow-2xl active:scale-95 transition-all">
            Hızlı Randevu
        </button>
    </div>

    <!-- Footer -->
    <footer class="liquid-glass w-full py-20 border-t border-white/60 relative z-10 mt-20 backdrop-blur-3xl">
        <div class="max-w-container-max mx-auto px-margin-desktop">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-24 mb-32">
                <div class="space-y-12">
                    <div class="font-headline-md text-3xl font-bold tracking-tighter text-primary">
                        <?php if($logo_type === 'image' && !empty($logo_image)): ?>
                            <img src="<?php echo $logo_image; ?>" alt="<?php echo htmlspecialchars($logo_text); ?>" class="h-8 w-auto">
                        <?php else: ?>
                            <?php echo htmlspecialchars($logo_text); ?>
                        <?php endif; ?>
                    </div>
                    <p class="font-body-md text-on-surface-variant leading-relaxed"><?php echo htmlspecialchars($site_title); ?></p>
                    
                    <!-- Social Media Links -->
                    <div class="flex gap-4">
                        <?php if(!empty($settings['social_instagram'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['social_instagram']); ?>" target="_blank" class="p-3 border border-outline-variant/20 text-on-surface-variant hover:border-primary hover:text-primary transition-all rounded">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if(!empty($settings['social_facebook'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['social_facebook']); ?>" target="_blank" class="p-3 border border-outline-variant/20 text-on-surface-variant hover:border-primary hover:text-primary transition-all rounded">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if(!empty($settings['social_youtube'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['social_youtube']); ?>" target="_blank" class="p-3 border border-outline-variant/20 text-on-surface-variant hover:border-primary hover:text-primary transition-all rounded">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Dynamic Columns -->
                <?php 
                $footer_cols = $settings['footer']['columns'] ?? [];
                if (empty($footer_cols)) {
                    // Fallback
                    ?>
                    <div class="space-y-8">
                        <h5 class="font-label-sm text-primary uppercase tracking-widest">About</h5>
                        <p class="text-on-surface-variant font-body-md">Your health journey starts here.</p>
                    </div>
                    <div class="space-y-8">
                        <h5 class="font-label-sm text-primary uppercase tracking-widest">Quick Links</h5>
                        <ul class="space-y-4 font-body-md">
                            <?php 
                            $f_links = $settings['header_links'] ?? [];
                            foreach(array_slice($f_links, 0, 4) as $link): 
                                $url = $link['url'];
                                if (strpos($url, '#') === 0) {
                                    $url = 'index.php' . $url;
                                }
                            ?>
                            <li><a href="<?php echo htmlspecialchars($url); ?>" class="text-on-surface-variant hover:text-primary transition-all inline-block hover:translate-x-2"><?php echo htmlspecialchars($link['text']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="space-y-8">
                        <h5 class="font-label-sm text-primary uppercase tracking-widest">Contact</h5>
                        <p class="text-on-surface-variant font-body-md"><?php echo htmlspecialchars($settings['contact_email'] ?? 'info@youclinic.org'); ?></p>
                    </div>
                    <?php
                } else {
                    foreach($footer_cols as $col): 
                    ?>
                    <div class="space-y-8">
                        <h5 class="font-label-sm text-primary uppercase tracking-widest"><?php echo htmlspecialchars($col['title']); ?></h5>
                        <?php if(($col['type'] ?? 'text') === 'text'): ?>
                            <p class="text-on-surface-variant font-body-md leading-relaxed"><?php echo nl2br(htmlspecialchars(is_string($col['content']) ? $col['content'] : '')); ?></p>
                        <?php elseif(($col['type'] ?? 'text') === 'links' && is_array($col['content'] ?? null)): ?>
                            <ul class="space-y-4 font-body-md">
                                <?php foreach(($col['content'] ?? []) as $link): 
                                    $url = $link['url'];
                                    if (strpos($url, '#') === 0) {
                                        $url = 'index.php' . $url;
                                    }
                                ?>
                                <li><a href="<?php echo htmlspecialchars($url); ?>" class="text-on-surface-variant hover:text-primary transition-all inline-block hover:translate-x-2"><?php echo htmlspecialchars($link['text']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <?php 
                    endforeach; 
                }
                ?>
            </div>

            <div class="flex flex-col md:row justify-between items-center gap-8 pt-12 border-t border-outline-variant/10">
                <p class="font-label-sm opacity-40">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_title); ?>. <?php echo htmlspecialchars($settings['footer']['copyright'] ?? 'All rights reserved.'); ?></p>
                <div class="flex gap-12 font-label-sm uppercase tracking-widest opacity-40">
                    <a class="hover:opacity-100 transition-opacity" href="/page.php?id=privacy-policy">Privacy Policy</a>
                    <a class="hover:opacity-100 transition-opacity" href="/page.php?id=terms-of-use">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Load Modal Component -->
    <?php include 'components/modal_contact.php'; ?>

    <script>
        // Mobile menu toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
        function toggleMobileMenu() {
            if (mobileMenu) {
                mobileMenu.classList.add('hidden');
            }
        }

        // Use event delegation on the document to handle all clicks
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && link.hash) {
                if (link.hash.startsWith('#contact')) {
                    if (typeof openContactModal === 'function') {
                        e.preventDefault();
                        openContactModal();
                    }
                }
            }
        });

        // Reveal Observer
        const observerOptions = {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Custom Scroll Smoothness for Header
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (!header) return;
            if (window.scrollY > 20) {
                header.classList.add('py-4');
                header.classList.remove('py-6');
            } else {
                header.classList.add('py-6');
                header.classList.remove('py-4');
            }
        });
    </script>
</body>
</html>
