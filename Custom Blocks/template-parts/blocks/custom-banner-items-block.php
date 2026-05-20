<?php

/**
 * Custom Banner Items Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-banner-items-block' . $block['id'];
$banner_new_heading = get_field('banner_new_heading');
$banner_new_content = get_field('banner_new_content');
$banner_new_content_image = get_field('banner_new_content_image');
?>
<section class="beleggen-home-block">
            <div class="row beleggen-row">
                <div class="col-md-8 beleggen-banner-col-left">
                    <h2><?php echo $banner_new_heading;?></h2>
                    <p><?php echo $banner_new_content;?></p>
                    <div class="custom-home-banner-block home-banner beleggen-home-banner">
                        <?php if (have_rows('banner_new_items')): ?>
                            <div class="banner-items">
                                <div class="row">
                                    <?php while (have_rows('banner_new_items')):
                                        the_row();
                                        $banner_new_items_image = get_sub_field('banner_new_items_image');
                                        $banner_new_items_title = get_sub_field('banner_new_items_title');
                                        $banner_new_items_link = get_sub_field('banner_new_items_link'); ?>
                                        <div class="col-md-6 col-lg-4 d-flex home-banner-items">
                                            <a href="<?php echo $banner_new_items_link['url'] ?>" target=""
                                                class="item">
                                                <div class="image-block"><img src="<?php echo $banner_new_items_image['url']; ?>" alt=""></div>
                                                <div class="holder">
                                                    <h6 class="title"><?php echo $banner_new_items_title ;?></h6>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4 beleggen-banner-col-right">
                    <img src="<?php echo $banner_new_content_image['url'] ;?>" class="beleggen-block-image" alt="">
                </div>
            </div>
</section>