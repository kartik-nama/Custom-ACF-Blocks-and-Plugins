<?php

/**
 * Custom  Post Most read.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-post_read-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';

?>

<?php
        $repeater = get_field('blog_products_list');
        // echo json_encode($repeater );
        if( $repeater ): ?>

        <section class="section section-products">
            <div class="container">
                <?php print_html('<h2 class="section-title">%s</h2>', get_field('blog_products_posts_title')); ?>

                <div class="posts-list js-blog-post-slider">
                    <?php
                    $popularpost = new WP_Query( array( 'post_type' => 'post',  'posts_per_page' => 3, 'meta_key' => 'post_views_count', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'ignore_sticky_posts' => 1  ) );
                    while ( $popularpost->have_posts() ) : $popularpost->the_post(); ?>
                        <div class="slick-slide">
                            <?php echo get_template_part('template-parts/card-post'); ?>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
                <div class="row-wrap">
                    <div class="product-list">
                        <?php print_html('<h2 class="h4 section-title product-title">%s</h2>', get_field('blog_products_title')); ?>
                        <?php foreach( $repeater as $postdata ):
                            setup_postdata($postdata); 
                            $product_logo = get_field('product_logo', $postdata->ID);
                            $product_link = get_field('product_link', $postdata->ID);
                            $product_percentage = get_field('product_percentage', $postdata->ID);
                        ?>
                            <div class="item">
                                <?php print_html('<div class="logo"><img src="%s" alt="product-logo" /?></div>', $product_logo['url']); ?>
                                <span class="percent"><?php echo $product_percentage ?></span>
                                <div class="link-holder"><a href="<?php echo get_permalink(); ?>" target="_blank" class="btn btn-sm btn-secondary"><?php echo esc_html('Button'); ?></a></div>
                            </div>
                        <?php endforeach; ?>
                        <?php wp_reset_postdata(); ?>
                        <?php
                        $button = get_field('product_button');
                        if($button) {
                            $button_target = $button['target'] ? $button['target'] : '_self';
                            print_html('<div class="link-holder"><a href="%1$s" target="%3$s" class="btn btn-secondary btn-product">
                            %2$s</a></div>', [$button['url'], $button['title'] ,$button_target]);
                        } ?>
                    </div>

                    <div class="posts-list-secondary">
                        <?php
                        $popularpost = new WP_Query( array( 'post_type' => 'post', 'offset' => 3, 'posts_per_page' => 4, 'meta_key' => 'post_views_count', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'ignore_sticky_posts' => 1  ) );
                        while ( $popularpost->have_posts() ) : $popularpost->the_post(); ?>
                            <?php  echo get_template_part('template-parts/card-post-tertiary'); ?>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>