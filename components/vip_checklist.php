<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-secondary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-extrabold mb-4"><?php echo $data['title']; ?></h2>
        <?php if(!empty($data['content'])): ?>
        <p class="text-blue-200 text-xl mb-12"><?php echo $data['content']; ?></p>
        <?php endif; ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto text-left">
            <?php foreach(($data['items'] ?? []) as $item): ?>
            <div class="flex items-center bg-white/10 backdrop-blur-sm p-4 rounded-lg border border-white/20">
                <i class="fas fa-check text-green-400 mr-4 text-xl"></i>
                <span class="font-medium"><?php echo $item['text']; ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-12">
            <a href="<?php echo $data['cta_link']; ?>" class="inline-block bg-white text-primary font-bold py-4 px-10 rounded-full hover:bg-gray-100 transition duration-300 shadow-xl text-lg">
                <?php echo $data['cta_text']; ?>
            </a>
        </div>
    </div>
</section>
