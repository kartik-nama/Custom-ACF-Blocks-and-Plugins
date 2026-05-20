<?php

/**
 * Custom Bank Heading Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-heading-block' . $block['id'];

// Load values and assign defaults.
$bank_heading = get_field('beleggen_banner_heading');

$bank_right_image = get_field('bank_right_image');
$list_button = get_field('list_button');
$padding  = get_field('beleggen_banner_heading')['padding_margin'];
$style1 = "padding: ".$padding['padding']['up']." ".$padding['padding']['right'] ." ".$padding['padding']['down']." ".$padding['padding']['left'].";";
$style= "margin: ".$padding['margin_group']['up']." ".$padding['margin_group']['right'] ." ".$padding['margin_group']['down']." ".$padding['margin_group']['left'].";";

?>

<section class="categories-banner banner-beleggen"   <?php echo ($action=='edit'?'style="min-height:200px"':'style=""') ?> style="<?=$style1 ?>;<?=$style ?>;">
<div class="container">       
            <div class="title-holder">

                <?php // print_html('<%2$s class="h2 title aion-bank-heading">%1$s </%2$s>', [$bank_heading['heading'],$bank_heading['tags']]); ?>  
                <?php print_html('<div class="heading-block " style="%3$s"><%2$s >%1$s </%2$s></div>', [$bank_heading['heading'] ,$bank_heading['select_tag'] ,$style ]); ?>             
            </div>
            <!-- <h2 class="aion-bank-heading"><?php echo $bank_heading; ?></h2> -->
            <?php if (have_rows('list_section')): ?>
                <ul class="list-group beleggen-list">
                    <?php while (have_rows('list_section')):
                        the_row(); ?>
                        <?php 
                        $list_icon = get_sub_field('list_icon');
                        $list_content = get_sub_field('list_content');
                        ?>
                        <li class="list-group-item d-flex align-items-center first-section-list-item">
                            <img src="<?php echo $list_icon['url']; ?>" alt="" class="list-icon">
                            <?php echo get_sub_field('list_content'); ?>
                        </li>
                    <?php endwhile; ?>
                    <?php else: endif; ?>
                </ul>
            <div class="link-holder">
                <a href="#" target="_self" class="btn btn-secondary uk-button" style="margin-top:32px"><?php echo $list_button; ?></a>
            </div>
        </div>        
        <div class="main-image-block"><img src="<?php echo $bank_right_image['url']; ?>" alt="first_image">    
    </div>
</section>