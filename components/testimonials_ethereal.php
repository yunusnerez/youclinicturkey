<?php
$data = $section['data'] ?? [];
$items = isset($data['items']) ? array_values($data['items']) : [];
?>

<!-- Testimonials Section -->
<section id="<?php echo $section['id']; ?>" class="py-section-gap bg-background relative overflow-hidden">
    <!-- Decortative background text -->
    <div class="absolute top-0 left-0 w-full h-full opacity-[0.02] pointer-events-none select-none z-0">
        <p class="text-[30vw] font-headline-lg whitespace-nowrap leading-none absolute -left-1/4 top-1/2 -translate-y-1/2">FEEDBACK</p>
    </div>
    
    <div class="max-w-5xl mx-auto px-margin-desktop text-center relative z-10 reveal-on-scroll">
        <span class="font-label-sm text-primary mb-16 inline-block tracking-[0.5em] uppercase">Geri Bildirimler</span>
        
        <!-- Glass Slider Frame -->
        <div class="relative overflow-hidden w-full liquid-glass rounded-[3rem] p-10 md:p-16 border-white/60 shadow-xl backdrop-blur-xl">
            <div id="testimonials-slider-<?php echo $section['id']; ?>" class="flex transition-transform duration-700 ease-in-out">
                <?php foreach ($items as $idx => $item): 
                    $text = $item['text'] ?? '';
                    $name = $item['name'] ?? '';
                    $role = $item['role'] ?? '';
                    $img = $item['image'] ?? '';
                ?>
                    <div class="w-full flex-shrink-0 px-4 flex flex-col items-center">
                        <h3 class="font-display-xl text-2xl md:text-4xl italic leading-tight text-on-surface mb-12 max-w-3xl">
                            "<?php echo htmlspecialchars($text); ?>"
                        </h3>
                        
                        <div class="flex flex-col items-center gap-6">
                            <!-- Avatar with border and glow -->
                            <div class="w-24 h-24 p-1 border-2 border-white/60 bg-surface-container rounded-full overflow-hidden shadow-lg">
                                <?php if (!empty($img)): ?>
                                    <img alt="<?php echo htmlspecialchars($name); ?>" class="w-full h-full object-cover rounded-full" src="<?php echo htmlspecialchars($img); ?>"/>
                                <?php endif; ?>
                            </div>
                            <div class="text-center">
                                <p class="font-headline-md text-2xl mb-1 text-on-surface font-bold"><?php echo htmlspecialchars($name); ?></p>
                                <p class="font-label-sm text-on-surface-variant uppercase tracking-widest text-xs"><?php echo htmlspecialchars($role); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php if (count($items) > 1): ?>
            <!-- Pagination Indicators -->
            <div class="flex justify-center gap-4 mt-12">
                <?php foreach ($items as $idx => $item): ?>
                    <button onclick="setTestimonialActive(<?php echo $idx; ?>, '<?php echo $section['id']; ?>')" 
                            class="testimonial-dot-<?php echo $section['id']; ?> w-12 h-1.5 bg-primary <?php echo $idx === 0 ? 'opacity-100' : 'opacity-20'; ?> transition-all duration-300 rounded-full"
                            aria-label="Slide <?php echo $idx + 1; ?>">
                    </button>
                <?php endforeach; ?>
            </div>
            
            <script>
                function setTestimonialActive(index, sectionId) {
                    const slider = document.getElementById('testimonials-slider-' + sectionId);
                    if (!slider) return;
                    slider.style.transform = `translateX(-${index * 100}%)`;
                    
                    const dots = document.querySelectorAll('.testimonial-dot-' + sectionId);
                    dots.forEach((dot, idx) => {
                        if (idx === index) {
                            dot.classList.remove('opacity-20');
                            dot.classList.add('opacity-100');
                        } else {
                            dot.classList.add('opacity-20');
                            dot.classList.remove('opacity-100');
                        }
                    });
                }
                
                // Auto slide logic
                document.addEventListener('DOMContentLoaded', () => {
                    let currentIndex = 0;
                    const itemsCount = <?php echo count($items); ?>;
                    const sectionId = '<?php echo $section['id']; ?>';
                    
                    setInterval(() => {
                        currentIndex = (currentIndex + 1) % itemsCount;
                        setTestimonialActive(currentIndex, sectionId);
                    }, 7000);
                });
            </script>
        <?php endif; ?>
    </div>
</section>
