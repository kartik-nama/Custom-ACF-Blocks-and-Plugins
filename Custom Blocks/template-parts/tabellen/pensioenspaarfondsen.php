<?php
$uitgelicht = false;

$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::ACCOUNT_SAVINGS_PENSION_FUND);
include( '_result-count.php' );
?>

<div class="bank-tabel-header uk-block uk-block-primary">
    <div class="uk-grid uk-grid-small">
        <div class="uk-width-medium-1-10"><!-- 2/20 -->
            <?php _e('Bank', 'bank'); ?>
        </div>
        <div class="uk-width-medium-1-5"><!-- 4/20 -->
            <?php _e('Naam van de rekening', 'bank'); ?>
        </div>
        <div class="uk-width-medium-3-20"><!-- 3/20 -->
            <?php _e('Aankoopkosten', 'bank'); ?>
        </div>
        <div class="uk-width-medium-3-20"><!-- 3/20 -->
            <?php _e('Rend. % 3j.', 'bank'); ?>
        </div>
        <div class="uk-width-medium-3-20"><!-- 3/20 -->
            <?php _e('Rend. % 5j.', 'bank'); ?>
        </div>
        <div class="uk-width-medium-1-5"><!-- 4/20 -->
            <?php _e('Rend. % 10j.', 'bank'); ?>
        </div>
    </div>
</div>

<ul class="bank-tabel-list uk-list">

    <?php // Foreach bank ?>
    <?php foreach ($posts as $i => $post_id) { ?>

        <?php // Get bank post meta ?>
        <?php $bank_id = get_post_meta($post_id, 'bank-rekening-bank', true); ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>

        <?php $rekening_titel = get_post_field('post_title', $post_id); ?>
        <?php $rekening_aankoopkosten = get_post_meta($post_id, 'bank-rekening-aankoopkosten', true); ?>
        <?php $rekening_rend3j = get_post_meta($post_id, 'bank-rekening-rend3j', true); ?>
        <?php $rekening_rend5j = get_post_meta($post_id, 'bank-rekening-rend5j', true); ?>
        <?php $rekening_rend10j = get_post_meta($post_id, 'bank-rekening-rend10j', true); ?>
        <?php $rekening_isin = get_post_meta($post_id, 'bank-rekening-isin', true); ?>
        <?php $rekening_url = get_post_meta($post_id, 'bank-rekening-url', true); ?>
        <?php $rekening_info_url = get_post_meta($post_id, 'bank-rekening-info-url', true); ?>
        <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>


        <li class="bank-tabel-list-item"<?php echo $manualSortOrder ?>>
            <div class="uk-grid uk-grid-small">

                <div class="uk-width-medium-1-10">
                    <?php if ($bank_logo) { ?>
                        <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>" class="container-logo">
                    <?php } ?>
                </div>

                <div class="uk-width-medium-1-5 bank-tabel-list-item-title">

                    <div class="uk-grid">
                        <div class="uk-width-1-2 uk-width-medium-1-1">
                            <?php if ($rekening_url) { ?>
                                <a href="<?php echo esc_attr($rekening_url); ?>" target="_blank" rel="noopener noreferrer">
                                    <?php echo $rekening_titel; ?>
                                </a>
                            <?php } else { ?>
                                <?php echo $rekening_titel; ?>
                            <?php } ?>
                        </div>
                        <div class="uk-width-1-2 uk-visible-small">
                            <?php if ($rekening_url) { ?>
                                <a class="uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer" href="<?php echo esc_attr($rekening_url); ?>">
                                    <?php _e('Gratis offerte', 'bank'); ?>
                                    <i class="uk-icon-chevron-right"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>

                </div>

                <div class="aankoopkosten uk-width-medium-3-20" data-content="<?php echo esc_attr($rekening_aankoopkosten); ?>">
                    <div>
                        <?php echo $rekening_aankoopkosten; ?>%
                        <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Aankoopkosten', 'bank'); ?></div>
                    </div>
                </div>
                <div class="rend3j uk-width-medium-3-20" data-content="<?php echo esc_attr($rekening_rend3j); ?>">
                    <div>
                        <?php echo $rekening_rend3j; ?>%
                        <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Rend. % 3j.', 'bank'); ?></div>
                    </div>
                </div>
                <div class="rend5j uk-width-medium-3-20" data-content="<?php echo esc_attr($rekening_rend5j); ?>">
                    <div>
                        <?php echo $rekening_rend5j; ?>%
                        <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Rend. % 5j.', 'bank'); ?></div>
                    </div>
                </div>
                <div class="rend10j uk-width-medium-1-10" data-content="<?php echo esc_attr($rekening_rend10j); ?>">
                    <div>
                        <?php echo $rekening_rend10j; ?>%
                        <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Rend. % 10j.', 'bank'); ?></div>
                    </div>
                </div>

                <div class="uk-width-medium-3-20 uk-text-center">
                    <div>

                        <?php // Button ?>
                        <?php if ($rekening_url) { ?>
                            <a class="uk-hidden-small uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer" href="<?php echo esc_attr($rekening_url); ?>">
                                <?php _e('Gratis offerte', 'bank'); ?>
                                <i class="uk-icon-chevron-right"></i>
                            </a>
                        <?php } ?>

                        <?php // Toon details toggle ?>
                        <?php $class = $uitgelicht ? 'bank-meer-info-uitgelicht-' . $i : 'bank-meer-info-' . $i; ?>
                        <a href="#" data-uk-toggle="{ target: '.<?php echo $class; ?>' }" class="<?php echo $class; ?>">
                            <i class="uk-icon-chevron-circle-down"></i>
                            <?php _e('Toon details', 'bank'); ?>
                        </a>
                        <a href="#" data-uk-toggle="{ target: '.<?php echo $class; ?>' }" class="<?php echo $class; ?> uk-hidden">
                            <i class="uk-icon-chevron-circle-up"></i>
                            <?php _e('Verberg details', 'bank'); ?>
                        </a>

                    </div>
                </div>

                <?php // Meer info block ?>
                <div class="bank-tabel-item-meerinfo-block uk-width-1-1 <?php echo $class; ?> uk-hidden">
                    <table class="table table-responsive css-fix-4">
                                <tr>
                                    <th><?php _e('Isin code', 'bank'); ?></th>
                                    <td><?php echo $rekening_isin; ?></td>
                                </tr>
                                <tr>
                                    <th><?php _e('Financiële infofiche', 'bank'); ?></th>
                                    <td><?php echo $rekening_info_url ? '<a href="' . esc_attr($rekening_info_url) . '" target="_blank" rel="noopener noreferrer">' . __('Financiële infofiche', 'bank') . '</a>' : '-'; ?></td>
                                </tr>
                            </table>    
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
            {name: 'aankoopkosten', attr: 'data-content'},
            {name: 'rend3j', attr: 'data-content'},
            {name: 'rend5j', attr: 'data-content'},
            {name: 'rend10j', attr: 'data-content'}
        ]
    });
    
    <?php bs_list_sort('list', 'rend10j', 'desc'); ?>
});
</script>
