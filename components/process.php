<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-gray-900"><?php echo $data['title']; ?></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php $i = 1; $total = count($data['items'] ?? []); ?>
            <?php foreach(($data['items'] ?? []) as $item): ?>
            <div class="relative text-center">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-full bg-primary text-white text-2xl font-bold font-mono shadow-lg relative z-10">
                    <?php echo $i; ?>
                </div>
                <?php if($i < $total): ?>
                <div class="hidden lg:block absolute top-8 left-1/2 w-full h-1 bg-gray-200 -z-0"></div>
                <?php endif; ?>
                <h3 class="text-lg font-bold text-gray-900 mb-2 break-words"><?php echo $item['title']; ?></h3>
                <p class="text-gray-500 text-sm break-words"><?php echo $item['text']; ?></p>
            </div>
            <?php $i++; endforeach; ?>
        </div>
        
        <?php if(!empty($data['cta_text'])): ?>
        <div class="mt-16 text-center">
            <a href="<?php echo $data['cta_link']; ?>" class="inline-block bg-primary text-white font-bold py-3 px-8 rounded-full hover:opacity-90 transition shadow-lg transform hover:scale-105">
                <?php echo $data['cta_text']; ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>
