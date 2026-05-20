<p class="bank-tabel-result-count">
	<?php if ( $item = (int) get_query_var( 'item' ) ) { ?>
		<?php _e( 'Filter:', 'bankshopper' ); ?>
		<span class="uk-badge">
			<?php echo get_post_field( 'post_title', $item ); ?>
			<a href="<?php echo esc_attr( remove_query_arg( 'item' ) ); ?>"><i class="uk-icon-close"></i></a>
		</span>
	<?php } else { ?>
		<?php echo sprintf( __( '%s product(en) gevonden', 'bankshopper' ), '<strong class="bank-result-count uk-text-primary">' . count( $posts ) . '</strong>' ); ?>
	<?php } ?>
</p>
