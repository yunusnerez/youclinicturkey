<?php
$data = $section['data'] ?? [];
$title = $data['title'] ?? 'Uzman Kadromuz';
$description = $data['description'] ?? 'Alanında dünya çapında deneyime sahip hekimlerimiz.';
$layout_style = $data['layout_style'] ?? 'circle'; // circle, rectangle
$items = $data['items'] ?? [];
?>
<!-- Ethereal Treatment Doctors Section -->
<section id="<?php echo $section['id']; ?>" class="py-12 md:py-16 max-w-7xl mx-auto px-container-margin">
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-gutter reveal-on-scroll">
        <div>
            <?php if(!empty($title)): ?>
                <h2 class="font-headline-lg text-headline-lg text-on-background mb-2"><?php echo htmlspecialchars($title); ?></h2>
            <?php endif; ?>
            <?php if(!empty($description)): ?>
                <p class="font-body-md text-on-surface-variant"><?php echo htmlspecialchars($description); ?></p>
            <?php endif; ?>
        </div>
        <button onclick="if(typeof openContactModal === 'function') { openContactModal(); } else { window.location.hash = '#contact'; }" class="text-primary font-label-md flex items-center gap-2 hover:translate-x-1 transition-transform">
            Tümünü Gör <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </button>
    </div>

    <?php if ($layout_style === 'rectangle'): ?>
        <!-- Cardiology Style (Rectangular Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-component-gap">
            <?php foreach($items as $idx => $item): 
                $i_name = $item['name'] ?? '';
                $i_role = $item['role'] ?? '';
                $i_tag = $item['tag'] ?? '';
                $i_img = $item['image'] ?? '';
                $i_rating = $item['rating'] ?? '5.0';
                $i_reviews = $item['reviews'] ?? '80+';
            ?>
                <div class="liquid-glass p-4 rounded-[32px] group cursor-pointer overflow-hidden border-white/20 reveal-on-scroll" style="transition-delay: <?php echo $idx * 100; ?>ms;">
                    <div class="h-64 w-full rounded-2xl overflow-hidden mb-4 relative bg-slate-100">
                        <?php if(!empty($i_img)): ?>
                            <img class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105" src="<?php echo htmlspecialchars($i_img); ?>" alt="<?php echo htmlspecialchars($i_name); ?>"/>
                        <?php endif; ?>
                        <?php if(!empty($i_tag)): ?>
                            <div class="absolute top-4 right-4 bg-primary text-on-primary px-3 py-1 rounded-full text-[10px] font-label-md uppercase tracking-widest"><?php echo htmlspecialchars($i_tag); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="px-2 pb-2">
                        <h4 class="font-bold text-on-background text-lg"><?php echo htmlspecialchars($i_name); ?></h4>
                        <p class="text-on-surface-variant text-body-sm mb-4"><?php echo htmlspecialchars($i_role); ?></p>
                        <div class="flex items-center gap-1 text-primary">
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="text-body-sm font-bold"><?php echo htmlspecialchars($i_rating); ?></span>
                            <span class="text-on-surface-variant text-[12px] ml-1">(<?php echo htmlspecialchars($i_reviews); ?>)</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <!-- Neurology/Oncology Style (Circular Avatars) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
            <?php foreach($items as $idx => $item): 
                $i_name = $item['name'] ?? '';
                $i_role = $item['role'] ?? '';
                $i_img = $item['image'] ?? '';
                $chips = [];
                if(!empty($item['chips'])) {
                    if (is_array($item['chips'])) {
                        $chips = $item['chips'];
                    } else {
                        $chips = array_map('trim', explode(',', $item['chips']));
                    }
                }
            ?>
                <div class="liquid-glass border-white/60 p-6 rounded-xl text-center group cursor-pointer reveal-on-scroll" style="transition-delay: <?php echo $idx * 100; ?>ms;">
                    <div class="w-32 h-32 mx-auto mb-6 relative">
                        <div class="absolute inset-0 bg-primary/10 rounded-full blur-xl scale-125 group-hover:scale-150 transition-transform duration-500"></div>
                        <?php if(!empty($i_img)): ?>
                            <div class="w-full h-full rounded-full bg-cover bg-center relative z-10 border-2 border-white/50 bg-slate-100" style="background-image: url('<?php echo htmlspecialchars($i_img); ?>')"></div>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-headline-lg-mobile text-headline-lg-mobile text-on-background mb-1"><?php echo htmlspecialchars($i_name); ?></h3>
                    <p class="text-label-md font-label-md text-primary mb-4"><?php echo htmlspecialchars($i_role); ?></p>
                    
                    <?php if(!empty($chips)): ?>
                        <div class="flex justify-center gap-2 mb-6 flex-wrap">
                            <?php foreach($chips as $chip): ?>
                                <span class="bg-surface-container-low px-3 py-1 rounded-full text-[10px] font-bold text-on-surface-variant uppercase tracking-wider"><?php echo htmlspecialchars($chip); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <button onclick="if(typeof openContactModal === 'function') { openContactModal(); } else { window.location.hash = '#contact'; }" class="w-full py-3 rounded-full bg-surface-container-highest/50 text-primary font-label-md hover:bg-primary hover:text-on-primary transition-all duration-300">Randevu Planla</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
