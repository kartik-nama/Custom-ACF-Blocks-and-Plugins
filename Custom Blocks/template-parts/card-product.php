<div class="col-md-6 col-lg-4 d-flex">
    <div class="card-product">
        <div class="title-holder">
            <?php
                $image = get_field('product_logo');
                print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]);
            ?>
            <div class="holder">
                <h3 class="h4 post-title"><?php echo get_the_title();?></h3>

                <?php  echo get_template_part('template-parts/rating-stars'); ?>
            </div>
        </div>
        <?php print_html('<div class="text">%s</div>', get_field('product_description')); ?>
        <div class="btn-holder">
            <a href="<?php the_permalink(); ?>" class="btn-text"><?php echo esc_html('More details'); ?></a>

            <?php
            $button = get_field('product_link');
            if($button) {
                $button_target = $button['target'] ? $button['target'] : '_self'; ?>
                <a href="<?php echo $button['url']; ?>" target="<?php echo $button_target ?>" class="btn btn-secondary"><?php echo esc_html('Continue'); ?></a>
            <?php } ?>
        </div>
    </div>
</div>