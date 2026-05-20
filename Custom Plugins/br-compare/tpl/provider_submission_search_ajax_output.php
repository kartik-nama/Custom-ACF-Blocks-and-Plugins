<table id="br-tbl" class="wp-list-table widefat fixed striped posts" data-found="<?=$bs->records_found?>">
		<colgroup>
			<col width="100">
            <col width="48" align="center">
            <col>
            <col>
			<col>
			<col width="320">
			<col>
            <col width="25" align="center">
		</colgroup>
	<thead>
	<tr>
		<!-- th><?=date('T O')?></th -->
		<th>Submitted</th>
		<th>Lng</th>
		<th>Naam</th>
        <th>E-mailadres</th>
        <th>Telefoonnummer</th>
		<th>Providers</th>
		<th>Opmerkingen</th>
		<th></th>
	</tr>
	</thead>
	<tbody id="result">
	<?php
    foreach ($result as $row ){

		$datetime = explode(' ', $row['date_submitted']);

	    $address = $providers = null;

	    $address .= $row['street'];
	    $address .= $row['building_number'] ? ' ' . $row['building_number'] : null;
	    $address .= $row['zipcode'] || $row['city'] ? ',' : null;
	    $address .= $row['zipcode'] ? ' ' . $row['zipcode'] : null;
	    $address .= $row['city'] ? ' ' . $row['city'] : null;

		$name = "<span class='honorific'>{$row['honorific']}</span><strong>";
		$name .= trim("{$row['fname']} <span class='lname'>{$row['lname']}</span></strong>");
		$name .= $address ? "<span class='address'>" . stripslashes($address) . "</span>" : null;


		if( preg_match( '/(\d{3})(\d{3})(\d{4})$/', preg_replace('/[^0-9]/', '', $row['tel']),  $matches ) ){
			//$row['tel'] = $matches[1] . '-' .$matches[2] . '-' .$matches[3];
		}

	    $accessibility = $row['accessibility'] ? "<span class=\"accessibility\">" . stripslashes($row['accessibility']) . "</span>" : null;

	    if( !isset($matches[1]) ){
			$row['tel'] = $accessibility;
        }else{
			$row['tel'] .= $accessibility;
        }

		foreach ($row['providers'] as $provider){
		    $providers .= "<span class='broker-badge' data-bid=\"{$provider['provider_id']}\">{$provider['provider_name']}</span>";
        }

?>		<tr data-id="<?=$row['id']?>" data-hash="<?=$row['hash']?>" data-lang="<?=$row['lang']?>">
            <td title="<?=$datetime[1]?>"><?=$datetime[0]?><span class="time_submitted"><?=$datetime[1]?></span></td>
			<td><?=$row['lang']?></td>
			<td><?=$name?></td>
            <td><email><?=$row['email']?></email> <span class="br-resend br-action" data-action="send">resend</span></td>
            <td><?=$row['tel']?></td>
			<td><?=$providers?></td>
			<td class="comments"><?=stripslashes($row['comments'])?></td>
			<td class="br-action br-delete" data-action="delete" title="Delete this record (This cannot be restored!)">&times;</td>
		</tr>
	<?php } ?>
	</tbody>
    <?php  if($bs->total_pages > 1){ ?>
	<tfoot>
		<tr>
			<td colspan="8">
				<div class="tablenav-pages">
					<?php
						$totalItems = $bs->records_found;
						$itemsPerPage = $bs->rpp;
						$currentPage = $bs->cp;
						$urlPattern = '(:num)';

						if (!class_exists('Paginator')) {
							$path = plugin_dir_path(__DIR__) . 'classes' . DIRECTORY_SEPARATOR . 'Paginator.php';
							include( $path );
						}

						$paginator = new Paginator($totalItems, $itemsPerPage, $currentPage, $urlPattern);
						echo $paginator;
						?>
				</div>
			</td>
		</tr>
	</tfoot>
	<?php } ?>
</table>