<?php
/** Full ready-made site installation in the disposable WordPress QA runtime. */
wp_set_current_user( 1 );
$checks = array();
$check = static function ( $name, $pass, $detail = '' ) use ( &$checks ) {
	$checks[] = array( 'name' => $name, 'pass' => (bool) $pass, 'detail' => $detail );
};

$job = gnn_demo_replace_start( 'monograph', true, gnn_configuration_revision() );
for ( $steps = 0; $steps < 100 && ! is_wp_error( $job ) && 'complete' !== $job['phase']; ++$steps ) {
	$job = gnn_demo_replace_step( $job['id'] );
}
$complete = ! is_wp_error( $job ) && 'complete' === $job['phase'];
$check( 'Monograph completes the shared install job', $complete, is_wp_error( $job ) ? $job->get_error_message() : $job['phase'] );

if ( $complete ) {
	$demo  = get_option( 'gnn_demo_monograph_complete', array() );
	$home  = (int) ( $demo['home'] ?? 0 );
	$menu  = (int) ( $demo['menu'] ?? 0 );
	$pages = $demo['pages'] ?? array();
	$check(
		'Monograph installs seven published pages and assigns its homepage and menu',
		7 === count( $pages ) && array( 'publish' ) === array_values( array_unique( array_map( 'get_post_status', $pages ) ) )
			&& $home === (int) get_option( 'page_on_front' ) && $menu > 0
			&& $menu === (int) get_nav_menu_locations()['primary'] && 7 === count( wp_get_nav_menu_items( $menu ) ?: array() )
	);
	$check(
		'Monograph installs its media, projects, album, slides, posts and footer',
		28 === (int) ( $job['media_cursor'] ?? 0 ) && ! empty( $demo['media'][18] ) && wp_attachment_is_image( $demo['media'][18] )
			&& 3 === count( $demo['projects'] ?? array() ) && 1 === count( $demo['albums'] ?? array() )
			&& 3 === count( $demo['slides'] ?? array() ) && 3 === count( $demo['posts'] ?? array() )
			&& 'publish' === get_post_status( $demo['footer'] ?? 0 )
	);
	gnn_site_profile_assets();
	$check(
		'Monograph activates its profile stylesheet and page template',
		'monograph' === gnn_site_profile() && wp_style_is( 'gnn-demo-monograph', 'enqueued' )
			&& 'page-templates/tpl-monograph.php' === get_page_template_slug( $home )
			&& ! empty( get_post_meta( $home, '_elementor_data', true ) )
	);
}
echo 'GNN_QA_RESULT:' . wp_json_encode( $checks );
