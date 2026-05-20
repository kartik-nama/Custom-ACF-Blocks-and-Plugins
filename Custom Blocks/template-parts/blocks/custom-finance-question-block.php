<?php 

/**
 * Custom Finance Quesion Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

 $id = 'custom-finance-question-block' . $block['id'];

 // Load values and assign defaults.
 $finance_question_left_heading = get_field('finance_question_left_heading');
 $finance_question_left_content = get_field('finance_question_left_content');
 $finance_right_question_heading = get_field('finance_right_question_heading');
 $finance_right_question_content = get_field('finance_right_question_content');
 
?>

<section class="container finance-question-section">

    <div class="row finance-content-question">
        <div class="col finance-content-section">
            <h2><?php echo $finance_question_left_heading;  ?></h2>
            <p><?php echo $finance_question_left_content; ?></p>
        </div>
        <div class="col finance-question-sec">
            <h3><?php echo $finance_right_question_heading; ?></h3>
            <p><?php echo $finance_right_question_content; ?></p>
        </div>
    </div>

</section>