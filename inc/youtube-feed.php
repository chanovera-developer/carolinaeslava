<?php
/**
 * YouTube channel feed helpers.
 *
 * @package CarolinaEslava
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the latest videos from the public YouTube channel feed.
 *
 * @param string $channel_id Channel ID or URL.
 * @return array|WP_Error
 */
function carolinaeslava_get_youtube_videos( $channel_id ) {
	$channel_id = carolinaeslava_normalize_youtube_channel_id( $channel_id );
	if ( ! preg_match( '/^UC[A-Za-z0-9_-]{22}$/', $channel_id ) ) {
		return new WP_Error( 'invalid_youtube_channel_id', 'El ID del canal de YouTube no es válido.' );
	}

	$feed       = fetch_feed( 'https://www.youtube.com/feeds/videos.xml?channel_id=' . rawurlencode( $channel_id ) );

	if ( is_wp_error( $feed ) ) {
		error_log( 'Carolina Eslava YouTube feed error: ' . $feed->get_error_message() );
		return $feed;
	}

	$items  = $feed->get_items( 0, 15 );
	$videos = array();

	foreach ( $items as $item ) {
		$item_id = $item->get_id();
		$title   = $item->get_title();

		if ( ! preg_match( '/^yt:video:([A-Za-z0-9_-]{11})$/', $item_id, $matches ) || empty( $title ) ) {
			error_log( 'Carolina Eslava YouTube feed returned an invalid video item.' );
			continue;
		}

		$videos[] = array(
			'title'     => $title,
			'id'        => $matches[1],
			'thumbnail' => 'https://i.ytimg.com/vi/' . rawurlencode( $matches[1] ) . '/hqdefault.jpg',
		);
	}

	return $videos;
}

/**
 * Normalize a YouTube channel ID or /channel/ URL.
 *
 * @param string $channel_id Channel ID or URL.
 * @return string
 */
function carolinaeslava_normalize_youtube_channel_id( $channel_id ) {
	if ( ! is_string( $channel_id ) ) {
		return '';
	}

	$channel_id = trim( sanitize_text_field( $channel_id ) );
	if ( preg_match( '/^UC[A-Za-z0-9_-]{22}$/', $channel_id ) ) {
		return $channel_id;
	}

	if ( preg_match( '~^(?:(?:https?://)?(?:www\.)?youtube\.com)?/?channel/(UC[A-Za-z0-9_-]{22})(?:/|$|[?#])~i', $channel_id, $matches ) ) {
		return $matches[1];
	}

	return '';
}

/**
 * Return one page of channel videos for the homepage pagination.
 */
function carolinaeslava_ajax_youtube_page() {
	if ( ! check_ajax_referer( 'carolinaeslava_youtube_pagination', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'La solicitud de videos expiró. Recarga la página e inténtalo de nuevo.' ), 403 );
	}

	$page_id = isset( $_POST['page_id'] ) && is_scalar( $_POST['page_id'] )
		? absint( wp_unslash( $_POST['page_id'] ) )
		: 0;
	$is_available_page = $page_id
		&& 'page' === get_post_type( $page_id )
		&& 'templates/inicio-2027.php' === get_page_template_slug( $page_id )
		&& ( 'publish' === get_post_status( $page_id ) || current_user_can( 'edit_page', $page_id ) );

	if ( ! $is_available_page ) {
		wp_send_json_error( array( 'message' => 'La página o el canal de videos no está disponible.' ), 404 );
	}

	$homepage_content = carolinaeslava_get_homepage_content( $page_id );
	$videos           = carolinaeslava_get_youtube_videos( $homepage_content['youtube']['channel_id'] );

	if ( is_wp_error( $videos ) ) {
		wp_send_json_error( array( 'message' => 'No se pudieron cargar los videos. Inténtalo de nuevo.' ), 502 );
	}

	if ( empty( $videos ) ) {
		wp_send_json_success(
			array(
				'page'              => 1,
				'totalPages'        => 0,
				'videos'            => array(),
				'selectedVideoId'   => '',
			)
		);
	}

	$videos_per_page = 5;
	$total_pages     = (int) ceil( count( $videos ) / $videos_per_page );
	$requested_page  = isset( $_POST['page'] ) && is_scalar( $_POST['page'] ) ? absint( wp_unslash( $_POST['page'] ) ) : 1;
	$current_page    = min( max( 1, $requested_page ), $total_pages );
	$page_videos     = array_slice( $videos, ( $current_page - 1 ) * $videos_per_page, $videos_per_page );
	$requested_video = isset( $_POST['video_id'] ) && is_scalar( $_POST['video_id'] ) ? sanitize_text_field( wp_unslash( $_POST['video_id'] ) ) : '';
	$selected_video  = $page_videos[0];

	foreach ( $page_videos as $video ) {
		if ( $video['id'] === $requested_video ) {
			$selected_video = $video;
			break;
		}
	}

	wp_send_json_success(
		array(
			'page'            => $current_page,
			'totalPages'      => $total_pages,
			'videos'          => $page_videos,
			'selectedVideoId' => $selected_video['id'],
		)
	);
}
add_action( 'wp_ajax_carolinaeslava_youtube_page', 'carolinaeslava_ajax_youtube_page' );
add_action( 'wp_ajax_nopriv_carolinaeslava_youtube_page', 'carolinaeslava_ajax_youtube_page' );
