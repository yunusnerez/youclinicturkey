<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="relative h-screen flex items-center justify-center text-white bg-cover bg-center" style="background-image: url('<?php echo $data['bg_image']; ?>');">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <h1 class="text-5xl md:text-6xl font-bold mb-6"><?php echo $data['title']; ?></h1>
        <p class="text-xl md:text-2xl mb-8 text-gray-200"><?php echo $data['subtitle']; ?></p>
        <?php if(!empty($data['button_text'])): ?>
        <a href="<?php echo $data['button_link']; ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105 inline-block">
            <?php echo $data['button_text']; ?>
        </a>
        <?php endif; ?>
    </div>
</section>
