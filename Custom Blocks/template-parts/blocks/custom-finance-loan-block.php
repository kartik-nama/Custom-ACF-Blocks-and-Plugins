<?php

/**
 * Custom Finance Loan Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-finance-loan-block' . $block['id'];

// Load values and assign defaults.
$accordion_heading = get_field('accordion_heading');
$count = 0;


?>

<section class="container loan-section">

    <div class="row loan-section-row">
        <div class="col-md-4 blegan-left-invest">
            <div class="col-md-5 aion-bank-fourth-section-bottom-left voor-acordion">
                <div class="row aion-bank-fourth-section-bottom-left-top">
                    <h4 class="aion-bank-fourth-section-bottom-left-top-h4"><?php echo $accordion_heading; ?></h4>
                    <div class="accordion aion-bank-fourth-section-bottom-left-accordion" id="accordionExample">
                        <?php if (have_rows('accordion_list')): ?>
                            <?php while (have_rows('accordion_list')):
                                the_row(); ?>
                                <?php
                                $accordion_list_heading = get_sub_field('accordion_list_heading');
                                $accordion_list_content = get_sub_field('accordion_list_content');
                                ?>
                                <div class="accordion-item aion-bank-accordian-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed aion-bank-accordian-head" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne<?=$id?><?=$count?>" aria-expanded="false"
                                            aria-controls="collapseOne<?=$id?><?=$count?>">
                                            <?php echo $accordion_list_heading; ?>
                                        </button>
                                    </h2>
                                    <div id="collapseOne<?=$id?><?=$count?>" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body aion-bank-accordian-body">
                                            <?php echo $accordion_list_content; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                $count++;
                                ?>
                            <?php endwhile; ?>
                        <?php else: endif; ?>
                    </div>
                </div>
            </div>
            <?php if (have_rows('left_ebook_section')): ?>
                <?php while (have_rows('left_ebook_section')):
                    the_row(); ?>
                    <div class="row finance-left-ebook">
                        <?php
                        $left_ebook_logo = get_sub_field('left_ebook_logo');
                        $left_ebook_heading = get_sub_field('left_ebook_heading');
                        $left_ebook_button_text = get_sub_field('left_ebook_button_text');
                        $left_ebook_button_url = get_sub_field('left_ebook_button_url');
                        ?>
                        <div class="ebook-left-content">
                            <img src="<?php echo $left_ebook_logo['url']; ?>" alt="" class="finance-ebook-logo">

                            <h2><?php echo $left_ebook_heading; ?></h2>
                        </div>
                        <div class="ebook-left-logo-sec">

                            <button class="finance-left-heading-button"><a class="ebook-button-style"
                                    href="<?php echo $left_ebook_button_url; ?>"><?php echo $left_ebook_button_text; ?></a></button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: endif; ?>


        </div>
        <div class="col loan-right-col">
            <?php if (have_rows('loan_description')): ?>
                <?php while (have_rows('loan_description')):
                    the_row(); ?>
                    <?php
                    $loan_first_heading = get_sub_field('loan_first_heading');
                    $loan_second_heading = get_sub_field('loan_second_heading');
                    $loan_content = get_sub_field('loan_content');
                    ?>
                    <div class="col loan-right-column">
                        <h1><?php echo $loan_first_heading; ?></h1>
                        <h2><?php echo $loan_second_heading; ?></h2>
                        <p><?php echo $loan_content; ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: endif; ?>


            <?php if (have_rows('right_ebook_first')): ?>
                <div class="container loan-ebook loan-ebook-section">
                    <?php while (have_rows('right_ebook_first')):
                        the_row(); ?>
                        <div class="row finance-right-ebook">
                            <?php
                            $right_ebook_image = get_sub_field('right_ebook_image');
                            $right_ebook_title = get_sub_field('right_ebook_title');
                            $right_ebook_button_text = get_sub_field('right_ebook_button_text');
                            $right_ebook_button_url = get_sub_field('right_ebook_button_url');
                            ?>
                            <div class="ebook-right-content">
                                <img src="<?php echo $right_ebook_image['url']; ?>" alt="" class="finance-ebook-logo">

                                <h2><?php echo $right_ebook_title ?></h2>
                                <button class="finance-heading-btn"><a class="ebook-button-style"
                                        href="<?php echo $right_ebook_button_url ?>"><?php echo $right_ebook_button_text ?></a></button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: endif; ?>



            <div class="col loan-right-column">
                <h1><?php echo get_field('loan_description_second_heading') ?></h1>
                <p><?php echo get_field('loan_description_second_content') ?></p>
            </div>
            <div class="container video-sec">
                <?php echo get_field('loan_description_video'); ?>

            </div>
            <?php if (have_rows('after_video_ebook')): ?>
                <div class="container loan-ebook loan-ebook-section">
                    <?php while (have_rows('after_video_ebook')):
                        the_row(); ?>
                        <div class="row finance-right-ebook">
                            <?php $video_ebook_logo = get_sub_field('video_ebook_logo') ?>
                            <div class="ebook-right-content">
                                <img src="<?php echo $video_ebook_logo['url']; ?>" alt="" class="finance-ebook-logo">

                                <h2><?php echo get_sub_field('video_ebook_title'); ?></h2>
                                <button class="finance-heading-btn"><a class="ebook-button-style"
                                        href="<?php echo get_sub_field('video_ebook_url'); ?>"><?php echo get_sub_field('video_ebook_button_text'); ?></a></button>
                            </div>

                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: endif; ?>

            <?php if (have_rows('after_video_section')): ?>
                <?php while (have_rows('after_video_section')):
                    the_row(); ?>
                    <div class="col loan-right-column after-video-column">
                        <h1><?php echo get_sub_field('after_video_heading'); ?></h1>
                        <p><?php echo get_sub_field('after_video_content'); ?>
                        </p>
                    </div>
                    <div class="container loan-ebook end-ebook-last">
                        <?php if (have_rows('end_ebook_section')): ?>
                            <div class="row finance-left-ebook last-ebook">
                                <?php while (have_rows('end_ebook_section')):
                                    the_row(); ?>
                                    <?php $end_ebook_logo = get_sub_field('end_ebook_logo'); ?>
                                    <div class="ebook-left-content">
                                        <img src="<?php echo $end_ebook_logo['url']; ?>" alt="" class="finance-ebook-logo">

                                        <h2><?php echo get_sub_field('end_ebook_title') ?></h2>
                                    </div>
                                    <div class="ebook-para">
                                        <p class="ebook-paragraph"><?php echo get_sub_field('end_ebook_content') ?></p>
                                    </div>
                                    <div class="ebook-left-logo-sec">

                                        <button class="finance-left-heading-button"><a class="ebook-button-style"
                                                href="<?php echo get_sub_field('end_ebook_button_url'); ?>"><?php echo get_sub_field('end_ebook_button_text'); ?></a></button>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: endif; ?>
        </div>
    </div>

</section>