<div class="bank-filter-group-inner">

	<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

	<?php
	$terms = get_terms( array(
		'taxonomy' => 'bank-bedrag-maand',
		'fields' => 'names',
		//'hide_empty' => false,
	) );
	$filter_key = 'bedragmaand';
	$sort_by = 'rente';
	$default = get_post_meta( get_the_ID(), 'bank-default-bedragmaand', true );
	$default = $default ? get_term_field( 'name', $default ) : '';
	?>
	<div class="bank-filter-radio-wrapper bank-6-cols" data-filter-populate data-filter-radios data-filter-key="<?php echo esc_attr( $filter_key ); ?>" data-default="<?php echo esc_attr( $default ); ?>" data-filter-sort="<?php echo esc_attr( $sort_by ); ?>" data-population-type="show">
		<?php foreach ( $terms as $name ) { ?>
			<label class="uk-display-block uk-hidden">
				<input class="bank-filter bank-filter--radio" type="radio" name="sort-en-filter-radios" data-filter-click data-filter-key="<?php echo esc_attr( $filter_key ); ?>" data-filter-value="<?php echo esc_attr( $name ); ?>" data-sort-asc="<?php echo esc_attr( $sort_by ); ?>" <?php checked( $default, $name ); ?>><!--
				--><span><?php echo $name; ?></span>
			</label>
		<?php } ?>
	</div>

	<?php /*
	<div class="bank-filter-radio-wrapper bank-6-cols" data-filter-populate data-filter-radios data-filter-key="bedragmaand" data-default="<?php echo esc_attr( $default ); ?>" data-filter-sort="rente"></div>
	*/ ?>

</div>
