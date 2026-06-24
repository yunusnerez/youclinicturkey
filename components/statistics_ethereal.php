<?php
$data = $section['data'] ?? [];
$items = $data['items'] ?? [];
?>

<!-- Statistics Section -->
<section id="<?php echo $section['id']; ?>" class="py-28 glossy-primary relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-white/10 rounded-full blur-3xl -mr-64 -mt-64"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-primary-fixed/20 rounded-full blur-3xl -ml-64 -mb-64"></div>
    </div>
    <div class="px-margin-desktop max-w-container-max mx-auto relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-16 text-center">
            <?php 
            foreach ($items as $idx => $item): 
                $val = $item['value'] ?? '';
                $lbl = $item['label'] ?? '';
                if (empty($val)) continue;
            ?>
                <div class="space-y-4 group reveal-on-scroll" style="transition-delay: <?php echo $idx * 100; ?>ms;">
                    <h2 class="text-6xl font-black text-white group-hover:scale-110 transition-transform duration-500"><?php echo htmlspecialchars($val); ?></h2>
                    <p class="text-white/80 font-label-md uppercase tracking-[0.2em] text-sm"><?php echo htmlspecialchars($lbl); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
