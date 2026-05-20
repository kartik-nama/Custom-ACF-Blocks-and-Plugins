<?php

/*
Plugin Name: Broker Compare
Plugin URI: https://devrent.nl
Description: Compares Brokers
Version: 1.0
Author: DevRent Ukraine
Author URI: https://devrent.nl
Text Domain: br-compare
*/

define('NONCE_SPECIAL_STRING', 'wij-hebben-een-potentiele-klant-voor-jullie');
define( 'BROKER_COMPARE',plugin_dir_path( __FILE__ ));

 require_once(__DIR__.'/classes/Provider.php');
require_once(__DIR__.'/classes/Review.php');
require_once(__DIR__.'/classes/Submission.php');
require_once(__DIR__.'/lib/functions.php');

add_action('admin_menu', 'br_compare_setup_menu');

function br_compare_setup_menu(){
    add_menu_page('BR Compare', 'BR Compare', 'manage_options', 'br-compare', 'br_load_page');
	add_submenu_page('br-compare', 'Clients', 'Clients', 'manage_options', 'br-client-submissions', 'br_load_client_submissions');
}

function br_load_client_submissions(){
	echo "<h1 class='br-title'>Client History (Brokers Submissions)</h1>";
	include(__DIR__.'/tpl/provider_submission_search.php');
}

function br_load_page(){  
    br_handle_for_submission();
  
    if(isset($_GET['review'])){
        $review = BRReview::by_id((int)$_GET['review']);
        $provider = BRProvider::by_id((int)$_GET['provider']); 
        echo "<h1>".($review !== NULL ? 'Wijzig review van ' : 'Nieuwe review voor ').$provider->name."</h1>";
        include(__DIR__.'/tpl/upsert_review.php');
    }elseif(isset($_GET['provider'])){
        echo "<h1>" . ($_GET['provider'] == -1 ? "Nieuwe broker aanmaken" : "Broker bewerken") . "</h1>";
        $provider = BRProvider::by_id((int)$_GET['provider']); 
        include(__DIR__.'/tpl/upsert_provider.php');
    }else{
        $providers = BRProvider::all();
        echo "<h1>Brokers Data Pool</h1>";
        include(__DIR__.'/tpl/provider_list.php');
    }
}

register_activation_hook(__FILE__, 'br_prepare_db');

function br_prepare_db() {
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    global $wpdb;

    dbDelta("
        CREATE TABLE IF NOT EXISTS ".$wpdb->prefix."broker_providers (
            id                                      INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name                                    TEXT NOT NULL,
            logo_url                                TEXT DEFAULT NULL,
            description_nl                          TEXT DEFAULT NULL,
            description_fr                          TEXT DEFAULT NULL,
            offer_nl                                TEXT DEFAULT NULL,
            offer_fr                                TEXT DEFAULT NULL,
            email                                   TEXT DEFAULT NULL,
            website_url_nl                          TEXT DEFAULT NULL,
            website_url_fr                          TEXT DEFAULT NULL,
            account_type_online_broker              BOOLEAN DEFAULT FALSE,
            account_type_security_account           BOOLEAN DEFAULT FALSE,
            experience_beginner                     BOOLEAN DEFAULT FALSE,
            experience_advanced                     BOOLEAN DEFAULT FALSE,
            investment_opportunities_shares         BOOLEAN DEFAULT FALSE,
            investment_opportunities_bonds          BOOLEAN DEFAULT FALSE,
            investment_opportunities_mutual_bonds   BOOLEAN DEFAULT FALSE,
            investment_opportunities_futures        BOOLEAN DEFAULT FALSE,
            investment_opportunities_options        BOOLEAN DEFAULT FALSE,
            investment_opportunities_etfs           BOOLEAN DEFAULT FALSE,
            investment_opportunities_turbos         BOOLEAN DEFAULT FALSE,
            tools_asset_management                  BOOLEAN DEFAULT FALSE,
            tools_online_courses                    BOOLEAN DEFAULT FALSE,
            tools_technical_analysis                BOOLEAN DEFAULT FALSE,
            tools_analist_reports                   BOOLEAN DEFAULT FALSE,
            tools_shadow_wallet                     BOOLEAN DEFAULT FALSE,
            tools_autotrading                       BOOLEAN DEFAULT FALSE,
            has_banking_license                     BOOLEAN DEFAULT FALSE,
            has_belgian_cs                          BOOLEAN DEFAULT FALSE,
            current_account_mandatory               BOOLEAN DEFAULT FALSE,
            orders_by_phone                         BOOLEAN DEFAULT FALSE,
            online_trading_platform                 BOOLEAN DEFAULT FALSE,
            has_mobile_app                          BOOLEAN DEFAULT FALSE,
            price_category                          TEXT DEFAULT NULL,           
            minimum_starting_assets                 DECIMAL(10, 2) DEFAULT 0,
            custody_fee                             DECIMAL(10, 2) DEFAULT 0,
            incoming_effects_transfer               DECIMAL(10, 2) DEFAULT 0,
            outgoing_effects_transfer               DECIMAL(10, 2) DEFAULT 0,
            prices_pdf_nl                           TEXT DEFAULT NULL,
            prices_pdf_fr                           TEXT DEFAULT NULL,
            transaction_costs                       DECIMAL(10, 2) DEFAULT 0,
            list_items_nl                           TEXT DEFAULT NULL,
            list_items_fr                           TEXT DEFAULT NULL
        );");

    dbDelta("  
        CREATE TABLE IF NOT EXISTS ".$wpdb->prefix."broker_provider_reviews (
            id                      INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            title                   TEXT NOT NULL,
            comment                 TEXT NOT NULL,
            author                  TEXT NOT NULL,
            customer_service_sc     DECIMAL(3,1) NOT NULL,
            tools_and_advices_sc    DECIMAL(3,1) NOT NULL,
            rates_sc                DECIMAL(3,1) NOT NULL,
            investment_options_sc   DECIMAL(3,1) NOT NULL,
            product_condition_sc    DECIMAL(3,1) NOT NULL,
            broker_provider_id      INT(11) NOT NULL,
            
            FOREIGN KEY (broker_provider_id) REFERENCES ".$wpdb->prefix."broker_providers(id)
                ON DELETE CASCADE
        );");

	dbDelta( "
		CREATE TABLE IF NOT EXISTS {$wpdb->prefix}broker_providers_submissions (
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
		CREATE TABLE IF NOT EXISTS {$wpdb->prefix}broker_provider_submission_options (
            id                                  INT(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
            broker_providers_submission_id      INT(11) unsigned NOT NULL,
            broker_provider_id                  INT(11) unsigned NOT NULL,
            
            FOREIGN KEY (broker_providers_submission_id) REFERENCES {$wpdb->prefix}broker_providers_submissions(id) ON DELETE CASCADE);" );
}

function br_handle_for_submission(){
    if(isset($_GET['delete_provider'])){
        BRProvider::delete((int)$_GET['delete_provider']);
        header('Location: admin.php?page=br-compare');
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_review'])){
        BRReview::delete((int)$_POST['delete_review']);
        die(json_encode(['success' => true]));
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_review'])){
        $review = new Review(
            $_POST['title'],
            $_POST['comment'],
            $_POST['author'],
            $_POST['customer_service_sc'],
            $_POST['tools_and_advices_sc'],
            $_POST['rates_sc'],
            $_POST['investment_options_sc'],
            $_POST['product_condition_sc'],
            $_POST['provider_id'],
            $_POST['id'] == -1 ? NULL : $_POST['id']
        );
        $review->save();
        header('Location: admin.php?page=br-compare&provider=' . $_POST['provider_id']);
    }


    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_provider'])){

        $logo_url = isset($_POST['logo_url']) ? $_POST['logo_url'] : null;
        $prices_pdf_nl = isset($_POST['prices_pdf_nl']) ? $_POST['prices_pdf_nl'] : null;
        $prices_pdf_fr = isset($_POST['prices_pdf_fr']) ? $_POST['prices_pdf_fr'] : null;
        if(count($_FILES) > 0){
            if(isset($_FILES['logo_url'])){
                $r = wp_handle_upload($_FILES['logo_url'], array('test_form' => FALSE));
                if(isset($r['url'])){
                    $logo_url = $r['url'];
                }
            }
            if(isset($_FILES['prices_pdf_nl'])){
                $r = wp_handle_upload($_FILES['prices_pdf_nl'], array('test_form' => FALSE));
                if(isset($r['url'])){
                    $prices_pdf_nl = $r['url'];
                }
            }
            
            if(isset($_FILES['prices_pdf_fr'])){
                $r = wp_handle_upload($_FILES['prices_pdf_fr'], array('test_form' => FALSE));
                if(isset($r['url'])){
                    $prices_pdf_fr = $r['url'];
                }
            }
        }
        
        $provider = new BRProvider(
            $_POST['name'],
            $logo_url,
            $_POST['description_nl'],
            $_POST['description_fr'],
            $_POST['offer_nl'],                                
            $_POST['offer_fr'],                                
            $_POST['email'],
            $_POST['website_url_nl'],
            $_POST['website_url_fr'],
            isset($_POST['account_type_online_broker']),
            isset($_POST['account_type_security_account']),           
            isset($_POST['experience_beginner']),                     
            isset($_POST['experience_advanced']),                     
            isset($_POST['investment_opportunities_shares']),         
            isset($_POST['investment_opportunities_bonds']),          
            isset($_POST['investment_opportunities_mutual_bonds']),   
            isset($_POST['investment_opportunities_futures']),        
            isset($_POST['investment_opportunities_options']),        
            isset($_POST['investment_opportunities_etfs']),           
            isset($_POST['investment_opportunities_turbos']),         
            isset($_POST['tools_asset_management']),                  
            isset($_POST['tools_online_courses']),                    
            isset($_POST['tools_technical_analysis']),                
            isset($_POST['tools_analist_reports']),                   
            isset($_POST['tools_shadow_wallet']),                     
            isset($_POST['tools_autotrading']),                       
            isset($_POST['has_banking_license']),                     
            isset($_POST['has_belgian_cs']),                          
            isset($_POST['current_account_mandatory']),               
            isset($_POST['orders_by_phone']),                         
            isset($_POST['online_trading_platform']),                 
            isset($_POST['has_mobile_app']),                          
            $_POST['price_category'],                               
            $_POST['minimum_starting_assets'],                 
            $_POST['custody_fee'],                             
            $_POST['incoming_effects_transfer'],               
            $_POST['outgoing_effects_transfer'],               
            $prices_pdf_nl,     
            $prices_pdf_fr,                         
            $_POST['transaction_costs'], 
            json_encode($_POST['list_items_nl']),
            json_encode($_POST['list_items_fr']),
            isset($_GET['provider']) && (int)$_GET['provider'] != -1 ? (int)$_GET['provider'] : NULL
        );

        $provider->save();
        header('Location: admin.php?page=br-compare');
    }
}

add_action( 'wp_ajax_br_action', 'br_ajax_actions' );
add_action( 'wp_ajax_nopriv_br_action', 'br_ajax_actions' );

function br_ajax_actions() {

	global $wpdb;

	if( isset($_POST['method']) ){

		if(isset($_POST['hash'])) check_ajax_referer(NONCE_SPECIAL_STRING,'hash');

		$bs = new BrokerSubmission();

		switch($_POST['method']){

			case 'submit':
				$bs->post = $_POST["bs"];
				$bs->hash = substr(md5(time().uniqid()), 0, 8);
				echo $bs->submit();
				break;

			case 'send':
				do_action('wpml_switch_language', $_POST['lang']);
				echo $bs->resend($_POST['uid']) ? $_POST['method'] : 'error';
				break;

			case 'delete':
				$query = "DELETE FROM `{$wpdb->prefix}broker_providers_submissions` WHERE `{$wpdb->prefix}broker_providers_submissions`.`id`=" . (int)$_POST['id'];
				echo $wpdb->query($query) ? $_POST['method'] : 'error';
				break;

			case 'render':

				if( isset($_POST['where']) ){

					$output = ['count' => 0, 'post' => $_POST, 'get' => $_GET ];
					$result = $bs->db_get_list();

					if( $bs->records_found > 0 ){
						include(__DIR__.'/tpl/provider_submission_search_ajax_output.php');
					}else{
						echo '<div style="background-color: rgba(189,0,0,.3); color: #BD0000; border: #BD0000 1px solid; border-radius: .25rem; font-size: 2rem; padding: 1rem; text-align: center">Nothing found</div>';
					}
					die;
				}
				break;
		}
	}
	wp_die();
}
