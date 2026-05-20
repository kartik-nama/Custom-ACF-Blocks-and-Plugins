<?php

/**
 * Custom Product Category Parent Banner Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */



$id = 'custom-parent-category-banner-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';

 if( have_rows('links_block_links' ) ): ?>
        <section class="categories-links-block">
            <div class="container">
                <?php print_html('<h2 class="h3 section-title">%s</h4>', get_field('links_block_title' )['heading']); ?>
                <?php while( have_rows('links_block_links' ) ): the_row();
                    $text = get_sub_field('text');
                    ?>
                    <div class="item">
                        <?php
                        $button = get_sub_field('link');
                        if($button) {
                            $button_target = $button['target'] ? $button['target'] : '_self';
                            print_html('<a href="%1$s" target="%3$s" class="link btn-chevron primary-light">%2$s</a>', [$button['url'], $button['title'] ,$button_target]);
                        } ?>
                        <?php print_html('<div class="text">%s</div>', $text); ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>