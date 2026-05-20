
<div class="uk-grid uk-grid-collapse">
	<div class="uk-width-medium-2-3 uk-width-large-3-4">
		<div class="bank-filter-group-inner">

			<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

			<?php // Stap 1 ?>
			<div class="spaartest-step-wrapper spaartest-step-wrapper--step1">
				<h3 class="bank-filter-title"><?php _e( 'Wat is uw huidige bank?', 'bankshopper' ); ?></h3>
				<select class="bank-spaartest-step1" data-filter-populate data-filter-select data-filter-key="bank">
					<option value=""><?php _e( 'Selecteer uw bank', 'bankshopper' ); ?></option>
				</select>
				<button class="bank-spaartest-step1-button uk-button uk-button-large uk-button-primary" disabled><?php _e( 'Naar stap 2', 'bankshopper' ); ?></button>
			</div>

			<?php // Stap 2 ?>
			<div class="spaartest-step-wrapper spaartest-step-wrapper--step2" style="display: none;">
				<h3 class="bank-filter-title"><?php _e( 'Wat is uw huidige spaarrekening?', 'bankshopper' ); ?></h3>
				<?php
				// Get all spaarrekeningen
				$spaarrekeningen = get_posts( array(
					'post_type' => 'bank-rekeningen',
					'fields' => 'ids',
					'numberposts' => -1,
					'tax_query' => array(
						array(
							'taxonomy' => 'bank-rekening-type',
							'field' => 'slug',
							'terms' => array(
								'spaarrekening',
								'spaarrekening-baby',
								'spaarrekening-ondernemer',
							),
						),
					),
					'suppress_filters' => false,
				) );
				$spaarrekeningen = is_array( $spaarrekeningen ) ? $spaarrekeningen : array();
				$banken = array();
				foreach ( $spaarrekeningen as $post_id ) {
					$bank_id = get_post_meta( $post_id, 'bank-rekening-bank', true );
					$banken[ $bank_id ][] = $post_id;
				}
				foreach ( $banken as $bank_id => $rekeningen ) {
					$bank_titel = get_post_field( 'post_title', $bank_id );
					?><select class="bank-spaartest-step2" data-bank="<?php echo esc_attr( $bank_titel ); ?>"><?php
						?><option value=""><?php _e( 'Spaarrekening', 'bankshopper' ); ?></option><?php
						foreach ( $rekeningen as $rekening_id ) {
							$rekening_title = get_post_field( 'post_title', $rekening_id );
							?><option value="<?php echo esc_attr( $rekening_title ); ?>"><?php echo $rekening_title; ?></option><?php
						}
					?></select><?php
				}
				?>
				<button class="bank-spaartest-step2-button uk-button uk-button-large uk-button-primary" disabled><?php _e( 'Naar stap 3', 'bankshopper' ); ?></button>
			</div>

			<?php // Stap 3 ?>
			<div class="spaartest-step-wrapper spaartest-step-wrapper--step3" style="display: none;">
				<h3 class="bank-filter-title"><?php _e( 'Wat is uw huidige saldo?', 'bankshopper' ); ?></h3>
				<input type="number" value="20000" class="bank-spaartest-step3 -icon-euro">
				<button class="bank-spaartest-step3-button uk-button uk-button-large uk-button-primary"><?php _e( 'Naar stap 4', 'bankshopper' ); ?></button>
			</div>

			<?php // Stap 4 ?>
			<div class="spaartest-step-wrapper spaartest-step-wrapper--step4" style="display: none;">
				<h3 class="bank-filter-title"><?php _e( 'Hoe lang kan u uw geld missen?', 'bankshopper' ); ?></h3>
				<input class="bank-range-slider uk-range uk-margin-top-remove" type="range" value="30" data-uk-range min="1" max="120" step="1" data-sibling=".bank-spaartest-step4">
				<input type="number" value="30" class="bank-spaartest-step4 -short uk-margin-small-right" min="1" max="120">
				<?php _e( 'maanden', 'bankshopper' ); ?>
				<button class="bank-spaartest-step4-button uk-button uk-button-large uk-button-primary"><?php _e( 'Doe de spaartest', 'bankshopper' ); ?></button>
			</div>

		</div>
	</div>
	<div class="bank-filter-header-sidebar-wrapper uk-width-medium-1-3 uk-width-large-1-4">
		<div class="bank-filter-header-sidebar">
			<div class="bank-filter-group-inner uk-text-large">
				<h4><?php _e( 'Uw keuze', 'bankshopper' ); ?></h4>
				<ol class="bank-spaartest-sidebar"></ol>
			</div>
		</div>
	</div>
</div>
