<?php
$data = $section['data'] ?? [];
$tag = $data['tag'] ?? 'Yeni Hizmetimiz';
$title = $data['title'] ?? 'Evinizde Konforlu Sağlık Hizmeti';
$description = $data['description'] ?? 'Hastaneye gelmenize gerek kalmadan, uzman hemşire ve doktor kadromuzla evde bakım ve muayene hizmeti veriyoruz.';
$btn_text = $data['btn_text'] ?? 'Bilgi Al';
$btn_link = $data['btn_link'] ?? '#contact';
$phone = $data['phone'] ?? '444 0 333';
$image = $data['image'] ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuCC6y_ObgD2ZvEli0YT9DJ0PVKIL3FBZVoYRVPruuuJtdy-6FMi15KtrXQsVQxT3fNehCVGtOkOlOGf1olohHOQxLmPBj1poBkvRWqfriABXhv8mqwyFZ9M0bClTS37arRDtyfzhvQCM8ctMvi8D0Q20wIu14z-hD08t5MBWGnZys-lYCeJscJmriZNxnFjs77M1_9C1-hnW_e103fzoTP2MpTohxQh_iITOXsDiJqLt9Rhlwg3_xf-SnNI--po3ls0wnBwUwWG9hwo';
?>

<!-- CTA Section -->
<section id="<?php echo $section['id']; ?>" class="py-section-gap px-margin-desktop max-w-container-max mx-auto relative reveal-on-scroll">
    <div class="liquid-glass rounded-[3rem] p-10 lg:p-20 relative overflow-hidden flex flex-col lg:flex-row items-center gap-16 border-white/70 shadow-2xl backdrop-blur-3xl">
        <div class="absolute top-0 left-0 w-80 h-80 bg-primary/5 rounded-full blur-[100px] -ml-40 -mt-40"></div>
        
        <!-- Left Side: Content -->
        <div class="lg:w-1/2 space-y-10 relative z-10 text-left">
            <?php if (!empty($tag)): ?>
                <div class="inline-block px-5 py-2.5 bg-primary/10 backdrop-blur-xl border border-white/60 rounded-full text-primary font-extrabold text-label-sm uppercase tracking-[0.2em]">
                    <?php echo htmlspecialchars($tag); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($title)): ?>
                <h2 class="font-headline-lg text-[42px] text-on-surface leading-[1.1] tracking-tight">
                    <?php echo $title; ?>
                </h2>
            <?php endif; ?>

            <?php if (!empty($description)): ?>
                <p class="text-on-surface-variant/80 text-lg leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($description)); ?>
                </p>
            <?php endif; ?>

            <div class="flex flex-wrap gap-8 items-center">
                <?php if (!empty($btn_text)): ?>
                    <a href="<?php echo htmlspecialchars($btn_link); ?>" class="glossy-primary text-on-primary px-10 py-5 rounded-[1.5rem] font-bold flex items-center gap-3 hover:scale-105 active:scale-95 transition-all shadow-2xl shadow-primary/20">
                        <span class="material-symbols-outlined">home_health</span> <?php echo htmlspecialchars($btn_text); ?>
                    </a>
                <?php endif; ?>

                <?php if (!empty($phone)): ?>
                    <div class="flex items-center gap-5 px-8 border-l-2 border-white/40">
                        <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary hover:bg-primary hover:text-black transition-all">
                            <span class="material-symbols-outlined text-3xl">call</span>
                        </a>
                        <div>
                            <p class="text-label-sm text-on-surface-variant/70 font-bold">Acil Destek Hattı</p>
                            <p class="font-extrabold text-2xl text-primary"><?php echo htmlspecialchars($phone); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Side: Image -->
        <div class="lg:w-1/2 relative group">
            <div class="absolute -inset-6 bg-primary/5 rounded-[3rem] blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            <div class="rounded-[2.5rem] overflow-hidden border-8 border-white/60 shadow-2xl relative z-10">
                <?php if (!empty($image)): ?>
                    <img class="w-full h-auto object-cover" alt="Home health care" src="<?php echo htmlspecialchars($image); ?>"/>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>
