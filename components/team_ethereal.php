<?php
$data = $section['data'] ?? [];
$title = $data['title'] ?? 'Alanında Uzman Hekimlerimiz';
$description = $data['description'] ?? 'Tecrübeli kadromuzla sağlığınız için en doğru teşhis ve tedaviyi planlıyoruz.';
$items = $data['items'] ?? [];
?>

<!-- Expert Team Section -->
<section id="<?php echo $section['id']; ?>" class="py-section-gap overflow-hidden bg-background relative z-10">
    <div class="px-margin-desktop max-w-container-max mx-auto relative z-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8 reveal-on-scroll">
            <div class="space-y-5 max-w-xl">
                <span class="text-primary font-extrabold tracking-[0.25em] uppercase text-label-sm">EKİBİmİZ</span>
                <?php if (!empty($title)): ?>
                    <h2 class="font-headline-lg text-[40px] text-on-surface leading-tight"><?php echo htmlspecialchars($title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($description)): ?>
                    <p class="text-on-surface-variant/70 text-lg"><?php echo nl2br(htmlspecialchars($description)); ?></p>
                <?php endif; ?>
            </div>
            
            <!-- Dynamic Navigation Arrows (Static styling match) -->
            <div class="flex gap-5">
                <button class="w-14 h-14 rounded-full liquid-glass border-white/80 flex items-center justify-center text-primary hover:glossy-primary hover:text-white transition-all duration-500 shadow-md" aria-label="Geri">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button class="w-14 h-14 rounded-full glossy-primary flex items-center justify-center text-white shadow-2xl shadow-primary/20 hover:scale-115 active:scale-90 transition-all duration-500" aria-label="İleri">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>

        <!-- Team Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php 
            foreach ($items as $idx => $item): 
                $img = $item['image'] ?? '';
                $item_tag = $item['tag'] ?? '';
                $item_name = $item['name'] ?? '';
                $item_role = $item['role'] ?? '';
            ?>
                <div class="group reveal-on-scroll" style="transition-delay: <?php echo $idx * 100; ?>ms;">
                    
                    <!-- Portrait Frame -->
                    <div class="relative rounded-[2.5rem] overflow-hidden mb-8 aspect-[4/5] liquid-glass p-3 border-white/60 shadow-xl">
                        <?php if (!empty($img)): ?>
                            <img class="w-full h-full object-cover rounded-[2rem] group-hover:scale-110 transition-transform duration-1000" alt="<?php echo htmlspecialchars($item_name); ?>" src="<?php echo htmlspecialchars($img); ?>"/>
                        <?php endif; ?>
                        
                        <!-- Hover Button Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-end p-8">
                            <button onclick="if(typeof openContactModal === 'function') { openContactModal(); } else { window.location.hash = '#contact'; }" class="bg-white/95 backdrop-blur-xl text-primary w-full py-4 rounded-2xl font-bold flex items-center justify-center gap-3 shadow-2xl hover:bg-white transition-all">
                                <span class="material-symbols-outlined">event</span> Randevu Al
                            </button>
                        </div>
                    </div>

                    <!-- Description Block -->
                    <div class="text-center">
                        <div class="flex justify-center mb-3 gap-1">
                            <span class="material-symbols-outlined text-amber-400 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-amber-400 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-amber-400 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-amber-400 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-amber-400 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        </div>
                        
                        <?php if (!empty($item_name)): ?>
                            <h4 class="font-headline-lg text-[22px] mb-1 text-on-surface"><?php echo htmlspecialchars($item_name); ?></h4>
                        <?php endif; ?>
                        
                        <?php if (!empty($item_role)): ?>
                            <p class="text-primary font-semibold"><?php echo htmlspecialchars($item_role); ?></p>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
