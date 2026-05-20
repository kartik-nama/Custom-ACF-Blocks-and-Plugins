<?php
$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::BANK_LEGACY_FILE);
include( '_result-count.php' );
?>

<div class="bank-tabel-header uk-block uk-block-primary">
    <!-- <div class="uk-grid"> -->
    <!-- <div class="uk-width-1-1"> -->
    <?php _e('Naam van de bank', 'bank'); ?>
    <!-- </div> -->
    <!-- </div> -->
</div>

<ul class="bank-tabel-list uk-list">

    <?php // Foreach bank ?>
    <?php foreach ($posts as $i => $bank_id) { ?>

        <?php // Get bank post meta ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
        <?php $bank_nalatenschapsdossier = get_field('bank-nalatenschapsdossier', $bank_id); ?>
        <?php $bank_nalatenschapsdossier = is_array($bank_nalatenschapsdossier) ? $bank_nalatenschapsdossier : array(); ?>
        <?php $manualSortOrder = bs_get_manual_sort_order($bank_id, $manualSortedPosts) ?>

        <li class="bank-tabel-list-item"<?php echo $manualSortOrder ?>>
            <div class="uk-grid uk-grid-small">

                <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                    <?php if ($bank_logo) { ?>
                        <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                    <?php } ?>
                </div>

                <div class="uk-width-medium-3-10">
                    <div>
                        <?php echo $bank_titel; ?>
                    </div>
                </div>

                <div class="uk-width-medium-6-10">
                    <div>
                        <?php foreach ($bank_nalatenschapsdossier as $nalatenschapsdossier) { ?>
                            <i class="uk-icon-arrow-right uk-text-primary"></i>
                            <span class="uk-text-muted"><?php echo $nalatenschapsdossier['waarde']; ?></span><br>
                        <?php } ?>
                    </div>
                </div>

            </div>
        </li>

    <?php } // Foreach bank ?>

</ul>

<script>
jQuery(function() {
    window.list = new List('listjs', {
        listClass: 'uk-list',
        valueNames: [
            {name: 'bank', attr: 'data-content'}
        ]
    });
    
    <?php bs_list_sort('list', 'bank', 'asc'); ?>
});
</script>
