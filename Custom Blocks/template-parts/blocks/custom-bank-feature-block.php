<?php

/**
 * Custom Bank Feature Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-feature-block' . $block['id'];

// Load values and assign defaults.
$feature_left_heading = get_field('feature_left_heading');
$feature_left_content = get_field('feature_left_content');
$feature_image = get_field('feature_image');
$feature_button = get_field('feature_button');

?>


<section class="section aion-bank-third-section">
    <div class="container-fluid aion-bank-third-section-inner">
        <div class="row">
            <div class="col-md-6 aion-bank-third-section-left">
                <div class="col aion-bank-third-section-left-text">
                    <h4 class="aion-bank-third-section-left-h4"><?php echo $feature_left_heading; ?></h4>
                    <h2 class="aion-bank-third-section-left-h2"><?php echo $feature_left_content; ?>
                </div>
            </div>
            <div class="col-md-6 aion-bank-third-section-right">
                <div class="row aion-bank-third-section-right-details">
                    <?php if (have_rows('bank_feature')): ?>
                        <div class="col aion-bank-third-section-right-details">
                            <?php while (have_rows('bank_feature')):
                                the_row(); ?>
                                <?php
                                 $feature_icon = get_sub_field('feature_icon');
                                 $feature_heading = get_sub_field('feature_heading');
                                 $feature_content = get_sub_field('feature_content');
                                 ?>
                                <div class="row aion-bank-third-section-right-text">
                                    <div class="col-md-2 aion-bank-third-section-right-icon-box">
                                        <img class="aion-bank-third-section-right-icon" src="<?php echo $feature_icon['url'] ?>"
                                            alt="">
                                    </div>
                                    <div class="col-md-10 aion-bank-third-section-right-text-details">
                                        <h2 class="aion-bank-third-section-right-h2">
                                            <?php echo $feature_heading; ?>
                                        </h2>
                                        <p class="aion-bank-third-section-right-p">
                                            <?php echo $feature_content; ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: endif; ?>
                </div>
                <div class="row aion-bank-third-section-right-details">
                    <div class="col aion-bank-third-section-right-details">
                        <div class="row aion-bank-third-section-right-text">
                            <div class="col-md-2 aion-bank-third-section-right-icon-box"> <img
                                    src="<?php echo $feature_image['url']; ?>" alt="">
                            </div>
                            <div class="col-md-10 aion-bank-third-section-right-button">
                                <a href="#" target="_self"
                                    class="btn btn-secondary aion-third-section-button"><?php echo $feature_button; ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>