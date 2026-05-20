<?php

function finalo_settings() {

	// Imports bank data to temp directory
	if( isset( $_POST['Import']) && check_admin_referer("save_finalo")) {
		$filename = $_FILES['csv_file']['name'];
		$data = array();
		if (!empty($filename)) {
			$ext = substr(strrchr($filename,'.'),1);
			if (strpos('csv',$ext) === false) {
				$error = 'error';
				echo '<h2>Unable to upload file. Check file type - CSV only</h2>';
			} else {
				$uploads = wp_upload_dir();
				$csvFile = $uploads['basedir'].'/'.$filename;
				move_uploaded_file($_FILES['csv_file']['tmp_name'], $uploads['basedir'].'/'.$_FILES['csv_file']['name']);
				$csv = finalo_readCSV($csvFile);
				$arr = finalo_bank_fields();

				for ($i=1;$i<count($csv)-1;$i++) {
					if (!$csv[$i][1]) continue;
					$j=0;
					foreach ($arr as $item) {
						$data[$i][$item] = filter_var($csv[$i][$j], FILTER_SANITIZE_STRING);
						$j++;
					}
				}
				update_option('finalo_bank_temp', $data );
				update_option('finalo_show', false );

			}
		}
	}

	// Saves temp banks to DB
	if( isset( $_POST['Update']) && check_admin_referer("save_finalo")) {

		$data = get_option('finalo_bank_temp');
		delete_option('finalo_bank_temp');

		global $wpdb;

		// Empty the DB Table
		$wpdb->query("DELETE FROM ".FIN_DB_BANK);

		// Fill the DB Table
		foreach ($data as $row) {
			$wpdb->insert(FIN_DB_BANK, $row);
		}

		update_option('finalo_show', true );
		finalo_admin_notice("Data has been updated.");
	}
	
	// Clear temp banks to DB
	if( isset( $_POST['ClearData']) && check_admin_referer("save_finalo")) {

		delete_option('finalo_bank_temp');

		global $wpdb;

		// Empty the DB Table
		$wpdb->query("DELETE FROM ".FIN_DB_BANK);

		update_option('finalo_show', false );
		finalo_admin_notice("Data has been deleted.");
	}

	// Clears temp banks
	if( isset( $_POST['Cancel']) && check_admin_referer("save_finalo")) {
		delete_option('finalo_bank_temp');
		update_option('finalo_show', true );
	}
	
	// Hides current banks and show upload options
	if( isset( $_POST['NewUpload']) && check_admin_referer("save_finalo")) {
		delete_option('finalo_bank_temp');
		update_option('finalo_show', false );
		$newupload = true;
	}

	// Clears new banks upload option
	if( isset( $_POST['CancelNewUpload']) && check_admin_referer("save_finalo")) {
		update_option('finalo_show', true );
	}

	$live	= get_option('finalo_show' );

	if ($live) $temp = finalo_get_stored_banks();
	else $temp  = get_option('finalo_bank_temp');

	$content ='<div class="wrap">
	<div class="finalo-options">

	<form method="post" enctype="multipart/form-data" action="">

	<h1>Finalo Settings</h1>';

	// Table selection and shortcode
	$content .='<fieldset style="border: 1px solid #888888;padding:10px;margin-bottom:10px;">
	<h2>Table '.' Settings</h2>';
	$content .='<p>Add demo to your post or page using the shortcode [finalo]</p>';

	$content .='</fieldset>';
	
	// Bank data
	if (is_array($temp)) {

		// Review and Update
		$content .='<fieldset style="border: 1px solid #888888;padding:10px;margin-bottom:10px;">';

		if ($live) $content .='<h2>'.__('Bank Data', 'finalo').' '.'</h2>';
		else $content .= '<h2>'.__('Uploaded Bank Data', 'finalo').' '.'</h2>
		<h2 style="color:red;font-weight:900;">'.__('WARNING', 'finalo').'!</h2><p>'.__('This data has not been saved to the database', 'finalo').'. '.__('To complete the import click the <b>Update Data Table</b> button or Cancel', 'finalo').'.</p>';
		
		$path = plugins_url( '/finalo/images/');
		
		$content .= '<table>';

			$content .= '<tr>
			<th>Key</th>
			<th>Name</th>
			<th>Email</th>
			<th>Link</th>
			<th>Logo</th>
			</tr>';
		
		foreach ($temp as $row) {

			$content .= '<tr>
			<td>'.$row['key'].'</td>
			<td>'.$row['bank_name'].'</td>
			<td>'.$row['email'].'</td>
			<td>'.$row['link'].'</td>
			<td><img src="'.$path.$row['key'].'.png" style="width:60px"></td>
			</tr>';
			
		}
		$content .= '</table>';

		if ($live) $content .= '<p><input type="submit" name="'.__('NewUpload', 'finalo').'" class="button-secondary" value="'.__('Upload new dataset', 'finalo').'" /> <input type="submit" name="ClearData" class="button-secondary" value="Clear Data" onclick="return window.confirm( \'Are you sure you want to clear all data?\' );"/></p>';
		else $content .= '<p><input type="submit" name="Update" class="button-primary" value="'.__('Update Data Table', 'finalo').'" onclick="return window.confirm( \'Are you sure you want to update the data?\' );"/> <input type="submit" name="Cancel" class="button-secondary" value="'.__('Cancel', 'finalo').'" /></p>'; 

		$content .= '</fieldset>';

	} else {

		// Import data
		$content .='<fieldset style="border: 1px solid #888888;padding:10px;margin-bottom:10px;">

		<h2>'.__('Bank Data', 'finalo').'</h2>
		<p>'.__('Select Bank CSV', 'finalo').': <input name="csv_file" type="file"/></p>
		<h2 style="color:red;font-weight:900;">'.__('WARNING', 'finalo').'!</h2><p>'.__('This is a two step process', 'finalo').'. '.__('Uploading the CSV will save the bank data to a temporary file but not update the database', 'finalo').'. '.__('After reviewing the bank data you will need to update the database', 'finalo').'.</p>
		<p><input type="submit" name="Import" class="button-secondary" value="'.__('Upload Bank CSV', 'finalo').'" />';

		if ($newupload) {
			$content .= ' <input type="submit" name="CancelNewUpload" class="button-secondary" value="'.__('Cancel', 'finalo').'" />';
			update_option('finalo_show', true );
		}

		$content .= '</p>

	</fieldset>';
	}
	
	$content .= '<fieldset style="border: 1px solid #888888;padding:10px;margin-bottom:10px;">

	<h2>Plugin Details</h2>
	
	<table>
	<tr><th>Plugin</th><th>Shortcode</th><th>Settings</th></tr>
	<tr><td>Bank data</td><td></td><td></td></tr>
	<tr><td>Autolening</td><td>[finalo1]</td><td><a href="'.admin_url().'admin.php?page=finalo1/settings.php">Settings</a></td></tr>
	<tr><td>Zichtrekeningen</td><td>[finalo2]</td><td><a href="'.admin_url().'admin.php?page=finalo2/settings.php">Settings</a></td></tr>
	<tr><td>Fietslening</td><td>[finalo3]</td><td><a href="'.admin_url().'admin.php?page=finalo3/settings.php">Settings</a></td></tr>
	<tr><td>Motorfiets lening</td><td>[finalo4]</td><td><a href="'.admin_url().'admin.php?page=finalo4/settings.php">Settings</a></td></tr>
	<tr><td>Mobilehome lening</td><td>[finalo5]</td><td><a href="'.admin_url().'admin.php?page=finalo5/settings.php">Settings</a></td></tr>
	<tr><td>Renovatielening </td><td>[finalo6]</td><td><a href="'.admin_url().'admin.php?page=finalo6/settings.php">Settings</a></td></tr>
	<tr><td>Groene lening</td><td>[finalo7]</td><td><a href="'.admin_url().'admin.php?page=finalo7/settings.php">Settings</a></td></tr>
	<tr><td>Geldreserve</td><td>[finalo8]</td><td><a href="'.admin_url().'admin.php?page=finalo8/settings.php">Settings</a></td></tr>
	<tr><td>Hergroeperen kredieten</td><td>[finalo9]</td><td><a href="'.admin_url().'admin.php?page=finalo9/settings.php">Settings</a></td></tr>
	<tr><td>Persoonlijke lening</td><td>[finalo10]</td><td><a href="'.admin_url().'admin.php?page=finalo10/settings.php">Settings</a></td></tr>
	<tr><td>Tak21</td><td>[finalo11]</td><td><a href="'.admin_url().'admin.php?page=finalo11/settings.php">Settings</a></td></tr>
	<tr><td>Pensioensparen</td><td>[finalo12]</td><td><a href="'.admin_url().'admin.php?page=finalo12/settings.php">Settings</a></td></tr>
	<tr><td>Langetermijnsparen</td><td>[finalo13]</td><td><a href="'.admin_url().'admin.php?page=finalo13/settings.php">Settings</a></td></tr>
	<tr><td>Pensioenspaarverzekering</td><td>[finalo14]</td><td><a href="'.admin_url().'admin.php?page=finalo14/settings.php">Settings</a></td></tr>
	<tr><td>Spaarrekeningen</td><td>[finalo15]</td><td><a href="'.admin_url().'admin.php?page=finalo15/settings.php">Settings</a></td></tr>
	<tr><td>Termijnrekeningen</td><td>[finalo16]</td><td><a href="'.admin_url().'admin.php?page=finalo16/settings.php">Settings</a></td></tr>
	</table>

	</fieldset>';

	$content .= wp_nonce_field("save_finalo");
	$content .='</form>
	</div>
	</div>';
	echo $content;
}

// CSV import
function finalo_readCSV($csvFile){
	$file_handle = fopen($csvFile, 'r');
	while (!feof($file_handle) ) $line_of_text[] = fgetcsv($file_handle, 1024);
	fclose($file_handle);
	return $line_of_text;
}

// Admin Notice
function finalo_admin_notice($message) {if (!empty( $message)) echo '<div class="updated"><p>'.$message.'</p></div>';}

// Init
function finalo_page_init() {
	//add_options_page('Finalo', 'Finalo', 'manage_options', __FILE__, 'finalo_settings');
	add_menu_page( 
		__( 'Finalo', 'finalo' ),
		'Finalo menu',
		'manage_options',
		'finalo',
		'finalo_settings',
		// plugins_url( 'myplugin/images/icon.png' ),
		6
	); 
}


// Actions
add_action('admin_menu', 'finalo_page_init');
add_action('admin_notices', 'finalo_admin_notice' );