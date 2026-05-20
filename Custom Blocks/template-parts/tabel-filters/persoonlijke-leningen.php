<div class="bank-filter-group-inner">

	<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

	<?php //todo verwissel table header text (rente 10 jaar) ?>

	<?php // Select filter (auto populated) ?>
	<?php /*
	<h3 class="bank-filter-title">Filtering by select (auto populated)</h3>
	<select class="bank-filter bank-filter--select" data-filter-populate data-filter-select data-filter-key="bank">
		<option value=""><?php _e( 'Alle', 'bankshopper' ); ?></option>
	</select>
	*/ ?>

	<?php // Select filter (auto populated) ?>
	<?php /*
	<h3 class="bank-filter-title">Filtering by select (manually populated)</h3>
	<select class="bank-filter bank-filter--select" data-filter-select data-filter-key="bank">
		<option value=""><?php _e( 'Alle', 'bankshopper' ); ?></option>
		<option value="Cetelem">Cetelem</option>
		<option value="ABK Bank">ABK Bank</option>
	</select>
	*/ ?>

	<?php // Radio sorter (manually populated) ?>
	<?php /*
	<h3 class="bank-filter-title">Filter + sort by radio (manually populated)</h3>
	<div class="bank-filter-radio-wrapper">
		<?php $terms = get_terms( 'bank-bedrag-maand', array( 'hide_empty' => false, ) ); ?>
		<?php foreach ( $terms as $term ) { ?>
			<label class="bank-filter bank-filter--radio">
				<input type="radio" name="sort-en-filter-radios" data-filter-click data-filter-key="bedragmaand" data-sort-asc="rente" data-filter-value="<?php echo esc_attr( $term->term_id ); ?>">
				<span><?php echo $term->name; ?></span>
			</label><br>
		<?php } ?>
	</div>
	*/ ?>

	<?php /*
	<h3 class="bank-filter-title">Filter + sort by radio (auto populated)</h3>
	<?php $default = get_post_meta( get_the_ID(), 'bank-default-bedragmaand', true ); ?>
	<?php $default = $default ? get_term_field( 'name', $default ) : ''; ?>
	<div class="bank-filter-radio-wrapper bank-6-cols" data-filter-populate data-filter-radios data-filter-key="bedragmaand" data-default="<?php echo esc_attr( $default ); ?>" data-filter-sort="rente"></div>
	*/ ?>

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

</div>
