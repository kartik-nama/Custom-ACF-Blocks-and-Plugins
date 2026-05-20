<?php

/**
 * Custom Product Category Parent Banner Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$term =  get_field('product_category');
$id = 'custom-parent-category-banner-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';
// die( json_encode(get_field('banner_title' )));
?>

<section class="categories-banner banner">
        <div class="container">
            <!-- <?php include(locate_template('template-parts/breadcrumbs.php')); ?> --> 
            <div class="title-holder">
                <?php print_html('<h1 class="h2 title">%s</h1>', get_field('banner_title' )['heading']); ?> 
                <?php print_html('<div class="text">%s</div>', get_field('banner_text' )); ?>
            </div>

            <ul class="categories-list">
                <?php
                $categories =   get_term_children( $term->term_id, $term->taxonomy );;
                foreach($categories as $category) : ?>
                <?php
                 $category = get_term_by( 'term_id' ,  $category,$term->taxonomy );
                ?>
                    <li>
                        <a href="<?php echo get_category_link($category->term_id) ?>">
                            <?php
                            $image = get_field('category_icon', 'category_' . $term->term_id);
                            print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); ?>

                            <?php echo $category->name; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php
        $image = get_field('top_deals_image' );
            print_html('<div class="main-image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]);
        ?>
    </section>