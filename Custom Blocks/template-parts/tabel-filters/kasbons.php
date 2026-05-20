<div class="bank-filter-group-inner">

	<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

	<?php // Termijn duur filter ?>

	<?php
	$termijn_duur_terms = get_terms( array(
		'taxonomy' => 'bank-termijn-duur',
		'fields' => 'names',
		'hide_empty' => false,
	) );
	//echo '<pre>'; var_export( $termijn_duur_terms ); echo '</pre>';
	?>

	<?php $filter_key = 'termijn-duur'; ?>
	<?php $sort_by = ''; ?>
	<?php $default = get_post_meta( get_the_ID(), 'bank-default-termijn-duur', true ); ?>
	<?php $default = $default ? get_term_field( 'name', $default ) : ''; ?>

	<?php /*
	<div class="bank-filter-radio-wrapper bank-6-cols" data-filter-populate data-filter-radios data-filter-key="termijn-duur" data-default="<?php echo esc_attr( $default ); ?>"></div>
	*/ ?>

	<div class="bank-filter-radio-wrapper bank-6-cols" data-filter-populate data-filter-radios data-filter-key="<?php echo esc_attr( $filter_key ); ?>" data-default="<?php echo esc_attr( $default ); ?>" data-filter-sort="<?php echo esc_attr( $sort_by ); ?>" data-population-type="show">
		<?php foreach ( $termijn_duur_terms as $name ) { ?>
			<label class="uk-display-block uk-hidden">
				<input class="bank-filter bank-filter--radio" type="radio" name="sort-en-filter-radios" data-filter-click data-filter-key="<?php echo esc_attr( $filter_key ); ?>" data-filter-value="<?php echo esc_attr( $name ); ?>" data-sort-asc="<?php echo esc_attr( $sort_by ); ?>" <?php checked( $default, $name ); ?>><!--
				--><span><?php echo $name; ?></span>
			</label>
		<?php } ?>
	</div>

</div>
