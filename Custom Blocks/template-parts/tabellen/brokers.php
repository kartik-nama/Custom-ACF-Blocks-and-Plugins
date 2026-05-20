<?php
$manualSortedPosts = get_post_meta( get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::BANK_BROKER);
include( '_result-count.php' );
?>

<div class="bank-tabel-header uk-block uk-block-primary">
    <div class="uk-grid uk-grid-small">
        <div class="uk-width-medium-1-10"></div>
        <div class="uk-width-medium-2-10">
            <?php _e('Broker', 'bank'); ?>
        </div>
        <div class="uk-width-medium-2-10">
            <?php _e('Jaarlijkse vaste kost', 'bank'); ?>
        </div>
        <div class="uk-width-medium-1-10">
            <?php _e('Bewaarloon', 'bank'); ?>
        </div>
        <div class="uk-width-medium-2-10">
            <?php _e('Kostprijs order', 'bank'); ?>
        </div>
        <div class="uk-width-medium-2-10"></div>
    </div>
</div>

<ul class="bank-tabel-list uk-list">
    <?php
        $mapping = [
            'medirect' => 'medirect-br',
            'lynx' => 'lynx-br',
            'binckbank' => 'binc-br',
            'keytrade bank' => 'keytrade-br',
            'bolero' => 'bolero-br'
        ];
    ?>
    <?php // Foreach bank ?>
    <?php foreach ($posts as $i => $bank_id) { ?>

        <?php // Get bank post meta ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
        <?php $bank_bic = get_post_meta($bank_id, 'bank-bank-bic', true); ?>
        <?php $brokerbedragen = get_field('bank-broker-kosten', $bank_id); ?>
        <?php $broker_url = get_field('bank-broker-url', $bank_id); ?>
        <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>
        <?php // Foreach broker bedrag ?>
        <?php foreach ($brokerbedragen as $brokerbedrag) { ?>

            <?php $bedrag = $brokerbedrag['bedrag'] ? get_term_field('name', $brokerbedrag['bedrag']) : ''; ?>
            <li class="bank-tabel-list-item" data-brokerbedrag="<?php echo esc_attr($bedrag); ?>"<?php echo $manualSortOrder ?>>
                <div class="uk-grid uk-grid-small">

                    <div class="uk-width-medium-1-10">
                        <?php if ($bank_logo) { ?>
                            <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>" class="container-logo">
                        <?php } ?>
                    </div>

                    <div class="uk-width-medium-2-10 bank-tabel-list-item-title">

                        <div class="uk-grid">
                            <div class="bank uk-width-1-2 uk-width-medium-1-1" data-content="<?php echo esc_attr($bank_titel); ?>">
                                <?php echo $bank_titel; ?>
                            </div>
                            <div class="uk-width-1-2 uk-visible-small">

                            </div>
                        </div>

                    </div>

                    <div class="uk-width-medium-2-10">
                        <div>
                            <?php echo bank_prijs_html($brokerbedrag['jaarlijkse-vaste-kost']); ?>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Jaarlijkse vaste kost', 'bank'); ?></div>
                        </div>
                    </div>

                    <div class="uk-width-medium-1-10">
                        <div>
                            <?php echo bank_prijs_html($brokerbedrag['bewaarloon']); ?>
                            <?php if ($brokerbedrag['bewaarloon-toelichting']) { ?>
                                <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr($brokerbedrag['bewaarloon-toelichting']); ?>"></i>
                            <?php } ?>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Bewaarloon', 'bank'); ?></div>
                        </div>
                    </div>

                    <div class="kostprijs uk-width-medium-2-10" data-broker-kostprijs="<?php echo esc_attr($brokerbedrag['kostprijs']); ?>">
                        <div>
                            <div class="uk-text-large uk-display-inline css-fix-2"><?php echo bank_prijs_html($brokerbedrag['kostprijs']); ?></div>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Kostprijs order', 'bank'); ?></div>
                        </div>
                    </div>

                    <div class="uk-width-medium-2-10 css-fix-3">
                        <?php if ($broker_url) { ?>
                            <a class="uk-button uk-width-1-1 uk-button-primary" target="_blank" rel="noopener noreferrer"
                            onclick="javascript:handleOutboundLinkClicks('<?=$mapping[strtolower($bank_titel)]?>');" href="<?php echo esc_attr($broker_url); ?>">
                                <?php _e('Ga verder', 'bank'); ?>
                                <i class="uk-icon-chevron-right"></i>
                            </a>
                        <?php } ?>
                    </div>

                </div>
            </li>

        <?php } // Foreach broker bedrag ?>
    <?php } // Foreach bank ?>

</ul>

<script>
jQuery(function() {
    window.list = new List('listjs', {
        listClass: 'uk-list',
        valueNames: [
            {data: ['brokerbedrag']},
            {name: 'kostprijs', attr: 'data-broker-kostprijs'},
        ]
    });
    
    <?php bs_list_sort('list', 'kostprijs', 'asc'); ?>
});
</script>
