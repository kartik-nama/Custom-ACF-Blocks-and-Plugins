<?php

/*
Plugin Name: Mortgage Compare
Plugin URI: https://devrent.nl
Description: Compares Mortgages
Version: 1.0
Author: DevRent Ukraine
Author URI: https://devrent.nl
Text Domain: mg-compare
*/

require_once(__DIR__.'/lib/constants.php');
require_once(__DIR__.'/classes/Provider.php');
require_once(__DIR__.'/classes/Submission.php');
require_once(__DIR__.'/lib/functions.php');

add_action('admin_menu', 'mg_compare_setup_menu');

function mg_compare_setup_menu(){
    add_menu_page('MG Compare', 'MG Compare', 'manage_options', 'mg-compare', 'mg_load_page');
    add_submenu_page('mg-compare', 'Clients', 'Clients', 'manage_options', 'mg-compare-submissions', 'mg_load_submissions');
}

function mg_load_page(){
    mg_handle_form_submission();

    if(isset($_GET['provider'])){
        echo "<h1>" . ($_GET['provider'] == -1 ? "Nieuwe aanbieder aanmaken" : "Aanbieder bewerken") . "</h1>";
        $provider = MGProvider::by_id((int)$_GET['provider']);
        include(__DIR__.'/tpl/upsert_provider.php');
    }elseif(isset($_GET['configurations'])){
        $provider = MGProvider::by_id((int)$_GET['configurations']);
        echo "<h1>".$provider->name." - Configuraties</h1>";
        $configurations = MGConfiguration::by_provider_id((int)$_GET['configurations']);
        include(__DIR__.'/tpl/upsert_configurations.php');
    }else {
        $providers = MGProvider::all();
        echo "<h1>Bank Data Pool</h1>";
        include(__DIR__ . '/tpl/provider_list.php');
    }
}

function mg_load_submissions() {
    if (isset($_GET['id'])) {
        $submission = new MGSubmission();
        $submission = $submission->getById($_GET['id']);
        echo '<a style="display:inline-block;margin-top: 20px;" href="/wp-admin/admin.php?page=mg-compare-submissions">&laquo; Back</a>';
        echo '<h1>Client ' . $submission->fname . ' ' . $submission->lname . '</h1>';
        include(__DIR__ . '/tpl/submission.php');
    } else {
        $submissions = new MGSubmission();
        $submissions = $submissions->getAll();
        
        echo '<h1>Clients</h1>';
        
        include(__DIR__ . '/tpl/submissions.php');
    }
}

register_activation_hook(__FILE__, 'mg_prepare_db');

function mg_prepare_db() {
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    global $wpdb;

    dbDelta("
        CREATE TABLE IF NOT EXISTS ".$wpdb->prefix."mortgage_providers (
            id                                      INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name                                    TEXT NOT NULL,
            logo_url                                TEXT DEFAULT NULL,
            description_nl                          TEXT DEFAULT NULL,
            description_fr                          TEXT DEFAULT NULL,
            offer_nl                                TEXT DEFAULT NULL,
            offer_fr                                TEXT DEFAULT NULL,
            email                                   TEXT DEFAULT NULL,
            website_url                             TEXT DEFAULT NULL,
            list_items_nl                           TEXT DEFAULT NULL,
            list_items_fr                           TEXT DEFAULT NULL,
            maximum_quotity                         DECIMAL(5,2),
            safe_buffer_after_deductions            BOOLEAN DEFAULT TRUE,
            domiciliation_of_income                 BOOLEAN DEFAULT TRUE,
            same_interest                           BOOLEAN DEFAULT TRUE,
            current_account                         BOOLEAN DEFAULT TRUE,
            home_insurance                          BOOLEAN DEFAULT TRUE,
            debt_balance_insurance                  BOOLEAN DEFAULT TRUE,
            file_costs                              DECIMAL(5,2),
            accept_full_con                         BOOLEAN DEFAULT TRUE,
            accept_temp_con                         BOOLEAN DEFAULT TRUE,
            accept_aliment                          BOOLEAN DEFAULT TRUE,
            accept_selfempl                         BOOLEAN DEFAULT TRUE,
            top_bank                                BOOLEAN DEFAULT FALSE,
            best_reviewed                           BOOLEAN DEFAULT FALSE,
            most_chosen                             BOOLEAN DEFAULT FALSE
        );");

    dbDelta("  
        CREATE TABLE IF NOT EXISTS ".$wpdb->prefix."mortgage_provider_configurations (
            id                      INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            formula                 TEXT NOT NULL,
            duration_start          INT(3) NOT NULL,
            duration_end            INT(3) NOT NULL,
            interest_rate           DECIMAL(5,2),
            year_1                  DECIMAL(5,2),
            year_2                  DECIMAL(5,2),
            year_3                  DECIMAL(5,2),
            year_4                  DECIMAL(5,2),
            year_5                  DECIMAL(5,2),
            year_6                  DECIMAL(5,2),
            year_7                  DECIMAL(5,2),
            year_8                  DECIMAL(5,2),
            year_9                  DECIMAL(5,2),
            year_10                  DECIMAL(5,2),
            year_11                  DECIMAL(5,2),
            year_12                  DECIMAL(5,2),
            year_13                  DECIMAL(5,2),
            year_14                  DECIMAL(5,2),
            year_15                  DECIMAL(5,2),
            year_16                  DECIMAL(5,2),
            year_17                  DECIMAL(5,2),
            year_18                  DECIMAL(5,2),
            year_19                  DECIMAL(5,2),
            year_20                  DECIMAL(5,2),
            year_21                  DECIMAL(5,2),
            year_22                  DECIMAL(5,2),
            year_23                  DECIMAL(5,2),
            year_24                  DECIMAL(5,2),
            year_25                  DECIMAL(5,2),
            year_26                  DECIMAL(5,2),
            year_27                  DECIMAL(5,2),
            year_28                  DECIMAL(5,2),
            year_29                  DECIMAL(5,2),
            year_30                  DECIMAL(5,2),
            mortgage_provider_id     INT(11) NOT NULL,
            
            FOREIGN KEY (mortgage_provider_id) REFERENCES ".$wpdb->prefix."mortgage_providers(id)
                ON DELETE CASCADE
        );");

    dbDelta( "
		CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mortgage_providers_submissions (
            id                 INT(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
            lang               CHAR(2) NOT NULL,
            honorific          TEXT NOT NULL,
            fname              TEXT NOT NULL,
            lname              TEXT DEFAULT NULL,
            email              TEXT NOT NULL,
            tel                TEXT DEFAULT NULL,
            street             TEXT DEFAULT NULL, 
            building_number    TEXT DEFAULT NULL,
            zipcode            TEXT DEFAULT NULL,
            city               TEXT DEFAULT NULL,
            accessibility      TEXT DEFAULT NULL,
            comments           TEXT DEFAULT NULL,
            ip                 CHAR(15) DEFAULT NULL,
            hash               CHAR(8) DEFAULT NULL,
            date_submitted     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            mailed             BOOLEAN DEFAULT FALSE,
            UNIQUE INDEX hash_UNIQUE (hash DESC)
        ) DEFAULT CHARACTER SET {$wpdb->charset} COLLATE {$wpdb->collate};" );

    dbDelta( "
		CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mortgage_provider_submission_options (
            id                                  INT(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
            mortgage_providers_submission_id      INT(11) unsigned NOT NULL,
            mortgage_provider_id                  INT(11) unsigned NOT NULL,
            
            FOREIGN KEY (mortgage_providers_submission_id) REFERENCES {$wpdb->prefix}mortgage_providers_submissions(id) ON DELETE CASCADE);" );
}

function mg_handle_form_submission(){
    if(isset($_GET['delete_provider'])){
        MGProvider::delete((int)$_GET['delete_provider']);
        header('Location: admin.php?page=mg-compare');
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_provider'])){

        $logo_url = isset($_POST['logo_url']) ? $_POST['logo_url'] : null;
        if(count($_FILES) > 0){
            if(isset($_FILES['logo_url'])){
                $r = wp_handle_upload($_FILES['logo_url'], array('test_form' => FALSE));
                if(isset($r['url'])){
                    $logo_url = $r['url'];
                }
            }
        }

        $provider = new MGProvider(
            $_POST['name'],
            $logo_url,
            $_POST['description_nl'],
            $_POST['description_fr'],
            $_POST['offer_nl'],
            $_POST['offer_fr'],
            $_POST['email'],
            $_POST['website_url'],
            json_encode($_POST['list_items_nl']),
            json_encode($_POST['list_items_fr']),
            isset($_POST['current_account']),
            $_POST['maximum_quotity'],
            isset($_POST['safe_buffer_after_deductions']),
            isset($_POST['domiciliation_of_income']),
            isset($_POST['same_interest']),
            isset($_POST['home_insurance']),
            isset($_POST['debt_balance_insurance']),
            $_POST['file_costs'],
            isset($_POST['accept_full_con']),
            isset($_POST['accept_temp_con']),
            isset($_POST['accept_aliment']),
            isset($_POST['accept_selfempl']),
            isset($_POST['top_bank']),
            isset($_POST['best_reviewed']),
            isset($_POST['most_chosen']),
            [],
            $id = isset($_GET['provider']) && (int)$_GET['provider'] != -1 ? (int)$_GET['provider'] : NULL

        );
        $provider->save();
    }
}

add_action( 'wp_ajax_mg_action', 'mg_ajax_actions' );
add_action( 'wp_ajax_nopriv_mg_action', 'mg_ajax_actions' );

function mg_ajax_actions() {
    call_user_func($_POST['task']);
}

function save_configurations(){
    $provider_id = $_POST['provider'];
    $provider = MGProvider::by_id($provider_id);
    $confs = [];
    foreach($_POST['data'] as $x){
        $span = get_first_and_last_conf_year($x);
        $confs[] = new MGConfiguration(
            null,
            $x['formula'],
            $span[0],
            $span[1],
            get_first_interest_rate($x),
            $x['year_1'],
            $x['year_2'],
            $x['year_3'],
            $x['year_4'],
            $x['year_5'],
            $x['year_6'],
            $x['year_7'],
            $x['year_8'],
            $x['year_9'],
            $x['year_10'],
            $x['year_11'],
            $x['year_12'],
            $x['year_13'],
            $x['year_14'],
            $x['year_15'],
            $x['year_16'],
            $x['year_17'],
            $x['year_18'],
            $x['year_19'],
            $x['year_20'],
            $x['year_21'],
            $x['year_22'],
            $x['year_23'],
            $x['year_24'],
            $x['year_25'],
            $x['year_26'],
            $x['year_27'],
            $x['year_28'],
            $x['year_29'],
            $x['year_30'],
            $provider_id
        );
    }
    MGConfiguration::delete_by_provider_id($provider->id);
    MGConfiguration::insert($confs);
    die(json_encode(['success' => true]));
}


add_action('wp_ajax_handle_mg_form_submission', 'handle_mg_form_submission');
add_action('wp_ajax_nopriv_handle_mg_form_submission', 'handle_mg_form_submission');

function handle_mg_form_submission(){
    $data = json_decode(stripslashes($_POST['payload']));
    $confs = MGConfiguration::by_ids($data->step1->selected_configurations);
    $submission = new MGSubmission($data);
    $submission->save($data, $confs);

    $template = file_get_contents(__DIR__.'/tpl/email_to_admin.html');
    $template = str_replace('{salutation}', $data->step1->salutation == 1 ? 'Dhr' : 'Mevr', $template);
    $template = str_replace('{first_name}', $data->step1->first_name, $template);
    $template = str_replace('{last_name}', $data->step1->last_name, $template);
    $template = str_replace('{email}', $data->step1->email, $template);
    $template = str_replace('{phone}', $data->step1->phone, $template);
    $template = str_replace('{street}', $data->step1->street, $template);
    $template = str_replace('{house_number}', $data->step1->house_number, $template);
    $template = str_replace('{zipcode}', $data->step1->zipcode, $template);
    $template = str_replace('{city}', $data->step1->city, $template);
    $template = str_replace('{availability}', $data->step1->availability, $template);
    $template = str_replace('{comments}', $data->step1->comments, $template);
    $template = str_replace('{selected_banks}', implode(', ', array_map(function($item){
        return $item->get_bank()->name;
    }, $confs)), $template);

    $template = str_replace('{search_house}', $data->step2->situation == 'search-house' ? 'block' : 'none', $template);
    $template = str_replace('{house_found}', $data->step2->situation == 'found-house' ? 'block' : 'none', $template);
    $template = str_replace('{refinance_house}', $data->step2->situation == 'refinance-house' ? 'block' : 'none', $template);

    $template = str_replace('{question_search_house}', $data->step2->search_house_maximum_loan  ? 'Ik wil weten wat ik maximaal kan lenen' : '{question_search_house}', $template);
    $template = str_replace('{question_search_house}', $data->step2->search_house_best_mg_fit  ? 'Ik wil weten welke hypotheek het beste bij mij past' : '{question_search_house}', $template);
    $template = str_replace('{question_search_house}', $data->step2->search_house_both_questions  ? 'Ik wil weten wat ik maximaal kan lenen en ik wil weten welke hypotheek het beste bij mij past' : '{question_search_house}', $template);

    $template = str_replace('{question_house_found}', $data->step2->house_found_bidding  ? 'Ik overweeg een bod uit te brengen op een woning' : '{question_house_found}', $template);
    $template = str_replace('{question_house_found}', $data->step2->house_found_bidding_accepted  ? 'Ik heb een bod uitgebracht dat is aanvaard' : '{question_house_found}', $template);
    $template = str_replace('{question_house_found}', $data->step2->house_found_better_interest  ? 'Ik ben op zoek naar een beter rentevoorstel' : '{question_house_found}', $template);
    $template = str_replace('{question_house_found}', $data->step2->house_found_finance_problems  ? 'Ik krijg mijn financiering niet rond' : '{question_house_found}', $template);

    if($data->step2->house_found_bidding){
        $template = str_replace('{information_house_found}', 'Wat wil je bieden? ' . $data->step2->house_found_bidding_offer, $template);
    }

    if($data->step2->house_found_bidding_accepted){
        $template = str_replace('{information_house_found}', 'Wat wil je bieden? ' . $data->step2->house_found_bidding_accepted_offered, $template);
    }

    if($data->step2->house_found_better_interest){
        $template = str_replace('{information_house_found}', 'Wat is de leensom? ' . $data->step2->house_found_better_interest_amount. '<br/>'.
                                                             'Welke beste rentevoet wordt je geboden? ' . $data->step2->house_found_better_interest_rate_offered. '<br/>'.
                                                             'Met welke renteformule? ' . $data->step2->house_found_better_interest_formula. '<br/>'.
                                                             'Met welke looptijd? ' . $data->step2->house_found_better_interest_duration .  ' jaar', $template);
    }

    if($data->step2->house_found_finance_problems){
        $template = str_replace('{information_house_found}', 'Wat is je aankoopprijs? ' . $data->step2->house_found_finance_problems_purchase_price, $template);
    }


    $template = str_replace('{information_refinance_house}', 'Wat is de waarde van uw pand of grond? ' . $data->step2->refinance_house_current_value. '<br/>'.
                                                             'Wat is het openstaand saldo van het krediet? ' . $data->step2->refinance_house_current_debt. '<br/>'.
                                                             'Wat is de huidige rentevoet van dit krediet? ' . $data->step2->refinance_house_current_interest, $template);

    $template = str_replace('{home_bank}', MGProvider::by_id($data->step3->home_bank)->name, $template);
    $template = str_replace('{own_deposit}', $data->step3->own_deposit, $template);
    $template = str_replace('{current_monthly_redeem}', $data->step3->current_monthly_redeem, $template);

    $template = str_replace('{income_type}', $data->step3->buyer_income_type_employee  ? 'Loondienst' : '{income_type}', $template);
    $template = str_replace('{income_type}', $data->step3->buyer_income_type_self_employed  ? 'Zelfstandig' : '{income_type}', $template);
    $template = str_replace('{income_type}', $data->step3->buyer_income_type_other  ? 'Uitkering of pensioen' : '{income_type}', $template);
    $template = str_replace('{income_type}', $data->step3->buyer_income_type_none  ? 'Geen' : '{income_type}', $template);

    $template = str_replace('{buyer_monthly_income}', $data->step3->buyer_monthly_income, $template);
    $template = str_replace('{buyer_amount_other_monthly_income}', $data->step3->buyer_amount_other_monthly_income, $template);
    $template = str_replace('{buyer_amount_monthly_alimentation}', $data->step3->buyer_amount_monthly_alimentation, $template);

    $template = str_replace('{buy_with_partner}', $data->step3->buy_with_partner ? 'block' : 'none', $template);

    $template = str_replace('{partner_monthly_income}', $data->step3->partner_monthly_income, $template);
    $template = str_replace('{partner_amount_other_monthly_income}', $data->step3->partner_amount_other_monthly_income, $template);
    $template = str_replace('{partner_current_monthly_redeem}', $data->step3->partner_current_monthly_redeem, $template);

//    wp_mail('r.klaassen@sednasoftware.com', 'Aanvraag Hypotheek', $template, array('Content-Type: text/html; charset=UTF-8'));
    wp_mail('info@bankshopper.be', 'Aanvraag Hypotheek' . $data->step1->zipcode, $template, array('Content-Type: text/html; charset=UTF-8'));

    $template = file_get_contents(__DIR__.'/tpl/email_to_customer_' . ICL_LANGUAGE_CODE . '.html');
    $template = str_replace('{first_name}', $data->step1->first_name, $template);
    $template = str_replace('{last_name}', $data->step1->last_name, $template);

    wp_mail($data->step1->email, 'Bevestiging Aanvraag Hypotheek', $template, array('Content-Type: text/html; charset=UTF-8'));


    die();
}
