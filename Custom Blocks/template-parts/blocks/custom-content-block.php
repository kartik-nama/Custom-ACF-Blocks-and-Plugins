<?php

/**
 * Custom Content Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-heading-block' . $block['id'];

// Load values and assign defaults.
$content = get_field('content');
$tags    = get_field('select_tag') ?: 'h1';
$section = (get_field( 'section_width' )?'container-fluid':'container');
$padding_margin = get_field('padding_margin');
$background_option = get_field('background');
$padding  = $padding_margin['padding_margin'];
$style1 = "padding: ".$padding['padding']['up']." ".$padding['padding']['right'] ." ".$padding['padding']['down']." ".$padding['padding']['left'].";";
$style= "margin: ".$padding['margin_group']['up']." ".$padding['margin_group']['right'] ." ".$padding['margin_group']['down']." ".$padding['margin_group']['left'].";";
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
#<?= esc_attr($id); ?> p{
  <?= $style ?>  
  <?= $style1 ?>  
}
#<?php echo esc_attr( $id ); ?>{
    background:<?php echo ($background_option=="Color"?'var(--bs-'.$background_color.')' :( $background_option=="Gradient" ? 'linear-gradient('.$color_ratio.')' : 'url('.$background_image.')')) ?>;
}
#<?= esc_attr($id); ?> {
  <?= $style ?>  
  <?= $style1 ?>  
}
</style>    
<div id="<?php echo esc_attr($id); ?>" class="custom-content-block content_<?php echo esc_attr($id); ?> <?=$section?>">
    <?php print_html('<div class="content-block">%1$s</div>', [$content] ); ?>
</div>