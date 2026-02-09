<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="bg-secondary py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <?php foreach(($data['items'] ?? []) as $item): ?>
            <div class="flex flex-col items-center justify-center">
                <i class="<?php echo $item['icon']; ?> text-3xl text-white/70 mb-2"></i>
                <span class="text-white font-medium text-sm md:text-base"><?php echo $item['text']; ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
