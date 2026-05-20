<?php

/**
 * Custom Image Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'custom-category-list-block' . $block['id'];

// Load values and assign defaults.
$categories          = get_field('category');
$action = (isset($_GET['_fs_blog_admin'])?'edit':'');


$section = (get_field( 'section_width' )?'container-fluid':'container');
$default_image = get_field('default_image');

?>

<diV id="<?php echo esc_attr($id); ?>" class="custom-category-list-block <?=$section?>"  <?php echo ($action=='edit'?'style="min-height:200px"':'style=""') ?>>
   
    
   <ul class="categories-list">
            <?php
          
            foreach($categories as $category) : ?>
                <li>
                    <a href="<?php echo $category['page_link']['url'] ?>" <?php echo ($category['current_active_page']) ? 'class="active"' : ''; ?>>
                        <?php
                        
                        $image  = ($category['icon']? $category['icon']:$default_image);
                        
                       print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); 
                       ?>
                        <?php echo $category['page_link']['title']; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    
</div>


