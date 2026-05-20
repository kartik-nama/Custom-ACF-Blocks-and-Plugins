<?php

function finalo_get_stored_general()
{

	$general = array(
		'currency'			=> __('€', 'finalo'),
		'loanlabel'			=> __('Hoeveel wilt u lenen?', 'finalo'),
		'loanstep'			=> 100,
		'termlabel'			=> __('Looptijd:', 'finalo'),
		'termstep'			=> 12,
		'monthslabel'		=> __('maanden', 'finalo'),
		'reviewlabel'		=> __('Review', 'finalo'),
		'jalabel'			=> __('Ja', 'finalo'),
		'neelabel'			=> __('Nee', 'finalo'),
		'ratepaylabel'		=> __('Toon', 'finalo'),
		'monthlycaption'	=> __('Maandbedrag', 'finalo'),
		'ratecaption'		=> __('Rente', 'finalo'),
		'applylabel'		=> __('Kies Deze', 'finalo'),
		'comparelabel'		=> __('Vergelijk', 'finalo'),
		'no-offers'			=> __('There are no products matching your search', 'finalo'),
		'cartypelabel'		=> __('Electrische auto', 'finalo'),				//finalo1
		'caragelabel'		=> __('Leeftijd auto', 'finalo'),				//finalo1
		'ageoptions'		=> __('Nieuw,1 jaar,2 jaar,3 jaar,4 jaar,5 jaar,6 or more jaar', 'finalo'), //finalo1, finalo4, finalo5
		'jaarkostlabel'		=> __('Jaarlijkse beheerkosten', 'finalo'),		//finalo2
		'filterlabel'		=> __('Filter for:', 'finalo'),					//finalo2
		'filters'			=> __('Itsme,Gratis zichtrekening,Kreditkaart inbegrepen,Jongerenrekening,Zoomit', 'finalo'), //finalo2
		'newlabel'			=> __('Nieuwe fiets:', 'finalo'),				//finalo3
		'electriclabel'		=> __('Elektrische fiets:', 'finalo'),			//finalo3
		'motoragelabel'		=> __('Leeftijd motor', 'finalo'),				//finalo4, finalo5
		'jaarrentelabel'	=> __('Jaarlijkse rentevoet', 'finalo'),			//finalo8
		'pensionlabel'		=> __('Type pensioenproduct:', 'finalo'),		//finalo11
		'pensionoptions'	=> __('Pensioensparen, Langetermijnsparen, Spaarverzekering', 'finalo'),	//finalo11
		'sortinglabel'		=> __('Sort by:', 'finalo'),						//finalo11, finalo12, finalo13, finalo14
		'sortingoptions'	=> __('Beschikbare rente, Gegarandeerde rente, Instapkosten', 'finalo'),	//finalo11, finalo12, finalo13, finalo14
		'brentecaption'		=> __('Beschikbare rente', 'finalo'),			//finalo14
		'grentecaption'		=> __('Gegarandeerde rente', 'finalo'),			//finalo14
		'instapkostencaption' => __('Instapkosten', 'finalo'),					//finalo14
		'basiscaption'		=> __('Basisrente', 'finalo'),					// finalo15
		'premiecaption'		=> __('Getrouwheidspremie', 'finalo'),			// finalo15
		'totaalcaption'		=> __('Totaalrente', 'finalo'),					// finalo15
		'sorting15label'	=> __('Type spaarrekeningen:', 'finalo'),		// finalo15
		'sorting15options'	=> __('Basisrente, Getrouwheids premie, Totaalrente', 'finalo'), // finalo15
		'brutorentelabel'	=> __('Bruto rente', 'finalo'),					// finalo16
		'nettorentelabel'	=> __('Netto rente', 'finalo'),					// finalo16
		'bedraglabel'		=> __('Minimum bedrag', 'finalo'),				// finalo16
	);

	return $general;
}

function finalo_bank_fields()
{

	$fields = array(
		'key',
		'bank_name',
		'email',
		'link',
	);

	return $fields;
}

function finalo_get_stored_banks()
{

	global $wpdb;

	$data = $wpdb->get_results("SELECT * FROM " . FIN_DB_BANK . ";", "ARRAY_A");

	if (is_array($data)) {
		return $data;
	} else {
		return;
	}
}

function finalo_get_stored_filter_banks(){
	global $wpdb;
	$data = $wpdb->get_results("SELECT `id` , `key` as text  FROM " . FIN_DB_BANK . ";", "ARRAY_A");
	if (is_array($data)) {
		return $data;
	} else {
		return;
	}
}


add_action('wp_ajax_bank_list_by_category', 'bank_list_by_category_query');




function bank_list_by_category_query()
{
	global $wpdb;
	$data = $_POST;

	$term = get_field('finalo_shortcode', 'product_category_' . $data['category']);

	$int = (int) filter_var($term, FILTER_SANITIZE_NUMBER_INT);
	if (!is_null($term)) {
		$database_table = $wpdb->prefix . "finalo" . $int . "_data";
		$bank_data = $wpdb->get_row("SELECT `id` , `key`   FROM " . FIN_DB_BANK . " where id=" . $data['bank'] . ";", "ARRAY_A");
		$finalo_product = $wpdb->get_results("SELECT * FROM " . $database_table . "  where bank_id='" . $bank_data['key'] . "';", "ARRAY_A");

		if (is_array($finalo_product)) {
			wp_send_json_success(array(
				'data' => $data,
				'call' => $term,
				'product' => $finalo_product,
				'int' => $int

			), 200);
		}
	}
	wp_send_json_error($data);
}


add_action('wp_ajax_bank_top_deal', 'bank_top_deal');


function bank_top_deal()
{
	// esc_attr(get_post_meta($bank->ID, 'finalo_bank_id', true)) 
	$data = $_POST;
	$get_data = get_post_meta($data['post_id'], 'finalo_bank_id', true);
	
	if ($get_data == '') {
		add_post_meta($data['post_id'], 'finalo_bank_id', $data['post_top_deal']);
		
	} else {
		update_post_meta($data['post_id'], 'finalo_bank_id', $data['post_top_deal']);
	}
	$get_data = get_post_meta($data['post_id'], 'finalo_bank_id', true);
	wp_send_json_success(array(
		'data' => $get_data,
	), 200);
}


add_action('wp_ajax_bank_list_default_bank', 'bank_list_default_bank');


function bank_list_default_bank()
{
	// esc_attr(get_post_meta($bank->ID, 'finalo_bank_id', true)) 
	$data = $_POST;
	$int = (int) filter_var($data['bank'], FILTER_SANITIZE_NUMBER_INT);
	$get_data = get_post_meta($data['post_id'], 'finalo_default_bank', true);
	if ($get_data == '') {
		add_post_meta($data['post_id'], 'finalo_default_bank', $int);
	} else {
		update_post_meta($data['post_id'], 'finalo_default_bank', $int);
	}
	$get_data = get_post_meta($data['post_id'], 'finalo_default_bank', true);
	wp_send_json_success(array(
		'data' => $get_data,
	), 200);
}




add_action('wp_ajax_setting_page_option', 'setting_page_option');

function setting_page_option()
{

	$data = $_POST;

	$setting = get_option($data['finalo_page']);
	if (!$setting) {
		add_option($data['finalo_page'], $data['selected_category']);
	} else {
		update_option($data['finalo_page'], $data['selected_category']);
	}
	$setting = get_option($data['finalo_page']);
	wp_send_json_success(array(
		'data' =>	$setting,
	), 200);
}



add_action('wp_ajax_bank_term_update_selection', 'post_bank_term_update_selection');

function post_bank_term_update_selection()
{
	$data = $_POST;
	global $wpdb;
	$get_sestting = $data['finalo_page'] . "_setting";
	$setting = (int)get_option($get_sestting);
	$database_table = $wpdb->prefix .  $data['finalo_page'] . "_data";
	$finalo_product = $wpdb->get_results("SELECT DISTINCT(`bank_id`) FROM " . $database_table . ";", "ARRAY_A");
	//die(json_encode($finalo_product));



	$query  = new WP_Query(array(
		'post_type' => 'banks',
		'lang' => 'nl',    // use language slug in the query
		// 'lang'           => '',      // query posts in all languages
		'post_name__in'  => array_column($finalo_product, 'bank_id'),
		'paged' => get_query_var('paged'),
		'posts_per_page' => -1,
		'post_status' => 'publish',
	));
	$post_id_add_term = array();
	if ($query->have_posts()) {
		while ($query->have_posts()) {
			$query->the_post();
			if($data['update_action']=='apply'){
				wp_set_post_terms(get_the_ID(), array($setting), 'product_category', true);			
			}elseif($data['update_action']=='remove'){				
				wp_remove_object_terms(get_the_ID(),array($setting), 'product_category' );
			}
			array_push($post_id_add_term,get_the_ID());
		}
	} else {
		wp_send_json_error('post not found');
	}

	// Restore original Post Data
	wp_reset_postdata();

	wp_send_json_success(array(
		'data' => $post_id_add_term,
	), 200);
}
