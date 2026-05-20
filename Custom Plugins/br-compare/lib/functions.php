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

function count_results_for_attribute($results, $attr){
    return count(array_filter($results, function($x) use ($attr){
        return $x->{$attr};
    }));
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

if(!function_exists('create_hash')){

	/**
	 * Create hash for submission
	 *
	 * @param int $length
	 *
	 * @return string
	 */
    // function do_hash($length = 8):string {
	function create_hash($length = 8):string {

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

/**
* Add page templates.
*
* @param  array  $templates  The list of page templates
*
* @return array  $templates  The modified list of page templates
*/
function br_compare_add_page_template_to_dropdown( $templates )
{
    
   $path = plugin_dir_path( __FILE__ );

   $templates[  '../tpl/compare-brokers.php'] = __( 'Broker results', 'bs' );
   $templates['../tpl/old-compare-brokers.php'] = __( 'Broker results old', 'bs' );

   return $templates;
}
add_filter( 'theme_page_templates', 'br_compare_add_page_template_to_dropdown' );

/**
 * Change the page template to the selected template on the dropdown
 * 
 * @param $template
 *
 * @return mixed
 */
function wpa3396_page_template( $page_template ){

    $filename = pathinfo(get_page_template_slug())['filename'];
    
    if ( $filename == 'compare-brokers' ) {
        $page_template = dirname( __FILE__ ) . '/../tpl/compare-brokers.php';
    }
    if ( $filename == 'old-compare-brokers' ) {
        $page_template = dirname( __FILE__ ) . '/../tpl/old-compare-brokers.php';
    }
    return $page_template;
}
add_filter( 'page_template', 'wpa3396_page_template' );