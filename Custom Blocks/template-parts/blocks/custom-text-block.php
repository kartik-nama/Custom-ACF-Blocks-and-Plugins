<?php

/**
 * Custom Text Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'custom-text-block-' . $block['id'];

// Load values and assign defaults.
$title = get_field('title');
//  $title_color = $title['text_color'];
//  $title_font_weight = $title['font_weight'];
//  $title_font_size = $title['font_size'];
$text = get_field('text');
$buttons = get_field('simple_button')?:[];
$buttons_type = get_field('button_type')?:[];
//   die(json_encode([$buttons,$buttons_type]));

$section = (get_field( 'section_width' )?'container-fluid':'container');
$width = acf_clone('width') ?: 'container';
$text_color = get_field('text_color') ?: '#fff';
$button_css_class_array =[];
$padding = get_field('padding_margin');
// die(json_encode($padding));

$style = "padding: " . $padding['padding']['up'] . " " . $padding['padding']['right'] . " " . $padding['padding']['down'] . " " . $padding['padding']['left'] . ";";
$style1 = "margin: " . $padding['margin_group']['up'] . " " . $padding['margin_group']['right'] . " " . $padding['margin_group']['down'] . " " . $padding['margin_group']['left'] . ";";

?>

<div id="<?php echo esc_attr($id); ?>" class="<?=($width?$width:'') ?> custom-text-block block block--text" style="<?php echo $style; ?>">
   
        <div class="content-wrapper">
            <div class="text-block <?php echo acf_br('border'); ?> <?php echo acf_bg('background_color'); ?>" style="<?php echo $style1; ?> <?php echo acf_bg('background_color', 'style'); ?>">
                <div class="text richtext"><?php echo $text; ?></div>
                <?php
            
                if($buttons['button_style']=='Simple Button' && isset($buttons['button_url']['url'])) {
            
                    $css_class=$id.'button_style_1';
                    array_push($button_css_class_array,[
                    'class'=> $css_class,
                        'button_type_text_color'=>$buttons['text_color'],
                        'button_type_background_text_color'=>$buttons['background_text_color'],
                        'button_type_text_color_hover'=>$buttons['text_color_hover'],
                        'button_type_background_text_color_hover'=>$buttons['background_text_color_hover']
                    ]);
                    $button_url = $buttons['button_url']['url'];
                    $button_target = $buttons['button_url']['target'] ? $buttons['button_url']['target'] : '_self';
                    print_html('<a rel ="%4$s" href="%1$s" target="%3$s" class="btn btn-secondary %5$s">%2$s</a>', [  $button_url, $buttons['button_text'] ,$button_target,$buttons['relationship'],$css_class]);
                    
                } ?>
            </div>
        </div>
    
    <?php include(__DIR__ . '/css_rendering/style_rendering.php'); ?>

</div>