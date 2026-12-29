<?php
/** Demo package round trip and leaving a stopped installation, in the disposable WordPress QA runtime. */
wp_set_current_user( 1 );
$checks = array();
$check  = static function ( $name, $pass, $detail = '' ) use ( &$checks ) {
	$checks[] = array( 'name' => $name, 'pass' => (bool) $pass, 'detail' => $detail );
};
$message = static function ( $value ) {
	return is_wp_error( $value ) ? $value->get_error_code() . ': ' . $value->get_error_message() : wp_json_encode( $value );
};
$stage = static function ( $file, $hash ) {
	$token = 'package-' . str_replace( '-', '', wp_generate_uuid4() );
	add_option( 'gnn_' . $token, array( 'owner' => 1, 'site' => home_url( '/' ), 'file' => $file, 'hash' => $hash, 'title' => 'QA', 'created' => time() ), '', false );
	return $token;
};

// A stopped installation whose archive disappeared from the server.
$token = $stage( sys_get_temp_dir() . '/gnn-qa-missing', 'x' );
$job   = array( 'id' => 'qa-stopped', 'kind' => 'demo', 'owner' => 1, 'site' => home_url( '/' ), 'profile' => $token, 'phase' => 'import', 'done' => 5, 'started' => time(), 'stack' => array(), 'tables' => array(), 'theme' => get_stylesheet(), 'template' => get_template(), 'protected_post_ids' => array(), 'package_hash' => 'x' );
add_option( 'gnn_wipe_job', $job, '', false );
$step = gnn_demo_replace_step( 'qa-stopped' );
$check( 'A missing package file explains how to continue', is_wp_error( $step ) && 'gnn_package_missing' === $step->get_error_code(), $message( $step ) );
$check( 'Another job ID cannot cancel the installation', is_wp_error( gnn_demo_replace_cancel( 'other' ) ) && get_option( 'gnn_wipe_job' ) );
$editor = wp_insert_user( array( 'user_login' => 'qa_package_editor', 'user_pass' => wp_generate_password(), 'user_email' => 'editor@example.test', 'role' => 'editor' ) );
wp_set_current_user( $editor );
$check( 'An editor cannot cancel the installation', is_wp_error( gnn_demo_replace_cancel( 'qa-stopped' ) ) && get_option( 'gnn_wipe_job' ) );
$second = wp_insert_user( array( 'user_login' => 'qa_package_admin', 'user_pass' => wp_generate_password(), 'user_email' => 'admin2@example.test', 'role' => 'administrator' ) );
wp_set_current_user( $second );
$cancelled = gnn_demo_replace_cancel( 'qa-stopped' );
$check( 'Another administrator can cancel and the site opens again', ! is_wp_error( $cancelled ) && 'cancelled' === $cancelled['phase'] && ! get_option( 'gnn_wipe_job' ) && ! get_option( 'gnn_' . $token ), $message( $cancelled ) );
wp_set_current_user( 1 );
add_option( 'gnn_wipe_job', array( 'kind' => 'site', 'id' => 'qa-wipe', 'owner' => 1 ), '', false );
$check( 'A full site reset is not released by the demo cancel', is_wp_error( gnn_demo_replace_cancel( 'qa-wipe' ) ) && get_option( 'gnn_wipe_job' ) );
delete_option( 'gnn_wipe_job' );

// Round trip with hierarchy, links, terms and media.
$parent_term = wp_insert_term( 'QA Parent', 'gnn_product_category', array( 'slug' => 'qa-parent' ) );
$child_term  = wp_insert_term( 'QA Child', 'gnn_product_category', array( 'slug' => 'qa-child', 'parent' => $parent_term['term_id'] ) );
$upload      = wp_upload_bits( 'qa-package.png', null, base64_decode( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==' ) );
$media       = wp_insert_attachment( array( 'post_title' => 'QA media', 'post_mime_type' => 'image/png', 'post_status' => 'inherit' ), $upload['file'] );
$product     = wp_insert_post( array( 'post_type' => 'gnn_product', 'post_status' => 'publish', 'post_title' => 'QA package product' ) );
wp_set_object_terms( $product, array( $child_term['term_id'] ), 'gnn_product_category' );
set_post_thumbnail( $product, $media );
$home = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'QA package home' ) );
for ( $i = 1; $i <= 40; ++$i ) {
	wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'QA package page ' . $i, 'post_parent' => $home, 'post_content' => '<a href="' . get_permalink( $product ) . '">Product</a>' ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
$file = gnn_package_export();
$check( 'The site exports as a demo package', is_string( $file ), $message( $file ) );
if ( is_string( $file ) ) {
	$token = $stage( $file, hash_file( 'sha256', $file ) );
	$job   = gnn_demo_replace_start( $token, true, gnn_configuration_revision() );
	$count = 0;
	for ( $steps = 0; $steps < 300 && ! is_wp_error( $job ) && 'complete' !== $job['phase']; ++$steps ) {
		$count += 'import' === $job['phase'] ? 1 : 0;
		$job    = gnn_demo_replace_step( $job['id'] );
	}
	$complete = ! is_wp_error( $job ) && 'complete' === $job['phase'];
	$check( 'The package installs and releases the site', $complete && ! get_option( 'gnn_wipe_job' ) && ! get_option( 'gnn_' . $token ) && ! file_exists( $file ), $message( $job ) );
	$check( 'One request imports many records', $complete && $job['done'] > 140 && $count < $job['done'] / 5, 'requests ' . $count . ', records ' . ( $complete ? $job['done'] : 0 ) );
	$front    = (int) get_option( 'page_on_front' );
	$pages    = get_posts( array( 'post_type' => 'page', 'post_parent' => $front, 'numberposts' => 100 ) );
	$products = get_posts( array( 'post_type' => 'gnn_product', 'title' => 'QA package product', 'numberposts' => 1 ) );
	$check( 'Page hierarchy and homepage survive', 40 === count( $pages ) && 'QA package home' === get_the_title( $front ), (string) count( $pages ) );
	$check( 'Links point to the new record', $products && $pages && false !== strpos( $pages[0]->post_content, '"' . get_permalink( $products[0] ) . '"' ), $pages ? $pages[0]->post_content : '' );
	$terms = $products ? wp_get_object_terms( $products[0]->ID, 'gnn_product_category' ) : array();
	$check( 'Categories keep their parent', $terms && 'qa-child' === $terms[0]->slug && 'qa-parent' === get_term( $terms[0]->parent )->slug );
	$uploads = wp_upload_dir( null, false )['basedir'];
	$check( 'Store download and log folders stay protected', 'deny from all' === file_get_contents( $uploads . '/woocommerce_uploads/.htaccess' ) && is_file( $uploads . '/woocommerce_uploads/index.html' ) && is_file( $uploads . '/wc-logs/.htaccess' ) );
	$check( 'Media is restored and assigned', $products && is_file( (string) get_attached_file( get_post_thumbnail_id( $products[0]->ID ) ) ) );
}
require_once ABSPATH . 'wp-admin/includes/user.php';
wp_delete_user( $editor );
wp_delete_user( $second );
echo 'GNN_QA_RESULT:' . wp_json_encode( $checks );
