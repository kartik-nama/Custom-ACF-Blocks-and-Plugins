<?php
/*
 * Template Name: Hypoteek
 */
get_header();
require_once(WP_PLUGIN_DIR . '/mg-compare/classes/Filter.php');
if(isset($_GET['mg_filter']) || isset($_GET['mg_request_offer'])) {
    $filter = new MGFilter($_GET['amount'], $_GET['duration'], $_GET['formula']);
}else{
    $filter = new MGFilter(170000, 20, 'fixed');
}

?>

<script>
    var allConfigurations = <?php echo json_encode($filter->allConfigurations())?>;
    var results = <?php echo json_encode($filter->getResults())?>;
    var banks = <?php echo json_encode($filter->allBanks())?>;
    jQuery(document).ready(function($){
        $(document).on('click', function(e){
            if(!$(e.target).hasClass('popper') && 
            !$(e.target).hasClass('bs_tooltip-title') && 
            !$(e.target).hasClass('bs_tooltip-content') && 
            !$(e.target).hasClass('bs_tooltip-box') && 
            !$(e.target).hasClass('bs-info-button') && 
            !$(e.target).parent().hasClass('bs-info-button')){
                $('.popper').hide();
            }
        });
        
        $('#mg-amount').focus(function(){
            $(this).val('');
        });

        var wrapper = $('.bs_mortgage_wrapper_results');

        function scroll_down(){
            if($(window).width() <= 768){
                var amount;
                if($(window).width() <= 409){
                    amount = 75;
                } else if ($(window).width() <= 715){
                    amount = 53;
                } else{
                    amount = 30;
                }
                var gurl = new URL(window.location.href);
                var g_param = gurl.searchParams.get("amount");
                if(g_param){
                    $('html, body').animate({
                        scrollTop: $('.bs_mortgage_wrapper_results').offset().top-amount
                    }, 'slow');
                }
            }
        }

        if(wrapper.length > 0){
            scroll_down();
            window.addEventListener('orientationchange', function(){
                scroll_down();
            });
        }

    });
     
</script>

<?php if(isset($_GET['mg_request_offer'])): ?>
    <?php include('mortgage-contact.php'); ?>
<?php else: ?>

<div class="wrapper-results-header">
	<div class="uk-container uk-container-center">
		<?php include(locate_template('template-parts/elements/breadcrumbs.php')); ?>
        <?php $data = array('section' => array('class' => 'intro--all')); include(locate_template('template-parts/sections/page-intro.php')); unset($data); ?>		
	</div>
</div>
<div class="bs_wrapper_mortgage_filter">
    <div class="uk-container uk-container-center">
        <div class="uk-grid bs_mortgage_grid">
            <div class="uk-width-7-10 bs_mortgage_filter">
                <div class="bs_mortgage_filter-inner">
                    <h2><?php _e('Benieuwd naar welk tarief jij gemiddeld zou kunnen krijgen?<sup><small>*</small></sup> Simuleer nu.', 'bankshopper') ?></h2>
                    <div>
                        <div class="bs_mortgage_filter_col">
                            <label for=""><?php _e('Leenbedrag', 'bankshopper'); ?>
                                <button style="margin-top: 2px !important" type="button" data-title="Lorem Ipsum" data-content="Lorem Ipsum Dolar Sit Amet" class="bs-info-button bs_tooltip">
                                    <img loading="lazy" src="/wp-content/themes/bankshopper/assets/img/informatie.svg" alt="">
                                </button>
                            </label>
                            <input type="tel" id="mg-amount" placeholder="€ 170.000" value="<?php echo (isset($_GET['mg_filter']) ? (int) filter_var($_GET['amount'], FILTER_SANITIZE_STRING) : '€ 170.000') ?>">

                        </div>
                        <div class="bs_mortgage_filter_col">
                            <label for=""><?php _e('Looptijd', 'bankshopper'); ?>
                                <button style="margin-top: 2px !important" type="button" data-title="Lorem Ipsum" data-content="Lorem Ipsum Dolar Sit Amet" class="bs-info-button bs_tooltip">
                                    <img loading="lazy" src="/wp-content/themes/bankshopper/assets/img/informatie.svg" alt="">
                                </button>
                            </label>
                            <select name="" id="mg-duration">
                                <?php foreach( array_filter( json_decode(DURATIONS), function($v) { return in_array( $v, array(10, 20, 30) ); } ) as $d): ?>
                                    <option <?php echo(!isset($_GET['mg_filter']) && $d == 20 ? 'selected' : (isset($_GET['mg_filter']) && $_GET['duration'] == $d ? 'selected' : ''))?> value="<?php echo $d?>"><?php echo $d?> <?php _e('jaar', 'bankshopper'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="bs_mortgage_filter_col hidden">
                            <label for=""><?php _e('Formule', 'bankshopper'); ?>
                                <button style="margin-top: 2px !important" type="button" data-title="Lorem Ipsum" data-content="Lorem Ipsum Dolar Sit Amet" class="bs-info-button bs_tooltip">
                                    <img loading="lazy" src="/wp-content/themes/bankshopper/assets/img/informatie.svg" alt="">
                                </button>
                            </label>
                            <select name="" id="mg-formula">
                                <?php foreach(json_decode(FORMULAS) as $d): ?>
                                    <option <?php echo(isset($_GET['mg_filter']) && $_GET['formula'] == $d || !isset($_GET['formula']) && $d == '1/1/1' ? 'selected' : '')?> value="<?php echo $d?>"><?php echo($d == 'fixed' ? __('Vaste rentevoet', 'bankshopper') : $d)?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="bs_mortgage_submit_col">
                            <button id="submit_mortgage_filter" type="submit"><?php _e('Bekijk', 'bankshopper'); ?></button>
                        </div>
                    </div>
                </div>
                <div class="bs_mortgage_info_banner">
                    <p>
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/smiley.svg" alt="Smiley">
                        <?php echo sprintf( __('Bankshopper vergelijkt dagelijks de hypothecaire rente bij meer dan %d banken.', 'bankshopper'), 20); ?>
                    </p>
                </div>
            </div>
            <div class="uk-width-3-10 bs_mortgage_filter_advantages">
                <div class="sidebar-advantages">
                    <h2><?php _e('Voordelen', 'bankshopper'); ?>
                        <span><?php _e('Bankshopper', 'bankshopper'); ?></span></h2>
                    <hr>
                    <ul>
                        <li><?php _e('Vergelijk alle aanbieders', 'bankshopper'); ?></li>
                        <li><?php _e('Volledig onafhankelijk', 'bankshopper'); ?></li>
                        <li><?php _e('Beoordeeld met een', 'bankshopper'); ?> <strong>9.5/10</strong></li>
                        <li><?php _e('Maandelijks', 'bankshopper'); ?> <?php echo number_format(randomVisitorNumber(), 0, '', '.') ?> <?php _e('bezoekers', 'bankshopper'); ?></li> 
                        <li><?php _e('Dagelijkse update rentenstanden', 'bankshopper'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="uk-container uk-container-center bs_mortgage_container_sort-block"> <!-- OR: was #sticky-block -->
    <div class="bs_mortgage_sort-block">
        <div class="bs_sort_option" data-sort="provider" data-direction="" style="width:350px; cursor:pointer;">
            <?php _e('Aanbieders', 'bankshopper'); ?>
            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/sort_arrows.svg" alt="">
        </div>
        <div class="bs_sort_option" data-sort="interest" data-direction=""  style="cursor:pointer;">
            <?php _e('Totale aflossing', 'bankshopper'); ?>
            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/sort_arrows.svg" alt="">
        </div>
        <div class="bs_sort_option sorted-asc" data-sort="interest" data-direction=""  style="cursor:pointer;">
            <?php _e('Rente (JKP)', 'bankshopper'); ?>
            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/sort_arrows.svg" alt="">
        </div>
        <div class="bs_sort_option" data-sort="interest" data-direction=""  style="cursor:pointer;">
            <?php _e('Maandbedrag', 'bankshopper'); ?>
            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/sort_arrows.svg" alt="">
        </div>
        <div class="bs_sort_option"></div>
    </div>
</div>
<div class="bs_mortgage_wrapper_results wrapper-page-content">
    <div id="results" class="uk-container uk-container-center bs_mortgage_hint-block">
        <p><?php _e('*De getoonde rente is het gemiddelde actuele tarief over alle banken.', 'bankshopper') ?></p>
        <p><?php _e('Wil je weten of jouw woonlening goedkoper kan? Vraag via Bankshopper direct 3 offertes aan!', 'bankshopper') ?></p>
    </div>
    <div class="uk-container uk-container-center">
        <div class="bs_mortgage_results_inner">
            <?php foreach($filter->getResults() as $i => $r): $bank = $filter->getBank($r->mortgage_provider_id); ?>
                <div class="bs_mortgage_result"
                     data-name="<?php echo strtolower($bank->name) ?>"
                     data-top-bank="<?php echo $bank->top_bank ? '1' : '0' ?>"
                     data-interest="<?php echo $r->interest_rate ?>"
                     data-total-redeem="<?php echo (int)$r->calculate($filter->amount, $filter->duration)['total_redeem'] ?>"
                     data-monthly-redeem="<?php echo (int)$r->calculate($filter->amount, $filter->duration)['monthly_redeem'] ?>">
                    <div class="bs_mortgage_result_data">
                        <div class="bs_mortgage_result_provider">
                            <div class="bs_mortgage_result_provider_logo">
                                <?php if ($i < 2): ?>
                                    <img src="<?php echo $bank->logo_url ?>" alt="">
                                <?php else: ?>
                                    <img loading="lazy" src="<?php echo $bank->logo_url ?>" alt="">
                                <?php endif; ?>
                            </div>
                            <div class="bs_mortgage_result_provider_name">
                                <div class="mortgage_labels">
<!--	                                --><?php //if($bank->top_bank): ?>
<!--                                        <span class="mortgage_label mortgage_top_bank">Top Bank</span>-->
<!--	                                --><?php //endif; ?>
	                                <?php if($bank->best_reviewed): ?>
                                        <span class="mortgage_label mortgage_best_reviewed">Best beoordeeld</span>
	                                <?php endif; ?>
	                                <?php if($bank->most_chosen): ?>
                                        <span class="mortgage_label mortgage_most_chosen">Meest gekozen</span>
	                                <?php endif; ?>
                                </div>
                                <span><?php echo $bank->name ?></span>
                            </div>
                        </div>
                        <hr>
                        <div class="bs_mortgage_result_numbers">
                            <div class="bs_mortgage_result_interest">
                                <p class="mortgage_data_titles"><?php echo __('totale aflossing', 'bankshopper') ?></p>
                                <span>&euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'], 0, ',', '.') ?></span>
                            </div>
                            <div class="bs_mortgage_result_month">
                                <p class="mortgage_data_titles"><?php echo __('rente (JKP)', 'bankshopper') ?></p>
                                <span><?php echo $r->{'year_' . $filter->duration} ?>%</span>
                            </div>
                            <div class="bs_mortgage_result_percentage">
                                <p class="mortgage_data_titles"><?php echo __('maandbedrag', 'bankshopper') ?></p>
                                <span style="font-weight: bold;">&euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['monthly_redeem'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                        <div class="bs_mortgage_result_actions">
                            <button class="show_tabs"><?php _e('Meer info', 'bankshopper'); ?></button>
                            <a href="?mg_request_offer&configuration=<?php echo $r->id?>&amount=<?php echo $filter->amount?>&duration=<?php echo $filter->duration?>&formula=<?php echo $filter->formula?>#step=1"><?php _e('Offerte aanvragen', 'bankshopper'); ?></a>
                        </div>
                    </div>


                    <div class="bs_mortgage_result_tabs">
                        <div class="bs_mortgage_tab_links">
                            <div data-bs-tab="tab_1" class="bs_mortgage_active_tab bs_mortgage_tab_link"><?php _e('Productkenmerken', 'bankshopper'); ?></div>
                            <div data-bs-tab="tab_2" class="bs_mortgage_tab_link"><?php _e('Kostenoverzicht', 'bankshopper'); ?></div>
                        </div>
                        <div class="bs_mortgage_result_tabs_content">
                            <div class="bs_mortgage_tab_content bs_mortgage_tab_content--active" data-bs-content-tab="tab_1">
                                <div class="tab_content_block">
                                    <h3><?php _e('Overzicht', 'bankshopper') ?></h3>
                                    <hr>
                                    <div>
                                        <span><?php _e('Dezelfde rente voor iedereen', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <span><?php echo bool_to_text($bank->same_interest); ?></span>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Maximale quotiteit', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo trim(($bank->maximum_quotity ? (int)$bank->maximum_quotity . '%' : '-')) ?>
                                        </div>
                                    </div>
                                    <div>
                                        <?php _e('Woningverzekering', 'bankshopper') ?>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->home_insurance); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Schuldsaldoverzekering', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->debt_balance_insurance); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Domiciliëring van uw inkomsten', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->domiciliation_of_income); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Zichtrekening', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->current_account); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Veilige buffer na aftrek lasten', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->safe_buffer_after_deductions); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab_content_block">
                                    <h3><?php _e('Overzicht', 'bankshopper') ?></h3>
                                    <hr>
                                    <div>
                                        <span><?php _e('Acceptatie met vast contract', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->accept_full_con); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Acceptatie met tijdelijk contract', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->accept_temp_con); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Acceptatie met alimentatie', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->accept_aliment); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Acceptatie als zelfstandig ondernemer', 'bankshopper') ?></span>
                                        <div style="width: 75px;">
                                            <?php echo bool_to_text($bank->accept_selfempl); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bs_mortgage_tab_content" data-bs-content-tab="tab_2">
                                <div class="tab_content_block">
                                    <h3><?php _e('Overzicht', 'bankshopper') ?></h3>
                                    <hr>
                                    <div>
                                        <span><?php _e('Maandelijkse afbetaling', 'bankshopper') ?></span>
                                        <div style="width: 80px">
                                            &euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['monthly_redeem'], 0, ',', '.') ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Interestvoet', 'bankshopper') ?></span>
                                        <div style="width: 80px">
                                            <?php echo $r->{'year_' . $filter->duration} ?>%
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Dossierkosten', 'bankshopper') ?></span>
                                        <div style="width: 80px">
                                            &euro;<?php echo number_format($bank->file_costs, 0, ',', '.') ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab_content_block">
                                    <h3><?php _e('Indicatie van totaalbedrag', 'bankshopper') ?></h3>
                                    <hr>
                                    <div>
                                        <span><?php _e('Leenbedrag', 'bankshopper') ?></span>
                                        <div style="width: 102px">
                                            &euro;<?php echo number_format($filter->amount, 0, ',', '.') ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span><?php _e('Rentekosten', 'bankshopper') ?></span>
                                        <div style="width: 102px">
                                            &euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'] - $filter->amount, 0, ',', '.') ?>
                                        </div>
                                    </div>
                                    <div class="mortgage_total_amount">
                                        <span><?php _e('Totaalbedrag', 'bankshopper') ?></span>
                                        <div style="width: 102px">
                                            &euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'], 0, ',', '.') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- MOBILE TABS -->

                    <div class="bs_mortgage_result_tabs--mobile">
                        <div class="bs_mortgage_tab_mobile">
                            <div class="bs_mortgage_tab_mobile--header">
                                <span>
                                    <img class="chevron-active" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_down_grey_small.png" alt="">
                                    <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_blue_up.png" alt="">
                                    <?php _e('Productkenmerken', 'bankshopper'); ?>
                                </span>
                            </div>
                            <div class="bs_mortgage_tab_mobile--content">
                                <h3><?php _e('Overzicht', 'bankshopper') ?></h3>
                                <hr>
                                <div>
                                    <span><?php _e('Dezelfde rente voor iedereen', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->same_interest); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Maximale quotiteit', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo trim(($bank->maximum_quotity ? (int)$bank->maximum_quotity . '%' : '-')) ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Woningverzekering', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->home_insurance); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Schuldsaldoverzekering', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->debt_balance_insurance); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Domiciliëring van uw inkomsten', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->domiciliation_of_income); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Zichtrekening', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->current_account); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Veilige buffer na aftrek lasten', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->safe_buffer_after_deductions); ?>
                                    </span>
                                </div>
                                <h3><?php _e('Overzicht', 'bankshopper') ?></h3>
                                <hr>
                                <div>
                                    <span><?php _e('Acceptatie met vast contract', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->accept_full_con); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Acceptatie met tijdelijk contract', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->accept_temp_con); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Acceptatie met alimentatie', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->accept_aliment); ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Acceptatie als zelfstandig ondernemer', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo bool_to_text($bank->accept_selfempl); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="bs_mortgage_tab_mobile">
                            <div class="bs_mortgage_tab_mobile--header">
                                <span>
                                    <img class="chevron-active" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_down_grey_small.png" alt="">
                                    <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/chevron_blue_up.png" alt="">
                                    <?php _e('Kostenoverzicht', 'bankshopper'); ?>
                                </span>
                            </div>
                            <div class="bs_mortgage_tab_mobile--content">
                                <h3><?php _e('Overzicht', 'bankshopper') ?></h3>
                                <hr>
                                <div>
                                    <span><?php _e('Maandelijkse afbetaling', 'bankshopper') ?></span>
                                    <span>
                                        
                                        &euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['monthly_redeem'], 0, ',', '.') ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Interestvoet', 'bankshopper') ?></span>
                                    <span>
                                        <?php echo $r->{'year_' . $filter->duration} ?>&#37;
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Dossierkosten', 'bankshopper') ?></span>
                                    <span>
                                        &euro;<?php echo number_format($bank->file_costs, 0, ',', '.') ?>
                                    </span>
                                </div>
                                <h3><?php _e('Indicatie van totaalbedrag', 'bankshopper') ?></h3>
                                <hr>
                                <div>
                                    <span><?php _e('Leenbedrag', 'bankshopper') ?></span>
                                    <span>
                                        &euro;<?php echo number_format($filter->amount, 0, ',', '.') ?>
                                    </span>
                                </div>
                                <div>
                                    <span><?php _e('Rentekosten', 'bankshopper') ?></span>
                                    <span>
                                        &euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'] - $filter->amount, 0, ',', '.') ?>
                                    </span>
                                </div>
                                <div class="mortgage_total_amount">
                                    <span><?php _e('Totaalbedrag', 'bankshopper') ?></span>
                                    <span>
                                        &euro;<?php echo number_format($r->calculate($filter->amount, $filter->duration)['total_redeem'], 0, ',', '.') ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- END MOBILE TABS -->

                </div>
            <?php endforeach; ?>
        </div>

        <button class="bs_mortgage_show_more_results" style="display:none;" id="more"><?php _e('Toon meer resultaten ({x})', 'bankshopper') ?></button>
        <div class="bs-wrapper-brokers-logos page-icons bs_mortgage_provider_icons">
            <h3><?php _e( 'Vergelijk alle aanbieders', 'bankshopper' ); ?></h3>
            <img style="margin-top: 3px;" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/separator.png" alt="">
            <div class="bs_bank_logos">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/axa-compressor.svg" alt="">
                <img class="bank_logo_mobile" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/Belfius.svg" alt="">
                <img class="bank_logo_mobile" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/auxifina.cd2206e6.svg" alt="">
                <img class="bank_logo_mobile" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/ING_Group_N.V._Logo.svg" alt="">
                <img class="bank_logo_mobile" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/bpost-banque-compressor.svg" alt="">
                <img class="bank_logo_mobile" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/beobank-compressor.svg" alt="">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/Banco_santander_logo.svg" alt="">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/bnp-paribas-fortis-compressor.svg" alt="">
                <br>
                <img class="bank_logo_mobile" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/kbc-compressor.svg" alt="">
                <img class="bank_logo_mobile" loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/Record@2x.png" alt="">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/crelan-compressor.svg" alt="">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/deutsche-bank-compressor.svg" alt="">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bank_logos/europabank-compressor.svg" alt="">
            </div>
        </div>
    </div>
    <div class="uk-container uk-container-center container-page-content">
        <div class="uk-grid mobile_col_reverse">
            <div class="uk-width-medium-7-10 page-content" style="padding-left:35px;">
                <?php or_template_part('sections/sections'); ?>
            </div>
            <div class="uk-width-medium-3-10 page-sidebar">
                <?php if ( is_active_sidebar( 'hypothecaire_lening' ) ) : ?>
                    <?php dynamic_sidebar( 'hypothecaire_lening' ); ?>
                <?php else: ?>
                    <div class="sidebar-reviews" style="margin-top: 0px;">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/kiyoh.png" alt="">
                        <span>
                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/half.svg" alt="">
                        </span>
                        <?php
                        $args = [
                            'post_type'         => 'reviews',
                            'posts_per_page'    => 1,
                            'post_status'       => 'publish',
                            'orderby'           => 'rand'
                        ];
                        $reviews = get_posts($args);
                        ?>
                        <?php foreach($reviews as $review): ?>
                            <p class="sidebar-review-text"><?php _e('Wij scoren een', 'bankshopper'); ?> <span>9.5</span>/10</p>
                            <hr>
                            <p class="sidebar-quote">"<?php echo $review->post_content; ?>"</p>
                            <p class="sidebar-quote-author">- <?php echo $review->post_title; ?></p>
                        <?php endforeach; ?>
                    </div>
                    <div class="sidebar-links">
                        <h3><?php _e('Producten', 'bankshopper'); ?></h3> 
                        <ul>
                            <?php
                            if(ICL_LANGUAGE_CODE == 'nl'){
                                $link_pages = [
                                    'https://www.bankshopper.be/aandelen-kopen/' => 'Aandelen Kopen',
                                    'https://www.bankshopper.be/brokers/' => 'Brokers',
                                    'https://www.bankshopper.be/effectenrekening/' => 'Effectenrekening',
                                    'https://www.bankshopper.be/kasbons-vergelijken/' => 'Kasbons',
                                    'https://www.bankshopper.be/vergelijk-pensioenspaarfondsen/' => 'Pensioenspaarfondsen',
                                    'https://www.bankshopper.be/pensioensparen/' => 'Pensionsparen',
                                    'https://www.bankshopper.be/termijnrekeningen-vergelijken/' => 'Termijnrekening'
                                ];
                            }else{
                                $link_pages = [
                                    'https://www.comparebanque.be/fr/broker-courtier.html/' => 'Courtiers / Brokers',
                                    'https://www.comparebanque.be/fr/bon-de-caisse.html/' => 'Bon de caisse',
                                    'https://www.comparebanque.be/fr/fonds-d-epargne-pension.html/' => 'Fonds d’épargne pension',
                                    'https://www.comparebanque.be/fr/comptes-a-terme.html/' => 'Comptes à terme'
                                ];
                            } 
                            
                            ?>
                            <?php foreach ($link_pages as $key => $value): ?>
                                <li>
                                    <a href="<?php echo $key ?>">
                                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/arrow-right.svg" alt=""> <?php echo $value; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<script>
    jQuery(document).ready(function($){ 
    
        function unique(array){
            return array.filter(function(el, index, arr) {
                return index == arr.indexOf(el);
            });
        }
            
        var adjustFomulas = function(){
            var duration = parseInt($('#mg-duration').val());
            var allowed_formulas = [];
            $(allConfigurations).each(function(i, el){
                if(parseInt(el.duration_start) <= duration && parseInt(el.duration_end) >= duration){
                    allowed_formulas.push(el.formula);
                }
            });
            
            allowed_formulas = unique(allowed_formulas);
                      
            $('#mg-formula option').each(function(i, x){
                if(allowed_formulas.indexOf(x.value) == -1){
                    if(x.value == $('#mg-formula').val()){
                        $('#mg-formula').val('fixed');
                    }
                    $(x).hide();
                }else{
                    $(x).show();
                }
            });
        };
        
        adjustFomulas();
        
        $('#mg-duration').change(function(){
            adjustFomulas();
        });
    
    
        //Sticky scroll
        var header = document.getElementById("sticky-block");
        if(header){
            window.onscroll = function() {addSticky()};        
            var sticky = header.offsetTop;
            function addSticky() {
                if (window.pageYOffset > sticky) {
                    header.classList.add("sticky-filter-block");
                } else {
                    header.classList.remove("sticky-filter-block");
                }
            }
        }
        var $window = $(window);

        $('.bs_mortgage_tab_link').click(function(){
            var content_tab = $(this).data('bs-tab');
            $(this).parent().find('.bs_mortgage_active_tab').removeClass('bs_mortgage_active_tab');
            $(this).addClass('bs_mortgage_active_tab');
            $(this).parents('.bs_mortgage_result_tabs').find('.bs_mortgage_tab_content--active').removeClass('bs_mortgage_tab_content--active');
            $(this).parents('.bs_mortgage_result_tabs').find("[data-bs-content-tab='" + content_tab + "']").addClass('bs_mortgage_tab_content--active');
        });

        $('.show_tabs').click(function(){
            if($window.width() < 550){
                $(this).parent().parent().parent().find('.bs_mortgage_result_tabs--mobile').slideToggle(200).toggleClass('mortgage_tabs_active');
            } else{
                $(this).parent().parent().parent().find('.bs_mortgage_result_tabs').slideToggle(200).toggleClass('mortgage_tabs_active');
            }
            $(this).text(function(i, text){
                return text === "<?php echo __('Meer info', 'bankshopper') ?>" ? "<?php echo __('Minder info', 'bankshopper') ?>" : "<?php echo __('Meer info', 'bankshopper') ?>";
            });
        });

        $window.on('orientationchange', function(){
            if($window.width() < 550){
                if($('.bs_mortgage_result_tabs').hasClass('mortgage_tabs_active')){
                    $('.bs_mortgage_result_tabs--mobile').addClass('mortgage_tabs_active').show(0);
                } else{
                    $('.bs_mortgage_result_tabs--mobile').removeClass('mortgage_tabs_active').hide(0);
                }
                $('.bs_mortgage_result_tabs').hide(0);
            } else{
                if($('.bs_mortgage_result_tabs--mobile').hasClass('mortgage_tabs_active')){
                    $('.bs_mortgage_result_tabs').addClass('mortgage_tabs_active').show(0);
                } else{
                    $('.bs_mortgage_result_tabs').removeClass('mortgage_tabs_active').hide(0);
                }
                $('.bs_mortgage_result_tabs--mobile').hide(0);
            }
        });
        
        //Mobile Tabs
        $('.bs_mortgage_tab_mobile--header').click(function(){
            $(this).toggleClass('bs_mortgage_tab_mobile--header--active');
            $(this).find('img').toggleClass('chevron-active');
            $(this).parent().find('.bs_mortgage_tab_mobile--content').slideToggle(200);
        });

        function formatEuro(x){
            x = x.split(',').join('').split('.').join('').split(' ').join('').split('€').join('');
            let i = parseInt(x = Math.abs(Number(x) || 0).toFixed(0)).toString();
            if(i.length > 0 && i != 0){
                let j = (i.length > 3) ? i.length % 3 : 0;
                x =  '€ ' + (j ? i.substr(0, j) + '.' : '') + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + '.');
                return x;
            }
        }

        $('#mg-amount').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(170000);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            $(this).val(formatEuro($(this).val()));
        });

        $('#house-found-loan-amount').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#house-found-loan-amount-to-offer').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#house-found-loan-amount-offered').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#house-found-loan-purchase-amount').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#refinance-property-value').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#refinance-remaining-debt').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#amount-own-money').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#amount-current-debt').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#monthly-income').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#extra-income').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#amount-aliment').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#partner-monthly-income').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#partner-amount-extra-income').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        $('#partner-monthly-redeem').blur(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        }).keyup(function(){
            if(getNumericAmount($(this).val()) == 0){
                $(this).val(0);
            }
            $(this).val(formatEuro($(this).val()));
        });

        function getNumericAmount(x){
            x = x.split(',').join('').split('.').join('').split(' ').join('').split('€').join('');
            x = parseInt(x = Math.abs(Number(x) || 0).toFixed(0)).toString();
            return x;
        }

        <?php if(isset($_GET['amount'])): ?>
        $('#mg-amount').blur();

        $([document.documentElement, document.body]).animate({
            scrollTop: $("#results").offset().top - 20
        }, 0);
        <?php endif; ?>

        $('#submit_mortgage_filter').click(function(){
            window.location.href = '?mg_filter&amount=' + getNumericAmount($('#mg-amount').val())+'&duration=' + $('#mg-duration option:selected').first().val()+'&formula=' + $('#mg-formula option:selected').first().val();
        });

        $('.bs_mortgage_result').sort(function(a, b){
            return $(a).attr('data-top-bank') > $(b).attr('data-top-bank') ? -1 : 1;
        }).appendTo('.bs_mortgage_results_inner');

        var ii = 0;
        $('.bs_mortgage_result').each(function(i, el){
            if(i > 7){
                $(el).hide();
                $('#more').show();
                ii++;
            }
        });

        $('#more').text($('#more').text().replace('{x}', ii));

        $('#more').click(function(){
            $('.bs_mortgage_result').show();
            $(this).hide();
        });

        $('.bs_sort_option').click(function(){
            $('.bs_sort_option').removeClass('sorted-asc').removeClass('sorted-desc');
            if($(this).attr('data-sort') == 'provider'){
                if($(this).attr('data-direction') == '' || $(this).attr('data-direction') == 'asc'){
                    $('.bs_mortgage_result').sort(function(a, b){
                        return $(a).attr('data-name') > $(b).attr('data-name') ? -1 : 1;
                    }).appendTo('.bs_mortgage_results_inner');
                    $(this).attr('data-direction', 'desc');
                    $(this).addClass('sorted-asc');
                }else{
                    $('.bs_mortgage_result').sort(function(a, b){
                        return $(a).attr('data-name') > $(b).attr('data-name') ? 1 : -1;
                    }).appendTo('.bs_mortgage_results_inner');
                    $(this).attr('data-direction', 'asc');
                    $(this).addClass('sorted-desc');
                }
            }
            if($(this).attr('data-sort') == 'interest'){
                if($(this).attr('data-direction') == '' || $(this).attr('data-direction') == 'asc'){
                    $('.bs_mortgage_result').sort(function(a, b){
                        return $(a).attr('data-interest') > $(b).attr('data-interest') ? -1 : 1;
                    }).appendTo('.bs_mortgage_results_inner');
                    $(this).attr('data-direction', 'desc');
                    $(this).addClass('sorted-desc');
                }else{
                    $('.bs_mortgage_result').sort(function(a, b){
                        return $(a).attr('data-interest') > $(b).attr('data-interest') ? 1 : -1;
                    }).appendTo('.bs_mortgage_results_inner');
                    $(this).attr('data-direction', 'asc');
                    $(this).addClass('sorted-asc');
                }
            }
            $('html,body').animate({
                scrollTop: 0},
            200);
        });
    });
</script>

<?php 

if(isset($_GET['mg_request_offer'])): 
    get_footer('mortgage'); 
else: 
    get_footer();
endif;

?>

