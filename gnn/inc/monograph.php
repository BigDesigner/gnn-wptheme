<?php
/**
 * Original Monograph starter: portable blocks and non-destructive draft installation.
 *
 * @package GNN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Editable concept projects, never presented as completed customer commissions. */
function gnn_monograph_projects() {
	return array(
		'courtyard' => array(
			'title'    => __( 'Courtyard Residence', 'gnn' ),
			'type'     => __( 'Residential', 'gnn' ),
			'category' => 'residential',
			'image'    => 'courtyard',
			'text'     => __( 'A quiet home organised around a planted courtyard. Deep thresholds connect shared rooms, protected outdoor space and changing daylight.', 'gnn' ),
		),
		'urban'     => array(
			'title'    => __( 'Urban House', 'gnn' ),
			'type'     => __( 'Residential', 'gnn' ),
			'category' => 'residential',
			'image'    => 'urban',
			'text'     => __( 'A compact urban study that balances density and privacy. Repeated openings, sheltered terraces and a clear structural rhythm give the facade its identity.', 'gnn' ),
		),
		'civic'     => array(
			'title'    => __( 'Civic Gallery', 'gnn' ),
			'type'     => __( 'Public spaces', 'gnn' ),
			'category' => 'cultural',
			'image'    => 'civic',
			'text'     => __( 'An open cultural building with a generous public edge. A simple roof brings exhibition rooms, a shaded colonnade and a shared gathering space together.', 'gnn' ),
		),
		'interior'  => array(
			'title'    => __( 'Materials Studio', 'gnn' ),
			'type'     => __( 'Workspaces', 'gnn' ),
			'category' => 'commercial',
			'image'    => 'interior',
			'text'     => __( 'A flexible workplace shaped by natural light and tactile materials. A restrained palette supports focused work, informal meetings and everyday collaboration.', 'gnn' ),
		),
	);
}

/**
 * Delegate comment/attribute escaping to WordPress's own block serializer.
 *
 * @param string $name Native block name.
 * @param array  $attrs Block attributes.
 * @param string $html Escaped saved markup, including nested native blocks.
 * @return string
 */
function gnn_monograph_block( $name, $attrs, $html ) {
	return get_comment_delimited_block_content( $name, $attrs, $html );
}

/**
 * Native group wrapper shared by editor and frontend.
 *
 * @param string $css_class CSS classes.
 * @param string $content Serialized blocks.
 * @param string $anchor Optional unique section ID.
 * @return string
 */
function gnn_monograph_group( $css_class, $content, $anchor = '' ) {
	$attrs = array( 'className' => $css_class );
	if ( $anchor ) {
		$attrs['anchor'] = $anchor;
	}
	return gnn_monograph_block( 'core/group', $attrs, '<div' . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . ' class="wp-block-group ' . esc_attr( $css_class ) . '">' . $content . '</div>' );
}

/**
 * Native editable heading.
 *
 * @param string $text Heading text.
 * @param int    $level Heading level.
 * @param string $css_class CSS class.
 * @return string
 */
function gnn_monograph_heading( $text, $level = 2, $css_class = '' ) {
	$attrs = array( 'level' => $level );
	if ( $css_class ) {
		$attrs['className'] = $css_class;
	}
	return gnn_monograph_block( 'core/heading', $attrs, '<h' . (int) $level . ' class="wp-block-heading' . ( $css_class ? ' ' . esc_attr( $css_class ) : '' ) . '">' . esc_html( $text ) . '</h' . (int) $level . '>' );
}

/**
 * Native editable text.
 *
 * @param string $text Paragraph text.
 * @param string $css_class CSS class.
 * @return string
 */
function gnn_monograph_text( $text, $css_class = '' ) {
	return gnn_monograph_block( 'core/paragraph', $css_class ? array( 'className' => $css_class ) : array(), '<p' . ( $css_class ? ' class="' . esc_attr( $css_class ) . '"' : '' ) . '>' . esc_html( $text ) . '</p>' );
}

/**
 * Native button/link; empty destinations do not create dead controls in patterns.
 *
 * @param string $text Link label.
 * @param string $url Destination.
 * @param string $css_class Optional wrapper class.
 * @return string
 */
function gnn_monograph_button( $text, $url, $css_class = '' ) {
	if ( ! $url ) {
		return '';
	}
	$button = gnn_monograph_block( 'core/button', $css_class ? array( 'className' => $css_class ) : array(), '<div class="wp-block-button' . ( $css_class ? ' ' . esc_attr( $css_class ) : '' ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a></div>' );
	return gnn_monograph_block( 'core/buttons', array(), '<div class="wp-block-buttons">' . $button . '</div>' );
}

/**
 * Replaceable native Image block, with core's optional expand-on-click behavior.
 *
 * @param string $name Bundled original illustration name.
 * @param string $alt Image description.
 * @param string $url Optional project destination.
 * @param bool   $lightbox Enable native WordPress lightbox when supported.
 * @return string
 */
function gnn_monograph_image( $name, $alt, $url = '', $lightbox = false ) {
	$allowed = array( 'courtyard', 'urban', 'civic', 'interior', 'detail', 'plan' );
	$name    = in_array( $name, $allowed, true ) ? $name : 'courtyard';
	$src     = get_template_directory_uri() . '/assets/images/monograph/' . $name . '.svg';
	$attrs   = array(
		'sizeSlug'        => 'full',
		'linkDestination' => $url ? 'custom' : 'none',
		'className'       => 'gnn-monograph-image',
	);
	if ( $lightbox && ! $url ) {
		$attrs['lightbox'] = array( 'enabled' => true );
	}
	$img = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '"/>';
	if ( $url ) {
		$attrs['href'] = $url;
		$img           = '<a href="' . esc_url( $url ) . '">' . $img . '</a>';
	}
	return gnn_monograph_block( 'core/image', $attrs, '<figure class="wp-block-image size-full gnn-monograph-image">' . $img . '</figure>' );
}

/**
 * Intrinsic size of a bundled illustration or a media library image URL.
 *
 * @param string $src Image URL.
 * @return int[] Width and height, or an empty array when unknown.
 */
function gnn_monograph_image_size( $src ) {
	static $sizes = array();
	$src          = (string) strtok( $src, '?#' );
	if ( isset( $sizes[ $src ] ) ) {
		return $sizes[ $src ];
	}
	$size   = array();
	$bundle = get_template_directory_uri() . '/assets/images/monograph/';
	if ( 0 === strpos( $src, $bundle ) ) {
		$file = get_template_directory() . '/assets/images/monograph/' . basename( $src );
		$head = is_readable( $file ) ? (string) file_get_contents( $file, false, null, 0, 512 ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local bundled asset.
		if ( preg_match( '/<svg[^>]*\swidth="(\d+)"[^>]*\sheight="(\d+)"/', $head, $match ) || preg_match( '/viewBox="0 0 (\d+) (\d+)"/', $head, $match ) ) {
			$size = array( (int) $match[1], (int) $match[2] );
		}
	} elseif ( preg_match( '/-(\d+)x(\d+)\.(?:jpe?g|png|gif|webp|avif)$/i', $src, $match ) ) {
		$size = array( (int) $match[1], (int) $match[2] );
	} elseif ( 0 === strpos( $src, (string) wp_get_upload_dir()['baseurl'] ) ) {
		$cached = wp_cache_get( 'gnn_img_' . md5( $src ), 'gnn' );
		if ( is_array( $cached ) ) {
			$size = $cached;
		} else {
			$id   = attachment_url_to_postid( $src );
			$meta = $id ? wp_get_attachment_metadata( $id ) : array();
			$size = ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ? array( (int) $meta['width'], (int) $meta['height'] ) : array();
			wp_cache_set( 'gnn_img_' . md5( $src ), $size, 'gnn', DAY_IN_SECONDS );
		}
	}
	$sizes[ $src ] = $size;
	return $size;
}

/**
 * Add width/height to Monograph images at render time; saved block markup stays unchanged.
 *
 * @param string $content Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function gnn_monograph_image_dimensions( $content, $block ) {
	if ( false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'gnn-monograph-image' ) || ! preg_match( '/<img\b[^>]*>/i', $content, $tag ) || preg_match( '/\swidth=/i', $tag[0] ) || ! preg_match( '/\ssrc="([^"]+)"/i', $tag[0], $src ) ) {
		return $content;
	}
	$size = gnn_monograph_image_size( html_entity_decode( $src[1], ENT_QUOTES, 'UTF-8' ) );
	if ( ! $size ) {
		return $content;
	}
	$img = preg_replace( '/^<img\b/i', '<img width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"', $tag[0] );
	return str_replace( $tag[0], $img, $content );
}
add_filter( 'render_block_core/image', 'gnn_monograph_image_dimensions', 10, 2 );

/**
 * Stable ID links continue working after drafts are renamed or published.
 *
 * @param array  $ids Installed page IDs.
 * @param string $key Page identifier.
 * @return string
 */
function gnn_monograph_url( $ids, $key ) {
	return ! empty( $ids[ $key ] ) && 'trash' !== get_post_status( $ids[ $key ] ) ? add_query_arg( 'page_id', (int) $ids[ $key ], home_url( '/' ) ) : '';
}

/**
 * Native two-column project cards.
 *
 * @param array $ids Installed page IDs.
 * @param int   $limit Number of projects, zero for all.
 * @return string
 */
function gnn_monograph_portfolio( $ids = array(), $limit = 0 ) {
	$content = '';
	$count   = 0;
	foreach ( gnn_monograph_projects() as $key => $project ) {
		if ( $limit && $count >= $limit ) {
			break;
		}
		$url = gnn_monograph_url( $ids, $key );
		if ( $ids && ! $url ) {
			continue; }
		$card     = gnn_monograph_image( $project['image'], $project['title'], $url );
		$card    .= gnn_monograph_text( $project['type'] . ' / ' . __( 'Concept study', 'gnn' ), 'gnn-monograph-eyebrow' );
		$card    .= gnn_monograph_heading( $project['title'], 3 );
		$card    .= gnn_monograph_button( __( 'Explore project', 'gnn' ), $url, 'gnn-monograph-text-link' );
		$content .= gnn_monograph_group( 'gnn-monograph-project gnn-monograph-project--' . $project['category'], $card );
		++$count;
	}
	return gnn_monograph_group( 'gnn-monograph-projects', $content, $ids ? 'monograph-projects' : '' );
}

/** Native gallery retains image editing and core lightbox controls. */
function gnn_monograph_gallery() {
	$images = '';
	foreach ( array( 'courtyard', 'urban', 'civic', 'interior', 'detail', 'plan' ) as $name ) {
		$projects = gnn_monograph_projects();
		$alt      = isset( $projects[ $name ] ) ? $projects[ $name ]['title'] : ( 'plan' === $name ? __( 'Architectural plan concept', 'gnn' ) : __( 'Architectural material junction study', 'gnn' ) );
		$images  .= gnn_monograph_image( $name, $alt, '', true );
	}
	return gnn_monograph_block(
		'core/gallery',
		array(
			'columns'   => 3,
			'imageCrop' => false,
			'linkTo'    => 'none',
			'className' => 'gnn-monograph-gallery',
		),
		'<figure class="wp-block-gallery has-nested-images columns-3 gnn-monograph-gallery">' . $images . '</figure>'
	);
}

/** Reusable service cards, fully editable as native headings and paragraphs. */
function gnn_monograph_services() {
	$items   = array(
		array( __( 'Architecture', 'gnn' ), __( 'From the first site reading to a clear spatial concept, we shape buildings around their place and the people who use them.', 'gnn' ) ),
		array( __( 'Interior design', 'gnn' ), __( 'Material, light and proportion work together to create interiors that feel considered, practical and enduring.', 'gnn' ) ),
		array( __( 'Planning and feasibility', 'gnn' ), __( 'We examine the brief, site constraints and development options to establish a sound foundation for the design.', 'gnn' ) ),
		array( __( 'Project coordination', 'gnn' ), __( 'Clear documentation and collaboration connect design intent with the teams responsible for delivery.', 'gnn' ) ),
	);
	$content = '';
	foreach ( $items as $i => $item ) {
		$content .= gnn_monograph_group( 'gnn-monograph-service', gnn_monograph_text( '0' . ( $i + 1 ), 'gnn-monograph-number' ) . gnn_monograph_heading( $item[0], 3 ) . gnn_monograph_text( $item[1] ) );
	}
	return gnn_monograph_group( 'gnn-monograph-services', $content );
}

/**
 * Shared contextual navigation and introduction.
 *
 * @param array  $ids Page IDs.
 * @param string $title Page title.
 * @param string $intro Introductory text.
 * @return string
 */
function gnn_monograph_intro( $ids, $title, $intro ) {
	return gnn_monograph_group( 'gnn-monograph-page-intro', gnn_monograph_text( __( 'Architecture / Design / Construction', 'gnn' ), 'gnn-monograph-eyebrow' ) . gnn_monograph_heading( $title, 1 ) . gnn_monograph_text( $intro, 'gnn-monograph-lead' ) );
}

/**
 * Connected page layouts, built solely from native editable blocks.
 *
 * @param string $key Page identifier.
 * @param array  $ids Installed page IDs.
 * @return string
 */
function gnn_monograph_page_content( $key, $ids ) {
	$projects = gnn_monograph_projects();
	$content  = '';
	if ( 'home' === $key ) {
		$hero_text = gnn_monograph_text( __( 'Architecture with a sense of place', 'gnn' ), 'gnn-monograph-eyebrow' ) . gnn_monograph_heading( __( 'Space. Light. Life.', 'gnn' ), 1, 'gnn-monograph-hero-title' ) . gnn_monograph_text( __( 'Thoughtful architecture and interiors for the way we live, work and come together.', 'gnn' ), 'gnn-monograph-lead' ) . gnn_monograph_button( __( 'View selected work', 'gnn' ), gnn_monograph_url( $ids, 'portfolio' ) );
		$content   = gnn_monograph_group( 'gnn-monograph-hero', gnn_monograph_group( 'gnn-monograph-hero-copy', $hero_text ) . gnn_monograph_image( 'courtyard', __( 'Courtyard residence concept illustration', 'gnn' ) ) );
		$content  .= gnn_monograph_group( 'gnn-monograph-statement', gnn_monograph_text( __( 'A considered approach', 'gnn' ), 'gnn-monograph-eyebrow' ) . gnn_monograph_heading( __( 'Good buildings begin with good questions.', 'gnn' ) ) . gnn_monograph_text( __( 'We listen to the brief, study the setting and test possibilities. The result is a clear relationship between architecture, landscape and everyday life.', 'gnn' ), 'gnn-monograph-lead' ) . gnn_monograph_button( __( 'Meet the studio', 'gnn' ), gnn_monograph_url( $ids, 'studio' ), 'gnn-monograph-text-link' ) );
		$content  .= gnn_monograph_group( 'gnn-monograph-section', gnn_monograph_text( __( 'Selected work', 'gnn' ), 'gnn-monograph-eyebrow' ) . gnn_monograph_heading( __( 'Places with purpose.', 'gnn' ) ) . gnn_monograph_portfolio( $ids, 2 ) . gnn_monograph_button( __( 'View all projects', 'gnn' ), gnn_monograph_url( $ids, 'portfolio' ), 'gnn-monograph-text-link' ) );
		$content  .= gnn_monograph_group( 'gnn-monograph-section', gnn_monograph_heading( __( 'From an idea to a place.', 'gnn' ) ) . gnn_monograph_services() );
	} elseif ( 'portfolio' === $key ) {
		$content = gnn_monograph_intro( $ids, __( 'Portfolio / 2 Columns', 'gnn' ), __( 'Explore residential, workplace and public-space concepts through their setting, material and spatial ideas.', 'gnn' ) );
		$filters = '';
		foreach ( array(
			'all'         => __( 'All projects', 'gnn' ),
			'residential' => __( 'Residential', 'gnn' ),
			'commercial'  => __( 'Workspaces', 'gnn' ),
			'cultural'    => __( 'Public spaces', 'gnn' ),
		) as $filter => $label ) {
			$filters .= gnn_monograph_button( $label, '#monograph-' . $filter, 'gnn-monograph-filter' );
		}
		$content .= gnn_monograph_group( 'gnn-monograph-filters', $filters ) . gnn_monograph_portfolio( $ids );
	} elseif ( 'gallery' === $key ) {
		$content = gnn_monograph_intro( $ids, __( 'Gallery', 'gnn' ), __( 'A visual notebook of form, atmosphere, material and detail.', 'gnn' ) ) . gnn_monograph_gallery();
	} elseif ( 'services' === $key ) {
		$content = gnn_monograph_intro( $ids, __( 'A complete design perspective.', 'gnn' ), __( 'A flexible scope for architecture practices, interior studios and construction teams.', 'gnn' ) ) . gnn_monograph_services();
		$steps   = '';
		foreach ( array(
			__( 'Discover', 'gnn' )   => __( 'Understand the brief, the site and the priorities.', 'gnn' ),
			__( 'Develop', 'gnn' )    => __( 'Test space, light, material and the design direction.', 'gnn' ),
			__( 'Coordinate', 'gnn' ) => __( 'Bring documentation, specialist input and decisions together.', 'gnn' ),
			__( 'Deliver', 'gnn' )    => __( 'Support a clear handover and review the completed work.', 'gnn' ),
		) as $title => $text ) {
			$steps .= gnn_monograph_group( 'gnn-monograph-process-step', gnn_monograph_heading( $title, 3 ) . gnn_monograph_text( $text ) );
		}
		$content .= gnn_monograph_group( 'gnn-monograph-section', gnn_monograph_heading( __( 'A clear process. A shared direction.', 'gnn' ) ) . gnn_monograph_group( 'gnn-monograph-process', $steps ) );
	} elseif ( 'studio' === $key ) {
		$content  = gnn_monograph_intro( $ids, __( 'A studio shaped by curiosity.', 'gnn' ), __( 'We bring together observation, craft and a practical understanding of how spaces are made.', 'gnn' ) );
		$content .= gnn_monograph_group( 'gnn-monograph-split', gnn_monograph_image( 'interior', __( 'Interior concept with natural materials and daylight', 'gnn' ) ) . gnn_monograph_group( 'gnn-monograph-copy', gnn_monograph_heading( __( 'Context first. People always.', 'gnn' ) ) . gnn_monograph_text( __( 'Every commission has its own setting and ambitions. Our role is to turn these into a thoughtful, buildable and legible design.', 'gnn' ) ) . gnn_monograph_text( __( 'Our interests span homes, workplaces, public buildings and interior environments. We value simple ideas, careful coordination and an honest use of materials.', 'gnn' ) ) ) );
		$content .= gnn_monograph_group( 'gnn-monograph-section', gnn_monograph_heading( __( 'What guides the work.', 'gnn' ) ) . gnn_monograph_services() );
	} elseif ( isset( $projects[ $key ] ) ) {
		$project = $projects[ $key ];
		$content = gnn_monograph_intro( $ids, $project['title'], $project['text'] ) . gnn_monograph_image( $project['image'], $project['title'], '', true );
		$facts   = '';
		foreach ( array(
			__( 'Discipline', 'gnn' )    => $project['type'],
			__( 'Project stage', 'gnn' ) => __( 'Concept study', 'gnn' ),
			__( 'Design focus', 'gnn' )  => __( 'Light, material and proportion', 'gnn' ),
		) as $title => $value ) {
			$facts .= gnn_monograph_group( 'gnn-monograph-fact', gnn_monograph_text( $title, 'gnn-monograph-eyebrow' ) . gnn_monograph_text( $value ) );
		}
		$content .= gnn_monograph_group( 'gnn-monograph-facts', $facts );
		$content .= gnn_monograph_group( 'gnn-monograph-split gnn-monograph-section', gnn_monograph_group( 'gnn-monograph-copy', gnn_monograph_heading( __( 'The idea behind the space.', 'gnn' ) ) . gnn_monograph_text( $project['text'] ) . gnn_monograph_text( __( 'The study explores how a clear structural order and a restrained material palette can create adaptable spaces with a distinct character.', 'gnn' ) ) ) . gnn_monograph_image( 'plan', __( 'Architectural plan concept', 'gnn' ) ) );
		$content .= gnn_monograph_group( 'gnn-monograph-split', gnn_monograph_image( 'detail', __( 'Architectural material junction study', 'gnn' ), '', true ) . gnn_monograph_image( 'interior', __( 'Interior material and daylight study', 'gnn' ), '', true ) );
		$keys     = array_keys( $projects );
		$index    = array_search( $key, $keys, true );
		$previous = $keys[ ( $index + count( $keys ) - 1 ) % count( $keys ) ];
		$next     = $keys[ ( $index + 1 ) % count( $keys ) ];
		$content .= gnn_monograph_group( 'gnn-monograph-project-navigation', gnn_monograph_button( __( 'Previous project', 'gnn' ) . ' / ' . $projects[ $previous ]['title'], gnn_monograph_url( $ids, $previous ), 'gnn-monograph-text-link' ) . gnn_monograph_button( __( 'Next project', 'gnn' ) . ' / ' . $projects[ $next ]['title'], gnn_monograph_url( $ids, $next ), 'gnn-monograph-text-link' ) );
	} else {
		$content = gnn_monograph_intro( $ids, __( 'Let’s talk about your project.', 'gnn' ), __( 'Tell us about your site, your brief and the possibilities you see.', 'gnn' ) );
		$contact = gnn_monograph_heading( __( 'Project enquiries', 'gnn' ) );
		foreach ( array( 'company_email', 'company_phone', 'company_address', 'company_hours' ) as $field ) {
			$value = (string) gnn_translated_option( $field );
			if ( $value ) {
				if ( 'company_email' === $field && is_email( $value ) ) {
					$contact .= gnn_monograph_button( $value, 'mailto:' . sanitize_email( $value ), 'gnn-monograph-text-link' );
				} elseif ( 'company_phone' === $field && preg_match( '/^\+?[0-9\s().-]{5,30}$/', $value ) ) {
					$contact .= gnn_monograph_button( $value, 'tel:' . preg_replace( '/[^0-9+]/', '', $value ), 'gnn-monograph-text-link' );
				} else {
					$contact .= gnn_monograph_text( $value );
				}
			}
		}
		$contact .= gnn_monograph_text( __( 'Add your studio’s public contact details and a contact form block before publishing.', 'gnn' ), 'gnn-monograph-editor-note' );
		$content .= gnn_monograph_group( 'gnn-monograph-split', gnn_monograph_group( 'gnn-monograph-copy', $contact ) . gnn_monograph_image( 'detail', __( 'Warm architectural material study', 'gnn' ) ) );
	}
	if ( 'contact' !== $key ) {
		$content .= gnn_monograph_group( 'gnn-monograph-callout', gnn_monograph_text( __( 'A new conversation', 'gnn' ), 'gnn-monograph-eyebrow' ) . gnn_monograph_heading( __( 'What could your place become?', 'gnn' ) ) . gnn_monograph_button( __( 'Start a conversation', 'gnn' ), gnn_monograph_url( $ids, 'contact' ) ) );
	}
	return gnn_monograph_group( 'gnn-monograph gnn-monograph-page--' . sanitize_html_class( $key ), $content );
}

// phpcs:disable WordPress.DB.SlowDBQuery -- bounded metadata lookups during explicit administrator installation.
/**
 * Allocate isolated draft pages first, then connect their blocks. Retryable without replacing edits.
 *
 * @return array|WP_Error Page IDs, or an installation error.
 */
function gnn_install_monograph_starter() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return new WP_Error( 'gnn_monograph_permission', __( 'Permission denied.', 'gnn' ) ); }
	$pages = array(
		'home'      => __( 'Monograph Home', 'gnn' ),
		'studio'    => __( 'Studio', 'gnn' ),
		'services'  => __( 'Services', 'gnn' ),
		'portfolio' => __( 'Portfolio / 2 Columns', 'gnn' ),
		'gallery'   => __( 'Gallery', 'gnn' ),
		'contact'   => __( 'Contact', 'gnn' ),
	);
	foreach ( gnn_monograph_projects() as $key => $project ) {
		$pages[ $key ] = $project['title'];
	}
	$owned = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'draft', 'publish', 'private', 'pending', 'future', 'trash' ),
			'posts_per_page' => 1,
			'meta_key'       => '_gnn_starter',
			'meta_value'     => 'monograph:home',
		)
	); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key,WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- bounded, infrequent administrator install.
	if ( $owned && 'trash' === $owned[0]->post_status ) {
		return new WP_Error( 'gnn_monograph_trash', __( 'Restore the Monograph starter home from Trash before adding missing pages.', 'gnn' ) );
	}
	$ids = array();
	foreach ( $pages as $key => $title ) {
		$existing = 'home' === $key ? $owned : get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'draft', 'publish', 'private', 'pending', 'future', 'trash' ),
				'posts_per_page' => 1,
				'meta_query'     => array(
					array(
						'key'   => '_gnn_starter',
						'value' => 'monograph:' . $key,
					),
					array(
						'key'   => '_gnn_monograph_root',
						'value' => (int) $ids['home'],
					),
				),
			)
		); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- bounded installation lookup.
		if ( $existing ) {
			$ids[ $key ] = $existing[0]->ID;
			continue;
		}
		$slug   = 'home' === $key ? 'monograph' : $key;
		$parent = 'home' === $key ? 0 : $ids['home'];
		$base   = $slug;
		$suffix = 2;
		while ( get_page_by_path( ( $parent ? get_page_uri( $parent ) . '/' : '' ) . $slug ) ) {
			if ( $suffix > 100 ) {
				return new WP_Error( 'gnn_monograph_path', __( 'No unused Monograph page path is available.', 'gnn' ) ); }
			$slug = $base . '-starter-' . $suffix;
			++$suffix;
		}
		$id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_name'      => $slug,
				'post_parent'    => $parent,
				'post_title'     => $title,
				'post_content'   => '',
				'post_status'    => 'draft',
				'comment_status' => 'closed',
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$ids[ $key ] = $id;
		update_post_meta( $id, '_gnn_starter', 'monograph:' . $key );
		update_post_meta( $id, '_gnn_monograph_root', $ids['home'] );
		update_post_meta( $id, '_gnn_monograph_pending', '1' );
		update_post_meta( $id, '_wp_page_template', 'page-templates/tpl-monograph.php' );
	}
	foreach ( $ids as $key => $id ) {
		if ( 'trash' === get_post_status( $id ) || '1' !== get_post_meta( $id, '_gnn_monograph_pending', true ) ) {
			continue;
		}
		if ( '' === trim( (string) get_post_field( 'post_content', $id ) ) ) {
			$result = wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => gnn_monograph_page_content( $key, $ids ),
				),
				true
			);
			if ( is_wp_error( $result ) ) {
				return $result;
			}
		}
		delete_post_meta( $id, '_gnn_monograph_pending' );
	}
	update_post_meta( $ids['home'], '_gnn_monograph_pages', $ids );
	return $ids;
}

// phpcs:enable WordPress.DB.SlowDBQuery

/** Load the presentation only where Monograph blocks or its template are used. */
function gnn_enqueue_monograph() {
	$post = get_queried_object();
	if ( ! is_singular() || ! $post instanceof WP_Post || ( ! is_page_template( 'page-templates/tpl-monograph.php' ) && false === strpos( $post->post_content, 'gnn-monograph' ) ) ) {
		return;
	}
	wp_enqueue_style( 'gnn-monograph', get_template_directory_uri() . '/assets/css/monograph.css', array( 'gnn-design-system' ), GNN_VERSION );
	wp_enqueue_script( 'gnn-monograph', get_template_directory_uri() . '/assets/js/monograph.js', array(), GNN_VERSION, true );
	wp_localize_script(
		'gnn-monograph',
		'gnnMonograph',
		array(
			'filters' => __( 'Project categories', 'gnn' ),
			'one'     => __( '1 project shown', 'gnn' ),
			/* translators: %d: Number of visible portfolio projects. */
			'many'    => __( '%d projects shown', 'gnn' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'gnn_enqueue_monograph', 15 );

/**
 * Whether an assigned, renderable layout region uses Monograph or starter markup.
 *
 * @return bool
 */
function gnn_demo_region_uses_monograph() {
	if ( ! post_type_exists( 'gnn_layout' ) || ! function_exists( 'gnn_block_matches_region' ) ) {
		return false;
	}
	foreach ( array_keys( gnn_site_regions() ) as $region ) {
		$assigned = (int) gnn_layout_value( $region . '_template' );
		$id       = $assigned > 0 ? absint( apply_filters( 'gnn_layout_region_id', $assigned, $region ) ) : 0;
		if ( ! $id ) {
			continue;
		}
		$post = get_post( gnn_translated_post_id( $id ) );
		if ( ! $post || 'gnn_layout' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password || ! gnn_block_matches_region( $id, $region ) ) {
			continue;
		}
		$markup = $post->post_content . ( 'builder' === get_post_meta( $post->ID, '_elementor_edit_mode', true ) ? (string) get_post_meta( $post->ID, '_elementor_data', true ) : '' );
		if ( false !== strpos( $markup, 'gnn-monograph' ) || false !== strpos( $markup, 'gnn-starter' ) ) {
			return true;
		}
	}
	return false;
}

/** Load the shared demo presentation on project views and where a demo region renders. */
function gnn_demo_site_styles() {
	if ( ! get_option( 'gnn_demo_monograph_complete' ) ) {
		return;
	}
	// Pages with this markup in their own content are handled by the Monograph and starter loaders.
	$project = is_singular( 'gnn_project' ) || is_post_type_archive( 'gnn_project' ) || is_tax( 'gnn_project_category' );
	if ( ! $project && ! gnn_demo_region_uses_monograph() ) {
		return;
	}
	wp_enqueue_style( 'gnn-monograph', get_template_directory_uri() . '/assets/css/monograph.css', array( 'gnn-design-system' ), GNN_VERSION );
	wp_enqueue_style( 'gnn-starter-editors', get_template_directory_uri() . '/assets/css/starter-editors.css', array( 'gnn-design-system' ), GNN_VERSION );
}

/** Keep Monograph blocks styled inside the native editor too. */
function gnn_monograph_editor_styles() {
	add_editor_style( 'assets/css/monograph.css' );
}
add_action( 'after_setup_theme', 'gnn_monograph_editor_styles', 20 );

/** Original sections can be inserted independently through the pattern inserter. */
function gnn_monograph_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}
	foreach ( array(
		'monograph-services'  => array( __( 'Monograph services', 'gnn' ), gnn_monograph_services() ),
		'monograph-gallery'   => array( __( 'Monograph gallery', 'gnn' ), gnn_monograph_gallery() ),
		'monograph-portfolio' => array( __( 'Monograph portfolio — two columns', 'gnn' ), gnn_monograph_portfolio() ),
	) as $slug => $pattern ) {
		register_block_pattern(
			'gnn/' . $slug,
			array(
				'title'      => $pattern[0],
				'categories' => array( 'gnn' ),
				'content'    => gnn_monograph_group( 'gnn-monograph', $pattern[1] ),
			)
		);
	}
}
gnn_add_block_patterns( 'gnn_monograph_patterns', 20 );

/**
 * Preview-only draft links stay navigable without storing preview flags in content.
 *
 * @param string $content Rendered Monograph content.
 * @return string
 */
function gnn_monograph_preview_links( $content ) {
	if ( ! is_preview() || ! in_array( get_page_template_slug(), array( 'page-templates/tpl-monograph.php', 'page-templates/tpl-starter.php' ), true ) || ! current_user_can( 'edit_pages' ) ) {
		return $content; }
	$root = (int) get_post_meta( get_queried_object_id(), '_gnn_starter_root', true );
	$ids  = (array) get_post_meta( $root, '_gnn_starter_pages', true );
	if ( ! $root ) {
		$root = (int) get_post_meta( get_queried_object_id(), '_gnn_monograph_root', true );
		$ids  = (array) get_post_meta( $root, '_gnn_monograph_pages', true );
	}
	return preg_replace_callback(
		'/href=(["\'])([^"\']+)\1/',
		function ( $matches ) use ( $ids ) {
			$url    = html_entity_decode( $matches[2], ENT_QUOTES, 'UTF-8' );
			$parts  = wp_parse_url( $url );
			$origin = wp_parse_url( home_url() );
			if ( ! is_array( $parts ) || ( $parts['host'] ?? '' ) !== ( $origin['host'] ?? '' ) || ( $parts['scheme'] ?? '' ) !== ( $origin['scheme'] ?? '' ) || ( $parts['port'] ?? null ) !== ( $origin['port'] ?? null ) ) {
				return $matches[0]; }
			parse_str( $parts['query'] ?? '', $args );
			$id = isset( $args['page_id'] ) && is_scalar( $args['page_id'] ) ? absint( $args['page_id'] ) : 0;
			if ( $id && in_array( $id, array_map( 'absint', $ids ), true ) && 'draft' === get_post_status( $id ) && current_user_can( 'edit_post', $id ) ) {
				return 'href=' . $matches[1] . esc_url( get_preview_post_link( $id ) ) . $matches[1];
			}
			return $matches[0];
		},
		$content
	);
}
add_filter( 'the_content', 'gnn_monograph_preview_links', 12 );
