<?php
$uitgelicht = isset($uitgelicht) ? $uitgelicht : false;
$tabel = (get_query_var( 'tabel_from_template' )!==''?get_query_var( 'tabel_from_template' ):get_post_meta(get_the_ID(), 'bank-tabel', true));

$manualSortedPosts = get_post_meta(get_the_ID(), Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::CREDIT_CARD);
$check = '<svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 7L6.5 11.5L14 2.5" stroke="#0F8A56" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>';
$cross =  '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7 8.16634L2.52852 12.2497C2.36122 12.4025 2.14829 12.4788 1.88973 12.4788C1.63118 12.4788 1.41825 12.4025 1.25095 12.2497C1.08365 12.0969 1 11.9025 1 11.6663C1 11.4302 1.08365 11.2358 1.25095 11.083L5.72243 6.99967L1.25095 2.91634C1.08365 2.76356 1 2.56912 1 2.33301C1 2.0969 1.08365 1.90245 1.25095 1.74967C1.41825 1.5969 1.63118 1.52051 1.88973 1.52051C2.14829 1.52051 2.36122 1.5969 2.52852 1.74967L7 5.83301L11.4715 1.74967C11.6388 1.5969 11.8517 1.52051 12.1103 1.52051C12.3688 1.52051 12.5817 1.5969 12.749 1.74967C12.9163 1.90245 13 2.0969 13 2.33301C13 2.56912 12.9163 2.76356 12.749 2.91634L8.27757 6.99967L12.749 11.083C12.9163 11.2358 13 11.4302 13 11.6663C13 11.9025 12.9163 12.0969 12.749 12.2497C12.5817 12.4025 12.3688 12.4788 12.1103 12.4788C11.8517 12.4788 11.6388 12.4025 11.4715 12.2497L7 8.16634Z" fill="#DF2A4A" stroke="#DF2A4A" stroke-width="1.5"></path>
</svg>';
?>

<div class="container ">
    <div class="finalo">
        <div class="finalo_grid ">
            <div class="bank-filter-group">
               
                
                <?php get_template_part('template-parts/tabel-filters/' . $tabel); ?>


            </div>
            <div class="bank-tabel-list uk-list finalo ">
                <?php
                $mapping = [
                    'cetelem' => 'cetelem-kk',
                    'cofidis' => 'cofidis-kk',
                    'buy way' => 'buyway-kk',
                    'keytrade bank' => 'keytrade-kk',
                    'beobank' => 'beobank-kk'
                ];
                ?>
                <?php // Foreach kaart 
                ?>
                <?php $index = 0;
                foreach ($posts as $i => $post_id) { ?>

                    <?php // Get kaart post meta 
                    ?>
                    <?php $bank_id = get_post_meta($post_id, 'kaart-bank', true); ?>
                    <?php $bank_titel = get_post_field('post_title', $bank_id); ?>

                    <?php $kaart_logo = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), 'thumbnail-not-cropped'); ?>
                    <?php $kaart_logo = is_array($kaart_logo) ? $kaart_logo[0] : false; ?>
                    <?php $kaart_titel = get_post_field('post_title', $post_id); ?>
                    <?php $kaart_url = get_post_meta($post_id, 'kaart-url', true); ?>

                    <?php $gespreid = get_post_meta($post_id, 'kaart-gespreid', true); ?>
                    <?php $incl = get_post_meta($post_id, 'kaart-incl', true); ?>
                    <?php $bijdrage = get_post_meta($post_id, 'kaart-bijdrage', true); ?>
                    <?php $binnen_euro = get_post_meta($post_id, 'kaart-binnen-euro', true); ?>
                    <?php $binnen_euro_toelichting = get_post_meta($post_id, 'kaart-binnen-euro-toelichting', true); ?>
                    <?php $buiten_euro = get_post_meta($post_id, 'kaart-geld-buiten-euro', true); ?>
                    <?php $buiten_euro_toelichting = get_post_meta($post_id, 'kaart-buiten-euro-toelichting', true); ?>
                    <?php $zichtrekening = get_post_meta($post_id, 'kaart-zichtrekening', true); ?>
                    <?php $prepaid = get_post_meta($post_id, 'kaart-prepaid', true); ?>
                    <?php $studenten = get_post_meta($post_id, 'kaart-studenten', true); ?>
                    <?php $kortingen = get_post_meta($post_id, 'kaart-kortingen', true); ?>
                    <?php $valutaopslag = get_post_meta($post_id, 'kaart-valuta-opslag', true); ?>
                    <?php $valutaopslag_toelichting = get_post_meta($post_id, 'kaart-valuta-opslag-toelichting', true); ?>
                    <?php $aankoopprijs = get_post_meta($post_id, 'kaart-aankoopprijs', true); ?>
                    <?php $opladen = get_post_meta($post_id, 'kaar-opladen', true); ?>

                    <?php // Get bedrag/maand meta 
                    ?>
                    <?php $kaarttype = get_post_meta($post_id, 'kaart-type', true); ?>
                    <?php $kaarttype = $kaarttype ? get_term_field('name', $kaarttype) : ''; ?>

                    <?php // Features 
                    ?>
                    <?php $kaart_features = get_field('kaart-features', $post_id); ?>
                    <?php $kaart_features = is_array($kaart_features) ? $kaart_features : array(); ?>
                    <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>

                    <?php $jaarlijkseBijdrage = (float) str_replace('€', '', $bijdrage); ?>
                    <div class="bank-tabel-list-item finalo1_rates" data-kaarttype="<?= esc_attr($kaarttype); ?>" data-zichtrekening="<?php echo esc_attr($zichtrekening ? '1' : '0'); ?>" data-prepaid="<?php echo esc_attr($prepaid ? '1' : '0'); ?>" data-studenten="<?php echo esc_attr($studenten ? '1' : '0'); ?>" data-kortingen="<?php echo esc_attr($kortingen ? '1' : '0'); ?>" data-incl="<?php echo esc_attr($incl ? '1' : '0'); ?>" data-bijdrage10="<?php echo esc_attr((int) str_replace('€', '', $bijdrage) < 10 ? '1' : '0'); ?>" data-gespreid="<?php echo esc_attr($gespreid ? '1' : '0'); ?>" <?php echo $manualSortOrder ?>>
                        <?php
                        /*<div class="uk-grid uk-grid-small">

                            <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                                <?php if ($kaart_logo) { ?>
                                    <img src="<?php echo esc_attr($kaart_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                                <?php } ?>
                            </div>

                            <div class="uk-width-medium-3-10 bank-tabel-list-item-title">

                                <div class="uk-grid">
                                    <div class="uk-width-1-2 uk-width-medium-1-1">

                                        <?php if ($kaart_url) { ?>
                                            <a href="<?php echo esc_attr($kaart_url); ?>" target="_blank" rel="noopener noreferrer" onclick="<?php echo $kaart_url ? "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $kaart_titel . "','position': 'Mid " . ($index + 1) . "'}, '" . $kaart_url . "');" : 'javascript:void(0)' ?>">
                                                <?php echo $kaart_titel; ?>
                                            </a>
                                        <?php } else { ?>
                                            <?php echo $kaart_titel; ?>
                                        <?php } ?>

                                        <?php // Features 
                                        ?>
                                        <?php if (count($kaart_features)) { ?>
                                            <ul class="bank-feature-list uk-list">
                                                <?php foreach ($kaart_features as $kaart_feature) { ?>
                                                    <li><i class="uk-icon-check"></i> <?php echo $kaart_feature['feature']; ?></li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>

                                    </div>
                                    <div class="uk-width-1-2 uk-visible-small">
                                        <?php if ($kaart_url) { ?>
                                            <a class="uk-button uk-width-1-1" href="<?php echo esc_attr($kaart_url); ?>" target="_blank" rel="noopener noreferrer" onclick="<?php echo $kaart_url ? "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $kaart_titel . "','position': 'Mid " . ($index + 1) . "'}, '" . $kaart_url . "');" : 'javascript:void(0)' ?>">
                                                <?php _e('Ga verder', 'bank'); ?>
                                                <i class="uk-icon-chevron-right"></i>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </div>

                            </div>

                            <div class="uk-width-medium-3-20 uk-text-center uk-text-left-small">
                                <div class="uk-text-large"><?php echo $gespreid ? '<i class="uk-icon-check"></i>' : '<i class="uk-icon-close uk-text-muted"></i>'; ?></div>
                                <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Gespreid terugbetalen', 'bank'); ?></div>
                            </div>

                            <div class="uk-width-medium-3-20 uk-text-center uk-text-left-small">
                                <div class="uk-text-large"><?php echo $incl ? '<i class="uk-icon-check"></i>' : '<i class="uk-icon-close uk-text-muted"></i>'; ?></div>
                                <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Inclusief verzekering(en)', 'bank'); ?></div>
                            </div>

                            <div class="jaarlijkse-bijdrage uk-width-medium-1-10" data-content="<?php echo $jaarlijkseBijdrage ?>">
                                <?php if ($bijdrage) { ?>
                                    <div class="uk-text-large"><?= bank_prijs_html($bijdrage) ?></div>
                                    <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Jaarlijkse bijdrage', 'bank'); ?></div>
                                <?php } ?>
                            </div>

                            <div class="uk-width-medium-2-10 uk-text-center">
                                <div>

                                    <?php // Button 
                                    ?>
                                    <?php if ($kaart_url) { ?>
                                        <a class="uk-hidden-small uk-button uk-width-1-1" href="<?php echo esc_attr($kaart_url); ?>" target="_blank" rel="noopener noreferrer" onclick="<?php echo $kaart_url ? "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $kaart_titel . "','position': 'Mid " . ($index + 1) . "'}, '" . $kaart_url . "');" : 'javascript:void(0)' ?>">
                                            <?php _e('Ga verder', 'bank'); ?>
                                            <i class="uk-icon-chevron-right"></i>
                                        </a>
                                    <?php } ?>

                                    <?php // Toon details toggle 
                                    ?>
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

                            <?php // Meer info block 
                            ?>
                            <div class="bank-tabel-item-meerinfo-block uk-width-1-1 <?php echo $class; ?> uk-hidden">
                                <div class="uk-grid">

                                    <div class="uk-width-medium-1-10"></div>
                                    <div class="uk-width-medium-9-10">
                                        <div class="uk-grid">

                                            <div class="uk-width-large-1-1">
                                                <div class="uk-grid">
                                                    <div class="uk-width-1-2 uk-text-bold"><?php _e('Type', 'bank'); ?></div>
                                                    <div class="uk-width-1-2"><?php echo $kaarttype; ?></div>
                                                    <div class="uk-width-1-2 uk-text-bold"><?php _e('Geldafhaling binnen de Eurozone', 'bank'); ?></div>
                                                    <div class="uk-width-1-2"><?php echo $binnen_euro ? $binnen_euro : '-';
                                                                                echo $binnen_euro_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($binnen_euro_toelichting)) . '"></i>' : '';
                                                                                ?></div>
                                                    <div class="uk-width-1-2 uk-text-bold"><?php _e('Geldafhaling buiten de Eurozone', 'bank'); ?></div>
                                                    <div class="uk-width-1-2"><?php echo $buiten_euro ? $buiten_euro : '-';
                                                                                echo $buiten_euro_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($buiten_euro_toelichting)) . '"></i>' : '';
                                                                                ?></div>
                                                    <div class="uk-width-1-2 uk-text-bold"><?php _e('Keuze zichtrekening', 'bank'); ?></div>
                                                    <div class="uk-width-1-2"><?php echo $zichtrekening ? __('Ja', 'bank') : __('Neen', 'bank'); ?></div>
                                                    <div class="uk-width-1-2 uk-text-bold"><?php _e('Koersopslag vreemde valuta', 'bank'); ?></div>
                                                    <div class="uk-width-1-2"><?php echo $valutaopslag ? $valutaopslag . '%' : '-';
                                                                                echo $valutaopslag_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($valutaopslag_toelichting)) . '"></i>' : '';
                                                                                ?></div>
                                                    <?php //if ( $kaarttype === 'Prepaid' ) {   
                                                    ?>
                                                    <div class="uk-width-1-2 uk-text-bold"><?php _e('Aankoopprijs kaart', 'bank'); ?></div>
                                                    <div class="uk-width-1-2"><?= $aankoopprijs ? bank_prijs_html($aankoopprijs) : '-'
                                                                                ?></div>
                                                    <div class="uk-width-1-2 uk-text-bold"><?php _e('Kosten opladen kaart', 'bank'); ?></div>
                                                    <div class="uk-width-1-2"><?= $opladen ? bank_prijs_html($opladen) : '-'
                                                                                ?></div>
                                                    <?php //}   
                                                    ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                        */
                        ?>

                        <div class="top-deal-holder">
                            <!-- <div class="top-deal-title">Top deal</div> -->
                            <div class="finalo_boxs credit_card_data_list">
                                <div class="numbering"><?= $index + 1 ?></div>
                                <div class="header-row">
                                    <div class="company_logo mobile" data-content="<?php echo esc_attr($bank_titel); ?>"><span>
                                            <?php if ($kaart_logo) { ?>
                                                <img src="<?= esc_attr($kaart_logo); ?>" alt="<?= esc_attr($bank_titel); ?>" title="<?= esc_attr($bank_titel); ?>">
                                            <?php } ?>
                                        </span></div>
                                    <div class="company_name"> <?php if ($kaart_url) { ?>
                                            <a href="<?php echo esc_attr($verzekering_url); ?>" target="_blank" rel="noopener noreferrer" onclick="javascript:handleOutboundLinkClicks('<?= $mapping[strtolower($bank_titel)] ?>');">
                                                <?= $kaart_titel; ?>
                                            </a>
                                        <?php } else { ?>
                                            <?php echo $kaart_titel; ?>
                                        <?php } ?>
                                    </div>

                                </div>
                                <div class="mobile">
                                    <div class="mobile_details">
                                        <div class="company_details payment jaarlijkse-bijdrage uk-width-medium-1-10" data-content="<?= $jaarlijkseBijdrage ?>">Maandbedrag<br><b><?= bank_prijs_html($bijdrage) ?></b></div>

                                    </div>
                                </div>
                                <div class="toprow desktop">
                                    <div class="company_logo bank desktop" data-content="<?= esc_attr($bank_titel); ?>"><span>
                                            <?php if ($kaart_logo) { ?>
                                                <img src="<?php echo esc_attr($kaart_logo); ?>" alt="<?= esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                                            <?php } ?>
                                        </span></div>
                                    <div class="company_details d-flex  payment desktop ">
                                        <div class="company_details_inner payment desktop"><?= _e('Gespreid terugbetalen', 'bank'); ?><br><b>
                                                <div class="uk-width-medium-3-20 uk-text-center uk-text-left-small">
                                                    <div class="uk-text-large">
                                                        <?= $gespreid ? $check : $cross; ?>
                                                    </div>
                                                    <div class="uk-visible-small bank-small-column-caption uk-text-muted"></div>
                                                </div>
                                            </b></div>
                                        <div class="company_details_inner payment desktop"><?= _e('Inclusief verzekering(en)', 'bank'); ?><br><b>
                                                <div class="uk-width-medium-3-20 uk-text-center uk-text-left-small">
                                                    <div class="uk-text-large"><?= $incl ? $check : $cross;  ?></div>
                                                    <div class="uk-visible-small bank-small-column-caption uk-text-muted"></div>
                                                </div>
                                            </b>
                                        </div>
                                        <div class="company_details_inner payment desktop">
                                            <?= _e('Jaarlijkse bijdrage', 'bank'); ?><br><b><?= bank_prijs_html($bijdrage) ?></b>
                                        </div>
                                    </div>
                                    <div class="holder">
                                        <div class="company_apply"><a target="_blank" rel="noopener noreferrer" onclick="javascript:handleOutboundLinkClicks('<?= $mapping[strtolower($bank_titel)] ?>');" href="<?= esc_attr($verzekering_url); ?>">
                                        Kies Deze</a></div>
                                    </div>
                                </div>
                                <div class="details-block">
                                    <div class="top-block">

                                        <div  class="company_apply mobile"><a target="_blank" rel="noopener noreferrer" onclick="javascript:handleOutboundLinkClicks('<?= $mapping[strtolower($bank_titel)] ?>');" href="<?= esc_attr($verzekering_url); ?>">
                                                Kies Deze</a></div><button type="button" class="js-more-details-btn more-btn">Meer details</button><button type="button" class="js-less-details-btn more-btn less">Minder details</button>
                                    </div>
                                    <div class="content-block">
                                        <div class="table-title">Kredietkaart</div>

                                        <?php if (count($kaart_features)) { ?>
                                            <ul class="bank-feature-list uk-list">
                                                <?php foreach ($kaart_features as $kaart_feature) { ?>
                                                    <li><?= $check ?><?= $kaart_feature['feature']; ?></li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>

                                        <div class="table-title">Overzicht</div>
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td><?php _e('Type', 'bank'); ?></td>
                                                    <td><?= $kaarttype; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="uk-width-1-2 uk-text-bold"><?php _e('Geldafhaling binnen de Eurozone', 'bank'); ?></td>
                                                    <td class="uk-width-1-2">
                                                        <?= $binnen_euro ? $binnen_euro : '-';
                                                                                echo $binnen_euro_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($binnen_euro_toelichting)) . '"></i>' : '';
                                                                                ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="uk-width-1-2 uk-text-bold"><?php _e('Geldafhaling buiten de Eurozone', 'bank'); ?></td>
                                                    <td class="uk-width-1-2"><?= $buiten_euro ? $buiten_euro : '-';
                                                                                echo $buiten_euro_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($buiten_euro_toelichting)) . '"></i>' : '';
                                                                                ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="uk-width-1-2 uk-text-bold"><?php _e('Keuze zichtrekening', 'bank'); ?></td>
                                                    <td class="uk-width-1-2"><?php echo $zichtrekening ? __('Ja', 'bank') : __('Neen', 'bank'); ?></td>
                                                </tr>
                                                <tr>

                                                    <td class="uk-width-1-2 uk-text-bold"><?php _e('Koersopslag vreemde valuta', 'bank'); ?></td>
                                                    <td class="uk-width-1-2"><?php echo $valutaopslag ? $valutaopslag . '%' : '-';
                                                                                echo $valutaopslag_toelichting ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($valutaopslag_toelichting)) . '"></i>' : '';
                                                                                ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="uk-width-1-2 uk-text-bold"><?php _e('Aankoopprijs kaart', 'bank'); ?></td>
                                                    <td class="uk-width-1-2"><?= $aankoopprijs ? bank_prijs_html($aankoopprijs) : '-'
                                                                                ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="uk-width-1-2 uk-text-bold"><?php _e('Kosten opladen kaart', 'bank'); ?></td>
                                                    <td class="uk-width-1-2"><?= $opladen ? bank_prijs_html($opladen) : '-' ?></td>
                                                </tr>

                                            </tbody>
                                        </table>
                                        <div class="bottom-block"><button type="button" class="js-less-details-btn more-btn">Minder details</button>
                                            <div class="company_apply">
                                                <a target="_blank" rel="noopener noreferrer" onclick="javascript:handleOutboundLinkClicks('<?= $mapping[strtolower($bank_titel)] ?>');" href="<?php echo esc_attr($verzekering_url); ?>">
                                                    Kies Deze
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php $index++;
                } // Foreach kaart   
                ?>

            </div>
            <?php


            ?>
        </div>
    </div>

</div>
<!-- <div class="bank-tabel-header uk-block uk-block-primary">
    <div class="uk-grid uk-grid-small">
        <div class="uk-width-medium-1-10 sort" data-sort="bank">
            <?php _e('Bank', 'bank'); ?>
        </div>
        <div class="uk-width-medium-3-10">
            <?php _e('Kredietkaart', 'bank'); ?>
        </div>
        <div class="uk-width-medium-3-20">
            <?php _e('Gespreid terugbetalen', 'bank'); ?>
        </div>
        <div class="uk-width-medium-3-20">
            <?php _e('Inclusief verzekering(en)', 'bank'); ?>
        </div>
        <div class="uk-width-medium-1-10">
            <?php _e('Jaarlijkse bijdrage', 'bank'); ?>
        </div>
        <div class="uk-width-medium-2-10"></div>
    </div>
</div> -->

<div class="rate-section">
    <div class="products-compare-block d-none" style="position: fixed;
    width: 100%;
    display: block;
    bottom: 0%;">
        <div class="container-fluid ">
            <div class="row d-flex  justify-content-center align-items-center align-items-center">
                <div class="items-holder col-md-11  flex-wrap justify-content-start align-items-center align-items-center d-flex ">
                    <?php
                    if ($compare_data = get_compare_data_1()) :
                        $settings    = finalo_get_stored_general();
                        foreach ($compare_data as $company) : ?>
                            <div class="compare_container item" data-id-data="<?= $company['id'] ?>">
                                <div class="logo-block">
                                    <img src="<?= $company['logo'] ?>" alt="<?= $company['bank_name'] ?>">
                                </div>
                                <div class="payment">
                                    <?= $settings['instapkostencaption'] ?>
                                    <b>€<?= $company['instapkosten'] ?></b>
                                </div>
                                <button type="button" class="remove-btn" data-id-data="<?= $company['id'] ?>"></button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php for ($i = 0; $i < 3 - count($compare_data); $i++) : ?>
                        <div class="item empty"></div>
                    <?php endfor; ?>
                </div>
                <div class="col-md-1 d-flex justify-content-center align-items-center align-items-center">
                    <a href="/compare-table" class="btn btn-blue getCompareDataUrl">Vergelijken</a>
                </div>

            </div>
        </div>

    </div>



</div>


<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        jQuery(function() {
            window.list = new List('listjs', {
                listClass: 'uk-list',
                valueNames: [{
                        data: ['kaarttype']
                    },
                    {
                        name: 'bank',
                        attr: 'data-content'
                    },
                    {
                        data: ['prepaid']
                    },
                    {
                        data: ['zichtrekening']
                    },
                    {
                        data: ['studenten']
                    },
                    {
                        data: ['kortingen']
                    },
                    {
                        data: ['incl']
                    },
                    {
                        data: ['bijdrage10']
                    },
                    {
                        data: ['gespreid']
                    },
                    {
                        name: 'jaarlijkse-bijdrage',
                        attr: 'data-content'
                    }
                ]
            });

            <?php bs_list_sort('list', 'jaarlijkse-bijdrage', 'asc'); ?>
        });
    });
</script>