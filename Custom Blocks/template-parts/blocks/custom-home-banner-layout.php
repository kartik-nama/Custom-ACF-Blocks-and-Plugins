<?php

/**
 * Custom Home Banner Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-home-banner-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
?>
<section  id="<?php echo esc_attr($id); ?>" class="custom-home-banner-block home-banner " <?php echo ($action == 'edit' ? 'style="min-height:200px"' : 'style=""') ?>>
    <div class="container">
        <div class="content">
            <?php print_html('<%2$s class="section-title">%1$s</%2$s>', [get_field('banner_title')['heading'],get_field('banner_title')['select_tag']]); ?>
            <?php if( have_rows('banner_items') ): ?>
                <div class="banner-items">
                    <div class="row">
                        <?php while( have_rows('banner_items') ): the_row();
                            $image = get_sub_field('image');
                            $title = get_sub_field('title');
                            $link = get_sub_field('link');

                            if($link) {
                                $link_target = $link['target'] ? $link['target'] : '_self';
                            } ?>
                            <div class="col-md-6 col-lg-4 d-flex home-banner-items">
                                <a href="<?php echo $link['url'] ?>" target="<?php echo $link_target; ?>" class="item">
                                    <?php print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); ?>
                                    <div class="holder">
                                        <?php print_html('<span class="title">%s</span>', $title); ?>
                                    </div>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php
            $button = get_field('bottom_link');
            if($button) {
                $button_target = $button['target'] ? $button['target'] : '_self';
                print_html('<div class="bottom-link-holder"><a href="%1$s" target="%3$s" class="link anchor-link">%2$s</a></div>', [$button['url'], $button['title'] ,$button_target]);
            } ?>
        </div>
    </div>

    <div class="background d-none d-md-block" style="background-image: url(<?php echo get_field('banner_background')['url'] ?>)"></div>
    <div class="background d-md-none" style="background-image: url(<?php echo (isset(get_field('background_mobile')['url']) ?get_field('background_mobile')['url']:"") ?>)"></div>
</section>