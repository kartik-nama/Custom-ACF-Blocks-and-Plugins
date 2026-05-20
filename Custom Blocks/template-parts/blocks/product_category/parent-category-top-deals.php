<?php

/**
 * Custom Product Category Parent Top Deal Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */



$id = 'custom-parent-category-top-deals' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';

?>

<section class="top-deals-section <?= $id?>">
        <div class="top-deals">
            <div class="container">
                <?php print_html('<h2 class="section-title">%s</h2>', get_field('top_deals_title')); ?>

                <?php 
                $posts = get_field('top_deals_items' );

              
                if( $posts ): ?>
                    <div class="js-top-deals-slider top-deals-slider row">
                        <?php $i = 1; ?>
                        <?php foreach( $posts as $post): ?>
                            <?php setup_postdata($post); ?>
                            <div class="col-lg-4 item-holder">
                                <div class="item">
                                    <span class="number"><?php echo $i; ?></span>
                                    <?php if(get_field('most_chosen' )) : ?>
                                        <span class="label"><?php echo esc_html('Top pick'); ?></span>
                                    <?php endif; ?>

                                    <div class="title-holder">
                                        <?php
                                            $image = get_field('product_logo',$post->ID);
                                            print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]);
                                        ?>
                                        <h3 class="title"><?= $post->post_title ?></h3>
                                    </div>
                                    <div class="info-block">
                                        <div class="monthly-amount col">
                                            <div class="monthly-amount-holder">
                                                <span class="title"><?php echo esc_html('Monthly amount'); ?></span>
                                                <?php print_html('<span class="value">€%s</span>', get_field('monthly_amount',$post->ID)); ?>
                                            </div>
                                        </div>
                                        <div class="review col">
                                            <div class="review-holder">
                                                <?php 
                                               $data =  array('post_id'=>$post->ID);
                                                echo get_template_part('template-parts/rating-stars','page',$data); ?>
                                                <?php
                                                $button = get_field('reviews_link',$post->ID    );
                                                if($button) {
                                                    $button_target = $button['target'] ? $button['target'] : '_self';
                                                    print_html('<a href="%1$s" target="%2$s" class="btn-text review-link">reviews</a>', [$button['url'], $button_target]);
                                                } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="<?= get_permalink($post->ID) ?>" class="btn btn-secondary"><?php echo esc_html('Choose this'); ?></a>
                                </div>
                            </div>
                            <?php $i++; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>

                <?php if( have_rows('info_items' ) ): ?>
                    <div class="categories-info-items">
                        <div class="row">
                            <?php while( have_rows('info_items' ) ): the_row();
                                $title = get_sub_field('title');
                                $text = get_sub_field('text');
                                $image = get_sub_field('image');
                                ?>
                                <div class="col-lg-4">
                                    <div class="item">
                                        <?php print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); ?>
                                        <?php print_html('<h4 class="title">%s</h4>', $title); ?>
                                        <?php print_html('<div class="text">%s</div>', $text); ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>