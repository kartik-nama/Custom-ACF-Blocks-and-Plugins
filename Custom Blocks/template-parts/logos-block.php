<?php if( have_rows('logos_list', 'option') ): ?>
    <section class="section section-logos">
        <div class="container">
            <?php print_html('<h3 class="section-title">%s</h3>', get_field('logos_title', 'option')); ?>
            <div class="logos-items">
                <?php while( have_rows('logos_list', 'option') ): the_row();
                    $image = get_sub_field('image'); ?>
                        <div class="item">
                            <?php print_html('<img src="%1$s" alt="%2$s">', [$image['url'], $image['alt']]); ?>
                        </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
<?php endif; ?>