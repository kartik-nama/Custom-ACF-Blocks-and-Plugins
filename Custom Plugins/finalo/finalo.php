<?php
/*
Plugin Name: Finalo
Plugin URI: https://loanpaymentplugin.com/
Description: Core data for comparison tables
Version: 1.0
Author: aerin
Author URI: https://quick-plugins.com/
Domain Path: /languages
*/

global $wpdb;

define('FIN_DB_BANK', $wpdb->prefix . "finalo_bank");
require_once(plugin_dir_path(__FILE__) . '/options.php');
require_once(plugin_dir_path(__FILE__) . '/modules.php');

register_activation_hook(__FILE__, 'finalo_create_table');

add_shortcode('finalo', 'finalo_display');
add_filter('plugin_action_links', 'finalo_plugin_action_links', 10, 2);
add_action('init', 'finalo_lang_init');
add_action('wp_enqueue_scripts', 'finalo_scripts');
add_action('admin_enqueue_scripts', 'finalo_enqueue_admin_script');

if (is_admin()) require_once(plugin_dir_path(__FILE__) . '/settings.php');
function finalo_enqueue_admin_script()
{
	wp_register_script('finalo_wp_admin',  plugin_dir_url( __FILE__ ) .'asset/admin-main.js', array('jquery'), '1.5.0');
	wp_enqueue_script('finalo_wp_admin');
	$temp_array = array();
	foreach (finalo_get_stored_filter_banks() as $bank) {
		$data = (object)[];
		$data->id = (int) $bank['id'];
		$data->text = $bank['text'];
		array_push($temp_array, $data);
	}
	$terms = get_terms(array(
		'taxonomy'   => 'product_category',
		'hide_empty' => false,
	));
	wp_localize_script('finalo_wp_admin', 'bankList', array(
		'ajaxurl' => admin_url('admin-ajax.php'),
		'setting_data' => json_encode($temp_array),
		'post_term_list' => $terms

	));


}



// Languages
function finalo_lang_init()
{
	load_plugin_textdomain('finalo', false, dirname(plugin_basename(__FILE__)) . '/languages');
}

// Enqueue the Scripts
function finalo_scripts()
{
	wp_enqueue_style('finalo_style', plugins_url('finalo.css', __FILE__));
	wp_enqueue_style('select2', plugins_url('asset/select2.min.css', __FILE__));
}

// Settings Links
function finalo_plugin_action_links($links, $file)
{
	if ($file == plugin_basename(__FILE__)) {
		$finalo_links = '<a href="' . get_admin_url() . 'options-general.php?page=finalo/settings.php">' . __('Settings') . '</a>';
		array_unshift($links, $finalo_links);
	}
	return $links;
}

/* Create DB Table */
function finalo_create_table()
{

	require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

	global $wpdb;

	$table_name = FIN_DB_BANK;
	$charset_collate = $wpdb->get_charset_collate();
	$sql = <<<SQL
CREATE TABLE IF NOT EXISTS {$table_name} (
	`id` INT NOT NULL AUTO_INCREMENT ,
	`key` TEXT NOT NULL ,
	`bank_name` TEXT NOT NULL ,
	`email` TEXT NOT NULL ,
	`link` TEXT NOT NULL ,
	
	PRIMARY KEY (`id`)
) 
{$charset_collate}
ENGINE = InnoDB;
SQL;

	dbDelta($sql);
}
add_action('load-post.php', 'finalo_sidebar_meta_boxes');
add_action('load-post-new.php', 'finalo_sidebar_meta_boxes');

function finalo_sidebar_meta_boxes()
{
	add_action('add_meta_boxes', 'finalo_add_bank_meta_boxes');
}

function finalo_add_bank_meta_boxes()
{
	add_meta_box(
		'finalo_bank_ui',
		'Finalo Option',
		'finalo_bank_ui_meta_box',
		'banks',
		'side',
		'default'
	);
}
function finalo_bank_ui_meta_box($bank)
{
	wp_nonce_field(basename(__FILE__), 'finalo_bank_ui');
	$get_data = get_post_meta(get_the_ID(), 'finalo_bank_id', true);

?>
	<!-- <div class="acf-field acf-field-select">
		<div class="acf-label">
			<label class="components-base-control__label" for="finalo_bank_ui">Bank</label>
		</div>
		<div class="acf-input">
			<select type="text" name="finalo_bank_ui" id="finalo_bank_uix" class="edit-post-post-schedule js-example-basic-single js-states form-control w-100" value="<?= esc_attr(get_post_meta($bank->ID, 'finalo_bank_id', true)) ?>">
				<option>Select Bank</option>
			</select>
		</div>
	</div> -->
	<style>
		.participantRow.hide,
		.hide {
			display: none;
		}
	</style>

	<div class="show">
		<div class="acf-label">
			<label class="components-base-control__label" for="finalo_bank_ui">Default Bank Page</label>
		</div>
		<select type="text" name="finalo_default_bank_ui" class="edit-post-post-schedule js-example-basic-single js-states form-control w-100 finalo_bank_default_bank match" data-value="<?= 'test' ?>">
			<option>Select Default Bank</option>
		</select>
	</div>
	<div class="table table-hover" id="participantTable">

		<div class="participantRow hide">

			<div class="show">
				<div class="acf-label">
					<label class="components-base-control__label" for="finalo_bank_ui">Bank</label>
				</div>
				<select type="text" name="finalo_bank_ui" class="edit-post-post-schedule js-example-basic-single js-states form-control w-100 finalo_bank_data_hide match" value="">
					<option>Select Bank</option>
				</select>
			</div>
			<div class="show">
				<div class="acf-label">
					<label class="components-base-control__label" for="finalo_bank_ui">Product Category</label>
				</div>
				<select type="text" name="finalo_categories_ui" class="edit-post-post-schedule
						js-example-basic-single js-states form-control w-100 finalo_data_categories_hide match" value="">
					<option>Select Category</option>
				</select>
			</div>
			<div class="hide">
				<div class="acf-label">
					<label class="components-base-control__label" for="finalo_bank_ui">Product</label>
				</div>
				<select type="text" name="finalo_product_ui" class="edit-post-post-schedule
						js-example-basic-single js-states form-control w-100 finalo_data_product_hide match" value="">
					<option>Select Product</option>
				</select>
			</div>
			<div><button class="btn btn-danger remove button-link-delete" type="button">Remove</button></div>
		</div>
		<?php if ($get_data != '') : ?>

			<?php foreach ($get_data as $key => $value) : ?>


				<div class="participantRow show">

					<div class="show">
						<div class="acf-label">
							<label class="components-base-control__label" for="finalo_bank_ui">Bank</label>
						</div>
						<select type="text" name="finalo_bank_ui" class="edit-post-post-schedule js-example-basic-single js-states form-control w-100 finalo_bank_data_hide match" data-value="<?= $value['bank'] ?>">
							<option>Select Bank</option>
						</select>
					</div>
					<div class="show">
						<div class="acf-label">
							<label class="components-base-control__label" for="finalo_bank_ui">Product Category</label>
						</div>
						<select type="text" name="finalo_categories_ui" class="edit-post-post-schedule
							js-example-basic-single js-states form-control w-100 finalo_data_categories_hide match" data-value="<?= $value['category'] ?>">>
							<option>Select Category</option>
						</select>
					</div>
					<div class="show">
						<div class="acf-label">
							<label class="components-base-control__label" for="finalo_bank_ui">Product</label>
						</div>
						<select type="text" name="finalo_product_ui" class="edit-post-post-schedule
							js-example-basic-single js-states form-control w-100 finalo_data_product_hide match" data-value="<?= $value['product'] ?>">>
							<option>Select Product</option>
						</select>
					</div>
					<div><button class="btn btn-danger remove button-link-delete" type="button">Remove</button></div>
				</div>
			<?php endforeach ?>
		<?php endif; ?>
	</div>
	<div class="d-flex justify-content-between">
		<div id="addButtonRow">
			<div colspan="4">
				<button class="btn btn-large btn-success is-primary button-primary add" type="button">Add</button>
			</div>
		</div>
		<div id="submitButton">
			<div colspan="4">
				<button class="btn btn-large btn-success is-primary button-primary submit" type="button">Submit</button>
			</div>
		</div>



	</div>

<?php
}

