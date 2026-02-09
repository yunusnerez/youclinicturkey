<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-blue-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
            <div class="md:w-2/5 bg-gray-50 flex items-center justify-center p-8">
                <div class="relative w-72 h-72 md:w-96 md:h-96 shadow-2xl rounded-full overflow-hidden border-4 border-white">
                    <img src="<?php echo $data['image']; ?>" class="w-full h-full object-cover" style="object-position: 50% 25%;">
                </div>
            </div>
            <div class="p-8 md:p-12 md:w-3/5 flex flex-col justify-center">
                <div class="mb-6 text-primary text-4xl">
                    <i class="fas fa-quote-left"></i>
                </div>
                <blockquote class="text-xl md:text-2xl font-medium text-gray-900 mb-6 font-serif italic leading-relaxed break-words">
                    "<?php echo $data['quote']; ?>"
                </blockquote>
                <div>
                    <div class="font-bold text-gray-900 text-lg"><?php echo $data['name']; ?></div>
                    <div class="text-blue-600"><?php echo $data['role']; ?></div>
                </div>
            </div>
        </div>
    </div>
</section>
