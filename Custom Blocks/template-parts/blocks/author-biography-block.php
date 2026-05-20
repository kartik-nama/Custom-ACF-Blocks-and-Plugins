<?php

/**
 * Custom Author Biography Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'author-biography-block' . $block['id'];

// Load values and assign defaults.
$text          = get_field('text');
$name          = get_field('name');
$position      = get_field('position');
$image         = get_field('image');
$width         = acf_clone('width') ?: 'container';
$buttons       = get_field('button')?:[];
?>

<div id="<?php echo esc_attr($id); ?>" class="block-author-biography">
    <?php if($width): ?><div class="<?php echo $width; ?>"><?php endif; ?>
        <div class="content-wrapper">
            <div class="post-blockquote">
                <?php print_html('<div class="image-block"><img src="%1$s" alt="%2$s"></div>', [$image['url'], $image['alt']]); ?>
                <?php print_html('<span class="name">%s</span>', $name); ?>
                <?php print_html('<span class="position">%s</span>', $position); ?>

                <?php if ($buttons['button_style']=='Social Icon'): ?>
                <div class="social-link">
                    <ul class="d-flex flex-row bd-highlight p-0 justify-content-center social-link-list">
                        <?php
                        if( count($buttons['Social_button'])>0):
                            foreach($buttons['Social_button'] as $key => $button):                            
                            $button_url = $button['social_url'];
                            $button_target = $button['target_attribute'] ;
                            $social_image= $button['social_icon'];
                            ?>
                            <li> <a href="<?php echo $button_url ?>" target="<?php echo $button_target?>"
                                    rel='<?php echo $button['relationship'];?>'>
                                    <?php print_html('<img src="%1$s" alt="%2$s">', [$social_image['url'], $social_image['alt']]); ?>
                                </a>
                            </li>
                            <?php
                            endforeach;         
                        endif; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="text">
                    <?php echo $text; ?>
                </div>
            </div>
        </div>
    <?php if($width): ?></div><?php endif; ?>
</div>