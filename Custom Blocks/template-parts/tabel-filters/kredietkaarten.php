<div class="bank-filter-group-inner">

	<h6 class="bank-filter-group-title"><?php the_title(); ?></h1>

		<?php // Bank filter 
		include('_result-count.php');
		?>
		<div class="selectordiv">
			<select class="minimal" data-filter-populate data-filter-select data-filter-key="bank">
				<option value=""><?php _e('Geen filter - Toon alle producten', 'bankshopper'); ?></option>
			</select>
		</div>


		<div class="credit_filter finaloselector" data-filter-checkbox-group="kredietkaarten">

			<?php // Kaarttype checkboxes 
			?>
			<?php // Kaart prepaid 
			?>
			<div>
				<input class="bank-filter bank-filter--checkbox" type="checkbox" data-filter-click data-filter-key="prepaid" data-filter-value="1">
			<label><span><?php _e('Prepaid kaarten', 'bankshopper'); ?></span></label>
			</div>
			<?php // Kaart studenten 
			?>
			<div>
			<input class="bank-filter bank-filter--checkbox" type="checkbox" data-filter-click data-filter-key="studenten" data-filter-value="1">
			<label><span><?php _e('Voor studenten', 'bankshopper'); ?></span></label>
			</div>
			
			<?php // Kaart inclusief verzekeringen 
			?>
			<div>
				<input class="bank-filter bank-filter--checkbox" type="checkbox" data-filter-click data-filter-key="incl" data-filter-value="1">
			<label><span><?php _e('Inclusief verzekeringen', 'bankshopper'); ?></span></label>
			</div>
			
			<?php // Kaart bijdrage < €10 
			?>
			<div>
				<input class="bank-filter bank-filter--checkbox" type="checkbox" data-filter-click data-filter-key="bijdrage10" data-filter-value="1">
			<label><span><?php _e('Bijdrage < €10', 'bankshopper'); ?></span></label>
			</div>
			
			
			<?php // Kaart extra kortingen 
			?>
			<div>
				<input class="bank-filter bank-filter--checkbox" type="checkbox" data-filter-click data-filter-key="kortingen" data-filter-value="1">
    			<label><span><?php _e('Extra kortingen', 'bankshopper'); ?></span></label>
			</div>
			
			<?php // Kaart gespreid terugbetalen 
			?>
			<div>
				<input class="bank-filter bank-filter--checkbox" type="checkbox" data-filter-click data-filter-key="gespreid" data-filter-value="1">

			<label><span><?php _e('Gespreid terugbetalen', 'bankshopper'); ?></span></label>
			</div>
			
			<?php // Kaart keuze zichtrekening 
			?>
			<div>
				<input class="bank-filter bank-filter--checkbox" type="checkbox" data-filter-click data-filter-key="zichtrekening" data-filter-value="1">

			<label><span><?php _e('Keuze zichtrekening', 'bankshopper'); ?></span></label>
			</div>
		</div>

</div>