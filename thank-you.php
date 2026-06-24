<?php
require_once 'functions.php';
$data = get_data();
$settings = $data['settings'] ?? [];
$sections = get_sorted_sections($data);

// Find Trust Strip Data
$trust_section = null;
foreach($sections as $section) {
    if($section['type'] === 'trust_strip') {
        $trust_section = $section;
        break;
    }
}

// Defaults
$site_title = $settings['title'] ?? 'YouClinic';
$logo_type = $settings['logo_type'] ?? 'text';
$logo_text = $settings['logo_text'] ?? 'YouClinic';
$logo_image = $settings['logo_image'] ?? '';
$whatsapp_number = $settings['whatsapp'] ?? '905324867703';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - <?php echo htmlspecialchars($site_title); ?></title>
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

</head>
<body class="text-on-surface bg-background antialiased font-body-md overflow-x-hidden selection:bg-primary/20 flex flex-col min-h-screen">
    <!-- Animated Background Blobs -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="liquid-blob bg-surface-container-high w-[700px] h-[700px] -top-40 -left-40 animate-pulse"></div>
        <div class="liquid-blob bg-primary-fixed/40 w-[600px] h-[600px] top-1/2 -right-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="liquid-blob bg-secondary-fixed/30 w-[500px] h-[500px] bottom-0 left-1/4 animate-pulse" style="animation-delay: 4s;"></div>
    </div>



    <!-- Header (Simple) -->
    <header class="fixed top-0 w-full z-50 liquid-glass border-b border-white/60 h-20 flex items-center justify-center">
        <a href="/" class="font-headline-lg text-[24px] font-extrabold text-primary tracking-tight flex items-center gap-3">
            <?php if($logo_type === 'image' && !empty($logo_image)): ?>
                <img src="<?php echo $logo_image; ?>" alt="<?php echo htmlspecialchars($logo_text); ?>" class="h-12 w-auto object-contain">
            <?php else: ?>
                <span><?php echo htmlspecialchars($logo_text); ?></span>
            <?php endif; ?>
        </a>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center pt-32 pb-16 px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-md w-full space-y-8 text-center liquid-glass p-10 rounded-3xl soft-shadow">
            
            <!-- Success Icon -->
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-white/60 border border-white/80 shadow-lg mb-6">
                <i class="fas fa-check text-4xl text-primary animate-bounce"></i>
            </div>

            <h2 class="mt-6 text-3xl font-display-xl font-bold tracking-tight text-on-surface"><?php echo htmlspecialchars($settings['thank_you_title'] ?? 'Thank You!'); ?></h2>
            <p class="text-lg text-on-surface-variant font-body-md"><?php echo nl2br(htmlspecialchars($settings['thank_you_message'] ?? 'Your message has been received. We will be in touch with you shortly.')); ?></p>

            <div class="border-t border-outline-variant/10 pt-8 mt-8 space-y-4">
                <p class="text-xs font-bold text-primary uppercase tracking-[0.2em] font-label-sm">Fastest way to reach us</p>
                
                <!-- WhatsApp Button -->
                <a href="https://wa.me/<?php echo $whatsapp_number; ?>" target="_blank" class="w-full flex items-center justify-center px-8 py-4 border border-transparent text-base font-bold rounded-2xl text-white glossy-primary hover:scale-105 active:scale-95 transition-all shadow-xl shadow-primary/20 md:text-lg">
                    <i class="fab fa-whatsapp mr-3 text-2xl"></i>
                    Chat on WhatsApp
                </a>
            </div>

            <!-- Social Media / Trust -->
            <div class="pt-6">
                <p class="text-xs font-bold text-on-surface-variant/60 uppercase tracking-[0.2em] mb-4 font-label-sm">Follow us for updates & patient stories</p>
                <div class="flex justify-center space-x-6">
                    <?php if(!empty($settings['social_instagram'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_instagram']); ?>" target="_blank" class="p-3 border border-outline-variant/20 text-on-surface-variant hover:border-primary hover:text-primary hover:scale-110 transition-all rounded-xl">
                        <i class="fab fa-instagram text-2xl"></i>
                    </a>
                    <?php endif; ?>
                    
                    <?php if(!empty($settings['social_facebook'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_facebook']); ?>" target="_blank" class="p-3 border border-outline-variant/20 text-on-surface-variant hover:border-primary hover:text-primary hover:scale-110 transition-all rounded-xl">
                        <i class="fab fa-facebook text-2xl"></i>
                    </a>
                    <?php endif; ?>

                    <?php if(!empty($settings['social_youtube'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_youtube']); ?>" target="_blank" class="p-3 border border-outline-variant/20 text-on-surface-variant hover:border-primary hover:text-primary hover:scale-110 transition-all rounded-xl">
                        <i class="fab fa-youtube text-2xl"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    <!-- Trust Strip (Reused) -->
    <?php if($trust_section): ?>
    <div class="liquid-glass border-y border-white/60 py-8 relative z-10">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                 <?php foreach(($trust_section['data']['items'] ?? []) as $item): ?>
                <div class="flex flex-col items-center justify-center p-4 rounded-2xl bg-white/20 border border-white/30">
                    <i class="<?php echo $item['icon']; ?> text-3xl text-primary mb-3"></i>
                    <span class="text-on-surface-variant text-sm font-semibold tracking-wide font-body-md"><?php echo $item['text']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer Simple -->
    <footer class="liquid-glass border-t border-white/60 py-8 relative z-10">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-on-surface-variant font-label-sm opacity-60">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_title); ?>. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
