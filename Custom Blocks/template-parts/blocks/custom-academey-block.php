<?php

/**
 * Custom Academey Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-academey-block' . $block['id'];

// Load values and assign defaults.
$academey_title = get_field('academey_title');
$academey_content = get_field('academey_content');
$academey_button_text = get_field('academey_button_text');
$academey_button_link = get_field('academey_button_link');

?>

<section class="academey-block">
    <h3><?php echo $academey_title ;?></h3>
    <p><?php echo $academey_content ;?></p>
    <button><a href="<?php echo $academey_button_link ;?>" class="academey-link"><?php echo $academey_button_text ;?></a>
        </button>
</section>