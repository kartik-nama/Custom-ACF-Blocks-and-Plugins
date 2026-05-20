<?php

/**
 * Custom Bank product  Review Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-product-preview-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
?>
    <style>
#<?=  esc_attr($id)?> {
margin-left: auto;
    width: 362px;
}
#<?=  esc_attr($id)?> .logo-holder {
    margin-left: auto;
    width: 362px;
}
#<?=  esc_attr($id)?> .logo-block:after {
    content: '';
    width: 362px;
    height: 362px;
    border-radius: 50%;
    background: #fff;
    position: absolute;
    top: 0;
    left: 50%;
    -webkit-transform: translateX(-50%);
    transform: translateX(-50%);
}
#<?=  esc_attr($id)?> .logo-block {
    position: relative;
    text-align: center;
    padding-top: 84px;
    margin: -34px 0 67px;
}
#<?=  esc_attr($id)?> .logo-block .holder {
    position: relative;
    z-index: 5;
}
#<?=  esc_attr($id)?> .image-block {
    width: 170px;
    margin: 0 auto 65px;

}

#<?=  esc_attr($id)?> .rating-holder {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
}

#<?=  esc_attr($id)?> .rating-value {
    font-size: 12px;
    font-weight: 700;
}
#<?=  esc_attr($id)?> .rating-stars {
    margin: 0 0 2px 10px;
    width: 116px;
}
#<?=  esc_attr($id)?> .rating-stars .stars-list li img {
    width: 10px;
    height: 18px;
    display: block;
}

#<?=  esc_attr($id)?> .post-title {
    text-align: center;
    color: #0c2357;
    margin: 0 0 32px;
    font-size: 32px;
}
#<?=  esc_attr($id)?> .btn-holder{
    text-align: center;
}
#<?=  esc_attr($id)?> .btn-holder a{
    width: 100%;
    max-width: 280px;
}
    </style>
    
  <div class="logo-holder" id="<?= $id  ?>">
                            <div class="logo-block">
                                <div class="holder">
                                    <?php
                                        $image = get_field('bank_logo')['product_logo'];
                                     
                                        if(isset($image['url'])){
                                        print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]);
                                    }
                                    ?>

                                    <div class="rating-holder">
                                        <?php print_html('<span class="rating-value">%s</span>', get_field('reviews_value')); ?>
                                        <div class="rating-stars">
                                            <?php  echo get_template_part('template-parts/stars-list'); ?>
                                            <ul class="stars-list full">
                                                <?php
                                                if(get_field('reviews_stars')) : ?>
                                                    <?php for ($i = 1; $i <= get_field('reviews_stars'); $i++): ?>
                                                        <?php if($i%2 == 0) : ?>
                                                            <li><img src="<?php bloginfo('template_url')?>/images/star-full-r.svg" alt="star"></li>
                                                        <?php else:?>
                                                            <li><img src="<?php bloginfo('template_url')?>/images/star-full-l.svg" alt="star"></li>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>

                                    <?php
                                    $button = get_field('reviews_link');
                                    if($button) {
                                        $button_target = $button['target'] ? $button['target'] : '_self';
                                        print_html('<a href="%1$s" target="%2$s" class="btn-text review-link">reviews</a>', [$button['url'], $button_target]);
                                    } ?>
                                </div>
                            </div>

                            <h2 class="post-title"><?php echo get_field('bank_name'); ?></h2>

                            <div class="btn-holder d-none d-lg-block">
                                <?php
                                $button = get_field('product_link');
                                if($button) {
                                    $button_target = $button['target'] ? $button['target'] : '_self';
                                    print_html('<a href="%1$s" target="%2$s" class="btn btn-secondary">Continue </a>', [$button['url'], $button_target]);
                                } ?>
                            </div>
                        </div>