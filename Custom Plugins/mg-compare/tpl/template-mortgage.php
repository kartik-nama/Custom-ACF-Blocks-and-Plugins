<?php
/*
 * Template Name: Hypoteek
 */
get_header();
require_once(WP_PLUGIN_DIR . '/mg-compare/classes/Filter.php');

$plugin_dir = WP_PLUGIN_DIR . '/mg-compare/';
$plugin_dir_url = plugin_dir_url(__DIR__);

wp_register_style('mortgage', $plugin_dir_url . 'assets/css/main.css', array(), null);
wp_register_script('mortgage-functions', $plugin_dir_url . 'assets/js/functions.js', array('jquery'), null, true);
wp_register_script('mortgage-contact', $plugin_dir_url . 'assets/js/contact.js', array('jquery'), null, true);
wp_register_script('mortgage-step1', $plugin_dir_url . 'assets/js/step-1.js', array('jquery'), null, true);
wp_register_script('mortgage-step2', $plugin_dir_url . 'assets/js/step-2.js', array('jquery'), null, true);
wp_register_script('mortgage-step3', $plugin_dir_url . 'assets/js/step-3.js', array('jquery'), null, true);
wp_register_script('mortgage-compare', $plugin_dir_url . 'assets/js/ready.js', array('jquery', 'mortgage-functions', 'mortgage-contact', 'mortgage-step1', 'mortgage-step2', 'mortgage-step3'), null, true);

wp_enqueue_script('mortgage-compare');
wp_enqueue_style('mortgage');

if (isset($_GET['mg_filter']) || isset($_GET['mg_request_offer'])) {
    $filter = new MGFilter($_GET['amount'], $_GET['duration'], $_GET['formula']);
} else {
    $filter = new MGFilter(170000, 20, 'fixed');
}

wp_localize_script('mortgage-functions', 'mortgages', array(
    'plugin_dir_url' => $plugin_dir_url,
    'ajax_url' => admin_url('admin-ajax.php'),
    'i18n' => array(
        'more_info' => __('Meer info', 'bankshopper'),
        'less_info' => __('Minder info', 'bankshopper'),
        'top_banks' => __('Top banken', 'bankshopper'),
        'other_banks' => __('Andere banken', 'bankshopper'),
    ),
    'mg_amount' => isset($_GET['mg_amount']) && $_GET['mg_amount'] > 0 ? (int) $_GET['mg_amount'] : null,
    'allConfigurations' => json_encode($filter->allConfigurations()),
    'results' => json_encode($filter->getResults()),
    'banks' => json_encode($filter->allBanks()),
    'configuration' => isset($_GET['configuration']) ? (int) filter_var($_GET['configuration'], FILTER_SANITIZE_ENCODED) : null
));

?>

<?php if (isset($_GET['mg_request_offer'])) : ?>
    <?php include('mortgage-contact.php'); ?>
<?php else : ?>
    <section class="category-single-banner">
        <div class="container">
            <div class="breadcrumbs">
                <?php include(locate_template('template-parts/breadcrumbs.php')); ?>
            </div>
            <h1 class="h2 title"><?php echo _e('Hypothecaire lening? Ontvang 3 offertes!', 'bankshopper'); ?></h1>
            <div class="text">
                <?php _e('Je hypothecaire lening vergelijken en aanvragen begint op Bankshopper. Vul het leenbedrag en looptijd in en vraag in één keer drie rentevoorstellen aan. Hypothecaire lening vergelijken, berekenen en simuleren. Bijna alle financiële instellingen in België. Zo maak je altijd de beste keuze. Onze lening simulatie tool geeft inzicht in jouw financiële situatie.', 'bankshopper'); ?>
            </div>
        </div>
    </section>
    <div class="rate-section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-8 bs_wrapper_mortgage_filter">
                    <div class="bs_mortgage_grid">
                        <h2 class="compare-title"><?php _e('Benieuwd naar welk tarief jij gemiddeld zou kunnen krijgen?<sup><small>*</small></sup> Simuleer nu.', 'bankshopper') ?></h2>
                        <div class="bs_mortgage_info_banner">
                            <p>
                                <?php echo sprintf(__('Bankshopper vergelijkt dagelijks de hypothecaire rente bij meer dan %d banken.', 'bankshopper'), 20); ?>
                            </p>
                        </div>
                        <div class="bs_mortgage_more_info_banner">
                            <p><strong><?php _e('*De getoonde rente is het gemiddelde actuele tarief over alle banken.', 'bankshopper') ?></strong></p>
                            <p><strong><?php _e('Wil je weten of jouw woonlening goedkoper kan? Vraag via Bankshopper direct 3 offertes aan!', 'bankshopper') ?></strong></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="bs_mortgage_filter">
                        <div class="bs_mortgage_filter-inner">
                            <div>
                                <div class="bs_mortgage_filter_col">
                                    <label for="mg-amount"><?php _e('Leenbedrag', 'bankshopper'); ?></label>
                                    <input type="text" id="mg-amount" placeholder="€ 170.000" value="<?php echo (isset($_GET['mg_filter']) ? (int) filter_var($_GET['amount'], FILTER_SANITIZE_STRING) : '€ 170.000') ?>">
                                </div>
                                <div class="bs_mortgage_filter_col">
                                    <label for="mg-duration"><?php _e('Looptijd', 'bankshopper'); ?></label>
                                    <select name="" id="mg-duration">
                                        <?php foreach (array_filter(json_decode(DURATIONS), function ($v) {
                                            return in_array($v, array(10, 20, 30));
                                        }) as $d) : ?>
                                            <option <?php echo (!isset($_GET['mg_filter']) && $d == 20 ? 'selected' : (isset($_GET['mg_filter']) && $_GET['duration'] == $d ? 'selected' : '')) ?> value="<?php echo $d ?>"><?php echo $d ?> <?php _e('jaar', 'bankshopper'); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="bs_mortgage_filter_col hidden">
                                    <label for="mg-formula"><?php _e('Formule', 'bankshopper'); ?></label>
                                    <select name="" id="mg-formula">
                                        <?php foreach (json_decode(FORMULAS) as $d) : ?>
                                            <option <?php echo (isset($_GET['mg_filter']) && $_GET['formula'] == $d || !isset($_GET['formula']) && $d == '1/1/1' ? 'selected' : '') ?> value="<?php echo $d ?>"><?php echo ($d == 'fixed' ? __('Vaste rentevoet', 'bankshopper') : $d) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="bs_mortgage_submit_col">
                                    <button id="submit_mortgage_filter" class="bs__continue_btn" type="submit"><?php _e('Bekijk', 'bankshopper'); ?></button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-md-8 bs_mortgage_wrapper_results wrapper-page-content">
                    <div id="results" class="bs_results">
                        <div class="bs_results_inner">
                            <?php foreach ($filter->getResults() as $i => $r) : $bank = $filter->getBank($r->mortgage_provider_id); ?>
                                <div class="bs_result bs_results_item" data-name="<?php echo strtolower($bank->name) ?>" data-top-bank="<?php echo $bank->top_bank ? '1' : '0' ?>" data-interest="<?php echo $r->interest_rate ?>" data-total-redeem="<?php echo (int)$r->calculate($filter->amount, $filter->duration)['total_redeem'] ?>" data-monthly-redeem="<?php echo (int)$r->calculate($filter->amount, $filter->duration)['monthly_redeem'] ?>">
                                    <div class="bs_result_provider_header">
                                        <div class="mortgage_labels">
                                            <?php if ($bank->best_reviewed) : ?>
                                                <span class="mortgage_label mortgage_best_reviewed">Best beoordeeld</span>
                                            <?php endif; ?>
                                            <?php if ($bank->most_chosen) : ?>
                                                <span class="mortgage_label mortgage_most_chosen">Meest gekozen</span>
                                            <?php endif; ?>
                                        </div>
                                        <span><?php echo $bank->name ?></span>
                                    </div>
                                    <div class="bs_result_data">
                                        <div class="bs_result_provider">
                                            <div class="company_logo bs_result_logo">
                                                <?php if ($i < 2) : ?>
                                                    <img src="<?php echo $bank->logo_url ?>" alt="">
                                                <?php else : ?>
                                                    <img loading="lazy" src="<?php echo $bank->logo_url ?>" alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="company_details_holder bs_result_numbers">
                                            <div class="company_details bs_result_interest">
                                                <p class="mortgage_data_titles"><?php echo __('totale aflossing', 'bankshopper') ?></p>
                                                <span>&euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'], 0, ',', '.') ?></span>
                                            </div>
                                            <div class="company_details bs_result_month">
                                                <p class="mortgage_data_titles"><?php echo __('rente (JKP)', 'bankshopper') ?></p>
                                                <span><?php echo $r->{'year_' . $filter->duration} ?>%</span>
                                            </div>
                                            <div class="company_details bs_result_percentage">
                                                <p class="mortgage_data_titles"><?php echo __('maandbedrag', 'bankshopper') ?></p>
                                                <span style="font-weight: bold;">&euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['monthly_redeem'], 0, ',', '.') ?></span>
                                            </div>
                                        </div>
                                        <div class="bs_result_action">
                                            <a class="bs__continue_btn" href="?mg_request_offer&configuration=<?php echo $r->id ?>&amount=<?php echo $filter->amount ?>&duration=<?php echo $filter->duration ?>&formula=<?php echo $filter->formula ?>#step=1"><?php _e('Offerte aanvragen', 'bankshopper'); ?></a>
                                        </div>
                                    </div>
                                    <div class="bs_result_more_info">
                                        <button class="show_tabs bs__more_info_btn"><?php _e('Meer info', 'bankshopper'); ?></button>
                                    </div>
                                    <div class="bs__tabs_data_content">
                                        <div class="bs__content_tab">
                                            <div class="bs_mortgage_tab_content">
                                                <div class="tab_content_block">
                                                    <h3><?php _e('Productkenmerken', 'bankshopper') ?></h3>
                                                    <hr>
                                                    <?php $details = array(
                                                        array('label' => __('Maximale quotiteit', 'bankshopper'), 'value' => trim(($bank->maximum_quotity ? (int)$bank->maximum_quotity . '%' : '-'))),
                                                        array('label' => __('Woningverzekering', 'bankshopper'), 'value' => bool_to_text($bank->home_insurance)),
                                                        array('label' => __('Schuldsaldoverzekering', 'bankshopper'), 'value' => bool_to_text($bank->debt_balance_insurance)),
                                                        array('label' => __('Domiciliëring van uw inkomsten', 'bankshopper'), 'value' => bool_to_text($bank->domiciliation_of_income)),
                                                        array('label' => __('Zichtrekening', 'bankshopper'), 'value' => bool_to_text($bank->current_account)),
                                                        array('label' => __('Veilige buffer na aftrek lasten', 'bankshopper'), 'value' => bool_to_text($bank->safe_buffer_after_deductions)),

                                                        array('label' => __('Acceptatie met vast contract', 'bankshopper'), 'value' => bool_to_text($bank->accept_full_con)),
                                                        array('label' => __('Acceptatie met tijdelijk contract', 'bankshopper'), 'value' => bool_to_text($bank->accept_temp_con)),
                                                        array('label' => __('Acceptatie met alimentatie', 'bankshopper'), 'value' => bool_to_text($bank->accept_aliment)),
                                                        array('label' => __('Acceptatie als zelfstandig ondernemer', 'bankshopper'), 'value' => bool_to_text($bank->accept_selfempl)),
                                                    );
                                                    foreach ($details as $detail) : ?>
                                                        <p>
                                                            <span><?php echo $detail['label']; ?></span>
                                                            <span><?php echo $detail['value']; ?></span>
                                                        </p>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                            <div class="bs_mortgage_tab_content">
                                                <div class="tab_content_block">
                                                    <h3><?php _e('Kostenoverzicht', 'bankshopper'); ?></h3>
                                                    <hr>
                                                    <?php $details = array(
                                                        array('label' => __('Maandelijkse afbetaling', 'bankshopper'), 'value' => '&euro;' . number_format($r->calculate($filter->amount, $filter->duration)['monthly_redeem'], 0, ',', '.')),
                                                        array('label' => __('Interestvoet', 'bankshopper'), 'value' => $r->{'year_' . $filter->duration} . '%'),
                                                        array('label' => __('Dossierkosten', 'bankshopper'), 'value' => '&euro;' . number_format($bank->file_costs, 0, ',', '.')),

                                                    );
                                                    foreach ($details as $detail) : ?>
                                                        <p>
                                                            <span><?php echo $detail['label']; ?></span>
                                                            <span><?php echo $detail['value']; ?></span>
                                                        </p>
                                                    <?php endforeach; ?>
                                                </div>
                                                <div class="tab_content_block">
                                                    <h3><?php _e('Indicatie van totaalbedrag', 'bankshopper') ?></h3>
                                                    <hr>
                                                    <?php $details = array(
                                                        array('label' => __('Leenbedrag', 'bankshopper'), 'value' => '&euro;' . number_format($filter->amount, 0, ',', '.')),
                                                        array('label' => __('Rentekosten', 'bankshopper'), 'value' => '&euro;' . number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'] - $filter->amount, 0, ',', '.')),
                                                        array('label' => __('Totaalbedrag', 'bankshopper'), 'value' => '&euro;' . number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'], 0, ',', '.')),

                                                    );
                                                    foreach ($details as $detail) : ?>
                                                        <p>
                                                            <span><?php echo $detail['label']; ?></span>
                                                            <span><?php echo $detail['value']; ?></span>
                                                        </p>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button class="bs_mortgage_show_more_results" style="display:none;" id="more"><?php _e('Toon meer resultaten ({x})', 'bankshopper') ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php

if (isset($_GET['mg_request_offer'])) :
    get_footer('mortgage');
else :
    get_footer();
endif;

?>