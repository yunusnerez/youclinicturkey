<?php
$data = $section['data'] ?? [];
$tag = $data['tag'] ?? 'DÖNÜŞÜMLER';
$title = $data['title'] ?? 'Eşsiz Değişim Hikayeleri';
$content = $data['content'] ?? '';
$items = isset($data['items']) ? array_values($data['items']) : [];
$sectionId = $section['id'];
?>

<section id="<?php echo $sectionId; ?>" class="py-section-gap px-margin-desktop bg-background overflow-hidden relative">
    <!-- Subtle Ambient Glow -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-5xl mx-auto relative z-10">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-16 reveal-on-scroll">
            <?php if (!empty($tag)): ?>
                <span class="inline-block font-label-sm text-primary tracking-[0.3em] uppercase mb-6"><?php echo htmlspecialchars($tag); ?></span>
            <?php endif; ?>
            
            <?php if (!empty($title)): ?>
                <h2 class="font-display-xl text-3xl md:text-5xl lg:text-6xl text-on-surface leading-[1.1] mb-8">
                    <?php echo $title; ?>
                </h2>
            <?php endif; ?>
            
            <?php if (!empty($content)): ?>
                <div class="font-body-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed text-base">
                    <?php echo $content; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Carousel -->
        <div class="reveal-on-scroll relative px-2 sm:px-4" style="transition-delay: 200ms;" id="ethereal-carousel-container-<?php echo $sectionId; ?>">
            <?php if (empty($items)): ?>
                <div class="py-16 text-center text-on-surface-variant border border-dashed border-outline-variant/20 rounded-2xl bg-surface-container-low w-full">
                    Henüz vaka eklenmedi. Lütfen yönetim panelinden vaka ekleyin.
                </div>
            <?php else: ?>
                
                <!-- Unified Glass Frame -->
                <div class="relative overflow-hidden w-full rounded-[3rem] liquid-glass border-white/60 shadow-2xl p-4 sm:p-8 backdrop-blur-xl">
                    
                    <!-- Track -->
                    <div id="ethereal-carousel-track-<?php echo $sectionId; ?>" class="ethereal-carousel-track flex w-full">
                        
                        <?php foreach ($items as $idx => $item): 
                            $before_img = $item['before_image'] ?? '';
                            $after_img = $item['after_image'] ?? '';
                            if (empty($before_img)) $before_img = 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&q=80&w=800';
                            if (empty($after_img)) $after_img = 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&q=80&w=800';
                        ?>
                            <!-- Slide Item -->
                            <div class="ethereal-carousel-slide-<?php echo $sectionId; ?> w-full flex-shrink-0 grid grid-cols-2 gap-4 sm:gap-8 relative select-none <?php echo $idx === 0 ? 'active' : ''; ?>">
                                
                                <!-- BEFORE IMAGE -->
                                <div class="relative aspect-[3/4] sm:aspect-[4/3] rounded-2xl overflow-hidden shadow-xl border border-white/30 bg-surface-container-low">
                                    <img src="<?php echo htmlspecialchars($before_img); ?>" class="w-full h-full object-cover select-none ethereal-zoom-img" alt="Before">
                                    <span class="absolute bottom-4 left-4 bg-black/75 text-white text-[10px] font-bold px-3 py-1.5 rounded-md backdrop-blur-md uppercase tracking-widest border border-white/5 select-none">ÖNCE</span>
                                </div>

                                <!-- AFTER IMAGE -->
                                <div class="relative aspect-[3/4] sm:aspect-[4/3] rounded-2xl overflow-hidden shadow-xl border border-white/30 bg-surface-container-low">
                                    <img src="<?php echo htmlspecialchars($after_img); ?>" class="w-full h-full object-cover select-none ethereal-zoom-img" alt="After">
                                    <span class="absolute bottom-4 right-4 bg-primary text-white text-[10px] font-bold px-3 py-1.5 rounded-md backdrop-blur-md uppercase tracking-widest select-none">SONRA</span>
                                </div>

                                <!-- Divider -->
                                <div class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[1px] bg-gradient-to-b from-transparent via-primary/25 to-transparent pointer-events-none hidden sm:block">
                                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 rounded-full border border-primary/20 bg-background text-primary flex items-center justify-center shadow-lg backdrop-blur-md">
                                        <span class="material-symbols-outlined text-[14px] select-none text-primary/80">flare</span>
                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Case Title Display -->
                <div class="text-center mt-12 relative overflow-hidden h-10">
                    <?php foreach ($items as $idx => $item): ?>
                        <div class="ethereal-title-slide-<?php echo $sectionId; ?> absolute inset-x-0 transition-all duration-700 <?php echo $idx === 0 ? 'opacity-100 translate-y-0 block' : 'opacity-0 translate-y-4 hidden'; ?>"
                             id="ethereal-title-slide-<?php echo $sectionId; ?>-<?php echo $idx; ?>">
                            <h4 class="font-headline-md text-xl md:text-2xl text-on-surface tracking-wide">
                                <?php echo htmlspecialchars($item['title'] ?? 'Tedavi Karşılaştırması'); ?>
                            </h4>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($items) > 1): ?>
                    <!-- Navigation Arrows -->
                    <button onclick="prevEtherealCase('<?php echo $sectionId; ?>')" class="absolute top-[42%] -left-2 sm:-left-16 -translate-y-1/2 w-11 h-11 rounded-full border border-white/50 bg-background/90 text-on-surface flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-all z-20 shadow-lg" aria-label="Önceki vaka">
                        <span class="material-symbols-outlined text-base">west</span>
                    </button>
                    <button onclick="nextEtherealCase('<?php echo $sectionId; ?>')" class="absolute top-[42%] -right-2 sm:-right-16 -translate-y-1/2 w-11 h-11 rounded-full border border-white/50 bg-background/90 text-on-surface flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-all z-20 shadow-lg" aria-label="Sonraki vaka">
                        <span class="material-symbols-outlined text-base">east</span>
                    </button>

                    <!-- Navigation Dots -->
                    <div class="flex justify-center gap-3 mt-10">
                        <?php foreach ($items as $idx => $item): ?>
                            <button onclick="setEtherealActive(<?php echo $idx; ?>, '<?php echo $sectionId; ?>')" 
                                    class="ethereal-carousel-dot-<?php echo $sectionId; ?> h-1 bg-primary <?php echo $idx === 0 ? 'w-16 opacity-100' : 'w-10 opacity-20'; ?> transition-all duration-500 rounded-full"
                                    aria-label="Vaka <?php echo $idx + 1; ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CSS & JS -->
<style>
    #<?php echo $sectionId; ?> .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
    }
    #<?php echo $sectionId; ?> .ethereal-carousel-track {
        transition: transform 1.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    #<?php echo $sectionId; ?> .ethereal-zoom-img {
        transition: transform 12s cubic-bezier(0.16, 1, 0.3, 1);
        transform: scale(1);
    }
    #<?php echo $sectionId; ?> .active .ethereal-zoom-img {
        transform: scale(1.06);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sectionId = '<?php echo $sectionId; ?>';
    const totalItems = <?php echo count($items); ?>;
    if (totalItems <= 1) return;

    let activeIdx = 0;
    let timer = null;

    function next() {
        activeIdx = (activeIdx + 1) % totalItems;
        setEtherealActive(activeIdx, sectionId);
    }

    function startTimer() {
        stopTimer();
        timer = setInterval(next, 6000);
    }

    function stopTimer() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    const container = document.getElementById('ethereal-carousel-container-' + sectionId);
    if (container) {
        container.addEventListener('mouseenter', stopTimer);
        container.addEventListener('mouseleave', startTimer);
    }

    window.nextEtherealCase = function(sId) {
        if (sId !== sectionId) return;
        activeIdx = (activeIdx + 1) % totalItems;
        setEtherealActive(activeIdx, sectionId);
        startTimer();
    };

    window.prevEtherealCase = function(sId) {
        if (sId !== sectionId) return;
        activeIdx = (activeIdx - 1 + totalItems) % totalItems;
        setEtherealActive(activeIdx, sectionId);
        startTimer();
    };

    window.setEtherealActive = function(idx, sId) {
        if (sId !== sectionId) return;
        activeIdx = idx;
        
        const track = document.getElementById('ethereal-carousel-track-' + sectionId);
        if (track) {
            track.style.transform = `translateX(-${idx * 100}%)`;
        }

        const slides = document.querySelectorAll('.ethereal-carousel-slide-' + sectionId);
        slides.forEach((slide, sIdx) => {
            if (sIdx === idx) {
                slide.classList.add('active');
            } else {
                slide.classList.remove('active');
            }
        });

        const titles = document.querySelectorAll('.ethereal-title-slide-' + sectionId);
        titles.forEach((title, tIdx) => {
            if (tIdx === idx) {
                title.classList.remove('hidden', 'opacity-0', 'translate-y-4');
                title.classList.add('block', 'opacity-100', 'translate-y-0');
            } else {
                title.classList.add('hidden', 'opacity-0', 'translate-y-4');
                title.classList.remove('block', 'opacity-100', 'translate-y-0');
            }
        });

        const dots = document.querySelectorAll('.ethereal-carousel-dot-' + sectionId);
        dots.forEach((dot, dIdx) => {
            if (dIdx === idx) {
                dot.classList.remove('opacity-20', 'w-10');
                dot.classList.add('opacity-100', 'w-16');
            } else {
                dot.classList.add('opacity-20', 'w-10');
                dot.classList.remove('opacity-100', 'w-16');
            }
        });
    };

    startTimer();
});
</script>
