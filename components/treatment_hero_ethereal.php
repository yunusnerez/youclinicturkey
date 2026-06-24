<?php
$data = $section['data'] ?? [];
$tag = $data['tag'] ?? 'UZMANLIK ALANI';
$icon = $data['icon'] ?? 'neurology';
$title = $data['title'] ?? 'Tedavi';
$description = $data['description'] ?? '';
$primary_btn_text = $data['primary_btn_text'] ?? 'Randevu Al';
$primary_btn_link = $data['primary_btn_link'] ?? '#contact';
$secondary_btn_text = $data['secondary_btn_text'] ?? 'Detaylı Bilgi';
$secondary_btn_link = $data['secondary_btn_link'] ?? '#';
$bg_image = $data['bg_image'] ?? '';

// Floating badge details
$badge_title = $data['badge_title'] ?? '';
$badge_value = $data['badge_value'] ?? '';
$badge_desc = $data['badge_desc'] ?? '';
$badge_icon = $data['badge_icon'] ?? '';
?>
<!-- Ethereal Treatment Hero Section -->
<section id="<?php echo $section['id']; ?>" class="relative pt-12 pb-16 md:pt-16 md:pb-24 max-w-7xl mx-auto overflow-hidden px-container-margin">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter items-center">
        <!-- Left Column (Content) -->
        <div class="z-10 reveal-on-scroll">
            <?php if (!empty($tag)): ?>
                <div class="inline-flex items-center gap-2 bg-primary-container/50 px-4 py-1.5 rounded-full mb-6 text-on-primary-container border border-white/30 dark:border-white/10">
                    <?php if (!empty($icon)): ?>
                        <span class="material-symbols-outlined text-[18px]"><?php echo htmlspecialchars($icon); ?></span>
                    <?php endif; ?>
                    <span class="text-label-md font-label-md uppercase tracking-wider"><?php echo htmlspecialchars($tag); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($title)): ?>
                <h1 class="font-headline-xl text-headline-xl mb-6 text-on-background">
                    <?php echo $title; ?>
                </h1>
            <?php endif; ?>

            <?php if (!empty($description)): ?>
                <p class="text-body-md font-body-md text-on-surface-variant max-w-lg mb-8 leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($description)); ?>
                </p>
            <?php endif; ?>

            <div class="flex flex-wrap gap-4">
                <?php if (!empty($primary_btn_text)): ?>
                    <a href="<?php echo htmlspecialchars($primary_btn_link); ?>" class="bg-primary text-on-primary px-8 py-3.5 rounded-full font-label-md text-label-md shadow-xl shadow-primary/25 transition-transform hover:-translate-y-0.5 inline-block text-center">
                        <?php echo htmlspecialchars($primary_btn_text); ?>
                    </a>
                <?php endif; ?>
                
                <?php if (!empty($secondary_btn_text)): ?>
                    <a href="<?php echo htmlspecialchars($secondary_btn_link); ?>" class="liquid-glass border-white/60 text-primary px-8 py-3.5 rounded-full font-label-md text-label-md transition-transform hover:-translate-y-0.5 inline-block text-center">
                        <?php echo htmlspecialchars($secondary_btn_text); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column (Image & Floating Badge) -->
        <div class="relative reveal-on-scroll" style="transition-delay: 150ms;">
            <!-- Decorative Glow -->
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-primary-container/30 rounded-full blur-3xl -z-10"></div>
            
            <div class="relative h-[400px] md:h-[500px]">
                <div class="absolute inset-0 liquid-glass border-white/60 rounded-[40px] overflow-hidden p-4 shadow-2xl">
                    <?php if (!empty($bg_image)): ?>
                        <img class="w-full h-full object-cover rounded-[32px]" src="<?php echo htmlspecialchars($bg_image); ?>" alt="<?php echo htmlspecialchars(strip_tags($title)); ?>"/>
                    <?php endif; ?>
                </div>

                <!-- Floating Badge -->
                <?php if (!empty($badge_title) || !empty($badge_desc) || !empty($badge_value)): ?>
                    <div class="absolute -bottom-6 -left-6 bg-white/90 dark:bg-surface-container-lowest/90 backdrop-blur-xl p-7 rounded-[2rem] max-w-xs z-20 shadow-2xl border border-white/95 dark:border-white/20 animate-bounce" style="animation-duration: 6s;">
                        <?php if (!empty($badge_icon)): ?>
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-primary-container/80 dark:bg-primary-container/20 rounded-xl flex items-center justify-center text-primary shadow-sm border border-white/50">
                                    <span class="material-symbols-outlined text-[20px] font-medium"><?php echo htmlspecialchars($badge_icon); ?></span>
                                </div>
                                <span class="font-bold text-on-surface text-[12px] uppercase tracking-wider"><?php echo htmlspecialchars($badge_title); ?></span>
                            </div>
                        <?php else: ?>
                            <div class="inline-flex items-center bg-primary-container/40 dark:bg-primary-container/10 px-3.5 py-1 rounded-full mb-3 border border-white/50">
                                <span class="font-bold text-primary text-[11px] uppercase tracking-widest font-label-md"><?php echo htmlspecialchars($badge_title); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($badge_value)): ?>
                            <p class="font-headline-xl text-on-surface font-extrabold text-4xl my-2 tracking-tight"><?php echo htmlspecialchars($badge_value); ?></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($badge_desc)): ?>
                            <p class="text-xs text-on-surface-variant leading-relaxed font-medium mt-1.5"><?php echo htmlspecialchars($badge_desc); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
