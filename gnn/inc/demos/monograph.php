<?php
/**
 * GNN Monograph demo definition.
 *
 * @package GNN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'gnn_register_demos', 'gnn_monograph_register' );

/** Register the editorial studio site and its complete installer. */
function gnn_monograph_register() {
	gnn_demo_register(
		'monograph',
		array(
			'label'         => __( 'GNN Monograph', 'gnn' ),
			'description'   => __( 'Architecture and construction with a live two-column portfolio, gallery, studio and services.', 'gnn' ),
			'featured'      => true,
			'order'         => 50,
			'profile'       => gnn_monograph_profile(),
			'pages'         => 'gnn_st_pages_monograph',
			'page'          => 'gnn_st_monograph_page',
			'data'          => 'gnn_monograph_data',
			'install'       => 'gnn_import_monograph',
			'prepare_media' => 'gnn_monograph_prepare_media',
			'css'           => 'profiles/monograph.css',
			'preview'       => 'assets/images/demo/monograph/image-18.jpg',
		)
	);
}

/** Design preset and theme options for GNN Monograph. */
function gnn_monograph_profile() {
	return array(
		'accent'       => '#855c40',
		'header'       => 'minimal',
		'radius'       => 2,
		'font'         => 'manrope',
		'heading_font' => 'space',
		'options'      => array(
			'header_structure' => 'classic',
			'header_surface'   => 'solid',
			'header_shape'     => 'full',
			'header_width'     => 'wide',
			'header_behavior'  => 'sticky',
			'header_overlay'   => 0,
			'header_height'    => 84,
		),
		'heading'      => __( 'Space. Light. Life.', 'gnn' ),
	);
}

/** Images needed by the complete install. */
function gnn_monograph_data() {
	$images = array();
	foreach ( range( 0, 28 ) as $number ) {
		if ( 5 !== $number ) {
			$images[] = 'image-' . sprintf( '%02d', $number );
		}
	}
	return array( 'images' => $images );
}

/**
 * Copy one photograph before installing the page graph.
 *
 * @param string $name Bundled image name.
 * @return int|WP_Error
 */
function gnn_monograph_prepare_media( $name ) {
	return gnn_monograph_media( (int) substr( $name, strlen( 'image-' ) ), __( 'Architecture / Selected projects', 'gnn' ) );
}
