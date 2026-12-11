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
