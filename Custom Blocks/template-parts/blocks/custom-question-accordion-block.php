<?php

/**
 * Custom Question Accordion Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-question-accordion-block' . $block['id'];
$count = 0;
// Load values and assign defaults.

?>
<section class="container-fluid ques-accordion">
    <div class="container question-accordion">
        <div class="row question-accordion-heading">
            <h1><?php the_field('question_accordion_heading'); ?></h1>
        </div>
        <div class="container-fluid question-accordion-container">
            <div class="accordion accordion-flush accordion-question-element" id="accordionFlushExample">
                <?php if (have_rows('question_accordion')): ?>
                    <?php while (have_rows('question_accordion')):
                        the_row(); ?>
                        <div class="accordion-item ">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed question-accordion-head" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseOne<?=$id?><?=$count?>" aria-expanded="false" aria-controls="flush-collapseOne<?=$id?><?=$count?>" id="question-accordion-head<?=$id?><?=$count?>">
                                    <?php echo get_sub_field('question_accordion_text'); ?>
                                </button>
                            </h2>
                            <div id="flush-collapseOne<?=$id?><?=$count?>" class="accordion-collapse collapse"
                                data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body broker-accordion-content question-accordion-contents" id="question-accordion-content<?=$id?><?=$count?>"><?php echo get_sub_field('question_accordion_content'); ?>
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