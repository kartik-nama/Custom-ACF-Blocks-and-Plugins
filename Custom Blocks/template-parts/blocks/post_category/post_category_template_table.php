<?php

/**
 * Custom  Post template filter table .
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-post_read-block' . $block['id'];
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
$width = acf_clone('width') ?: 'container';
$tabel = get_field('bank-tabel');
$defalut = get_field('bank-default-bedragmaand');

?>

<?php
 echo do_shortcode('[category_table_shortcode table="'.($tabel).'" post_id="'.get_the_ID().'" defalut="'.$defalut.'"]');
