<div class="bank-filter-group-inner">

	<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

	<div class="bank-filter-radio-wrapper bank-4-cols">
		<label class="bank-filter bank-filter--radio">
			<input type="radio" name="sort-en-filter-radios" data-sort-asc="aankoopkosten">
			<span><?php _e( 'Aankoopkosten', 'bankshopper' ); ?></span>
		</label><br>
		<label class="bank-filter bank-filter--radio">
			<input type="radio" name="sort-en-filter-radios" data-sort-desc="rend3j">
			<span><?php _e( 'Rend. % 3j.', 'bankshopper' ); ?></span>
		</label><br>
		<label class="bank-filter bank-filter--radio">
			<input type="radio" name="sort-en-filter-radios" data-sort-desc="rend5j">
			<span><?php _e( 'Rend. % 5j.', 'bankshopper' ); ?></span>
		</label><br>
		<label class="bank-filter bank-filter--radio">
                    <input type="radio" name="sort-en-filter-radios" data-sort-desc="rend10j" checked="checked">
			<span><?php _e( 'Rend. % 10j.', 'bankshopper' ); ?></span>
		</label><br>
	</div>

</div>
