<?php
/**
 * Theme adapters for GNN Content.
 *
 * @package GNN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Whether a complete demo can use all of its content types. */
function gnn_content_ready() {
	if ( ! function_exists( 'gnn_module_block' ) ) {
		return false;
	}
	foreach ( array( 'gnn_project', 'gnn_product', 'gnn_album', 'gnn_slide', 'gnn_layout' ) as $type ) {
		if ( ! post_type_exists( $type ) ) {
			return false;
		}
	}
	foreach ( array( 'gnn_project_category', 'gnn_product_category', 'gnn_slide_group' ) as $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			return false;
		}
	}
	return true;
}

/** Explain the demo prerequisite before any content changes. */
function gnn_content_required_error() {
	return new WP_Error( 'gnn_content_required', __( 'Activate GNN Content to install this demo.', 'gnn' ) );
}

/** Show one recommendation in the site administration area. */
function gnn_content_plugin_notice() {
	if ( ! current_user_can( 'activate_plugins' ) || gnn_content_ready() ) {
		return;
	}
	$message = defined( 'GNN_CONTENT_API_VERSION' )
		? __( 'Update GNN Content for portfolios, galleries and shared blocks.', 'gnn' )
		: __( 'Activate GNN Content for portfolios, galleries and shared blocks.', 'gnn' );
	echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html( $message ) . ' <a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">' . esc_html__( 'Plugins', 'gnn' ) . '</a></p></div>';
}

/** Keep the saved hero group as the default for theme slides. */
function gnn_content_theme_slide_group() {
	return gnn_layout_value( 'hero_group' );
}
add_filter( 'gnn_content_default_slide_group', 'gnn_content_theme_slide_group' );

/**
 * Preload module assets when a shared sidebar contains a module.
 *
 * @param string $needed Needed.
 */
function gnn_content_theme_sidebar_assets( $needed ) {
	if ( $needed || ! post_type_exists( 'gnn_layout' ) || ! function_exists( 'gnn_post_has_modules' ) ) {
		return $needed;
	}
	$id = (int) gnn_layout_value( 'sidebar_template' );
	return $id > 0 && gnn_post_has_modules( gnn_translated_post_id( $id ) );
}
add_filter( 'gnn_content_needs_module_assets', 'gnn_content_theme_sidebar_assets' );

/**
 * Let the plugin register the theme's presentation shortcodes.
 *
 * @param string $shortcodes Shortcodes.
 */
function gnn_content_theme_shortcodes( $shortcodes ) {
	return $shortcodes + array(
		'gnn_header_menu'    => 'gnn_header_shortcode',
		'gnn_studio_journal' => 'gnn_studio_journal_posts',
		'gnn_advisory_posts' => 'gnn_advisory_render_posts',
	);
}
add_filter( 'gnn_content_shortcodes', 'gnn_content_theme_shortcodes' );

/**
 * Suppress unavailable shared-block embeds in public content.
 *
 * @param string $content Content.
 */
function gnn_content_unavailable_embed( $content ) {
	if ( ! shortcode_exists( 'gnn_block' ) && false !== strpos( $content, '[gnn_block' ) ) {
		return preg_replace_callback( '/' . get_shortcode_regex( array( 'gnn_block' ) ) . '/s', 'strip_shortcode_tag', $content );
	}
	return $content;
}
add_filter( 'the_content', 'gnn_content_unavailable_embed', 9 );
