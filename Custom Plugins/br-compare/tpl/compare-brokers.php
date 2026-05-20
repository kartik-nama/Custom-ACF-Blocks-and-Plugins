<?php
/*
 * Template Name: Broker results
 */
get_header(); ?>
<?php 
 $permalink = home_url($wp->request);

 // Parse the permalink URL
 $parsed_url = parse_url($permalink);
 $path_segments = explode('/', trim($parsed_url['path'], '/'));


$plugin_dir = WP_PLUGIN_DIR . '/br-compare/';
$plugin_dir_url = plugin_dir_url(__DIR__);

require_once($plugin_dir . 'lib/filter.php');

// FIXME
$icl_language_code = ICL_LANGUAGE_CODE ? ICL_LANGUAGE_CODE : 'nl';

$providers_query = isset($_GET['providers']) ? array_map(function ($r) {
    return (int)$r;
}, explode(',', $_GET['providers'])) : [];

wp_register_style( 'brokers', $plugin_dir_url . 'assets/css/main.css', array(), null);
wp_register_script( 'rangeslider', $plugin_dir_url . 'assets/js/rangeslider.min.js', array('jquery'), null, true );
wp_register_script( 'functions', $plugin_dir_url . 'assets/js/functions.js', array('jquery'), null, true );
wp_register_script( 'brokers-compare', $plugin_dir_url . 'assets/js/ready.js', array('jquery', 'functions', 'rangeslider'), null, true );

wp_localize_script('brokers-compare', 'brokers', array(
  'plugin_dir_url' => $plugin_dir_url,
  'i18n' => array(
    'more_info' => __('Meer info', 'bankshopper'),
    'less_info' => __('Minder info', 'bankshopper'),
  ),
  'providers_query' => json_encode($providers_query),
));

wp_enqueue_script('brokers-compare');
wp_enqueue_style('brokers');

if (isset($_GET['compare'])) {
  include(__DIR__.'/compare-broker-direct-link.php');
} elseif (isset($_GET['submission_broker_id']) && (int)$_GET['submission_broker_id'] > 0) {
  if ( isset($_GET['uid']) AND preg_match('/^[0-9a-f]{8}$/', $_GET['uid'] ) ){
    include(WP_PLUGIN_DIR . '/br-compare/tpl/provider_submission_thankpage.php');
  } else {
    include(WP_PLUGIN_DIR . '/br-compare/tpl/provider_submission_form.php');
  }
} else {

  $filter_types = [];
  $filter_option =(count(get_field('filter_type'))?get_field('filter_type'):[]);
  if(isset($_GET['account_type_online_broker']) || in_array('account_type_online_broker',$filter_option)){
      $filter_types[] = 'account_type_online_broker';
  }
  if(isset($_GET['account_type_security_account']) || in_array('account_type_security_account',$filter_option)){
      $filter_types[] = 'account_type_security_account';
  }
  if(isset($_GET['tools_asset_management']) || in_array('tools_asset_management',$filter_option)){
      $filter_types[] = 'tools_asset_management';
  }
      
  $filter = new BRFilter();
  $filter->setFilterValues($providers_query);
  $filter->setFilterValuesTypes($filter_types);

  $results = $filter->getResults(isset($_GET['sort']) ? $_GET['sort'] : 'costs_asc');

   //echo json_encode([get_fields()]);
  ?>

  <section class="category-single-banner">
      <div class="container">
          <div class="breadcrumbs">
          <?php include(locate_template('template-parts/breadcrumbs.php')); ?>
          </div>
          <h1 class="h2 title"><?php echo the_title(); ?></h1>
      </div>
  </section>

  <div class="rate-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-3 bs_filters">
              <div class="bs_filters_inner">
                  <div class="bs_filters_top">
                      <?php _e('Filteren op', 'bankshopper'); ?>
                  </div>
                  <div class="bs_filters_list bs_filters_list--brokers">
                      <p><?php _e('Type aanbieder', 'bankshopper'); ?></p>
                      <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                          <div class="bs_filter_checkbox compare-checkbox">
                              <label>
                                <input type="checkbox" <?php echo (isset($_GET['account_type_online_broker'])||in_array('account_type_online_broker',$filter_option)) ? 'checked' : '' ?> data-filter="account_type_online_broker" />
                                <span class="chackbox-label filter_label_amount"><?php _e('Online brokers', 'bankshopper'); ?> (<?php echo BRFilter::getAllProvidersWithOnlineBroker() ?>)</span>
                              </label>
                          </div>
                          <div class="bs_filter_checkbox compare-checkbox">
                              <label>
                                <input type="checkbox" <?php echo (isset($_GET['account_type_security_account']) || in_array('account_type_security_account',$filter_option) ) ? 'checked' : '' ?> data-filter="account_type_security_account">
                                <span class="chackbox-label filter_label_amount"><?php _e('Effectenrekeningen', 'bankshopper'); ?> (<?php echo BRFilter::getAllProvidersWithSecurityAccount() ?>)</span>
                              </label>
                          </div>
                          <div class="bs_filter_checkbox compare-checkbox">
                              <label>
                                <input type="checkbox" data-filter="tools_asset_management" <?php echo (isset($_GET['tools_asset_management'])||in_array('tools_asset_management',$filter_option) )? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Vermogensbeheer', 'bankshopper'); ?> (<?php echo BRFilter::getAllProvidersWithAssetManagement() ?>)</span>
                              </label>
                          </div>
                      </div>
                      <p><?php _e('Ervaring', 'bankshopper'); ?></p>
                      <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                          <div class="bs_filter_checkbox compare-checkbox">
                              <label>
                                  <input type="checkbox" data-filter="experience_beginner" <?php echo isset($_GET['experience_beginner']) ? 'checked' : '' ?>>
                                  <span class="chackbox-label filter_label_amount"><?php _e('Beginnend belegger', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'experience_beginner') ?>)</span>
                              </label>    
                          </div>
                          <div class="bs_filter_checkbox compare-checkbox">
                              <label>
                                  <input type="checkbox" data-filter="experience_advanced" <?php echo isset($_GET['experience_advanced']) ? 'checked' : '' ?>>
                                  <span class="chackbox-label filter_label_amount"><?php _e('Ervaren belegger', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'experience_advanced') ?>)</span>
                              </label>
                          </div>
                      </div>
                      <p><?php _e('Beleggingsmogelijkheden', 'bankshopper'); ?> 
                          <!-- <button style="margin-top: 2px !important" type="button" data-title="Lorem Ipsum" data-content="Lorem Ipsum Dolar Sit Amet" class="bs-info-button bs_tooltip">
                              <img loading="lazy" src="/wp-content/themes/bankshopper/assets/img/info_icon_grey.svg" alt="">
                          </button> -->
                      </p>
                      <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="investment_opportunities_shares" <?php echo isset($_GET['investment_opportunities_shares']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Aandelen', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'investment_opportunities_shares') ?>)</span>
                            </label>
                          </div>
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="investment_opportunities_bonds" <?php echo isset($_GET['investment_opportunities_bonds']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Obligaties', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'investment_opportunities_bonds') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="investment_opportunities_mutual_bonds" <?php echo isset($_GET['investment_opportunities_mutual_bonds']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Beleggingsfondsen', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'investment_opportunities_mutual_bonds') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="investment_opportunities_futures" <?php echo isset($_GET['investment_opportunities_futures']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Futures', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'investment_opportunities_futures') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="investment_opportunities_options" <?php echo isset($_GET['investment_opportunities_options']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Opties', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'investment_opportunities_options') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="investment_opportunities_etfs" <?php echo isset($_GET['investment_opportunities_etfs']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('ETF\'s, trackers', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'investment_opportunities_etfs') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="investment_opportunities_turbos" <?php echo isset($_GET['investment_opportunities_turbos']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Turbo\'s, sprinters', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'investment_opportunities_turbos') ?>)</span>
                            </label>
                          </div>
                      </div>
                      <p><?php _e('Tools &amp; Hulp', 'bankshopper'); ?></p>
                      <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">

                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="tools_online_courses" <?php echo isset($_GET['tools_online_courses']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Online opleidingen', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'tools_online_courses') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="tools_technical_analysis" <?php echo isset($_GET['tools_technical_analysis']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Technische analyse', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'tools_technical_analysis') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="tools_analist_reports" <?php echo isset($_GET['tools_analist_reports']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Analistenrapporten', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'tools_analist_reports') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="tools_shadow_wallet" <?php echo isset($_GET['tools_shadow_wallet']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Schaduwportefeuille', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'tools_shadow_wallet') ?>)</span>
                            </label>
                          </div>
                          
                          <div class="bs_filter_checkbox compare-checkbox">
                            <label>
                                <input type="checkbox" data-filter="tools_autotrading" <?php echo isset($_GET['tools_autotrading']) ? 'checked' : '' ?>>
                                <span class="chackbox-label filter_label_amount"><?php _e('Autotrading', 'bankshopper'); ?> (<?php echo count_results_for_attribute($results, 'tools_autotrading') ?>)</span>
                            </label>
                          </div>
                      </div>
                      <p><?php _e('Aanbieder / bank', 'bankshopper'); ?></p>
                      <div class="bs_filter_checkboxes bs_filter_checkboxes--brokers">
                          <?php $i = 0; $max = 10;
                          foreach ($filter->getAllProviders() as $p): $i++; ?>
                              <div class="bs_filter_checkbox compare-checkbox <?php echo $i > $max && !in_array($p->id, $providers_query) ? 'initially-hidden' : ''; ?>"
                                    style="display:<?php echo $i > $max && !in_array($p->id, $providers_query) ? 'none' : 'block'; ?>;">
                                    <?php 
                                    if($i >= $max && in_array($p->id, $providers_query)){
                                        $max = $i;
                                    }
                                    ?>
                                <label>
                                    <input data-provider-id="<?php echo $p->id ?>" <?php echo in_array($p->id, $providers_query) ? 'checked="checked"' : '' ?> type="checkbox" class="provider-checkbox" />
                                    <span class="chackbox-label"><?php echo $p->name ?></span>
                                </label>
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
          <div class="col-lg-9 bs_results">
            <div class="bs_result_wrapper">
                <?php if(empty($results)): ?>
                    <div class="bs_results_item bs_no_results_msg">
                        <p><?php _e('We hebben geen resultaten gevonden die aan je criteria voldoen.', 'bankshopper'); ?></p>
                    </div>
                <?php endif; ?>                

                <?php foreach ($results as $i => $provider):
                $direct_link = 'javascript:void(0)';
                if ((('fr' == $icl_language_code && $provider->website_url_fr) || $provider->website_url_nl)) {
                    $outlink = ('fr' == $icl_language_code && $provider->website_url_fr) ? $provider->website_url_fr : $provider->website_url_nl;
                    // $direct_link = "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $provider->name . "','position': 'Top " . ($i + 1) ."'}, '" . $outlink . "');";
                    $direct_link = "javascript:window.open('" . $outlink . "', '_blank');";
                }
                ?>
                    
                    <?php $review_score = BRReview::get_ratings($provider->get_reviews()); ?>
                    <div class="bs_results_item bs_results_item--brokers">

                        <div class="container">
                          <div class="row">
                            <div class="col-md-12">
                              <p class="bs_result_product_name bs_result_product_name--brokers" onclick="<?php echo $direct_link; ?>"><span><?php echo $provider->name; ?></span>
                                <?php echo ($provider->account_type_online_broker ? ' - ' . __('Online broker', 'bankshopper') : '').($provider->account_type_security_account ? ' - ' . __('Effectenrekening', 'bankshopper') : ''); ?>
                              </p>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-2 bs_result_logo bs_result_logo--brokers">
                                <div class="wrapper-logo-brokers">
                                    <?php ($icl_language_code == 'nl' && $provider->website_url_nl != '') || ($icl_language_code == 'fr' && $provider->website_url_fr != '') ? $style = 'cursor:pointer' : $style = 'cursor: auto !important' ?>
                                    <div class="bs_result_logo_container bs_result_logo_container--brokers" style="<?php echo $style ?>" onclick="<?php echo $direct_link; ?>">
                                        <?php if ($i < 3): ?>
                                            <img src="<?php echo $provider->logo_url ?>" alt="<?php echo $provider->name ?>">
                                        <?php else:?>
                                            <img loading="lazy" src="<?php echo $provider->logo_url ?>" alt="<?php echo $provider->name ?>">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 bs_result_data bs_result_data--brokers">
                                <div class="bs_data_block-wr bs_data_block-wr--brokers">
                                    <ul class="green-notice-list" style="">
                                        <?php
                                            $list_items = json_decode($provider->{'list_items_'.$icl_language_code});
                                            foreach($list_items as $l): ?>
                                                <?php 
                                                if($l == ''){ 
                                                    continue; 
                                                }?>
                                                <li><img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/check_round.svg" alt=""><?php echo $l ?></li>
                                        <?php endforeach; ?>                                                   
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-3 bs_compare_wrapper">
                              <div class="bs_compare_checkbox bs_compare_checkbox--brokers uk-form">
                                  <label>
                                      <input class="compare-provider" data-logo-url="<?php echo $provider->logo_url ?>" data-transaction-costs="<?php echo format_euro_decimals($provider->transaction_costs) ?>" data-provider-id="<?php echo $provider->id ?>" type="checkbox">
                                      <span class="checkbox-label"><?php _e('Vergelijken', 'bankshopper'); ?></span>
                                  </label>
                              </div>
                            </div>
                            <div class="col-md-3 bs_result_action bs_result_action--brokers">
                              <?php if (count($provider->get_reviews()) > 0): ?>
                                <p class="review--brokers">
                                  <span class="bs__list_review_amount"><?php echo count($provider->get_reviews()) > 0 ? __('Productscore', 'bankshopper') : ''; ?></span>
                                  <span class="bs__review_score"><?php echo format_score($review_score['overall']) ?></span>
                                </p>
                              <?php endif; ?>
                              <?php (('fr' == $icl_language_code && $provider->website_url_fr) || $provider->website_url_nl) ? $button_name = __('Kies deze', 'bankshopper') : $button_name = __('Niet beschikbaar', 'bankshopper'); ?>
                              <button onclick="<?php echo $direct_link; ?>" class="bs__continue_btn <?php echo (('fr' == $icl_language_code && $provider->website_url_fr) || $provider->website_url_nl) ? '' : 'bs_button--not-available' ?>"><?php _e($button_name, 'bankshopper'); ?></button>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-md-9 bs__discount-wrapper">
                              <?php if ($provider->{'offer_' . $icl_language_code}): ?>
                                <div class="bs__result_discount_banner bs__result_discount_banner--brokers">
                                  <p><span><?php _e('Actie', 'bankshopper') ?>:&nbsp</span> <?php echo $provider->{'offer_' . $icl_language_code} ?></p>
                                </div>
                              <?php endif; ?>
                            </div>
                            <div class="col-md-3 bs__more_info_wrapper">
                              <button class="bs__more_info_btn"><?php _e('Meer info', 'bankshopper'); ?></button>
                            </div>
                          </div>

                          <div class="row">
                            <div class="bs__more_info_tabs bs__desktop_info_tabs">
                                <div class="bs__tabs_data_content">
                                    <div class="bs__content_tab bs__active_content_tab" data-bs-content-tab="tab_1">
                                        <h3><?php _e('Overzicht', 'bankshopper'); ?></h3>
                                        <hr>
                                        <p>
                                            <span><?php _e('Ervaring', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Ervaring', 'bankshopper'); ?>"
                                                    data-content="<?php echo _e('Voor welk ervaringsniveau is deze aanbieder geschikt? Wij kijken bijvoorbeeld naar; online tools, trainingen en gemak van het platform.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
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
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->has_banking_license) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Klantenservice BE', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Klantenservice BE', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Heeft deze aanbieder een Belgische of Nederlandstalige klantenservice om je bij te staan in geval van vragen?', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" ="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->has_belgian_cs) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Zichtrekening verplicht', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Zichtrekening verplicht', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Bij sommige aanbieders moet je verplicht een zichtrekening openen. ', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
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
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->tools_asset_management) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Online opleidingen', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Online opleidingen', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Een opleidingscentrum waar je als belegger uitleg en tips krijgt over het beleggen van je geld. Bijvoorbeeld met webinars en video´s over beleggen. Zo leer je snel hoe je kan beleggen of leer je over nieuwe beleggingsstrategieën.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->tools_online_courses) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Technische analyse tool', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Technische analyse', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Technische analyse wordt veel gebruikt in de beurshandel in een poging om de toekomstige waarde van aandelen op korte termijn te voorspellen, zowel voor professionele als niet-professionele handelaren.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->tools_technical_analysis) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Analistenrapporten', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Analistenrapporten', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Koop en verkoop adviezen van analisten van professionele bedrijven over specifieke aandelen. Zo krijg je een beeld hoe de markt tegen een bepaald aandeel aankijkt. ', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->tools_analist_reports) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Schaduwportefeuille', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Schaduwportefeuille', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Een portefeuille waaarmee je kan oefenen of beleggingsproducten kan volgen. Je belegt hierin met virtueel geld. Dit kan bijvoorbeeld ook gebruikt worden om een bepaalde beleggingsstrategie te testen.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->tools_shadow_wallet) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Autotrading', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Autotrading', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Kies een professionele belegger en volg automatisch zijn portefeuille. Dat is autotrading. Je kiest en volgt direct de strategie van die belegger. ', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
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
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->orders_by_phone) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Online handelsplatform', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Online handelsplatform', 'bankshopper'); ?>"
                                                    data-content="<?php _e("Kan je online, op ieder moment van de dag (zelfs 's nachts) een transactie-order geven via de website of webapplicatie?", 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->online_trading_platform) ?>
                                        </p>
                                        
                                        <p>
                                            <span><?php _e('Mobiele app', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Mobiele app', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Kan je via een App op de telefoon je portefeuille bekijken en beheren? ', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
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
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo price_category_to_text($provider->price_category) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Minimum inleg', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Minimum inleg', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Het bedrag dat je minimaal moet inleggen bij het openen van een rekening', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo $provider->minimum_starting_assets > 0 ? format_euro($provider->minimum_starting_assets) : __('Geen minimum startkapitaal', 'bankshopper') ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Bewaarloon', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Bewaarloon', 'bankshopper'); ?>"
                                                    data-content="<?php _e('De bewaarloon zijn de kosten die door een aanbieder voor het bewaren van effecten in rekening worden gebracht.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo $provider->custody_fee > 0 ? format_euro($provider->custody_fee) : __('Gratis', 'bankshopper') ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Transfer van inkomende effecten', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Transfer van inkomende effecten', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Wanneer je bij een nieuwe broker je effecten onderbrengt, kan de aanbieder kosten berekenen. In de meeste gevallen is de transfer van inkomende effecten volledig gratis.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo $provider->incoming_effects_transfer > 0 ? format_euro_decimals($provider->incoming_effects_transfer) : __('Gratis', 'bankshopper') ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Transfer van uitgaande effecten', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Transfer van uitgaande effecten', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Wanneer je vertrekt bij een broker gaat de portefeuille met je mee. De kosten voor transfer van effecten staan hier per lijn. Let op: Deze kosten kunnen hoog oplopen.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo $provider->outgoing_effects_transfer > 0 ? format_euro_decimals($provider->outgoing_effects_transfer) : __('Gratis', 'bankshopper') ?>
                                        </p>
                                        <?php if($provider->{'prices_pdf_'.$icl_language_code} != ''): ?>
                                        <p>
                                            <span><?php _e('Tarievenlijst', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Tarieflijst', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Bekijk hier de tarievenlijst van de aanbieder zoals deze door de aanbieder zelf gepresenteerd zijn.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <img src="<?php echo $plugin_dir_url; ?>/assets/img/pdf.png" style="height:21px;"
                                                    alt="">
                                            <a target="_blank" href="<?php echo $provider->{'prices_pdf_' . $icl_language_code} ?>"><?php echo __('Bekijk tarieven', 'bankshopper') ?></a>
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
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->investment_opportunities_shares) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Obligaties', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Obligaties', 'bankshopper'); ?>"
                                                    data-content="<?php _e("Een bedrijf of land dat kapitaal wil ophalen, kan hiervoor een lening aangaan bij het brede publiek. Zo'n lening wordt een obligatie genoemd. ", 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->investment_opportunities_bonds) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Beleggingsfondsen', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Beleggingsfondsen', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Bij een beleggingsfonds vertrouwen talrijke beleggers hun kapitaal toe aan een gemeenschappelijk fonds. Het opgebouwde kapitaal wordt beheerd door specialisten.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->investment_opportunities_mutual_bonds) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Futures', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Futures', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Een future is een overeenkomst om in de toekomst een onderliggende waarde te verhandelen tegen een prijs die nu overeengekomen is.', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->investment_opportunities_futures) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Opties', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Opties', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Opties geven de koper het recht aandelen te kopen (callopties) of verkopen (putopties) tegen een vastgestelde prijs en op een afgesproken tijdstip in de toekomst. ', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->investment_opportunities_options) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('ETF\'s, trackers', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('ETF\'s, trackers', 'bankshopper'); ?>"
                                                    data-content="<?php _e('Een tracker of ETF is een passief beheerd beleggingsfonds dat zo nauwkeurig mogelijk een index volgt. ', 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->investment_opportunities_etfs) ?>
                                        </p>
                                        <p>
                                            <span><?php _e('Turbo\'s, sprinters', 'bankshopper'); ?></span>
                                            <button type="button" data-title="<?php _e('Turbo\'s, sprinters', 'bankshopper'); ?>"
                                                    data-content="<?php _e("Met Turbo's of sprinters kan je met een beperkte investering extra rendement halen op een koersstijging of -daling. Dit komt door de hefboomwerking.", 'bankshopper') ?>"
                                                    class="bs-info-button bs_tooltip">
                                                <img loading="lazy" src="<?php echo $plugin_dir_url; ?>/assets/img/info_icon_grey.svg"
                                                    alt="">
                                            </button>
                                            <?php echo bool_to_text($provider->investment_opportunities_turbos) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
  </div>

  <script id="placeholder" type="text/template">
      <div class="bs_compare_selected">
          <button class="bs_compare_remove" data-provider-id="{provider_id}">
            <img src="<?php echo $plugin_dir_url; ?>/assets/img/remove_selection.png" alt="">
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

  <section>
    <?= the_content()?>
  </section>

  <?php } ?>
  
  <?php get_footer(); ?>