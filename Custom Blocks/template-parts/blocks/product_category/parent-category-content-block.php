<?php

/**
 * Custom Product Category Parent Content Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */



$id = 'custom-parent-category-banner-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';

$padding_margin =  get_field('padding_margin' );
$padding = $padding_margin ['padding_margin'];
$style1 = "padding: ".$padding['padding']['up']." ".$padding['padding']['right'] ." ".$padding['padding']['down']." ".$padding['padding']['left'].";";
$style= "margin: ".$padding['margin_group']['up']." ".$padding['margin_group']['right'] ." ".$padding['margin_group']['down']." ".$padding['margin_group']['left'].";";
global $wp;
$visible = true;

if ((get_post_type(get_the_ID()) == 'banks' || isset($wp->query_vars['bank_slug']) )  && !isset( $wp->query_vars['category_product_slug'])) {
   
  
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

?>
<?php if($visible): ?>
      <section class="single-content" style="<?=$style ?>">
        <div class="container" style="<?=$style1 ?>">
            <div class="row">
                <div class="col-lg-7">
                    <?php 
                     while( have_rows('content' ) ): the_row();
                     $heading = get_sub_field('title' );
                     $padding =$heading['padding_margin'];
                     $style= "margin: ".$padding['margin_group']['up']." ".$padding['margin_group']['right'] ." ".$padding['margin_group']['down']." ".$padding['margin_group']['left'].";";
                     $text_content = get_sub_field('text' );
                     $style_color= "color: var(--bs-".$heading['text_color']['select_color'] ."); font-size:".$heading['font_size']."px; font-weight:".$heading['font_weight'].";";

                    ?>
                     <?php print_html('<%2$s style="%3$s %4$s">%1$s </%2$s>', [$heading['heading'] ,$heading['select_tag'] ,$style ,$style_color ]); ?> 
                        <div class="content">
                            <?=$text_content['content'] ?>
                        </div>
                 <?php endwhile; ?>
                </div>
                <div class="col-lg-5">
                    <?php if( have_rows('sidebar_links' ) ): ?>
                        <div class="sidebar-items">
                            <?php while( have_rows('sidebar_links' ) ): the_row();
                                $title = get_sub_field('title' );
                                ?>
                                <div class="item">
                                    <?php print_html('<div class="h4 title">%s</div>', $title); ?>

                                    <ul class="list">
                                        <?php while( have_rows('links') ): the_row();
                                            $button = get_sub_field('link');
                                            if($button) {
                                                $button_target = $button['target'] ? $button['target'] : '_self';
                                                print_html('<li><a href="%1$s" target="%3$s">%2$s</a></li>', [$button['url'], $button['title'] ,$button_target]);
                                            } ?>
                                        <?php endwhile; ?>
                                    </ul>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <?php endif; ?>
