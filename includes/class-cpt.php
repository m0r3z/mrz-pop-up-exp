<?php
/**
 * Type de contenu des pop-ups.
 */

namespace Mrzpop;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class CPT {

	public function register() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_filter( 'pll_get_post_types', array( $this, 'add_to_polylang_settings' ), 10, 2 );
	}

	/**
	 * Polylang ne propose que les types publics : les pop-ups apparaissent dans
	 * ses réglages, à cocher pour les traduire et les afficher par langue.
	 */
	public function add_to_polylang_settings( $post_types, $is_settings ) {
		if ( $is_settings ) {
			$post_types[ MRZPOP_CPT ] = MRZPOP_CPT;
		}
		return $post_types;
	}

	public function register_post_type() {
		$labels = array(
			'name'               => _x( 'MRZ Pop-up', 'post type general name', 'mrz-pop-up-exp' ),
			'singular_name'      => _x( 'Popup', 'post type singular name', 'mrz-pop-up-exp' ),
			'menu_name'          => _x( 'MRZ Pop-up', 'admin menu', 'mrz-pop-up-exp' ),
			'add_new'            => __( 'Add new popup', 'mrz-pop-up-exp' ),
			'add_new_item'       => __( 'Add new popup', 'mrz-pop-up-exp' ),
			'new_item'           => __( 'New popup', 'mrz-pop-up-exp' ),
			'edit_item'          => __( 'Edit popup', 'mrz-pop-up-exp' ),
			'all_items'          => __( 'All popups', 'mrz-pop-up-exp' ),
			'search_items'       => __( 'Search popups', 'mrz-pop-up-exp' ),
			'not_found'          => __( 'No popups found.', 'mrz-pop-up-exp' ),
			'not_found_in_trash' => __( 'No popups found in Trash.', 'mrz-pop-up-exp' ),
		);

		$args = array(
			'labels'            => $labels,
			'public'            => false,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_admin_bar' => false,
			'show_in_rest'      => false,
			'menu_icon'         => $this->get_menu_icon(),
			'menu_position'     => 90,
			// Une pop-up touche tout le site : réservée aux éditeurs et administrateurs.
			'capability_type'   => 'page',
			'map_meta_cap'      => true,
			'hierarchical'      => false,
			'supports'          => array( 'title' ),
			'has_archive'       => false,
			'rewrite'           => false,
			'query_var'         => false,
		);

		register_post_type( MRZPOP_CPT, $args );
	}

	/**
	 * Icône SVG du menu en data URI : WordPress la recolore selon le schéma admin.
	 * Gris par défaut dans le fichier encodé, pour éviter un flash noir au chargement.
	 */
	private function get_menu_icon() {
		$svg = file_get_contents( MRZPOP_DIR . 'assets/menu-icon.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local du plugin.
		if ( ! $svg ) {
			return 'none';
		}
		$svg = str_replace( 'fill="black"', 'fill="#a7aaad"', $svg );
		return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- format attendu par menu_icon.
	}
}
