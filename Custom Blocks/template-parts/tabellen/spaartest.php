<?php
$manualSortedPosts = get_post_meta( get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::ACCOUNT_SAVINGS_TEST);
?>

<div class="spaartest-results" style="display: none;">

	<?php $list_id = 'listjs1'; ?>
	<?php include( '_spaartest-tabel.php' ); ?>
	<script>
	jQuery(function() {
		window.list = new List( 'listjs1', {
			listClass: 'uk-list',
			valueNames: [
				{ name: 'bank', attr: 'data-content' },
				{ name: 'rekening', attr: 'data-content' },
				{ name: 'totaal', attr: 'data-content' },
				{ name: 'result', attr: 'data-content' }
			]
		} );
	} );
	</script>

	<div class="uk-alert uk-alert-warning">
		<?php _e( 'Bij een overschrijving tussen 2 gereglementeerde spaarrekeningen van dezelfde bank, waarvan u titularis of medetitularis bent, zal de al opgebouwde getrouwheidspremie automatisch worden overgedragen. Dit is per kalenderjaar voor elke spaarrekening beperkt tot de eerste 3 overschrijvingen van minimum 500 euro. Overstappen naar een beter renderend spaarboekje bij uw bank levert daardoor een altijd nettowinst op.', 'bankshopper' ); ?>
	</div>

	<?php
	// Result count
	echo '<p class="bank-tabel-result-count uk-text-bold">';
	echo sprintf( __( 'Er zijn %s spaarrekeningen bij andere banken die meer kunnen opbrengen dan uw huidige spaarrekening.', 'bankshopper' ), '<span class="bank-result-count">' . count( $posts ) . '</span>' );
	echo '</p>';
	echo '<p class="bank-tabel-result-count uk-text-bold">';
	echo sprintf( __( 'De beste spaarrekening bij een andere bank kan € %s meer opbrengen dan uw huidige spaarrekening.', 'bankshopper' ), '<span class="bank-result-count-profit">0,00</span>' );
	echo '</p>';
	?>

	<?php $list_id = 'listjs2'; ?>
	<?php include( '_spaartest-tabel.php' ); ?>
	<script>
	jQuery(function() {
		window.list2 = new List( 'listjs2', {
			listClass: 'uk-list',
			valueNames: [
				{ name: 'bank', attr: 'data-content' },
				{ name: 'rekening', attr: 'data-content' },
				{ name: 'totaal', attr: 'data-content' },
				{ name: 'result', attr: 'data-content' }
			]
		} );
	});
	</script>

</div>
