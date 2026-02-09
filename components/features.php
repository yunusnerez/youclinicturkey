<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl"><?php echo $data['title']; ?></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach($data['items'] as $item): ?>
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 text-center group">
                <div class="w-16 h-16 bg-opacity-10 bg-primary text-primary rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                    <i class="fas <?php echo $item['icon']; ?> fa-2x"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 break-words"><?php echo $item['title']; ?></h3>
                <p class="text-gray-600 break-words"><?php echo $item['text']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
