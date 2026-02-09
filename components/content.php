<?php
$data = $section['data'];
$align = $data['align'] ?? 'left';
$order = ($align === 'right') ? 'order-last' : 'order-first';
$textOrder = ($align === 'right') ? 'order-first' : 'order-last';
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="relative <?php echo $order; ?>">
                <?php if(!empty($data['image'])): ?>
                <div class="relative rounded-2xl overflow-hidden shadow-xl bg-gray-50 flex items-center justify-center">
                    <img src="<?php echo $data['image']; ?>" alt="<?php echo $data['title']; ?>" class="w-full h-auto max-h-[500px] object-contain">
                </div>
                <?php endif; ?>
            </div>

            <div class="<?php echo $textOrder; ?>">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mb-6 break-words"><?php echo $data['title']; ?></h2>
                <div class="prose prose-lg text-gray-600 break-words">
                    <?php echo $data['content']; ?>
                </div>
            </div>

        </div>
    </div>
</section>
