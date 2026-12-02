<?php
/**
 * Search form. The header passes its own field ID, scope and focus in `gnn_header`.
 *
 * @package GNN
 */

$gnn_header_search = isset( $args['gnn_header'] ) && is_array( $args['gnn_header'] ) ? $args['gnn_header'] : null;

if ( $gnn_header_search ) :
	?>
<form class="gnn-header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $gnn_header_search['id'] ); ?>"><?php esc_html_e( 'Search', 'gnn' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $gnn_header_search['id'] ); ?>" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Search', 'gnn' ); ?>"<?php echo empty( $gnn_header_search['focus'] ) ? '' : ' autofocus'; ?>>
	<?php if ( ! empty( $gnn_header_search['products'] ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'gnn' ); ?>"><?php gnn_header_icon( 'search' ); ?></button>
</form>
	<?php
	return;
endif;
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-form__label">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'gnn' ); ?></span>
		<input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search products, posts, pages…', 'gnn' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</label>
	<button type="submit" class="search-submit screen-reader-text"><?php esc_html_e( 'Search', 'gnn' ); ?></button>
</form>
