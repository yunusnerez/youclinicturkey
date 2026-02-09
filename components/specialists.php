<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-gray-900"><?php echo $data['title']; ?></h2>
            <?php if(!empty($data['content'])): ?>
            <p class="mt-4 text-xl text-gray-500 break-words max-w-2xl mx-auto"><?php echo $data['content']; ?></p>
            <?php endif; ?>
        </div>
        
        <div class="flex flex-wrap justify-center gap-8">
            <?php foreach(($data['items'] ?? []) as $item): ?>
            <div class="w-full sm:w-[calc(50%-2rem)] lg:w-[calc(25%-2rem)] bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden group">
                <div class="aspect-[3/4] bg-gray-200 relative overflow-hidden w-full">
                    <?php if(!empty($item['image'])): ?>
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                        <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                            <i class="fas fa-user-md text-6xl"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($item['name']); ?></h3>
                    <p class="text-primary font-medium"><?php echo htmlspecialchars($item['role']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
