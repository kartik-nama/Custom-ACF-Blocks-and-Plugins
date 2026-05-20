<section class="section section-reviews">
    <div class="container">
        <?php print_html('<h3 class="section-title">%s</h3>', get_field('review_title', 'option')); ?>

        <?php if( have_rows('reviews_list', 'option') ): ?>
            <div class="reviews-items">

                <?php while( have_rows('reviews_list', 'option') ): the_row();
                    $image = get_sub_field('author_image');
                    $author_name = get_sub_field('author_name');
                    $autrhor_position = get_sub_field('author_position');
                    $stars = get_sub_field('stars');
                    $review_title = get_sub_field('review_title');
                    $review_text = get_sub_field('review_text');
                    $review_date = get_sub_field('review_date'); ?>
                    
                    <div class="item">
                        <div class="top-info">
                            <?php print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); ?>
                            <div class="author-info">
                                <?php print_html('<span class="author-name">%s</span>', $author_name); ?>
                                <?php print_html('<span class="author-position">%s</span>', $autrhor_position); ?>
                            </div>
                        </div>
                        <?php print_html('<div class="stars-block"><img src="%1$s" alt="%2$s"></div>', [$stars['url'], $stars['alt']]); ?>
                        <?php print_html('<span class="item-title">%s</span>', $review_title); ?>
                        <?php print_html('<div class="item-text">%s</div>', $review_text); ?>
                        <?php print_html('<div class="item-date">%s</div>', $review_date); ?>
                    </div>

                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>