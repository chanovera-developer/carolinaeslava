<?php
/**
 * Carolina Eslava theme functions.
 *
 * @package CarolinaEslava
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function carolinaeslava_setup() {
	load_child_theme_textdomain( 'carolinaeslava', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'carolinaeslava_setup' );

function carolinaeslava_enqueue_inicio_2027_assets() {
	if ( ! is_page_template( 'templates/inicio-2027.php' ) ) {
		return;
	}

	$theme_dir = get_stylesheet_directory();
	$theme_uri = get_stylesheet_directory_uri();
	$css_path  = '/assets/css/homepage.css';
	$js_path   = '/assets/js/inicio-2027.js';

	wp_enqueue_style(
		'carolinaeslava-homepage',
		$theme_uri . $css_path,
		array(),
		filemtime( $theme_dir . $css_path )
	);

	wp_enqueue_script(
		'carolinaeslava-front-page-lightbox',
		$theme_uri . $js_path,
		array(),
		filemtime( $theme_dir . $js_path ),
		true
	);

	wp_dequeue_style( 'stories-single' );
	wp_dequeue_script( 'jquery' );
}
add_action( 'wp_enqueue_scripts', 'carolinaeslava_enqueue_inicio_2027_assets', 100 );

function carolinaeslava_front_page_body_class( $classes ) {
	if ( ! empty( $GLOBALS['carolinaeslava_front_page_template'] ) ) {
		$classes[] = 'ce-front-page';
	}

	return $classes;
}
add_filter( 'body_class', 'carolinaeslava_front_page_body_class' );

function carolinaeslava_translate_footer_bio( $bio ) {
	if ( ! is_string( $bio ) || ! function_exists( 'stories_get_current_language' ) || 'en' !== stories_get_current_language() ) {
		return $bio;
	}

	$translations = array(
		'Consultora en comunicación estratégica y resolución de crisis. Acompaño a directivos y voceros en media training, hablar en público y presentaciones de alto impacto para entornos digitales y la era de la IA generativa.' => 'Strategic communications and crisis management consultant. I coach executives and spokespeople in media training, public speaking, and high-impact presentations for digital environments and the age of generative AI.',
	);
	$source = trim( wp_strip_all_tags( $bio ) );

	return isset( $translations[ $source ] ) ? $translations[ $source ] : $bio;
}
add_filter( 'stories_translated_footer_bio', 'carolinaeslava_translate_footer_bio' );

function carolinaeslava_translate_menu_label( $label ) {
	if ( ! is_string( $label ) || ! function_exists( 'stories_get_current_language' ) || 'en' !== stories_get_current_language() ) {
		return $label;
	}

	$translations = array(
		'legalidad'                    => 'Legal',
		'politica-de-privacidad'       => 'Privacy Policy',
		'aviso-de-privacidad'          => 'Privacy Notice',
		'politica-de-cookies'          => 'Cookie Policy',
		'terminos-de-uso'              => 'Terms of Use',
		'terminos-y-condiciones'       => 'Terms and Conditions',
		'terminos-y-condiciones-de-uso' => 'Terms and Conditions of Use',
		'contacto'                     => 'Contact',
		'sobre-nosotros'               => 'About Us',
		'acerca-de'                    => 'About',
		'servicios'                    => 'Services',
		'cursos'                       => 'Courses',
		'biografia'                    => 'Biography',
		'media-training-para-voceros-multimedia' => 'Media Training for Multimedia Spokespeople',
		'zoom-com-como-comunicarte-en-publico' => 'Zoom.com – How to Communicate in Public',
	);
	$key = sanitize_title( wp_strip_all_tags( $label ) );

	return isset( $translations[ $key ] ) ? $translations[ $key ] : $label;
}

function carolinaeslava_translate_menu_item_title( $title, $item, $args, $depth ) {
	return carolinaeslava_translate_menu_label( $title );
}
add_filter( 'nav_menu_item_title', 'carolinaeslava_translate_menu_item_title', 25, 4 );

function carolinaeslava_translate_nav_menu_objects( $items ) {
	if ( ! is_array( $items ) ) {
		return $items;
	}

	foreach ( $items as $item ) {
		if ( isset( $item->title ) ) {
			$item->title = carolinaeslava_translate_menu_label( $item->title );
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'carolinaeslava_translate_nav_menu_objects', 25, 1 );

function carolinaeslava_translate_nav_menu_name( $menu_obj, $menu ) {
	if ( ! is_object( $menu_obj ) || empty( $menu_obj->name ) ) {
		return $menu_obj;
	}

	$translated_name = carolinaeslava_translate_menu_label( $menu_obj->name );
	if ( $translated_name === $menu_obj->name ) {
		return $menu_obj;
	}

	$menu_obj       = clone $menu_obj;
	$menu_obj->name = $translated_name;

	return $menu_obj;
}
add_filter( 'wp_get_nav_menu_object', 'carolinaeslava_translate_nav_menu_name', 25, 2 );

require_once get_stylesheet_directory() . '/inc/colors.php';
require_once get_stylesheet_directory() . '/inc/homepage-fields.php';
require_once get_stylesheet_directory() . '/inc/youtube-feed.php';


/**
 * Let the homepage define its own meta description through the page excerpt ("Extracto").
 */
function carolinaeslava_page_excerpt_support() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'carolinaeslava_page_excerpt_support' );

/**
 * Check whether a post uses the Carolina homepage template.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function carolinaeslava_is_homepage_seo_post( $post_id ) {
	return 'templates/inicio-2027.php' === get_post_meta( absint( $post_id ), '_wp_page_template', true );
}

/**
 * Get the language used for a homepage's SEO defaults.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function carolinaeslava_get_homepage_seo_language( $post_id ) {
	$language = '';
	if ( is_admin() ) {
		$language = get_post_meta( absint( $post_id ), '_stories_post_lang', true );
	}

	if ( ! in_array( $language, array( 'es', 'en' ), true ) && function_exists( 'stories_get_current_language' ) ) {
		$language = stories_get_current_language();
	}

	return 'en' === $language ? 'en' : 'es';
}

/**
 * Get the generated homepage SEO title for a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function carolinaeslava_get_homepage_default_seo_title( $post_id ) {
	return 'en' === carolinaeslava_get_homepage_seo_language( $post_id )
		? 'Carolina Eslava | Crisis Communication & Media Training'
		: 'Carolina Eslava | Comunicación de crisis y media training';
}

/**
 * Get the generated homepage SEO description for a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function carolinaeslava_get_homepage_default_seo_description( $post_id ) {
	$post = get_post( absint( $post_id ) );
	if ( $post instanceof WP_Post && has_excerpt( $post ) ) {
		$description = $post->post_excerpt;
	} elseif ( 'en' === carolinaeslava_get_homepage_seo_language( $post_id ) ) {
		$description = 'Crisis communication, media training, and executive public speaking for executives and spokespeople. 30 years of experience and 7,000+ trained.';
	} else {
		$description = 'Comunicación de crisis, media training y oratoria ejecutiva para directivos y voceros. 30 años de experiencia y más de 7,000 voceros capacitados.';
	}

	$description = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $description ) ) );

	return wp_html_excerpt( $description, 300, '…' );
}

/**
 * Use the localized homepage SEO title as the generated editor suggestion.
 *
 * @param string $title   Generated title.
 * @param int    $post_id Post ID.
 * @return string
 */
function carolinaeslava_filter_homepage_seo_title_suggestion( $title, $post_id ) {
	return carolinaeslava_is_homepage_seo_post( $post_id )
		? carolinaeslava_get_homepage_default_seo_title( $post_id )
		: $title;
}
add_filter( 'stories_generated_seo_title', 'carolinaeslava_filter_homepage_seo_title_suggestion', 10, 2 );

/**
 * Use the localized homepage SEO description as the generated editor suggestion.
 *
 * @param string $description Generated description.
 * @param int    $post_id      Post ID.
 * @return string
 */
function carolinaeslava_filter_homepage_seo_description_suggestion( $description, $post_id ) {
	return carolinaeslava_is_homepage_seo_post( $post_id )
		? carolinaeslava_get_homepage_default_seo_description( $post_id )
		: $description;
}
add_filter( 'stories_generated_seo_description', 'carolinaeslava_filter_homepage_seo_description_suggestion', 10, 2 );

/**
 * SEO title used on the homepage template.
 *
 * @param string $title Default document title.
 * @return string
 */
function carolinaeslava_homepage_document_title( $title ) {
	if ( ! is_page_template( 'templates/inicio-2027.php' ) ) {
		return $title;
	}

	$seo_title = function_exists( 'stories_get_seo_title' ) ? stories_get_seo_title( get_queried_object_id() ) : '';
	if ( '' !== $seo_title ) {
		return $seo_title;
	}

	return carolinaeslava_get_homepage_default_seo_title( get_queried_object_id() );
}
add_filter( 'pre_get_document_title', 'carolinaeslava_homepage_document_title' );

/**
 * Meta description used on the homepage template: page excerpt if set, otherwise a default.
 *
 * @param int $post_id Homepage post ID. Defaults to the queried post.
 * @return string
 */
function carolinaeslava_get_homepage_meta_description( $post_id = 0 ) {
	$post_id     = $post_id ? absint( $post_id ) : get_queried_object_id();
	$post        = get_post( $post_id );
	$description = function_exists( 'stories_get_seo_description' )
		? stories_get_seo_description( $post_id )
		: '';

	if ( '' === trim( $description ) && $post instanceof WP_Post && has_excerpt( $post ) ) {
		$description = $post->post_excerpt;
	}

	if ( '' === trim( $description ) ) {
		$description = carolinaeslava_get_homepage_default_seo_description( $post_id );
	}

	$description = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $description ) ) );

	return wp_html_excerpt( $description, 300, '…' );
}

/**
 * SEO head tags for the homepage template: meta description, Open Graph, Twitter Card and JSON-LD.
 * Replaces the generic description printed by the parent theme.
 */
function carolinaeslava_homepage_seo_head() {
	if ( ! is_page_template( 'templates/inicio-2027.php' ) ) {
		return;
	}

	remove_action( 'wp_head', 'stories_meta_description', 2 );

	$is_english  = function_exists( 'stories_get_current_language' ) && 'en' === stories_get_current_language();
	$description = carolinaeslava_get_homepage_meta_description();
	$title       = wp_get_document_title();
	$url         = get_permalink( get_queried_object_id() );
	$image       = get_stylesheet_directory_uri() . '/assets/img/carolina-eslava-hero.webp';
	$site_name   = get_bloginfo( 'name', 'display' );

	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( $is_english ? 'en_US' : 'es_MX' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Person',
		'name'        => 'Carolina Eslava',
		'url'         => $url,
		'image'       => $image,
		'jobTitle'    => $is_english ? 'Crisis communication and media training consultant' : 'Consultora en comunicación de crisis y media training',
		'description' => $description,
		'knowsAbout'  => $is_english
			? array( 'Crisis communication', 'Media training', 'Public speaking', 'Executive communication' )
			: array( 'Comunicación de crisis', 'Media training', 'Oratoria', 'Comunicación ejecutiva' ),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'carolinaeslava_homepage_seo_head', 1 );
