<?php

namespace Bankshopper\Plugin;

class ShortCodes {
	/**
	 * Constructor function, adds hooks for WP integration
	 *
	 */
	public function __construct() {
		$this->init();
	}

	public function init() {
		add_shortcode( 'cta', [ $this, 'cta' ], 10, 2 );
	}

	public function cta( $atts, $content ) {
		if ( ! isset( $atts['url'] ) || empty( $content ) ) {
			return;
		}

		$classes = [
			'cta__button',
			'uk-button',
			'cta__button--orange',
			'uk-button-primary',
		];

		$section_classes = [
			'cta',
			'cta--with-border',
		];

		if ( isset( $atts['type'] ) && $atts['type'] === 'grey' ) {
			unset( $section_classes[ array_search( 'cta--with-border', $section_classes ) ] );
			unset( $classes[ array_Search( 'cta__button--orange', $classes ) ] );
			unset( $classes[ array_Search( 'uk-button-primary', $classes ) ] );
			$classes[] = 'cta__button--grey';
		}

		$cta = '<section class="' . join( ' ', $section_classes ) . '">';
		$cta .= '<a href="' . esc_url( $atts['url'] ) . '" class="' . join( ' ', $classes ) . '"><span>' . $content . '</span></a>';
		$cta .= '</section>';

		return $cta;
	}
}

new ShortCodes();
