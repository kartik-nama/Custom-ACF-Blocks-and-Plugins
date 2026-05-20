<?php

// Create class attribute allowing for custom "className" values.

$id = 'section-card-' . $block['id'];
$section = (get_field( 'section' )?'container-fluid':'container');
$action = (isset($_POST['action'])?'edit':'');
$padding =get_field( 'section_style' );
$background_option = get_field('background');
global $wp;
$visible = true;

if ( get_post_type( get_the_ID() ) == 'banks' || isset($wp->query_vars['bank_slug']) ) {
   
  
    $permalink = home_url($wp->request);

    // Parse the permalink URL
    $parsed_url = parse_url($permalink);
    $path_segments = explode('/', trim($parsed_url['path'], '/'));
    $bank_slug = $path_segments[1];
   $bank = get_page_by_path($bank_slug, OBJECT, 'banks');
  
   $visible_option = get_field('select_template_type');

    if(in_array('banken', $path_segments) && $visible_option =="banken"){
        $visible = true;
    }else if(in_array('banken', $path_segments) && $visible_option !="banken"){
        $visible = false;
    }else if(!in_array('banken', $path_segments) && $visible_option !="banken"){
        $visible = false;
    }
   
     if(!in_array('banken', $path_segments) && $visible_option == 'product_cat'){
        $visible = true; 
        
    } 
    if(!in_array('banken', $path_segments) && $visible_option == 'banken'){
        $visible = false;         
    } 
    
   
}


if( isset($_POST['context']) || isset($_GET['action'])){
    $visible=true;
}
// echo json_encode($_GET);


if($visible){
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

$padding = $padding['padding_margin'];
$style1 = "padding: ".$padding['padding']['up']." ".$padding['padding']['right'] ." ".$padding['padding']['down']." ".$padding['padding']['left'].";";
$style= "margin: ".$padding['margin_group']['up']." ".$padding['margin_group']['right'] ." ".$padding['margin_group']['down']." ".$padding['margin_group']['left'].";";
?>
<style >

#<?php echo esc_attr( $id ); ?>{
    background:<?php echo ($background_option=="Color"?'var(--bs-'.$background_color.')' :( $background_option=="Gradient" ? 'linear-gradient('.$color_ratio.')' : 'url('.$background_image.')')) ?>

}
</style>

<section  id="<?php echo esc_attr( $id ) ?>" class="<?php echo  $section; ?>" <?php echo ($action=='edit'?'style="min-height:200px"':'style="'.$style1.'"') ?>>
<div class="row"<?php echo ($action=='edit'?'style="min-height:200px"':'style="'.$style.'"') ?>>
    <InnerBlocks orientation="horizontal" allowedBlocks='acf/custom-column'/>
</div>

            
</section>

<?php } ?>