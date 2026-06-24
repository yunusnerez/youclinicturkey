<?php
$data = $section['data'];
$items = isset($data['items']) ? array_values($data['items']) : [];
$align = $data['align'] ?? 'left';
$sectionId = $section['id'];

// Alignment classes mapping
$textColClass = 'lg:col-span-5';
$sliderColClass = 'lg:col-span-7 flex justify-center pt-12';

if ($align === 'right') {
    $textColClass = 'lg:col-span-5 lg:order-last';
    $sliderColClass = 'lg:col-span-7 lg:order-first flex justify-center pt-12';
}
?>
<section id="<?php echo $sectionId; ?>" class="py-20 bg-gray-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <?php if ($align === 'center'): ?>
            <!-- Stacked Centered Layout -->
            <div class="max-w-3xl mx-auto text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-4">
                    <?php echo htmlspecialchars($data['title'] ?? ''); ?>
                </h2>
                <?php if (!empty($data['content'])): ?>
                    <p class="text-lg text-gray-500 break-words leading-relaxed"><?php echo nl2br(htmlspecialchars($data['content'])); ?></p>
                <?php endif; ?>
            </div>
            
            <div class="max-w-xl mx-auto pt-12">
                <?php render_stacked_cards($sectionId, $items); ?>
            </div>

        <?php else: ?>
            <!-- Two-Column Grid Layout (Left / Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <!-- Text Column -->
                <div class="<?php echo $textColClass; ?>">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-6">
                        <?php echo htmlspecialchars($data['title'] ?? ''); ?>
                    </h2>
                    <?php if (!empty($data['content'])): ?>
                        <div class="text-lg text-gray-500 mb-8 break-words leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($data['content'])); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Slider Column -->
                <div class="<?php echo $sliderColClass; ?> w-full">
                    <?php render_stacked_cards($sectionId, $items); ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php
// Function to render the 3D stacked cards layout
function render_stacked_cards($sectionId, $items) {
    if (empty($items)) {
        echo '<div class="py-12 text-center text-gray-400 border border-dashed rounded-2xl bg-white w-full max-w-[440px]">No cases added yet. Please add cases in the admin panel.</div>';
        return;
    }
    
    $hasMultiple = count($items) > 1;
    ?>
    <div class="relative w-full max-w-[440px] aspect-[4/3] before-after-stack-container" id="ba-stack-<?php echo $sectionId; ?>">
        <?php foreach ($items as $idx => $item): 
            $img = $item['image'] ?? '';
            if (empty($img)) $img = 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&q=80&w=800';
        ?>
            <div class="absolute inset-0 w-full h-full rounded-2xl overflow-hidden shadow-2xl transition-all duration-700 ease-in-out before-after-stack-card opacity-0 pointer-events-none" 
                 data-index="<?php echo $idx; ?>"
                 style="transform-origin: bottom center;">
                
                <!-- Card content -->
                <div class="relative w-full h-full bg-gray-950">
                    <!-- Blurred Background Layer -->
                    <img src="<?php echo htmlspecialchars($img); ?>" class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-30 pointer-events-none">
                    
                    <!-- Main Image Layer (Contained to preserve before/after side-by-side layout) -->
                    <img src="<?php echo htmlspecialchars($img); ?>" class="relative z-10 w-full h-full object-contain pointer-events-none" alt="<?php echo htmlspecialchars($item['title'] ?? 'Comparison Case'); ?>">
                    
                    <!-- Case Title Overlay (minimal glassmorphic box at bottom) -->
                    <?php if (!empty($item['title'])): ?>
                        <div class="absolute bottom-0 inset-x-0 p-5 bg-gradient-to-t from-black/85 via-black/40 to-transparent text-white pt-12 z-20">
                            <div class="flex items-center justify-between">
                                <h4 class="font-bold text-sm sm:text-base tracking-wide truncate pr-4"><?php echo htmlspecialchars($item['title']); ?></h4>
                                <span class="flex-shrink-0 text-[10px] font-bold text-primary bg-white/10 backdrop-blur-md px-2.5 py-1 rounded-full uppercase tracking-wider border border-white/10">Case <?php echo ($idx + 1); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
    <?php
}
?>

<style>
    /* 3D Stack Card Swiping Animations */
    .before-after-stack-card {
        transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.8s ease, filter 0.8s ease !important;
    }
    
    .before-after-stack-card.swipe-out-right {
        animation: baSwipeOut 0.8s cubic-bezier(0.25, 1, 0.5, 1) forwards !important;
        z-index: 40 !important;
        pointer-events: none !important;
        transition: none !important;
    }

    @keyframes baSwipeOut {
        0% {
            transform: translate(0, 0) scale(1) rotate(0deg);
            filter: blur(0px);
            opacity: 1;
        }
        40% {
            transform: translate(140px, -20px) scale(0.95) rotate(8deg);
            filter: blur(1px);
            opacity: 0.8;
        }
        100% {
            transform: translate(0, 30px) scale(0.8) rotate(0deg);
            filter: blur(6px);
            opacity: 0;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sectionId = '<?php echo $sectionId; ?>';
        const container = document.getElementById('ba-stack-' + sectionId);
        if (!container) return;

        const cards = Array.from(container.querySelectorAll('.before-after-stack-card'));
        const total = cards.length;
        if (total === 0) return;

        let activeIdx = 0;
        let timer = null;

        function updateStack() {
            cards.forEach((card, idx) => {
                let diff = idx - activeIdx;
                
                // Wrap around for carousel behavior
                if (diff < 0) {
                    diff += total;
                }

                // Remove existing cursor classes
                card.classList.remove('cursor-pointer');
                card.className = "absolute inset-0 w-full h-full rounded-2xl overflow-hidden shadow-2xl before-after-stack-card pointer-events-none";

                if (diff === 0) {
                    // Front Card
                    card.style.transform = 'translateY(0px) scale(1)';
                    card.style.opacity = '1';
                    card.style.filter = 'blur(0px)';
                    card.style.zIndex = '30';
                    card.classList.remove('pointer-events-none');
                    card.classList.add('cursor-pointer');
                } else if (diff === 1 && total > 1) {
                    // Middle Card (Behind Front)
                    card.style.transform = 'translateY(-24px) scale(0.92)';
                    card.style.opacity = '0.6';
                    card.style.filter = 'blur(2px)';
                    card.style.zIndex = '20';
                    card.classList.remove('pointer-events-none');
                    card.classList.add('cursor-pointer');
                } else if (diff === 2 && total > 2) {
                    // Back Card (Behind Middle)
                    card.style.transform = 'translateY(-48px) scale(0.84)';
                    card.style.opacity = '0.25';
                    card.style.filter = 'blur(4px)';
                    card.style.zIndex = '10';
                } else {
                    // Hidden Cards (in the background)
                    card.style.transform = 'translateY(20px) scale(0.8)';
                    card.style.opacity = '0';
                    card.style.filter = 'blur(6px)';
                    card.style.zIndex = '0';
                }
            });
        }

        function next() {
            if (total <= 1) return;
            
            const currentCard = cards[activeIdx];
            currentCard.classList.add('swipe-out-right');

            setTimeout(() => {
                activeIdx = (activeIdx + 1) % total;
                updateStack();
                
                setTimeout(() => {
                    currentCard.classList.remove('swipe-out-right');
                }, 550);
            }, 250);
        }

        function startAutoplay() {
            stopAutoplay();
            if (total > 1) {
                timer = setInterval(next, 3800); // 3.8s intervals
            }
        }

        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        // Add swipe/click actions to cards
        cards.forEach((card, idx) => {
            card.addEventListener('click', () => {
                let diff = idx - activeIdx;
                if (diff < 0) diff += total;

                if (diff <= 1) { // Click front or middle card to flip to next card
                    next();
                    startAutoplay(); // Reset autoplay timer on user click
                }
            });
        });

        // Pause on hover
        container.addEventListener('mouseenter', stopAutoplay);
        container.addEventListener('mouseleave', startAutoplay);

        // Initial launch
        updateStack();
        startAutoplay();
    });
</script>
