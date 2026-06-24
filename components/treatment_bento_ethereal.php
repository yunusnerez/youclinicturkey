<?php
$data = $section['data'] ?? [];
$cards = $data['cards'] ?? [];
?>
<!-- Ethereal Bento Grid Section -->
<section id="<?php echo $section['id']; ?>" class="py-12 md:py-16 max-w-7xl mx-auto px-container-margin">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <?php 
        foreach ($cards as $idx => $card): 
            $c_title = $card['title'] ?? '';
            $c_desc = $card['description'] ?? '';
            $c_icon = $card['icon'] ?? '';
            $c_col_span = $card['col_span'] ?? 1;
            $c_sub_style = $card['sub_style'] ?? 'checklist'; // checklist, chips, sub_cards, image_split
            $c_items = $card['items'] ?? [];
            $c_image = $card['image'] ?? '';
            $c_btn_text = $card['btn_text'] ?? '';
            $c_btn_link = $card['btn_link'] ?? '#';

            // Determine Tailwind Col Span class
            $span_class = 'md:col-span-1';
            if ($c_col_span == 2) {
                $span_class = 'md:col-span-2';
            } elseif ($c_col_span == 3) {
                $span_class = 'md:col-span-3';
            }

            // Customize card background styling based on order or styles
            $bg_style = 'liquid-glass border-white/60';
            if ($idx === 1 && $c_col_span == 1) {
                $bg_style = 'liquid-glass bg-primary-container/20 border-primary-container/30';
            }
        ?>
            <div class="<?php echo $span_class; ?> <?php echo $bg_style; ?> p-8 md:p-10 rounded-[32px] hover-lift flex flex-col justify-between reveal-on-scroll" style="transition-delay: <?php echo $idx * 100; ?>ms;">
                
                <?php if ($c_sub_style === 'image_split'): ?>
                    <!-- Image Split Card Layout (e.g. Hafıza Bozuklukları) -->
                    <div class="flex flex-col md:flex-row gap-8 items-center w-full">
                        <div class="flex-1">
                            <?php if (!empty($c_title)): ?>
                                <h3 class="font-headline-lg text-headline-lg text-primary mb-4"><?php echo htmlspecialchars($c_title); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($c_desc)): ?>
                                <p class="text-body-md text-on-surface-variant mb-6 leading-relaxed"><?php echo nl2br(htmlspecialchars($c_desc)); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($c_btn_text)): ?>
                                <a href="<?php echo htmlspecialchars($c_btn_link); ?>" class="inline-flex items-center gap-2 text-primary font-label-md group hover:opacity-85">
                                    <?php echo htmlspecialchars($c_btn_text); ?> 
                                    <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($c_image)): ?>
                            <div class="w-full md:w-1/3 aspect-video rounded-lg overflow-hidden liquid-glass border-white/60 flex items-center justify-center p-4">
                                <img class="w-full h-full object-cover rounded-md" src="<?php echo htmlspecialchars($c_image); ?>" alt="<?php echo htmlspecialchars($c_title); ?>"/>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <!-- Regular Bento Card Layout -->
                    <div>
                        <!-- Icon -->
                        <?php if (!empty($c_icon)): ?>
                            <div class="w-12 h-12 bg-primary-container rounded-2xl flex items-center justify-center mb-6">
                                <span class="material-symbols-outlined text-primary"><?php echo htmlspecialchars($c_icon); ?></span>
                            </div>
                        <?php endif; ?>

                        <!-- Card Header -->
                        <?php if (!empty($c_title)): ?>
                            <h3 class="font-headline-lg text-headline-lg text-on-background mb-4"><?php echo htmlspecialchars($c_title); ?></h3>
                        <?php endif; ?>

                        <!-- Card Description -->
                        <?php if (!empty($c_desc)): ?>
                            <p class="font-body-md text-on-surface-variant mb-6 leading-relaxed"><?php echo nl2br(htmlspecialchars($c_desc)); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Card Footer Content based on sub-style -->
                    <?php if ($c_sub_style === 'sub_cards' && !empty($c_items)): ?>
                        <!-- Sub Cards Grid Layout (e.g. Migren, Epilepsi or Destek Tedaviler Sub-cards) -->
                        <?php 
                        $grid_cols = count($c_items) > 2 ? 'sm:grid-cols-2' : 'grid-cols-2';
                        ?>
                        <div class="grid grid-cols-1 <?php echo $grid_cols; ?> gap-4 mt-4 w-full">
                            <?php foreach ($c_items as $item): ?>
                                <div class="p-6 bg-white/20 rounded-2xl border border-white/30">
                                    <h4 class="font-label-md text-primary mb-2"><?php echo htmlspecialchars($item['title'] ?? ''); ?></h4>
                                    <p class="text-xs text-on-surface-variant leading-relaxed"><?php echo htmlspecialchars($item['desc'] ?? ''); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ($c_sub_style === 'chips' && !empty($c_items)): ?>
                        <!-- Chips / Pill Tags Layout (e.g. Tümör Konseyi...) -->
                        <div class="flex flex-wrap gap-2 w-full mt-4">
                            <?php foreach ($c_items as $item): ?>
                                <span class="bg-surface-container-high px-3 py-1 rounded-full text-xs font-label-md text-primary">
                                    <?php echo htmlspecialchars(is_array($item) ? ($item['title'] ?? '') : $item); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ($c_sub_style === 'checklist' && !empty($c_items)): ?>
                        <!-- Checklist Layout (e.g. Modern İnfüzyon Sistemleri...) -->
                        <div class="mt-4 border-t border-white/20 pt-6 space-y-3 w-full">
                            <?php foreach ($c_items as $item): ?>
                                <div class="flex items-center gap-3 text-primary">
                                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <span class="text-sm font-label-md text-on-surface"><?php echo htmlspecialchars(is_array($item) ? ($item['title'] ?? '') : $item); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </div>
        <?php endforeach; ?>
    </div>
</section>
