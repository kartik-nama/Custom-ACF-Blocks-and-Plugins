<div class="bank-filter-group-inner">

	<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

	<div class="uk-grid uk-grid-collapse">
		<div class="uk-width-medium-1-3">

			<h3 class="bank-filter-title"><?php _e( 'Formule', 'bankshopper' ); ?></h3>

			<?php // Rentevoet filter (auto populated) ?>
			<?php /*
			<select data-filter-populate data-filter-select data-filter-key="rentevoet"></select>
			*/ ?>

			<?php // Rentevoet filter (manually populated) ?>
			<?php $terms = get_terms( 'bank-rentevoet', array( 'hide_empty' => false, ) ); ?>
			<select class="bank-filter bank-filter--select" data-filter-select data-filter-key="rentevoet" style="    margin-bottom: 10px;">
				<?php foreach ( $terms as $term ) { ?>
					<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo $term->name; ?></option>
				<?php } ?>
			</select>

		</div>
		<div class="uk-width-medium-2-3">

			<?php // Rente duur filter+sorter ?>

			<?php
			$terms = get_terms( array(
				'taxonomy' => 'bank-rente-duur',
				'fields' => 'names',
				'hide_empty' => false,
			) );
			$filter_key = 'renteduur';
			$sort_by = 'rente';
			$default = get_post_meta( get_the_ID(), 'bank-default-renteduur', true );
			$default = $default ? get_term_field( 'name', $default ) : '';
			?>

			<?php /*
			<div class="bank-filter-radio-wrapper bank-3-cols" data-filter-populate data-filter-radios data-filter-key="renteduur" data-default="<?php echo esc_attr( $default ); ?>" data-filter-sort="rente"></div>
			*/ ?>
			<div class="bank-filter-radio-wrapper bank-3-cols" data-filter-populate data-filter-radios data-filter-key="<?php echo esc_attr( $filter_key ); ?>" data-default="<?php echo esc_attr( $default ); ?>" data-filter-sort="<?php echo esc_attr( $sort_by ); ?>" data-population-type="show">
				<?php foreach ( $terms as $name ) { ?>
					<label class="uk-display-block uk-hidden">
						<input class="bank-filter bank-filter--radio" type="radio" name="sort-en-filter-radios" data-filter-click data-filter-key="<?php echo esc_attr( $filter_key ); ?>" data-filter-value="<?php echo esc_attr( $name ); ?>" data-sort-asc="<?php echo esc_attr( $sort_by ); ?>" <?php checked( $default, $name ); ?>><!--
						--><span><?php echo $name; ?></span>
					</label>
				<?php } ?>
			</div>

		</div>
	</div>
</div>
