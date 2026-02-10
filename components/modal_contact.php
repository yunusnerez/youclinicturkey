<!-- Contact Modal -->
<div id="contact-modal" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background backdrop -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-blur-sm" onclick="closeContactModal()"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <!-- Modal panel -->
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <!-- Close Button -->
                <button type="button" onclick="closeContactModal()" class="absolute right-4 top-4 z-10 rounded-full bg-white p-2 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <span class="sr-only">Close</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-2xl font-bold leading-6 text-gray-900 mb-2" id="modal-title">Get in Touch</h3>
                            <p class="text-sm text-gray-500 mb-6">Fill out the form below and we will get back to you shortly.</p>
                            
                            <form id="modal-contact-form" onsubmit="submitModalForm(event)" class="space-y-4">
                                <input type="hidden" name="section_id" value="modal">
                                
                                <div>
                                    <label for="modal-name" class="block text-sm font-medium text-gray-700 mb-1 text-left">Full Name</label>
                                    <input type="text" name="name" id="modal-name" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="John Doe">
                                </div>
                                
                                <div>
                                    <label for="modal-email" class="block text-sm font-medium text-gray-700 mb-1 text-left">Email Address</label>
                                    <input type="email" name="email" id="modal-email" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="john@example.com">
                                </div>
                                
                                <div>
                                    <label for="modal-phone" class="block text-sm font-medium text-gray-700 mb-1 text-left">Phone Number</label>
                                    <!-- Container for intl-tel-input -->
                                    <div class="w-full">
                                        <input type="tel" name="phone" id="modal-phone" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="modal-message" class="block text-sm font-medium text-gray-700 mb-1 text-left">Message (Optional)</label>
                                    <textarea name="message" id="modal-message" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="How can we help you?"></textarea>
                                </div>
                                
                                <div id="modal-form-message" class="hidden p-3 rounded-lg text-center text-sm font-medium"></div>

                                <div class="mt-5 sm:mt-6">
                                    <button type="submit" class="w-full justify-center rounded-lg bg-blue-600 px-3 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors">
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- intl-tel-input -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
<style>
    .iti { width: 100%; }
    .iti__flag { background-image: url("https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/img/flags.png"); }
    @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
      .iti__flag { background-image: url("https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/img/flags@2x.png"); }
    }
    /* Ensure modal z-index is higher than intl-tel-input dropdown if needed */
    .iti__country-list { z-index: 101; } 
</style>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>

<script>
    // Initialize Phone Input for Modal when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInput = document.querySelector("#modal-phone");
        if (phoneInput && window.intlTelInput) {
            window.modalIti = window.intlTelInput(phoneInput, {
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
                preferredCountries: ['tr', 'us', 'gb', 'de'],
                initialCountry: "gb",
                separateDialCode: true,
                autoPlaceholder: "off",
            });
        }
    });

    function openContactModal() {
        const modal = document.getElementById('contact-modal');
        if(modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent body scroll
        }
    }

    function closeContactModal() {
        const modal = document.getElementById('contact-modal');
        if(modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = ''; // Restore body scroll
        }
    }

    function submitModalForm(e) {
        e.preventDefault();
        const form = document.getElementById('modal-contact-form');
        const btn = form.querySelector('button[type="submit"]');
        const msgDiv = document.getElementById('modal-form-message');
        const originalBtnText = btn.innerHTML;
        
        let phoneNumber = '';

        // Validation with intl-tel-input
        if (window.modalIti) {
            if (!window.modalIti.isValidNumber()) {
                msgDiv.classList.remove('hidden');
                msgDiv.className = 'p-3 rounded-lg text-center text-sm font-medium bg-red-100 text-red-700 block';
                msgDiv.innerHTML = 'Please enter a valid phone number.';
                return;
            }
            phoneNumber = window.modalIti.getNumber();
        }

        btn.disabled = true;
        btn.innerHTML = 'Sending...';
        msgDiv.classList.add('hidden');
        msgDiv.className = 'hidden p-3 rounded-lg text-center text-sm font-medium';

        const formData = new FormData(form);
        
        if (phoneNumber) {
            formData.set('phone', phoneNumber);
        }
        
        // Add source info
        // formData.append('source', 'modal_popup'); 

        fetch('api/send_mail.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            msgDiv.classList.remove('hidden');
            if(data.success) {
                msgDiv.className = 'p-3 rounded-lg text-center text-sm font-medium bg-green-100 text-green-700 block';
                msgDiv.innerHTML = data.message;
                form.reset();
                setTimeout(() => {
                    closeContactModal();
                    msgDiv.classList.add('hidden');
                }, 3000); // Close after 3 seconds
            } else {
                msgDiv.className = 'p-3 rounded-lg text-center text-sm font-medium bg-red-100 text-red-700 block';
                msgDiv.innerHTML = data.message;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            msgDiv.classList.remove('hidden');
            msgDiv.className = 'p-3 rounded-lg text-center text-sm font-medium bg-red-100 text-red-700 block';
            msgDiv.innerHTML = 'An error occurred. Please try again later.';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalBtnText;
        });
    }

    // Close on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeContactModal();
        }
    });

    // Close clicking outside content (on backdrop)
    // The backdrop div already has onclick="closeContactModal()"
</script>
