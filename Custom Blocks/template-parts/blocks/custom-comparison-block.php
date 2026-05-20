<?php

/**
 * Custom Comparison Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-comparison-block' . $block['id'];

// Load values and assign defaults.
?>

<section class="comparison-beleggen">
    <div class="comparison-container">
        <h1><?php  echo get_field('comparison_heading');?></h1>
        <?php if (have_rows('comparison_block')):
            while (have_rows('comparison_block')):
                the_row();
                ?>

                <div class="comparison-block">
                    <a href="<?php echo get_sub_field('comparison_links'); ?>" class="comparison-link">
                        <h6><?php echo get_sub_field('comparison_text'); ?></h6>
                        <div class="arrow-right-comparison"></div>
                    </a>
                    <p><?php echo get_sub_field('comparison_content'); ?></p>
                </div>
            <?php endwhile;
        else:endif;?>
    </div>
</section>