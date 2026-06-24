<?php
$data = $section['data'] ?? [];
$tag = $data['tag'] ?? 'Güvenilir Sağlık Ortağınız';
$title = $data['title'] ?? 'SAĞLIĞINIZ BİZİM İÇİN <span class="text-primary relative inline-block">ÖNCELİKTİR<span class="absolute bottom-2 left-0 w-full h-4 bg-primary/10 -z-10 rounded-full blur-sm"></span></span>';
$description = $data['description'] ?? 'MEDLAB, modern teknoloji ve uzman kadrosuyla kişiye özel sağlık çözümleri sunar. Şeffaf, güvenilir ve insan odaklı bakım anlayışımızla yanınızdayız.';
$primary_btn_text = $data['primary_btn_text'] ?? 'Randevu Al';
$primary_btn_link = $data['primary_btn_link'] ?? '#contact';
$secondary_btn_text = $data['secondary_btn_text'] ?? 'Hizmetlerimiz';
$secondary_btn_link = $data['secondary_btn_link'] ?? '#services';
$bg_image = $data['bg_image'] ?? '';
$bg_text = $data['bg_text'] ?? 'MEDLAB';

// Floating widget fields
$float_card_1_title = $data['float_card_1_title'] ?? '24/7 Servis';
$float_card_1_desc = $data['float_card_1_desc'] ?? 'Her an hazırız';
$float_card_1_icon = $data['float_card_1_icon'] ?? 'schedule';

$float_card_2_title = $data['float_card_2_title'] ?? 'Modern Tanı';
$float_card_2_desc = $data['float_card_2_desc'] ?? 'Hızlı & Doğru';
$float_card_2_icon = $data['float_card_2_icon'] ?? 'heart_check';

// Find team images from data dynamically
$team_images = [];
if (isset($sections) && is_array($sections)) {
    foreach ($sections as $sec) {
        if ($sec['type'] === 'team_ethereal' && !empty($sec['data']['items'])) {
            foreach ($sec['data']['items'] as $item) {
                if (!empty($item['image'])) {
                    $team_images[] = $item['image'];
                }
            }
            break;
        }
    }
}
if (empty($team_images)) {
    $team_images = [
        'https://lh3.googleusercontent.com/aida-public/AB6AXuALcWNqzblRH4djV3EYbXxWfvsbZkkEDeOoNL4secdPNpgmWqWt9D2PFm6rrzKEqsnix-xPS9sQJXQI-x7e6WiPQCEnhqkHVWoOfvOUwZc467c4pF7bAionaBHbjcnzbP7MhPx-we7ZVSRAxnXJ0XfhPksExYMq4r1gppkJD1xBsEzd7TgL-U1GP2fpiDw-CFnAaeK7mrxBEYfmbVukY2yVcjyyG2_6Bb0ICtHB8oooLGVcqDgGHnGEFu0nNIXNyuWSZVVwfTAy4Uru',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuB-dUjrAgtmiZuJhd7iYCo6p_ZxVtg2Eodm0wBiFZyeZZIBsP9jJu6PjAOXavww73l2Z_wP74vSWDMTkNBMOtG24-fsxFt5haNtNheJQXr_Y2PWwRb5M1fPkNa6x2qZZ9TGsnrC92ynkEuZ-YJdmRZMo-pN3jSLFZTJbUxFVwU43CQ2LCyz3C3Mf35Tz2LpgjAmbL0UuNxdVBHLb3b1856nnYitiHBip-gPG4ujymGIgu_QsogR_BRSJ_Bj_saWFZc2EodiGdlPxFqr',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuCL4a-50mfrFhLsWwuKkdHDph_-aVRv4L6Kg5exEQF6d0uufvrQc24kTIBI79hA53YXdtVxSXc85nycNBMm0XGl2lFDq-jXW5jsiLQNxZu4CMKBoAGqjGdHD51pUplyLZ4IXYA_icVBiXYSss1WMXXyAnQB12Dr6L5O2kF0hthCu1ebDCamhopeniFxPQ9MknudQGyOp2PVxSr-eoKCFCNcMWqdxvdrBarwFKaRA7YnxSXCbK51phQjj7giZvIyxljb3lrV6q-R1kVX'
    ];
}
?>

<!-- Hero Section -->
<section id="<?php echo $section['id']; ?>" class="relative pt-32 pb-20 md:pt-48 md:pb-40 overflow-hidden">
    <div class="px-margin-desktop max-w-container-max mx-auto relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        
        <!-- Left Column -->
        <div class="space-y-10 reveal-on-scroll">
            <?php if (!empty($tag)): ?>
                <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full liquid-glass border-white/60">
                    <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                    <span class="text-label-sm font-bold text-primary uppercase tracking-[0.15em]"><?php echo htmlspecialchars($tag); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($title)): ?>
                <h1 class="font-headline-xl text-headline-xl text-on-surface max-w-xl leading-[1.15] tracking-tight animate-fade-in">
                    <?php echo $title; ?>
                </h1>
            <?php endif; ?>

            <?php if (!empty($description)): ?>
                <p class="font-body-lg text-body-lg text-on-surface-variant/80 max-w-lg leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($description)); ?>
                </p>
            <?php endif; ?>

            <div class="flex flex-wrap gap-5 pt-4">
                <?php if (!empty($primary_btn_text)): ?>
                    <a href="<?php echo htmlspecialchars($primary_btn_link); ?>" class="glossy-primary text-on-primary px-10 py-4.5 rounded-2xl font-label-md text-label-md hover:scale-105 active:scale-95 transition-all shadow-2xl shadow-primary/25 text-center">
                        <?php echo htmlspecialchars($primary_btn_text); ?>
                    </a>
                <?php endif; ?>
                
                <?php if (!empty($secondary_btn_text)): ?>
                    <a href="<?php echo htmlspecialchars($secondary_btn_link); ?>" class="liquid-glass text-primary border border-white/80 px-10 py-4.5 rounded-2xl font-label-md text-label-md hover:bg-white/80 transition-all text-center">
                        <?php echo htmlspecialchars($secondary_btn_text); ?>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Doctor Avatars -->
            <div class="flex items-center gap-10 pt-10">
                <div class="flex -space-x-4">
                    <?php foreach (array_slice($team_images, 0, 3) as $img): ?>
                        <img class="w-14 h-14 rounded-full border-4 border-white/80 object-cover shadow-md" alt="Doktor Portrait" src="<?php echo htmlspecialchars($img); ?>"/>
                    <?php endforeach; ?>
                    <div class="w-14 h-14 rounded-full border-4 border-white/80 glossy-primary flex items-center justify-center text-white font-bold text-xs shadow-md">+50</div>
                </div>
                <div>
                    <p class="text-on-surface font-bold text-lg">Uzman Doktor Kadrosu</p>
                    <p class="text-on-surface-variant text-label-sm">Alanında yetkin hekimler</p>
                </div>
            </div>
        </div>

        <!-- Right Column (Image and Widgets) -->
        <div class="relative hidden lg:block reveal-on-scroll" style="transition-delay: 200ms;">
            <div class="relative z-10 rounded-[3rem] overflow-hidden shadow-[0_40px_100px_-20px_rgba(87,94,114,0.15)] aspect-[4/5] liquid-glass p-4 border-white/60">
                <?php if (!empty($bg_image)): ?>
                    <img class="w-full h-full object-cover rounded-[2.5rem]" alt="Hero Image" src="<?php echo htmlspecialchars($bg_image); ?>"/>
                <?php else: ?>
                    <img class="w-full h-full object-cover rounded-[2.5rem]" alt="Doctor in hallway" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCq4NrossqllHZhyrsZKRrHOzwkXE8Fq61Y6mt7eSaLmVmd-z8oMoJQG_i9Tm4jTEjnYRUv8QGEa_Kp6GPKWYyhgVHJu2JV-vIXncrRdzncAF9rzUNvZX_3hq76a_uVWsA4Zo3_QZuQ5Yai5uR9Xbtv7-f_XoxJgQHPkP_W7MZLE2Rp_ZKqJR8FXza8jZki4HeVDJNmFrMslyzkuO1BQhDIDi0a1MIe2H2usDfnMpQ6QUuYxYmQ9IVvvfEUgg--NBxRvqrcg-GXVHkB"/>
                <?php endif; ?>
            </div>

            <!-- Floating Widgets -->
            <?php if (!empty($float_card_1_title)): ?>
                <div class="absolute -top-12 -right-12 z-20 liquid-glass p-7 rounded-[2rem] animate-bounce shadow-2xl border-white/70" style="animation-duration: 5s;">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 bg-surface-container-high/60 backdrop-blur-xl rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-3xl"><?php echo htmlspecialchars($float_card_1_icon); ?></span>
                        </div>
                        <div>
                            <p class="font-bold text-on-surface text-lg"><?php echo htmlspecialchars($float_card_1_title); ?></p>
                            <p class="text-label-sm text-on-surface-variant"><?php echo htmlspecialchars($float_card_1_desc); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($float_card_2_title)): ?>
                <div class="absolute bottom-32 -left-20 z-20 liquid-glass p-7 rounded-[2rem] animate-bounce shadow-2xl border-white/70" style="animation-duration: 7s;">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 bg-primary-fixed/40 backdrop-blur-xl rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-3xl"><?php echo htmlspecialchars($float_card_2_icon); ?></span>
                        </div>
                        <div>
                            <p class="font-bold text-on-surface text-lg"><?php echo htmlspecialchars($float_card_2_title); ?></p>
                            <p class="text-label-sm text-on-surface-variant"><?php echo htmlspecialchars($float_card_2_desc); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Quick Access Panel (Bottom Overlap) -->
<section class="pb-24 relative z-20 -mt-10 lg:-mt-24 px-margin-desktop max-w-container-max mx-auto reveal-on-scroll" style="transition-delay: 300ms;">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        
        <!-- Card 1 -->
        <div onclick="if(typeof openContactModal === 'function') { openContactModal(); } else { window.location.hash = '#contact'; }" class="liquid-glass p-10 rounded-[2.5rem] hover:scale-[1.03] hover:-translate-y-2 active:scale-[0.98] transition-all duration-500 group cursor-pointer border-white/60 soft-shadow">
            <div class="w-16 h-16 bg-surface-container/50 rounded-2xl flex items-center justify-center mb-8 group-hover:glossy-primary transition-all duration-500 shadow-inner">
                <span class="material-symbols-outlined text-primary group-hover:text-white text-3xl">calendar_month</span>
            </div>
            <h3 class="font-headline-lg text-[26px] mb-3">Online Randevu</h3>
            <p class="text-on-surface-variant/80 mb-8 leading-relaxed">Dilediğiniz doktordan anında randevu oluşturun.</p>
            <div class="flex items-center gap-2 text-primary font-bold group-hover:gap-5 transition-all duration-300">
                Hemen Başla <span class="material-symbols-outlined">arrow_forward</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="glossy-primary p-10 rounded-[2.5rem] hover:scale-[1.03] hover:-translate-y-2 active:scale-[0.98] transition-all duration-500 group cursor-pointer shadow-[0_40px_80px_-20px_rgba(87,94,114,0.3)]">
            <div class="w-16 h-16 bg-white/20 backdrop-blur-xl rounded-2xl flex items-center justify-center mb-8 shadow-inner">
                <span class="material-symbols-outlined text-on-primary text-3xl">lab_profile</span>
            </div>
            <h3 class="font-headline-lg text-[26px] mb-3 text-on-primary">Laboratuvar Sonuçları</h3>
            <p class="text-on-primary/80 mb-8 leading-relaxed">Tahlil sonuçlarınıza hızlıca online erişim sağlayın.</p>
            <div class="flex items-center gap-2 text-on-primary font-bold group-hover:gap-5 transition-all duration-300">
                Sonuçları Gör <span class="material-symbols-outlined">arrow_forward</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div onclick="if(typeof openContactModal === 'function') { openContactModal(); } else { window.location.hash = '#contact'; }" class="liquid-glass p-10 rounded-[2.5rem] hover:scale-[1.03] hover:-translate-y-2 active:scale-[0.98] transition-all duration-500 group cursor-pointer border-white/60 soft-shadow">
            <div class="w-16 h-16 bg-surface-container/50 rounded-2xl flex items-center justify-center mb-8 group-hover:glossy-primary transition-all duration-500 shadow-inner">
                <span class="material-symbols-outlined text-primary group-hover:text-white text-3xl">forum</span>
            </div>
            <h3 class="font-headline-lg text-[26px] mb-3">Soru Sor</h3>
            <p class="text-on-surface-variant/80 mb-8 leading-relaxed">Merak ettiğiniz konularda uzmanlarımıza danışın.</p>
            <div class="flex items-center gap-2 text-primary font-bold group-hover:gap-5 transition-all duration-300">
                Soru Gönder <span class="material-symbols-outlined">arrow_forward</span>
            </div>
        </div>

    </div>
</section>
