<?php
require_once '../functions.php';
check_auth();

$id = $_GET['id'] ?? null;
$is_new = $_GET['new'] ?? false;
$page_slug = $_GET['page'] ?? null; // Capture page slug

$data = get_data();
$section = null;
$target_sections = $data['sections']; // Default to Home

// Switch content source if editing a custom page
if ($page_slug && isset($data['pages'][$page_slug])) {
    $target_sections = $data['pages'][$page_slug]['sections'] ?? [];
}

if ($id) {
    foreach ($target_sections as $s) {
        if ($s['id'] === $id) {
            $section = $s;
            break;
        }
    }
}

if ($is_new && !$section) {
    $section = [
        'id' => uniqid('section_'),
        'type' => $_GET['type'] ?? 'features', // Fix: Use selected type if available
        'order' => count($target_sections),
        'data' => []
    ];
}

if (!$section) {
    die("Section not found");
}

$type = $section['type'];
$form_data = $section['data'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Section</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Add FontAwesome for icon picker preview -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Trumbowyg (Rich Text Editor) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js"></script>

    <script>
        // Init Editor
        $(document).ready(function() {
            // Apply editor to textareas with specific names or generic ones if needed.
            // For now, we apply to 'content' textareas primarily.
            $('textarea[name="data[content]"]').trumbowyg({
                btns: [
                    ['strong', 'em'],
                    ['link'],
                    ['unorderedList', 'orderedList'],
                    ['removeformat']
                ],
                removeformatPasted: true
            });
        });

        // Common JS Helpers
        // Shared File Processing (Compression)
        function processFile(file, callback) {
            if (!file.type.match('image.*')) {
                callback(file);
                return;
            }

            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function(event) {
                const img = new Image();
                img.src = event.target.result;
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    
                    const MAX_WIDTH = 1920;
                    const MAX_HEIGHT = 1920;
                    let width = img.width;
                    let height = img.height;

                    if (width > height) {
                        if (width > MAX_WIDTH) {
                            height *= MAX_WIDTH / width;
                            width = MAX_WIDTH;
                        }
                    } else {
                        if (height > MAX_HEIGHT) {
                            width *= MAX_HEIGHT / height;
                            height = MAX_HEIGHT;
                        }
                    }

                    canvas.width = width;
                    canvas.height = height;
                    ctx.drawImage(img, 0, 0, width, height);

                    // Determine output format
                    let outputFormat = 'image/jpeg';
                    if (file.type === 'image/png') {
                        outputFormat = 'image/png';
                    }

                    canvas.toBlob(function(blob) {
                        if (!blob) {
                            callback(file);
                            return;
                        }
                        const newFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + (outputFormat === 'image/png' ? ".png" : ".jpg"), {
                            type: outputFormat,
                            lastModified: Date.now()
                        });
                        callback(newFile);
                    }, outputFormat, 0.8);
                }
            }
        }

        function uploadImage(input, targetInputId) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const btn = input.parentElement;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Converting...';

                processFile(file, (processedFile) => {
                     directUpload(processedFile, targetInputId, btn, originalText);
                });
            }
        }

        function directUpload(file, targetInputId, btn, originalText) {
             btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
             const formData = new FormData();
             formData.append('file', file);

             fetch('api/upload.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(targetInputId).value = data.url;
                    const preview = document.getElementById(targetInputId + '_preview');
                    if(preview) preview.src = '../' + data.url;
                } else {
                    alert('Upload Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Upload failed.');
            })
            .finally(() => {
                btn.innerHTML = originalText;
            });
        }

        // Multi-file upload helper
        function handleMultiFileSelect(input, containerId, templateGenerator) {
             if (input.files && input.files.length > 0) {
                const btn = input.parentElement;
                const originalText = btn.innerHTML;
                const files = Array.from(input.files);

                function uploadNext(index) {
                    if (index >= files.length) {
                        btn.innerHTML = originalText;
                        input.value = ''; 
                        return;
                    }

                    const file = files[index];
                    btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Uploading ${index + 1}/${files.length}...`;

                    processFile(file, (processedFile) => {
                        const formData = new FormData();
                        formData.append('file', processedFile);
                        
                        fetch('api/upload.php', { method: 'POST', body: formData })
                        .then(r => r.json())
                        .then(data => {
                            if(data.success) {
                                addItem(containerId, templateGenerator(data.url));
                            } else {
                                console.error('Upload failed: ' + data.message);
                            }
                        })
                        .catch(err => console.error(err))
                        .finally(() => {
                            uploadNext(index + 1);
                        });
                    });
                }
                uploadNext(0);
            }
        }

        function addItem(containerId, templateHtml) {
            const container = document.getElementById(containerId);
            const index = container.children.length + Math.floor(Math.random() * 1000);
            const html = templateHtml.replace(/{{INDEX}}/g, index);
            container.insertAdjacentHTML('beforeend', html);
        }
    </script>
</head>
<body class="bg-gray-100 p-8">
<!-- ... (Existing HTML) ... -->


    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                <?php echo $is_new ? 'New Section' : 'Edit Section'; ?>
                <?php if($page_slug) echo ' <span class="text-sm font-normal text-gray-500">(Page: ' . htmlspecialchars($data['pages'][$page_slug]['title']) . ')</span>'; ?>
            </h1>
            <a href="<?php echo $page_slug ? '/admin/pages.php' : '/admin/index.php'; ?>" class="text-gray-500 hover:text-gray-700">Back to <?php echo $page_slug ? 'Pages' : 'Dashboard'; ?></a>
        </div>

        <form action="api/save.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $section['id']; ?>">
            <input type="hidden" name="order" value="<?php echo $section['order']; ?>">
            <input type="hidden" name="is_new" value="<?php echo $is_new ? '1' : '0'; ?>">
            <?php if($page_slug): ?>
                <input type="hidden" name="page" value="<?php echo htmlspecialchars($page_slug); ?>">
            <?php endif; ?>

            <!-- Type Selector (Only if new) -->
            <?php if($is_new): ?>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Section Type</label>
                <select name="type" class="w-full border p-2 rounded" onchange="window.location.href='edit.php?new=true<?php echo $page_slug ? '&page='.$page_slug : ''; ?>&type='+this.value">
                    <option value="hero" <?php echo ($type == 'hero') ? 'selected' : ''; ?>>Hero Slider (Centered)</option>
                    <option value="hero_split" <?php echo ($type == 'hero_split') ? 'selected' : ''; ?>>Hero Split (Modern)</option>
                    <option value="hero_split_form" <?php echo ($type == 'hero_split_form') ? 'selected' : ''; ?>>Hero Split w/ Form</option>
                    <option value="trust_strip" <?php echo ($type == 'trust_strip') ? 'selected' : ''; ?>>Trust Strip (Icons)</option>
                    <option value="features" <?php echo ($type == 'features') ? 'selected' : ''; ?>>Features Grid</option>
                    <option value="content" <?php echo ($type == 'content') ? 'selected' : ''; ?>>Content Block (Text + Image)</option>
                    <option value="content_text" <?php echo ($type == 'content_text') ? 'selected' : ''; ?>>Content (Text Only)</option>
                    <option value="gallery" <?php echo ($type == 'gallery') ? 'selected' : ''; ?>>Image Gallery</option>
                    <option value="process" <?php echo ($type == 'process') ? 'selected' : ''; ?>>Process Steps</option>
                    <option value="video" <?php echo ($type == 'video') ? 'selected' : ''; ?>>Video/Patient Stories</option>
                    <option value="specialists" <?php echo ($type == 'specialists') ? 'selected' : ''; ?>>Specialists (Doctors)</option>
                    <option value="founder" <?php echo ($type == 'founder') ? 'selected' : ''; ?>>Founder/Quote</option>
                    <option value="vip_checklist" <?php echo ($type == 'vip_checklist') ? 'selected' : ''; ?>>VIP Checklist</option>
                    <option value="testimonials" <?php echo ($type == 'testimonials') ? 'selected' : ''; ?>>Testimonials</option>
                    <option value="cta" <?php echo ($type == 'cta') ? 'selected' : ''; ?>>Button Section (CTA)</option>
                    <option value="faq" <?php echo ($type == 'faq') ? 'selected' : ''; ?>>FAQ Accordion</option>
                    <option value="contact" <?php echo ($type == 'contact') ? 'selected' : ''; ?>>Contact Form</option>
                    <option value="certificates" <?php echo ($type == 'certificates') ? 'selected' : ''; ?>>Certificates Marquee</option>
                    <option value="smile_simulator" <?php echo ($type == 'smile_simulator') ? 'selected' : ''; ?>>Smile Simulator (Hollywood Smile - AI Upload)</option>
                    <option value="before_after" <?php echo ($type == 'before_after') ? 'selected' : ''; ?>>Before / After Comparison</option>
                    <option value="hero_ethereal" <?php echo ($type == 'hero_ethereal') ? 'selected' : ''; ?>>Ethereal Hero Section</option>
                    <option value="services_ethereal" <?php echo ($type == 'services_ethereal') ? 'selected' : ''; ?>>Ethereal Services Section</option>
                    <option value="about_ethereal" <?php echo ($type == 'about_ethereal') ? 'selected' : ''; ?>>Ethereal About Section</option>
                    <option value="team_ethereal" <?php echo ($type == 'team_ethereal') ? 'selected' : ''; ?>>Ethereal Team Section</option>
                    <option value="testimonials_ethereal" <?php echo ($type == 'testimonials_ethereal') ? 'selected' : ''; ?>>Ethereal Testimonials Section</option>
                    <option value="cta_ethereal" <?php echo ($type == 'cta_ethereal') ? 'selected' : ''; ?>>Ethereal CTA Section</option>
                    <option value="before_after_ethereal" <?php echo ($type == 'before_after_ethereal') ? 'selected' : ''; ?>>Ethereal Before/After Side-by-Side</option>
                    <option value="statistics_ethereal" <?php echo ($type == 'statistics_ethereal') ? 'selected' : ''; ?>>Ethereal Statistics Section</option>
                    <option value="treatment_hero_ethereal" <?php echo ($type == 'treatment_hero_ethereal') ? 'selected' : ''; ?>>Ethereal Treatment Hero</option>
                    <option value="treatment_bento_ethereal" <?php echo ($type == 'treatment_bento_ethereal') ? 'selected' : ''; ?>>Ethereal Treatment Bento Grid</option>
                    <option value="treatment_grid_ethereal" <?php echo ($type == 'treatment_grid_ethereal') ? 'selected' : ''; ?>>Ethereal Treatment Grid</option>
                    <option value="treatment_split_ethereal" <?php echo ($type == 'treatment_split_ethereal') ? 'selected' : ''; ?>>Ethereal Treatment Split Layout</option>
                    <option value="treatment_doctors_ethereal" <?php echo ($type == 'treatment_doctors_ethereal') ? 'selected' : ''; ?>>Ethereal Treatment Doctors</option>
                    <option value="treatment_cta_ethereal" <?php echo ($type == 'treatment_cta_ethereal') ? 'selected' : ''; ?>>Ethereal Treatment CTA</option>
                </select>
            </div>
            <?php else: ?>
                <input type="hidden" name="type" value="<?php echo $type; ?>">
            <?php endif; ?>

            <div id="dynamic-fields" class="space-y-4">
                
                <!-- Common Field: Title -->
                 <div>
                    <label class="block text-sm font-bold text-gray-700">Section Title (Internal Name)</label>
                    <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" class="w-full border p-2 rounded">
                 </div>

                <?php if($type === 'hero'): ?>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Subtitle</label>
                        <input type="text" name="data[subtitle]" value="<?php echo htmlspecialchars($form_data['subtitle'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Background Image</label>
                        <div class="flex gap-2">
                            <input type="text" id="hero_bg_input" name="data[bg_image]" value="<?php echo htmlspecialchars($form_data['bg_image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50" placeholder="Image URL">
                            <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700">
                                <i class="fas fa-upload"></i> Upload
                                <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadImage(this, 'hero_bg_input')">
                            </label>
                        </div>
                        <?php if(!empty($form_data['bg_image'])): ?>
                            <img src="<?php echo htmlspecialchars(resolve_admin_img_path($form_data['bg_image'])); ?>" id="hero_bg_input_preview" class="mt-2 w-full h-32 object-cover rounded">
                        <?php endif; ?>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Button Text</label>
                            <input type="text" name="data[button_text]" value="<?php echo htmlspecialchars($form_data['button_text'] ?? ''); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Button Link</label>
                            <input type="text" name="data[button_link]" value="<?php echo htmlspecialchars($form_data['button_link'] ?? ''); ?>" class="w-full border p-2 rounded">
                        </div>
                    </div>

                <?php elseif($type === 'hero_split'): ?>
                    <!-- Hero Split -->
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Headline</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Highlighted Subtitle (Blue)</label>
                        <input type="text" name="data[subtitle_highlight]" value="<?php echo htmlspecialchars($form_data['subtitle_highlight'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Right Image</label>
                        <div class="flex gap-2">
                            <input type="text" id="hero_split_input" name="data[image]" value="<?php echo htmlspecialchars($form_data['image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50" placeholder="Image URL">
                            <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700">
                                <i class="fas fa-upload"></i> Upload
                                <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadImage(this, 'hero_split_input')">
                            </label>
                        </div>
                    </div>
                    
                    <label class="block text-sm font-bold text-gray-700 mt-4">Feature Bullets</label>
                    <div id="bullets-container" class="space-y-2">
                         <?php foreach(($form_data['bullets'] ?? []) as $i => $b): ?>
                             <div class="flex gap-2">
                                 <input type="text" name="data[bullets][<?php echo $i; ?>][text]" value="<?php echo htmlspecialchars($b['text']); ?>" class="w-full border p-1 rounded">
                                 <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                             </div>
                         <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addBullet()" class="text-sm text-blue-600 font-bold mt-1">+ Add Bullet</button>
                    <script>
                        function addBullet() {
                            addItem('bullets-container', `
                            <div class="flex gap-2">
                                 <input type="text" name="data[bullets][{{INDEX}}][text]" value="" class="w-full border p-1 rounded" placeholder="New Bullet Point">
                                 <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                             </div>
                            `);
                        }
                    </script>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button</label>
                            <input type="text" name="data[primary_btn_text]" value="<?php echo htmlspecialchars($form_data['primary_btn_text'] ?? ''); ?>" placeholder="Text" class="w-full border p-1 mb-1 rounded">
                            <input type="text" name="data[primary_btn_link]" value="<?php echo htmlspecialchars($form_data['primary_btn_link'] ?? ''); ?>" placeholder="Link" class="w-full border p-1 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button (WhatsApp)</label>
                            <input type="text" name="data[secondary_btn_text]" value="<?php echo htmlspecialchars($form_data['secondary_btn_text'] ?? ''); ?>" placeholder="Text" class="w-full border p-1 mb-1 rounded">
                            <input type="text" name="data[secondary_btn_link]" value="<?php echo htmlspecialchars($form_data['secondary_btn_link'] ?? ''); ?>" placeholder="Link (e.g. https://wa.me/...)" class="w-full border p-1 rounded">
                        </div>
                    </div>

                <?php elseif($type === 'hero_split_form'): ?>
                    <!-- Hero Split Form -->
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Headline</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Highlighted Subtitle (Blue)</label>
                        <input type="text" name="data[subtitle_highlight]" value="<?php echo htmlspecialchars($form_data['subtitle_highlight'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <label class="block text-sm font-bold text-gray-700 mt-4">Feature Bullets</label>
                    <div id="form-bullets-container" class="space-y-2">
                         <?php foreach(($form_data['bullets'] ?? []) as $i => $b): ?>
                             <div class="flex gap-2">
                                 <input type="text" name="data[bullets][<?php echo $i; ?>][text]" value="<?php echo htmlspecialchars($b['text']); ?>" class="w-full border p-1 rounded">
                                 <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                             </div>
                         <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addFormBullet()" class="text-sm text-blue-600 font-bold mt-1">+ Add Bullet</button>
                    <script>
                        function addFormBullet() {
                            addItem('form-bullets-container', `
                            <div class="flex gap-2">
                                 <input type="text" name="data[bullets][{{INDEX}}][text]" value="" class="w-full border p-1 rounded" placeholder="New Bullet Point">
                                 <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                             </div>
                            `);
                        }
                    </script>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button</label>
                            <input type="text" name="data[primary_btn_text]" value="<?php echo htmlspecialchars($form_data['primary_btn_text'] ?? ''); ?>" placeholder="Text" class="w-full border p-1 mb-1 rounded">
                            <input type="text" name="data[primary_btn_link]" value="<?php echo htmlspecialchars($form_data['primary_btn_link'] ?? ''); ?>" placeholder="Link" class="w-full border p-1 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button (WhatsApp)</label>
                            <input type="text" name="data[secondary_btn_text]" value="<?php echo htmlspecialchars($form_data['secondary_btn_text'] ?? ''); ?>" placeholder="Text" class="w-full border p-1 mb-1 rounded">
                            <input type="text" name="data[secondary_btn_link]" value="<?php echo htmlspecialchars($form_data['secondary_btn_link'] ?? ''); ?>" placeholder="Link (e.g. https://wa.me/...)" class="w-full border p-1 rounded">
                        </div>
                    </div>

                <?php elseif($type === 'trust_strip'): ?>
                    <!-- Trust Strip -->
                    <label class="block text-sm font-bold text-gray-700">Trust Items</label>
                    <div id="trust-container" class="space-y-2">
                        <?php foreach(($form_data['items'] ?? []) as $i => $item): ?>
                         <div class="flex gap-2 border p-2 rounded bg-gray-50">
                             <input type="text" name="data[items][<?php echo $i; ?>][icon]" value="<?php echo htmlspecialchars($item['icon']); ?>" class="w-1/3 border p-1 rounded" placeholder="Icon (fas fa-check)">
                             <input type="text" name="data[items][<?php echo $i; ?>][text]" value="<?php echo htmlspecialchars($item['text']); ?>" class="w-2/3 border p-1 rounded" placeholder="Text">
                             <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                         </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addTrustItem()" class="text-sm text-blue-600 font-bold mt-1">+ Add Item</button>
                    <script>
                        function addTrustItem() {
                            addItem('trust-container', `
                            <div class="flex gap-2 border p-2 rounded bg-gray-50">
                                 <input type="text" name="data[items][{{INDEX}}][icon]" value="fas fa-check-circle" class="w-1/3 border p-1 rounded" placeholder="Icon (fas fa-check)">
                                 <input type="text" name="data[items][{{INDEX}}][text]" value="" class="w-2/3 border p-1 rounded" placeholder="Text">
                                 <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                             </div>`);
                        }
                    </script>

                <?php elseif($type === 'process'): ?>
                    <!-- Process Steps -->
                     <label class="block text-sm font-bold text-gray-700">Steps</label>
                     <div id="steps-container" class="space-y-4">
                         <?php foreach(($form_data['items'] ?? []) as $i => $item): ?>
                            <div class="border p-4 rounded bg-gray-50 relative">
                                <input type="text" name="data[items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="w-full mb-2 border p-1 rounded font-bold" placeholder="Step Title">
                                <textarea name="data[items][<?php echo $i; ?>][text]" class="w-full border p-1 rounded" placeholder="Description"><?php echo htmlspecialchars($item['text'] ?? ''); ?></textarea>
                                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                            </div>
                         <?php endforeach; ?>
                     </div>
                     <button type="button" onclick="addStep()" class="text-sm text-blue-600 font-bold mt-1">+ Add Step</button>
                     
                     <div class="mt-4 border-t pt-4">
                        <label class="block text-sm font-bold text-gray-700">Bottom CTA</label>
                        <input type="text" name="data[cta_text]" value="<?php echo htmlspecialchars($form_data['cta_text'] ?? ''); ?>" placeholder="Button Text" class="w-full border p-1 mb-1 rounded">
                        <input type="text" name="data[cta_link]" value="<?php echo htmlspecialchars($form_data['cta_link'] ?? ''); ?>" placeholder="Link" class="w-full border p-1 rounded">
                     </div>

                     <script>
                        function addStep() {
                            addItem('steps-container', `
                            <div class="border p-4 rounded bg-gray-50 relative">
                                <input type="text" name="data[items][{{INDEX}}][title]" value="" class="w-full mb-2 border p-1 rounded font-bold" placeholder="Step Title">
                                <textarea name="data[items][{{INDEX}}][text]" class="w-full border p-1 rounded" placeholder="Description"></textarea>
                                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                            </div>`);
                        }
                     </script>

                <?php elseif($type === 'video'): ?>
                    <!-- Video/Stories -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Optional Description</label>
                        <textarea name="data[content]" class="w-full border p-2 rounded" rows="2" placeholder="Optional text below title..."><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                             <label class="block text-sm font-bold text-gray-700 mt-2">Text Alignment</label>
                             <select name="data[align]" class="w-full border p-2 rounded">
                                 <option value="center" <?php echo ($form_data['align'] ?? '') == 'center' ? 'selected' : ''; ?>>Center</option>
                                 <option value="left" <?php echo ($form_data['align'] ?? '') == 'left' ? 'selected' : ''; ?>>Left</option>
                                 <option value="right" <?php echo ($form_data['align'] ?? '') == 'right' ? 'selected' : ''; ?>>Right</option>
                             </select>
                        </div>
                        <div>
                             <label class="block text-sm font-bold text-gray-700 mt-2">Video Alignment</label>
                             <select name="data[video_align]" class="w-full border p-2 rounded">
                                 <option value="center" <?php echo ($form_data['video_align'] ?? '') == 'center' ? 'selected' : ''; ?>>Center</option>
                                 <option value="start" <?php echo ($form_data['video_align'] ?? '') == 'start' ? 'selected' : ''; ?>>Left</option>
                                 <option value="end" <?php echo ($form_data['video_align'] ?? '') == 'end' ? 'selected' : ''; ?>>Right</option>
                             </select>
                        </div>
                        <div>
                             <label class="block text-sm font-bold text-gray-700 mt-2">Layout</label>
                             <select name="data[layout]" class="w-full border p-2 rounded">
                                 <option value="grid" <?php echo ($form_data['layout'] ?? '') == 'grid' ? 'selected' : ''; ?>>Grid (Default)</option>
                                 <option value="slider" <?php echo ($form_data['layout'] ?? '') == 'slider' ? 'selected' : ''; ?>>Horizontal Slider</option>
                             </select>
                        </div>
                    </div>
                    
                    <label class="block text-sm font-bold text-gray-700 mt-4">Videos</label>
                    <div id="video-container" class="space-y-4">
                        <?php foreach(($form_data['items'] ?? []) as $i => $item): ?>
                           <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                               <div class="flex gap-2">
                                   <input type="text" id="video_input_<?php echo $i; ?>" name="data[items][<?php echo $i; ?>][thumbnail]" value="<?php echo htmlspecialchars($item['thumbnail'] ?? ''); ?>" class="flex-1 border p-1 rounded" placeholder="Video URL (YouTube/Instagram) or Upload File">
                                   <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                        <i class="fas fa-upload mr-1"></i> Upload
                                        <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadImage(this, 'video_input_<?php echo $i; ?>')">
                                   </label>
                               </div>
                               <input type="text" name="data[items][<?php echo $i; ?>][caption]" value="<?php echo htmlspecialchars($item['caption'] ?? ''); ?>" class="w-full border p-1 rounded" placeholder="Caption/Title">
                               <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Video</button>
                           </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addVideo()" class="text-sm text-blue-600 font-bold mt-1">+ Add Video Block</button>
                    <script>
                        function addVideo() {
                             const uniqueId = 'vid_' + Date.now();
                             addItem('video-container', `
                               <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                   <div class="flex gap-2">
                                       <input type="text" id="${uniqueId}" name="data[items][{{INDEX}}][thumbnail]" value="" class="flex-1 border p-1 rounded" placeholder="Video URL (YouTube/Instagram) or Upload File">
                                       <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                            <i class="fas fa-upload mr-1"></i> Upload
                                            <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadImage(this, '${uniqueId}')">
                                       </label>
                                   </div>
                                   <input type="text" name="data[items][{{INDEX}}][caption]" value="" class="w-full border p-1 rounded" placeholder="Caption/Title">
                                   <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Video</button>
                               </div>`);
                        }
                    </script>

                <?php elseif($type === 'specialists'): ?>
                    <!-- Specialists -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[content]" class="w-full border p-2 rounded" rows="2" placeholder="Optional text below title..."><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <label class="block text-sm font-bold text-gray-700 mt-4">Team Members</label>
                    <div id="specialists-container" class="space-y-4">
                        <?php foreach(($form_data['items'] ?? []) as $i => $item): ?>
                           <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                               <div class="flex gap-2">
                                   <!-- Image Upload -->
                                   <div class="w-24 h-24 bg-gray-200 rounded flex-shrink-0 relative overflow-hidden">
                                       <?php if(!empty($item['image'])): ?>
                                           <img src="<?php echo htmlspecialchars(resolve_admin_img_path($item['image'])); ?>" id="spec_img_preview_<?php echo $i; ?>" class="absolute inset-0 w-full h-full object-cover">
                                       <?php else: ?>
                                           <div id="spec_img_preview_<?php echo $i; ?>" class="absolute inset-0 flex items-center justify-center text-gray-400"><i class="fas fa-user text-2xl"></i></div>
                                       <?php endif; ?>
                                   </div>
                                   <div class="flex-1 space-y-2">
                                        <div class="flex gap-2">
                                           <input type="text" id="spec_img_input_<?php echo $i; ?>" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm" placeholder="Image URL">
                                           <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                <i class="fas fa-upload mr-1"></i>
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, 'spec_img_input_<?php echo $i; ?>')">
                                           </label>
                                        </div>
                                       <input type="text" name="data[items][<?php echo $i; ?>][name]" value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>" class="w-full border p-1 rounded font-bold" placeholder="Name (e.g. Dr. John Doe)">
                                       <input type="text" name="data[items][<?php echo $i; ?>][role]" value="<?php echo htmlspecialchars($item['role'] ?? ''); ?>" class="w-full border p-1 rounded text-sm" placeholder="Role/Specialty (e.g. Cardiologist)">
                                   </div>
                               </div>
                               <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove</button>
                           </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addSpecialist()" class="text-sm text-blue-600 font-bold mt-1">+ Add Member</button>
                    <script>
                        function addSpecialist() {
                             const uniqueId = 'spec_' + Date.now();
                             addItem('specialists-container', `
                               <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                   <div class="flex gap-2">
                                       <div class="w-24 h-24 bg-gray-200 rounded flex-shrink-0 relative overflow-hidden">
                                            <div id="${uniqueId}_preview" class="absolute inset-0 flex items-center justify-center text-gray-400"><i class="fas fa-user text-2xl"></i></div>
                                       </div>
                                       <div class="flex-1 space-y-2">
                                            <div class="flex gap-2">
                                               <input type="text" id="${uniqueId}" name="data[items][{{INDEX}}][image]" value="" class="flex-1 border p-1 rounded text-sm" placeholder="Image URL">
                                               <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                    <i class="fas fa-upload mr-1"></i>
                                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${uniqueId}')">
                                               </label>
                                            </div>
                                           <input type="text" name="data[items][{{INDEX}}][name]" value="" class="w-full border p-1 rounded font-bold" placeholder="Name (e.g. Dr. John Doe)">
                                           <input type="text" name="data[items][{{INDEX}}][role]" value="" class="w-full border p-1 rounded text-sm" placeholder="Role/Specialty (e.g. Cardiologist)">
                                       </div>
                                   </div>
                                   <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove</button>
                               </div>`);
                        }
                    </script>

                <?php elseif($type === 'founder'): ?>
                    <!-- Founder -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Quote</label>
                        <textarea name="data[quote]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['quote'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                             <label class="block text-sm font-bold text-gray-700">Name</label>
                             <input type="text" name="data[name]" value="<?php echo htmlspecialchars($form_data['name'] ?? ''); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                             <label class="block text-sm font-bold text-gray-700">Role</label>
                             <input type="text" name="data[role]" value="<?php echo htmlspecialchars($form_data['role'] ?? ''); ?>" class="w-full border p-2 rounded">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Photo</label>
                        <div class="flex gap-2">
                            <input type="text" id="founder_img" name="data[image]" value="<?php echo htmlspecialchars($form_data['image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50" placeholder="Image URL">
                            <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700">
                                <i class="fas fa-upload"></i> Upload
                                <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadImage(this, 'founder_img')">
                            </label>
                        </div>
                    </div>

                <?php elseif($type === 'vip_checklist'): ?>
                    <!-- VIP Checklist -->
                    <label class="block text-sm font-bold text-gray-700">Checklist Items</label>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Optional Subtitle/Description</label>
                        <textarea name="data[content]" class="w-full border p-2 rounded mb-4" rows="2" placeholder="Optional text..."><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                    </div>
                    <div id="vip-container" class="space-y-2">
                        <?php foreach(($form_data['items'] ?? []) as $i => $item): ?>
                         <div class="flex gap-2">
                             <input type="text" name="data[items][<?php echo $i; ?>][text]" value="<?php echo htmlspecialchars($item['text'] ?? ''); ?>" class="w-full border p-1 rounded">
                             <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                         </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addVipItem()" class="text-sm text-blue-600 font-bold mt-1">+ Add Item</button>
                    
                    <div class="mt-4 border-t pt-4">
                        <label class="block text-sm font-bold text-gray-700">CTA Button</label>
                        <input type="text" name="data[cta_text]" value="<?php echo htmlspecialchars($form_data['cta_text'] ?? ''); ?>" placeholder="Button Text" class="w-full border p-1 mb-1 rounded">
                        <input type="text" name="data[cta_link]" value="<?php echo htmlspecialchars($form_data['cta_link'] ?? ''); ?>" placeholder="Link" class="w-full border p-1 rounded">
                     </div>

                    <script>
                        function addVipItem() {
                            addItem('vip-container', `
                            <div class="flex gap-2">
                                 <input type="text" name="data[items][{{INDEX}}][text]" value="" class="w-full border p-1 rounded">
                                 <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">X</button>
                             </div>`);
                        }
                    </script>

                <?php elseif($type === 'features'): ?>
                    <label class="block text-sm font-bold text-gray-700">Features Items</label>
                    <div id="features-container" class="space-y-4">
                        <?php 
                        $items = $form_data['items'] ?? [];
                        if (empty($items)) {
                            // Add one empty item by default if none
                             $items[] = ['icon' => '', 'title' => '', 'text' => ''];
                        }
                        foreach($items as $i => $item): 
                        ?>
                        <div class="feature-item border p-4 rounded bg-gray-50 flex gap-4 items-start relative">
                            <div class="flex-1">
                                <input type="text" name="data[items][<?php echo $i; ?>][icon]" value="<?php echo htmlspecialchars($item['icon'] ?? 'fas fa-star'); ?>" class="w-full mb-2 border p-1 rounded" placeholder="Icon Class (e.g. fa-star)">
                                <input type="text" name="data[items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="w-full mb-2 border p-1 rounded" placeholder="Title">
                                <textarea name="data[items][<?php echo $i; ?>][text]" class="w-full border p-1 rounded" placeholder="Description"><?php echo htmlspecialchars($item['text'] ?? ''); ?></textarea>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 font-bold px-2">X</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addFeatureItem()" class="mt-2 text-sm text-blue-600 font-bold">+ Add Item</button>

                    <script>
                        function addFeatureItem() {
                            const template = `
                            <div class="feature-item border p-4 rounded bg-gray-50 flex gap-4 items-start relative">
                                <div class="flex-1">
                                    <input type="text" name="data[items][{{INDEX}}][icon]" value="fas fa-star" class="w-full mb-2 border p-1 rounded" placeholder="Icon Class (e.g. fa-star)">
                                    <input type="text" name="data[items][{{INDEX}}][title]" value="" class="w-full mb-2 border p-1 rounded" placeholder="Title">
                                    <textarea name="data[items][{{INDEX}}][text]" class="w-full border p-1 rounded" placeholder="Description"></textarea>
                                </div>
                                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 font-bold px-2">X</button>
                            </div>`;
                            addItem('features-container', template);
                        }
                    </script>
                
                <?php elseif($type === 'content'): ?>
                    <!-- Content Block (Text + Image) -->
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Content Body</label>
                        <textarea name="data[content]" rows="6" class="w-full border p-2 rounded"><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                     </div>
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Image</label>
                        <div class="flex gap-2">
                            <input type="text" id="content_img_input" name="data[image]" value="<?php echo htmlspecialchars($form_data['image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50" placeholder="Image URL">
                            <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700">
                                <i class="fas fa-upload"></i> Upload
                                <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadImage(this, 'content_img_input')">
                            </label>
                        </div>
                        <?php if(!empty($form_data['image'])): ?>
                            <img src="<?php echo htmlspecialchars(resolve_admin_img_path($form_data['image'])); ?>" id="content_img_input_preview" class="mt-2 w-32 h-32 object-cover rounded">
                        <?php endif; ?>
                     </div>
                     <div>
                         <label class="block text-sm font-bold text-gray-700">Image Position</label>
                         <select name="data[align]" class="w-full border p-2 rounded">
                             <option value="left" <?php echo ($form_data['align'] ?? '') == 'left' ? 'selected' : ''; ?>>Left</option>
                             <option value="right" <?php echo ($form_data['align'] ?? '') == 'right' ? 'selected' : ''; ?>>Right</option>
                         </select>
                     </div>

                <?php elseif($type === 'content_text'): ?>
                    <!-- Content Block (Text Only) -->
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Content Body</label>
                        <textarea name="data[content]" rows="8" class="w-full border p-2 rounded"><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                        <p class="text-xs text-gray-500 mt-1">Basic HTML tags allowed (e.g. &lt;b&gt;, &lt;br&gt;)</p>
                     </div>
                     <div>
                         <label class="block text-sm font-bold text-gray-700">Text Alignment</label>
                         <select name="data[align]" class="w-full border p-2 rounded">
                             <option value="center" <?php echo ($form_data['align'] ?? '') == 'center' ? 'selected' : ''; ?>>Center</option>
                             <option value="left" <?php echo ($form_data['align'] ?? '') == 'left' ? 'selected' : ''; ?>>Left</option>
                             <option value="right" <?php echo ($form_data['align'] ?? '') == 'right' ? 'selected' : ''; ?>>Right</option>
                         </select>
                     </div>

                <?php elseif($type === 'gallery'): ?>
                    <!-- Gallery -->
                    <label class="block text-sm font-bold text-gray-700">Gallery Images</label>
                    <div id="gallery-container" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <?php 
                        $items = $form_data['items'] ?? [];
                        foreach($items as $i => $item): 
                        ?>
                        <div class="gallery-item border p-2 rounded bg-gray-50 relative">
                             <img src="<?php echo htmlspecialchars(resolve_admin_img_path($item['image'])); ?>" class="w-full h-32 object-cover rounded mb-2">
                             <input type="hidden" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image']); ?>">
                             <button type="button" onclick="this.parentElement.remove()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center">X</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4">
                         <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700 inline-block">
                            <i class="fas fa-plus"></i> Add Images
                            <input type="file" class="hidden" accept="image/*" multiple onchange="addGalleryImages(this)">
                        </label>
                    </div>
                    <script>
                        function addGalleryImages(input) {
                            handleMultiFileSelect(input, 'gallery-container', (url) => `
                <div class="gallery-item border p-2 rounded bg-gray-50 relative">
                     <img src="../${url}" class="w-full h-32 object-cover rounded mb-2">
                     <input type="hidden" name="data[items][{{INDEX}}][image]" value="${url}">
                     <button type="button" onclick="this.parentElement.remove()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center">X</button>
                </div>
            `);
                        }
                    </script>

                <?php elseif($type === 'testimonials'): ?>
                    <!-- Testimonials -->
                    <label class="block text-sm font-bold text-gray-700">Testimonials</label>
                    <div id="testimonials-container" class="space-y-4">
                        <?php 
                        $items = $form_data['items'] ?? [];
                        foreach($items as $i => $item): 
                        ?>
                        <div class="border p-4 rounded bg-gray-50 relative">
                            <input type="text" name="data[items][<?php echo $i; ?>][name]" value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>" class="w-full mb-2 border p-1 rounded" placeholder="Name">
                            <input type="text" name="data[items][<?php echo $i; ?>][role]" value="<?php echo htmlspecialchars($item['role'] ?? ''); ?>" class="w-full mb-2 border p-1 rounded" placeholder="Role (e.g. Patient)">
                            <select name="data[items][<?php echo $i; ?>][stars]" class="w-full mb-2 border p-1 rounded">
                                <option value="5" <?php echo (($item['stars'] ?? '5') == '5') ? 'selected' : ''; ?>>5 Stars</option>
                                <option value="4" <?php echo (($item['stars'] ?? '5') == '4') ? 'selected' : ''; ?>>4 Stars</option>
                                <option value="3" <?php echo (($item['stars'] ?? '5') == '3') ? 'selected' : ''; ?>>3 Stars</option>
                                <option value="2" <?php echo (($item['stars'] ?? '5') == '2') ? 'selected' : ''; ?>>2 Stars</option>
                                <option value="1" <?php echo (($item['stars'] ?? '5') == '1') ? 'selected' : ''; ?>>1 Star</option>
                                <option value="0" <?php echo (($item['stars'] ?? '5') == '0') ? 'selected' : ''; ?>>Hide Stars</option>
                            </select>
                            <textarea name="data[items][<?php echo $i; ?>][text]" class="w-full border p-1 rounded" placeholder="Review"><?php echo htmlspecialchars($item['text'] ?? ''); ?></textarea>
                            <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addTestimonial()" class="mt-2 text-sm text-blue-600 font-bold">+ Add Testimonial</button>
                    <script>
                        function addTestimonial() {
                            const template = `
                             <div class="border p-4 rounded bg-gray-50 relative">
                                <input type="text" name="data[items][{{INDEX}}][name]" value="" class="w-full mb-2 border p-1 rounded" placeholder="Name">
                                <input type="text" name="data[items][{{INDEX}}][role]" value="" class="w-full mb-2 border p-1 rounded" placeholder="Role (e.g. Patient)">
                                <select name="data[items][{{INDEX}}][stars]" class="w-full mb-2 border p-1 rounded">
                                    <option value="5" selected>5 Stars</option>
                                    <option value="4">4 Stars</option>
                                    <option value="3">3 Stars</option>
                                    <option value="2">2 Stars</option>
                                    <option value="1">1 Star</option>
                                    <option value="0">Hide Stars</option>
                                </select>
                                <textarea name="data[items][{{INDEX}}][text]" class="w-full border p-1 rounded" placeholder="Review"></textarea>
                                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                            </div>`;
                            addItem('testimonials-container', template);
                        }
                    </script>

                <?php elseif($type === 'faq'): ?>
                    <!-- FAQ -->
                    <label class="block text-sm font-bold text-gray-700">Questions</label>
                    <div id="faq-container" class="space-y-4">
                        <?php 
                        $items = $form_data['items'] ?? [];
                        foreach($items as $i => $item): 
                        ?>
                        <div class="border p-4 rounded bg-gray-50 relative">
                            <input type="text" name="data[items][<?php echo $i; ?>][question]" value="<?php echo htmlspecialchars($item['question'] ?? ''); ?>" class="w-full mb-2 border p-1 rounded font-bold" placeholder="Question">
                            <textarea name="data[items][<?php echo $i; ?>][answer]" class="w-full border p-1 rounded" placeholder="Answer"><?php echo htmlspecialchars($item['answer'] ?? ''); ?></textarea>
                            <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addFaq()" class="mt-2 text-sm text-blue-600 font-bold">+ Add FAQ Item</button>
                     <script>
                        function addFaq() {
                            const template = `
                             <div class="border p-4 rounded bg-gray-50 relative">
                                <input type="text" name="data[items][{{INDEX}}][question]" value="" class="w-full mb-2 border p-1 rounded font-bold" placeholder="Question">
                                <textarea name="data[items][{{INDEX}}][answer]" class="w-full border p-1 rounded" placeholder="Answer"></textarea>
                                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                            </div>`;
                            addItem('faq-container', template);
                        }
                    </script>

                <?php elseif($type === 'cta'): ?>
                    <!-- Standalone CTA Button -->
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Button Text</label>
                        <input type="text" name="data[text]" value="<?php echo htmlspecialchars($form_data['text'] ?? ''); ?>" class="w-full border p-2 rounded" placeholder="e.g. Book Appointment Now">
                     </div>
                     <div>
                        <label class="block text-sm font-bold text-gray-700">Button Link</label>
                        <input type="text" name="data[link]" value="<?php echo htmlspecialchars($form_data['link'] ?? ''); ?>" class="w-full border p-2 rounded" placeholder="e.g. #contact or https://...">
                     </div>
                     <div class="grid grid-cols-3 gap-4">
                         <div>
                             <label class="block text-sm font-bold text-gray-700">Style</label>
                <select name="data[style]" class="w-full border p-2 rounded">
                    <option value="primary" <?php echo ($form_data['style'] ?? '') == 'primary' ? 'selected' : ''; ?>>Primary (Blue)</option>
                    <option value="secondary" <?php echo ($form_data['style'] ?? '') == 'secondary' ? 'selected' : ''; ?>>Secondary (Dark)</option>
                    <option value="outline" <?php echo ($form_data['style'] ?? '') == 'outline' ? 'selected' : ''; ?>>Outline (Blue Border)</option>
                    <option value="green" <?php echo ($form_data['style'] ?? '') == 'green' ? 'selected' : ''; ?>>Success (Green)</option>
                    <option value="red" <?php echo ($form_data['style'] ?? '') == 'red' ? 'selected' : ''; ?>>Danger (Red)</option>
                    <option value="yellow" <?php echo ($form_data['style'] ?? '') == 'yellow' ? 'selected' : ''; ?>>Warning (Yellow)</option>
                    <option value="light" <?php echo ($form_data['style'] ?? '') == 'light' ? 'selected' : ''; ?>>Light (White/Gray)</option>
                </select>
                         </div>
                         <div>
                             <label class="block text-sm font-bold text-gray-700">Alignment</label>
                             <select name="data[align]" class="w-full border p-2 rounded">
                                 <option value="center" <?php echo ($form_data['align'] ?? '') == 'center' ? 'selected' : ''; ?>>Center</option>
                                 <option value="left" <?php echo ($form_data['align'] ?? '') == 'left' ? 'selected' : ''; ?>>Left</option>
                                 <option value="right" <?php echo ($form_data['align'] ?? '') == 'right' ? 'selected' : ''; ?>>Right</option>
                             </select>
                         </div>
                         <div>
                             <label class="block text-sm font-bold text-gray-700">Background</label>
                             <select name="data[bg_color]" class="w-full border p-2 rounded">
                                 <option value="bg-white" <?php echo ($form_data['bg_color'] ?? '') == 'bg-white' ? 'selected' : ''; ?>>White</option>
                                 <option value="bg-gray-50" <?php echo ($form_data['bg_color'] ?? '') == 'bg-gray-50' ? 'selected' : ''; ?>>Light Gray</option>
                                 <option value="bg-blue-50" <?php echo ($form_data['bg_color'] ?? '') == 'bg-blue-50' ? 'selected' : ''; ?>>Light Blue</option>
                             </select>
                         </div>
                     </div>

                <?php elseif($type === 'contact'): ?>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Form Submission Email</label>
                        <input type="email" name="data[form_email]" value="<?php echo htmlspecialchars($form_data['form_email'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-bold text-gray-700">Optional Sub-Headline / Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="2" placeholder="Text to appear under the main headline..."><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>

                <?php elseif($type === 'certificates'): ?>
                    <!-- Certificates Marquee -->
                    <label class="block text-sm font-bold text-gray-700">Certificate Images (PNGs recommended)</label>
                    <div id="certificates-container" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <?php 
                        $items = $form_data['items'] ?? [];
                        foreach($items as $i => $item): 
                        ?>
                        <div class="certificate-item border p-2 rounded bg-gray-50 relative flex justify-center items-center h-32">
                             <img src="<?php echo htmlspecialchars(resolve_admin_img_path($item['image'])); ?>" class="max-w-full max-h-full object-contain">
                             <input type="hidden" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image']); ?>">
                             <button type="button" onclick="this.parentElement.remove()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center">X</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4">
                         <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700 inline-block">
                            <i class="fas fa-plus"></i> Add Certificates
                            <input type="file" class="hidden" accept="image/*" multiple onchange="addCertificateImages(this)">
                        </label>
                    </div>
                    <script>
                        function addCertificateImages(input) {
                             handleMultiFileSelect(input, 'certificates-container', (url) => `
                <div class="certificate-item border p-2 rounded bg-gray-50 relative flex justify-center items-center h-32">
                     <img src="../${url}" class="max-w-full max-h-full object-contain">
                     <input type="hidden" name="data[items][{{INDEX}}][image]" value="${url}">
                     <button type="button" onclick="this.parentElement.remove()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center">X</button>
                </div>
            `);
                        }
                    </script>
                <?php elseif($type === 'smile_simulator'): ?>
                    <!-- Smile Simulator Component Options -->
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-4">
                        <h3 class="text-sm font-bold text-blue-800 mb-2"><i class="fas fa-magic"></i> Hollywood Smile Simulator Settings</h3>
                        <p class="text-xs text-blue-600">Customize the English texts, labels, and alignment of the AI smile simulator widget.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Widget Position (Alignment)</label>
                            <select name="data[align]" class="w-full border p-2 rounded">
                                <option value="left" <?php echo ($form_data['align'] ?? 'left') === 'left' ? 'selected' : ''; ?>>Left Aligned</option>
                                <option value="center" <?php echo ($form_data['align'] ?? 'left') === 'center' ? 'selected' : ''; ?>>Centered</option>
                                <option value="right" <?php echo ($form_data['align'] ?? 'left') === 'right' ? 'selected' : ''; ?>>Right Aligned</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Before/After Cases (Transformations)</label>
                            <select name="data[show_cases]" class="w-full border p-2 rounded">
                                <option value="yes" <?php echo ($form_data['show_cases'] ?? 'no') === 'yes' ? 'selected' : ''; ?>>Show Side-by-Side Cases</option>
                                <option value="no" <?php echo ($form_data['show_cases'] ?? 'no') === 'no' ? 'selected' : ''; ?>>Hide Cases (Simulator Only)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Badge Tag</label>
                            <input type="text" name="data[tag]" value="<?php echo htmlspecialchars($form_data['tag'] ?? 'AI TECHNOLOGY'); ?>" class="w-full border p-2 rounded">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description / Subtitle</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="2"><?php echo htmlspecialchars($form_data['description'] ?? 'Upload your photo and see your perfect smile in seconds.'); ?></textarea>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Upload Box Customization</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Upload Title</label>
                                <input type="text" name="data[upload_title]" value="<?php echo htmlspecialchars($form_data['upload_title'] ?? 'Upload Photo'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Upload Description</label>
                                <input type="text" name="data[upload_desc]" value="<?php echo htmlspecialchars($form_data['upload_desc'] ?? 'Upload a clear, front-facing smiling photo.'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Drag & Drop Text</label>
                                <input type="text" name="data[drag_drop]" value="<?php echo htmlspecialchars($form_data['drag_drop'] ?? 'Drag & Drop'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Click File Text</label>
                                <input type="text" name="data[click_file]" value="<?php echo htmlspecialchars($form_data['click_file'] ?? 'or click to choose'); ?>" class="w-full border p-2 rounded">
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Buttons Overrides</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Generate Button Text</label>
                                <input type="text" name="data[btn_generate]" value="<?php echo htmlspecialchars($form_data['btn_generate'] ?? 'Generate Smile'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Book Appointment Button Text</label>
                                <input type="text" name="data[btn_appointment]" value="<?php echo htmlspecialchars($form_data['btn_appointment'] ?? 'Book Appointment'); ?>" class="w-full border p-2 rounded">
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Slider & Status Text Settings</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Before Image Label</label>
                                <input type="text" name="data[label_before]" value="<?php echo htmlspecialchars($form_data['label_before'] ?? 'BEFORE'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">After Image Label</label>
                                <input type="text" name="data[label_after]" value="<?php echo htmlspecialchars($form_data['label_after'] ?? 'AFTER'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Designing Smile Text</label>
                                <input type="text" name="data[text_processing]" value="<?php echo htmlspecialchars($form_data['text_processing'] ?? 'Designing Smile...'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Designing Subtitle Text</label>
                                <input type="text" name="data[text_processing_sub]" value="<?php echo htmlspecialchars($form_data['text_processing_sub'] ?? 'AI is applying Hollywood Smile...'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-bold text-gray-700">Demo Instruction Text</label>
                                <input type="text" name="data[text_demo]" value="<?php echo htmlspecialchars($form_data['text_demo'] ?? 'Drag the slider to see the demo. Upload your photo to test.'); ?>" class="w-full border p-2 rounded">
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Before/After Slide Cases (Single Combined Image)</label>
                        <p class="text-xs text-gray-500 mb-3">Add real client cases to display side-by-side with the AI Smile Simulator (only visible on left/right alignments).</p>
                        <div id="smile-cases-container" class="space-y-4">
                            <?php 
                            $items = $form_data['items'] ?? [];
                            foreach($items as $i => $item): 
                                $uniqueId = 'smile_case_' . $i . '_' . rand(100,999);
                            ?>
                               <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-4">
                                   <div class="grid grid-cols-1 gap-4">
                                       <!-- Combined Image -->
                                       <div>
                                           <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Before/After Image (Combined)</label>
                                           <div class="flex gap-2">
                                               <input type="text" id="<?php echo $uniqueId; ?>" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm" placeholder="Combined Image URL">
                                               <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                    <i class="fas fa-upload mr-1"></i> Upload
                                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '<?php echo $uniqueId; ?>')">
                                               </label>
                                           </div>
                                           <?php if(!empty($item['image'])): ?>
                                               <img src="../<?php echo htmlspecialchars($item['image']); ?>" class="mt-2 h-20 object-cover rounded border">
                                           <?php endif; ?>
                                       </div>
                                   </div>
                                   <div>
                                       <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Case Title / Description</label>
                                       <input type="text" name="data[items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="w-full border p-1 rounded font-bold" placeholder="e.g. Case #1 - Zirconium Veneers">
                                   </div>
                                   <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Case</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addSmileCase()" class="text-sm text-blue-600 font-bold mt-2 inline-block"><i class="fas fa-plus"></i> Add New Case</button>
                    </div>

                    <script>
                        function addSmileCase() {
                            const uniqueId = 'smile_case_' + Date.now() + '_' + Math.floor(Math.random()*100);
                            addItem('smile-cases-container', `
                               <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-4">
                                   <div class="grid grid-cols-1 gap-4">
                                       <!-- Combined Image -->
                                       <div>
                                           <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Before/After Image (Combined)</label>
                                           <div class="flex gap-2">
                                               <input type="text" id="${uniqueId}" name="data[items][{{INDEX}}][image]" value="" class="flex-1 border p-1 rounded text-sm" placeholder="Combined Image URL">
                                               <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                    <i class="fas fa-upload mr-1"></i> Upload
                                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${uniqueId}')">
                                               </label>
                                           </div>
                                       </div>
                                   </div>
                                   <div>
                                       <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Case Title / Description</label>
                                       <input type="text" name="data[items][{{INDEX}}][title]" value="" class="w-full border p-1 rounded font-bold" placeholder="e.g. Case #1 - Zirconium Veneers">
                                   </div>
                                   <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Case</button>
                               </div>`);
                        }
                    </script>
                <?php elseif($type === 'before_after'): ?>
                    <!-- Before / After Component Options -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description / Content</label>
                        <textarea name="data[content]" class="w-full border p-2 rounded" rows="3" placeholder="Explain the results shown in the images below..."><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Alignment / Layout</label>
                            <select name="data[align]" class="w-full border p-2 rounded">
                                <option value="left" <?php echo ($form_data['align'] ?? 'left') === 'left' ? 'selected' : ''; ?>>Text Left, Slider Right</option>
                                <option value="right" <?php echo ($form_data['align'] ?? 'left') === 'right' ? 'selected' : ''; ?>>Slider Left, Text Right</option>
                                <option value="center" <?php echo ($form_data['align'] ?? 'left') === 'center' ? 'selected' : ''; ?>>Stacked Centered</option>
                            </select>
                        </div>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Before/After Cases (Single Combined Image)</label>
                        <div id="before-after-container" class="space-y-4">
                            <?php 
                            $items = $form_data['items'] ?? [];
                            foreach($items as $i => $item): 
                                $uniqueId = 'ba_img_' . $i . '_' . rand(100,999);
                            ?>
                               <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-4">
                                   <div class="grid grid-cols-1 gap-4">
                                       <!-- Combined Image -->
                                       <div>
                                           <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Before/After Image (Combined)</label>
                                           <div class="flex gap-2">
                                               <input type="text" id="<?php echo $uniqueId; ?>" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm" placeholder="Combined Image URL">
                                               <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                    <i class="fas fa-upload mr-1"></i> Upload
                                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '<?php echo $uniqueId; ?>')">
                                               </label>
                                           </div>
                                           <?php if(!empty($item['image'])): ?>
                                               <img src="../<?php echo htmlspecialchars($item['image']); ?>" class="mt-2 h-20 object-cover rounded border">
                                           <?php endif; ?>
                                       </div>
                                   </div>
                                   <div>
                                       <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Case Title / Description</label>
                                       <input type="text" name="data[items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="w-full border p-1 rounded font-bold" placeholder="e.g. Case #1 - Zirconium Veneers">
                                   </div>
                                   <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Case</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addBeforeAfterCase()" class="text-sm text-blue-600 font-bold mt-2 inline-block"><i class="fas fa-plus"></i> Add New Case</button>
                    </div>

                    <script>
                        function addBeforeAfterCase() {
                            const uniqueId = 'ba_img_' + Date.now() + '_' + Math.floor(Math.random()*100);
                            addItem('before-after-container', `
                               <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-4">
                                   <div class="grid grid-cols-1 gap-4">
                                       <!-- Combined Image -->
                                       <div>
                                           <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Before/After Image (Combined)</label>
                                           <div class="flex gap-2">
                                               <input type="text" id="${uniqueId}" name="data[items][{{INDEX}}][image]" value="" class="flex-1 border p-1 rounded text-sm" placeholder="Combined Image URL">
                                               <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                    <i class="fas fa-upload mr-1"></i> Upload
                                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${uniqueId}')">
                                               </label>
                                           </div>
                                       </div>
                                   </div>
                                   <div>
                                       <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Case Title / Description</label>
                                       <input type="text" name="data[items][{{INDEX}}][title]" value="" class="w-full border p-1 rounded font-bold" placeholder="e.g. Case #1 - Zirconium Veneers">
                                   </div>
                                   <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Case</button>
                                </div>`);
                        }
                    </script>
                <?php elseif($type === 'before_after_ethereal'): ?>
                    <!-- Ethereal Before/After Component Options -->
                    <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200 mb-4">
                        <h3 class="text-sm font-bold text-indigo-800 mb-2"><i class="fas fa-columns"></i> Ethereal Before / After Side-by-Side Settings</h3>
                        <p class="text-xs text-indigo-600">Customize the premium Before/After side-by-side section with separate before and after uploads for each case.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Badge Tag</label>
                            <input type="text" name="data[tag]" value="<?php echo htmlspecialchars($form_data['tag'] ?? 'DÖNÜŞÜMLER'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Alignment / Layout</label>
                            <select name="data[align]" class="w-full border p-2 rounded">
                                <option value="left" <?php echo ($form_data['align'] ?? 'left') === 'left' ? 'selected' : ''; ?>>Text Left, Photos Right</option>
                                <option value="right" <?php echo ($form_data['align'] ?? 'left') === 'right' ? 'selected' : ''; ?>>Photos Left, Text Right</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? 'Eşsiz Değişim Hikayeleri'); ?>" class="w-full border p-2 rounded">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description / Content</label>
                        <textarea name="data[content]" class="w-full border p-2 rounded" rows="3" placeholder="Explain the results shown in the images below..."><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Before/After Cases (Separate Before & After Uploads)</label>
                        <div id="before-after-ethereal-container" class="space-y-4">
                            <?php 
                            $items = $form_data['items'] ?? [];
                            foreach($items as $i => $item): 
                                $uniqueBeforeId = 'ba_ethereal_before_' . $i . '_' . rand(100,999);
                                $uniqueAfterId = 'ba_ethereal_after_' . $i . '_' . rand(100,999);
                            ?>
                               <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-4">
                                   <div class="grid grid-cols-2 gap-4">
                                       <!-- Before Image -->
                                       <div>
                                           <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Before Image</label>
                                           <div class="flex gap-2">
                                               <input type="text" id="<?php echo $uniqueBeforeId; ?>" name="data[items][<?php echo $i; ?>][before_image]" value="<?php echo htmlspecialchars($item['before_image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Before Image URL">
                                               <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                    <i class="fas fa-upload mr-1"></i> Upload
                                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '<?php echo $uniqueBeforeId; ?>')">
                                               </label>
                                           </div>
                                           <?php if(!empty($item['before_image'])): ?>
                                               <img src="../<?php echo htmlspecialchars($item['before_image']); ?>" id="<?php echo $uniqueBeforeId; ?>_preview" class="mt-2 h-20 object-cover rounded border">
                                           <?php else: ?>
                                               <img src="" id="<?php echo $uniqueBeforeId; ?>_preview" class="mt-2 h-20 object-cover rounded border hidden">
                                           <?php endif; ?>
                                       </div>

                                       <!-- After Image -->
                                       <div>
                                           <label class="block text-xs font-bold text-gray-500 uppercase mb-1">After Image</label>
                                           <div class="flex gap-2">
                                               <input type="text" id="<?php echo $uniqueAfterId; ?>" name="data[items][<?php echo $i; ?>][after_image]" value="<?php echo htmlspecialchars($item['after_image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="After Image URL">
                                               <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                    <i class="fas fa-upload mr-1"></i> Upload
                                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '<?php echo $uniqueAfterId; ?>')">
                                               </label>
                                           </div>
                                           <?php if(!empty($item['after_image'])): ?>
                                               <img src="../<?php echo htmlspecialchars($item['after_image']); ?>" id="<?php echo $uniqueAfterId; ?>_preview" class="mt-2 h-20 object-cover rounded border">
                                           <?php else: ?>
                                               <img src="" id="<?php echo $uniqueAfterId; ?>_preview" class="mt-2 h-20 object-cover rounded border hidden">
                                           <?php endif; ?>
                                       </div>
                                   </div>
                                   <div>
                                       <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Case Title / Description</label>
                                       <input type="text" name="data[items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="w-full border p-1 rounded font-bold" placeholder="e.g. Case #1 - Zirconium Veneers">
                                   </div>
                                   <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Case</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addBeforeAfterEtherealCase()" class="text-sm text-blue-600 font-bold mt-2 inline-block"><i class="fas fa-plus"></i> Add New Case</button>
                    </div>

                    <script>
                        function addBeforeAfterEtherealCase() {
                            const randVal = Math.floor(Math.random()*100);
                            const idBefore = 'ba_ethereal_before_' + Date.now() + '_' + randVal;
                            const idAfter = 'ba_ethereal_after_' + Date.now() + '_' + randVal;
                            addItem('before-after-ethereal-container', `
                                <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-4">
                                    <div class="grid grid-cols-2 gap-4">
                                        <!-- Before Image -->
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Before Image</label>
                                            <div class="flex gap-2">
                                                <input type="text" id="${idBefore}" name="data[items][{{INDEX}}][before_image]" value="" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Before Image URL">
                                                <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                     <i class="fas fa-upload mr-1"></i> Upload
                                                     <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${idBefore}')">
                                                </label>
                                            </div>
                                            <img src="" id="${idBefore}_preview" class="mt-2 h-20 object-cover rounded border hidden">
                                        </div>

                                        <!-- After Image -->
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">After Image</label>
                                            <div class="flex gap-2">
                                                <input type="text" id="${idAfter}" name="data[items][{{INDEX}}][after_image]" value="" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="After Image URL">
                                                <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                     <i class="fas fa-upload mr-1"></i> Upload
                                                     <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${idAfter}')">
                                                </label>
                                            </div>
                                            <img src="" id="${idAfter}_preview" class="mt-2 h-20 object-cover rounded border hidden">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Case Title / Description</label>
                                        <input type="text" name="data[items][{{INDEX}}][title]" value="" class="w-full border p-1 rounded font-bold" placeholder="e.g. Case #1 - Zirconium Veneers">
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold self-end text-sm">Remove Case</button>
                                </div>
                            `);
                        }
                    </script>
                <?php elseif($type === 'hero_ethereal'): ?>
                    <!-- Ethereal Hero Section -->
                    <div class="bg-yellow-50 p-4 rounded border border-yellow-200 mb-4">
                        <h3 class="font-bold text-yellow-800 text-sm"><i class="fas fa-magic"></i> Ethereal Hero Section Settings</h3>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Badge Tag</label>
                            <input type="text" name="data[tag]" value="<?php echo htmlspecialchars($form_data['tag'] ?? 'Estetik Diş Hekimliği'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Background Big Text</label>
                            <input type="text" name="data[bg_text]" value="<?php echo htmlspecialchars($form_data['bg_text'] ?? 'AURA'); ?>" class="w-full border p-2 rounded" placeholder="AURA">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button Link</label>
                            <input type="text" name="data[primary_btn_link]" value="<?php echo htmlspecialchars($form_data['primary_btn_link'] ?? '#contact'); ?>" class="w-full border p-2 rounded">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title (Supports HTML like &lt;br/&gt; or &lt;span class="text-primary italic"&gt;)</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button Text</label>
                            <input type="text" name="data[primary_btn_text]" value="<?php echo htmlspecialchars($form_data['primary_btn_text'] ?? 'Randevu Al'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button Text</label>
                            <input type="text" name="data[secondary_btn_text]" value="<?php echo htmlspecialchars($form_data['secondary_btn_text'] ?? 'Hizmetlerimizi İnceleyin'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button Link</label>
                            <input type="text" name="data[secondary_btn_link]" value="<?php echo htmlspecialchars($form_data['secondary_btn_link'] ?? '#services'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Hero Image</label>
                            <div class="flex gap-2">
                                <input type="text" id="hero_ethereal_img_input" name="data[bg_image]" value="<?php echo htmlspecialchars($form_data['bg_image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50 text-sm" placeholder="Image URL">
                                <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                    <i class="fas fa-upload mr-1"></i> Upload
                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, 'hero_ethereal_img_input')">
                                </label>
                            </div>
                            <?php if(!empty($form_data['bg_image'])): ?>
                                <img src="<?php echo htmlspecialchars(resolve_admin_img_path($form_data['bg_image'])); ?>" class="mt-2 h-20 object-cover rounded border">
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="border-t pt-4 mt-4 grid grid-cols-2 gap-4">
                        <div class="border p-4 rounded bg-gray-50 space-y-3">
                            <h4 class="font-bold text-sm text-gray-800">Floating Card 1 (Top Right)</h4>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Title</label>
                                <input type="text" name="data[float_card_1_title]" value="<?php echo htmlspecialchars($form_data['float_card_1_title'] ?? '24/7 Servis'); ?>" class="w-full border p-1 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Description</label>
                                <input type="text" name="data[float_card_1_desc]" value="<?php echo htmlspecialchars($form_data['float_card_1_desc'] ?? 'Her an hazırız'); ?>" class="w-full border p-1 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Material Icon Name</label>
                                <input type="text" name="data[float_card_1_icon]" value="<?php echo htmlspecialchars($form_data['float_card_1_icon'] ?? 'schedule'); ?>" class="w-full border p-1 rounded text-sm">
                            </div>
                        </div>
                        <div class="border p-4 rounded bg-gray-50 space-y-3">
                            <h4 class="font-bold text-sm text-gray-800">Floating Card 2 (Bottom Left)</h4>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Title</label>
                                <input type="text" name="data[float_card_2_title]" value="<?php echo htmlspecialchars($form_data['float_card_2_title'] ?? 'Modern Tanı'); ?>" class="w-full border p-1 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Description</label>
                                <input type="text" name="data[float_card_2_desc]" value="<?php echo htmlspecialchars($form_data['float_card_2_desc'] ?? 'Hızlı & Doğru'); ?>" class="w-full border p-1 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Material Icon Name</label>
                                <input type="text" name="data[float_card_2_icon]" value="<?php echo htmlspecialchars($form_data['float_card_2_icon'] ?? 'heart_check'); ?>" class="w-full border p-1 rounded text-sm">
                            </div>
                        </div>
                    </div>



                <?php elseif($type === 'services_ethereal'): ?>
                    <!-- Ethereal Services Section -->
                    <div class="bg-yellow-50 p-4 rounded border border-yellow-200 mb-4">
                        <h3 class="font-bold text-yellow-800 text-sm"><i class="fas fa-magic"></i> Ethereal Services Section Settings</h3>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? 'Premium Tedavi Hizmetleri'); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Service Items</label>
                        <div id="ethereal-services-container" class="space-y-4">
                            <?php 
                            $items = $form_data['items'] ?? [];
                            foreach($items as $i => $item): 
                                $uniqueId = 'srv_img_' . $i . '_' . rand(100,999);
                            ?>
                                <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Service Title</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="w-full border p-1 rounded font-bold" placeholder="Title">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Material Icon Name (Fallback)</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][icon]" value="<?php echo htmlspecialchars($item['icon'] ?? ''); ?>" class="w-full border p-1 rounded" placeholder="Icon name (e.g. dentistry, diamond, flare)">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Service Image (Optional - overrides icon)</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="<?php echo $uniqueId; ?>" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Image URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                <i class="fas fa-upload mr-1"></i> Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '<?php echo $uniqueId; ?>')">
                                            </label>
                                        </div>
                                        <?php if(!empty($item['image'])): ?>
                                            <img src="<?php echo htmlspecialchars(resolve_admin_img_path($item['image'])); ?>" class="mt-2 h-16 object-cover rounded border">
                                        <?php endif; ?>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Details Link</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][link]" value="<?php echo htmlspecialchars($item['link'] ?? '#'); ?>" class="w-full border p-1 rounded" placeholder="Link">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Description</label>
                                        <textarea name="data[items][<?php echo $i; ?>][description]" class="w-full border p-1 rounded" rows="2" placeholder="Explain the service..."><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addEtherealService()" class="text-sm text-blue-600 font-bold mt-2 inline-block"><i class="fas fa-plus"></i> Add Service</button>
                    </div>

                    <script>
                        function addEtherealService() {
                            const uniqueId = 'srv_img_' + Date.now() + '_' + Math.floor(Math.random()*100);
                            addItem('ethereal-services-container', `
                                <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Service Title</label>
                                            <input type="text" name="data[items][{{INDEX}}][title]" value="" class="w-full border p-1 rounded font-bold" placeholder="Title">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Material Icon Name (Fallback)</label>
                                            <input type="text" name="data[items][{{INDEX}}][icon]" value="" class="w-full border p-1 rounded" placeholder="Icon name (e.g. dentistry, diamond, flare)">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Service Image (Optional - overrides icon)</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="${uniqueId}" name="data[items][{{INDEX}}][image]" value="" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Image URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                <i class="fas fa-upload mr-1"></i> Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${uniqueId}')">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Details Link</label>
                                            <input type="text" name="data[items][{{INDEX}}][link]" value="#" class="w-full border p-1 rounded" placeholder="Link">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Description</label>
                                        <textarea name="data[items][{{INDEX}}][description]" class="w-full border p-1 rounded" rows="2" placeholder="Explain the service..."></textarea>
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                                </div>`);
                        }
                    </script>

                <?php elseif($type === 'about_ethereal'): ?>
                    <!-- Ethereal About Section -->
                    <div class="bg-yellow-50 p-4 rounded border border-yellow-200 mb-4">
                        <h3 class="font-bold text-yellow-800 text-sm"><i class="fas fa-magic"></i> Ethereal About Section Settings</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Badge Tag</label>
                            <input type="text" name="data[tag]" value="<?php echo htmlspecialchars($form_data['tag'] ?? 'Hikayemiz'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Layout Alignment</label>
                            <select name="data[align]" class="w-full border p-2 rounded">
                                <option value="left" <?php echo ($form_data['align'] ?? 'left') === 'left' ? 'selected' : ''; ?>>Image Left, Text Right</option>
                                <option value="right" <?php echo ($form_data['align'] ?? 'left') === 'right' ? 'selected' : ''; ?>>Text Left, Image Right</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Main Paragraph Content (Supports HTML/rich text)</label>
                        <textarea name="data[content]" class="w-full border p-2 rounded" rows="4"><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Action Button Text</label>
                            <input type="text" name="data[btn_text]" value="<?php echo htmlspecialchars($form_data['btn_text'] ?? 'DETAYLI BİLGİ ALIN'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Action Button Link</label>
                            <input type="text" name="data[btn_link]" value="<?php echo htmlspecialchars($form_data['btn_link'] ?? '#'); ?>" class="w-full border p-2 rounded">
                        </div>
                    </div>
                    
                    <div class="border p-4 rounded bg-gray-50 space-y-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">Left Column Portrait Image</h4>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Portrait Image</label>
                            <div class="flex gap-2">
                                <input type="text" id="about_ethereal_img_input" name="data[image]" value="<?php echo htmlspecialchars($form_data['image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50 text-sm" placeholder="Image URL">
                                <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                    <i class="fas fa-upload mr-1"></i> Upload
                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, 'about_ethereal_img_input')">
                                </label>
                            </div>
                            <?php if(!empty($form_data['image'])): ?>
                                <img src="<?php echo htmlspecialchars(resolve_admin_img_path($form_data['image'])); ?>" class="mt-2 h-20 object-cover rounded border">
                            <?php endif; ?>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Floating Badge Tag</label>
                                <input type="text" name="data[image_caption_title]" value="<?php echo htmlspecialchars($form_data['image_caption_title'] ?? 'Gülüşünüz Bizim Sanatımızdır'); ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Floating Badge Title</label>
                                <input type="text" name="data[image_caption_subtitle]" value="<?php echo htmlspecialchars($form_data['image_caption_subtitle'] ?? 'Ethereal Dental Excellence'); ?>" class="w-full border p-2 rounded">
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Feature Badges</label>
                        <div id="ethereal-features-container" class="space-y-4">
                            <?php 
                            $features = $form_data['features'] ?? [];
                            foreach($features as $i => $feature): 
                            ?>
                                <div class="border p-4 rounded bg-gray-50 flex gap-4 items-center relative">
                                    <div class="flex-1">
                                        <input type="text" name="data[features][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($feature['title'] ?? ''); ?>" class="w-full mb-1 border p-1 rounded" placeholder="Badge Title (e.g. VIP)">
                                    </div>
                                    <div class="flex-1">
                                        <input type="text" name="data[features][<?php echo $i; ?>][subtitle]" value="<?php echo htmlspecialchars($feature['subtitle'] ?? ''); ?>" class="w-full mb-1 border p-1 rounded" placeholder="Badge Subtitle">
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold px-2">X</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addEtherealFeature()" class="text-sm text-blue-600 font-bold mt-2 inline-block"><i class="fas fa-plus"></i> Add Feature Badge</button>
                    </div>

                    <script>
                        function addEtherealFeature() {
                            addItem('ethereal-features-container', `
                                <div class="border p-4 rounded bg-gray-50 flex gap-4 items-center relative">
                                    <div class="flex-1">
                                        <input type="text" name="data[features][{{INDEX}}][title]" value="" class="w-full mb-1 border p-1 rounded" placeholder="Badge Title (e.g. VIP)">
                                    </div>
                                    <div class="flex-1">
                                        <input type="text" name="data[features][{{INDEX}}][subtitle]" value="" class="w-full mb-1 border p-1 rounded" placeholder="Badge Subtitle">
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold px-2">X</button>
                                </div>`);
                        }
                    </script>

                <?php elseif($type === 'team_ethereal'): ?>
                    <!-- Ethereal Team Section -->
                    <div class="bg-yellow-50 p-4 rounded border border-yellow-200 mb-4">
                        <h3 class="font-bold text-yellow-800 text-sm"><i class="fas fa-magic"></i> Ethereal Team Section Settings</h3>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? 'Uzman Ekibimizle Tanışın'); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Team Members (Doctors)</label>
                        <div id="ethereal-doctors-container" class="space-y-4">
                            <?php 
                            $items = $form_data['items'] ?? [];
                            foreach($items as $i => $item): 
                                $uniqueId = 'doc_img_' . $i . '_' . rand(100,999);
                            ?>
                                <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                    <div class="grid grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Doctor Name</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][name]" value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>" class="w-full border p-1 rounded font-bold" placeholder="Name">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Doctor Role</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][role]" value="<?php echo htmlspecialchars($item['role'] ?? ''); ?>" class="w-full border p-1 rounded" placeholder="Role">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Specialty Tag</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][tag]" value="<?php echo htmlspecialchars($item['tag'] ?? ''); ?>" class="w-full border p-1 rounded" placeholder="Tag (e.g. KOZMETİK UZMANI)">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Portrait Image</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="<?php echo $uniqueId; ?>" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Image URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                <i class="fas fa-upload mr-1"></i> Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '<?php echo $uniqueId; ?>')">
                                            </label>
                                        </div>
                                        <?php if(!empty($item['image'])): ?>
                                            <img src="<?php echo htmlspecialchars(resolve_admin_img_path($item['image'])); ?>" class="mt-2 h-16 object-cover rounded border">
                                        <?php endif; ?>
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addEtherealDoctor()" class="text-sm text-blue-600 font-bold mt-2 inline-block"><i class="fas fa-plus"></i> Add Team Member</button>
                    </div>

                    <script>
                        function addEtherealDoctor() {
                            const uniqueId = 'doc_img_' + Date.now() + '_' + Math.floor(Math.random()*100);
                            addItem('ethereal-doctors-container', `
                                <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                    <div class="grid grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Doctor Name</label>
                                            <input type="text" name="data[items][{{INDEX}}][name]" value="" class="w-full border p-1 rounded font-bold" placeholder="Name">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Doctor Role</label>
                                            <input type="text" name="data[items][{{INDEX}}][role]" value="" class="w-full border p-1 rounded" placeholder="Role">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Specialty Tag</label>
                                            <input type="text" name="data[items][{{INDEX}}][tag]" value="" class="w-full border p-1 rounded" placeholder="Tag (e.g. KOZMETİK UZMANI)">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Portrait Image</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="${uniqueId}" name="data[items][{{INDEX}}][image]" value="" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Image URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                <i class="fas fa-upload mr-1"></i> Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${uniqueId}')">
                                            </label>
                                        </div>
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                                </div>`);
                        }
                    </script>

                <?php elseif($type === 'testimonials_ethereal'): ?>
                    <!-- Ethereal Testimonials Section -->
                    <div class="bg-yellow-50 p-4 rounded border border-yellow-200 mb-4">
                        <h3 class="font-bold text-yellow-800 text-sm"><i class="fas fa-magic"></i> Ethereal Testimonials Section Settings</h3>
                    </div>
                    <div class="border-t pt-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Patient Feedback</label>
                        <div id="ethereal-testimonials-container" class="space-y-4">
                            <?php 
                            $items = $form_data['items'] ?? [];
                            foreach($items as $i => $item): 
                                $uniqueId = 'test_img_' . $i . '_' . rand(100,999);
                            ?>
                                <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Name</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][name]" value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>" class="w-full border p-1 rounded font-bold" placeholder="Name">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Role / Subtitle</label>
                                            <input type="text" name="data[items][<?php echo $i; ?>][role]" value="<?php echo htmlspecialchars($item['role'] ?? ''); ?>" class="w-full border p-1 rounded" placeholder="Role (e.g. Moda Tasarımcısı)">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Photo</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="<?php echo $uniqueId; ?>" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image'] ?? ''); ?>" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Image URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                <i class="fas fa-upload mr-1"></i> Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '<?php echo $uniqueId; ?>')">
                                            </label>
                                        </div>
                                        <?php if(!empty($item['image'])): ?>
                                            <img src="<?php echo htmlspecialchars(resolve_admin_img_path($item['image'])); ?>" class="mt-2 h-16 object-cover rounded border">
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Review Quote (Text)</label>
                                        <textarea name="data[items][<?php echo $i; ?>][text]" class="w-full border p-1 rounded" rows="2" placeholder="Write their quote..."><?php echo htmlspecialchars($item['text'] ?? ''); ?></textarea>
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addEtherealTestimonial()" class="text-sm text-blue-600 font-bold mt-2 inline-block"><i class="fas fa-plus"></i> Add Testimonial</button>
                    </div>

                    <script>
                        function addEtherealTestimonial() {
                            const uniqueId = 'test_img_' + Date.now() + '_' + Math.floor(Math.random()*100);
                            addItem('ethereal-testimonials-container', `
                                <div class="border p-4 rounded bg-gray-50 relative flex flex-col gap-2">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Name</label>
                                            <input type="text" name="data[items][{{INDEX}}][name]" value="" class="w-full border p-1 rounded font-bold" placeholder="Name">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Role / Subtitle</label>
                                            <input type="text" name="data[items][{{INDEX}}][role]" value="" class="w-full border p-1 rounded" placeholder="Role (e.g. Moda Tasarımcısı)">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Photo</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="${uniqueId}" name="data[items][{{INDEX}}][image]" value="" class="flex-1 border p-1 rounded text-sm placeholder-gray-400" placeholder="Image URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                                <i class="fas fa-upload mr-1"></i> Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, '${uniqueId}')">
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Review Quote (Text)</label>
                                        <textarea name="data[items][{{INDEX}}][text]" class="w-full border p-1 rounded" rows="2" placeholder="Write their quote..."></textarea>
                                    </div>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                                </div>`);
                        }
                    </script>

                <?php elseif($type === 'cta_ethereal'): ?>
                    <!-- Ethereal CTA Section -->
                    <div class="bg-yellow-50 p-4 rounded border border-yellow-200 mb-4">
                        <h3 class="font-bold text-yellow-800 text-sm"><i class="fas fa-magic"></i> Ethereal CTA Section Settings</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Badge Tag</label>
                            <input type="text" name="data[tag]" value="<?php echo htmlspecialchars($form_data['tag'] ?? 'Yeni Hizmetimiz'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">CTA Image</label>
                            <div class="flex gap-2">
                                <input type="text" id="cta_ethereal_img_input" name="data[image]" value="<?php echo htmlspecialchars($form_data['image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50 text-sm" placeholder="Image URL">
                                <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700 text-sm flex items-center">
                                    <i class="fas fa-upload mr-1"></i> Upload
                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, 'cta_ethereal_img_input')">
                                </label>
                            </div>
                            <?php if(!empty($form_data['image'])): ?>
                                <img src="<?php echo htmlspecialchars(resolve_admin_img_path($form_data['image'])); ?>" class="mt-2 h-20 object-cover rounded border">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title (Supports HTML)</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description Text</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="2"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Button Text</label>
                            <input type="text" name="data[btn_text]" value="<?php echo htmlspecialchars($form_data['btn_text'] ?? 'HEMEN RANDEVU AL'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Button Link</label>
                            <input type="text" name="data[btn_link]" value="<?php echo htmlspecialchars($form_data['btn_link'] ?? '#contact'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Phone Number Link</label>
                            <input type="text" name="data[phone]" value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>" class="w-full border p-2 rounded" placeholder="e.g. +90 212 000 00 00">
                        </div>
                    </div>

                <?php elseif($type === 'statistics_ethereal'): ?>
                    <!-- Ethereal Statistics Section -->
                    <div class="bg-indigo-50 p-4 rounded border border-indigo-200 mb-4">
                        <h3 class="font-bold text-indigo-800 text-sm"><i class="fas fa-chart-bar"></i> Ethereal Statistics Section Settings</h3>
                        <p class="text-xs text-indigo-600">Customize the four animated stat columns displayed on the statistics banner.</p>
                    </div>
                    <div class="border-t pt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Statistics Items (4 columns)</label>
                        <div id="ethereal-stats-container" class="space-y-4">
                            <?php 
                            $items = $form_data['items'] ?? [];
                            for($i = 0; $i < 4; $i++): 
                                $item = $items[$i] ?? [];
                            ?>
                                <div class="border p-4 rounded bg-gray-50 flex gap-4 items-center">
                                    <div class="flex-none w-10 text-center font-bold text-gray-400">
                                        Col <?php echo ($i + 1); ?>
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-xs text-gray-500 font-bold">Value (e.g. 20K+)</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][value]" value="<?php echo htmlspecialchars($item['value'] ?? ''); ?>" class="w-full border p-1 rounded" placeholder="Value">
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-xs text-gray-500 font-bold">Label (e.g. Mutlu Hasta)</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][label]" value="<?php echo htmlspecialchars($item['label'] ?? ''); ?>" class="w-full border p-1 rounded" placeholder="Label">
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                <?php elseif($type === 'treatment_hero_ethereal'): ?>
                    <!-- Ethereal Treatment Hero -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 mb-4">
                        <h3 class="font-bold text-blue-800 text-sm"><i class="fas fa-magic"></i> Ethereal Treatment Hero Settings</h3>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Badge Tag</label>
                            <input type="text" name="data[tag]" value="<?php echo htmlspecialchars($form_data['tag'] ?? 'UZMANLIK ALANI'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Badge Icon Name (Material Symbol)</label>
                            <input type="text" name="data[icon]" value="<?php echo htmlspecialchars($form_data['icon'] ?? 'neurology'); ?>" class="w-full border p-2 rounded" placeholder="e.g. neurology, favorite, star">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Hero Image</label>
                            <div class="flex gap-2">
                                <input type="text" id="treatment_hero_img" name="data[bg_image]" value="<?php echo htmlspecialchars($form_data['bg_image'] ?? ''); ?>" class="flex-1 border p-2 rounded bg-gray-50 text-sm" placeholder="Image URL">
                                <label class="cursor-pointer bg-blue-600 text-white px-3 py-1 rounded font-bold hover:bg-blue-700 text-xs flex items-center justify-center">
                                    Upload
                                    <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, 'treatment_hero_img')">
                                </label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title (Supports HTML)</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button Text</label>
                            <input type="text" name="data[primary_btn_text]" value="<?php echo htmlspecialchars($form_data['primary_btn_text'] ?? 'Randevu Al'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button Link</label>
                            <input type="text" name="data[primary_btn_link]" value="<?php echo htmlspecialchars($form_data['primary_btn_link'] ?? '#contact'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button Text</label>
                            <input type="text" name="data[secondary_btn_text]" value="<?php echo htmlspecialchars($form_data['secondary_btn_text'] ?? 'Detaylı Bilgi'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button Link</label>
                            <input type="text" name="data[secondary_btn_link]" value="<?php echo htmlspecialchars($form_data['secondary_btn_link'] ?? '#'); ?>" class="w-full border p-2 rounded">
                        </div>
                    </div>
                    <div class="border p-4 rounded bg-gray-50 space-y-3 mt-4">
                        <h4 class="font-bold text-sm text-gray-800">Floating Badge Over Image (Optional)</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Badge Title</label>
                                <input type="text" name="data[badge_title]" value="<?php echo htmlspecialchars($form_data['badge_title'] ?? ''); ?>" class="w-full border p-1 rounded text-sm" placeholder="e.g. Başarı Oranı">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Badge Value</label>
                                <input type="text" name="data[badge_value]" value="<?php echo htmlspecialchars($form_data['badge_value'] ?? ''); ?>" class="w-full border p-1 rounded text-sm" placeholder="e.g. %94">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Badge Icon Name (Material Symbol)</label>
                                <input type="text" name="data[badge_icon]" value="<?php echo htmlspecialchars($form_data['badge_icon'] ?? ''); ?>" class="w-full border p-1 rounded text-sm" placeholder="e.g. verified">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Badge Description</label>
                                <input type="text" name="data[badge_desc]" value="<?php echo htmlspecialchars($form_data['badge_desc'] ?? ''); ?>" class="w-full border p-1 rounded text-sm" placeholder="e.g. akıllı teşhis...">
                            </div>
                        </div>
                    </div>

                <?php elseif($type === 'treatment_bento_ethereal'): ?>
                    <!-- Ethereal Treatment Bento Grid -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 mb-4">
                        <h3 class="font-bold text-blue-800 text-sm"><i class="fas fa-th-large"></i> Ethereal Treatment Bento Grid Settings</h3>
                        <p class="text-xs text-blue-600">Supports up to 3 customizable layout blocks inside the bento grid.</p>
                    </div>
                    <div class="space-y-6">
                        <?php 
                        $cards = $form_data['cards'] ?? [];
                        for($i = 0; $i < 3; $i++): 
                            $card = $cards[$i] ?? [];
                        ?>
                            <div class="border p-4 rounded bg-gray-50 space-y-4">
                                <h4 class="font-bold text-sm text-gray-800 border-b pb-2">Bento Block <?php echo ($i + 1); ?></h4>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700">Block Title</label>
                                        <input type="text" name="data[cards][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($card['title'] ?? ''); ?>" class="w-full border p-1 rounded text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700">Material Icon Name</label>
                                        <input type="text" name="data[cards][<?php echo $i; ?>][icon]" value="<?php echo htmlspecialchars($card['icon'] ?? ''); ?>" class="w-full border p-1 rounded text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700">Column Span</label>
                                        <select name="data[cards][<?php echo $i; ?>][col_span]" class="w-full border p-1 rounded text-sm">
                                            <option value="1" <?php echo (($card['col_span'] ?? 1) == 1) ? 'selected' : ''; ?>>1 Column</option>
                                            <option value="2" <?php echo (($card['col_span'] ?? 1) == 2) ? 'selected' : ''; ?>>2 Columns</option>
                                            <option value="3" <?php echo (($card['col_span'] ?? 1) == 3) ? 'selected' : ''; ?>>3 Columns</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700">Description</label>
                                    <textarea name="data[cards][<?php echo $i; ?>][description]" class="w-full border p-1 rounded text-sm" rows="2"><?php echo htmlspecialchars($card['description'] ?? ''); ?></textarea>
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700">Layout Style</label>
                                        <select name="data[cards][<?php echo $i; ?>][sub_style]" class="w-full border p-1 rounded text-sm">
                                            <option value="checklist" <?php echo (($card['sub_style'] ?? 'checklist') === 'checklist') ? 'selected' : ''; ?>>Checklist</option>
                                            <option value="chips" <?php echo (($card['sub_style'] ?? 'checklist') === 'chips') ? 'selected' : ''; ?>>Chips/Tags</option>
                                            <option value="sub_cards" <?php echo (($card['sub_style'] ?? 'checklist') === 'sub_cards') ? 'selected' : ''; ?>>Sub Cards</option>
                                            <option value="image_split" <?php echo (($card['sub_style'] ?? 'checklist') === 'image_split') ? 'selected' : ''; ?>>Image Split (Horizontal)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700">Image (Image Split style only)</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="bento_card_img_<?php echo $i; ?>" name="data[cards][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($card['image'] ?? ''); ?>" class="flex-1 border p-1 rounded bg-gray-50 text-xs" placeholder="URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-2 py-1 rounded font-bold hover:bg-blue-700 text-[10px] flex items-center justify-center">
                                                Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, 'bento_card_img_<?php echo $i; ?>')">
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700">Button Text / Link</label>
                                        <div class="flex gap-1">
                                            <input type="text" name="data[cards][<?php echo $i; ?>][btn_text]" value="<?php echo htmlspecialchars($card['btn_text'] ?? ''); ?>" class="w-1/2 border p-1 rounded text-xs" placeholder="Text">
                                            <input type="text" name="data[cards][<?php echo $i; ?>][btn_link]" value="<?php echo htmlspecialchars($card['btn_link'] ?? '#'); ?>" class="w-1/2 border p-1 rounded text-xs" placeholder="Link">
                                        </div>
                                    </div>
                                </div>
                                <div class="border p-3 rounded bg-white space-y-2">
                                    <label class="block text-xs font-bold text-gray-600">List Items (Up to 4)</label>
                                    <?php 
                                    $items = $card['items'] ?? [];
                                    for($j = 0; $j < 4; $j++):
                                        $item = $items[$j] ?? [];
                                    ?>
                                        <div class="grid grid-cols-2 gap-2">
                                            <input type="text" name="data[cards][<?php echo $i; ?>][items][<?php echo $j; ?>][title]" value="<?php echo htmlspecialchars(is_array($item) ? ($item['title'] ?? '') : $item); ?>" class="border p-1 rounded text-xs" placeholder="Item Title/Chip text">
                                            <input type="text" name="data[cards][<?php echo $i; ?>][items][<?php echo $j; ?>][desc]" value="<?php echo htmlspecialchars($item['desc'] ?? ''); ?>" class="border p-1 rounded text-xs" placeholder="Item Desc (Sub-cards only)">
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>

                <?php elseif($type === 'treatment_grid_ethereal'): ?>
                    <!-- Ethereal Treatment Grid -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 mb-4">
                        <h3 class="font-bold text-blue-800 text-sm"><i class="fas fa-th"></i> Ethereal Treatment Grid Settings</h3>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? 'Tedavi Yöntemleri'); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div class="space-y-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700">Grid Items (Up to 6)</label>
                        <?php 
                        $items = $form_data['items'] ?? [];
                        for($i = 0; $i < 6; $i++): 
                            $item = $items[$i] ?? [];
                        ?>
                            <div class="border p-4 rounded bg-gray-50 grid grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700">Item Title</label>
                                    <input type="text" name="data[items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="w-full border p-1 rounded text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700">Material Icon Name</label>
                                    <input type="text" name="data[items][<?php echo $i; ?>][icon]" value="<?php echo htmlspecialchars($item['icon'] ?? 'monitoring'); ?>" class="w-full border p-1 rounded text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700">Description</label>
                                    <input type="text" name="data[items][<?php echo $i; ?>][desc]" value="<?php echo htmlspecialchars($item['desc'] ?? ''); ?>" class="w-full border p-1 rounded text-sm">
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>

                <?php elseif($type === 'treatment_split_ethereal'): ?>
                    <!-- Ethereal Treatment Split Layout -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 mb-4">
                        <h3 class="font-bold text-blue-800 text-sm"><i class="fas fa-columns"></i> Ethereal Treatment Split Layout Settings</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Left Column (Checklist card) -->
                        <div class="border p-4 rounded bg-gray-50 space-y-4">
                            <h4 class="font-bold text-sm text-gray-800 border-b pb-2">Left Column Checklist Card</h4>
                            <div>
                                <label class="block text-xs font-bold text-gray-700">Card Title</label>
                                <input type="text" name="data[left_title]" value="<?php echo htmlspecialchars($form_data['left_title'] ?? 'Neden MEDLAB?'); ?>" class="w-full border p-1 rounded text-sm">
                            </div>
                            <div class="space-y-3">
                                <label class="block text-xs font-bold text-gray-600">Checklist Items (Up to 4)</label>
                                <?php 
                                $left_items = $form_data['left_items'] ?? [];
                                for($i = 0; $i < 4; $i++): 
                                    $item = $left_items[$i] ?? [];
                                ?>
                                    <div class="border p-2 rounded bg-white space-y-1">
                                        <div class="grid grid-cols-2 gap-2">
                                            <input type="text" name="data[left_items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="border p-1 rounded text-xs" placeholder="Title">
                                            <input type="text" name="data[left_items][<?php echo $i; ?>][icon]" value="<?php echo htmlspecialchars($item['icon'] ?? 'check_circle'); ?>" class="border p-1 rounded text-xs" placeholder="Icon">
                                        </div>
                                        <input type="text" name="data[left_items][<?php echo $i; ?>][desc]" value="<?php echo htmlspecialchars($item['desc'] ?? ''); ?>" class="w-full border p-1 rounded text-xs" placeholder="Description">
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Right Column (Stacked cards) -->
                        <div class="border p-4 rounded bg-gray-50 space-y-4">
                            <h4 class="font-bold text-sm text-gray-800 border-b pb-2">Right Column Stacked Cards</h4>
                            <div class="space-y-3">
                                <label class="block text-xs font-bold text-gray-600">Stacked Cards (Up to 4)</label>
                                <?php 
                                $right_items = $form_data['right_items'] ?? [];
                                for($i = 0; $i < 4; $i++): 
                                    $item = $right_items[$i] ?? [];
                                ?>
                                    <div class="border p-2 rounded bg-white space-y-1">
                                        <div class="grid grid-cols-2 gap-2">
                                            <input type="text" name="data[right_items][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" class="border p-1 rounded text-xs" placeholder="Title">
                                            <input type="text" name="data[right_items][<?php echo $i; ?>][icon]" value="<?php echo htmlspecialchars($item['icon'] ?? 'heart_plus'); ?>" class="border p-1 rounded text-xs" placeholder="Icon">
                                        </div>
                                        <input type="text" name="data[right_items][<?php echo $i; ?>][desc]" value="<?php echo htmlspecialchars($item['desc'] ?? ''); ?>" class="w-full border p-1 rounded text-xs" placeholder="Description">
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>

                <?php elseif($type === 'treatment_doctors_ethereal'): ?>
                    <!-- Ethereal Treatment Doctors -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 mb-4">
                        <h3 class="font-bold text-blue-800 text-sm"><i class="fas fa-user-md"></i> Ethereal Treatment Doctors Settings</h3>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-700">Section Title</label>
                            <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? 'Uzman Kadromuz'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Card Layout Style</label>
                            <select name="data[layout_style]" class="w-full border p-2 rounded">
                                <option value="circle" <?php echo (($form_data['layout_style'] ?? 'circle') === 'circle') ? 'selected' : ''; ?>>Circle Avatar (Neurology/Oncology Style)</option>
                                <option value="rectangle" <?php echo (($form_data['layout_style'] ?? 'circle') === 'rectangle') ? 'selected' : ''; ?>>Rectangular Card (Cardiology Style)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <input type="text" name="data[description]" value="<?php echo htmlspecialchars($form_data['description'] ?? 'Alanında dünya çapında deneyime sahip hekimlerimiz.'); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div class="space-y-4 mt-4">
                        <label class="block text-sm font-bold text-gray-700">Doctors List (Up to 6)</label>
                        <?php 
                        $items = $form_data['items'] ?? [];
                        for($i = 0; $i < 6; $i++): 
                            $item = $items[$i] ?? [];
                        ?>
                            <div class="border p-4 rounded bg-gray-50 space-y-3">
                                <h4 class="font-bold text-xs text-gray-600 border-b pb-1">Doctor <?php echo ($i + 1); ?></h4>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs text-gray-500 font-bold">Doctor Name</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][name]" value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>" class="w-full border p-1 rounded text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 font-bold">Role/Specialty</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][role]" value="<?php echo htmlspecialchars($item['role'] ?? ''); ?>" class="w-full border p-1 rounded text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 font-bold">Photo</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="dr_img_<?php echo $i; ?>" name="data[items][<?php echo $i; ?>][image]" value="<?php echo htmlspecialchars($item['image'] ?? ''); ?>" class="flex-1 border p-1 rounded bg-gray-50 text-xs" placeholder="URL">
                                            <label class="cursor-pointer bg-blue-600 text-white px-2 py-1 rounded font-bold hover:bg-blue-700 text-[10px] flex items-center justify-center">
                                                Upload
                                                <input type="file" class="hidden" accept="image/*" onchange="uploadImage(this, 'dr_img_<?php echo $i; ?>')">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-xs text-gray-500 font-bold">Title (e.g. Profesör)</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][tag]" value="<?php echo htmlspecialchars($item['tag'] ?? ''); ?>" class="w-full border p-1 rounded text-xs" placeholder="For Cardiology style">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 font-bold">Rating (e.g. 4.9)</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][rating]" value="<?php echo htmlspecialchars($item['rating'] ?? ''); ?>" class="w-full border p-1 rounded text-xs" placeholder="For Cardiology style">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 font-bold">Reviews count text</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][reviews]" value="<?php echo htmlspecialchars($item['reviews'] ?? ''); ?>" class="w-full border p-1 rounded text-xs" placeholder="e.g. 120+ Değerlendirme">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 font-bold">Chips (comma-separated)</label>
                                        <input type="text" name="data[items][<?php echo $i; ?>][chips]" value="<?php echo htmlspecialchars($item['chips'] ?? ''); ?>" class="w-full border p-1 rounded text-xs" placeholder="Epilepsi, EEG (Circle style)">
                                    </div>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>

                <?php elseif($type === 'treatment_cta_ethereal'): ?>
                    <!-- Ethereal Treatment CTA -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 mb-4">
                        <h3 class="font-bold text-blue-800 text-sm"><i class="fas fa-paper-plane"></i> Ethereal Treatment CTA Settings</h3>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Section Title</label>
                        <input type="text" name="data[title]" value="<?php echo htmlspecialchars($form_data['title'] ?? 'Sağlığınız İçin Bir Adım Atın'); ?>" class="w-full border p-2 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea name="data[description]" class="w-full border p-2 rounded" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button Text</label>
                            <input type="text" name="data[primary_btn_text]" value="<?php echo htmlspecialchars($form_data['primary_btn_text'] ?? 'Online Randevu Al'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Primary Button Link</label>
                            <input type="text" name="data[primary_btn_link]" value="<?php echo htmlspecialchars($form_data['primary_btn_link'] ?? '#contact'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button Text</label>
                            <input type="text" name="data[secondary_btn_text]" value="<?php echo htmlspecialchars($form_data['secondary_btn_text'] ?? 'Bizi Arayın: 444 0 MED'); ?>" class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Secondary Button Link</label>
                            <input type="text" name="data[secondary_btn_link]" value="<?php echo htmlspecialchars($form_data['secondary_btn_link'] ?? 'tel:4440633'); ?>" class="w-full border p-2 rounded">
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <div class="mt-8">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Save Changes</button>
            </div>
        </form>
    </div>
</body>
</html>
