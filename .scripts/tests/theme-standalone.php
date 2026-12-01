<?php
/** Real WordPress requests with the content plugin inactive. */
wp_set_current_user( 1 );
$checks = array();
$check = function ( $name, $pass, $detail = '' ) use ( &$checks ) {
	$checks[] = array( 'name' => $name, 'pass' => (bool) $pass, 'detail' => $detail );
};

$theme = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( get_template_directory(), FilesystemIterator::SKIP_DOTS ) );
$matches = array();
foreach ( $theme as $file ) {
	if ( 'php' !== $file->getExtension() ) {
		continue;
	}
	if ( preg_match( '/\b(?:register_post_type|register_taxonomy|register_block_type|add_role|add_shortcode)\s*\(|[\'"]upload_mimes[\'"]/', file_get_contents( $file->getPathname() ), $match ) ) {
		$matches[] = $file->getFilename() . ': ' . $match[0];
	}
}
$check( 'S01 theme contains no content registrations or MIME filter', ! $matches, implode( ', ', $matches ) );
$types = array_filter( array( 'gnn_project', 'gnn_product', 'gnn_album', 'gnn_slide', 'gnn_layout' ), 'post_type_exists' );
$check( 'S02 content types and shortcode are absent', ! $types && ! shortcode_exists( 'gnn_block' ) );
ob_start();
gnn_content_plugin_notice();
$notice = ob_get_clean();
$check( 'S03 one dismissible plugin recommendation', 1 === substr_count( $notice, 'is-dismissible' ) && false !== strpos( $notice, 'GNN Content' ) );
$attempt = gnn_demo_replace_start( 'architecture', true, gnn_configuration_revision() );
$check( 'S04 demo replacement stops before creating a deletion job', is_wp_error( $attempt ) && 'gnn_content_required' === $attempt->get_error_code() && ! get_option( 'gnn_wipe_job' ) );

$front = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Standalone home', 'post_content' => 'Standalone front content [gnn_block id="123"]' ) );
$entry = wp_insert_post( array( 'post_status' => 'publish', 'post_title' => 'Standalone archive entry', 'post_content' => 'Standalone post content', 'comment_status' => 'open' ) );
$comment = wp_insert_comment( array( 'comment_post_ID' => $entry, 'comment_approved' => 1, 'comment_author' => 'QA', 'comment_content' => 'Standalone comment content' ) );
$layout = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Stored layout', 'post_content' => 'Unavailable region content' ) );
set_post_type( $layout, 'gnn_layout' );

$options = array(
	'show_on_front' => 'page',
	'page_on_front' => $front,
	'gnn_demo_architecture_complete' => array( 'qa' => true ),
	'gnn_options' => array_replace( (array) get_option( 'gnn_options', array() ), array( 'content_template' => $layout, 'header_template' => $layout, 'footer_template' => $layout ) ),
);
$prior = array();
foreach ( $options as $key => $value ) {
	$prior[ $key ] = get_option( $key );
	update_option( $key, $value );
}

$probe = ABSPATH . 'gnn-standalone-qa.php';
file_put_contents( $probe, <<<'PHP'
<?php
set_error_handler( function ( $level, $message ) {
	if ( error_reporting() & $level ) {
		echo "\nGNN_PHP_NOTICE: " . htmlspecialchars( $message, ENT_QUOTES );
	}
	return false;
} );
define( 'WP_USE_THEMES', true );
$_SERVER['REQUEST_URI'] = '/?' . $_SERVER['QUERY_STRING'];
$_SERVER['PHP_SELF'] = '/index.php';
require __DIR__ . '/wp-load.php';
remove_action( 'template_redirect', 'redirect_canonical' );
require __DIR__ . '/wp-blog-header.php';
PHP
);

try {
	foreach ( array(
		'S05 front page' => array( array(), 'Standalone front content' ),
		'S06 date archive' => array( array( 'm' => get_the_date( 'Ym', $entry ) ), 'Standalone archive entry' ),
		'S07 search' => array( array( 's' => 'Standalone archive entry' ), 'Standalone archive entry' ),
		'S08 post and comments' => array( array( 'p' => $entry ), 'Standalone comment content' ),
	) as $name => list( $args, $expected ) ) {
		$url = add_query_arg( $args, site_url( '/gnn-standalone-qa.php' ) );
		$response = wp_remote_get( $url, array( 'timeout' => 20 ) );
		$body = wp_remote_retrieve_body( $response );
		$status = wp_remote_retrieve_response_code( $response );
		$clean = 200 === $status && false !== strpos( $body, $expected ) && false === strpos( $body, 'GNN_PHP_NOTICE' ) && false === strpos( $body, 'Unavailable region content' ) && false === strpos( $body, '[gnn_block' );
		$detail = is_wp_error( $response ) ? $response->get_error_message() : $status . ' ' . implode( ' ', preg_grep( '/GNN_PHP_NOTICE/', explode( "\n", $body ) ) );
		$check( $name . ' renders without PHP notices', $clean, $detail );
	}
} finally {
	unlink( $probe );
	foreach ( $prior as $key => $value ) {
		false === $value ? delete_option( $key ) : update_option( $key, $value );
	}
	wp_delete_comment( $comment, true );
	foreach ( array( $front, $entry, $layout ) as $id ) {
		wp_delete_post( $id, true );
	}
}
echo 'GNN_QA_RESULT:' . wp_json_encode( $checks );
