<?php

/**
 * Custom Info Items Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-info-items-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');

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


?>
<?php if($visible): ?>

<?php if( have_rows('info_items') ): ?>
    <section id="home-info-items" class="home-info-items">
        <div class="container">
        
            <div  class="accordion info-items-accordion">
                <?php while( have_rows('info_items') ): the_row(); ?>
                    <div class="accordion-item <?php echo get_row_index() == 1 ? 'active-acc' : '' ?>">
                        <div class="accordion-header <?php echo get_row_index() == 1 ? 'active' : '' ?>">
                            <?php if(get_sub_field('label')) : ?>
                                <span class="label"><?php echo esc_html('Top pick'); ?></span>
                            <?php endif; ?>
                            <button type="button" class="accordion-button h4 " >
                                <?php print_html('<%2$s >%1$s</%2$s>', [get_sub_field('heading'),get_sub_field('select_tag')]); ?>

                            </button>
                        </div>
                        <div  class="accordion-collapse ">
                            <div class="accordion-body">
                                <?php if( have_rows('links') ): ?>
                                    <ul class="info-items-links">
                                        <?php while( have_rows('links') ): the_row();
                                            $link = get_sub_field('link');
                                            ?>
                                            <?php
                                            if($link) {
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                                print_html('<li><a href="%1$s" target="%3$s">%2$s</a></li>', [$link['url'], $link['title'] ,$link_target]);
                                            } ?>
                                        <?php endwhile; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
<?php endif; ?>    
<?php endif; ?>    
