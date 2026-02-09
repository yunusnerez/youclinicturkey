<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            
            <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="50,0 100,0 50,100 0,100" />
            </svg>

            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl break-words">
                        <span class="block xl:inline"><?php echo $data['title']; ?></span>
                        <?php if(!empty($data['subtitle_highlight'])): ?>
                        <span class="block text-primary xl:inline"><?php echo $data['subtitle_highlight']; ?></span>
                        <?php endif; ?>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0 break-words">
                        <?php echo $data['description']; ?>
                    </p>
                    
                    <?php if(!empty($data['bullets'])): ?>
                    <ul class="mt-4 space-y-2">
                        <?php foreach($data['bullets'] as $bullet): ?>
                        <li class="flex items-center text-gray-600">
                             <i class="fas fa-check-circle text-primary mr-2"></i> <?php echo $bullet['text']; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start gap-4">
                        <?php if(!empty($data['primary_btn_text'])): ?>
                        <div class="rounded-md shadow">
                            <a href="<?php echo $data['primary_btn_link']; ?>" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:opacity-90 md:py-4 md:text-lg">
                                <?php echo $data['primary_btn_text']; ?>
                            </a>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($data['secondary_btn_text'])): ?>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="<?php echo $data['secondary_btn_link']; ?>" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-green-700 bg-green-100 hover:bg-green-200 md:py-4 md:text-lg">
                                <i class="fab fa-whatsapp mr-2"></i> <?php echo $data['secondary_btn_text']; ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-gray-50 flex items-center justify-center">
        <img class="max-h-full max-w-full object-contain p-4" src="<?php echo $data['image']; ?>" alt="">
    </div>
</section>
