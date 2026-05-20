<?php
/*
Plugin Name: Pensioensparen
Plugin URI: https://loanpaymentplugin.com/
Description: Shortcode: [finalo12]
Version: 1.0
Author: aerin
Author URI: https://quick-plugins.com/
*/

global $wpdb;

define('FIN12_DB_DATA', $wpdb->prefix . "finalo12_data");

require_once( plugin_dir_path( __FILE__ ) . '/options.php' );

register_activation_hook( __FILE__, 'finalo12_create_table' );

add_shortcode('finalo12', 'finalo12_display');

add_filter('plugin_action_links', 'finalo12_plugin_action_links', 10, 2 );

add_action('wp_enqueue_scripts', 'finalo12_scripts');

if (is_admin()) require_once( plugin_dir_path( __FILE__ ) . '/settings.php' );

function finalo12_display($atts) {
	
	$atts = shortcode_atts(array(
	'top_deal_bank'	=> '',
		'bank'	=> '',
	),$atts,'comparisons');
	
	$n = 12;
	
	$settings	= finalo_get_stored_general();
	$data		= ((isset($atts['top_deal_bank'] ) && $atts['top_deal_bank']!='')? finalo12_get_stored_data($atts['top_deal_bank']) : finalo12_get_stored_data() );
	$banks		= finalo_get_stored_banks();
	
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
	
	$volume  = array_column($data, 'brente');
	// $volume  = array_column($data, 'rating');
	//die(json_encode($data));
	array_multisort($volume, SORT_DESC);
	//array_multisort($volume, SORT_DESC, $data);
	
	foreach($data as $k => $row) {
		$data[$k]['post'] = get_permalink($data[$k]['link']);
	}
	
	// Build Output for the JS
	$outputA = $settings;
	$outputA['rates'] = $data;
	$outputA['shortcode_enable'] = 	  ((isset($atts['top_deal_bank'] ) && $atts['top_deal_bank']!='')?true :false);

	$outputA['plugin_url'] = plugin_dir_url(__FILE__);

	wp_add_inline_script('finalo12_script', 'fin_rates'.$n.' = '.json_encode($outputA).';','before' ); 
	
	$output = '<style>.finalo_box .full .toprow {display:grid;grid-template-columns:20% 20% 20% 20% 20% ;align-items: center;}.finalo_box .mobile .mobile_details {display:grid;grid-template-columns:33.3% 33.3% 33.3%;margin: 16px 0;}</style>
	<form action="" method="POST" class="finalo finalo_form_data" data-id="12" id="finalo12_form">';

	// Build output
	$output .= '<div class="finalo_grid">';
	
	// Header section
	$output .= '<div>';
	
	$output .= finalo_sorting ($settings,$n);

	// End header section
	$output .= '</div>';
	
	// Results section
	$output .= '<div>';
	
	// Show table of results
	$output .= '<div class="finalo12_rates"></div>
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
function finalo12_scripts() {
	wp_enqueue_script("jquery-effects-core");
	wp_enqueue_script('finalo12_script',plugins_url('finalo12.js', __FILE__ ), array( 'jquery' ), false, true );
}

// Settings Links
function finalo12_plugin_action_links($links, $file ) {
	if ( $file == plugin_basename( __FILE__ ) ) {
		$finalo12_links = '<a href="'.get_admin_url().'options-general.php?page=finalo12/settings.php">'.__('Settings').'</a>';
		array_unshift( $links, $finalo12_links );
	}
	return $links;
}

/* Create DB Table */
function finalo12_create_table() {
	
	require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
	
	global $wpdb;

	$table_name = FIN12_DB_DATA;
	$charset_collate = $wpdb->get_charset_collate();
	$sql = <<<SQL
CREATE TABLE IF NOT EXISTS {$table_name} ( 
	`id` INT NOT NULL AUTO_INCREMENT ,
	`bank_id` TEXT NOT NULL ,
	`product_name` TEXT NOT NULL ,
	`link` TEXT NOT NULL ,
	`type` INT ,
	`brente` FLOAT ,
	`grente` FLOAT ,
	`instapkosten` FLOAT ,
	
	PRIMARY KEY (`id`)
) 
{$charset_collate}
ENGINE = InnoDB;
SQL;
	dbDelta($sql);
}