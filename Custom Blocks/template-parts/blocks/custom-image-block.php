<?php

/**
 * Custom Image Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'custom-image-block' . $block['id'];

// Load values and assign defaults.
$image = get_field('image');
$width = acf_clone('width') ?: 'container';

$action = (isset($_GET['_fs_blog_admin'])?'edit':'');
$action = (isset($_POST['action'])?:'test');
?>

<div class="custom-image-block" id="<?php echo esc_attr($id); ?>" class="custom-image-block" <?php echo ($action=='edit'?'style="min-height:200px"':'style=""') ?>>
    <?php if($width): ?><div class="<?php echo $width; ?>"><?php endif; ?>
        <div class="content-wrapper">
            <div class="<?php echo acf_br('border'); ?>">
            <?php print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); ?>
        </div>
    </div>
    <?php if($width): ?></div><?php endif; ?>
    <?php include(__DIR__ . '/css_rendering/style_rendering.php'); ?>
</div>