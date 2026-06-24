<?php
$section_id = $section['id'] ?? 'smile-simulator-section';
$data = $section['data'] ?? [];

$align = $data['align'] ?? 'left'; // left, center, right
$items = isset($data['items']) ? array_values($data['items']) : [];

// Editable texts
$tag = $data['tag'] ?? 'AI TECHNOLOGY';
$title = $data['title'] ?? 'Hollywood Smile Simulator';
$description = $data['description'] ?? 'Upload your photo and see your perfect smile in seconds.';

$upload_title = $data['upload_title'] ?? 'Upload Photo';
$upload_desc = $data['upload_desc'] ?? 'Upload a clear, front-facing smiling photo.';
$drag_drop = $data['drag_drop'] ?? 'Drag & Drop';
$click_file = $data['click_file'] ?? 'or click to choose';

$btn_generate = $data['btn_generate'] ?? 'Generate Smile';
$btn_appointment = $data['btn_appointment'] ?? 'Book Appointment';

$label_before = $data['label_before'] ?? 'BEFORE';
$label_after = $data['label_after'] ?? 'AFTER';
$text_processing = $data['text_processing'] ?? 'Designing Smile...';
$text_processing_sub = $data['text_processing_sub'] ?? 'AI is applying Hollywood Smile...';
$text_demo = $data['text_demo'] ?? 'Drag the slider to see the demo. Upload your photo to test.';

// Alignment classes
$container_align = 'items-center text-center';
$card_align = 'mx-auto';
if ($align === 'left') {
    $container_align = 'items-start text-left';
    $card_align = 'mr-auto ml-0';
} elseif ($align === 'right') {
    $container_align = 'items-end text-right';
    $card_align = 'ml-auto mr-0';
}

// Check if we display side-by-side or stacked
$show_cases = ($data['show_cases'] ?? 'no') === 'yes';
$isGrid = ($show_cases && !empty($items) && $align !== 'center');

// Grid Column Classes
$leftColClass = 'lg:col-span-5 w-full flex flex-col';
$rightColClass = 'lg:col-span-7 w-full';

if ($align === 'right') {
    $leftColClass = 'lg:col-span-5 lg:order-last w-full flex flex-col';
    $rightColClass = 'lg:col-span-7 lg:order-first w-full';
}

// Function to render the simulator card widget to avoid duplicates
function render_simulator_widget_card($section_id, $upload_title, $upload_desc, $drag_drop, $click_file, $btn_generate, $btn_appointment, $label_before, $label_after, $text_processing, $text_processing_sub, $text_demo) {
    ?>
    <!-- Dropzone -->
    <div class="liquid-glass rounded-3xl p-6 border-white/60 mb-5 shadow-lg">
        <div class="flex items-center gap-2 mb-2">
            <i class="fas fa-camera text-primary"></i>
            <h3 class="font-bold text-on-surface text-sm"><?php echo htmlspecialchars($upload_title); ?></h3>
        </div>
        <p class="text-on-surface-variant text-xs mb-3"><?php echo htmlspecialchars($upload_desc); ?></p>

        <div id="smile-dropzone-<?php echo $section_id; ?>" class="border-2 border-dashed border-white/40 hover:border-primary bg-surface-container-low/40 rounded-2xl p-8 text-center cursor-pointer transition-all duration-300 relative overflow-hidden group">
            <input type="file" id="smile-file-input-<?php echo $section_id; ?>" class="hidden" accept="image/*">
            <div id="dropzone-prompt-<?php echo $section_id; ?>" class="space-y-2">
                <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto group-hover:scale-110 transition duration-300">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <div>
                    <span class="font-semibold text-on-surface block text-sm"><?php echo htmlspecialchars($drag_drop); ?></span>
                    <span class="text-on-surface-variant text-xs block"><?php echo htmlspecialchars($click_file); ?></span>
                </div>
            </div>
            <div id="dropzone-preview-<?php echo $section_id; ?>" class="hidden absolute inset-0 bg-surface-container-low">
                <img id="uploaded-preview-img-<?php echo $section_id; ?>" src="" class="w-full h-full object-cover">
                <button id="remove-uploaded-btn-<?php echo $section_id; ?>" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white w-7 h-7 rounded-full flex items-center justify-center shadow-md transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Generate Action -->
    <button id="generate-smile-btn-<?php echo $section_id; ?>" disabled class="w-full glossy-primary text-on-primary font-bold py-3.5 px-6 rounded-2xl opacity-50 cursor-not-allowed hover:scale-[1.02] transition-all shadow-xl flex items-center justify-center gap-2 text-sm mb-5">
        <i class="fas fa-magic"></i> <?php echo htmlspecialchars($btn_generate); ?>
    </button>

    <!-- Status Notifications -->
    <div id="simulator-status-<?php echo $section_id; ?>" class="hidden rounded-lg p-3 text-xs font-medium border border-outline-variant/10 text-on-surface mb-4"></div>

    <!-- Slider -->
    <div class="relative w-full aspect-[4/3] rounded-[2rem] shadow-xl border border-white/40 overflow-hidden select-none bg-surface-container-low mb-4 hidden" id="slider-container-<?php echo $section_id; ?>">
        
        <img id="img-before-<?php echo $section_id; ?>" src="uploads/images/smile_demo_before.png" class="absolute inset-0 w-full h-full object-cover pointer-events-none" alt="Before">
        <span class="absolute bottom-3 left-3 bg-black/60 text-white text-[10px] font-bold px-2 py-1 rounded backdrop-blur-sm uppercase z-20"><?php echo htmlspecialchars($label_before); ?></span>

        <div id="img-after-wrapper-<?php echo $section_id; ?>" class="absolute inset-0 w-1/2 h-full overflow-hidden border-r border-white/40 z-10 pointer-events-none">
            <img id="img-after-<?php echo $section_id; ?>" src="uploads/images/smile_demo_after.png" class="absolute inset-0 w-full h-full object-cover pointer-events-none" alt="After" style="width: 100%; max-width: none;">
            <span class="absolute bottom-3 right-3 bg-primary text-black text-[10px] font-bold px-2 py-1 rounded backdrop-blur-sm uppercase z-20"><?php echo htmlspecialchars($label_after); ?></span>
        </div>

        <div id="slider-drag-handle-<?php echo $section_id; ?>" class="absolute top-0 bottom-0 w-0.5 bg-white cursor-ew-resize flex items-center justify-center z-30 shadow" style="left: 50%;">
            <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center shadow-lg border border-white/60 hover:scale-110 active:scale-95 transition-transform duration-150">
                <i class="fas fa-arrows-alt-h text-sm pointer-events-none"></i>
            </div>
        </div>

        <!-- Processing Overlay -->
        <div id="processing-overlay-<?php echo $section_id; ?>" class="hidden absolute inset-0 bg-black/80 backdrop-blur-sm flex-col items-center justify-center text-white z-40 space-y-3">
            <i class="fas fa-circle-notch fa-spin text-3xl text-primary mb-2"></i>
            <h4 class="text-sm font-bold tracking-wide"><?php echo htmlspecialchars($text_processing); ?></h4>
            <p class="text-on-surface-variant text-[10px] animate-pulse text-center px-4"><?php echo htmlspecialchars($text_processing_sub); ?></p>
        </div>
    </div>

    <div class="text-center mb-4 hidden" id="demo-indicator-<?php echo $section_id; ?>">
        <span class="text-[10px] text-on-surface-variant font-medium"><i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($text_demo); ?></span>
    </div>

    <!-- AI Analysis Report Card -->
    <div id="ai-report-card-<?php echo $section_id; ?>" class="hidden liquid-glass border-white/60 rounded-2xl p-5 space-y-2 mb-4">
        <h4 class="font-bold text-primary text-xs flex items-center gap-1.5">
            <i class="fas fa-brain text-primary"></i> AI Analysis
        </h4>
        <p id="ai-report-text-<?php echo $section_id; ?>" class="text-on-surface-variant text-[11px] leading-relaxed italic"></p>
    </div>

    <!-- Footer Actions -->
    <div class="space-y-3">
        <button onclick="if(typeof openContactModal === 'function') { openContactModal(); } else { window.location.hash = '#contact'; }" class="w-full bg-transparent border-2 border-primary text-primary hover:bg-primary hover:text-black font-bold py-3 px-4 rounded-xl transition duration-300 flex items-center justify-center gap-2 text-sm">
            <i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($btn_appointment); ?>
        </button>
    </div>
    <?php
}
?>
<section id="<?php echo $section_id; ?>" class="py-16 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <?php if ($isGrid): ?>
            <!-- Two-Column Side-by-Side Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                
                <!-- Left/Right Column: Simulator Widget -->
                <div class="<?php echo $leftColClass; ?> items-start text-left">
                    <!-- Header -->
                    <div class="mb-8 w-full max-w-md">
                        <?php if($tag): ?>
                            <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full"><?php echo htmlspecialchars($tag); ?></span>
                        <?php endif; ?>
                        <?php if($title): ?>
                            <h2 class="text-2xl md:text-3xl font-extrabold text-on-surface mt-3 mb-2 font-headline-md"><?php echo htmlspecialchars($title); ?></h2>
                        <?php endif; ?>
                        <?php if($description): ?>
                            <p class="text-on-surface-variant text-sm"><?php echo htmlspecialchars($description); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Simulator Widget Card -->
                    <div class="w-full liquid-glass rounded-[2.5rem] p-8 shadow-xl border-white/60">
                        <?php render_simulator_widget_card($section_id, $upload_title, $upload_desc, $drag_drop, $click_file, $btn_generate, $btn_appointment, $label_before, $label_after, $text_processing, $text_processing_sub, $text_demo); ?>
                    </div>
                </div>

                <!-- Right/Left Column: Before/After Cases Stack Slider -->
                <div class="<?php echo $rightColClass; ?> flex flex-col items-center lg:items-start pt-12">
                    <!-- Cases Header (Minimalist) -->
                    <div class="mb-12 text-center lg:text-left w-full">
                        <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full">REAL RESULTS</span>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-on-surface mt-3 mb-2 font-headline-md">Patient Transformations</h2>
                        <p class="text-on-surface-variant text-sm">See the results of our actual treatments. Click cards to rotate.</p>
                    </div>

                    <!-- 3D Stack Container -->
                    <div class="relative w-full max-w-[440px] aspect-[4/3] smile-stack-container" id="smile-stack-<?php echo $section_id; ?>">
                        <?php foreach ($items as $idx => $item): 
                            $img = $item['image'] ?? '';
                            if (empty($img)) continue;
                        ?>
                            <div class="absolute inset-0 w-full h-full rounded-2xl overflow-hidden shadow-2xl transition-all duration-700 ease-in-out smile-stack-card opacity-0 pointer-events-none" 
                                 data-index="<?php echo $idx; ?>"
                                 style="transform-origin: bottom center;">
                                
                                <div class="relative w-full h-full bg-gray-950">
                                    <!-- Blurred Background Layer -->
                                    <img src="<?php echo htmlspecialchars($img); ?>" class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-30 pointer-events-none">
                                    <!-- Main image (contained) -->
                                    <img src="<?php echo htmlspecialchars($img); ?>" class="relative z-10 w-full h-full object-contain pointer-events-none" alt="<?php echo htmlspecialchars($item['title'] ?? ''); ?>">
                                    
                                    <!-- Title Overlay -->
                                    <?php if (!empty($item['title'])): ?>
                                        <div class="absolute bottom-0 inset-x-0 p-5 bg-gradient-to-t from-black/85 via-black/40 to-transparent text-white pt-12 z-20">
                                            <div class="flex items-center justify-between">
                                                <h4 class="font-bold text-xs sm:text-sm tracking-wide truncate pr-4"><?php echo htmlspecialchars($item['title']); ?></h4>
                                                <span class="flex-shrink-0 text-[9px] font-bold text-primary bg-primary/10 backdrop-blur-md px-2 py-0.5 rounded-full uppercase tracking-wider border border-primary/20">Case <?php echo ($idx + 1); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <style>
                    /* 3D Stack Card Swiping Animations for Simulator cases */
                    .smile-stack-card {
                        transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.8s ease, filter 0.8s ease !important;
                    }
                    
                    .smile-stack-card.swipe-out-right {
                        animation: smileSwipeOut 0.8s cubic-bezier(0.25, 1, 0.5, 1) forwards !important;
                        z-index: 40 !important;
                        pointer-events: none !important;
                        transition: none !important;
                    }

                    @keyframes smileSwipeOut {
                        0% {
                            transform: translate(0, 0) scale(1) rotate(0deg);
                            filter: blur(0px);
                            opacity: 1;
                        }
                        40% {
                            transform: translate(140px, -20px) scale(0.95) rotate(8deg);
                            filter: blur(1px);
                            opacity: 0.8;
                        }
                        100% {
                            transform: translate(0, 30px) scale(0.8) rotate(0deg);
                            filter: blur(6px);
                            opacity: 0;
                        }
                    }
                </style>

            </div>
        <?php else: ?>
            <!-- Original Single Column Layout -->
            <div class="flex flex-col <?php echo $container_align; ?>">
                
                <!-- Header -->
                <div class="mb-8 max-w-md">
                    <?php if($tag): ?>
                        <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full"><?php echo htmlspecialchars($tag); ?></span>
                    <?php endif; ?>
                    <?php if($title): ?>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-on-surface mt-3 mb-2 font-headline-md"><?php echo htmlspecialchars($title); ?></h2>
                    <?php endif; ?>
                    <?php if($description): ?>
                        <p class="text-on-surface-variant text-sm"><?php echo htmlspecialchars($description); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Simulator Widget -->
                <div class="w-full max-w-md liquid-glass rounded-[2.5rem] p-8 shadow-xl border-white/60 <?php echo $card_align; ?>">
                    <?php render_simulator_widget_card($section_id, $upload_title, $upload_desc, $drag_drop, $click_file, $btn_generate, $btn_appointment, $label_before, $label_after, $text_processing, $text_processing_sub, $text_demo); ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sid = '<?php echo $section_id; ?>';
    const dropzone = document.getElementById('smile-dropzone-' + sid);
    const fileInput = document.getElementById('smile-file-input-' + sid);
    const dropzonePrompt = document.getElementById('dropzone-prompt-' + sid);
    const dropzonePreview = document.getElementById('dropzone-preview-' + sid);
    const previewImg = document.getElementById('uploaded-preview-img-' + sid);
    const removeBtn = document.getElementById('remove-uploaded-btn-' + sid);
    const generateBtn = document.getElementById('generate-smile-btn-' + sid);
    const statusBox = document.getElementById('simulator-status-' + sid);
    const processingOverlay = document.getElementById('processing-overlay-' + sid);
    const demoIndicator = document.getElementById('demo-indicator-' + sid);
    
    // Slider Elements
    const sliderContainer = document.getElementById('slider-container-' + sid);
    const sliderHandle = document.getElementById('slider-drag-handle-' + sid);
    const afterWrapper = document.getElementById('img-after-wrapper-' + sid);
    const imgBefore = document.getElementById('img-before-' + sid);
    const imgAfter = document.getElementById('img-after-' + sid);

    let base64Image = null;

    if (!dropzone || !generateBtn) return;

    dropzone.addEventListener('click', function(e) {
        if (e.target !== removeBtn && !removeBtn.contains(e.target)) {
            fileInput.click();
        }
    });

    dropzone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropzone.classList.add('border-primary', 'bg-primary/5');
    });

    dropzone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropzone.classList.remove('border-primary', 'bg-primary/5');
    });

    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropzone.classList.remove('border-primary', 'bg-primary/5');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (fileInput.files.length > 0) {
            handleFile(fileInput.files[0]);
        }
    });

    removeBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.value = '';
        base64Image = null;
        dropzonePreview.classList.add('hidden');
        dropzonePrompt.classList.remove('hidden');
        generateBtn.disabled = true;
        generateBtn.classList.add('opacity-50', 'cursor-not-allowed');
        sliderContainer.classList.add('hidden');
        demoIndicator.classList.add('hidden');
        statusBox.className = "hidden rounded-lg p-3 text-xs font-medium border mb-4";
        statusBox.innerHTML = "";
        const reportCard = document.getElementById('ai-report-card-' + sid);
        if (reportCard) reportCard.classList.add('hidden');
    });

    function handleFile(file) {
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            base64Image = e.target.result;
            previewImg.src = base64Image;
            dropzonePrompt.classList.add('hidden');
            dropzonePreview.classList.remove('hidden');
            generateBtn.disabled = false;
            generateBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        };
        reader.readAsDataURL(file);
    }

    let isDragging = false;

    function getPositionX(e) {
        return e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
    }

    function moveSlider(clientX) {
        const rect = sliderContainer.getBoundingClientRect();
        let posX = clientX - rect.left;
        
        if (posX < 0) posX = 0;
        if (posX > rect.width) posX = rect.width;

        const percent = (posX / rect.width) * 100;
        sliderHandle.style.left = percent + '%';
        afterWrapper.style.width = percent + '%';
        
        imgAfter.style.width = rect.width + 'px';
        imgAfter.style.height = rect.height + 'px';
    }

    function updateAfterImageSize() {
        if (sliderContainer.classList.contains('hidden')) return;
        const rect = sliderContainer.getBoundingClientRect();
        imgAfter.style.width = rect.width + 'px';
        imgAfter.style.height = rect.height + 'px';
    }

    window.addEventListener('resize', updateAfterImageSize);
    setTimeout(updateAfterImageSize, 100);

    const startDragging = () => { isDragging = true; };
    const stopDragging = () => { isDragging = false; };
    
    sliderHandle.addEventListener('mousedown', startDragging);
    sliderContainer.addEventListener('touchstart', startDragging, {passive: true});

    window.addEventListener('mouseup', stopDragging);
    window.addEventListener('touchend', stopDragging);

    window.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        moveSlider(getPositionX(e));
    });

    window.addEventListener('touchmove', function(e) {
        if (!isDragging) return;
        moveSlider(getPositionX(e));
    }, {passive: true});

    sliderContainer.addEventListener('click', function(e) {
        if (e.target !== sliderHandle && !sliderHandle.contains(e.target)) {
            moveSlider(getPositionX(e));
        }
    });

    generateBtn.addEventListener('click', function() {
        if (!base64Image) return;

        statusBox.className = "hidden rounded-lg p-3 text-xs font-medium border mb-4";
        statusBox.innerHTML = "";
        
        const reportCard = document.getElementById('ai-report-card-' + sid);
        const reportText = document.getElementById('ai-report-text-' + sid);
        if (reportCard) reportCard.classList.add('hidden');
        if (reportText) reportText.innerText = '';
        
        // Unhide slider container to show loading overlay inside it
        sliderContainer.classList.remove('hidden');
        
        processingOverlay.classList.remove('hidden');
        processingOverlay.classList.add('flex');
        generateBtn.disabled = true;
        
        const formData = new FormData();
        formData.append('image', base64Image);

        fetch('api/smile-simulator.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            processingOverlay.classList.remove('flex');
            processingOverlay.classList.add('hidden');
            generateBtn.disabled = false;

            if (data.success) {
                imgBefore.src = data.before;
                imgAfter.src = data.after;
                updateAfterImageSize();
                
                statusBox.classList.remove('hidden');
                
                if (data.is_demo) {
                    statusBox.classList.add('bg-blue-50', 'text-blue-800', 'border-blue-200');
                    let msg = '<div class="flex flex-col gap-1"><div><i class="fas fa-info-circle text-blue-500 text-sm"></i> <strong>Simulation (AI image edit failed).</strong></div>' +
                              '<div class="text-[10px] text-blue-600 font-semibold mt-1">Real AI edit could not be performed. ' + (data.error ? 'Error: ' + data.error : '') + '</div></div>';
                    statusBox.innerHTML = msg;
                    demoIndicator.innerHTML = '<span class="text-[10px] text-blue-500 font-semibold"><i class="fas fa-magic"></i> AI simulation failed — no changes made.</span>';
                } else {
                    statusBox.classList.add('bg-green-50', 'text-green-800', 'border-green-200');
                    statusBox.innerHTML = '<div class="flex items-center gap-2"><i class="fas fa-check-circle text-green-500 text-sm"></i> <span><strong>Success:</strong> Your Hollywood Smile simulation is ready!</span></div>';
                    demoIndicator.innerHTML = '<span class="text-[10px] text-green-600 font-semibold"><i class="fas fa-sparkles"></i> AI design completed! Use slider to compare.</span>';
                }
                
                if (data.ai_analysis && reportCard && reportText) {
                    reportText.innerText = data.ai_analysis;
                    reportCard.classList.remove('hidden');
                }
                
                // Show demo indicator
                demoIndicator.classList.remove('hidden');
                
                sliderHandle.style.left = '50%';
                afterWrapper.style.width = '50%';
            } else {
                // Hide slider container on error
                sliderContainer.classList.add('hidden');
                statusBox.classList.remove('hidden');
                statusBox.classList.add('bg-red-50', 'text-red-800', 'border-red-200');
                statusBox.innerHTML = `<div class="flex items-center gap-2"><i class="fas fa-exclamation-circle text-red-500 text-sm"></i> <span><strong>Error:</strong> ${data.message || 'Unknown error occurred.'}</span></div>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            processingOverlay.classList.remove('flex');
            processingOverlay.classList.add('hidden');
            generateBtn.disabled = false;
            
            // Hide slider container on error
            sliderContainer.classList.add('hidden');
            
            statusBox.classList.remove('hidden');
            statusBox.classList.add('bg-red-50', 'text-red-800', 'border-red-200');
            statusBox.innerHTML = '<div class="flex items-center gap-2"><i class="fas fa-exclamation-circle text-red-500 text-sm"></i> <span><strong>Connection Error:</strong> Could not reach the server. Please check your internet.</span></div>';
        });
    });
});

// Initialize 3D Card Stack Carousel for cases
document.addEventListener('DOMContentLoaded', function() {
    const sid = '<?php echo $section_id; ?>';
    const container = document.getElementById('smile-stack-' + sid);
    if (!container) return;

    const cards = Array.from(container.querySelectorAll('.smile-stack-card'));
    const total = cards.length;
    if (total === 0) return;

    let activeIdx = 0;
    let timer = null;

    function updateStack() {
        cards.forEach((card, idx) => {
            let diff = idx - activeIdx;
            
            // Wrap around
            if (diff < 0) {
                diff += total;
            }

            card.classList.remove('cursor-pointer');
            card.className = "absolute inset-0 w-full h-full rounded-2xl overflow-hidden shadow-2xl smile-stack-card pointer-events-none";

            if (diff === 0) {
                // Front Card
                card.style.transform = 'translateY(0px) scale(1)';
                card.style.opacity = '1';
                card.style.filter = 'blur(0px)';
                card.style.zIndex = '30';
                card.classList.remove('pointer-events-none');
                card.classList.add('cursor-pointer');
            } else if (diff === 1 && total > 1) {
                // Middle Card (Behind Front)
                card.style.transform = 'translateY(-24px) scale(0.92)';
                card.style.opacity = '0.6';
                card.style.filter = 'blur(2px)';
                card.style.zIndex = '20';
                card.classList.remove('pointer-events-none');
                card.classList.add('cursor-pointer');
            } else if (diff === 2 && total > 2) {
                // Back Card (Behind Middle)
                card.style.transform = 'translateY(-48px) scale(0.84)';
                card.style.opacity = '0.25';
                card.style.filter = 'blur(4px)';
                card.style.zIndex = '10';
            } else {
                // Hidden Cards (in the background)
                card.style.transform = 'translateY(20px) scale(0.8)';
                card.style.opacity = '0';
                card.style.filter = 'blur(6px)';
                card.style.zIndex = '0';
            }
        });
    }

    function next() {
        if (total <= 1) return;
        
        const currentCard = cards[activeIdx];
        currentCard.classList.add('swipe-out-right');

        setTimeout(() => {
            activeIdx = (activeIdx + 1) % total;
            updateStack();
            
            setTimeout(() => {
                currentCard.classList.remove('swipe-out-right');
            }, 550);
        }, 250);
    }

    function startAutoplay() {
        stopAutoplay();
        if (total > 1) {
            timer = setInterval(next, 3800);
        }
    }

    function stopAutoplay() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    cards.forEach((card, idx) => {
        card.addEventListener('click', () => {
            let diff = idx - activeIdx;
            if (diff < 0) diff += total;

            if (diff <= 1) {
                next();
                startAutoplay();
            }
        });
    });

    container.addEventListener('mouseenter', stopAutoplay);
    container.addEventListener('mouseleave', startAutoplay);

    updateStack();
    startAutoplay();
});
</script>
