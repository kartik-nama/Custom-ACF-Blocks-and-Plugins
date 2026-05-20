<?php

/**
 * Custom Reverse Accordion Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-reverse-accordion-block' . $block['id'];
$count = 0;
// Load values and assign defaults.
$reverse_accordion_heading = get_field('reverse_accordion_heading');

?>

<section class="reverse-accordion">

    <div class="container aion-bank-fourth-section-bottom-left voor-acordion accordion-reverse-block">
        <div class="aion-bank-fourth-section-bottom-left-top reverse-accordion-top">
            <h4 class="aion-bank-fourth-section-bottom-left-top-h4">
                <?php echo $reverse_accordion_heading; ?>
            </h4>
            <div class="accordion aion-bank-fourth-section-bottom-left-accordion reverse-accordion-block"
                id="accordionExample">
                <?php if (have_rows('reverse_accordion')):
                    while (have_rows('reverse_accordion')):
                        the_row();
                        ?>
                        <div class="accordion-item aion-bank-accordian-item reverse-accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed aion-bank-accordian-head reverse-accordion-head"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne<?=$id?><?=$count?>" aria-expanded="false"
                                    aria-controls="collapseOne<?=$id?><?=$count?>">
                                    <?php echo get_sub_field('reverse_accordion_head');?>
                                </button>
                            </h2>
                            <div id="collapseOne<?=$id?><?=$count?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body aion-bank-accordian-body">
                                   <?php echo get_sub_field('reverse_accordion_content') ;?>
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

</section>