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
                            <img src="../<?php echo htmlspecialchars($form_data['bg_image']); ?>" id="hero_bg_input_preview" class="mt-2 w-full h-32 object-cover rounded">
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
                                           <img src="../<?php echo htmlspecialchars($item['image']); ?>" id="spec_img_preview_<?php echo $i; ?>" class="absolute inset-0 w-full h-full object-cover">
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
                            <img src="../<?php echo htmlspecialchars($form_data['image']); ?>" id="content_img_input_preview" class="mt-2 w-32 h-32 object-cover rounded">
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
                             <img src="../<?php echo htmlspecialchars($item['image']); ?>" class="w-full h-32 object-cover rounded mb-2">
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
                             <img src="../<?php echo htmlspecialchars($item['image']); ?>" class="max-w-full max-h-full object-contain">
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
                <?php endif; ?>

            </div>

            <div class="mt-8">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Save Changes</button>
            </div>
        </form>
    </div>
</body>
</html>
