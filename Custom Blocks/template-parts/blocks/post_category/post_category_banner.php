<?php

/**
 * Custom  Post Banner Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-post-banner-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';

?>
      <section class="blog-archive-banner" style="overflow: hidden;">
        <div class="container">
            <div class="content">
                <?php print_html('<h1 class="h2 section-title">%s</h1>', get_field('archive_blog_main_title', 'option')); ?>
                <?php print_html('<div class="section-text">%s</div>', get_field('archive_blog_main_text', 'option')); ?>

                <div class="cat-holder">
                    <h3 class="cat-title"><?php echo esc_html('Category filter','Bankshopper'); ?></h3>
                    <ul>
                    <?php
                        $categories = get_categories();
                        foreach($categories as $category) : ?>
                            <li>
                                <a href="<?php echo get_category_link($category->term_id) ?>" class="btn btn-outline-blue">
                                    <?php echo $category->name; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="link-holder dropdown">
                    <button class="btn btn-blue dropdown-toggle" type="button" id="dropdownCategories" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.5 14.86L9.5 15.86V9.27C9.4989 9.00766 9.39474 8.75626 9.21 8.57L2.73 2H18.29L11.82 8.57C11.6353 8.75626 11.5311 9.00766 11.53 9.27L11.5 17L13.5 18V9.68L20.08 3C20.3432 2.73296 20.4936 2.3749 20.5 2V1C20.5 0.734784 20.3946 0.48043 20.2071 0.292893C20.0196 0.105357 19.7652 0 19.5 0H1.5C1.23478 0 0.98043 0.105357 0.792893 0.292893C0.605357 0.48043 0.5 0.734784 0.5 1V2C0.506398 2.3749 0.656785 2.73296 0.92 3L7.5 9.68V14.86Z" fill="#0C2357"/>
                            <?php //echo $button['title']?>
                        </svg>
                        <?php echo esc_html('Category','Bankshopper'); ?>
                    </button>
                    <ul class="dropdown-menu categories-list" aria-labelledby="dropdownCategories">
                        <?php
                        $categories = get_categories();
                        foreach($categories as $category) : ?>
                            <li>
                                <a href="<?php echo get_category_link($category->term_id) ?>">
                                    <?php echo $category->name; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="side-wrap">
                <?php
                $stickies = get_option( 'sticky_posts' );
                if ( $stickies ) :
                    $args = [
                        'post_type'           => 'post',
                        'post__in'            => $stickies,
                        'posts_per_page'      => 1,
                        'ignore_sticky_posts' => 1
                    ];
                    $the_query = new WP_Query($args);

                    if ( $the_query->have_posts() ) :
                        while ( $the_query->have_posts() ) :
                            $the_query->the_post(); ?>
                            <?php  echo get_template_part('template-parts/card-post-sticky'); ?>
                        <?php endwhile; ?>
                        <?php
                        wp_reset_postdata(); ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>