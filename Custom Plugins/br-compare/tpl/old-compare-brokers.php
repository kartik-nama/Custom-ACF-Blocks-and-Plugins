<?php
/*
 * Template Name: OUD Broker results
 */
get_header(); 
?>

<?php $current_url = get_permalink();

if(isset($_GET['compare'])){
    include(__DIR__.'/compare-broker-direct-link.php');
}elseif(isset($_GET['submission_broker_id']) && (int)$_GET['submission_broker_id'] > 0){
    if( isset($_GET['uid']) AND preg_match('/^[0-9a-f]{8}$/', $_GET['uid'] ) ){
		include(WP_PLUGIN_DIR . '/br-compare/tpl/provider_submission_thankpage.php');
	} else {
		include(WP_PLUGIN_DIR . '/br-compare/tpl/provider_submission_form.php');
	}
}else{

        require_once(WP_PLUGIN_DIR . '/br-compare/lib/filter.php');

        $providers_query = isset($_GET['providers']) ? array_map(function ($r) {
            return (int)$r;
        }, explode(',', $_GET['providers'])) : [];
        
        $filter_types = [];
        if(isset($_GET['account_type_online_broker'])){
            $filter_types[] = 'account_type_online_broker';
        }
        if(isset($_GET['account_type_security_account'])){
            $filter_types[] = 'account_type_security_account';
        }
        if(isset($_GET['tools_asset_management'])){
            $filter_types[] = 'tools_asset_management';
        }
            
        $filter = new BRFilter();
        $filter->setFilterValues($providers_query);
        $filter->setFilterValuesTypes($filter_types);
        
        $results = $filter->getResults(isset($_GET['sort']) ? $_GET['sort'] : 'costs_asc');

        ?>

        <div class="wrapper-results-header">
            <div class="uk-container uk-container-center">
                breadcrumbs
            </div>
        </div>
        <!-- <div class="bs__wrapper_action_header" style="padding: 36px 0 !important;">
            <div class="uk-container uk-container-center bs__container_action_header">
                <div class="uk-grid">
                    <div class="uk-width-3-10 bs__action-header_empty"></div>
                    <div class="uk-width-7-10 bs__action-header">
                        <label for=""><?php _e('Sorteren op', 'bankshopper'); ?></label>
                        <select name="" id="" class="bs__result_sort_by">
                            <option value="costs_asc" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'costs_asc' ? 'selected="selected"' : '' ?>><?php _e('Kosten: Laag - hoog', 'bankshopper'); ?></option>
                           <option value="costs_desc"<?php echo isset($_GET['sort']) && $_GET['sort'] == 'costs_desc' ? 'selected="selected"' : '' ?>><?php _e('Kosten: Hoog - laag', 'bankshopper'); ?></option>
                        </select>
                        <a href="/?page_id=37" >
                            <i class="uk-icon-chevron-left"></i><?php _e('Een stap terug', 'bankshopper'); ?>
                        </a> -->
                        <!-- <a class="brokers-mail-offer" href="#" >
                            <i class="uk-icon-envelope-o"></i><?php _e('E-mail dit aanbod', 'bankshopper'); ?>
                        </a> -->
                    <!-- </div>
                </div>
            </div>
        </div> -->
        <div class="wrapper_bs_results">
            <div class="uk-container uk-container-center container_bs_results">
                <div class="uk-grid">
                    <div class="uk-width-3-10 bs_filters">
                        <div class="bs_filters_inner">
                            <div class="bs_filters_top">
                                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/filter.svg" alt="">
                                <?php _e('Filteren op', 'bankshopper'); ?>
                                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/arrow-down.svg" alt="">
                            </div>
                            <div class="bs_filters_list bs_filters_list--brokers">
                                <p><?php _e('Type aanbieder', 'bankshopper@Daan'); ?></p>
                                <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            <?= isset($_GET['account_type_online_broker']) ? 'checked' : '' ?>
                                            data-filter="account_type_online_broker">
                                                <?php _e('Online brokers', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo BRFilter::getAllProvidersWithOnlineBroker() ?>)
                                            </span>
                                        </label>
                                    </div>
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            <?= isset($_GET['account_type_security_account']) ? 'checked' : '' ?>
                                            data-filter="account_type_security_account">
                                                <?php _e('Effectenrekeningen', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo BRFilter::getAllProvidersWithSecurityAccount() ?>)
                                            </span>
                                        </label>
                                    </div>
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            data-filter="tools_asset_management"
                                            <?= isset($_GET['tools_asset_management']) ? 'checked' : '' ?>>
                                                <?php _e('Vermogensbeheer', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo BRFilter::getAllProvidersWithAssetManagement() ?>)
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <p style="margin-top:0px;"><?php _e('Ervaring', 'bankshopper'); ?></p>
                                <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                                    <div class="bs_filter_checkbox uk-form">
                                        <label>
                                            <input type="checkbox" data-filter="experience_beginner"
                                            <?= isset($_GET['experience_beginner']) ? 'checked' : '' ?>>
                                            <?php _e('Beginnend belegger', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'experience_beginner') ?>)
                                            </span>
                                        </label>    
                                    </div>
                                    <div class="bs_filter_checkbox uk-form">
                                        <label>
                                            <input type="checkbox" data-filter="experience_advanced" 
                                            <?= isset($_GET['experience_advanced']) ? 'checked' : '' ?>>
                                            <?php _e('Ervaren belegger', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'experience_advanced') ?>)
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <p style="margin-top:0px;"><?php _e('Beleggingsmogelijkheden', 'bankshopper'); ?> 
                                    <!-- <button style="margin-top: 2px !important" type="button" data-title="Lorem Ipsum" data-content="Lorem Ipsum Dolar Sit Amet" class="bs-info-button bs_tooltip">
                                        <img loading="lazy" src="/wp-content/themes/bankshopper/assets/img/info_icon_grey.svg" alt="">
                                    </button> -->
                                </p>
                                <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox" data-filter="investment_opportunities_shares"
                                            <?= isset($_GET['investment_opportunities_shares']) ? 'checked' : '' ?>>
                                                <?php _e('Aandelen', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'investment_opportunities_shares') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox" data-filter="investment_opportunities_bonds"
                                            <?= isset($_GET['investment_opportunities_bonds']) ? 'checked' : '' ?>>
                                                <?php _e('Obligaties', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'investment_opportunities_bonds') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox" data-filter="investment_opportunities_mutual_bonds"
                                            <?= isset($_GET['investment_opportunities_mutual_bonds']) ? 'checked' : '' ?>>
                                                <?php _e('Beleggingsfondsen', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'investment_opportunities_mutual_bonds') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox" data-filter="investment_opportunities_futures"
                                            <?= isset($_GET['investment_opportunities_futures']) ? 'checked' : '' ?>>
                                                <?php _e('Futures', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'investment_opportunities_futures') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox" data-filter="investment_opportunities_options"
                                            <?= isset($_GET['investment_opportunities_options']) ? 'checked' : '' ?>>
                                                <?php _e('Opties', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'investment_opportunities_options') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox" data-filter="investment_opportunities_etfs"
                                            <?= isset($_GET['investment_opportunities_etfs']) ? 'checked' : '' ?>>
                                                <?php _e('ETF\'s, trackers', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'investment_opportunities_etfs') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox" data-filter="investment_opportunities_turbos"
                                            <?= isset($_GET['investment_opportunities_turbos']) ? 'checked' : '' ?>>
                                                <?php _e('Turbo\'s, sprinters', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'investment_opportunities_turbos') ?>)
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <p style="margin-top:0px;"><?php _e('Tools &amp; Hulp', 'bankshopper'); ?> 
                                    <!-- <button style="margin-top: 2px !important" type="button" data-title="Lorem Ipsum" data-content="Lorem Ipsum Dolar Sit Amet" class="bs-info-button bs_tooltip">
                                        <img loading="lazy" src="/wp-content/themes/bankshopper/assets/img/info_icon_grey.svg" alt="">
                                    </button> -->
                                </p>
                                <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">

                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            data-filter="tools_online_courses"
                                            <?= isset($_GET['tools_online_courses']) ? 'checked' : '' ?>>
                                                <?php _e('Online opleidingen', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'tools_online_courses') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            data-filter="tools_technical_analysis"
                                            <?= isset($_GET['tools_technical_analysis']) ? 'checked' : '' ?>>
                                                <?php _e('Technische analyse', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'tools_technical_analysis') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            data-filter="tools_analist_reports"
                                            <?= isset($_GET['tools_analist_reports']) ? 'checked' : '' ?>>
                                                <?php _e('Analistenrapporten', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'tools_analist_reports') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            data-filter="tools_shadow_wallet"
                                            <?= isset($_GET['tools_shadow_wallet']) ? 'checked' : '' ?>>
                                                <?php _e('Schaduwportefeuille', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'tools_shadow_wallet') ?>)
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="bs_filter_checkbox uk-form">
                                        <label><input
                                            type="checkbox"
                                            data-filter="tools_autotrading"
                                            <?= isset($_GET['tools_autotrading']) ? 'checked' : '' ?>>
                                                <?php _e('Autotrading', 'bankshopper'); ?>
                                            <span class="filter_label_amount">
                                             (<?php echo count_results_for_attribute($results, 'tools_autotrading') ?>)
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <p style="margin-top:0px;"><?php _e('Aanbieder / bank', 'bankshopper'); ?></p>
                                <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                                    <?php $i = 0; $max = 10;
                                    foreach ($filter->getAllProviders() as $p): $i++; ?>
                                        <div class="bs_filter_checkbox uk-form <?php echo $i > $max && !in_array($p->id, $providers_query) ? 'initially-hidden' : ''; ?>"
                                             style="display:<?php echo $i > $max && !in_array($p->id, $providers_query) ? 'none' : 'block'; ?>;">
                                             <?php 
                                                if($i >= $max && in_array($p->id, $providers_query)){
                                                    $max = $i;
                                                }
                                             ?>
                                            <label><input
                                                        data-provider-id="<?php echo $p->id ?>" <?php echo in_array($p->id, $providers_query) ? 'checked="checked"' : '' ?>
                                                        type="checkbox"
                                                        class="provider-checkbox"><?php echo $p->name ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if($i > $max): ?>
                                    <button id="show-more"><?php _e('Toon meer', 'bankshopper'); ?></button>
                                    <button id="show-less" style="display:none;"><?php _e('Toon minder', 'bankshopper'); ?></button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="uk-width-7-10 bs_results">
                        page intro <?php // include(locate_template('template-parts/sections/page-intro.php')); ?>
                        <div class="bs_result_wrapper">
                            <div class="grid-header grid-header-result">
                            </div>

                            <?php if(empty($results)): ?>
                                <div class="bs_results_item bs_no_results_msg">
                                    <p><?php _e('We hebben geen resultaten gevonden die aan je criteria voldoen.', 'bankshopper'); ?></p>
                                </div>
                            <?php endif; ?>                

                            <?php foreach ($results as $i => $provider):
                            $direct_link = 'javascript:void(0)';
                            if ((('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) || $provider->website_url_nl)) {
                                $outlink = ('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) ? $provider->website_url_fr : $provider->website_url_nl;
                                $direct_link = "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $provider->name . "','position': 'Top " . ($i + 1) ."'}, '" . $outlink . "');";
                            }
                            ?>
                                
                                <?php
                                $review_score = Review::get_ratings($provider->get_reviews()); ?>
                                <!-- <div class="bs_results_item bs_results_item--brokers" style="<?= $provider->{'offer_'.ICL_LANGUAGE_CODE} != '' ? 'height:207px;' : '' ?>"> -->
                                <div class="bs_results_item bs_results_item--brokers">
                                    <div class="uk-grid bs_desktop_results">
                                        <div class="uk-width-2-10 bs_result_logo bs_result_logo--brokers" style="padding-left: 28px;">
                                            <div class="wrapper-logo-brokers">
                                                <?php (ICL_LANGUAGE_CODE == 'nl' && $provider->website_url_nl != '') || (ICL_LANGUAGE_CODE == 'fr' && $provider->website_url_fr != '') ? $style = 'cursor:pointer' : $style = 'cursor: auto !important' ?>
                                                <div class="bs_result_logo_container bs_result_logo_container--brokers" style="<?php echo $style ?>" onclick="<?php echo $direct_link; ?>">
                                                    <?php if ($i < 3): ?>
                                                        <img src="<?php echo $provider->logo_url ?>" alt="<?php echo $provider->name ?>">
                                                    <?php else:?>
                                                        <img loading="lazy" src="<?php echo $provider->logo_url ?>" alt="<?php echo $provider->name ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="bs_compare_checkbox bs_compare_checkbox--brokers uk-form" style="    margin-left: 42px;">
                                                    <label>
                                                        <input class="compare-provider" data-logo-url="<?php echo $provider->logo_url ?>" data-transaction-costs="<?php echo format_euro_decimals($provider->transaction_costs) ?>" data-provider-id="<?php echo $provider->id ?>" type="checkbox"><?php _e('Vergelijken', 'bankshopper'); ?>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="uk-width-6-10 bs_result_data bs_result_data--brokers">
                                            <div class="bs_data_block-wr bs_data_block-wr--brokers">
                                            <p class="bs_result_product_name bs_result_product_name--brokers" style="<?php echo $style ?>; margin-bottom:14px;" onclick="<?php echo $direct_link; ?>"><span><?php echo $provider->name; ?></span>
                                                <?= ($provider->account_type_online_broker ? ' - ' . __('Online broker', 'bankshopper') : '').($provider->account_type_security_account ? ' - ' . __('Effectenrekening', 'bankshopper') : ''); ?></p>
                                                <ul class="green-notice-list" style="">
                                                    <?php
                                                        $list_items = json_decode($provider->{'list_items_'.ICL_LANGUAGE_CODE});
                                                        foreach($list_items as $l): ?>
                                                            <?php 
                                                            if($l == ''){ 
                                                                continue; 
                                                            }?>
                                                            <li><img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/check_round.svg" alt=""><?= $l ?></li>
                                                    <?php endforeach; ?>                                                   
                                                </ul>
                                            </div>
                                            <div class="bs_data_block-wr bs_data_block-wr_costs--brokers">
                                                <!--<div class="bs_data_block bs_data_block--brokers" style="<?php echo $style ?>" onclick="checkTarget(event, '<?php echo ICL_LANGUAGE_CODE == 'fr' ? $provider->website_url_fr : $provider->website_url_nl; ?>')">
                                                    <span class="bs_data_name">
                                                        <?php _e('transactiekosten', 'bankshopper'); ?>
                                                        <button type="button" data-title="<?php _e('Transactiekosten', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Dit is het bedrag dat je betaald aan de broker indien je een beursorder plaatst van €5.000. Naarmate het onderbedrag hoger wordt, nemen de kosten ook toe. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                        </button>
                                                    </span>
                                                    <span class="bs_data_value"><?= format_euro_decimals($provider->transaction_costs)?>&nbsp;<sup><?= __('v/a', 'bankshopper') ?></sup></span>
                                                </div> -->
                                            </div>
                                        </div>
                                        <div class="uk-width-2-10 bs_result_action bs_result_action--brokers">
                                            <p class="review--brokers">
                                                <?php if (count($provider->get_reviews()) > 0): ?>
                                                    <span class="bs__list_review_amount"><?php echo count($provider->get_reviews()) > 0 ? __('Productscore', 'bankshopper') : ''; ?></span>
                                                    <span class="bs__review_score"><?php echo format_score($review_score['overall']) ?></span>
                                                <?php endif; ?>
                                            </p>
                                            <!-- <p>
                                                <span class="bs__list_review_amount">Productscore</span>
                                                <span class="bs__review_score">8.5</span>
                                            </p> -->
                                            <?php (('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) || $provider->website_url_nl) ? $button_name = 'Ga verder' : $button_name = 'Niet beschikbaar' ?>
                                            <button style="<?php echo $style ?>" onclick="<?php echo $direct_link; ?>"
                                                    class="bs__continue_btn <?php echo (('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) || $provider->website_url_nl) ? '' : 'bs_button--not-available' ?>"><?php _e($button_name, 'bankshopper'); ?></button>

                                            <button class="bs__more_info_btn"><?php _e('Meer info', 'bankshopper'); ?></button>
                                        </div>
                                    </div>

                                    <div class="uk-grid bs__mobile_results bs__mobile_results--brokers">

                                        <div class="mobile-result-title" style="cursor: pointer" onclick="<?php echo $direct_link; ?>">
                                            <p class="bs_result_product_name"><span><?php echo $provider->name ?></span><?= ($provider->account_type_online_broker ? ' - ' . __('Online broker', 'bankshopper') : '').($provider->account_type_security_account ? ' - ' . __('Effectenrekening', 'bankshopper') : ''); ?></p>
                                        </div>                                    

                                        <div class="bs__mobile_results--brokers-data">
                                            <div class="brokers-mobile-logo">
                                                <?php (('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) || $provider->website_url_nl) ? $style = 'cursor:pointer' : $style = 'cursor: auto !important' ?>
                                                <div class="bs_result_logo_container bs_result_logo_container--brokers" style="<?php echo $style ?>" onclick="<?php echo $direct_link; ?>">
                                                    <?php if ($i < 2): ?>
                                                        <img src="<?php echo $provider->logo_url ?>" alt="<?php echo $provider->name ?>">
                                                    <?php else: ?>
                                                        <img loading="lazy" src="<?php echo $provider->logo_url ?>" alt="<?php echo $provider->name ?>">
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="brokers-mobile-value">
                                                <!-- <div class="bs_data_block bs_data_block--brokers" style="<?php echo $style ?>" onclick="checkTarget(event, '<?php echo (('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) || $provider->website_url_nl) ?>')">
                                                    <span class="bs_data_name">
                                                        <?php _e('transactiekosten', 'bankshopper'); ?>
                                                        <button type="button" data-title="<?php _e('Transactiekosten', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Dit is het bedrag dat je betaald aan de broker indien je een beursorder plaatst van €5.000. Naarmate het onderbedrag hoger wordt, nemen de kosten ook toe. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                    </span>
                                                    <span class="bs_data_value"><?= format_euro_decimals($provider->transaction_costs)?>&nbsp;<sup><?= __('v/a', 'bankshopper') ?></sup></span>
                                                </div> -->
                                            </div>
                                        </div>

                                        <div class="bs__mobile_results--brokers-perks">
                                            <ul class="green-notice-list" style="">
                                                <?php
                                                    $list_items = json_decode($provider->{'list_items_'.ICL_LANGUAGE_CODE});
                                                    foreach($list_items as $l): ?>
                                                        <?php 
                                                        if($l == ''){ 
                                                            continue; 
                                                        }?>
                                                        <li><img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/check_round.svg" alt=""><?= $l ?></li>
                                                <?php endforeach ?> 
                                            </ul>
                                        </div>

                                        <div class="bs_result_action bs_result_action--brokers">
                                            <?php (('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) || $provider->website_url_nl) ? $button_name = 'Ga verder' : $button_name = 'Niet beschikbaar' ?>
                                            <button onclick="<?php echo $direct_link; ?>"
                                                    class="bs__continue_btn <?php echo (('fr' == ICL_LANGUAGE_CODE && $provider->website_url_fr) || $provider->website_url_nl) ? '' : 'bs_button--not-available' ?>"><?php _e($button_name, 'bankshopper'); ?></button>
                                            <button class="bs__more_info_btn"><?php _e('Meer info', 'bankshopper'); ?></button>
                                        </div>
                                    </div>

                                    <div class="bs__more_info_tabs bs__desktop_info_tabs">
                                        <ul class="uk-tab bs__tab_data_links">
                                            <li data-bs-tab="tab_1"
                                                class="bs__active_tab"><?php _e('Productkenmerken', 'bankshopper'); ?></li>
                                            <li data-bs-tab="tab_2"><?php _e('Kosten', 'bankshopper'); ?></li>
                                            <li data-bs-tab="tab_3"><?php _e('Beleggingsopties', 'bankshopper'); ?></li>
                                        </ul>
                                        <div class="bs__tabs_data_content">
                                            <div class="bs__content_tab bs__active_content_tab" data-bs-content-tab="tab_1">
                                                <h3><?php _e('Overzicht', 'bankshopper'); ?></h3>
                                                <hr>
                                                <p>
                                                    <span><?php _e('Ervaring', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Ervaring', 'bankshopper'); ?>"
                                                            data-content="<?php echo _e('Voor welk ervaringsniveau is deze aanbieder geschikt? Wij kijken bijvoorbeeld naar; online tools, trainingen en gemak van het platform.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php if($provider->experience_beginner && $provider->experience_advanced): ?>
                                                        <? _e('Beginnend belegger & ervaren belegger', 'bankshopper') ?>
                                                    <?php elseif($provider->experience_beginner): ?>
                                                        <? _e('Beginnend belegger', 'bankshopper') ?>
                                                    <?php elseif($provider->experience_advanced): ?>
                                                        <? _e('Ervaren belegger', 'bankshopper') ?>
                                                    <?php else: ?>
                                                            -
                                                    <?php endif; ?>
                                                    
                                                </p>
                                                <p>
                                                    <span><?php _e('Bankvergunning', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Bankvergunning', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Beschikt deze aanbieder over een bankvergunning? Indien je cash geld aanhoudt op de rekening, valt dit dan onder het depositogarantiestelsel? Bij een eventueel faillissement van de aanbieder is je cash geld tot €100.000 gewaarborgd.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->has_banking_license) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Klantenservice BE', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Klantenservice BE', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Heeft deze aanbieder een Belgische of Nederlandstalige klantenservice om je bij te staan in geval van vragen?', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" ="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->has_belgian_cs) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Zichtrekening verplicht', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Zichtrekening verplicht', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Bij sommige aanbieders moet je verplicht een zichtrekening openen. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->current_account_mandatory) ?>
                                                </p>
                                                <h3><?php _e('Tools &amp; Hulp', 'bankshopper'); ?></h3>
                                                <hr>
                                                <p>
                                                    <span><?php _e('Vermogensbeheer', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Vermogensbeheer', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Verschillende banken en brokers bieden vermogensbeheer aan. Je effecten worden dan beheerd door experts. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->tools_asset_management) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Online opleidingen', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Online opleidingen', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Een opleidingscentrum waar je als belegger uitleg en tips krijgt over het beleggen van je geld. Bijvoorbeeld met webinars en video´s over beleggen. Zo leer je snel hoe je kan beleggen of leer je over nieuwe beleggingsstrategieën.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->tools_online_courses) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Technische analyse tool', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Technische analyse', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Technische analyse wordt veel gebruikt in de beurshandel in een poging om de toekomstige waarde van aandelen op korte termijn te voorspellen, zowel voor professionele als niet-professionele handelaren.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->tools_technical_analysis) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Analistenrapporten', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Analistenrapporten', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Koop en verkoop adviezen van analisten van professionele bedrijven over specifieke aandelen. Zo krijg je een beeld hoe de markt tegen een bepaald aandeel aankijkt. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->tools_analist_reports) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Schaduwportefeuille', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Schaduwportefeuille', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Een portefeuille waaarmee je kan oefenen of beleggingsproducten kan volgen. Je belegt hierin met virtueel geld. Dit kan bijvoorbeeld ook gebruikt worden om een bepaalde beleggingsstrategie te testen.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->tools_shadow_wallet) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Autotrading', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Autotrading', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Kies een professionele belegger en volg automatisch zijn portefeuille. Dat is autotrading. Je kiest en volgt direct de strategie van die belegger. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->tools_autotrading) ?>
                                                </p>
                                                <h3><?php _e('Transactie mogelijkheden', 'bankshopper'); ?></h3>
                                                <hr>
                                                <p>
                                                    <span><?php _e('Telefonische orders', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Telefonische orders', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Kan je ook transactie-orders geven via de telefoon? Vaak zijn hier dan wel extra kosten aan verbonden.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->orders_by_phone) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Online handelsplatform', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Online handelsplatform', 'bankshopper'); ?>"
                                                            data-content="<?php _e("Kan je online, op ieder moment van de dag (zelfs 's nachts) een transactie-order geven via de website of webapplicatie?", 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->online_trading_platform) ?>
                                                </p>
                                                
                                                <p>
                                                    <span><?php _e('Mobiele app', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Mobiele app', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Kan je via een App op de telefoon je portefeuille bekijken en beheren? ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->has_mobile_app) ?>
                                                </p>
                                                
                                            </div>
                                            <div class="bs__content_tab " data-bs-content-tab="tab_2">
                                                <h3><?php _e('Kosten', 'bankshopper'); ?></h3>
                                                <hr>
                                                <p>
                                                    <span><?php _e('Prijscategorie', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Prijscategorie', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Rekent deze aanbieder hoge of lage tarieven? Denk daarbij aan tarieven voor producten als: aandelen, obligaties, fondsen, futures, opties, trackers en sprinters.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo price_category_to_text($provider->price_category) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Minimum inleg', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Minimum inleg', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Het bedrag dat je minimaal moet inleggen bij het openen van een rekening', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?= $provider->minimum_starting_assets > 0 ? format_euro($provider->minimum_starting_assets) : __('Geen minimum startkapitaal', 'bankshopper') ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Bewaarloon', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Bewaarloon', 'bankshopper'); ?>"
                                                            data-content="<?php _e('De bewaarloon zijn de kosten die door een aanbieder voor het bewaren van effecten in rekening worden gebracht.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?= $provider->custody_fee > 0 ? format_euro($provider->custody_fee) : __('Gratis', 'bankshopper') ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Transfer van inkomende effecten', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Transfer van inkomende effecten', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Wanneer je bij een nieuwe broker je effecten onderbrengt, kan de aanbieder kosten berekenen. In de meeste gevallen is de transfer van inkomende effecten volledig gratis.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?= $provider->incoming_effects_transfer > 0 ? format_euro_decimals($provider->incoming_effects_transfer) : __('Gratis', 'bankshopper') ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Transfer van uitgaande effecten', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Transfer van uitgaande effecten', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Wanneer je vertrekt bij een broker gaat de portefeuille met je mee. De kosten voor transfer van effecten staan hier per lijn. Let op: Deze kosten kunnen hoog oplopen.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?= $provider->outgoing_effects_transfer > 0 ? format_euro_decimals($provider->outgoing_effects_transfer) : __('Gratis', 'bankshopper') ?>
                                                </p>
                                                <?php if($provider->{'prices_pdf_'.ICL_LANGUAGE_CODE} != ''): ?>
                                                <p>
                                                    <span><?php _e('Tarievenlijst', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Tarieflijst', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Bekijk hier de tarievenlijst van de aanbieder zoals deze door de aanbieder zelf gepresenteerd zijn.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/pdf.png" style="height:21px;"
                                                            alt="">
                                                    <a target="_blank" href="<?= $provider->{'prices_pdf_' . ICL_LANGUAGE_CODE} ?>"><?= __('Bekijk tarieven', 'bankshopper') ?></a>
                                                </p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="bs__content_tab content_tab_description"
                                                data-bs-content-tab="tab_3">
                                                <h3><?php _e('Beleggingsmogelijkheden', 'bankshopper'); ?></h3>
                                                <hr>
                                                <p>
                                                    <span><?php _e('Aandelen', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Aandelen', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Door aandelen te kopen, investeer je in een bedrijf en word je aandeelhouder. De waarde van het aandeel schommelt naargelang de prestaties van de onderneming. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->investment_opportunities_shares) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Obligaties', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Obligaties', 'bankshopper'); ?>"
                                                            data-content="<?php _e("Een bedrijf of land dat kapitaal wil ophalen, kan hiervoor een lening aangaan bij het brede publiek. Zo'n lening wordt een obligatie genoemd. ", 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->investment_opportunities_bonds) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Beleggingsfondsen', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Beleggingsfondsen', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Bij een beleggingsfonds vertrouwen talrijke beleggers hun kapitaal toe aan een gemeenschappelijk fonds. Het opgebouwde kapitaal wordt beheerd door specialisten.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->investment_opportunities_mutual_bonds) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Futures', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Futures', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Een future is een overeenkomst om in de toekomst een onderliggende waarde te verhandelen tegen een prijs die nu overeengekomen is.', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->investment_opportunities_futures) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Opties', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Opties', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Opties geven de koper het recht aandelen te kopen (callopties) of verkopen (putopties) tegen een vastgestelde prijs en op een afgesproken tijdstip in de toekomst. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->investment_opportunities_options) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('ETF\'s, trackers', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('ETF\'s, trackers', 'bankshopper'); ?>"
                                                            data-content="<?php _e('Een tracker of ETF is een passief beheerd beleggingsfonds dat zo nauwkeurig mogelijk een index volgt. ', 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->investment_opportunities_etfs) ?>
                                                </p>
                                                <p>
                                                    <span><?php _e('Turbo\'s, sprinters', 'bankshopper'); ?></span>
                                                    <button type="button" data-title="<?php _e('Turbo\'s, sprinters', 'bankshopper'); ?>"
                                                            data-content="<?php _e("Met Turbo's of sprinters kan je met een beperkte investering extra rendement halen op een koersstijging of -daling. Dit komt door de hefboomwerking.", 'bankshopper') ?>"
                                                            class="bs-info-button bs_tooltip">
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                            alt="">
                                                    </button>
                                                    <?php echo bool_to_text($provider->investment_opportunities_turbos) ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bs__mobile_info_tabs">
                                        <div class="bs__mobile_tab">
                                            <div class="bs__mobile_tab_header">
                                                <span>
                                                    <img class="chevron-active" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_down_grey_small.png" alt="">
                                                    <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_blue_up.png" alt="">
                                                    <?php _e('Productkenmerken', 'bankshopper'); ?>
                                                </span>
                                            </div>
                                            <div class="bs__mobile_tab_content">
                                                <div class="bs__content_tab">
                                                    <h3><?php _e('Overzicht', 'bankshopper'); ?></h3>
                                                    <hr>
                                                    <p>
                                                        <span><?php _e('Ervaring', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Ervaring', 'bankshopper'); ?>"
                                                                data-content="<?php echo _e('Voor welk ervaringsniveau is deze aanbieder geschikt? Wij kijken bijvoorbeeld naar; online tools, trainingen en gemak van het platform.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php if($provider->experience_beginner && $provider->experience_advanced): ?>
                                                            <? _e('Beginnend belegger & ervaren belegger', 'bankshopper') ?>
                                                        <?php elseif($provider->experience_beginner): ?>
                                                            <? _e('Beginnend belegger', 'bankshopper') ?>
                                                        <?php elseif($provider->experience_advanced): ?>
                                                            <? _e('Ervaren belegger', 'bankshopper') ?>
                                                        <?php else: ?>
                                                                -
                                                        <?php endif; ?>
                                                        
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Bankvergunning', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Bankvergunning', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Beschikt deze aanbieder over een bankvergunning? Indien je cash geld aanhoudt op de rekening, valt dit dan onder het depositogarantiestelsel? Bij een eventueel faillissement van de aanbieder is je cash geld tot €100.000 gewaarborgd.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->has_banking_license) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Klantenservice BE', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Klantenservice BE', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Heeft deze aanbieder een Belgische of Nederlandstalige klantenservice om je bij te staan in geval van vragen?', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->has_belgian_cs) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Zichtrekening verplicht', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Zichtrekening verplicht', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Bij sommige aanbieders moet je verplicht een zichtrekening openen. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->current_account_mandatory) ?>
                                                    </p>
                                                    <h3><?php _e('Tools &amp; Hulp', 'bankshopper'); ?></h3>
                                                    <hr>
                                                    <p>
                                                        <span><?php _e('Vermogensbeheer', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Vermogensbeheer', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Verschillende banken en brokers bieden vermogensbeheer aan. Je effecten worden dan beheerd door experts. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->tools_asset_management) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Online opleidingen', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Online opleidingen', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Een opleidingscentrum waar je als belegger uitleg en tips krijgt over het beleggen van je geld. Bijvoorbeeld met webinars en video´s over beleggen. Zo leer je snel hoe je kan beleggen of leer je over nieuwe beleggingsstrategieën.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->tools_online_courses) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Technische analyse tool', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Technische analyse', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Technische analyse wordt veel gebruikt in de beurshandel in een poging om de toekomstige waarde van aandelen op korte termijn te voorspellen, zowel voor professionele als niet-professionele handelaren.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->tools_technical_analysis) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Analistenrapporten', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Analistenrapporten', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Koop en verkoop adviezen van analisten van professionele bedrijven over specifieke aandelen. Zo krijg je een beeld hoe de markt tegen een bepaald aandeel aankijkt. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->tools_analist_reports) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Schaduwportefeuille', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Schaduwportefeuille', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Een portefeuille waaarmee je kan oefenen of beleggingsproducten kan volgen. Je belegt hierin met virtueel geld. Dit kan bijvoorbeeld ook gebruikt worden om een bepaalde beleggingsstrategie te testen.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->tools_shadow_wallet) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Autotrading', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Autotrading', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Kies een professionele belegger en volg automatisch zijn portefeuille. Dat is autotrading. Je kiest en volgt direct de strategie van die belegger. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->tools_autotrading) ?>
                                                    </p>
                                                    <h3><?php _e('Transactie mogelijkheden', 'bankshopper'); ?></h3>
                                                    <hr>
                                                    <p>
                                                        <span><?php _e('Telefonische orders', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Telefonische orders', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Kan je ook transactie-orders geven via de telefoon? Vaak zijn hier dan wel extra kosten aan verbonden.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->orders_by_phone) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Online handelsplatform', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Online handelsplatform', 'bankshopper'); ?>"
                                                                data-content="<?php _e("Kan je online, op ieder moment van de dag (zelfs 's nachts) een transactie-order geven via de website of webapplicatie?", 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->online_trading_platform) ?>
                                                    </p>
                                                    
                                                    <p>
                                                        <span><?php _e('Mobiele app', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Mobiele app', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Kan je via een App op de telefoon je portefeuille bekijken en beheren? ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->has_mobile_app) ?>
                                                    </p>
                                                
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bs__mobile_tab">
                                            <div class="bs__mobile_tab_header">
                                        <span>
                                            <img class="chevron-active" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_down_grey_small.png" alt="">
                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_blue_up.png" alt="">
                                            <?php _e('Kosten', 'bankshopper'); ?>
                                        </span>
                                            </div>
                                            <div class="bs__mobile_tab_content">
                                                <div class="bs__content_tab">
                                                    <h3><?php _e('Kosten', 'bankshopper'); ?></h3>
                                                    <hr>
                                                    <p>
                                                        <span><?php _e('Prijscategorie', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Prijscategorie', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Rekent deze aanbieder hoge of lage tarieven? Denk daarbij aan tarieven voor producten als: aandelen, obligaties, fondsen, futures, opties, trackers en sprinters.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo price_category_to_text($provider->price_category) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Minimum inleg', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Minimum inleg', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Het bedrag dat je minimaal moet inleggen bij het openen van een rekening', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?= $provider->minimum_starting_assets > 0 ? format_euro($provider->minimum_starting_assets) : __('Geen minimum startkapitaal', 'bankshopper') ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Bewaarloon', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Bewaarloon', 'bankshopper'); ?>"
                                                                data-content="<?php _e('De bewaarloon zijn de kosten die door een aanbieder voor het bewaren van effecten in rekening worden gebracht.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?= $provider->custody_fee > 0 ? format_euro($provider->custody_fee) : __('Gratis', 'bankshopper') ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Transfer van inkomende effecten', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Transfer van inkomende effecten', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Wanneer je bij een nieuwe broker je effecten onderbrengt, kan de aanbieder kosten berekenen. In de meeste gevallen is de transfer van inkomende effecten volledig gratis.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?= $provider->incoming_effects_transfer > 0 ? format_euro($provider->incoming_effects_transfer) : __('Gratis', 'bankshopper') ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Transfer van uitgaande effecten', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Transfer van uitgaande effecten', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Wanneer je vertrekt bij een broker gaat de portefeuille met je mee. De kosten voor transfer van effecten staan hier per lijn. Let op: Deze kosten kunnen hoog oplopen.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?= $provider->outgoing_effects_transfer > 0 ? format_euro($provider->outgoing_effects_transfer) : __('Gratis', 'bankshopper') ?>
                                                    </p>
                                                    <?php if($provider->prices_pdf != ''): ?>
                                                    <p>
                                                        <span><?php _e('Tarievenlijst', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Tarieflijst', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Bekijk hier de tarievenlijst van de aanbieder zoals deze door de aanbieder zelf gepresenteerd zijn.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/pdf.png" style="height:21px;"
                                                                alt="">
                                                        <a target="_blank" href="<?= $provider->prices_pdf ?>"><?= __('Bekijk tarieven', 'bankshopper') ?></a>
                                                    </p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bs__mobile_tab">
                                            <div class="bs__mobile_tab_header">
                                        <span>
                                            <img class="chevron-active" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_down_grey_small.png" alt="">
                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_blue_up.png" alt="">
                                            <?php _e('Beleggingsmogelijkheden', 'bankshopper'); ?>
                                        </span>
                                            </div>
                                            <div class="bs__mobile_tab_content content_tab_description">
                                                <div class="bs__content_tab">
                                                    <h3><?php _e('Beleggingsmogelijkheden', 'bankshopper'); ?></h3>
                                                    <hr>
                                                    <p>
                                                        <span><?php _e('Aandelen', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Aandelen', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Door aandelen te kopen, investeer je in een bedrijf en word je aandeelhouder. De waarde van het aandeel schommelt naargelang de prestaties van de onderneming. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->investment_opportunities_shares) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Obligaties', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Obligaties', 'bankshopper'); ?>"
                                                                data-content="<?php _e("Een bedrijf of land dat kapitaal wil ophalen, kan hiervoor een lening aangaan bij het brede publiek. Zo'n lening wordt een obligatie genoemd. ", 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->investment_opportunities_bonds) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Beleggingsfondsen', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Beleggingsfondsen', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Bij een beleggingsfonds vertrouwen talrijke beleggers hun kapitaal toe aan een gemeenschappelijk fonds. Het opgebouwde kapitaal wordt beheerd door specialisten.', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->investment_opportunities_mutual_bonds) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Futures', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Futures', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Een future is een overeenkomst om in de toekomst een onderliggende waarde te verhandelen tegen een prijs die nu overeengekomen is. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->investment_opportunities_futures) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Opties', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Opties', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Opties geven de koper het recht aandelen te kopen (callopties) of verkopen (putopties) tegen een vastgestelde prijs en op een afgesproken tijdstip in de toekomst. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->investment_opportunities_options) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('ETF\'s, trackers', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('ETF\'s, trackers', 'bankshopper'); ?>"
                                                                data-content="<?php _e('Een tracker of ETF is een passief beheerd beleggingsfonds dat zo nauwkeurig mogelijk een index volgt. ', 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->investment_opportunities_etfs) ?>
                                                    </p>
                                                    <p>
                                                        <span><?php _e('Turbo\'s, sprinters', 'bankshopper'); ?></span>
                                                        <button type="button" data-title="<?php _e('Turbo\'s, sprinters', 'bankshopper'); ?>"
                                                                data-content="<?php _e("Met Turbo's of sprinters kan je met een beperkte investering extra rendement halen op een koersstijging of -daling. Dit komt door de hefboomwerking.", 'bankshopper') ?>"
                                                                class="bs-info-button bs_tooltip">
                                                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/info_icon_grey.svg"
                                                                alt="">
                                                        </button>
                                                        <?php echo bool_to_text($provider->investment_opportunities_turbos) ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <?php if ($provider->{'offer_' . ICL_LANGUAGE_CODE}): ?>
                                        <div class="bs__result_discount_banner bs__result_discount_banner--brokers">
                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/thunder.svg" alt=""><p><span><?php _e('Actie', 'bankshopper') ?>:&nbsp</span> <?php echo $provider->{'offer_' . ICL_LANGUAGE_CODE} ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script id="placeholder" type="text/template">
            <div class="bs_compare_selected">
                <button class="bs_compare_remove" data-provider-id="{provider_id}"><img
                            src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/remove_selection.png" alt="">
                </button>
                <div class="bs_compare_seleced_logo">
                    <img src="{logo_src}">
                </div>
                <div class="bs_compare_selected_info">
                    {tc_src}
                </div>
            </div>
        </script>
        <script id="placeholder_empty" type="text/template">
            <div class="bs_compare_selection_empty"></div>
        </script>
        <div class="bs_wrapper_compare_selection" style="display:none;">
            <div class="bs_compare_selection">
                <div class="bs_compare_selection_empty"></div>
                <div class="bs_compare_selection_empty"></div>
                <div class="bs_compare_selection_empty"></div>
                <button type="button" style="border: none;" disabled="disabled" class="bs_compare_button"><?php _e('Vergelijken', 'bankshopper') ?></button>
            </div>
        </div>
         <?php
        $filter = get_post_meta(get_the_ID(), 'bank-filter', true);
        $tabel = get_post_meta(get_the_ID(), 'bank-tabel', true);
        $subtitle = get_field('subtitle');

	    ?>
        <div class="wrapper-icons">
            <div class="uk-container uk-container-center page-icons page-icons--brokers">
                <?php get_template_part('template-parts/components/search-bar-broker'); ?>
            </div>
        </div>

        <div class="wrapper-page-content">
            <div class="uk-container uk-container-center container-page-content">
                <div class="uk-grid mobile_col_reverse">
                    <div class="uk-width-medium-7-10 page-content" style="padding-left:35px;">
                        sections <?php //or_template_part('sections/sections'); ?>
                    </div>
                    <div class="uk-width-medium-3-10 page-sidebar">
                        <div class="sidebar-advantages">
                            <h2><?php _e('Voordelen', 'bankshopper'); ?>
                                <span><?php _e('Bankshopper', 'bankshopper'); ?></span></h2>
                            <hr>
                            <ul>
                                <li><?php _e('Volledig onafhankelijk', 'bankshopper'); ?></li>
                                <li><?php _e('Maandelijks', 'bankshopper'); ?>
                                    87.933 <?php _e('bezoekers', 'bankshopper'); ?></li>
                                <li><?php _e('Beoordeeld met een', 'bankshopper'); ?> <strong>9.5/10</strong></li>
                                <li><?php _e('Dagelijkse update rentestanden', 'bankshopper'); ?></li>
                                <li><?php _e('Compleet overzicht van alle aanbieders', 'bankshopper'); ?></li>
                            </ul>
                        </div>
                        <?php get_template_part('template-parts/components/sidebar-help'); ?>

                        <?php if ( is_active_sidebar( 'brokers' ) ) : ?>
                            <?php dynamic_sidebar( 'brokers' ); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div> 

        <?php if (defined('SHOW_LENEN_KOST_GELD')) { ?>
            <div id="credit-warning" class="uk-block">
                <div class="uk-container uk-container-center">
                    <div class="uk-grid">
                        <div class="uk-width-1-1 uk-text-center">
                            <p><?php _e('Let op, geld lenen kost geld', 'bankshopper'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

        <script>
            jQuery(document).ready(function($){

                var windowWidth = $(window).width();
                function mobile_settings() {
                    if(windowWidth < 992){
                        $('.bs_filters_top').addClass('mobile_filters');
                    }
                }

                mobile_settings();
                function checkSize(){
                    $('.bs__result_discount_banner--brokers p').each(function(){
                        if($(this).height() > 18){
                            $(this).parent().find('img').css('align-self', 'flex-start');
                        } else{
                            $(this).parent().find('img').css('align-self', 'center');
                        }
                    });
                }
                checkSize();
                $(window).resize(function(){
                    mobile_settings();
                    checkSize();
                });

                $('.mobile_filters').on('click', function(){
                    $('.bs_filters_list').slideToggle(200);
                });
            });
        </script>
        <script>
            function checkTarget(e, url){
                e = e || window.event;
                var target = e.target || e.srcElement;
                if( url != ''){
                    if(target.tagName != 'IMG'){
                        window.open( url );
                    }
                }
            }

            jQuery(document).ready(function ($) {

                var hasFilters = <?php echo isset($_GET['amount']) && $_GET['amount'] ? 'true' : 'false' ?>;
                if ($(window).width() < 992) {
                    var resultWrapper = $('.bs_result_wrapper').first().find('.grid-header');
                    resultWrapper.after($('.bs_filters'));

                    if (hasFilters) {
                        setTimeout(function () {
                            resultWrapper.get(0).scrollIntoView({
                                behavior: 'smooth',
                                block: 'start',
                                inline: 'start'
                            })
                        }, 100)
                    }
                }

	            jQuery('input[type="range"]').rangeslider({
		            polyfill: false,
	            });
               
                $('.bs__more_info_btn').on('click', function(){
		            // Toggle button text
		            $(this).text(function(i, text){
		                return text === "<?= __('Meer info', 'bankshopper') ?>" ? "<?= __('Minder info', 'bankshopper') ?>" : "<?= __('Meer info', 'bankshopper') ?>";
		            });

		            // Add class to determine wich block is active (desktop and mobile view)
		            $(this).parents('.bs_results_item').find('.bs__more_info_tabs').toggleClass('bs_active_tab_group');
		            $(this).parents('.bs_results_item').find('.bs__mobile_info_tabs').toggleClass('bs_active_tab_group');

		            if($(window).width() > 550){
		                $(this).parents('.bs_results_item').find('.bs__more_info_tabs').toggle();
		                $(this).parents('.bs_results_item').toggleClass('auto_height');
		                $(this).parents('.bs_results_item').find('.bs__mobile_info_tabs').hide();
		            } else{
		                $(this).parents('.bs_results_item').find('.bs__mobile_info_tabs').toggle();
		                $(this).parents('.bs_results_item').find('.bs__more_info_tabs').hide();
		            }
	            });

                var delay = null;
                var timeout = 1200;
                var provider_ids = <?php echo json_encode($providers_query) ?>;
                function loadResults() {
                    $('.bs_results_item').hide();
                    $('.bs_results').append('<div class="bs_results_item loading_container"><img class="load_animation" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/ball_animation.svg"/><p class="loading"><?php _e('We maken een nieuwe vergelijking voor je', 'bankshopper'); ?></p></div>');

                    var root = location.protocol + '//' + location.host + location.pathname;
                    var params = getSearchParameters();
                    
                    $.each($('.bs_filters input[type=checkbox]'), function(i, e){
                        if($(e).is(':checked')){
                            params[$(e).attr('data-filter')] = 1;
                        }else{
                            delete params[$(e).attr('data-filter')];
                        }
                    });
                    
                    if (provider_ids.length > 0) {
                        params.providers = provider_ids.join(',');
                        console.log(params.providers);
                    } else {
                        delete params.providers;
                    }
                    window.location.href = root + '?' + searchParametersToQueryString(params);
                }

                $('.bs__result_sort_by').change(function () {
                    clearTimeout(delay);
                    delay = setTimeout(loadResults, timeout);
                });

                $('.bs_filters input[type=checkbox]').change(function () {
                    clearTimeout(delay);
                    delay = setTimeout(loadResults, timeout);
                });
                
                $('#show-more').click(function () {
                    $('.bs_filter_checkbox.uk-form').show();
                    $(this).hide();
                    $('#show-less').show();
                });

                $('#show-less').click(function () {
                    $('.bs_filter_checkbox.uk-form.initially-hidden').hide();
                    $(this).hide();
                    $('#show-more').show();
                });

                $('.provider-checkbox').change(function () {
                    let id = parseInt($(this).attr('data-provider-id'));
                    if ($(this).is(":checked")) {
                        if (provider_ids.indexOf(id) === -1) {
                            provider_ids.push(id);
                        }
                    } else {
                        if (provider_ids.indexOf(id) !== -1) {
                            provider_ids.splice(provider_ids.indexOf(id), 1);
                        }
                    }
                    clearTimeout(delay);
                    delay = setTimeout(loadResults, timeout);
                });

                var provider_compare_ids = [];

                $('.compare-provider').change(function () {
                    let id = $(this).attr('data-provider-id');
                    let logo = $(this).attr('data-logo-url');
                    let tc = $(this).attr('data-transaction-costs');
                    if ($(this).is(':checked')) {
                        add_provider_to_compare(id, logo, tc);
                    } else {
                        remove_provider_to_compare(id);
                    }
                    init_comparison_bar();
                });

                $('.compare-provider').each(function () { 
                    let id = $(this).attr('data-provider-id');
                    let logo = $(this).attr('data-logo-url');
                    let tc = $(this).attr('data-transaction-costs');
                    if ($(this).is(':checked')) {
                        add_provider_to_compare(id, logo, tc);
                    };
                    init_comparison_bar();
                }); 

                function init_comparison_bar(){
                    if (provider_compare_ids.length == 3) {
                        $('.compare-provider').each(function () {
                            if (!$(this).is(':checked')) {
                                $(this).attr('disabled', 'disabled');
                                $(this).parent().css('color', '#666');
                            }
                        });
                    } else {
                        $('.compare-provider').removeAttr('disabled');
                        $('.compare-provider').parent().css('color', '#212121');
                    }
                    $('.bs_compare_selection').html('');

                    $(provider_compare_ids).each(function (i, x) {
                        add_to_comparison(x.logo_url, x.tc, x.id);
                    });

                    for (var i = 0; i < (3 - provider_compare_ids.length); i++) {
                        add_empty_to_comparison();
                    }
                    if(provider_compare_ids.length == 1){
                        $('.bs_compare_selection').append('<span class="bs_compare_error"><?php _e('Kies nog een product om te kunnen vergelijken', 'bankshopper') ?></span>');
                    } else{
                        $('.bs_compare_selection').append('<button type="button" style="border: none;" class="bs_compare_button"><?php _e('Vergelijken', 'bankshopper') ?></button>');
                    }
                }

                function add_provider_to_compare(id, logo_url, tc) {
                    $('.bs_wrapper_compare_selection').show();
                    if (provider_compare_ids.length < 3) {
                        provider_compare_ids.push({
                            id: id,
                            logo_url: logo_url,
                            tc: tc
                        });
                    }
                }

                function remove_provider_to_compare(id) {
                    provider_compare_ids = provider_compare_ids.filter(function(x){
                        return x.id !== id;
                    });
                    if(provider_compare_ids.length == 0){
                        $('.bs_wrapper_compare_selection').hide();
                    }
                }

                function add_to_comparison(logo_url, tc, id) {
                    let placeholder = $('#placeholder').html().replace('{logo_src}', logo_url).replace('{tc_src}', tc).replace('{provider_id}', id);
                    $('.bs_compare_selection').append(placeholder);
                }

                function add_empty_to_comparison() {
                    $('.bs_compare_selection').append($('#placeholder_empty').html());
                }

                $(document).on('click', '.bs_compare_button', function(){
                    let params = getSearchParameters();
                    params.compare = provider_compare_ids.map(function(x){ return x.id});
                    window.location.href = '?' + searchParametersToQueryString(params)
                });

                $(document).on('click', '.bs_compare_remove', function(){
                    let provider_id = $(this).attr('data-provider-id');
                    remove_provider_to_compare(provider_id);
                    init_comparison_bar();

                    $('.compare-provider[data-provider-id="'+provider_id+'"]').prop('checked', false);
                });

            });
        </script>
        
    <?php //endif;
}?>
<script>
    function getSearchParameters() {
        var prmstr = window.location.search.substr(1);
        return prmstr != null && prmstr != "" ? transformToAssocArray(prmstr) : {};
    }

    function transformToAssocArray( prmstr ) {
        var params = {};
        var prmarr = prmstr.split("&");
        for ( var i = 0; i < prmarr.length; i++) {
            var tmparr = prmarr[i].split("=");
            params[tmparr[0]] = tmparr[1];
        }
        return params;
    }

    function searchParametersToQueryString(params){
        var keyval = [];
        for(x in params){
            keyval.push(x + '=' + params[x]);
        }
        return keyval.join('&');
    }
            
    function to_number(x){
        x = x + '';
        x = x.split('€').join('').split('&euro;').join('').split('.').join('').split(',').join('').split('-').join('').split(' ').join('');
        return parseInt(x);
    }
    
    function to_euro(x){
        x = x.toLocaleString('nl-NL', {style: 'currency', currency: 'EUR'}).split(',')[0];
        return x;
    }


</script>

<?php get_footer(); ?>