<?php
/**
 * Required and recommended plugins.
 *
 * @package GNN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/tgmpa/class-tgm-plugin-activation.php';

/**
 * Plugins the theme installs or recommends.
 *
 * Each row: name, main file, purpose, requirement note, required, download URL (empty for WordPress.org).
 *
 * @return array
 */
function gnn_panel_plugins() {
	return array(
		'gnn-content'  => array( 'GNN Content', 'gnn-content/gnn-content.php', __( 'Portfolios, products, galleries, slides and shared blocks.', 'gnn' ), __( 'Required for ready-made sites and content modules.', 'gnn' ), true, gnn_content_package_url() ),
		'elementor'    => array( 'Elementor', 'elementor/elementor.php', __( 'Build and edit pages visually.', 'gnn' ), __( 'Required for ready-made sites.', 'gnn' ), false, '' ),
		'woocommerce'  => array( 'WooCommerce', 'woocommerce/woocommerce.php', __( 'Add an online store and checkout.', 'gnn' ), __( 'Optional; required for an online store.', 'gnn' ), false, '' ),
		'gnn-lightbox' => array( 'GNN Lightbox', 'gnn-lightbox/gnn-lightbox.php', __( 'Open gallery images in a lightbox.', 'gnn' ), __( 'Optional; required for lightbox viewing.', 'gnn' ), false, 'https://github.com/BigDesigner/gnn-lightbox/releases/download/v1.1.0/gnn-lightbox-v1.1.0.zip' ),
	);
}

/**
 * Whether a catalog plugin is running, detected by its own class or constant.
 *
 * @param string $slug Catalog key.
 * @return bool
 */
function gnn_plugin_loaded( $slug ) {
	switch ( $slug ) {
		case 'gnn-content':
			return defined( 'GNN_CONTENT_VERSION' );
		case 'elementor':
			return defined( 'ELEMENTOR_VERSION' ) || class_exists( '\Elementor\Plugin' );
		case 'woocommerce':
			return class_exists( 'WooCommerce' );
		case 'gnn-lightbox':
			return defined( 'GNN_LIGHTBOX_VERSION' );
	}
	return false;
}

/** Whether the active GNN Content is older than this theme. */
function gnn_content_needs_update() {
	return defined( 'GNN_CONTENT_VERSION' ) && version_compare( GNN_CONTENT_VERSION, GNN_VERSION, '<' );
}

/** Plugin update screen for the required plugins. */
function gnn_plugin_update_url() {
	return admin_url( 'themes.php?page=gnn-install-plugins&plugin_status=update' );
}

/** Show the required plugin notice again after a theme update, even if it was dismissed. */
function gnn_reset_plugin_notice() {
	if ( get_option( 'gnn_plugin_notice_version' ) === GNN_VERSION ) {
		return;
	}
	delete_metadata( 'user', 0, 'tgmpa_dismissed_notice_gnn', '', true );
	update_option( 'gnn_plugin_notice_version', GNN_VERSION, false );
}
add_action( 'admin_init', 'gnn_reset_plugin_notice' );

/** Release package of GNN Content that matches this theme version. */
function gnn_content_package_url() {
	return 'https://github.com/BigDesigner/gnn-wptheme/releases/download/v' . GNN_VERSION . '/gnn-content-' . GNN_VERSION . '.zip';
}

/** Register the plugins with TGM Plugin Activation. */
function gnn_register_required_plugins() {
	$plugins = array();
	foreach ( gnn_panel_plugins() as $slug => $plugin ) {
		$row = array(
			'name'     => $plugin[0],
			'slug'     => $slug,
			'required' => $plugin[4],
		);
		if ( $plugin[5] ) {
			$row['source']       = $plugin[5];
			$row['external_url'] = $plugin[5];
		}
		if ( 'gnn-content' === $slug ) {
			$row['version'] = GNN_VERSION;
		}
		$plugins[] = $row;
	}

	tgmpa(
		$plugins,
		array(
			'id'           => 'gnn',
			'menu'         => 'gnn-install-plugins',
			'parent_slug'  => 'themes.php',
			'capability'   => 'install_plugins',
			'has_notices'  => true,
			'dismissable'  => true,
			'is_automatic' => true,
			'strings'      => array(
				'page_title'                      => __( 'Install required plugins', 'gnn' ),
				'menu_title'                      => __( 'Install plugins', 'gnn' ),
				/* translators: %s: plugin name. */
				'installing'                      => __( 'Installing plugin: %s', 'gnn' ),
				/* translators: %s: plugin name. */
				'updating'                        => __( 'Updating plugin: %s', 'gnn' ),
				'oops'                            => __( 'Something went wrong with the plugin API.', 'gnn' ),
				/* translators: 1: plugin names. */
				'notice_can_install_required'     => _n_noop( 'This theme requires the following plugin: %1$s.', 'This theme requires the following plugins: %1$s.', 'gnn' ),
				/* translators: 1: plugin names. */
				'notice_can_install_recommended'  => _n_noop( 'This theme recommends the following plugin: %1$s.', 'This theme recommends the following plugins: %1$s.', 'gnn' ),
				/* translators: 1: plugin names. */
				'notice_ask_to_update'            => _n_noop( 'The following plugin needs to be updated to work with this theme: %1$s.', 'The following plugins need to be updated to work with this theme: %1$s.', 'gnn' ),
				/* translators: 1: plugin names. */
				'notice_ask_to_update_maybe'      => _n_noop( 'There is an update available for: %1$s.', 'There are updates available for the following plugins: %1$s.', 'gnn' ),
				/* translators: 1: plugin names. */
				'notice_can_activate_required'    => _n_noop( 'The following required plugin is not active: %1$s.', 'The following required plugins are not active: %1$s.', 'gnn' ),
				/* translators: 1: plugin names. */
				'notice_can_activate_recommended' => _n_noop( 'The following recommended plugin is not active: %1$s.', 'The following recommended plugins are not active: %1$s.', 'gnn' ),
				'install_link'                    => _n_noop( 'Begin installing plugin', 'Begin installing plugins', 'gnn' ),
				'update_link'                     => _n_noop( 'Begin updating plugin', 'Begin updating plugins', 'gnn' ),
				'activate_link'                   => _n_noop( 'Begin activating plugin', 'Begin activating plugins', 'gnn' ),
				'return'                          => __( 'Return to the plugin installer', 'gnn' ),
				'plugin_activated'                => __( 'Plugin activated.', 'gnn' ),
				'activated_successfully'          => __( 'The following plugin was activated:', 'gnn' ),
				/* translators: 1: plugin name. */
				'plugin_already_active'           => __( 'No action taken. %1$s was already active.', 'gnn' ),
				/* translators: 1: plugin name. */
				'plugin_needs_higher_version'     => __( '%1$s needs a newer version to work with this theme. Update the plugin.', 'gnn' ),
				/* translators: 1: dashboard link. */
				'complete'                        => __( 'All plugins are installed and active. %1$s', 'gnn' ),
				'dismiss'                         => __( 'Dismiss this notice', 'gnn' ),
				'notice_cannot_install_activate'  => __( 'Some required or recommended plugins are missing. Ask the site administrator to install them.', 'gnn' ),
				'contact_admin'                   => __( 'Contact the site administrator for help.', 'gnn' ),
			),
		)
	);
}
add_action( 'tgmpa_register', 'gnn_register_required_plugins' );
