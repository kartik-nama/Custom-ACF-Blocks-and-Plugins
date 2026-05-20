<?php

/**
 * Custom Content Block Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-accordion-block' . $block['id'];

// Load values and assign defaults.
$content = get_field('content');
$tags    = get_field('select_tag') ?: 'h1';
$section = (get_field('section_width') ? 'container-fluid' : 'container');
$width = acf_clone('width') ?: 'container';
global $wp;
$visible = true;

if (get_post_type(get_the_ID()) == 'banks' || isset($wp->query_vars['bank_slug'])) {

    $permalink = home_url($wp->request);
    // Parse the permalink URL
    $parsed_url = parse_url($permalink);
    $path_segments = explode('/', trim($parsed_url['path'], '/'));
    $bank_slug = $path_segments[1];
    $bank = get_page_by_path($bank_slug, OBJECT, 'banks');

    $visible_option = get_field('select_template_type');

    if (in_array('banken', $path_segments) && $visible_option == "banken") {
        $visible = true;
    } else if (in_array('banken', $path_segments) && $visible_option != "banken") {
        $visible = false;
    } else if (!in_array('banken', $path_segments) && $visible_option != "banken") {
        $visible = false;
    }
    if (!in_array('banken', $path_segments) && $visible_option == 'product_cat') {
        $visible = true;
    }
    if (!in_array('banken', $path_segments) && $visible_option == 'banken') {
        $visible = false;
    }
}


if (isset($_POST['context']) || isset($_GET['action'])) {
    $visible = true;
}
$padding = get_field('padding_margin');
$padding = $padding['padding_margin'];
$style = "padding: " . $padding['padding']['up'] . " " . $padding['padding']['right'] . " " . $padding['padding']['down'] . " " . $padding['padding']['left'] . ";";
$style1 = "margin: " . $padding['margin_group']['up'] . " " . $padding['margin_group']['right'] . " " . $padding['margin_group']['down'] . " " . $padding['margin_group']['left'] . ";";
// die(json_encode($padding['padding_margin']));
?>
<?php if ($visible) : ?>
    <div class="<?= ($width ? $width : '') ?> ">
        <div id="accordion" class="accordion faq-accordion <?php echo esc_attr($id); ?> custom-content-block content_<?php echo esc_attr($id); ?>" <?php echo ($action == 'edit' ? 'style="min-height:200px"' : 'style="' . $style1 . '"') ?>>
            <?php while (have_rows('faq_items')) : the_row(); ?>
                <div class="accordion-item <?php echo get_row_index() == 1 ? 'active-acc' : '' ?>">
                    <div class="accordion-header <?php echo get_row_index() == 1 ? 'active' : '' ?>">
                        <button type="button" class="accordion-button h4 <?php echo get_row_index() != 1 ? 'collapsed' : '' ?>" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo get_row_index(); ?>" aria-expanded="false" aria-controls="collapse-<?php echo get_row_index(); ?>">
                            <?php print_html('%1$s', get_sub_field('title')); ?>
                        </button>
                    </div>
                    <div id="collapse-<?php echo get_row_index(); ?>" class="accordion-collapse collapse <?php echo get_row_index() == 1 ? 'show' : '' ?>" aria-labelledby="heading-<?php echo get_row_index(); ?>" data-bs-parent="#accordion">
                        <div class="accordion-body">
                            <?php print_html('%1$s', get_sub_field('text')); ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php endif; ?>