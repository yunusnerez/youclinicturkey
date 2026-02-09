<?php
$data = $section['data'];
$align = $data['align'] ?? 'center';
$bg_color = $data['bg_color'] ?? 'bg-white';
$btn_style = $data['style'] ?? 'primary';

$alignClass = match($align) {
    'left' => 'text-left',
    'right' => 'text-right',
    default => 'text-center'
};

$btnClass = match($btn_style) {
    'outline' => 'bg-transparent border-2 border-primary text-primary hover:bg-primary hover:text-white',
    'secondary' => 'bg-gray-800 text-white hover:bg-gray-900',
    'green' => 'bg-green-600 text-white hover:bg-green-700',
    'red' => 'bg-red-600 text-white hover:bg-red-700',
    'yellow' => 'bg-yellow-500 text-white hover:bg-yellow-600',
    'light' => 'bg-white text-gray-900 hover:bg-gray-100 shadow-md',
    default => 'bg-primary text-white hover:opacity-90' // primary
};
?>
<section id="<?php echo $section['id']; ?>" class="py-12 <?php echo $bg_color; ?>">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 <?php echo $alignClass; ?>">
        <?php if(!empty($data['title'])): ?>
            <h2 class="text-2xl font-bold text-gray-900 mb-6"><?php echo $data['title']; ?></h2>
        <?php endif; ?>
        
        <a href="<?php echo $data['link']; ?>" class="<?php echo $btnClass; ?> font-bold py-4 px-10 rounded-full transition duration-300 transform hover:scale-105 inline-block text-lg shadow-lg">
            <?php echo $data['text']; ?>
        </a>
    </div>
</section>
