<?php

/**
 * Custom Product Category Parent post Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */



$id = 'custom-parent-category-post-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';
$posts = get_field('post_items');
$args = array(

    'posts_per_page' => count($posts),
    'post_type' => 'post',
    'post_status' => array('publish'),
    'post__in' => $posts,
    'ignore_sticky_posts' => true,
    'orderby' => 'post__in'

);

$query = new WP_Query($args);


?>
<section class="categories-posts-section">
    <div class="container">
        <div class="row posts-list-row">
            <?php
            if ($query->have_posts()) {
                $i = 1;
                $k = 1;
                while ($query->have_posts()) {

                    $query->the_post();
                   
            ?>
                    <?php if ($i == 1) : ?>
                        <div class="col-lg-6" <?= get_the_ID() ?>>
                            <?php echo get_template_part('template-parts/card-post'); ?>
                        </div>
                    <?php endif; ?>
                    <?php $i++;

                }
                ?>
  <div class="col-lg-6">
                <?php
                while ($query->have_posts()) {

                    $query->the_post();
             if ($k != 1) : ?>
                      
                        <?php  echo get_template_part('template-parts/card-post-tertiary'); ?>

                       
                    <?php endif; ?>
                    <?php $k++; }?>
                    </div>
        </div>
        <?php wp_reset_postdata(); ?>
    <?php
            }
    ?>
    </div>
    </div>
</section>