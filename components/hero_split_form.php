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
                        <span class="block xl:inline"><?php echo $data['title'] ?? ''; ?></span>
                        <?php if(!empty($data['subtitle_highlight'])): ?>
                        <span class="block text-gray-400 xl:inline"><?php echo $data['subtitle_highlight']; ?></span>
                        <?php endif; ?>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0 break-words">
                        <?php echo $data['description'] ?? ''; ?>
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
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-gray-50 flex items-center justify-center p-8">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-6">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
            <style>
                .iti { width: 100%; }
            </style>
            
            <h3 class="text-xl font-bold text-gray-900 mb-6 text-center">Get Your Free Consultation</h3>
            
            <form id="contact-form-<?php echo $section['id']; ?>" onsubmit="submitContactForm(event, '<?php echo $section['id']; ?>')" class="space-y-4">
                <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                
                <div>
                    <input type="text" name="name" required placeholder="Name Surname" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
                
                <div>
                    <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
                
                <div>
                    <input type="tel" id="phone-<?php echo $section['id']; ?>" name="phone" required placeholder="Phone Number" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
                
                <div>
                    <textarea name="message" rows="3" placeholder="Message (Optional)" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
                </div>
                
                <div class="g-recaptcha" data-sitekey="6LdY6rssAAAAAFcczz8IAz6nuJoy3VcjtVmBRD-y"></div>
                
                <div id="form-message-<?php echo $section['id']; ?>" class="hidden p-3 rounded-lg text-center font-bold text-sm"></div>
                
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition duration-300 text-sm">
                    Submit Request
                </button>
            </form>
            
            <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
            <script>
            // Initialize intl-tel-input
            window.iti_instances = window.iti_instances || {};
            
            (function() {
                const phoneInput = document.querySelector("#phone-<?php echo $section['id']; ?>");
                if (phoneInput && !window.iti_instances['<?php echo $section['id']; ?>']) {
                    window.iti_instances['<?php echo $section['id']; ?>'] = window.intlTelInput(phoneInput, {
                        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
                        preferredCountries: ['tr', 'us', 'gb', 'de'],
                        initialCountry: "gb",
                        separateDialCode: true,
                        autoPlaceholder: "off",
                    });
                }
            })();

            if (typeof submitContactForm === 'undefined') {
                window.submitContactForm = function(e, sectionId) {
                    e.preventDefault();
                    const form = document.getElementById('contact-form-' + sectionId);
                    const btn = form.querySelector('button[type="submit"]');
                    const msgDiv = document.getElementById('form-message-' + sectionId);
                    const originalBtnText = btn.innerHTML;
                    
                    // Validation
                    const iti = window.iti_instances[sectionId];
                    if (iti) {
                        if (!iti.isValidNumber()) {
                            msgDiv.classList.remove('hidden');
                            msgDiv.className = 'p-3 rounded-lg text-center font-bold bg-red-100 text-red-700 text-sm mt-3';
                            msgDiv.innerHTML = 'Please enter a valid phone number.';
                            return;
                        }
                    }

                    btn.disabled = true;
                    btn.innerHTML = 'Sending...';
                    msgDiv.classList.add('hidden');
                    msgDiv.className = 'hidden p-3 rounded-lg text-center font-bold text-sm mt-3'; // reset classes

                    const formData = new FormData(form);
                    
                    if (iti) {
                        formData.set('phone', iti.getNumber());
                    }

                    fetch('api/send_mail.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        msgDiv.classList.remove('hidden');
                        if(data.success) {
                            window.location.href = 'thank-you.php';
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
            }
            </script>
        </div>
    </div>
</section>
