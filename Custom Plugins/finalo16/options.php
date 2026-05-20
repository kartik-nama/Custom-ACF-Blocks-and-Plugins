<?php

function finalo16_data_fields () {

	$fields = array(
		'bank_id',
		'product_name',
		'min_loan',
		'max_loan',
		'min_term',
		'max_term',
		'link',
		'brente',
		'nrente',
	);

	return $fields;
}

// function finalo16_get_stored_data() {

// 	global $wpdb;
	
// 	$data = $wpdb->get_results("SELECT * FROM ".FIN16_DB_DATA.";", "ARRAY_A");
	
// 	if (is_array($data)) {
// 		return $data;
// 	} else {
// 		return;
// 	}
// }


function finalo16_get_stored_data($bank_id='') {

	global $wpdb;
	if($bank_id==''){
		$data = $wpdb->get_results("SELECT * FROM ".FIN16_DB_DATA.";", "ARRAY_A");
	}else{
		$data = $wpdb->get_results("SELECT * FROM ".FIN16_DB_DATA." order by case when id= ".$bank_id." then 0 else ID end;", "ARRAY_A");
		global $wp;
		if(isset($wp->query_vars['bank_slug']) && $wp->query_vars['template']=='single-banks.php'){
			$data = $wpdb->get_results(
				"SELECT * FROM ".FIN16_DB_DATA." 
				where 
				`bank_id` = '".$wp->query_vars['bank_slug']."' or id= ".$bank_id." order by 
				case when id= ".$bank_id." then 0 else id end,
				case when bank_id = '".$wp->query_vars['bank_slug']."' THEN bank_id END  
				;", "ARRAY_A");		}
	}	
	if (is_array($data)) {
		return $data;
	} else {
		return;
	}
}



