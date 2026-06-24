<?php
$data = $section['data'] ?? [];
$title = $data['title'] ?? 'Tıbbi Birimlerimiz ve Hizmetler';
$description = $data['description'] ?? 'Geniş uzmanlık ağımızla her alanda dünya standartlarında sağlık hizmeti sunuyoruz.';
$items = $data['items'] ?? [];
?>

<!-- Services Grid Section -->
<section id="<?php echo $section['id']; ?>" class="py-section-gap px-margin-desktop bg-background relative">
    <div class="max-w-container-max mx-auto">
        
        <!-- Header -->
        <div class="text-center mb-20 space-y-5 reveal-on-scroll">
            <span class="text-primary font-extrabold tracking-[0.25em] uppercase text-label-sm">BÖLÜMLERİMİZ</span>
            <?php if (!empty($title)): ?>
                <h2 class="font-headline-lg text-[40px] text-on-surface leading-tight"><?php echo htmlspecialchars($title); ?></h2>
            <?php endif; ?>
            <?php if (!empty($description)): ?>
                <p class="text-on-surface-variant/70 max-w-2xl mx-auto text-lg"><?php echo nl2br(htmlspecialchars($description)); ?></p>
            <?php endif; ?>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php 
            foreach ($items as $idx => $item): 
                $icon = $item['icon'] ?? 'flare';
                $item_title = $item['title'] ?? '';
                $item_desc = $item['description'] ?? '';
                $item_link = $item['link'] ?? '#';
                $item_image = $item['image'] ?? '';
                $num = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
            ?>
                <div class="liquid-glass p-10 rounded-[2.5rem] hover:shadow-[0_40px_80px_-20px_rgba(87,94,114,0.1)] transition-all duration-500 border-white/70 group hover:-translate-y-2 reveal-on-scroll" style="transition-delay: <?php echo $idx * 100; ?>ms;">
                    <div class="flex justify-between items-start mb-8">
                        
                        <!-- Icon / Image Container -->
                        <div class="w-18 h-18 bg-primary-container/40 backdrop-blur-xl rounded-[1.5rem] flex items-center justify-center shadow-sm overflow-hidden">
                            <?php if (!empty($item_image)): ?>
                                <img alt="<?php echo htmlspecialchars($item_title); ?>" class="w-full h-full object-cover" src="<?php echo htmlspecialchars($item_image); ?>"/>
                            <?php else: ?>
                                <span class="material-symbols-outlined text-primary text-3xl"><?php echo htmlspecialchars($icon); ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Card Number -->
                        <span class="text-primary/10 text-5xl font-black italic"><?php echo $num; ?></span>
                    </div>

                    <!-- Title -->
                    <h4 class="font-headline-lg text-[24px] mb-4 text-on-surface"><?php echo htmlspecialchars($item_title); ?></h4>
                    
                    <!-- Description -->
                    <p class="text-on-surface-variant/80 mb-8 text-body-md leading-relaxed"><?php echo nl2br(htmlspecialchars($item_desc)); ?></p>
                    
                    <!-- Details Link -->
                    <a class="inline-flex items-center text-primary font-bold hover:gap-3 transition-all duration-300" href="<?php echo htmlspecialchars($item_link); ?>">
                        Detaylı Bilgi <span class="material-symbols-outlined ml-1">chevron_right</span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
