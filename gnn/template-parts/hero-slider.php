<?php
/**
 * Front-page hero slider. Slides are managed in WP Admin → GNN Slider
 * (unlimited slides, CPT-backed — see inc/slider.php).
 *
 * @package GNN
 */

if ( empty( $args['embedded'] ) && 'none' === gnn_layout_value( 'hero_style' ) ) {
	return; }
if ( ! post_type_exists( 'gnn_slide' ) || ! function_exists( 'gnn_get_slides' ) ) {
	return;
}

$gnn_slides = gnn_get_slides( $args['group'] ?? null, $args['limit'] ?? 0 );

if ( empty( $gnn_slides ) ) {
	return;
}

$gnn_shop_url    = class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
$gnn_full_height = (bool) gnn_option( 'slider_full_height' );
?>

<section data-autoplay="<?php echo gnn_option( 'slider_autoplay' ) ? '1' : '0'; ?>" data-interval="<?php echo (int) max( 2, (int) gnn_option( 'slider_interval' ) ) * 1000; ?>" class="gnn-hero<?php echo $gnn_full_height ? ' gnn-hero--full-height' : ''; ?>" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Highlights', 'gnn' ); ?>">
	<div class="gnn-hero__track">
		<?php foreach ( $gnn_slides as $gnn_index => $gnn_slide ) : ?>
			<div class="gnn-hero__slide<?php echo 0 === $gnn_index ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide"
				aria-label="<?php echo esc_attr( sprintf( /* translators: 1: current slide, 2: total slides. */ __( '%1$d of %2$d', 'gnn' ), $gnn_index + 1, count( $gnn_slides ) ) ); ?>"
				<?php echo 0 !== $gnn_index ? 'aria-hidden="true" inert' : ''; ?>>
				<?php if ( ! empty( $gnn_slide['image'] ) ) : ?>
					<div class="gnn-hero__bg gnn-hero__bg--fit-<?php echo esc_attr( $gnn_slide['fit'] ); ?>">
						<?php
						// First slide is the LCP candidate: eager + high priority.
						$gnn_attr = 0 === $gnn_index
							? array(
								'loading'       => 'eager',
								'fetchpriority' => 'high',
							)
							: array( 'loading' => 'lazy' );
						// Offer the retina image as a wider candidate; core sizes stay available.
						if ( ! empty( $gnn_slide['image_2x'] ) ) {
							$gnn_1x = wp_get_attachment_image_src( (int) $gnn_slide['image'], 'full' );
							$gnn_2x = wp_get_attachment_image_src( (int) $gnn_slide['image_2x'], 'full' );
							if ( $gnn_1x && $gnn_2x && (int) $gnn_2x[1] > (int) $gnn_1x[1] ) {
								$gnn_srcset         = wp_get_attachment_image_srcset( (int) $gnn_slide['image'], 'full' );
								$gnn_srcset         = $gnn_srcset ? $gnn_srcset : esc_url( $gnn_1x[0] ) . ' ' . (int) $gnn_1x[1] . 'w';
								$gnn_attr['srcset'] = $gnn_srcset . ', ' . esc_url( $gnn_2x[0] ) . ' ' . (int) $gnn_2x[1] . 'w';
								$gnn_attr['sizes']  = '100vw';
							}
						}
						echo wp_get_attachment_image( (int) $gnn_slide['image'], 'full', false, $gnn_attr );
						?>
					</div>
				<?php else : ?>
					<div class="gnn-hero__bg gnn-hero__bg--empty" aria-hidden="true"></div>
				<?php endif; ?>
				<div class="gnn-hero__content">
					<?php if ( $gnn_slide['kicker'] ) : ?>
						<div class="entry-kicker"><?php echo esc_html( $gnn_slide['kicker'] ); ?></div>
					<?php endif; ?>
					<h2 class="gnn-hero__title"><?php echo esc_html( $gnn_slide['title'] ); ?></h2>
					<?php if ( $gnn_slide['text'] ) : ?>
						<p class="gnn-hero__text"><?php echo esc_html( $gnn_slide['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( $gnn_slide['cta_label'] ) : ?>
						<div class="gnn-hero__actions">
							<a class="gnn-btn" href="<?php echo esc_url( $gnn_slide['cta_url'] ? $gnn_slide['cta_url'] : $gnn_shop_url ); ?>"><?php echo esc_html( $gnn_slide['cta_label'] ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( count( $gnn_slides ) > 1 ) : ?>
		<div class="gnn-hero__controls" hidden>
		<button type="button" class="gnn-hero__arrow gnn-hero__arrow--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'gnn' ); ?>">&lsaquo;</button>
		<button type="button" class="gnn-hero__arrow gnn-hero__arrow--next" aria-label="<?php esc_attr_e( 'Next slide', 'gnn' ); ?>">&rsaquo;</button>
		<?php if ( gnn_option( 'slider_autoplay' ) ) : ?>
			<button type="button" class="gnn-hero__toggle" aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause slides', 'gnn' ); ?>"></button>
		<?php endif; ?>
		<div class="gnn-hero__dots" role="group" aria-label="<?php esc_attr_e( 'Choose a slide', 'gnn' ); ?>">
			<?php foreach ( $gnn_slides as $gnn_index => $gnn_slide ) : ?>
				<button type="button" class="gnn-hero__dot<?php echo 0 === $gnn_index ? ' is-active' : ''; ?>"
					aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number. */ __( 'Go to slide %d', 'gnn' ), $gnn_index + 1 ) ); ?>"></button>
			<?php endforeach; ?>
		</div>
		</div>
	<?php endif; ?>
</section>
