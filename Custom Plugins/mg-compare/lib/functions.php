<?php

if (!function_exists('format_euro')) {
    function format_euro($x){
        return '&euro; ' . number_format($x, 0, '', '.');
    }
}


if (!function_exists('format_euro_decimals')) {
    function format_euro_decimals($x){
        return '&euro; ' . number_format($x, 2, ',', '.');
    }
}

if (!function_exists('format_percentage')) {
    function format_percentage($x){
        return number_format($x, 2, '.', '') . '%';
    }
}

if (!function_exists('format_score')) {
    function format_score($x){
        if(is_numeric($x)){
            return number_format($x, 1, '.', '');
        }
        return $x;
    }
}

if (!function_exists('bool_to_text')) {
    function bool_to_text($x){
        return $x ? __('Ja') : __('Neen');
    }
}


if (!function_exists('price_category_to_text')) {
    function price_category_to_text($x){
        switch($x){
            case 'low':
                return __('Scherp');
            case 'middle':     
                return __('Gemiddeld');
            case 'high':     
                return __('Bovengemiddeld');
        }
    }
}

if (!function_exists('to_number')) {
    function to_number($x){
        preg_match_all('!\d+!', $x, $matches);
        return implode('', $matches[0]);
    }
}

/**
 * Added by Yevhen Odynets
 */

if(!function_exists('dmp')){
	function dmp($var): void {
		if( get_current_user_id() === 97 ){

			echo "<div class=dump style=\"margin-bottom: 12px; padding: 12px; white-space: pre-wrap; background: #42476E !important; font-family: monospace !important; border: 1px gold dotted !important; color: gold !important; font-size: 15px; padding: 4px 12px !important; border-radius: 4px !important;\">";
			var_dump($var);
			echo "</div>";
		}
	}
}

if(!function_exists('do_hash')){

	/**
	 * Create hash for submission
	 *
	 * @param int $length
	 *
	 * @return string
	 */
	function do_hash($length = 8):string {

		if( !empty($_SESSION['broker_submission']) ){
			return substr(md5($_SESSION['broker_submission']['email'] . $_SESSION['broker_submission']['ts']), 0, $length);
		}else{
			return substr(md5(time().uniqid()), 0, 8);
		}
	}
}

if(!function_exists('doJsonOutput')){
	/**
	 * @param $json
	 *
	 * @return string
	 */
	function doJsonOutput($json):string {
		ob_end_clean();
		header('content-type: application/json; charset=utf-8');
		echo isset($_GET['callback']) ? "{$_GET['callback']}($json)" : $json;
		die;
	}
}

if(!function_exists('get_first_and_last_conf_year')){
    function get_first_and_last_conf_year($conf){
        $start = null;
        $end = null;
        $i = 0;
        foreach($conf as $key => $value){
            if(strstr($key, 'year')){
                if($value != '' && $i == 0){
                    $i++;
                    $start = substr($key, 5);
                }
                if($value != ''){
                    $end = substr($key, 5);
                }
            }
        }
        return [$start, $end];
    }
}

if(!function_exists('get_first_interest_rate')){
    function get_first_interest_rate($conf){
        return $conf->interest_rate;
        foreach($conf as $key => $value) {
            if(strstr($key, 'year')){
                if($value != ''){
                    return $value;
                }
            }
        }
    }
}

/**
* Add page templates.
*
* @param  array  $templates  The list of page templates
*
* @return array  $templates  The modified list of page templates
*/
function mg_compare_add_page_template_to_dropdown( $templates )
{
    
    $templates['/../tpl/template-mortgage.php'] = __( 'Hypotheek', 'bankshopper' );

    return $templates;
}
add_filter( 'theme_page_templates', 'mg_compare_add_page_template_to_dropdown' );

/**
 * Change the page template to the selected template on the dropdown
 * 
 * @param $template
 *
 * @return mixed
 */
function mg_compare_page_template( $page_template ){

    $filename = pathinfo(get_page_template_slug())['filename'];
    if ( $filename == 'template-mortgage' ) {
        $page_template = dirname( __FILE__ ) . '/../tpl/template-mortgage.php';
    }
    return $page_template;
}
add_filter( 'page_template', 'mg_compare_page_template' );