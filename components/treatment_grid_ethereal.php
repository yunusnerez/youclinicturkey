<?php
$data = $section['data'] ?? [];
$title = $data['title'] ?? 'Tedavi Yöntemleri';
$items = $data['items'] ?? [];
?>
<!-- Ethereal Treatment Grid Section -->
<section id="<?php echo $section['id']; ?>" class="py-12 md:py-16 max-w-7xl mx-auto px-container-margin">
    <?php if(!empty($title)): ?>
        <div class="text-center mb-12 reveal-on-scroll">
            <h2 class="font-headline-lg text-headline-lg text-on-background mb-4"><?php echo htmlspecialchars($title); ?></h2>
            <div class="h-1 w-20 bg-primary-container mx-auto rounded-full"></div>
        </div>
    <?php endif; ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <?php foreach($items as $idx => $item): 
            $i_title = $item['title'] ?? '';
            $i_desc = $item['desc'] ?? '';
            $i_icon = $item['icon'] ?? 'monitoring';
        ?>
            <div class="liquid-glass border-white/60 p-8 rounded-[32px] flex flex-col items-center text-center hover-lift reveal-on-scroll" style="transition-delay: <?php echo $idx * 100; ?>ms;">
                <div class="w-16 h-16 bg-primary-container rounded-2xl flex items-center justify-center text-primary mb-6 shadow-sm">
                    <span class="material-symbols-outlined text-4xl"><?php echo htmlspecialchars($i_icon); ?></span>
                </div>
                <h3 class="font-headline-lg-mobile text-on-background mb-3"><?php echo htmlspecialchars($i_title); ?></h3>
                <p class="text-on-surface-variant text-body-sm leading-relaxed"><?php echo nl2br(htmlspecialchars($i_desc)); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
