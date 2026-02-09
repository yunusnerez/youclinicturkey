<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-gray-900"><?php echo $data['title']; ?></h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach(($data['items'] ?? []) as $item): ?>
            <div class="group relative overflow-hidden rounded-xl shadow-sm hover:shadow-lg transition cursor-pointer aspect-[4/3] bg-gray-200" onclick="openLightbox('<?php echo $item['image']; ?>')">
                <!-- Blurred Background Layer -->
                <img src="<?php echo $item['image']; ?>" class="absolute inset-0 w-full h-full object-cover blur-xl scale-125 opacity-60">
                
                <!-- Main Image Layer (Contained) -->
                <img src="<?php echo $item['image']; ?>" class="relative z-10 w-full h-full object-contain hover:scale-105 transition duration-500">
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center p-4" onclick="closeLightbox()">
        <img id="lightbox-img" src="" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl">
        <button class="absolute top-4 right-4 text-white text-4xl font-bold hover:text-gray-300">&times;</button>
    </div>

    <script>
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.remove('hidden');
            document.getElementById('lightbox').classList.add('flex');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
            document.getElementById('lightbox').classList.remove('flex');
            document.getElementById('lightbox-img').src = '';
            document.body.style.overflow = 'auto'; // Restore scrolling
        }
    </script>
</section>
