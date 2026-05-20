<?php

/**
 * Custom Bank pros cons Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-pros-cons-block ' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$pros = get_field('pros_text');
$cons = get_field('cons_text');

$text_color = get_field('text_color')?: [];

$padding_margin = get_field('padding_margin');

$padding  = $padding_margin['padding_margin'];
$style1 = "padding: ".$padding['padding']['up']." ".$padding['padding']['right'] ." ".$padding['padding']['down']." ".$padding['padding']['left'].";";
$style= "margin: ".$padding['margin_group']['up']." ".$padding['margin_group']['right'] ." ".$padding['margin_group']['down']." ".$padding['margin_group']['left'].";";

$text_color = get_field('text_color') ?: '#fff';

$background_option = get_field('background');



?>
<section class="product-pros-cons bank-product-pros-cons">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mt-5 col-xl-6 ">
                <div class="p-5 pros-cons-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="pros-cons-title mb-0">Pluspunten</h3>
                        <svg width="88" height="88" viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="44" cy="44" r="44" fill="white" />
                            <path d="M62.1429 44.2812C62.1429 45.836 60.8634 47.0946 59.2857 47.0946H46.4286V59.7509C46.4286 61.3057 45.1491 62.5625 43.5714 62.5625C41.9937 62.5625 40.7143 61.3057 40.7143 59.7509V47.0946H27.8571C26.2795 47.0946 25 45.836 25 44.2812C25 42.7265 26.2795 41.4696 27.8571 41.4696H40.7143V28.8134C40.7143 27.2586 41.9937 26 43.5714 26C45.1491 26 46.4286 27.2586 46.4286 28.8134V41.4696H59.2857C60.8661 41.4687 62.1429 42.7256 62.1429 44.2812Z" fill="#0F8A56" />
                        </svg>
                    </div>
                    <ul class="menu">
                        <?php
                        foreach ($pros as $key => $value) {
                        ?>
                            <li><svg width="16" height="19" viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.4284 9.5C15.4284 10.1219 14.9166 10.6254 14.2856 10.6254H9.14272V15.6879C9.14272 16.3098 8.63093 16.8125 7.99986 16.8125C7.36879 16.8125 6.857 16.3098 6.857 15.6879V10.6254H1.71415C1.08307 10.6254 0.571289 10.1219 0.571289 9.5C0.571289 8.87809 1.08307 8.37535 1.71415 8.37535H6.857V3.31285C6.857 2.69094 7.36879 2.1875 7.99986 2.1875C8.63093 2.1875 9.14272 2.69094 9.14272 3.31285V8.37535H14.2856C14.9177 8.375 15.4284 8.87773 15.4284 9.5Z" fill="#0F8A56" />
                                </svg>
                              <span><?= $value['text'] ?></span>  
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 mt-5 col-xl-6">
                <div class="p-5 pros-cons-item">
                <div class="d-flex justify-content-between align-items-center">
                        <h3 class="pros-cons-title mb-0">Minpunten</h3>
                        <svg width="88" height="88" viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="44" cy="44" r="44" fill="white" />
                            <path d="M59.7144 50.3135C61.2921 50.3135 62.5716 49.0549 62.5716 47.5001C62.5716 45.9444 61.2948 44.6876 59.7144 44.6885H46.8573H41.143H28.2859C26.7082 44.6885 25.4287 45.9453 25.4287 47.5001C25.4287 49.0549 26.7082 50.3135 28.2859 50.3135H41.143H46.8573H59.7144Z" fill="#DE0000" />
                        </svg>
                    </div>
                    <ul class="menu">
                        <?php
                        foreach ($cons as $key => $value) {
                        ?>
                            <li><svg width="16" height="2" viewBox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.7692 2C15.4488 2 16 1.5525 16 0.999686C16 0.446562 15.45 -0.000312336 14.7692 0H9.23077H6.76923H1.23077C0.551154 0 0 0.446874 0 0.999686C0 1.5525 0.551154 2 1.23077 2H6.76923H9.23077H14.7692Z" fill="#DE0000" />
                                </svg>
                                <span><?= $value['text'] ?></span>      
                            </li>
                        <?php
                        }
                        ?>

                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>