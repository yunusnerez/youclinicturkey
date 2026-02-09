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
        
        <?php if(($data['layout'] ?? 'grid') === 'slider'): ?>
            <!-- Slider Layout -->
            <div class="relative group/slider">
                <!-- Nav Buttons -->
                <button onclick="document.getElementById('slider-<?php echo $section['id']; ?>').scrollBy({left: -320, behavior: 'smooth'})" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white/90 shadow-lg rounded-full w-12 h-12 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition md:opacity-0 md:group-hover/slider:opacity-100">
                    <i class="fas fa-chevron-left text-xl"></i>
                </button>
                <button onclick="document.getElementById('slider-<?php echo $section['id']; ?>').scrollBy({left: 320, behavior: 'smooth'})" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white/90 shadow-lg rounded-full w-12 h-12 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition md:opacity-0 md:group-hover/slider:opacity-100">
                    <i class="fas fa-chevron-right text-xl"></i>
                </button>

                <!-- Slider Container -->
                <div id="slider-<?php echo $section['id']; ?>" class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-8 hide-scrollbar" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <?php foreach(($data['items'] ?? []) as $item): 
                        $src = $item['thumbnail']; 
                        $isYoutube = preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $src, $matches);
                        $isInstagram = preg_match('/(?:instagram\.com\/(?:reel|p)\/)([^"&?\/ ]+)/', $src, $instaMatches);
                        $isVideoFile = preg_match('/\.(mp4|webm|ogg|mov)$/i', $src);
                        $aspectClass = $isInstagram ? 'aspect-[9/16]' : 'aspect-video';
                        // Width logic: Mobile full width (minus padding), MD/LG fixed 320px or relative
                    ?>
                    <div class="flex-none w-[85vw] sm:w-[400px] snap-center bg-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="<?php echo $aspectClass; ?> relative bg-black group w-full">
                            <?php if ($isYoutube): ?>
                                <iframe src="https://www.youtube.com/embed/<?php echo $matches[1]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full object-cover"></iframe>
                            <?php elseif ($isInstagram): ?>
                                <iframe src="https://www.instagram.com/reel/<?php echo $instaMatches[1]; ?>/embed" frameborder="0" allowfullscreen class="absolute inset-0 w-full h-full object-cover"></iframe>
                            <?php elseif ($isVideoFile): ?>
                                <video controls class="absolute inset-0 w-full h-full object-cover">
                                    <source src="<?php echo $src; ?>" type="video/mp4">
                                </video>
                            <?php else: ?>
                                <img src="<?php echo $src; ?>" class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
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
                <style>
                    .hide-scrollbar::-webkit-scrollbar { display: none; }
                </style>
            </div>
        <?php else: ?>
            <!-- Grid Layout (Default) -->
            <div class="flex flex-wrap <?php echo $videoAlign; ?> gap-8">
            <?php foreach(($data['items'] ?? []) as $item): 
                $src = $item['thumbnail']; // Using 'thumbnail' key as source for backward compatibility
                $isYoutube = preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $src, $matches);
                $isInstagram = preg_match('/(?:instagram\.com\/(?:reel|p)\/)([^"&?\/ ]+)/', $src, $instaMatches);
                $isVideoFile = preg_match('/\.(mp4|webm|ogg|mov)$/i', $src);
                $aspectClass = $isInstagram ? 'aspect-[9/16]' : 'aspect-video';
            ?>
            <div class="w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-2rem)] bg-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="<?php echo $aspectClass; ?> relative bg-black group w-full">
                    <?php if ($isYoutube): ?>
                        <iframe src="https://www.youtube.com/embed/<?php echo $matches[1]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full object-cover"></iframe>
                    <?php elseif ($isInstagram): ?>
                        <iframe src="https://www.instagram.com/reel/<?php echo $instaMatches[1]; ?>/embed" frameborder="0" allowfullscreen class="absolute inset-0 w-full h-full object-cover"></iframe>
                    <?php elseif ($isVideoFile): ?>
                        <video controls class="absolute inset-0 w-full h-full object-cover">
                            <source src="<?php echo $src; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php else: ?>
                        <!-- Fallback for image only -->
                        <img src="<?php echo $src; ?>" class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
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
        <?php endif; ?>
    </div>
</section>
