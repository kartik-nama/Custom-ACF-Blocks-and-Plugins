<?php

if(str_contains($id ,'custom-image-block') ){
 
    if($border_data['select_radius_option']=="Default"){
        ?>
<style type="text/css">
        #<?php echo $id; ?> .image-block {
            border: 0px none;
            border-radius: <?php echo(in_array("Top-Left", $border_data['select_side']) ?'120': '0'); ?>px  <?php echo(in_array("Top-Right", $border_data['select_side']) ?'120': '0'); ?>px  <?php echo(in_array("Bottom-Right", $border_data['select_side']) ?'120': '0'); ?>px  <?php echo(in_array("Bottom-Left", $border_data['select_side']) ?'120': '0'); ?>px;
          }
    </style>

<?php

    }elseif($border_data['select_radius_option']=="Custom"){

    ?>
     
     <style type="text/css">
        #<?php echo $id; ?> .image-block {
            border: <?php echo $border_data['border_width']?: '0'; ?>px <?php echo $border_data['border_style']?: 'none'; ?> <?php echo $border_data['border_color']?: '#fff'; ?>;
            border-radius: <?php echo $border_data['left_top_radius']?: '0'; ?>px <?php echo $border_data['right_top_radius']?: '0'; ?>px <?php echo $border_data['right_bottom_radius']?: '0'; ?>px <?php echo $border_data['left_bottom_radius']?: '0'; ?>px;
          }
    </style>
    <?php
    }
}

if(str_contains($id ,'custom-heading-block')){
    ?>
    <style type="text/css">
    
    <?php echo ".heading_". esc_attr($id)." "."$tags {" ;
   if(isset($text_color['select_color']) && $text_color['select_color']=='custom'){
    ?>
    color:<?php echo $text_color['custom_color']; ?>;
   }
    <?php
   }elseif(!isset($text_color['select_color'])){
    $text_color['select_color']='primary';
    }
    ?>
   
    color:var(--bs-<?= $text_color['select_color']; ?>);
    font-size:<?= $text_css['font_size']; ?>px;
    font-weight:<?= $text_css['font_weight']; ?>;
    text-align:<?= $text_align; ?>;

}
   </style>
    <?php
    
}

