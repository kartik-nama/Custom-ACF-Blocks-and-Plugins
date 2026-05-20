<?php

/**
 * Custom Bank product  Relation Layout Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-related-product-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
?>
    <style>
#<?=  esc_attr($id)?> li{
  
    display: flex;
    width: 175px;

}
#<?=  esc_attr($id)?>{
display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    gap: 16px;
}
#<?=  esc_attr($id)?> li>a{
  
    position: relative;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-orient: vertical;
    -webkit-box-direction: normal;
    -ms-flex-direction: column;
    flex-direction: column;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    text-align: center;
    font-weight: 700;
    color: #0c2357;
    padding: 25px 45px 25px 22px;
    background: #fff;
    -webkit-box-shadow: 0 10px 24px rgba(0,0,0,.2);
    box-shadow: 0 10px 24px rgba(0,0,0,.2);
    border-radius: 20px;
    width: 100%;
    text-decoration: none;
    -webkit-transition: .4s background;
    transition: .4s background;
    font-size: 14px;
    padding: 18px 22px;
    word-break: break-all;

}
    </style>
<?php
                        $get_products = get_field('products' );
                        $args = array(
                            'post_type'      => 'products',
                            'posts_per_page' => -1,
                          //  'post_parent'    => $parent_page_id,
                           // 'post__not_in'   => array($post->ID),
                           'post__in'=>array_column($get_products,'ID') ,
                            'order'          => 'ASC',
                            'orderby'        => 'menu_order'
                        );

                        $parent = new WP_Query( $args );

                        if ( $parent->have_posts() ) : ?>
                            <ul  id="<?php echo esc_attr($id); ?>" class="custom-bank-related-product-block categories-list bank-related-product" <?php echo ($action == 'edit' ? 'style="min-height:200px"' : 'style=""') ?>>
                                <?php while ( $parent->have_posts() ) : $parent->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                                        <?php
                                            $image = get_field('product_icons')['product_icon'];
                                           // echo json_encode($image)
                                            if(isset($image['url'])){
                                            print_html('<div class="item-image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); 
                                            }
                                            ?>
                                            <?php the_title(); ?>
                                        </a>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; wp_reset_postdata(); ?>
