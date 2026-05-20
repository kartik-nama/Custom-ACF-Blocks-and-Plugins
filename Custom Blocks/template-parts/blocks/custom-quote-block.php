<?php

/**
 * Custom Quote Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'custom-quote-block' . $block['id'];

// Load values and assign defaults.
$text        = get_field('text');
$image       = get_field('image');
$name        = get_field('name');
$position    = get_field('position');
$width       = acf_clone('width') ?: 'container';
$action = (isset($_GET['_fs_blog_admin'])?'edit':'');

?>

<div id="<?php echo esc_attr($id); ?>" class="custom-quote-block" <?php echo ($action=='edit'?'style="min-height:200px"':'style=""') ?>>
    <?php if($width): ?><div class="<?php echo $width; ?>"><?php endif; ?>
        <div class="content-wrapper">
            <div class="post-blockquote-block">
                <div class="post-blockquote">
                    <div class="text">
                        <?php echo $text; ?>
                    </div>
                    <div class="info">
                        <?php print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); ?>
                        <div class="holder">
                            <?php print_html('<span class="name">%s</span>', $name); ?>
                            <?php print_html('<span class="position">%s</h3>', $position); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php if($width): ?></div><?php endif; ?>
</div>