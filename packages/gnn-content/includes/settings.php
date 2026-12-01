<?php
/**
 * Content settings and code output.
 *
 * @package GNN_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; }
/** Allowed content settings. */
function gnn_content_fields() {
	return array(
		'ga4_id'             => __( 'GA4 ID', 'gnn-content' ),
		'gtm_id'             => __( 'GTM ID', 'gnn-content' ),
		'analytics_delivery' => __( 'Analytics delivery', 'gnn-content' ),
		'head_html'          => __( 'Head HTML', 'gnn-content' ),
		'body_html'          => __( 'Body HTML', 'gnn-content' ),
		'custom_js_head'     => __( 'Head JavaScript', 'gnn-content' ),
		'custom_js_footer'   => __( 'Footer JavaScript', 'gnn-content' ),
		'disable_oembed'     => __( 'Disable embeds', 'gnn-content' ),
	);
}
/** Keep content screens beneath one plugin menu. */
function gnn_content_menu() {
	if ( function_exists( 'gnn_panel_menu' ) ) {
		add_submenu_page( null, __( 'Used in', 'gnn-content' ), __( 'Used in', 'gnn-content' ), 'manage_options', 'gnn-usage', 'gnn_usage_page' );
		return;
	}
	add_menu_page( 'GNN Content', 'GNN Content', 'manage_options', 'gnn-panel', 'gnn_content_settings', 'dashicons-screenoptions', '79.103' );
	add_submenu_page( 'gnn-panel', __( 'Used in', 'gnn-content' ), __( 'Used in', 'gnn-content' ), 'manage_options', 'gnn-usage', 'gnn_usage_page' );
}
add_action( 'admin_menu', 'gnn_content_menu' );
/** Settings form. */
function gnn_content_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return; }
	echo '<div class="wrap"><h1>GNN Content</h1><form method="post" action="' . esc_url( admin_url( 'options.php' ) ) . '">';
	settings_fields( 'gnn_content' );
	echo '<table class="form-table">';
	foreach ( gnn_content_fields() as $key => $label ) {
		if ( in_array( $key, array( 'head_html', 'body_html', 'custom_js_head', 'custom_js_footer' ), true ) && ! current_user_can( 'unfiltered_html' ) ) {
			continue; }
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'analytics_delivery' === $key ) {
			echo '<select id="analytics_delivery" name="gnn_options[analytics_delivery]">';
			foreach ( array(
				'consent'  => __( 'Consent', 'gnn-content' ),
				'external' => __( 'External', 'gnn-content' ),
			) as $value => $text ) {
				echo '<option value="' . esc_attr( $value ) . '" ' . selected( gnn_content_option( $key ), $value, false ) . '>' . esc_html( $text ) . '</option>'; }
			echo '</select>';
		} elseif ( 'disable_oembed' === $key ) {
			echo '<input type="hidden" name="gnn_options[disable_oembed]" value="0"><input type="checkbox" id="disable_oembed" name="gnn_options[disable_oembed]" value="1" ' . checked( (bool) gnn_content_option( $key ), true, false ) . '>';
		} else {
			echo '<textarea class="large-text" id="' . esc_attr( $key ) . '" name="gnn_options[' . esc_attr( $key ) . ']">' . esc_textarea( gnn_content_option( $key ) ) . '</textarea>'; }
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}
/**
 * Validate a partial update; never reset unrelated options.
 *
 * @param array $input Input.
 * @return array
 */
function gnn_content_sanitize_settings( $input ) {
	$stored = get_option( 'gnn_options', array() );
	$stored = is_array( $stored ) ? $stored : array();
	foreach ( gnn_content_fields() as $key => $label ) {
		if ( ! isset( $input[ $key ] ) || ! is_string( $input[ $key ] ) ) {
			continue; }
		$value = $input[ $key ];
		if ( in_array( $key, array( 'head_html', 'body_html', 'custom_js_head', 'custom_js_footer' ), true ) ) {
			if ( ! current_user_can( 'unfiltered_html' ) ) {
				continue; }
			$stored[ $key ] = 0 === strpos( $key, 'custom_js_' ) ? str_ireplace( '</script', '<\/script', $value ) : $value;
		} elseif ( 'ga4_id' === $key || 'gtm_id' === $key ) {
			$pattern        = 'ga4_id' === $key ? '/^G-[A-Z0-9]{4,}$/i' : '/^GTM-[A-Z0-9]{4,}$/i';
			$stored[ $key ] = preg_match( $pattern, trim( $value ) ) ? strtoupper( trim( $value ) ) : '';
		} elseif ( 'analytics_delivery' === $key ) {
			$stored[ $key ] = 'consent' === $value ? 'consent' : 'external';
		} else {
			$stored[ $key ] = '1' === $value; }
	}
	return $stored;
}
/** Register the existing shared option with a partial-update sanitizer. */
function gnn_content_register_settings() {
	if ( function_exists( 'gnn_panel_settings' ) ) {
		return;
	}
	register_setting(
		'gnn_content',
		'gnn_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'gnn_content_sanitize_settings',
		)
	);
}
add_action( 'admin_init', 'gnn_content_register_settings' );
/**
 * GA4 / GTM / extra head HTML / head JS output.
 */
function gnn_output_head_code() {
	$head_html = (string) gnn_content_option( 'head_html' );
	if ( '' !== trim( $head_html ) ) {
		echo $head_html . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- gated by unfiltered_html on save.
	}

	$js = str_ireplace( '</script', '<\/script', trim( (string) gnn_content_option( 'custom_js_head' ) ) );
	if ( '' !== $js ) {
		echo '<script id="gnn-custom-js-head">' . $js . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- gated by unfiltered_html on save.
	}
}
add_action( 'wp_head', 'gnn_output_head_code', 20 );

/**
 * GTM noscript + after-<body> HTML output.
 */
function gnn_output_body_open_code() {
	$body_html = (string) gnn_content_option( 'body_html' );
	if ( '' !== trim( $body_html ) ) {
		echo $body_html . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- gated by unfiltered_html on save.
	}
}
add_action( 'wp_body_open', 'gnn_output_body_open_code', 20 );

/**
 * Footer custom JS output.
 */
function gnn_output_footer_code() {
	$js = str_ireplace( '</script', '<\/script', trim( (string) gnn_content_option( 'custom_js_footer' ) ) );
	if ( '' !== $js ) {
		echo '<script id="gnn-custom-js-footer">' . $js . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- gated by unfiltered_html on save.
	}
}
add_action( 'wp_footer', 'gnn_output_footer_code', 99 );

/**
 * Preserve font-upload capability boundary.
 *
 * @param array $mimes Types.
 */
function gnn_content_upload_mimes( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['woff2'] = 'font/woff2'; }
	return $mimes;
}
add_filter( 'upload_mimes', 'gnn_content_upload_mimes' );
/** Honor the stored embed switch. */
function gnn_content_performance() {
	if ( 'gnn' !== get_template() && gnn_content_option( 'disable_oembed' ) && ! gnn_content_option( 'compatibility_mode' ) ) {
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' ); }
}
add_action( 'init', 'gnn_content_performance' );
