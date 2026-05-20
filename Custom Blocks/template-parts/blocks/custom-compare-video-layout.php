<?php

/**
 * Custom Info Items Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-info-items-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');

 //echo print_r(get_fields(2,'comparing_title_secondary'));
// echo json_encode(get_fields());

 
?>

<div class="section-wrap">
    <section class="section section-compare">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-media" style="background-image: url(<?php echo get_field('comparing_image')['image']['url']; ?>)">
                    <?php print_html('<h2 class="section-title">%s</h2>', get_field('comparing_title_main')['heading']); ?>
                </div>
                <div class="col-md-6 col-content">
                    <?php echo get_field('comparing_title_secondary')['content']; ?>
                    <?php print_html('<div class="section-description">%s</div>', get_field('comparing_text')['content']); ?>
                    <?php
                    $button = get_field('comparing_link')['simple_button']['button_url'];
                    if($button) {
                        $button_target = $button['target'] ? $button['target'] : '_self';
                        print_html('<div class="link-holder"><a href="%1$s" target="%3$s" class="btn btn-secondary">%2$s</a></div>', [$button['url'], $button['title'] ,$button_target]);
                    } ?>
                </div>
            </div>
        </div>
    </section>

    <?php if( have_rows('video_content_list') ): ?>
        <section class="section section-video">
            <div class="container">
                <div class="video-block">
                    <div class="content">
                            <?php print_html('<div class="section-title">%s</div>', get_field('video_content_title')['text']); ?>
                            <div class="list-items">
                                <?php $i = 1?>
                                <?php while( have_rows('video_content_list') ): the_row();
                                    $main_title = get_sub_field('main_title'); 
                                    $subtitle = get_sub_field('subtitle'); 
                                    ?>
                                    
                                    <div class="item">
                                        <span class="main-title"><i><?php echo $i; ?>.</i><?php echo $main_title ?></span>
                                        <?php print_html('<span class="subtitle">%s</span>', $subtitle); ?>
                                    </div>
                                    <?php $i++ ?>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                    <div class="media">
                            <?php print_html('<h3 class="section-title">
                                %s
                                <button class="video-btn" data-bs-toggle="modal" data-bs-target="#modal-video">
                                    <span class="hidden">play video button</span>
                                    <svg width="62" height="62" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M40 19.5037C40 8.72946 31.0484 0 20 0C8.95161 0 0 8.72946 0 19.5037C0 30.2779 8.95161 39.0073 20 39.0073C31.0484 39.0073 40 30.2779 40 19.5037ZM3.87097 19.5037C3.87097 10.8135 11.0887 3.7749 20 3.7749C28.9113 3.7749 36.129 10.8135 36.129 19.5037C36.129 28.1938 28.9113 35.2324 20 35.2324C11.0887 35.2324 3.87097 28.1938 3.87097 19.5037Z" fill="white"/>
                                        <path d="M16.2313 11.8875L27.2313 18.4073C28.2563 18.9678 28.2563 20.4119 27.2313 20.9664L16.2313 27.1206C15.2375 27.6568 14 26.9622 14 25.841V13.1671C14 12.0398 15.2438 11.3513 16.2313 11.8875Z" fill="white"/>
                                    </svg>
                                </button>
                                </h3>', get_field('video_media_title')); ?>
                        <div class="bg" style="background-image: url(<?php echo get_field('video_media_poster')['image']['url'] ?>)"></div>

                    </div>
                </div>
        </section>
    <?php endif; ?>
</div>
<?php
    $full_url = get_field('moda_video_src');
?>

<?php if( $full_url ): ?>
    <div class="modal fade modal-video" id="modal-video" tabindex="-1" role="dialog" aria-labelledby="modal-video" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.7 0.3C13.3 -0.1 12.7 -0.1 12.3 0.3L7 5.6L1.7 0.3C1.3 -0.1 0.7 -0.1 0.3 0.3C-0.1 0.7 -0.1 1.3 0.3 1.7L5.6 7L0.3 12.3C-0.1 12.7 -0.1 13.3 0.3 13.7C0.5 13.9 0.7 14 1 14C1.3 14 1.5 13.9 1.7 13.7L7 8.4L12.3 13.7C12.5 13.9 12.8 14 13 14C13.2 14 13.5 13.9 13.7 13.7C14.1 13.3 14.1 12.7 13.7 12.3L8.4 7L13.7 1.7C14.1 1.3 14.1 0.7 13.7 0.3Z" fill="#141F2F" />
                        </svg>
                    </span>
                </button>

                <div class="modal-body">
                    <div class="video-block">
                        <div class="video"><?php echo $full_url ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>