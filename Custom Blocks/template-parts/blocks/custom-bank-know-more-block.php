<?php

/**
 * Custom bank Know More Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-know-more-block' . $block['id'];
$count =0;

// Load values and assign defaults.
$know_more_heading = get_field('know_more_heading');
$know_more_sub_heading = get_field('know_more_sub_heading');
$loan_section = get_field('loan_section');
$help_you = get_field('help_you');

?>

<section class="section aion-bank-fourth-section">
    <div class="container-fluid aion-bank-fourth-section-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="row aion-bank-fourth-section-top">
                    <h4 class="aion-bank-fourth-section-h4"><?php echo $know_more_heading; ?></h4>
                    <h2 class="aion-bank-fourth-section-h2"><?php echo $know_more_sub_heading; ?></h2>
                </div>
                <div class="row aion-bank-fourth-section-bottom">
                    <div class="col-md-5 aion-bank-fourth-section-bottom-left">
                        <div class="row aion-bank-fourth-section-bottom-left-top">
                            <h4 class="aion-bank-fourth-section-bottom-left-top-h4"><?php echo $loan_section; ?></h4>
                            <div class="accordion aion-bank-fourth-section-bottom-left-accordion" id="accordionExample">
                                <?php if (have_rows('mortgage_loan')): ?>
                                    <div class="accordion-item aion-bank-accordian-item">
                                        <?php while (have_rows('mortgage_loan')):
                                            the_row(); ?>
                                            <?php $mortgage_heading = get_sub_field('mortgage_heading');
                                            $mortgage_content = get_sub_field('mortgage_content');
                                            ?>
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed aion-bank-accordian-head"
                                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne<?=$id?><?=$count?>"
                                                    aria-expanded="false" aria-controls="collapseOne<?=$id?><?=$count?>">
                                                    <?php echo $mortgage_heading; ?>
                                                </button>
                                            </h2>
                                            <div id="collapseOne<?=$id?><?=$count?>" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body aion-bank-accordian-body">
                                                    <?php echo $mortgage_content; ?>
                                                </div>
                                            </div>
                                            <?php 
                                            $count++;
                                            ?>
                                        <?php endwhile; ?>
                                    </div>


                                <?php else: endif; ?>
                            </div>
                        </div>
                        <div class="row aion-bank-fourth-section-bottom-left-bottom">
                            <h4 class="aion-bank-fourth-section-bottom-left-bottom-h4">
                                <?php echo $help_you; ?>
                            </h4>
                            <?php if (have_rows('application_procedure')): ?>
                                <?php while (have_rows('application_procedure')):
                                    the_row(); ?>
                                    <?php
                                    $procedure_icon = get_sub_field('procedure_icon');
                                    $procedure_heading = get_sub_field('procedure_heading');
                                    ?>
                                    <div class="aion-bank-fourth-section-list">

                                        <div class="aion-bank-fourth-section-list-image-box">
                                            <img class="aion-bank-fourth-section-list-image"
                                                src="<?php echo $procedure_icon['url']; ?>" alt="">
                                        </div>
                                        <h6 class="aion-bank-fourth-section-list-h6">
                                            <?php echo $procedure_heading; ?>
                                        </h6>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: endif; ?>
                        </div>
                    </div>
                    <div class="col-md-7 aion-bank-fourth-section-bottom-right">
                        <?php if (have_rows('know_more_right')): ?>
                            <div class="row aion-bank-fourth-section-bottom-right-top">
                                <?php while (have_rows('know_more_right')):
                                    the_row(); ?>
                                    <?php $know_more_right_heading = get_sub_field('know_more_right_heading');
                                    $know_more_right_sub_heading = get_sub_field('know_more_right_sub_heading');
                                    $know_more_right_content = get_sub_field('know_more_right_content');
                                    ?>
                                    <h2 class="aion-bank-fourth-section-bottom-right-top-h2">
                                        <?php echo $know_more_right_heading; ?>
                                    </h2>
                                    <h5 class="aion-bank-fourth-section-bottom-right-h5">
                                        <?php echo $know_more_right_sub_heading; ?>
                                    </h5>
                                    <h6 class="aion-bank-fourth-section-bottom-right-h6">
                                        <?php echo $know_more_right_content; ?>
                                    </h6>
                                <?php endwhile; ?>
                            </div>
                        <?php else: endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>