<?php
$data = $section['data'] ?? [];
$left_title = $data['left_title'] ?? 'Neden MEDLAB?';
$left_items = $data['left_items'] ?? [];
$right_items = $data['right_items'] ?? [];
?>
<!-- Ethereal Treatment Split Layout -->
<section id="<?php echo $section['id']; ?>" class="py-12 md:py-16 max-w-7xl mx-auto px-container-margin">
    <div class="flex flex-col lg:flex-row gap-gutter">
        <!-- Left Column -->
        <div class="lg:w-1/2 reveal-on-scroll">
            <div class="liquid-glass border-white/60 p-10 rounded-[40px] h-full shadow-lg">
                <?php if(!empty($left_title)): ?>
                    <h2 class="font-headline-lg text-headline-lg text-on-background mb-8"><?php echo htmlspecialchars($left_title); ?></h2>
                <?php endif; ?>
                <ul class="space-y-6">
                    <?php foreach($left_items as $item): 
                        $i_title = $item['title'] ?? '';
                        $i_desc = $item['desc'] ?? '';
                        $i_icon = $item['icon'] ?? 'check_circle';
                    ?>
                        <li class="flex gap-4">
                            <span class="material-symbols-outlined text-primary text-[28px]" style="font-variation-settings: 'FILL' 1;"><?php echo htmlspecialchars($i_icon); ?></span>
                            <div>
                                <h4 class="font-bold text-on-background"><?php echo htmlspecialchars($i_title); ?></h4>
                                <p class="text-on-surface-variant text-body-sm leading-relaxed"><?php echo htmlspecialchars($i_desc); ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Right Column -->
        <div class="lg:w-1/2 grid grid-cols-1 gap-component-gap reveal-on-scroll" style="transition-delay: 150ms;">
            <?php foreach($right_items as $item): 
                $i_title = $item['title'] ?? '';
                $i_desc = $item['desc'] ?? '';
                $i_icon = $item['icon'] ?? 'heart_plus';
            ?>
                <div class="liquid-glass border-white/60 p-8 rounded-[40px] flex items-center gap-6 group hover:bg-white/60 transition-all duration-300 shadow-md">
                    <div class="bg-primary-container/40 p-4 rounded-2xl group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-primary text-2xl"><?php echo htmlspecialchars($i_icon); ?></span>
                    </div>
                    <div>
                        <h4 class="font-bold text-on-background"><?php echo htmlspecialchars($i_title); ?></h4>
                        <p class="text-on-surface-variant text-body-sm leading-relaxed"><?php echo htmlspecialchars($i_desc); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
