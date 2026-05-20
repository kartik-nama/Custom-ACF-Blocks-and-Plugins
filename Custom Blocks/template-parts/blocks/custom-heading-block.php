<?php

/**
 * Custom Heading Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'custom-heading-block' . $block['id'];
// Load values and assign defaults.
$heading           = get_field('heading');
$tags       = get_field('select_tag') ?: 'h1';
$text_color = get_field('text_color')?: [];
$text_css = get_field('text_css');
$text_align = get_field('text_align');

$section = (get_field( 'section_width' )?'container-fluid':'container');
$padding_margin = get_field('padding_margin') ?: [];

$padding = $padding_margin['padding_margin'] ?? [];
$padding_values = $padding['padding'] ?? ['up' => '0', 'right' => '0', 'down' => '0', 'left' => '0'];
$margin_values = $padding['margin_group'] ?? ['up' => '0', 'right' => '0', 'down' => '0', 'left' => '0'];
$style1 = "padding: {$padding_values['up']} {$padding_values['right']} {$padding_values['down']} {$padding_values['left']};";
$style = "margin: {$margin_values['up']} {$margin_values['right']} {$margin_values['down']} {$margin_values['left']};";
$width = acf_clone('width') ?: 'container';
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
 if(!isset($wp->query_vars['category_product_slug'])||is_null($wp->query_vars['category_product_slug'])){
    $visible = true;
 }

?>
<?php if($visible): ?>
<?php  include(__DIR__ . '/css_rendering/style_rendering.php'); ?>
<div id="<?php echo esc_attr($id); ?>" class="<?=($width?$width:'') ?>  custom-heading-block heading_<?php echo esc_attr($id); ?> <?=$section?>" style="<?=$style1 ?> ">
    <?php print_html('<div class="heading-block " style="%3$s"><%2$s >%1$s </%2$s></div>', [$heading ,$tags ,$style ]); ?> 
</div>
<?php endif; ?>