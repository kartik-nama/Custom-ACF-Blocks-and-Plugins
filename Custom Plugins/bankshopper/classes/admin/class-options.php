<?php

namespace Bankshopper\Plugin;

class Options {
	/**
	 * Constructor function, adds hooks for WP integration
	 * @return (void)
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'option_pages' ] );
		add_action( 'init', [ $this, 'news_settings'] );
	}

	/**
	 * Define the options pages.
	 *
	 * @return (void)
	 */
	public function option_pages() {
		if( function_exists( 'acf_add_options_sub_page' ) ) {
			acf_add_options_sub_page(array(
				'page_title' 	=> 'News Settings',
				'menu_title' 	=> 'News Settings',
				'parent_slug' 	=> 'edit.php',
			));
		}
	}

	public function news_settings() {
		if ( function_exists( 'acf_add_local_field_group' ) ) {
			acf_add_local_field_group(array(
				'key' => 'group_5c98e8ce39c42',
				'title' => 'News settings',
				'fields' => array(
					array(
						'key' => 'field_5c8e6f72c75ab',
						'label' => 'News header image',
						'name' => 'news_header_image',
						'type' => 'image',
						'instructions' => '',
						'required' => 0,
						'conditional_logic' => 0,
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'return_format' => 'id',
						'preview_size' => 'full',
						'library' => 'all',
						'min_width' => '',
						'min_height' => '',
						'min_size' => '',
						'max_width' => '',
						'max_height' => '',
						'max_size' => '',
						'mime_types' => '',
					),
				),
				'location' => array(
					array(
						array(
							'param' => 'options_page',
							'operator' => '==',
							'value' => 'acf-options-news-settings',
						),
					),
				),
				'menu_order' => 0,
				'position' => 'normal',
				'style' => 'default',
				'label_placement' => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen' => '',
				'active' => true,
				'description' => '',
			));
		}
	}
}

new Options();