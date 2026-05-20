<?php
// Standaard rendement jaar

// Get original post for bank-lening-bedragen field, to simplify editing
global $sitepress;
$get_the_original_id = icl_object_id( get_the_ID(), 'post', true, $sitepress->get_default_language() );

$rentement_col_jaar = get_post_meta($get_the_original_id, 'bank-rendement-jaar', true);
$uitgelicht = isset($uitgelicht) ? $uitgelicht : false;

// Result count
include( '_result-count.php' );
?>

<div class="bank-tabel-header uk-block uk-block-primary">
    <div class="uk-grid uk-grid-small">
        <div class="uk-width-medium-1-10 sort" data-sort="bank">
            <?php _e('Bank', 'bank'); ?>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-3-10">
            <?php _e('Naam van de rekening', 'bank'); ?>
        </div>
        <div class="uk-width-medium-2-10 sort" data-sort="rendement">
            <?php echo sprintf(__('Rendement %s', 'bank'), $rentement_col_jaar); ?>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-2-10 sort" data-sort="gewaarborgderente">
            <?php _e('Gewaarborgde rente', 'bank'); ?>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-2-10"></div>
    </div>
</div>

<ul class="bank-tabel-list uk-list">

    <?php // Foreach lening ?>
    
    <?php
    if(isset($type) && $type == 'INSURANCE_SAVINGS'){
        $mapping = [
            'ag insurance' => 'ag-insurance-21',
            'allianz' => 'allianz-21',
            'nn insurance belgium' => 'nn-21',
            'vivium' => 'vivium-21',
            'nell' => 'nell-21',
            'baloise insurance' => 'baloise-21',
            'fidea verzekeringen' => 'fidea-21',
            'credimo' => 'credimo-21',
            'patronale life' => 'patronale-21',
            'federale' => 'federale-21',
            'ame life lux' => 'ame-21'
                   
        ];
    }
    
    if(isset($type) && $type == 'INSURANCE_LONG_TERM_SAVING'){
        $mapping = [
            'ag insurance' => 'ag-insurance-las',
            'allianz' => 'allianz-las',
            'axa' => 'axa-las',
            'vivium' => 'vivium-las',
            'baloise insurance' => 'baloise-las',
            'fidea verzekeringen' => 'fidea-las',
            'generali' => 'generali-las',
            'federale' => 'federale-las'
        ];
    }
    ?>
    <?php foreach ($posts as $i => $post_id) { ?>

        <?php 
          // Get original post for bank-lening-bedragen field, to simplify editing
          global $sitepress;
          $original_post_id = icl_object_id( $post_id, 'post', true, $sitepress->get_default_language() );
        ?>

        <?php // Get lening post meta ?>
        <?php $bank_id = get_post_meta($post_id, 'bank-verzekering-bank', true); ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
        <?php $verzekering_titel = get_post_field('post_title', $post_id); ?>
        <?php $verzekering_url = get_post_meta($post_id, 'bank-verzekering-url', true); ?>
        <?php $verzekering_rendement = get_field('bank-verzekering-rendement', $original_post_id); ?>
        <?php $verzekering_gewaarborgderente = get_post_meta($original_post_id, 'bank-verzekering-gewaarborgderente', true); ?>
        <?php $verzekering_gewaarborgderente_toelichting = get_post_meta($post_id, 'bank-verzekering-gewaarborgderente-toelichting', true); ?>
        <?php $verzekering_features = get_field('bank-verzekering-features', $post_id); ?>
        <?php $verzekering_features = is_array($verzekering_features) ? $verzekering_features : array(); ?>

        <?php $verzekering_rendement = is_array($verzekering_rendement) ? $verzekering_rendement : array(); ?>
        <?php $verzekering_rendement_jaar = ''; ?>
        <?php foreach ($verzekering_rendement as $rendement) { ?>
            <?php if ($rendement['jaar'] === $rentement_col_jaar) { ?>
                <?php $verzekering_rendement_jaar = $rendement['rendement']; ?>
                <?php break; ?>
            <?php } ?>
        <?php } ?>

        <?php // Meer info ?>
        <?php $verzekering_aankoopkost = get_post_meta($post_id, 'bank-verzekering-aankoopkost', true); ?>
        <?php $verzekering_aankoopkost_toelichting = get_post_meta($post_id, 'bank-verzekering-aankoopkost-toelichting', true); ?>
        <?php $verzekering_beheerskosten = get_post_meta($post_id, 'bank-verzekering-beheerskosten', true); ?>
        <?php $verzekering_beheerskosten_toelichting = get_post_meta($post_id, 'bank-verzekering-beheerskosten-toelichting', true); ?>
        <?php $verzekering_infourl = get_post_meta($post_id, 'bank-verzekering-info-url', true); ?>
        <?php $verzekering_minimum = get_post_meta($post_id, 'bank-verzekering-minimum', true); ?>
        <?php
        $verzekering_premies = get_post_meta($post_id, 'bank-verzekering-premies', true);

        if (!empty($bankshopperOfferteLink)) {
            $verzekering_url = $bankshopperOfferteLink . '?product_id=' . $post_id;
        }
        ?>
        <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>

        <li class="bank-tabel-list-item"<?php echo $manualSortOrder ?>>
            <div class="uk-grid uk-grid-small">

                <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                    <?php if ($bank_logo) { ?>
                        <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                    <?php } ?>
                </div>

                <div class="uk-width-medium-3-10 bank-tabel-list-item-title">

                    <div class="uk-grid">
                        <div class="uk-width-1-2 uk-width-medium-1-1">
                            <?php // Title  ?>
                            <?php if ($verzekering_url) { ?>
                                <a href="<?php echo esc_attr($verzekering_url); ?>" target="_blank" rel="noopener noreferrer"
                                onclick="javascript:handleOutboundLinkClicks('<?=$mapping[strtolower($bank_titel)]?>');">
                                    <?php echo $verzekering_titel; ?>
                                </a>
                            <?php } else { ?>
                                <?php echo $verzekering_titel; ?>
                            <?php } ?>
                            <?php // Features ?>
                            <?php if (count($verzekering_features)) { ?>
                                <ul class="bank-feature-list uk-list">
                                    <?php foreach ($verzekering_features as $verzekering_feature) { ?>
                                        <li><i class="uk-icon-check"></i> <?php echo $verzekering_feature['feature']; ?></li>
                                    <?php } ?>
                                </ul>
                            <?php } ?>
                        </div>
                        <div class="uk-width-1-2 uk-visible-small">
                            <?php if ($verzekering_url) { ?>
                                <a class="uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer"
                                onclick="javascript:handleOutboundLinkClicks('<?=$mapping[strtolower($bank_titel)]?>');" href="<?php echo esc_attr($verzekering_url); ?>">
                                    <?php _e('Ga verder', 'bank'); ?>
                                    <i class="uk-icon-chevron-right"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>

                </div>

                <div class="rendement uk-width-medium-2-10" data-content="<?php echo esc_attr($verzekering_rendement_jaar * 100); ?>">
                    <div>
                        <?php if ($verzekering_rendement_jaar) { ?>
                            <?php echo $verzekering_rendement_jaar; ?>%
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php echo sprintf(__('Rendement %s', 'bank'), $rentement_col_jaar); ?></div>
                        <?php } ?>
                    </div>
                </div>

                <div class="gewaarborgderente uk-width-medium-2-10" data-content="<?php echo esc_attr($verzekering_gewaarborgderente * 100); ?>">
                    <div>
                        <?php if ($verzekering_gewaarborgderente) { ?>
                            <div class="uk-text-large">
                                <?php echo $verzekering_gewaarborgderente; ?>%
                                <?php echo $verzekering_gewaarborgderente_toelichting && ICL_LANGUAGE_CODE != 'fr' ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($verzekering_gewaarborgderente_toelichting)) . '"></i>' : ''; ?>
                            </div>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Gewaarborgde rente', 'bank'); ?></div>
                        <?php } ?>
                    </div>
                </div>

                <div class="uk-width-medium-2-10 uk-text-center">
                    <div>

                        <?php // Button  ?>
                        <?php if ($verzekering_url) { ?>
                            <a class="uk-hidden-small uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer"
                            onclick="javascript:handleOutboundLinkClicks('<?=$mapping[strtolower($bank_titel)]?>');" href="<?php echo esc_attr($verzekering_url); ?>">
                                <?php _e('Ga verder', 'bank'); ?>
                                <i class="uk-icon-chevron-right"></i>
                            </a>
                        <?php } ?>

                        <?php // Toon details toggle  ?>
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

                <?php // Meer info block  ?>
                <div class="bank-tabel-item-meerinfo-block uk-width-1-1 <?php echo $class; ?> uk-hidden">
                    <div class="uk-grid">

                        <?php // Value column 1  ?>
                        <div class="uk-width-medium-1-3">
                            <div class="uk-grid">
                                <div class="uk-width-1-2 uk-text-bold"><?php _e('Gewaarborgde rente', 'bank'); ?></div>
                                <div class="uk-width-1-2"             ><?php echo $verzekering_gewaarborgderente; ?>% <?php echo $verzekering_gewaarborgderente_toelichting  && ICL_LANGUAGE_CODE != 'fr' ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($verzekering_gewaarborgderente_toelichting)) . '"></i>' : ''; ?></div>
                                <div class="uk-width-1-2 uk-text-bold"><?php _e('Eerste minimum storting', 'bank'); ?></div>
                                <div class="uk-width-1-2"             ><?php echo $verzekering_minimum ? bank_prijs_html($verzekering_minimum) : '-'; ?></div>
                            </div>
                        </div>

                        <?php // Value column 2  ?>
                        <div class="uk-width-medium-1-3">
                            <div class="uk-grid">
                                <div class="uk-width-1-2 uk-text-bold"><?php _e('Aankoopkost', 'bank'); ?></div>
                                <div class="uk-width-1-2"             ><?php echo $verzekering_aankoopkost ? $verzekering_aankoopkost . '% ' . ( $verzekering_aankoopkost_toelichting ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($verzekering_aankoopkost_toelichting)) . '"></i>' : '' ) : __('Neen', 'bank'); ?></div>
                                <div class="uk-width-1-2 uk-text-bold"><?php _e('Bijkomende premies', 'bank'); ?></div>
                                <div class="uk-width-1-2"             ><?php echo $verzekering_premies ? bank_prijs_html($verzekering_premies) : '-'; ?></div>
                            </div>
                        </div>

                        <?php // Value column 3  ?>
                        <div class="uk-width-medium-1-3">
                            <div class="uk-grid">
                                <div class="uk-width-1-2 uk-text-bold"><?php _e('Beheerskosten', 'bank'); ?></div>
                                <div class="uk-width-1-2"             ><?php echo $verzekering_beheerskosten ? __('Ja', 'bank') : __('Neen', 'bank');
                    echo $verzekering_beheerskosten_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($verzekering_beheerskosten_toelichting)) . '"></i>' : '';
                        ?></div>
    <?php if ($verzekering_infourl) { ?>
                                    <div class="uk-width-1-2 uk-text-bold"><a href="<?php echo esc_attr($verzekering_infourl); ?>" target="_blank" rel="noopener noreferrer"><?php _e('Financiële infofiche', 'bank'); ?></a></div>
                                    <div class="uk-width-1-2"             ><a href="<?php echo esc_attr($verzekering_infourl); ?>" target="_blank" rel="noopener noreferrer"><i class="uk-icon-file-pdf-o"></i></a></div>
    <?php } ?>
                            </div>
                        </div>

                        <?php // Rendement repeater ?>
    <?php foreach ($verzekering_rendement as $rendement) { ?>
                            <div class="uk-width-medium-1-3">
                                <div class="uk-grid">
                                    <div class="uk-width-1-2 uk-text-bold"><?php echo sprintf(__('Rendement %s', 'bank'), $rendement['jaar']); ?></div>
                                    <div class="uk-width-1-2"             ><?php echo $rendement['rendement']; ?>%</div>
                                </div>
                            </div>
    <?php } ?>

                    </div>
                </div>

            </div>
        </li>

<?php } // Foreach rekening  ?>

</ul>

<script>
jQuery(function() {
    window.list = new List('listjs', {
        listClass: 'uk-list',
        valueNames: [
            {name: 'bank', attr: 'data-content'},
            {name: 'rendement', attr: 'data-content'},
            {name: 'gewaarborgderente', attr: 'data-content'}
        ]
    });
    
    <?php bs_list_sort('list', 'gewaarborgderente', 'desc'); ?>
});
</script>
