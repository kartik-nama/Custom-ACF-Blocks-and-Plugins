<?php

/**
 * Custom Bank Slider Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-slider-block' . $block['id'];

// Load values and assign defaults.
$slider_heading = get_field('slider_heading');
$slider_sub_heading = get_field('slider_sub_heading');
?>

<section class="section aion-bank-slider-section">
    <div class="container-fluid aion-bank-slider-container">
        <div class="row aion-bank-slider-row">
            <div class=" col-md-12 ">
                <div class=" aion-bank-slider-col-row">
                    <h2 class="aion-bank-slider-col-h2"><?php echo $slider_heading;?></h2>
                    <h4 class="aion-bank-slider-col-h4"><?php echo $slider_sub_heading;?></h4>
                </div>
                <div class="container position-relative bank-slider">

                <div class="  row wrapper-slider">
                            <div class="card-wrapper  beleggen-items">
                                <?php if (have_rows('slider_content')): ?>
                                    <?php while (have_rows('slider_content')):
                                            the_row(); ?>
                                        <div class="beleggen-cards ">
                                        <div class="beleggen-card">
                                            <?php
                                            $card_image = get_sub_field('card_image');
                                            $card_heading = get_sub_field('card_heading');
                                            $card_rating = get_sub_field('card_rating');
                                            $rating_image = get_sub_field('rating_image');
                                            $card_prices = get_sub_field('card_prices');
                                            $card_details = get_sub_field('card_details');
                                            ?>
                                            <img class="aion-bank-slider-card-image-top"
                                                src="<?php echo $card_image['url']; ?>" alt="">
                                            <h5 class="aion-bank-slider-card-h5"><?php echo $card_heading;?></h5>
                                            <div class="aion-bank-slider-card-mid">
                                                <h6 class="aion-bank-slider-card-mid-h6"><?php echo $card_rating;?></h6>
                                                <img class="aion-bank-slider-card-image-mid"
                                                    src="<?php echo $rating_image['url'] ;?>"
                                                    alt="">
                                            </div>
                                            <h6 class="aion-bank-slider-card-h6"><?php echo $card_prices;?></h6>
                                            <div class="aion-bank-slider-card-bottom">
                                                <h6 class="aion-bank-slider-card-bottom-h6"><?php echo $card_details;?></h6>
                                            </div>
                                        </div>
                                        </div>
                                        <?php endwhile; ?>
                                        

                                        <?php else: endif; ?>

                            </div>
                            <div class=" row ">
                             <div class="slick-dots-container"></div>
                            </div>
                        </div>
                </div>
                </div>
        </div>
    </div>
</section>
