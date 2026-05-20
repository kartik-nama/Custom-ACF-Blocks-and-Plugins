<div class="bank-filter-group-inner">

	<h6 class="bank-filter-group-title"><?php the_title(); ?></h1>

	<?php
	include('_result-count.php');
	$terms = get_terms( array(
		'taxonomy' => 'bank-bedrag-maand',
		'fields' => 'names',
		// 'hide_empty' => true,
	) );
	$filter_key = 'bedragmaand';
	$sort_by = 'rente';
	$default = $args['defalut'];
	$default = $default ? get_term_field( 'name', $default ) : '';
$array_term =array();
foreach  ( $posts as   $post) {
	$term_obj_list = get_the_terms( $post, 'bank-bedrag-maand' );

 foreach ($term_obj_list as $key => $value) {
	$term_obj_lists =get_term_by('id',$value->term_id,  'bank-bedrag-maand');
	if(!in_array($term_obj_lists->name,$array_term)){
			array_push($array_term,$term_obj_lists->name);
	}
 }
}
		
	?>
	<div class="bank-filter-radio-wrapper bank-6-cols credit_filter finaloselector"
	 data-filter-populate 
	 data-filter-radios 
	 data-filter-key="<?php echo esc_attr( $filter_key ); ?>" 
	 data-default="<?php echo esc_attr( $default ); ?>" d
	 ata-filter-sort="<?php echo esc_attr( $sort_by ); ?>" 
	 data-population-type="show">
		<?php foreach ($array_term as $name ) { ?>
			
			<div >
			<input class="bank-filter bank-filter--checkbox" type="radio"
							name="sort-en-filter-radios" 
							data-filter-click data-filter-key="<?php echo esc_attr( $filter_key ); ?>" 
							data-filter-value="<?php echo esc_attr( $name ); ?>" 
							data-sort-asc="<?php echo esc_attr( $sort_by ); ?>" 
							<?php checked( $default, $name ); ?>>
						<label class="uk-display-block uk-hidden" >
							<span><?php echo $name; ?></span>
						</label>
			</div>
			
		<?php } ?>
	</div>

	<?php /*
	<div class="bank-filter-radio-wrapper bank-4-cols" data-filter-populate data-filter-radios data-filter-key="bedragmaand" data-default="<?php echo esc_attr( $default ); ?>" data-filter-sort="rente"></div>
	*/ ?>

</div>
