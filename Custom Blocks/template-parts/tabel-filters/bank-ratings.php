
<div class="uk-grid uk-grid-collapse">
	<div class="uk-width-medium-2-3 uk-width-large-3-4">
		<div class="bank-filter-group-inner">

			<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

			<select data-filter-populate data-filter-select data-filter-key="bank" class="uk-margin-bottom">
				<option value=""><?php _e( 'Geen filter - toon alle banken', 'bankshopper' ); ?></option>
			</select>

			<div class="bank-filter-radio-wrapper bank-4-cols uk-margin-top">
				<label class="bank-filter bank-filter--radio">
					<?php //todo Clear rating filter ?>
					<input type="radio" name="sort-en-filter-radios" data-sort-asc="bank" checked="checked" data-clear-filters>
					<span><?php _e( 'Bank', 'bankshopper' ); ?></span>
				</label><br>
				<label class="bank-filter bank-filter--radio">
					<input type="radio" name="sort-en-filter-radios" data-sort-desc="moodys" data-filter-click data-filter-key="moodys" data-filter-value="" data-filter-sort="moodys">
					<span><?php _e( 'Rating Moody\'s', 'bankshopper' ); ?></span>
				</label><br>
				<label class="bank-filter bank-filter--radio">
					<input type="radio" name="sort-en-filter-radios" data-sort-desc="snp" data-filter-click data-filter-key="snp" data-filter-value="" data-filter-sort="snp">
					<span><?php _e( 'Rating S&P', 'bankshopper' ); ?></span>
				</label><br>
				<label class="bank-filter bank-filter--radio">
					<input type="radio" name="sort-en-filter-radios" data-sort-desc="fitch" data-filter-click data-filter-key="fitch" data-filter-value="" data-filter-sort="fitch">
					<span><?php _e( 'Rating Fitch', 'bankshopper' ); ?></span>
				</label><br>
			</div>

		</div>
	</div>
	<div class="bank-filter-header-sidebar-wrapper uk-width-medium-1-3 uk-width-large-1-4">
		<div class="bank-filter-header-sidebar">
			<div class="bank-filter-group-inner">

				<div class="uk-text-large">
					<h4><?php _e( 'Legende:', 'bankshopper' ); ?></h4>
				</div>

				<div class="uk-margin-bottom">
					<?php _e( 'Rating Moody\'s', 'bankshopper' ); ?><br>
					<i class="uk-icon-square -green"></i> AAA &nbsp;
					<i class="uk-icon-square -red"></i> C
				</div>

				<div class="uk-margin-bottom">
					<?php _e( 'Rating S&P', 'bankshopper' ); ?><br>
					<i class="uk-icon-square -green"></i> AAA &nbsp;
					<i class="uk-icon-square -red"></i> D
				</div>

				<?php _e( 'Rating Fitch', 'bankshopper' ); ?><br>
				<i class="uk-icon-square -green"></i> AAA &nbsp;
				<i class="uk-icon-square -red"></i> CCC

			</div>
		</div>
	</div>
</div>
