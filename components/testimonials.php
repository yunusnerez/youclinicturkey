<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold"><?php echo $data['title']; ?></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach(($data['items'] ?? []) as $item): 
                $stars = isset($item['stars']) ? (int)$item['stars'] : 5;
            ?>
            <div class="bg-white/10 backdrop-blur-sm p-8 rounded-2xl">
                <?php if ($stars > 0): ?>
                <div class="flex text-yellow-400 mb-4">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <?php if($i <= $stars): ?>
                            <i class="fas fa-star"></i>
                        <?php else: ?>
                            <i class="far fa-star"></i>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
                <p class="text-lg mb-6 leading-relaxed">"<?php echo $item['text']; ?>"</p>
                <div>
                    <h4 class="font-bold text-xl"><?php echo $item['name']; ?></h4>
                    <span class="text-blue-200"><?php echo $item['role']; ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        </div>
        <div class="mt-12 text-center">
            <p class="text-sm text-blue-200 italic opacity-80">Individual experiences may vary. Results are not guaranteed.</p>
        </div>
    </div>
</section>
