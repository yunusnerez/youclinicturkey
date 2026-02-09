<?php
$data = $section['data'];
$alignKey = $data['align'] ?? 'center';
$alignClass = match($alignKey) {
    'left' => 'text-left',
    'right' => 'text-right',
    default => 'text-center'
};
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 <?php echo $alignClass; ?>">
        <?php if(!empty($data['title'])): ?>
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8"><?php echo htmlspecialchars($data['title']); ?></h2>
        <?php endif; ?>
        
        <div class="prose prose-lg <?php echo ($alignKey === 'center') ? 'mx-auto' : ''; ?> text-gray-500">
            <?php echo $data['content']; ?>
        </div>
    </div>
</section>
