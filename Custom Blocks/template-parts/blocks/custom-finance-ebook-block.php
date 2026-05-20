<?php 

/**
 * Custom Finance Ebook Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

 $id = 'custom-finance-ebook-block' . $block['id'];

 // Load values and assign defaults.
 $ebook_logo = get_field('ebook_logo');
 $ebook_title = get_field('ebook_title');
 $ebook_button_heading = get_field('ebook_button_heading');
 $ebook_button = get_field('ebook_button');
 
?>
 

<section class="container finance-ebook-section">

    <div class="row finance-ebook">
        <img src="<?php echo $ebook_logo['url'];?>" alt="" class="finance-ebook-logo">
        <div class="finance-ebook-content">

            <h2><?php echo $ebook_title;?></h2>
        </div>
        <div class="finance-ebook-btn-sec">

            <button class="finance-heading-btn"><a class="ebook-button-style" href="<?php echo $ebook_button;?>"><?php echo $ebook_button_heading;?></a></button>
        </div>
    </div>


</section>