<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php 
        $textAlign = match($data['align'] ?? 'center') {
            'left' => 'text-left',
            'right' => 'text-right',
            default => 'text-center'
        };
        
        $videoAlign = match($data['video_align'] ?? 'center') {
            'start' => 'justify-start',
            'end' => 'justify-end',
            default => 'justify-center'
        };
        ?>
        <div class="<?php echo $textAlign; ?> mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900"><?php echo $data['title']; ?></h2>
            <?php if(!empty($data['content'])): ?>
            <p class="mt-4 text-xl text-gray-500 break-words"><?php echo $data['content']; ?></p>
            <?php endif; ?>
        </div>
        
        <div class="flex flex-wrap <?php echo $videoAlign; ?> gap-8">
            <?php foreach(($data['items'] ?? []) as $item): 
                $src = $item['thumbnail']; // Using 'thumbnail' key as source for backward compatibility
                $isYoutube = preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $src, $matches);
                $isVideoFile = preg_match('/\.(mp4|webm|ogg|mov)$/i', $src);
            ?>
            <div class="w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-2rem)] bg-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="aspect-w-16 aspect-h-9 relative bg-black group">
                    <?php if ($isYoutube): ?>
                        <iframe src="https://www.youtube.com/embed/<?php echo $matches[1]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-full h-64 object-cover"></iframe>
                    <?php elseif ($isVideoFile): ?>
                        <video controls class="w-full h-64 object-cover">
                            <source src="<?php echo $src; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php else: ?>
                        <!-- Fallback for image only -->
                        <img src="<?php echo $src; ?>" class="w-full h-64 object-cover opacity-80 group-hover:opacity-100 transition">
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-16 h-16 bg-white/80 rounded-full flex items-center justify-center pl-1 shadow-lg">
                                 <i class="fas fa-play text-primary text-xl"></i>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-4 bg-white flex-1">
                    <h3 class="font-bold text-lg break-words"><?php echo $item['caption']; ?></h3>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
