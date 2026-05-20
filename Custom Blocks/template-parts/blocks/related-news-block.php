<?php

/**
 * Custom Related News Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */
 
$id = 'related-news-block' . $block['id'];

// Load values and assign defaults.
global $post;
$posts = get_field('posts');
$width = acf_clone('width') ?: 'container';
?>

<?php 
if( $posts ): ?>
   
    <div  id="<?php echo esc_attr($id); ?>" class="block-related-news">
        <?php if($width): ?><div class="<?php echo $width; ?>"><?php endif; ?>
            <div class="content-wrapper">
                <h3 class="h2 section-title"><?php echo esc_html('Related news','Bankshopper'); ?></h3>
                <div class="row">
                    <?php $i = 1; ?>
                    <?php foreach( $posts as $post): setup_postdata($post); ?>
                        <?php if($i == 1) : ?>
                            <div class="col-md-6">
                                <?php echo get_template_part('template-parts/card-post'); ?>
                            </div>
                        <?php endif; ?>
                        <?php $i++; ?>
                    <?php endforeach; ?>

                    <div class="col-md-6">
                        <?php $k = 1; ?>
                        <?php foreach( $posts as $post): setup_postdata($post); ?>
                            <?php if($k !== 1) : ?>                              
                                <?php echo get_template_part('template-parts/card-post-tertiary'); ?>
                            <?php endif; ?>
                            <?php $k++; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php if($width): ?></div><?php endif; ?>
    </div>
    
    <?php wp_reset_postdata(); ?>
<?php endif; ?>
