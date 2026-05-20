<?php
/*
Plugin Name: Geldreserve
Plugin URI: https://loanpaymentplugin.com/
Description: Shortcode: [finalo8]
Version: 1.0
Author: aerin
Author URI: https://quick-plugins.com/
*/

global $wpdb;

define('FIN8_DB_DATA', $wpdb->prefix . "finalo8_data");
require_once( plugin_dir_path( __FILE__ ) . '/options.php' );

register_activation_hook( __FILE__, 'finalo8_create_table' );

add_shortcode('finalo8', 'finalo8_display');

add_filter('plugin_action_links', 'finalo8_plugin_action_links', 10, 2 );

add_action('wp_enqueue_scripts', 'finalo8_scripts');

if (is_admin()) require_once( plugin_dir_path( __FILE__ ) . '/settings.php' );

function finalo8_display($atts) {
	
	$atts = shortcode_atts(array(
		'table'	=> '',
		'top_deal_bank'	=> '',
		'bank'	=> '',
	),$atts,'comparisons');
	
	$settings	= finalo_get_stored_general();
	$data		= ((isset($atts['top_deal_bank'] ) && $atts['top_deal_bank']!='')? finalo8_get_stored_data($atts['top_deal_bank']) : finalo8_get_stored_data() );
	$banks		= finalo_get_stored_banks();
	// die(json_encode([$data]));
	if ($atts['bank']) {
		foreach ($data as $k => $v) {
			$pos = strpos($atts['bank'],$v['bank_id']);
			if ($pos === false) unset($data[$k]);
		}
	}

	$data = array_values($data);
	
	$path = plugins_url( '/finalo/images/');
	
	for ($i=0;$i<count($data);$i++) {
		foreach ($banks as $bank) {
			if ($bank['key'] == $data[$i]['bank_id']) {
				$test   = $path.$bank['key'].'.png';
				$data[$i]['logo'] = $test;
				$data[$i]['bank_name'] = $bank['bank_name'];
				$data[$i]['bank_link'] = $bank['link'];
			}
		}
	}
	
	$loanmin = 1000000;
	$loanmax = 0;
	$termmin = 120;
	$termmax = 12;
	
	$volume  = array_column($data, 'rentevoet');
	
	//die(json_encode($data));
	array_multisort($volume, SORT_DESC);
	//array_multisort($volume, SORT_DESC, $data);
	foreach($data as $k => $row) {
		$data[$k]['post'] = get_permalink($data[$k]['link']);
		if ($data[$k]['min_loan'] < $loanmin) $loanmin = $data[$k]['min_loan'];
		if ($data[$k]['max_loan'] > $loanmax) $loanmax = $data[$k]['max_loan'];
		if ($data[$k]['min_term'] < $termmin) $termmin = $data[$k]['min_term'];
		if ($data[$k]['max_term'] > $termmax) $termmax = $data[$k]['max_term'];
	}
	
	$settings['loanmin'] = $loanmin > 0 ? $loanmin : $settings['loanmin'];
	$settings['loanmax'] = $loanmax > 0 ? $loanmax : $settings['loanmax'];
	$settings['termmin'] = $termmin > 0 ? $termmin : $settings['termmin'];
	$settings['termmax'] = $termmax > 0 ? $termmax : $settings['termmax'];
	
	// Build Output for the JS
	$outputA = $settings;
	$outputA['rates'] = $data;
	$outputA['shortcode_enable'] = 	  ((isset($atts['top_deal_bank'] ) && $atts['top_deal_bank']!='')?true :false);

	$outputA['plugin_url'] = plugin_dir_url(__FILE__);

	wp_add_inline_script('finalo8_script', 'fin_rates8 = '.json_encode($outputA).';','before' ); 
	
	$output = '<style>.finalo_box .full .toprow {display:grid;grid-template-columns:23.3% 43.3% 33.3%;align-items: center;}
	@media only screen and (max-width: 600px) {.finalo {font-size: 14px;}.finalo_box .full {display:grid;}.company_apply.desktop {display:none}}</style>
	<form action="" method="POST" class="finalo finalo_form_data" data-id="8"  id="finalo8_form">';

	// Build output
	$output .= '<div class="finalo_grid">';
	
	// Header section
	$output .= '<div>';
	
	$output .= '<div class="finalo_sliders">';
	
	// Amount Slider
	$output .= finalo_principal_slider($settings,8);
	
	// Term Slider
	$output .= finalo_term_slider($settings,8);

	$output .= '</div>';

	// End header section
	$output .= '</div>';
	
	// Results section
	$output .= '<div>';
	
	// Show table of results
	$output .= '<div class="finalo8_rates"></div>
	<div class="no-offers">'.$settings['no-offers'].'</div>';
	
	// End results section
	$output .= '</div>';
	
	// End grid
	$output .= '</div>';
	
	$output .= '</div>';
	
	$output .= '</form>';

	return $output;
}

// Enqueue the Scripts
function finalo8_scripts() {
	wp_enqueue_script("jquery-effects-core");
	wp_enqueue_script('finalo8_script',plugins_url('finalo8.js', __FILE__ ), array( 'jquery' ), false, true );
}

// Settings Links
function finalo8_plugin_action_links($links, $file ) {
	if ( $file == plugin_basename( __FILE__ ) ) {
		$finalo8_links = '<a href="'.get_admin_url().'options-general.php?page=finalo8/settings.php">'.__('Settings').'</a>';
		array_unshift( $links, $finalo8_links );
	}
	return $links;
}

/* Create DB Table */
function finalo8_create_table() {
	
	require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
	
	global $wpdb;

	$table_name = FIN8_DB_DATA;
	$charset_collate = $wpdb->get_charset_collate();
	$sql = <<<SQL
CREATE TABLE IF NOT EXISTS {$table_name} ( 
	`id` INT NOT NULL AUTO_INCREMENT ,
	`bank_id` TEXT NOT NULL ,
	`product_name` TEXT NOT NULL ,
	`min_loan` INT ,
	`max_loan` INT ,
	`min_term` INT ,
	`max_term` INT ,
	`rentevoet` FLOAT ,
	`link` TEXT NOT NULL ,
	
	PRIMARY KEY (`id`)
) 
{$charset_collate}
ENGINE = InnoDB;
SQL;
	dbDelta($sql);
}