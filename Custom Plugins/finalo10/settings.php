<?php

function finalo10_settings() {
	
	$newupload = false;
	
	// Imports car data to temp directory
	if( isset( $_POST['ImportDemo']) && check_admin_referer("save_finalo10")) {
		$filename = $_FILES['demo_file']['name'];
		$data = array();
		if (!empty($filename)) {
			$ext = substr(strrchr($filename,'.'),1);
			if (strpos('csv',$ext) === false) {
				$error = 'error';
				echo '<h2>Unable to upload file. Check file type - CSV only</h2>';
			} else {
				$uploads = wp_upload_dir();
				$csvFile = $uploads['basedir'].'/'.$filename;
				move_uploaded_file($_FILES['demo_file']['tmp_name'], $uploads['basedir'].'/'.$_FILES['demo_file']['name']);
				$csv = finalo_readCSV($csvFile);
				$arr = finalo10_data_fields();

				for ($i=1;$i<count($csv)-1;$i++) {
					if (!$csv[$i][1]) continue;
					$j=0;
					foreach ($arr as $item) {
						$data[$i][$item] = filter_var($csv[$i][$j], FILTER_SANITIZE_STRING);
						$j++;
					}
				}
				update_option('finalo10_demo_temp', $data );
				update_option('finalo10_demo_show', false );

			}
		}
	}
	
	// Saves temp data to DB
	if( isset( $_POST['UpdateDemo']) && check_admin_referer("save_finalo10")) {

		$data = get_option('finalo10_demo_temp');
		delete_option('finalo10_demo_temp');

		global $wpdb;

		// Empty the DB Table
		$wpdb->query("DELETE FROM ".FIN10_DB_DATA);

		// Fill the DB Table
		foreach ($data as $row) {
			$wpdb->insert(FIN10_DB_DATA, $row);
		}

		update_option('finalo10_demo_show', true );
		finalo_admin_notice("Data has been updated.");
	}

	// Clears temp data
	if( isset( $_POST['CancelDemo']) && check_admin_referer("save_finalo10")) {
		delete_option('finalo10_demo_temp');
		update_option('finalo10_demo show', true );
	}
	
	// Hides current data and show upload options
	if( isset( $_POST['NewDemoUpload']) && check_admin_referer("save_finalo10")) {
		delete_option('finalo10_demo_temp');
		update_option('finalo10_demo_show', false );
		$newupload = true;
	}

	// Clears new upload option
	if( isset( $_POST['CancelNewDemoUpload']) && check_admin_referer("save_finalo10")) {
		update_option('finalo10_demo_show', true );
	}

	$livedemo	= get_option('finalo10_demo_show' );
	
	if ($livedemo) $tempdemo = finalo10_get_stored_data();
	else $tempdemo  = get_option('finalo10_demo_temp');

	$content ='<div class="wrap">
	<div class="finalo10-options">

	<form method="post" enctype="multipart/form-data" action="">

	<h1>Persoonlijke lening Settings</h1>';

	// Table selection and shortcode
	$content .='<fieldset style="border: 1px solid #888888;padding:10px;margin-bottom:10px;">';
	$content .='<p>Add to your post or page using the shortcode [finalo10]</p>';

	$content .='</fieldset>';

	// Data
	if (is_array($tempdemo)) {

		// Review and Update
		$content .='<fieldset style="border: 1px solid #888888;padding:10px;margin-bottom:10px;">';

		if ($livedemo) $content .='<h2>'.__('Comparison Data', 'finalo10').' '.'</h2>';
		else $content .= '<h2>'.__('Uploaded Data', 'finalo10').' '.'</h2>
		<h2 style="color:red;font-weight:900;">'.__('WARNING', 'finalo10').'!</h2><p>'.__('This data has not been saved to the database', 'finalo10').'. '.__('To complete the import click the <b>Update Data</b> button or Cancel', 'finalo10').'.</p>';
		$terms = get_terms(array(
			'taxonomy'   => 'product_category',
			'hide_empty' => false,
		));
		$content .='<select name="categtory" class="category_selection">';
		$content .='<option>Select Category</option>';
		$setting_page_query = str_replace("/settings.php","_setting",$_GET['page']);
		$finalo_setting_option = get_option($setting_page_query);
		
			
		foreach ($terms as $term) {
			$content .='<option value="'.$term->term_id.'" '.($finalo_setting_option==$term->term_id?'selected':'').'>'.$term->slug.'</option>';
			
		}
		$content .='</select>';
		$content .='<button id="selected_category" class="button button-primary">Select the Bank Category</button>';
		$content .='<button id="remove_category" class="button button-danger">Remove Category From Bank</button>';
		$content .='<button id="apply_category" class="button button-primary">Apply Bank Category</button>';
		$content .='<div id="comparison_review">';
		
		$content .= '<table>';
		$content .= '<tr>
			<th>Key</th>
			<th>Product</th>
			<th>Min Loan</th>
			<th>Max Loan</th>
			<th>Min Term</th>
			<th>Max Term</th>
			<th>Rate</th>
			<th>Rating</th>
			<th>Link</th>
			<th>Pension Type</th>
			</tr>';
		
		foreach ($tempdemo as $row) {

			$content .= '<tr>
			<td>'.$row['bank_id'].'</td>
			<td>'.$row['product_name'].'</td>
			<td>'.$row['min_loan'].'</td>
			<td>'.$row['max_loan'].'</td>
			<td>'.$row['min_term'].'</td>
			<td>'.$row['max_term'].'</td>
			<td>'.$row['rate'].'</td>
			<td>'.$row['rating'].'</td>
			<td>'.$row['link'].'</td>
			<td>'.$row['type'].'</td>
			</tr>';
			
		}
		$content .= '</table>';
		$content .= '</div>';

		if ($livedemo) $content .= '<p><input type="submit" name="'.__('NewDemoUpload', 'finalo10').'" class="button-secondary" value="'.__('Upload new dataset', 'finalo10').'" /> </p>';
		else $content .= '<p><input type="submit" name="UpdateDemo" class="button-primary" value="'.__('Update Data Table', 'finalo10').'" onclick="return window.confirm( \'Are you sure you want to update the data?\' );"/> <input type="submit" name="CancelDemo" class="button-secondary" value="'.__('Cancel', 'finalo10').'" /></p>'; 

		$content .= '</fieldset>';

	} else {

		// Import data
		$content .='<fieldset style="border: 1px solid #888888;padding:10px;margin-bottom:10px;">

		<h2>'.__('Comparison Data', 'finalo10').'</h2>
		<p>'.__('Select CSV', 'finalo10').': <input name="demo_file" type="file"/></p>
		<h2 style="color:red;font-weight:900;">'.__('WARNING', 'finalo10').'!</h2><p>'.__('This is a two step process', 'finalo10').'. '.__('Uploading the CSV will save the data to a temporary file but not update the database', 'finalo10').'. '.__('After reviewing the data you will need to update the database', 'finalo10').'.</p>
		<p><input type="submit" name="ImportDemo" class="button-secondary" value="'.__('Upload CSV', 'finalo10').'" />';

		if ($newupload) {
			$content .= ' <input type="submit" name="CancelNewDemoUpload" class="button-secondary" value="'.__('Cancel', 'finalo10').'" />';
			update_option('finalo10_demo_show', true );
		}

		$content .= '</p>

	</fieldset>';
	}

	$content .= wp_nonce_field("save_finalo10");
	$content .='</form>
	</div>
	</div>';
	echo $content;
}

// Init
function finalo10_page_init() {
	//add_options_page('Persoonlijke lening', 'Persoonlijke lening', 'manage_options', __FILE__, 'finalo10_settings');
	add_submenu_page(
		'finalo',
		'Persoonlijke lening', 
		'Persoonlijke lening',
		'manage_options',
		__FILE__,
		'finalo10_settings' );
	}

// Actions
add_action('admin_menu', 'finalo10_page_init');