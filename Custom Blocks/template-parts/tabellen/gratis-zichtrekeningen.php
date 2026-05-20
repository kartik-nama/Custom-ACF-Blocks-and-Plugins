<?php
$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::BANK_FREE_SIGHT);
include( '_result-count.php' );
?>

<div class="bank-tabel-header uk-block uk-block-primary">
    <!-- <div class="uk-grid"> -->
    <!-- <div class="uk-width-1-1"> -->
    <?php _e('Type zichtrekening', 'bank'); ?>
    <!-- </div> -->
    <!-- </div> -->
</div>

<ul class="bank-tabel-list uk-list">
    <?php
        $mapping = [
            'hello bank!' => 'hellobank-zr',
            'axa' => 'axa-zr',
            'kbc' => 'kbc-zr',
            'keytrade bank' => 'keytrade-zr',
            'beobank' => 'beobank-zr'
        ];
    ?>
    <?php // Foreach bank ?>
    <?php foreach ($posts as $i => $bank_id) { ?>

        <?php // Get bank post meta ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
        <?php $bank_gratiszichtrekeningen = get_field('bank-gratis-zichtrekeningen', $bank_id); ?>
        <?php $bank_gratiszichtrekeningen = is_array($bank_gratiszichtrekeningen) ? $bank_gratiszichtrekeningen : array(); ?>
        <?php $bank_gratiszichtrekeningen_url = get_post_meta($bank_id, 'bank-gratis-zichtrekeningen-url', true); ?>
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

                        <?php // List ?>
                        <?php foreach ($bank_gratiszichtrekeningen as $gratiszichtrekeningen) { ?>
                            <i class="uk-icon-arrow-right uk-text-primary"></i>
                            <span class="uk-text-muted"><?php echo $gratiszichtrekeningen['waarde']; ?></span><br>
                        <?php } ?>

                        <?php // URL ?>
                        <?php if ($bank_gratiszichtrekeningen_url) { ?>
                            <a class="bank-dikke-link uk-text-large" href="<?php echo esc_attr($bank_gratiszichtrekeningen_url); ?>" target="_blank" rel="noopener noreferrer"
                            onclick="javascript:handleOutboundLinkClicks('<?=$mapping[strtolower($bank_titel)]?>');"><?php _e('OPEN NU ONLINE', 'bank'); ?></a>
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
