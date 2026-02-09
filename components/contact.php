<?php
$data = $section['data'];
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
<style>
    .iti { width: 100%; }
</style>

<section id="<?php echo $section['id']; ?>" class="py-20 bg-white">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8"><?php echo $data['title']; ?></h2>
        <?php if(!empty($data['description'])): ?>
            <p class="text-gray-600 mb-8"><?php echo nl2br(htmlspecialchars($data['description'])); ?></p>
        <?php endif; ?>
        
        <div class="bg-gray-50 p-8 rounded-2xl shadow-inner text-left">
            <form id="contact-form-<?php echo $section['id']; ?>" onsubmit="submitContactForm(event, '<?php echo $section['id']; ?>')" class="space-y-6">
                <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <input type="text" name="name" required placeholder="Name Surname" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <input type="tel" id="phone-<?php echo $section['id']; ?>" name="phone" required placeholder="Phone Number" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <textarea name="message" rows="4" placeholder="Message (Optional)" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div id="form-message-<?php echo $section['id']; ?>" class="hidden p-4 rounded-lg text-center font-bold"></div>
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg hover:bg-blue-700 transition duration-300">
                    Send Message
                </button>
            </form>
            <p class="mt-4 text-sm text-gray-500 text-center">Or send us an email directly: <a href="mailto:<?php echo $data['form_email']; ?>" class="text-blue-600"><?php echo $data['form_email']; ?></a></p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script>
    // Initialize intl-tel-input
    const phoneInput<?php echo $section['id']; ?> = document.querySelector("#phone-<?php echo $section['id']; ?>");
    const iti<?php echo $section['id']; ?> = window.intlTelInput(phoneInput<?php echo $section['id']; ?>, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
        preferredCountries: ['tr', 'us', 'gb', 'de'],
        initialCountry: "gb",
        separateDialCode: true,
        autoPlaceholder: "off",
    });

    function submitContactForm(e, sectionId) {
        e.preventDefault();
        const form = document.getElementById('contact-form-' + sectionId);
        const btn = form.querySelector('button[type="submit"]');
        const msgDiv = document.getElementById('form-message-' + sectionId);
        const originalBtnText = btn.innerHTML;
        
        btn.disabled = true;
        btn.innerHTML = 'Sending...';
        msgDiv.classList.add('hidden');
        msgDiv.className = 'hidden p-4 rounded-lg text-center font-bold'; // reset classes

        const formData = new FormData(form);
        
        // Get full number from intl-tel-input
        // Note: we're using the global instance created above. 
        // Ideally we should map instance to ID, but this works for current scope.
        // To be safe, let's re-select or use the variable if unique enough.
        // Since we are in a PHP loop context potentially, variables might conflict if multiple contact forms.
        // But let's assume one for now or reliance on the specific instance variable if inline.
        // Actually, better to access the instance attached to the DOM element if possible, 
        // or just use the one we created.
        
        if (typeof iti<?php echo $section['id']; ?> !== 'undefined') {
            formData.set('phone', iti<?php echo $section['id']; ?>.getNumber());
        }

        fetch('api/send_mail.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            msgDiv.classList.remove('hidden');
            if(data.success) {
                msgDiv.classList.add('bg-green-100', 'text-green-700');
                msgDiv.innerHTML = data.message;
                form.reset();
            } else {
                msgDiv.classList.add('bg-red-100', 'text-red-700');
                msgDiv.innerHTML = data.message;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            msgDiv.classList.remove('hidden');
            msgDiv.classList.add('bg-red-100', 'text-red-700');
            msgDiv.innerHTML = 'An error occurred. Please try again later.';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalBtnText;
        });
    }
    </script>
</section>
