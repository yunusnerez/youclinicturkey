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
<html lang="en">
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
    <title>Thank You - <?php echo htmlspecialchars($site_title); ?></title>
    <?php if(!empty($settings['favicon'])): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($settings['favicon']); ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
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
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KVTZSCT3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    <!-- Header (Simple) -->
    <header class="bg-white shadow-sm py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-center">
            <a href="/" class="flex items-center gap-2 font-bold text-2xl text-primary">
                <?php if($logo_type === 'image' && !empty($logo_image)): ?>
                    <img src="<?php echo $logo_image; ?>" alt="<?php echo htmlspecialchars($logo_text); ?>" class="h-12 w-auto">
                <?php endif; ?>
                
                <?php if($logo_type === 'text' || !empty($logo_text)): ?>
                    <span><?php echo htmlspecialchars($logo_text); ?></span>
                <?php endif; ?>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 text-center bg-white p-10 rounded-2xl shadow-xl">
            
            <!-- Success Icon -->
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
                <i class="fas fa-check text-4xl text-green-600"></i>
            </div>

            <h2 class="mt-6 text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($settings['thank_you_title'] ?? 'Thank You!'); ?></h2>
            <p class="text-lg text-gray-600"><?php echo nl2br(htmlspecialchars($settings['thank_you_message'] ?? 'Your message has been received. We will be in touch with you shortly.')); ?></p>

            <div class="border-t border-gray-200 pt-8 mt-8 space-y-4">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Fastest way to reach us</p>
                
                <!-- WhatsApp Button -->
                <a href="https://wa.me/<?php echo $whatsapp_number; ?>" target="_blank" class="w-full flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-lg text-white bg-green-500 hover:bg-green-600 md:text-lg transition-transform hover:scale-105 shadow-md">
                    <i class="fab fa-whatsapp mr-3 text-2xl"></i>
                    Chat on WhatsApp
                </a>
            </div>

            <!-- Social Media / Trust -->
            <div class="pt-6">
                <p class="text-sm text-gray-500 mb-4">Follow us for updates & patient stories</p>
                <div class="flex justify-center space-x-6">
                    <?php if(!empty($settings['social_instagram'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_instagram']); ?>" target="_blank" class="text-gray-400 hover:text-pink-600 transition-colors">
                        <span class="sr-only">Instagram</span>
                        <i class="fab fa-instagram text-3xl"></i>
                    </a>
                    <?php endif; ?>
                    
                    <?php if(!empty($settings['social_facebook'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_facebook']); ?>" target="_blank" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <span class="sr-only">Facebook</span>
                        <i class="fab fa-facebook text-3xl"></i>
                    </a>
                    <?php endif; ?>

                    <?php if(!empty($settings['social_youtube'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_youtube']); ?>" target="_blank" class="text-gray-400 hover:text-red-600 transition-colors">
                        <span class="sr-only">YouTube</span>
                        <i class="fab fa-youtube text-3xl"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    <!-- Trust Strip (Reused) -->
    <?php if($trust_section): ?>
    <div class="bg-gray-100 py-6 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                 <?php foreach(($trust_section['data']['items'] ?? []) as $item): ?>
                <div class="flex flex-col items-center justify-center p-2">
                    <i class="<?php echo $item['icon']; ?> text-2xl text-gray-400 mb-2"></i>
                    <span class="text-gray-600 text-xs font-medium"><?php echo $item['text']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer Simple -->
    <footer class="bg-white border-t border-gray-200 py-6">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-400 text-sm">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_title); ?>. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
