<?php

/**
 * Custom Text Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'custom-layout-block' . $block['id'];

// Load values and assign defaults.
$title            = get_field('title');
$text             = get_field('text');
$button           = get_field('button');
$background_color = get_field('background_color') ?: 'linear-gradient(90deg, #1A336A 0%, #193165 6.26%, #13254C 41.41%, #0F1D3D 73.63%, #0E1B38 100%)';
$title_color      = get_field('title_color') ?: '#fff';
$text_color       = get_field('text_color') ?: '#fff';
$left_top         = get_field('left_top_radius') ?: '0';
$right_top        = get_field('right_top_radius') ?: '0';
$left_bottom      = get_field('left_bottom_radius') ?: '0';
$right_bottom     = get_field('right_bottom_radius') ?: '0';
$action = (isset($_GET['_fs_blog_admin'])?'edit':'');

?>

<div id="<?php echo esc_attr($id); ?>" class="custom-text-block"  <?php echo ($action=='edit'?'style="min-height:200px"':'style=""') ?>>
   
</div>

    
