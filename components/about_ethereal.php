<?php
$data = $section['data'] ?? [];
$tag = $data['tag'] ?? 'HİKAYEMİZ';
$title = $data['title'] ?? 'Hollywood Standartlarını Diş Koltuğunuza Taşıyoruz';
$content = $data['content'] ?? '';
$image = $data['image'] ?? '';
$image_caption_title = $data['image_caption_title'] ?? 'Gülüşünüz Bizim Sanatımızdır';
$image_caption_subtitle = $data['image_caption_subtitle'] ?? 'Aura Dental Excellence';
$features = $data['features'] ?? [];
$btn_text = $data['btn_text'] ?? 'DETAYLI BİLGİ ALIN';
$btn_link = $data['btn_link'] ?? '#';
$align = $data['align'] ?? 'left'; // left, right

// Layout Columns Ordering
$img_col_class = 'w-full lg:w-1/2 relative reveal-on-scroll';
$text_col_class = 'w-full lg:w-1/2 space-y-10 reveal-on-scroll';

if ($align === 'right') {
    $img_col_class .= ' lg:order-last';
    $text_col_class .= ' lg:order-first';
}
?>

<!-- About Section -->
<section id="<?php echo $section['id']; ?>" class="py-section-gap px-margin-desktop overflow-hidden bg-background">
    <div class="max-w-container-max mx-auto">
        <div class="flex flex-col lg:flex-row gap-24 items-center">
            
            <!-- Image Column -->
            <div class="<?php echo $img_col_class; ?>">
                <div class="relative z-10 rounded-[3rem] overflow-hidden shadow-[0_40px_100px_-20px_rgba(87,94,114,0.15)] aspect-square liquid-glass p-4 border-white/60">
                    <?php if (!empty($image)): ?>
                        <img alt="Portrait" class="w-full h-full object-cover rounded-[2.5rem]" src="<?php echo htmlspecialchars($image); ?>"/>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($image_caption_title) || !empty($image_caption_subtitle)): ?>
                    <div class="absolute -bottom-6 -left-6 p-8 liquid-glass rounded-[2rem] border-white/60 hidden lg:block shadow-2xl z-20">
                        <?php if (!empty($image_caption_title)): ?>
                            <p class="font-label-sm text-primary tracking-widest uppercase mb-2"><?php echo htmlspecialchars($image_caption_title); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($image_caption_subtitle)): ?>
                            <h3 class="font-headline-md italic text-on-surface text-xl font-bold"><?php echo htmlspecialchars($image_caption_subtitle); ?></h3>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Text Column -->
            <div class="<?php echo $text_col_class; ?>" style="transition-delay: 200ms;">
                <?php if (!empty($tag)): ?>
                    <span class="inline-block font-label-sm text-primary tracking-[0.3em] uppercase"><?php echo htmlspecialchars($tag); ?></span>
                <?php endif; ?>
                
                <?php if (!empty($title)): ?>
                    <h2 class="font-display-xl text-headline-xl leading-tight text-on-surface"><?php echo $title; ?></h2>
                <?php endif; ?>
                
                <?php if (!empty($content)): ?>
                    <div class="font-body-lg text-on-surface-variant/80 leading-relaxed text-base">
                        <?php echo $content; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($features)): ?>
                    <div class="grid grid-cols-2 gap-8 pt-8 border-t border-white/30">
                        <?php foreach ($features as $feature): ?>
                            <div class="space-y-2">
                                <h4 class="font-headline-md text-primary text-2xl font-bold"><?php echo htmlspecialchars($feature['title'] ?? ''); ?></h4>
                                <p class="font-label-sm text-on-surface-variant uppercase tracking-wider text-xs"><?php echo htmlspecialchars($feature['subtitle'] ?? ''); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($btn_text)): ?>
                    <div class="pt-4">
                        <a href="<?php echo htmlspecialchars($btn_link); ?>" class="inline-block font-label-sm text-primary tracking-[0.2em] uppercase border-b-2 border-primary pb-2 hover:pb-4 transition-all font-bold">
                            <?php echo htmlspecialchars($btn_text); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</section>
