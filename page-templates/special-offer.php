<?php
/**
 * Template Name: Special Offer
 * Template Post Type: page
 *
 * @package TebaSuci
 */

get_header();

$tebasuci_offers = tebasuci_offers_data();

tebasuci_render_page_hero(
	array(
		'eyebrow' => __( 'A little more Bali', 'tebasuci' ),
		'title'   => get_the_title(),
		'intro'   => __( 'Indulge in luxury like never before with our special offers at Teba Suci Suite — tailored packages and experiences to make your stay unforgettable.', 'tebasuci' ),
	)
);
?>

<section class="offers-page">
	<?php
	foreach ( $tebasuci_offers as $tebasuci_offer ) :
		$tebasuci_img  = tebasuci_bundled_image( $tebasuci_offer['photo'] );
		$tebasuci_menu = ! empty( $tebasuci_offer['menu'] );
		?>
		<article class="offer-card<?php echo $tebasuci_menu ? ' offer-card--menu' : ''; ?>" data-reveal>
			<?php if ( $tebasuci_img ) : ?>
				<figure class="offer-card-media">
					<img src="<?php echo esc_url( $tebasuci_img['src'] ); ?>" srcset="<?php echo esc_attr( $tebasuci_img['srcset'] ); ?>" sizes="(max-width: 900px) calc(100vw - 2.5rem), 520px" width="<?php echo (int) $tebasuci_img['width']; ?>" height="<?php echo (int) $tebasuci_img['height']; ?>" alt="" loading="lazy" decoding="async">
				</figure>
			<?php endif; ?>
			<div class="offer-card-body">
				<h2 class="offer-card-title"><?php echo esc_html( $tebasuci_offer['title'] ); ?></h2>
				<?php if ( ! empty( $tebasuci_offer['meta'] ) ) : ?>
					<p class="offer-card-meta"><?php echo esc_html( $tebasuci_offer['meta'] ); ?></p>
				<?php endif; ?>
				<p><?php echo esc_html( $tebasuci_offer['text'] ); ?></p>

				<?php if ( $tebasuci_menu ) : ?>
					<div class="offer-menu">
						<?php foreach ( $tebasuci_offer['menu'] as $tebasuci_course ) : ?>
							<div class="offer-course">
								<p class="offer-course-head">
									<span class="offer-course-name"><?php echo esc_html( $tebasuci_course['course'] ); ?></span>
									<?php if ( ! empty( $tebasuci_course['note'] ) ) : ?>
										<span class="offer-course-note"><?php echo esc_html( $tebasuci_course['note'] ); ?></span>
									<?php endif; ?>
								</p>
								<ul class="offer-dishes">
									<?php foreach ( $tebasuci_course['items'] as $tebasuci_dish ) : ?>
										<li>
											<span class="offer-dish-name"><?php echo esc_html( $tebasuci_dish['name'] ); ?></span>
											<span class="offer-dish-detail"><?php echo esc_html( $tebasuci_dish['detail'] ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endforeach; ?>
					</div>
				<?php elseif ( ! empty( $tebasuci_offer['includes'] ) ) : ?>
					<ul class="offer-includes">
						<?php foreach ( $tebasuci_offer['includes'] as $tebasuci_inc ) : ?>
							<li><?php echo esc_html( $tebasuci_inc ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="offer-card-footer">
					<?php if ( ! empty( $tebasuci_offer['price'] ) ) : ?>
						<span class="offer-price-wrap">
							<span class="offer-card-price"><?php echo esc_html( $tebasuci_offer['price'] ); ?></span>
							<?php if ( ! empty( $tebasuci_offer['price_unit'] ) ) : ?>
								<span class="offer-price-unit"><?php echo esc_html( $tebasuci_offer['price_unit'] ); ?></span>
							<?php endif; ?>
						</span>
					<?php endif; ?>
					<?php tebasuci_link( $tebasuci_offer['url'], $tebasuci_offer['label'], 'text-link' ); ?>
				</div>
			</div>
		</article>
	<?php endforeach; ?>
</section>

<?php
get_template_part( 'template-parts/offer', null, array( 'context' => 'inner' ) );
get_footer();
