<?php

/**
 * Custom Column Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'custom-column-block' . $block['id'];

// Load values and assign defaults.
$columnSize           = get_field('column_size');
$action = (isset($_POST['action'])?'edit':'');
$padding_margin = get_field('padding_margin') ?: [];
$background_option = get_field('background');
$padding = $padding_margin['padding_margin'] ?? [];
$padding_values = $padding['padding'] ?? ['up' => '0', 'right' => '0', 'down' => '0', 'left' => '0'];
$margin_values = $padding['margin_group'] ?? ['up' => '0', 'right' => '0', 'down' => '0', 'left' => '0'];
$style1 = "padding: {$padding_values['up']} {$padding_values['right']} {$padding_values['down']} {$padding_values['left']};";
$style = "margin: {$margin_values['up']} {$margin_values['right']} {$margin_values['down']} {$margin_values['left']};";
if($background_option=="Color"){
    $background_color=implode(",",array_values(get_field('color')));   
}else if($background_option=="Gradient" ){
  
   
   if( have_rows('gradient') ){
    $background_gradient =get_field('gradient');
    $background_gradient_degree = get_field('gradient_degree');
    $color_ratio =$background_gradient_degree.'deg,';
   $count=1;
    while ( have_rows('gradient') ) : the_row();
        $color_value = get_sub_field('color');
        $color_percentage = get_sub_field('percentage');
        
        $color_ratio.= $color_value." ".$color_percentage.'%'. (count( $background_gradient)==$count? '' :',');
      $count++;
    endwhile;
    
   }

    
}else{
    $background_image =get_field('image');   
}
?>
<style>
.<?= esc_attr($id); ?> {
  <?= $style ?>  
  <?= $style1 ?>  
}
.<?php echo esc_attr( $id ); ?>{
    background:<?php echo ($background_option=="Color"?'var(--bs-'.$background_color.')' :( $background_option=="Gradient" ? 'linear-gradient('.$color_ratio.')' : 'url('.$background_image.')')) ?>;
   
}
</style>
<div class="col-md-<?php echo $columnSize ?> <?php echo esc_attr($id); ?> p-0 <?= acf_br('border'); ?>" <?php echo ($action=='edit'?'style="min-height:200px; margin:0"':''); ?>">
    <?php 
    echo '<InnerBlocks/>';
    ?>
</div>
