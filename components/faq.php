<?php
$data = $section['data'];
?>
<section id="<?php echo $section['id']; ?>" class="py-20 bg-white">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900"><?php echo $data['title']; ?></h2>
        </div>
        <div class="space-y-4">
            <?php foreach(($data['items'] ?? []) as $index => $item): ?>
            <div class="border rounded-lg overflow-hidden">
                <button class="w-full flex items-center justify-between p-6 bg-white hover:bg-gray-50 transition focus:outline-none" onclick="toggleFaq(this)">
                    <h3 class="text-lg font-bold text-gray-900 text-left flex items-center">
                        <i class="fas fa-question-circle text-primary mr-3 text-xl"></i>
                        <?php echo $item['question']; ?>
                    </h3>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300 transform"></i>
                </button>
                <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-gray-50">
                    <div class="p-6 text-gray-600 border-t">
                        <?php echo $item['answer']; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
function toggleFaq(button) {
    const answer = button.nextElementSibling;
    const icon = button.querySelector('.fa-chevron-down');
    
    // Toggle current
    if (answer.style.maxHeight) {
        answer.style.maxHeight = null;
        icon.classList.remove('rotate-180');
    } else {
        answer.style.maxHeight = answer.scrollHeight + "px";
        icon.classList.add('rotate-180');
    }
}
</script>
