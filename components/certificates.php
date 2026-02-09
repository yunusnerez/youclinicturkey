<?php
// Certificates Marquee Section
// Uses CSS animation for infinite scrolling
$data = $section['data'];
$items = $data['items'] ?? [];
$speed = $data['speed'] ?? 20; // seconds for full loop (can be adjustable later)
?>
<style>
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee {
        display: flex;
        width: max-content;
        animation: marquee 30s linear infinite;
    }
    .animate-marquee:hover {
        animation-play-state: paused;
    }
</style>

<section id="<?php echo htmlspecialchars($section['id']); ?>" class="py-12 bg-gray-50 overflow-hidden relative border-t border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 text-center">
        <?php if(!empty($data['title'])): ?>
            <h2 class="text-2xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($data['title']); ?></h2>
        <?php endif; ?>
    </div>

    <div class="relative w-full overflow-hidden">
        <!-- Mask/Gradient for fade effect on edges -->
        <div class="absolute top-0 left-0 h-full w-32 bg-gradient-to-r from-gray-50 to-transparent z-10 pointer-events-none"></div>
        <div class="absolute top-0 right-0 h-full w-32 bg-gradient-to-l from-gray-50 to-transparent z-10 pointer-events-none"></div>

        <!-- Scroll Container -->
        <div class="flex animate-marquee gap-12 items-center">
            <!-- First Loop -->
            <?php foreach($items as $item): ?>
                <div class="flex-shrink-0 mx-8">
                    <div class="flex items-center justify-center h-32 w-auto">
                         <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Certificate" class="h-full w-auto object-contain hover:scale-110 transition duration-300">
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Duplicated Loop for Smooth Infinite Scroll -->
            <?php foreach($items as $item): ?>
                <div class="flex-shrink-0 mx-8">
                    <div class="flex items-center justify-center h-32 w-auto">
                         <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Certificate" class="h-full w-auto object-contain hover:scale-110 transition duration-300">
                    </div>
                </div>
            <?php endforeach; ?>
            
             <!-- Triplicated Loop (Just in case screen is wide) -->
            <?php foreach($items as $item): ?>
                <div class="flex-shrink-0 mx-8">
                    <div class="flex items-center justify-center h-32 w-auto">
                         <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Certificate" class="h-full w-auto object-contain hover:scale-110 transition duration-300">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
