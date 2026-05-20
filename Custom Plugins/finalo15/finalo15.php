<?php
/*
Plugin Name: Spaarrekeningen
Plugin URI: https://loanpaymentplugin.com/
Description: Shortcode: [finalo15]
Version: 1.0
Author: aerin
Author URI: https://quick-plugins.com/
*/

global $wpdb;

define('FIN15_DB_DATA', $wpdb->prefix . "finalo15_data");

require_once( plugin_dir_path( __FILE__ ) . '/options.php' );

register_activation_hook( __FILE__, 'finalo15_create_table' );

add_shortcode('finalo15', 'finalo15_display');

add_filter('plugin_action_links', 'finalo15_plugin_action_links', 10, 2 );

add_action('wp_enqueue_scripts', 'finalo15_scripts');

if (is_admin()) require_once( plugin_dir_path( __FILE__ ) . '/settings.php' );

function finalo15_display($atts) {
	
	$atts = shortcode_atts(array(
'top_deal_bank'	=> '',
		'bank'	=> '',
	),$atts,'comparisons');
	
	$n = 15;
	
	$settings	= finalo_get_stored_general();
	$data		= ((isset($atts['top_deal_bank'] ) && $atts['top_deal_bank']!='')? finalo15_get_stored_data($atts['top_deal_bank']) : finalo15_get_stored_data() );
	$banks		= finalo_get_stored_banks();
	
	$settings['sortinglabel'] = $settings['sorting15label'];
	$settings['sortingoptions'] = $settings['sorting15options'];
	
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

	wp_add_inline_script('finalo15_script', 'fin_rates'.$n.' = '.json_encode($outputA).';','before' ); 
	
	$output = '<style>.finalo_box .full .toprow {display:grid;grid-template-columns:20% 20% 20% 20% 20% ;align-items: center;}.finalo_box .mobile .mobile_details {display:grid;grid-template-columns:33.3% 33.3% 33.3%;margin: 16px 0;}</style>
	<form action="" method="POST"  class="finalo finalo_form_data" data-id="15"  id="finalo15_form">';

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
	$output .= '<div class="finalo15_rates"></div>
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
function finalo15_scripts() {
	wp_enqueue_script("jquery-effects-core");
	wp_enqueue_script('finalo15_script',plugins_url('finalo15.js', __FILE__ ), array( 'jquery' ), false, true );
}

// Settings Links
function finalo15_plugin_action_links($links, $file ) {
	if ( $file == plugin_basename( __FILE__ ) ) {
		$finalo15_links = '<a href="'.get_admin_url().'options-general.php?page=finalo15/settings.php">'.__('Settings').'</a>';
		array_unshift( $links, $finalo15_links );
	}
	return $links;
}

/* Create DB Table */
function finalo15_create_table() {
	
	require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
	
	global $wpdb;

	$table_name = FIN15_DB_DATA;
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