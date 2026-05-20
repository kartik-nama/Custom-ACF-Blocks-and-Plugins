

<?php
  // FIXME
  $icl_language_code = ICL_LANGUAGE_CODE ? ICL_LANGUAGE_CODE : 'nl';

  require_once(WP_PLUGIN_DIR . '/br-compare/lib/filter.php');

  $providers_query = isset($_GET['compare']) ? array_map(function ($r) {
      return (int)$r;
  }, explode(',', $_GET['compare'])) : [];

  $filter = new BRFilter();
  $filter->setFilterValues($providers_query);
  $results = $filter->getResults(isset($_GET['sort']) ? $_GET['sort'] : 'costs_asc');
?>

<div class="bs_compare_table compare-table-section">
  <div class="container">
    <div class="breadcrumbs">
      breadcrumbs
    </div>
    <a href="javascript:history.go(-1)" class="btn-back js-back-compare"><?php _e('Back', 'bankshopper'); ?></a>
    <h1 class="h2 main-title"><?php echo the_title(); ?></h1>

    <div class="compare-table">
      
      <div class="table-row">
        <div class="table-col"></div>
        <?php for ($i = 0; $i < 3; $i++): ?>
          <?php if ($i >= count($results)): ?>
            <div class="table-col"></div>
            <?php continue; ?>
            <?php endif; ?>
          <?php 
            $provider = $results[$i];
            $direct_link = 'javascript:void(0)';
            if ((('fr' == $icl_language_code && $provider->website_url_fr) || $provider->website_url_nl)) {
                $outlink = ('fr' == $icl_language_code && $provider->website_url_fr) ? $provider->website_url_fr : $provider->website_url_nl;
                // $direct_link = "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $provider->name . "','position': 'Compare " . ($index + 1) ."'}, '" . $outlink . "');";
                $direct_link = "javascript:window.open('" . $outlink . "', '_blank');";
            }
            ($icl_language_code == 'nl' && $provider->website_url_nl != '') || ($icl_language_code == 'fr' && $provider->website_url_fr != '') ? $button_name = 'Ga verder' : $button_name = 'Niet beschikbaar';
          ?>
          <div class="table-col">
            <div class="image-block">
              <img loading="lazy" src="<?php echo $provider->logo_url ?>" alt="<?php echo $provider->name ?>">
            </div>
            <div class="bank-name"><?php echo $provider->name; ?></div>

            <a onclick="<?php echo $direct_link; ?>" class="bs__continue_btn <?php echo ($icl_language_code == 'nl' && $provider->website_url_nl != '') || ($icl_language_code == 'fr' && $provider->website_url_fr != '') ? '' : 'bs_button--not-available' ?>"><?php _e($button_name, 'bankshopper'); ?></a>
          </div>
        <?php endfor; ?>
      </div>

      <?php $rows = array(
        ['type' => 'separator', 'label' => __('Algemeen', 'bankshopper')],
        ['label' => __('Ervaren belegger', 'bankshopper'), 'key' => 'experience_advanced'],
        ['label' => __('Beginnende belegger', 'bankshopper'), 'key' => 'experience_beginner'],
        ['label' => __('Bankvergunning', 'bankshopper'), 'key' => 'has_banking_license'],
        ['label' => __('Klantenservice BE', 'bankshopper'), 'key' => 'has_belgian_cs'],
        ['label' => __('Zichtrekening verplicht', 'bankshopper'), 'key' => 'current_account_mandatory'],
        ['type' => 'separator', 'label' => __('Tools &amp; Hulp', 'bankshopper')],
        ['label' => __('Vermogensbeheer', 'bankshopper'), 'key' => 'tools_asset_management'],
        ['label' => __('Online opleidingen', 'bankshopper'), 'key' => 'tools_online_courses'],
        ['label' => __('Technische analyse tool', 'bankshopper'), 'key' => 'tools_technical_analysis'],
        ['label' => __('Analistenrapporten', 'bankshopper'), 'key' => 'tools_analist_reports'],
        ['label' => __('Schaduwportefeuille', 'bankshopper'), 'key' => 'tools_shadow_wallet'],
        ['label' => __('Autotrading', 'bankshopper'), 'key' => 'tools_autotrading'],
        ['type' => 'separator', 'label' => __('Transactie mogelijkheden', 'bankshopper')],
        ['label' => __('Telefonische orders', 'bankshopper'), 'key' => 'orders_by_phone'],
        ['label' => __('Online handelsplatformen', 'bankshopper'), 'key' => 'online_trading_platform'],
        ['label' => __('Mobiele app', 'bankshopper'), 'key' => 'has_mobile_app'],
        ['type' => 'separator', 'label' => __('Beleggingsmogelijkheden', 'bankshopper')],
        ['label' => __('Aandelen', 'bankshopper'), 'key' => 'investment_opportunities_shares'],
        ['label' => __('Obligaties', 'bankshopper'), 'key' => 'investment_opportunities_bonds'],
        ['label' => __('Beleggingsfondsen', 'bankshopper'), 'key' => 'investment_opportunities_mutual_bonds'],
        ['label' => __('Futures', 'bankshopper'), 'key' => 'investment_opportunities_futures'],
        ['label' => __('Opties', 'bankshopper'), 'key' => 'investment_opportunities_options'],
        ['label' => __('ETF\'s, trackers', 'bankshopper'), 'key' => 'investment_opportunities_etfs'],
        ['label' => __('Turbo\'s, sprinters', 'bankshopper'), 'key' => 'investment_opportunities_turbos'],
        ['type' => 'separator', 'label' => __('Kosten', 'bankshopper')],
        ['type' => 'value', 'label' => __('Prijscategorie', 'bankshopper'), 'value' => price_category_to_text($provider->price_category)],
        ['type' => 'value', 'label' => __('Minimuminleg', 'bankshopper'), 'value' => $provider->minimum_starting_assets > 0 ? format_euro($provider->minimum_starting_assets) : __('-', 'bankshopper')],
        ['type' => 'value', 'label' => __('Bewaarloon', 'bankshopper'), 'value' => $provider->custody_fee > 0 ? format_euro($provider->custody_fee) : __('Gratis', 'bankshopper')],
        ['type' => 'value', 'label' => __('Transfer van inkomende effecten', 'bankshopper'), 'value' => $provider->incoming_effects_transfer > 0 ? format_euro_decimals($provider->incoming_effects_transfer) : __('Gratis', 'bankshopper')],
        ['type' => 'value', 'label' => __('Transfer van uitgaande effecten', 'bankshopper'), 'value' => $provider->outgoing_effects_transfer > 0 ? format_euro_decimals($provider->outgoing_effects_transfer) : __('Gratis', 'bankshopper')],
        // ['type' => 'value', 'label' => __('Transactiekosten', 'bankshopper'), 'value' => format_euro_decimals($provider->transaction_costs) . '&nbsp;<sup>' . __('v/a', 'bankshopper'). '</sup>'],
      ); ?>

      <?php foreach ($rows as $row): ?>
        <?php if (isset($row['type']) && 'separator' == $row['type']): ?>
          <div class="table-row separator">
            <div class="table-col"><?php echo $row['label']; ?></div>
          </div>
        <?php else: ?>
          <div class="table-row">
            <div class="table-col"><?php echo $row['label']; ?></div>
            <?php for ($i = 0; $i < 3; $i++): ?>
              <?php if ($i >= count($results)): ?>
                <div class="table-col"></div>
                <?php continue; ?>
              <?php endif; ?>
            <?php $provider = $results[$i]; ?>
            <div class="table-col">
              <?php if (isset($row['type']) && 'value' == $row['type']): ?>
                <?php echo $row['value']; ?>
              <?php else: ?>
                <?php echo bool_to_text($provider->{$row['key']}); ?>
              <?php endif; ?>
            </div>
            <?php endfor; ?>
          </div>
          <?php endif; ?> 
      <?php endforeach; ?> 

      <div class="table-row action">
        <div class="table-col"></div>
        <?php for ($i = 0; $i < 3; $i++): ?>
          <?php if ($i >= count($results)): ?>
            <div class="table-col"></div>
            <?php continue; ?>
          <?php endif; ?>
          <?php $provider = $results[$i]; ?>
          <?php 
            $direct_link = 'javascript:void(0)';
            if ((('fr' == $icl_language_code && $provider->website_url_fr) || $provider->website_url_nl)) {
                $outlink = ('fr' == $icl_language_code && $provider->website_url_fr) ? $provider->website_url_fr : $provider->website_url_nl;
                // $direct_link = "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $provider->name . "','position': 'Compare " . ($index + 1) ."'}, '" . $outlink . "');";
                $direct_link = "javascript:window.open('" . $outlink . "', '_blank');";
            }
            ($icl_language_code == 'nl' && $provider->website_url_nl != '') || ($icl_language_code == 'fr' && $provider->website_url_fr != '') ? $button_name = 'Ga verder' : $button_name = 'Niet beschikbaar';
          ?>
          <div class="table-col">
            <a onclick="<?php echo $direct_link; ?>" class="bs__continue_btn <?php echo ($icl_language_code == 'nl' && $provider->website_url_nl != '') || ($icl_language_code == 'fr' && $provider->website_url_fr != '') ? '' : 'bs_button--not-available' ?>"><?php _e($button_name, 'bankshopper'); ?></a>
          </div>
        <?php endfor; ?>
      </div>

    </div>
  </div>
</div>