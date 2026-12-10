<?php
/**
 * The Footer for the Stories theme (essentialis footer structure)
 *
 * Closes the main tag, displays the footer section, and calls wp_footer().
 *
 * @package Stories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

	</main><!-- #main -->

	<footer id="main-footer" class="site-footer">
		<section class="block middle-footer">
			<div class="content">
				<div class="about">
					<?php
					$stories_options = get_option( 'stories_theme_options', array() );
					if ( ! is_array( $stories_options ) ) {
						$stories_options = array();
					}

					$current_lang = function_exists( 'stories_get_current_language' ) ? stories_get_current_language() : 'es';
					?>
					<div class="site-brand">
						<div class="carolina-logo">
							<div>
								<p class="name">CAROLINA</p>
								<p class="lastname">ESLAVA</p>
							</div>
							<span>SPEAKER TRAINING</span>
						</div>
                    </div>
					<p class="site-bio">
						<?php
                    	$bio_default = 'Consultora en comunicación estratégica y resolución de crisis. Acompaño a directivos y voceros en media training, hablar en público y presentaciones de alto impacto para entornos digitales y la era de la IA generativa.';
                    	$legacy_bio = 'Relatos y Cartas es un espacio dedicado a la creatividad y la expresión a través de las palabras. Aquí encontrarás cuentos, microcuentos, poemas e historias que buscan inspirar, emocionar y conectar con los lectores.';
                    	$legacy_bio_en = 'Relatos y Cartas is a space dedicated to creativity and expression through words. Here you will find short stories, micro-stories, poems, and tales that seek to inspire, excite, and connect with readers.';
                    	$bio = ! empty( $stories_options['footer_bio'] )
							? $stories_options['footer_bio']
                    		: get_option( 'essentialis_bio', get_option( 'stories_bio' ) );

                    	if ( false === $bio || empty( $bio ) ) {
                    		$bio = get_theme_mod( 'essentialis_bio', get_theme_mod( 'stories_bio', $bio_default ) );
						}

                    	$bio_text = is_string( $bio ) ? trim( wp_strip_all_tags( $bio ) ) : '';
                    	if ( '' === $bio_text || $legacy_bio === $bio_text || $legacy_bio_en === $bio_text ) {
                    		$bio = $bio_default;
                    	}

                    	$bio_en = isset( $stories_options['footer_bio_en'] ) ? $stories_options['footer_bio_en'] : '';
                    	$bio_en_text = is_string( $bio_en ) ? trim( wp_strip_all_tags( $bio_en ) ) : '';
                    	if ( 'en' === $current_lang && ! empty( $bio_en ) && $legacy_bio_en !== $bio_en_text && $legacy_bio !== $bio_en_text ) {
                    		$final_bio = $bio_en;
						} else {
							$final_bio = function_exists( 'stories_translate_footer_bio' ) ? stories_translate_footer_bio( $bio ) : $bio;
						}
						echo wp_kses_post( $final_bio );
						?>
					</p>
					<?php
					wp_nav_menu(
						array(
							'container_id'    => 'social',
							'container_class' => 'social',
							'theme_location'  => 'social',
							'fallback_cb'     => false,
						)
					);
					?>
				</div>
				<div class="other-links">
					<?php
					$footer_menus   = array('footer-1', 'footer-2', 'footer-3');
					$menu_locations = get_nav_menu_locations();

					foreach ($footer_menus as $location):
						if (isset($menu_locations[$location])):
							$menu_id    = $menu_locations[$location];
							$menu_obj   = wp_get_nav_menu_object($menu_id);
							$menu_items = wp_get_nav_menu_items($menu_id);

							if (!empty($menu_items)): ?>
								<div class="group-links">
									<h3 class="title-section"><?php echo esc_html($menu_obj->name); ?></h3>
									<?php
									wp_nav_menu(array(
										'container'       => 'nav',
										'container_class' => 'footer',
										'theme_location'  => $location,
									));
									?>
								</div>
							<?php endif;
						endif;
					endforeach;
					?>
				</div>
			</div>
		</section>
		<section class="block end-footer">
			<div class="content">
				<p>© <?php bloginfo('name'); echo ' ' . date("Y"); ?> • <?php esc_html_e('Todos los Derechos Reservados', 'stories'); ?></p>
				<div class="credit">
					<p>
						<?php
						printf(
							/* translators: %s: Author website link. */
							__( 'Diseñado y desarrollado por %s', 'stories' ),
							'<a href="https://chano.dev/" target="_blank" rel="noopener noreferrer">@ChanoDEV</a>'
						);
						?>
					</p>
				</div>
			</div>
		</section>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
