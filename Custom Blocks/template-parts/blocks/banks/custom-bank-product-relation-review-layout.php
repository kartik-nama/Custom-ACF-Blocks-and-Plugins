<?php

/**
 * Custom Bank product Relation Review Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-product-relation-preview-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';
$style_option = get_field('style_option');
$image = get_field('product_icon');
global $wp;
$visible = true;

if ((get_post_type(get_the_ID()) == 'banks' || isset($wp->query_vars['bank_slug']) )  && !isset( $wp->query_vars['category_product_slug'])) {
    $permalink = home_url($wp->request);
    // Parse the permalink URL
    $parsed_url = parse_url($permalink);
    $path_segments = explode('/', trim($parsed_url['path'], '/'));
    $bank_slug = $path_segments[1];
    $bank = get_page_by_path($bank_slug, OBJECT, 'banks');
    $post = $bank;

    $visible_option = get_field('select_template_type');
    if (in_array('banken', $path_segments) && $visible_option == "banken") {
        $visible = true;
    } else if (in_array('banken', $path_segments) && $visible_option != "banken") {
        $visible = false;
    } else if (!in_array('banken', $path_segments) && $visible_option != "banken") {
        $visible = false;
    }
    if (!in_array('banken', $path_segments) && $visible_option == 'product_cat') {
        $visible = true;
    }
    if (!in_array('banken', $path_segments) && $visible_option == 'banken') {
        $visible = false;
    }
}


if (isset($_POST['context']) || isset($_GET['action'])) {
    $visible = true;
}
// echo json_encode($_GET);

?>
<?php if ($visible) : ?>
    <section class="product-single-banner bank-product">
        <div class="<?= ($width ? $width : '') ?>">
            <div class="row">
                <div class="col-lg-7 col-xl-8 ">

                    <h1 class="h2 section-title d-none d-lg-block text-primary-light">
                        <?php if (get_field('bank_product_main_title' )) : ?>
                            <?php echo get_field('bank_product_main_title' ); ?>
                        <?php else : ?>
                            <?php echo get_the_title(); ?>
                        <?php endif; ?>
                    </h1>
                    <?php if ($style_option == 'text') : ?>
                        <div>
                            <?= get_field('bank_product_main_content'); ?>

                        </div>
                    <?php endif; ?>

                    <?php if ($style_option == 'list') : ?>
                        <?php if (have_rows('bank_product_main_list')) : ?>
                            <ul class="main-list">
                                <?php while (have_rows('bank_product_main_list')) : the_row();
                                    $text = get_sub_field('text');
                                ?>
                                    <?php print_html('<li>%s</li>', $text); ?>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php
                    if (get_field('bank_relation_data') && $style_option == 'bank') :
                        $get_products = get_field('bank_relation_data');
                        if (count($get_products)) : ?>
                            <ul id="<?php echo esc_attr($id); ?>" class="custom-bank-related-product-block categories-list bank-related-product" <?php echo ($action == 'edit' ? 'style="min-height:200px"' : 'style=""') ?>>
                                <?php foreach ($get_products as $key => $value) {
                                ?>
                                    <li>
                                        <a href="<?php get_post_permalink($value->ID); ?>" title="<?= $value->post_title ?>">
                                            <?php
                                            if (isset($image['url'])) {
                                                print_html('<div class="item-image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]);
                                            }
                                            ?>
                                            <?= $value->post_title ?>
                                        </a>
                                    </li>
                                <?php
                                } ?>
                            </ul>
                        <?php endif;
                        wp_reset_postdata(); ?>
                    <?php endif; ?>
                </div>
                <div class="col-lg-5 col-xl-4 d-flex">
                    <div class="logo-holder" id="<?= $id  ?>">
                        <div class="logo-block">
                            <div class="holder">
                                <?php
                                $image = (!has_post_thumbnail($post->ID)
                                    ?
                                    has_post_thumbnail($post->ID)
                                    : (
                                        wp_get_attachment_url(get_post_thumbnail_id(get_the_ID())
                                        )
                                         ?
                                         wp_get_attachment_url(get_post_thumbnail_id(get_the_ID())) : wp_get_attachment_url(get_post_thumbnail_id($post->ID))));
                                         if(get_field('product_logo')){
                                            $image =  get_field('product_logo');
                                         }
                                       // echo json_encode(get_field('product_logo'));

                                if (!has_post_thumbnail($post->ID) && isset($image['url'])) {
                                    print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]);
                                } elseif(!get_field('product_logo')) {
                                    print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image, get_the_title()]);
                                }else{
                                    print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]);
                                }
                                ?>
                                <div class="rating-holder">
                                    <?php print_html('<span class="rating-value">%s</span>', get_field('reviews_value')); ?>
                                    <div class="rating-stars">
                                        <?php echo get_template_part('template-parts/stars-list'); ?>
                                        <ul class="stars-list full">
                                            <?php
                                            if (get_field('reviews_stars')) : ?>
                                                <?php for ($i = 1; $i <= get_field('reviews_stars'); $i++) : ?>
                                                    <?php if ($i % 2 == 0) : ?>
                                                        <li><img src="<?php bloginfo('template_url') ?>/images/star-full-r.svg" alt="star"></li>
                                                    <?php else : ?>
                                                        <li><img src="<?php bloginfo('template_url') ?>/images/star-full-l.svg" alt="star"></li>
                                                    <?php endif; ?>
                                                <?php endfor; ?>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                                <?php
                                $button = get_field('bank_review')['reviews_link'];
                                if ($button) {
                                    $button_target = $button['target'] ? $button['target'] : '_self';
                                    print_html('<a href=" %1$s" target="%2$s" class="btn-text review-link">reviews</a>', [$button['url'], $button_target]);
                                } ?>
                            </div>
                        </div>
                        <h2 class="post-title"><?php echo get_field('bank_name'); ?></h2>
                        <div class="btn-holder d-none d-lg-block">
                            <?php
                            $button = get_field('bank_review')['product_link'];
                            if ($button) {
                                $button_target = $button['target'] ? $button['target'] : '_self';
                                print_html('<a href="%1$s" target="%2$s" class="btn btn-secondary">Ga verder </a>', [$button['url'], $button_target]);
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php endif; ?>