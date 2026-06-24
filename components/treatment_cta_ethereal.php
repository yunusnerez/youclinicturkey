<?php
$data = $section['data'] ?? [];
$title = $data['title'] ?? 'Sağlığınız İçin Bir Adım Atın';
$description = $data['description'] ?? '';
$primary_btn_text = $data['primary_btn_text'] ?? 'Online Randevu Al';
$primary_btn_link = $data['primary_btn_link'] ?? '#contact';
$secondary_btn_text = $data['secondary_btn_text'] ?? 'Bizi Arayın: 444 0 MED';
$secondary_btn_link = $data['secondary_btn_link'] ?? 'tel:4440633';
?>
<!-- Ethereal Treatment CTA Section -->
<section id="<?php echo $section['id']; ?>" class="py-12 md:py-16 px-container-margin">
    <div class="max-w-4xl mx-auto liquid-glass border-white/60 p-12 rounded-xl text-center relative overflow-hidden shadow-2xl reveal-on-scroll">
        <!-- Glow accents -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 blur-3xl rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-primary-container/20 blur-3xl rounded-full"></div>
        
        <?php if(!empty($title)): ?>
            <h2 class="font-headline-xl text-headline-lg-mobile md:text-headline-xl mb-6 relative z-10 text-on-background"><?php echo $title; ?></h2>
        <?php endif; ?>
        
        <?php if(!empty($description)): ?>
            <p class="text-body-md text-on-surface-variant mb-10 max-w-xl mx-auto relative z-10 leading-relaxed"><?php echo nl2br(htmlspecialchars($description)); ?></p>
        <?php endif; ?>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center relative z-10">
            <?php if(!empty($primary_btn_text)): ?>
                <a href="<?php echo htmlspecialchars($primary_btn_link); ?>" class="bg-primary text-on-primary px-10 py-4 rounded-full font-label-md text-label-md shadow-2xl shadow-primary/30 hover:scale-105 transition-transform inline-block text-center">
                    <?php echo htmlspecialchars($primary_btn_text); ?>
                </a>
            <?php endif; ?>
            <?php if(!empty($secondary_btn_text)): ?>
                <a href="<?php echo htmlspecialchars($secondary_btn_link); ?>" class="liquid-glass border-primary/20 text-primary px-10 py-4 rounded-full font-label-md text-label-md hover:scale-105 transition-transform inline-block text-center">
                    <?php echo htmlspecialchars($secondary_btn_text); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
