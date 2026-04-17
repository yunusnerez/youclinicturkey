<?php
require_once '../functions.php';
check_auth();

$data = get_data();
$settings = $data['settings'] ?? [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings['title'] = $_POST['title'] ?? 'YouClinic';
    $settings['logo_type'] = $_POST['logo_type'] ?? 'text';
    $settings['logo_text'] = $_POST['logo_text'] ?? 'YouClinic';
    $settings['whatsapp'] = $_POST['whatsapp'] ?? '';
    
    // Header CTA
    $settings['header_cta_text'] = $_POST['header_cta_text'] ?? 'Get Started';
    $settings['header_cta_link'] = $_POST['header_cta_link'] ?? '#contact';
    
    // New Global Settings
    $settings['primary_color'] = $_POST['primary_color'] ?? '#2563EB';
    $settings['secondary_color'] = $_POST['secondary_color'] ?? '#1E40AF';
    $settings['header_links'] = $_POST['header_links'] ?? [];
    $settings['footer'] = $_POST['footer'] ?? [];

    // Thank You Page & Social
    $settings['thank_you_title'] = $_POST['thank_you_title'] ?? 'Thank You!';
    $settings['thank_you_message'] = $_POST['thank_you_message'] ?? 'Your message has been received. We will be in touch with you shortly.';
    $settings['social_instagram'] = $_POST['social_instagram'] ?? '';
    $settings['social_facebook'] = $_POST['social_facebook'] ?? '';
    $settings['social_youtube'] = $_POST['social_youtube'] ?? '';
    
    // Handle Logo Upload
    if (isset($_FILES['logo_image']) && $_FILES['logo_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/images/';
        if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $ext = pathinfo($_FILES['logo_image']['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . uniqid() . '.' . $ext;
        $targetFile = $uploadDir . $filename;
        
        if (move_uploaded_file($_FILES['logo_image']['tmp_name'], $targetFile)) {
            $settings['logo_image'] = 'uploads/images/' . $filename;
        }
    } else {
        // Keep existing if not uploaded
        $settings['logo_image'] = $_POST['existing_logo_image'] ?? '';
    }

    // Handle Favicon Upload
    if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/images/';
        if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $ext = pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION);
        $filename = 'favicon_' . uniqid() . '.' . $ext;
        $targetFile = $uploadDir . $filename;
        
        if (move_uploaded_file($_FILES['favicon']['tmp_name'], $targetFile)) {
            $settings['favicon'] = 'uploads/images/' . $filename;
        }
    } else {
        $settings['favicon'] = $_POST['existing_favicon'] ?? '';
    }

    $data['settings'] = $settings;
    if (save_data($data)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md hidden md:block">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-blue-600">Admin</h2>
        </div>
        <nav class="mt-4">
            <a href="/admin/index.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-th-large mr-2"></i> Dashboard
            </a>
            <a href="/admin/pages.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-file-alt mr-2"></i> Pages
            </a>
            <a href="/admin/messages.php" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-envelope mr-2"></i> Messages
            </a>
            <a href="/admin/settings.php" class="block py-2.5 px-4 bg-blue-50 text-blue-700 font-semibold border-r-4 border-blue-700">
                <i class="fas fa-cog mr-2"></i> Settings
            </a>
            <a href="/" target="_blank" class="block py-2.5 px-4 text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-external-link-alt mr-2"></i> View Site
            </a>
            <a href="/admin/logout.php" class="block py-2.5 px-4 text-red-600 hover:bg-red-50">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Site Settings</h1>
            
            <?php if($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    Settings saved successfully!
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Browser Tab Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($settings['title'] ?? 'YouClinic'); ?>" class="w-full border p-2 rounded">
                </div>

                <div class="border-t pt-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Logo & Branding</h2>
                    
                    <!-- Favicon -->
                    <div class="mb-6 pb-6 border-b border-gray-100">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Favicon</label>
                        <?php if(!empty($settings['favicon'])): ?>
                            <div class="mb-2">
                                <img src="../<?php echo $settings['favicon']; ?>" class="h-8 w-8 border p-1 rounded">
                                <input type="hidden" name="existing_favicon" value="<?php echo $settings['favicon']; ?>">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="favicon" class="w-full border p-2 rounded bg-gray-50">
                        <p class="text-xs text-gray-500 mt-1">Recommended: <strong>Square (1:1)</strong> image (e.g. 32x32) to prevent distortion.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Logo Type</label>
                        <select name="logo_type" class="w-full border p-2 rounded" onchange="toggleLogoFields(this.value)">
                            <option value="text" <?php echo ($settings['logo_type'] ?? 'text') === 'text' ? 'selected' : ''; ?>>Text Logo</option>
                            <option value="image" <?php echo ($settings['logo_type'] ?? 'text') === 'image' ? 'selected' : ''; ?>>Image Logo</option>
                        </select>
                    </div>

                    <div id="text_logo_group">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Logo Text</label>
                        <input type="text" name="logo_text" value="<?php echo htmlspecialchars($settings['logo_text'] ?? 'YouClinic'); ?>" class="w-full border p-2 rounded">
                    </div>

                    <div id="image_logo_group" class="hidden">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Logo Image</label>
                        
                        <?php if(!empty($settings['logo_image'])): ?>
                            <div class="mb-2">
                                <img src="../<?php echo $settings['logo_image']; ?>" class="h-12 object-contain border p-1 rounded">
                                <input type="hidden" name="existing_logo_image" value="<?php echo $settings['logo_image']; ?>">
                            </div>
                        <?php endif; ?>
                        
                        <input type="file" name="logo_image" class="w-full border p-2 rounded bg-gray-50">
                        <p class="text-xs text-gray-500 mt-1">Upload to replace existing logo.</p>
                    </div>
                </div>

                <div class="border-t pt-6">
                     <h2 class="text-lg font-bold text-gray-900 mb-4">Sticky Elements</h2>
                     <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">WhatsApp Number</label>
                        <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($settings['whatsapp'] ?? ''); ?>" class="w-full border p-2 rounded" placeholder="e.g. 905551234567">
                        <p class="text-xs text-gray-500 mt-1">Numeric only, no spaces or +. Adds a sticky WhatsApp button.</p>
                     </div>
                </div>
                
                <!-- Header CTA -->
                <div class="border-t pt-6">
                     <h2 class="text-lg font-bold text-gray-900 mb-4">Header Call-to-Action</h2>
                     <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Button Text</label>
                            <input type="text" name="header_cta_text" value="<?php echo htmlspecialchars($settings['header_cta_text'] ?? 'Get Started'); ?>" class="w-full border p-2 rounded" placeholder="e.g. Get Started">
                            <p class="text-xs text-gray-500 mt-1">Leave empty to hide button.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Button Link</label>
                            <input type="text" name="header_cta_link" value="<?php echo htmlspecialchars($settings['header_cta_link'] ?? '#contact'); ?>" class="w-full border p-2 rounded" placeholder="e.g. #contact or https://...">
                        </div>
                     </div>
                </div>

                <!-- Global Colors -->
                <div class="border-t pt-6">
                     <h2 class="text-lg font-bold text-gray-900 mb-4">Global Colors</h2>
                     <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Primary Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" value="<?php echo htmlspecialchars($settings['primary_color'] ?? '#2563EB'); ?>" class="h-10 w-10 p-0 border rounded cursor-pointer" oninput="this.nextElementSibling.value = this.value">
                                <input type="text" name="primary_color" value="<?php echo htmlspecialchars($settings['primary_color'] ?? '#2563EB'); ?>" class="w-full border p-2 rounded uppercase" oninput="this.previousElementSibling.value = this.value">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Buttons, Links, Highlights</p>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Secondary Color</label>
                             <div class="flex items-center gap-2">
                                <input type="color" value="<?php echo htmlspecialchars($settings['secondary_color'] ?? '#1E40AF'); ?>" class="h-10 w-10 p-0 border rounded cursor-pointer" oninput="this.nextElementSibling.value = this.value">
                                <input type="text" name="secondary_color" value="<?php echo htmlspecialchars($settings['secondary_color'] ?? '#1E40AF'); ?>" class="w-full border p-2 rounded uppercase" oninput="this.previousElementSibling.value = this.value">
                            </div>
                             <p class="text-xs text-gray-500 mt-1">Darker shades, Footer background</p>
                        </div>
                     </div>
                </div>

                <!-- Header Menu -->
                <div class="border-t pt-6">
                     <h2 class="text-lg font-bold text-gray-900 mb-4">Header Menu</h2>
                     <label class="block text-sm font-bold text-gray-700 mb-2">Menu Links</label>
                     <div id="header-links-container" class="space-y-2">
                        <?php 
                        $header_links = $settings['header_links'] ?? [];
                        // Auto-populate if not set
                        if (!isset($settings['header_links'])) {
                             $sections = get_sorted_sections($data);
                             foreach($sections as $section) {
                                if($section['type'] !== 'hero' && isset($section['data']['title'])) {
                                    $header_links[] = ['text' => $section['data']['title'], 'url' => '#' . $section['id']];
                                }
                            }
                        }
                        // Generate options for PHP loop
                         $page_options_html = '<option value="">+ Page</option>';
                         $page_options_html .= '<option value="/">Home</option>';
                         if(isset($data['pages'])){
                             foreach($data['pages'] as $slug => $p) {
                                 $page_options_html .= '<option value="/page.php?id=' . htmlspecialchars($slug) . '">' . htmlspecialchars($p['title']) . '</option>';
                             }
                         }

                         foreach($header_links as $i => $link): 
                         ?>
                          <div class="flex gap-2 items-center">
                              <input type="text" name="header_links[<?php echo $i; ?>][text]" value="<?php echo htmlspecialchars($link['text']); ?>" class="w-1/3 border p-1 rounded" placeholder="Link Text">
                              <div class="flex-1 flex gap-1">
                                  <input type="text" name="header_links[<?php echo $i; ?>][url]" value="<?php echo htmlspecialchars($link['url']); ?>" class="w-full border p-1 rounded" placeholder="URL (#section or http://)">
                                  <select onchange="this.previousElementSibling.value = this.value; this.value='';" class="w-24 text-xs border rounded bg-gray-50 text-gray-600">
                                      <?php echo $page_options_html; ?>
                                  </select>
                              </div>
                              <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold px-2">X</button>
                          </div>
                         <?php endforeach; ?>
                     </div>
                     <button type="button" onclick="addHeaderLink()" class="mt-2 text-sm text-blue-600 font-bold">+ Add Menu Link</button>
                </div>

                <!-- Thank You Page & Social Media -->
                <div class="border-t pt-6">
                     <h2 class="text-lg font-bold text-gray-900 mb-4">Thank You Page & Social Media</h2>
                     
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Page Title</label>
                            <input type="text" name="thank_you_title" value="<?php echo htmlspecialchars($settings['thank_you_title'] ?? 'Thank You!'); ?>" class="w-full border p-2 rounded" placeholder="Thank You!">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Success Message</label>
                            <textarea name="thank_you_message" class="w-full border p-2 rounded" rows="3" placeholder="Your message has been received..."><?php echo htmlspecialchars($settings['thank_you_message'] ?? 'Your message has been received. We will be in touch with you shortly.'); ?></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fab fa-instagram text-pink-600 mr-1"></i> Instagram URL</label>
                            <input type="text" name="social_instagram" value="<?php echo htmlspecialchars($settings['social_instagram'] ?? ''); ?>" class="w-full border p-2 rounded" placeholder="https://instagram.com/...">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fab fa-facebook text-blue-600 mr-1"></i> Facebook URL</label>
                            <input type="text" name="social_facebook" value="<?php echo htmlspecialchars($settings['social_facebook'] ?? ''); ?>" class="w-full border p-2 rounded" placeholder="https://facebook.com/...">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fab fa-youtube text-red-600 mr-1"></i> YouTube URL</label>
                            <input type="text" name="social_youtube" value="<?php echo htmlspecialchars($settings['social_youtube'] ?? ''); ?>" class="w-full border p-2 rounded" placeholder="https://youtube.com/...">
                        </div>
                     </div>
                </div>

                <!-- Footer Settings -->
                <div class="border-t pt-6">
                     <h2 class="text-lg font-bold text-gray-900 mb-4">Footer Settings</h2>
                     
                     <label class="block text-sm font-bold text-gray-700 mb-2">Footer Columns</label>
                     <div id="footer-cols-container" class="space-y-4">
                         <?php 
                         $footer_cols = $settings['footer']['columns'] ?? [];
                         // Migration for existing data if columns not set yet
                         if(!isset($settings['footer']['columns']) && !empty($settings['footer']['col1_text'])) {
                             $footer_cols[] = ['type' => 'text', 'title' => 'About', 'content' => $settings['footer']['col1_text']];
                             $footer_cols[] = ['type' => 'links', 'title' => 'Quick Links', 'content' => ''];
                             $footer_cols[] = ['type' => 'text', 'title' => 'Contact', 'content' => $settings['footer']['col3_text']];
                         }

                         foreach($footer_cols as $i => $col): 
                         ?>
                         <div class="border p-4 rounded bg-gray-50 relative">
                             <div class="grid grid-cols-2 gap-2 mb-2">
                                 <input type="text" name="footer[columns][<?php echo $i; ?>][title]" value="<?php echo htmlspecialchars($col['title'] ?? ''); ?>" class="border p-1 rounded font-bold" placeholder="Column Title">
                                 <select name="footer[columns][<?php echo $i; ?>][type]" class="border p-1 rounded" onchange="toggleFooterContent(this)">
                                     <option value="text" <?php echo ($col['type'] ?? '') === 'text' ? 'selected' : ''; ?>>Text Content</option>
                                     <option value="links" <?php echo ($col['type'] ?? '') === 'links' ? 'selected' : ''; ?>>Link List</option>
                                 </select>
                             </div>
                             
                             <!-- Text Content Input -->
                             <div class="content-type-text <?php echo ($col['type'] ?? '') === 'links' ? 'hidden' : ''; ?>">
                                 <textarea name="footer[columns][<?php echo $i; ?>][content]" class="w-full border p-1 rounded" rows="3" placeholder="Column content..." <?php echo ($col['type'] ?? '') === 'links' ? 'disabled' : ''; ?>><?php echo htmlspecialchars(is_string($col['content'] ?? '') ? $col['content'] : ''); ?></textarea>
                             </div>

                             <!-- Links Content Input -->
                             <div class="content-type-links <?php echo ($col['type'] ?? '') === 'links' ? '' : 'hidden'; ?>">
                                 <div class="space-y-1" id="footer-links-<?php echo $i; ?>">
                                    <?php if(is_array($col['content'] ?? null)): ?>
                                        <?php foreach($col['content'] as $j => $link): ?>
                                            <div class="flex gap-1 items-center">
                                                <input type="text" name="footer[columns][<?php echo $i; ?>][content][<?php echo $j; ?>][text]" value="<?php echo htmlspecialchars($link['text']); ?>" class="w-1/3 border p-1 rounded text-sm" placeholder="Text" <?php echo ($col['type'] ?? '') === 'links' ? '' : 'disabled'; ?>>
                                                <div class="flex-1 flex gap-1">
                                                    <input type="text" name="footer[columns][<?php echo $i; ?>][content][<?php echo $j; ?>][url]" value="<?php echo htmlspecialchars($link['url']); ?>" class="w-full border p-1 rounded text-sm" placeholder="URL" <?php echo ($col['type'] ?? '') === 'links' ? '' : 'disabled'; ?>>
                                                    <select onchange="this.previousElementSibling.value = this.value; this.value='';" class="w-20 text-xs border rounded bg-gray-50 text-gray-600" <?php echo ($col['type'] ?? '') === 'links' ? '' : 'disabled'; ?>>
                                                        <?php echo $page_options_html; // Reusing variable from header loop ?>
                                                    </select>
                                                </div>
                                                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold px-1">x</button>
                                            </div>
                                        <?php endforeach; ?>
                                     <?php endif; ?>
                                 </div>
                                 <button type="button" onclick="addFooterLink('<?php echo $i; ?>')" class="text-xs text-blue-600 font-bold mt-1">+ Add Link</button>
                             </div>

                             <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
                         </div>
                         <?php endforeach; ?>
                     </div>
                     <button type="button" onclick="addFooterCol()" class="mt-2 text-sm text-blue-600 font-bold">+ Add Footer Column</button>

                     <div class="mt-4 border-t pt-4">
                         <label class="block text-sm font-bold text-gray-700 mb-2">Copyright Line</label>
                         <input type="text" name="footer[copyright]" value="<?php echo htmlspecialchars($settings['footer']['copyright'] ?? 'All rights reserved.'); ?>" class="w-full border p-2 rounded">
                     </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Save Settings</button>
                </div>

            </form>
        </div>
    </main>

    <?php
    // Prepare Pages List for Select (JS Safe Version)
    $js_page_options = '<option value="">+ Add Page</option>';
    $js_page_options .= '<option value="/">Home Page</option>';
    if(isset($data['pages'])){
        foreach($data['pages'] as $slug => $p) {
            $js_page_options .= '<option value="/page.php?id=' . htmlspecialchars($slug) . '">' . htmlspecialchars($p['title']) . '</option>';
        }
    }
    // Encode as JSON string to be absolutely safe in JS
    $json_page_options = json_encode($js_page_options);
    ?>

    <script>
        // Parse the JSON string to get the HTML content safe and sound
        const pageOptions = <?php echo $json_page_options; ?>;

        function addHeaderLink() {
            const container = document.getElementById('header-links-container');
            const index = container.querySelectorAll('div.flex').length + Date.now();
            const tpl = `
            <div class="flex gap-2 items-center">
                    <input type="text" name="header_links[${index}][text]" value="" class="w-1/3 border p-1 rounded" placeholder="Link Text">
                    <div class="flex-1 flex gap-1">
                        <input type="text" name="header_links[${index}][url]" value="" class="w-full border p-1 rounded" placeholder="URL">
                        <select onchange="this.previousElementSibling.value = this.value; this.value='';" class="w-24 text-xs border rounded bg-gray-50 text-gray-600">
                            ${pageOptions}
                        </select>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold px-2">X</button>
                </div>`;
                container.insertAdjacentHTML('beforeend', tpl);
        }

        function addFooterCol() {
            const container = document.getElementById('footer-cols-container');
            const index = 'col_' + Date.now();
            const tpl = `
            <div class="border p-4 rounded bg-gray-50 relative">
                <div class="grid grid-cols-2 gap-2 mb-2">
                    <input type="text" name="footer[columns][${index}][title]" value="" class="border p-1 rounded font-bold" placeholder="Column Title">
                    <select name="footer[columns][${index}][type]" class="border p-1 rounded" onchange="toggleFooterContent(this, '${index}')">
                        <option value="text">Text Content</option>
                        <option value="links">Link List</option>
                    </select>
                </div>
                
                <div class="content-type-text">
                    <textarea name="footer[columns][${index}][content]" class="w-full border p-1 rounded" rows="3" placeholder="Column content..."></textarea>
                </div>

                <div class="content-type-links hidden">
                    <div class="space-y-1" id="footer-links-${index}"></div>
                    <button type="button" onclick="addFooterLink('${index}')" class="text-xs text-blue-600 font-bold mt-1">+ Add Link</button>
                </div>

                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold">X</button>
            </div>`;
            container.insertAdjacentHTML('beforeend', tpl);
            // Links are hidden by default, so they shouldn't conflict, but good to be safe if we had inputs
            // Text is default, so it's active.
        }

        function toggleFooterContent(select) {
            const container = select.closest('.border');
            const textDiv = container.querySelector('.content-type-text');
            const linksDiv = container.querySelector('.content-type-links');
            
            if(select.value === 'links') {
                textDiv.classList.add('hidden');
                textDiv.querySelector('textarea').disabled = true; // Disable text input
                
                linksDiv.classList.remove('hidden');
                // Enable all inputs within the linksDiv
                linksDiv.querySelectorAll('input, select').forEach(el => el.disabled = false);
            } else {
                textDiv.classList.remove('hidden');
                textDiv.querySelector('textarea').disabled = false; // Enable text input
                
                linksDiv.classList.add('hidden');
                // Disable all inputs within the linksDiv
                linksDiv.querySelectorAll('input, select').forEach(el => el.disabled = true);
            }
        }

        function addFooterLink(colIndex) {
            const container = document.getElementById('footer-links-' + colIndex);
            const index = 'blink_' + Date.now();
            const tpl = `
            <div class="flex gap-1 items-center">
                <input type="text" name="footer[columns][${colIndex}][content][${index}][text]" value="" class="w-1/3 border p-1 rounded text-sm" placeholder="Text">
                <div class="flex-1 flex gap-1">
                    <input type="text" name="footer[columns][${colIndex}][content][${index}][url]" value="" class="flex-1 border p-1 rounded text-sm" placeholder="URL">
                    <select onchange="this.previousElementSibling.value = this.value; this.value='';" class="w-32 text-xs border rounded bg-gray-50 text-gray-600">
                        ${pageOptions}
                    </select>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold px-1">x</button>
            </div>`;
            container.insertAdjacentHTML('beforeend', tpl);
        }

        // Initialize disabled states on load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('select[name*="[type]"]').forEach(select => {
                // Determine index... hacky way since I didn't pass it to ID everywhere, but trigger change is easier
                // actually we can just find the siblings
                toggleFooterContent(select); 
            });
        });
        
        function toggleLogoFields(val) {
            if (val === 'image') {
                document.getElementById('text_logo_group').classList.add('hidden');
                document.getElementById('image_logo_group').classList.remove('hidden');
            } else {
                document.getElementById('image_logo_group').classList.add('hidden');
                document.getElementById('text_logo_group').classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
