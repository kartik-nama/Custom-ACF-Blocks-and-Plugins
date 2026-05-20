<?php

/**
 * Custom Bank Logo Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-bank-logo-block' . $block['id'];

// Load values and assign defaults.
$logo_heading = get_field('logo_heading');

?>

<section class="section section-logos aion-bank-second-section">
    <div class="container">
        <h3 class="section-title aion-bank-second-section-heading"><?php echo $logo_heading; ?></h3>
        <?php if (have_rows('bank_logo')): ?>
            <div class="logos-items">
                <?php while (have_rows('bank_logo')):
                    the_row();
                    $logos_bank = get_sub_field('logos_bank');
                    ?>
                    <div class="item aion-bank-second-section-item">
                        <img decoding="async" src="<?php echo $logos_bank['url']; ?>" alt="">
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else:
        endif; ?>
    </div>
</section>