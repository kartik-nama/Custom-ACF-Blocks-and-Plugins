<?php

/**
 * Custom Bank Product finalo shortcode.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-product-finalo-product-block ' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';
$style_option = get_field('style_option');
$image = get_field('product_icon');

global $wp;
$visible = true;
$product_category_slug = '';
$product_category_slug_shortcode = '';
if (get_post_type(get_the_ID()) == 'banks' || isset($wp->query_vars['bank_slug'])) {
    $permalink = home_url($wp->request);
    // Parse the permalink URL
    $parsed_url = parse_url($permalink);
    $path_segments = explode('/', trim($parsed_url['path'], '/'));
    $bank_slug = $path_segments[1];
    $product_category_slug = $path_segments[0];
    $product_category = get_term_by('slug', $product_category_slug, 'product_category');
    $product_category_slug_shortcode = get_term_meta($product_category->term_id, 'finalo_shortcode', true);
    $bank = get_page_by_path($bank_slug, OBJECT, 'banks');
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
    if (isset($_POST['context']) || isset($_GET['action'])) {
        $visible = true;
    }
    $get_data = get_post_meta($bank->ID, 'finalo_bank_id', true);
    if ($product_category &&$get_data!='') {
        $key = array_search($product_category->term_id, array_column($get_data, 'category'));
    }
    if (is_array($get_data) && $key !== false) {
        $top_deal_id = $get_data[$key]['product'];
        $int = (int) filter_var($product_category_slug_shortcode, FILTER_SANITIZE_NUMBER_INT);
        $get_default_data = get_post_meta($bank->ID, 'finalo_default_bank', true);
        //  $product_category_slug_shortcode = '[finalo'.$int.' top_deal_bank='.$top_deal_id.' '.((int) filter_var($get_default_data, FILTER_SANITIZE_NUMBER_INT)  == 0?"":"bank=".$get_default_data).']';
        $product_category_slug_shortcode = '[finalo' . $int . ' top_deal_bank=' . $top_deal_id . ']';
    }
}
?>
<?php if ($visible) : ?>
    <section class="single-product-cards single-products">
        <div class="container">
            <?php
            if (get_field('finalo_shortcode') && $product_category_slug_shortcode == '') {
                $int = (int) filter_var(substr(get_field('finalo_shortcode'), 0, 10), FILTER_SANITIZE_NUMBER_INT);
                echo do_shortcode(get_field('finalo_shortcode'));
                echo do_shortcode('[products_compare_finalo finalo_function_number="' . $int . '"]');
            }
            if ($product_category_slug_shortcode != '') {
                $int = (int) filter_var(substr($product_category_slug_shortcode, 0, 10), FILTER_SANITIZE_NUMBER_INT);
                echo do_shortcode($product_category_slug_shortcode);
                echo do_shortcode('[products_compare_finalo finalo_function_number="' . $int . '"]');
            }
            ?>
        </div>
    </section>
<?php endif; ?>