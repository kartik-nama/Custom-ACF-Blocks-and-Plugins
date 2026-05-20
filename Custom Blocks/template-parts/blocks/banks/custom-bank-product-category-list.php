<?php

/**
 * Custom Bank product category relation review .
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-product-category-relation-review-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';
$title =get_the_title();
$select_display_option = get_field('select_display_option');
if($select_display_option=='Dynamic'){
    $bank = get_field('bank');
    
  $args = array(
    'post_type'=>array('bank-kredietkaarten'),
    'posts_per_page'=>-1,
    'meta_query' =>array(
        array(
            'key'       => 'kaart-bank',
            'value'     => $bank->ID,
            'compare'   => '=',
        ),
    ),
  );
  $query = new WP_Query($args);
$products =$query->get_posts();
   
}elseif($select_display_option=='Static'){
    $products = get_field('products');

}
?>

<section class="product-single-banner bank-product custom-bank-product-category-relation-review-block">
    <div class="<?= ($width ? $width : '') ?>">
        <div class="row">
            <?php if ($products) : ?>

                <?php foreach ($products as $product) : ($product); 
                $data =  array('post_id'=>$post->ID);
                ?>
                <?php $kaart_features = get_field('kaart-features', $product->ID); ?>
                    <?php $kaart_features = is_array($kaart_features) ? $kaart_features : array(); ?>
                    <?php $kaarttype = get_post_meta($product->ID, 'kaart-type', true); ?>
                    <?php $kaarttype = $kaarttype ? get_term_field('name', $kaarttype) : ''; ?>
                    <?php $binnen_euro = get_post_meta($product->ID, 'kaart-binnen-euro', true); ?>
                    <?php $binnen_euro_toelichting = get_post_meta($product->ID, 'kaart-binnen-euro-toelichting', true); ?>

                   
                    <?php $zichtrekening = get_post_meta($product->ID, 'kaart-zichtrekening', true); ?>
                    <?php $prepaid = get_post_meta($product->ID, 'kaart-prepaid', true); ?>
                    <?php $studenten = get_post_meta($product->ID, 'kaart-studenten', true); ?>
                    <?php $kortingen = get_post_meta($product->ID, 'kaart-kortingen', true); ?>
                    <?php $valutaopslag = get_post_meta($product->ID, 'kaart-valuta-opslag', true); ?>
                    <?php $valutaopslag_toelichting = get_post_meta($product->ID, 'kaart-valuta-opslag-toelichting', true); ?>
                    <?php $aankoopprijs = get_post_meta($product->ID, 'kaart-aankoopprijs', true); ?>
                    <?php $opladen = get_post_meta($product->ID, 'kaar-opladen', true); ?>
                    <?php $buiten_euro = get_post_meta($product->ID, 'kaart-geld-buiten-euro', true); ?>
                    <?php $buiten_euro_toelichting = get_post_meta($product->ID, 'kaart-buiten-euro-toelichting', true); ?>
                    <div class="col-lg-4 col-md-4 col-sm-12 finalo mt-3  ">
                        <div class="finalo_box">
                         
                            <div class="header-row justify-content-start">
                            <div class="company_logo desktop"><span>
                                <img src="<?= get_the_post_thumbnail_url($product->ID) ?>" alt="<?= $product->post_title ?>">
                            </span>
                        </div>

                                
                                <div class="desktop">
                                <div class="company_name text-left"><?= $product->post_title ?></div>
                                    <div class="company_rating ">
                                        <div class="rating d-flex align-items-center">
                                        <?php print_html('<span class="rating-value">%s</span>', get_field('reviews_stars',$product->ID)); ?>
                                            <?php echo get_template_part('template-parts/rating-stars','page',$data); ?>
                                        </div>
                                    </div>
                                  
                                </div>
                              
                            </div>
                            <div class="company_details payment desktop text-left">
                                Direct online aanvragen via BankshopperDirect online aanvragen via Bankshopper
                            </div>
                            
                            
                            <div class="details-block">
                            
                                <div class="top-block justify-content-between align-items-center">
                                   
                                    
                                    <button type="button" class="js-more-details-btn more-btn">Meer details</button>
                                    <button type="button" class="js-less-details-btn more-btn less">Minder details</button>
                                    <div class="company_apply">
                                        <a href="https://bankshopper.be">Kies Deze</a>
                                    </div>
                                </div>
                                <div class="content-block">
                               
                               
                                    <div class="table-title">Overzicht</div>
                                  

                                    <?php if (count($kaart_features)) { ?>
                                            <ul class="bank-feature-list uk-list">
                                                <?php foreach ($kaart_features as $kaart_feature) { ?>
                                                    <li><svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M2 7L6.5 11.5L14 2.5" stroke="#0F8A56" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg> <?php echo $kaart_feature['feature']; ?></li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>
                                    <div class="table-title">Overzicht</div>
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td><?php _e('Type', 'bank'); ?></td>
                                                <td><?php echo $kaarttype; ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php _e('Geldafhaling binnen de Eurozone', 'bank'); ?></td>
                                                <td><?php echo $binnen_euro ? $binnen_euro : '-';
                                                                                echo $binnen_euro_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($binnen_euro_toelichting)) . '"></i>' : '';
                                                                                ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php _e('Geldafhaling buiten de Eurozone', 'bank'); ?></td>
                                                <td><?php echo $buiten_euro ? $buiten_euro : '-';
                                                                                echo $buiten_euro_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($buiten_euro_toelichting)) . '"></i>' : '';
                                                                                ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php _e('Keuze zichtrekening', 'bank'); ?></td>
                                                <td><?php echo $zichtrekening ? __('Ja', 'bank') : __('Neen', 'bank'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php _e('Koersopslag vreemde valuta', 'bank'); ?></td>
                                                <td><?php echo $valutaopslag ? $valutaopslag . '%' : '-';
                                                                                echo $valutaopslag_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($valutaopslag_toelichting)) . '"></i>' : '';
                                                                                ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php _e('Aankoopprijs kaart', 'bank'); ?></td>
                                                <td><?= $aankoopprijs ? bank_prijs_html($aankoopprijs) : '-'
                                                                                ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php _e('Kosten opladen kaart', 'bank'); ?></td>
                                                <td><?= $opladen ? bank_prijs_html($opladen) : '-'
                                                                                ?></td>
                                            </tr>
                                        </tbody>
                                    </table> 

       
                                    <div class="bottom-block"><button type="button" class="js-less-details-btn more-btn">Minder details</button>
                                        <div class="company_apply"><a href="https://bankshopper.be">Kies Deze</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php
                // Reset the global post object so that the rest of the page works correctly.
                wp_reset_postdata(); ?>
            <?php endif; ?>

        </div>
    </div>
</section>