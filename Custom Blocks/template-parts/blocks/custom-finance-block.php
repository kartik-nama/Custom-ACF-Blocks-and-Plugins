<?php

/**
 * Custom Finance Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-finance-block' . $block['id'];

// Load values and assign defaults.
$finance_heading = get_field('finance_heading');
$finance_heading_content = get_field('finance_heading_content');
$finance_heading_button_text = get_field('finance_heading_button_text');
$finance_heading_button = get_field('finance_heading_button');
$finance_heading_image = get_field('finance_heading_image');
?>

<section class="container-fluid finance-heading">

    <div class="row finance-heading-section">
        <div class="col finance-heading-left">
            <div class="row finance-main-heading">
                <h1><?php echo $finance_heading;?></h1>
                <p><?php echo $finance_heading_content;?></p>
            </div>
            <div class="finance-heading-button">

                <button class="finance-heading-btn top-ebook-btn"><a class="ebook-button-style heading-txt" href="<?php echo $finance_heading_button;?>"><?php echo $finance_heading_button_text;?></a></button>
            </div>
        </div>
        <div class="col finance-heading-right">
            <img src="<?php echo $finance_heading_image['url'];?>" alt="" class="finance-right-img">
        </div>
    </div>

</section>