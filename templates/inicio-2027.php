<?php
/**
 * Template Name: Inicio 2027
 * Template Post Type: page
 *
 * Customizable homepage template for Carolina Eslava.
 *
 * @package CarolinaEslava
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$GLOBALS['carolinaeslava_front_page_template'] = true;

wp_enqueue_style(
	'carolinaeslava-homepage',
	get_stylesheet_directory_uri() . '/assets/css/homepage.css',
	array(),
	filemtime( get_stylesheet_directory() . '/assets/css/homepage.css' )
);

wp_enqueue_script(
	'carolinaeslava-front-page-lightbox',
	get_stylesheet_directory_uri() . '/assets/js/inicio-2027.js',
	array(),
	filemtime( get_stylesheet_directory() . '/assets/js/inicio-2027.js' ),
	true
);

$homepage_content = carolinaeslava_get_homepage_content( get_queried_object_id() );
$homepage_headlines = carolinaeslava_homepage_sanitize_text_variants( $homepage_content['hero']['headlines'] );
$homepage_hero_title = $homepage_headlines[ wp_rand( 0, count( $homepage_headlines ) - 1 ) ];
$homepage_subtitles = carolinaeslava_homepage_sanitize_text_variants( $homepage_content['hero']['subtitles'] );
$homepage_hero_subtitle = $homepage_subtitles[ wp_rand( 0, count( $homepage_subtitles ) - 1 ) ];
$homepage_is_english = function_exists( 'stories_get_current_language' ) && 'en' === stories_get_current_language();
$homepage_translate_text = static function ( $text ) use ( $homepage_is_english ) {
	if ( ! $homepage_is_english ) {
		return $text;
	}

	$translations = array(
		'No se pudieron cargar los videos de YouTube en este momento.' => 'YouTube videos could not be loaded right now.',
		'No hay videos disponibles en este momento.' => 'No videos are available right now.',
		'Paginación de videos' => 'Video pagination',
		'Teléfono/Whatsapp' => 'Phone/WhatsApp',
		'Escribir por WhatsApp' => 'Message us on WhatsApp',
		'Escríbeme por WhatsApp' => 'Message me on WhatsApp',
		'Oficina' => 'Office',
		'Dirección de la oficina' => 'Office address',
		'Horarios de atención' => 'Office hours',
		'Lunes a viernes de 9:00 a 18:00 · Sábados con cita previa' => 'Monday to Friday, 9:00 a.m. to 6:00 p.m. · Saturdays by appointment',
		'Teléfono' => 'Phone',
		'Correo electrónico' => 'Email',
		'Dirección' => 'Address',
		'Horario de oficina' => 'Office hours',
		'Sitio web' => 'Website',
		'Otro' => 'Other',
		'Calle Volcán 150 Piso 4 Int 400, Lomas de Chapultepec III sección, Miguel Hidalgo CDMX CP 11000' => '150 Volcán Street, 4th Floor, Suite 400, Lomas de Chapultepec, Section III, Miguel Hidalgo, Mexico City, ZIP 11000.',
	);

	return isset( $translations[ $text ] ) ? $translations[ $text ] : $text;
};

get_header();
?>

<main id="main" class="site-main" role="main" data-language="<?php echo $homepage_is_english ? 'en' : 'es'; ?>">
	<section id="hero" class="block">
        <div class="decoration" aria-hidden="true"></div>
    	<div class="content">
			<div class="presentation">
				<h1 class="block-title"><?php echo esc_html( $homepage_hero_title ); ?></h1>
				<p class="subtitle"><?php echo esc_html( $homepage_hero_subtitle ); ?></p>
				<div class="buttons">
					<a href="<?php echo esc_url( $homepage_content['hero']['primary_url'] ); ?>" class="btn primary"><?php echo esc_html( $homepage_content['hero']['primary_label'] ); ?><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="currentColor" viewBox="0 0 16 16"><path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"></path></svg></a>
					<a href="<?php echo esc_url( $homepage_content['hero']['secondary_url'] ); ?>" class="btn"><?php echo esc_html( $homepage_content['hero']['secondary_label'] ); ?><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z"></path></svg></a>
				</div>
			</div>
       		<div class="picture-wrapper">
				<div class="voice-pulses-decoration" aria-hidden="true">
					<canvas class="voice-pulses" data-voice-pulses></canvas>
				</div>
				<?php if ( '' !== $homepage_content['hero']['image_url'] ) : ?>
					<img class="picture" src="<?php echo esc_url( $homepage_content['hero']['image_url'] ); ?>" alt="<?php echo esc_attr( $homepage_content['hero']['image_alt'] ); ?>" width="269" height="298" loading="lazy">
				<?php endif; ?>
            </div>
		</div>
	</section>
	<section id="biography" class="block">
        <div class="decoration" aria-hidden="true"></div>
        <div class="content">
            <article class="info">
                <h2 class="block-title"><?php echo wp_kses_post( $homepage_content['biography']['title'] ); ?></h2>
                <p class="subtitle"><?php echo esc_html( $homepage_content['biography']['subtitle'] ); ?></p>
                <a href="<?php echo esc_url( $homepage_content['biography']['button_url'] ); ?>" class="btn primary" target="_blank" rel="noopener noreferrer" data-open-lightbox="biography-details" aria-haspopup="dialog" aria-controls="front-page-lightbox">
                    <?php echo esc_html( $homepage_content['biography']['button_label'] ); ?>                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"></path>
                    </svg>
                </a>
            </article>
            <article class="numbers" data-stat-cube>
                <div class="stats-cube-scene">
                    <div class="stats-cube-orbit">
                        <div class="stats-cube">
                            <div class="data experience" data-cube-face="front">
                                <div>
                                    <h2 class="number"><?php echo esc_html( $homepage_content['biography']['stats'][0]['number'] ); ?></h2>
                                    <h3 class="title"><?php echo esc_html( $homepage_content['biography']['stats'][0]['title'] ); ?></h3>
                                </div>
                                <p class="excerpt"><?php echo esc_html( $homepage_content['biography']['stats'][0]['excerpt'] ); ?></p>
                            </div>
                            <div class="data clients" data-cube-face="right">
                                <div>
                                    <h2 class="number"><?php echo esc_html( $homepage_content['biography']['stats'][1]['number'] ); ?></h2>
                                    <h3 class="title"><?php echo esc_html( $homepage_content['biography']['stats'][1]['title'] ); ?></h3>
                                </div>
                                <p class="excerpt"><?php echo esc_html( $homepage_content['biography']['stats'][1]['excerpt'] ); ?></p>
                            </div>
                            <div class="data spokespeople" data-cube-face="back">
                                <div>
                                    <h2 class="number"><?php echo esc_html( $homepage_content['biography']['stats'][2]['number'] ); ?></h2>
                                    <h3 class="title"><?php echo esc_html( $homepage_content['biography']['stats'][2]['title'] ); ?></h3>
                                </div>
                                <p class="excerpt"><?php echo esc_html( $homepage_content['biography']['stats'][2]['excerpt'] ); ?></p>
                            </div>
                            <div class="data organizations" data-cube-face="left">
                                <div>
                                    <h2 class="number"><?php echo esc_html( $homepage_content['biography']['stats'][3]['number'] ); ?></h2>
                                    <h3 class="title"><?php echo esc_html( $homepage_content['biography']['stats'][3]['title'] ); ?></h3>
                                </div>
                                <p class="excerpt"><?php echo esc_html( $homepage_content['biography']['stats'][3]['excerpt'] ); ?></p>
                            </div>
                            <div class="data crisis-committees" data-cube-face="top">
                                <div>
                                    <h2 class="number"><?php echo esc_html( $homepage_content['biography']['stats'][4]['number'] ); ?></h2>
                                    <h3 class="title"><?php echo esc_html( $homepage_content['biography']['stats'][4]['title'] ); ?></h3>
                                </div>
                                <p class="excerpt"><?php echo esc_html( $homepage_content['biography']['stats'][4]['excerpt'] ); ?></p>
                            </div>
                            <div class="data campaigns" data-cube-face="bottom">
                                <div>
                                    <h2 class="number"><?php echo esc_html( $homepage_content['biography']['stats'][5]['number'] ); ?></h2>
                                    <h3 class="title"><?php echo esc_html( $homepage_content['biography']['stats'][5]['title'] ); ?></h3>
                                </div>
                                <p class="excerpt"><?php echo esc_html( $homepage_content['biography']['stats'][5]['excerpt'] ); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
    <section id="services" class="block">
        <div class="cuadricula"></div>
        <div class="content">
            <header class="title-wrapper">
                <h2 class="block-title"><?php echo wp_kses_post( $homepage_content['services']['title'] ); ?></h2>
                <p class="subtitle"><?php echo esc_html( $homepage_content['services']['subtitle'] ); ?></p>
                <p><?php echo esc_html( $homepage_content['services']['intro'] ); ?></p>
            </header>
            <?php foreach ( $homepage_content['services']['items'] as $index => $service ) : ?>
                <?php $pane_id = 'course-' . $index; ?>
                <article class="card">
                    <div class="inset">
                        <h3 class="card-title"><?php echo esc_html( $service['title'] ); ?></h3>
                        <p><?php echo esc_html( $service['excerpt'] ); ?></p>
                        <a href="<?php echo esc_url( $service['url'] ); ?>" target="_blank" rel="noopener noreferrer"<?php if ( '' !== trim( $service['body'] ) ) : ?> data-open-lightbox="<?php echo esc_attr( $pane_id ); ?>" aria-haspopup="dialog" aria-controls="front-page-lightbox"<?php endif; ?>>
                            <?php echo esc_html( $homepage_content['services']['button_label'] ); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16" aria-hidden="true">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"></path>
                            </svg>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <div class="front-page-lightbox" id="front-page-lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="front-page-lightbox-title">
        <div class="front-page-lightbox-backdrop" data-close-lightbox aria-hidden="true"></div>
        <div class="front-page-lightbox-dialog">
            <header class="front-page-lightbox-header">
                <h2 class="front-page-lightbox-title" id="front-page-lightbox-title"></h2>
                <button class="front-page-lightbox-close" type="button" data-close-lightbox aria-label="<?php echo esc_attr( $homepage_is_english ? 'Close dialog' : 'Cerrar ventana' ); ?>">
                    <span aria-hidden="true">ESC</span>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </header>
            <div class="front-page-lightbox-body">
                <article class="front-page-lightbox-pane" data-pane="biography-details" data-title="<?php echo esc_attr( $homepage_content['biography']['lightbox_title'] ); ?>" hidden>
                    <div class="lightbox-article" data-slideshow><?php echo wpautop( wp_kses_post( $homepage_content['biography']['lightbox_body'] ) ); ?></div>
                </article>
                <?php foreach ( $homepage_content['services']['items'] as $index => $service ) : ?>
                    <?php if ( '' === trim( $service['body'] ) ) { continue; } ?>
                    <article class="front-page-lightbox-pane" data-pane="course-<?php echo esc_attr( $index ); ?>" data-title="<?php echo esc_attr( $service['title'] ); ?>" hidden>
                        <div class="lightbox-article">
                            <?php if ( '' !== trim( $service['meta'] ) ) : ?>
                                <p class="lightbox-article-meta"><?php echo esc_html( $service['meta'] ); ?></p>
                            <?php endif; ?>
                            <?php echo wp_kses_post( $service['body'] ); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <section id="testimonies" class="block">
        <div class="lightprint"></div>
        <div class="content">
            <div class="testimonies-cards">
                <header class="title-wrapper">
                    <h2 class="block-title"><?php echo wp_kses_post( $homepage_content['testimonies']['title'] ); ?></h2>
                </header>
                <?php foreach ( $homepage_content['testimonies']['items'] as $index => $testimony ) : ?>
                    <article class="testimonial-card testimony-<?php echo esc_attr( $index + 1 ); ?>">
                        <blockquote class="quote"><?php echo nl2br( esc_html( $testimony['quote'] ) ); ?></blockquote>
                        <div class="author">
                            <?php if ( '' !== $testimony['image'] ) : ?>
                                <img class="avatar" src="<?php echo esc_url( $testimony['image'] ); ?>" alt="<?php echo esc_attr( ( $homepage_is_english ? 'Photo of ' : 'Foto de ' ) . $testimony['name'] ); ?>" loading="lazy" width="200" height="200">
                            <?php else : ?>
                                <span class="avatar avatar-placeholder" aria-hidden="true"><?php echo esc_html( $testimony['initials'] ); ?></span>
                            <?php endif; ?>
                            <div>
                                <h3><?php echo esc_html( $testimony['name'] ); ?></h3>
                                <p><?php echo esc_html( $testimony['role'] ); ?></p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section id="blog" class="block">
        <div class="content">
            <header class="title-wrapper">
                <h2 class="block-title"><?php echo wp_kses_post( $homepage_content['blog']['title'] ); ?><span class="blog-pulse-origin" aria-hidden="true"></span></h2>
                <p class="subtitle"><?php echo esc_html( $homepage_content['blog']['subtitle'] ); ?></p>
            </header>
            <div>
                <?php
                $latest_posts = new WP_Query(
                    array(
                        'post_type'           => 'post',
                        'post_status'         => 'publish',
                        'posts_per_page'      => 6,
                        'orderby'             => 'date',
                        'order'               => 'DESC',
                        'ignore_sticky_posts' => true,
                    )
                );

                if ( $latest_posts->have_posts() ) :
                    while ( $latest_posts->have_posts() ) :
                        $latest_posts->the_post();
                        ?>
                        <article class="post">
                            <h3 class="title-post">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <?php
                            $excerpt = preg_replace(
                                '/\s*<a\b(?=[^>]*\bclass=["\'][^"\']*\bread-more\b[^"\']*["\'])[^>]*>.*?<\/a>/is',
                                '',
                                get_the_excerpt()
                            );
                            ?>
                            <div class="excerpt"><?php echo wp_kses_post( $excerpt ); ?></div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;

                $posts_page_id  = (int) get_option( 'page_for_posts' );
                $posts_page_url = $posts_page_id && function_exists( 'stories_get_permalink_for_language' )
                    ? stories_get_permalink_for_language( $posts_page_id, $homepage_is_english ? 'en' : 'es' )
                    : home_url( '/blog/' );
                if ( function_exists( 'stories_add_language_query_arg' ) ) {
                    $posts_page_url = stories_add_language_query_arg( $posts_page_url, $homepage_is_english ? 'en' : 'es' );
                }
                ?>
                <aside class="tags">
                    <?php
                    wp_tag_cloud(
                        array(
                            'taxonomy' => 'post_tag',
                            'number'   => 0,
                            'orderby'  => 'name',
                            'order'    => 'ASC',
                            'smallest' => 0.85,
                            'largest'  => 1.25,
                            'unit'     => 'rem',
                        )
                    );
                    ?>
                </aside>
                <a class="blog-all-posts" href="<?php echo esc_url( $posts_page_url ); ?>"><?php echo esc_html( $homepage_content['blog']['all_posts_label'] ); ?></a>
            </div>
        </div>
        <div class="content">
            <?php
            $video_title_translations = $homepage_is_english ? $homepage_content['youtube']['video_title_translations'] : array();
            $youtube_videos            = carolinaeslava_get_youtube_videos( $homepage_content['youtube']['channel_id'] );

            if ( ! is_wp_error( $youtube_videos ) && ! empty( $video_title_translations ) ) {
                foreach ( $youtube_videos as $index => $video ) {
                    if ( isset( $video_title_translations[ $video['id'] ] ) ) {
                        $youtube_videos[ $index ]['title'] = $video_title_translations[ $video['id'] ];
                    }
                }
            }

            if ( is_wp_error( $youtube_videos ) ) :
                ?>
                <p class="youtube-feed-message" role="status"><?php echo esc_html( $homepage_translate_text( 'No se pudieron cargar los videos de YouTube en este momento.' ) ); ?></p>
                <?php
            elseif ( empty( $youtube_videos ) ) :
                ?>
                <p class="youtube-feed-message" role="status"><?php echo esc_html( $homepage_translate_text( 'No hay videos disponibles en este momento.' ) ); ?></p>
                <?php
            else :
                $videos_per_page = 5;
                $total_pages     = (int) ceil( count( $youtube_videos ) / $videos_per_page );
                $requested_page  = isset( $_GET['youtube_page'] ) && is_scalar( $_GET['youtube_page'] ) ? absint( wp_unslash( $_GET['youtube_page'] ) ) : 1;
                $current_page    = min( max( 1, $requested_page ), $total_pages );
                $page_videos     = array_slice( $youtube_videos, ( $current_page - 1 ) * $videos_per_page, $videos_per_page );
                $pagination_base = remove_query_arg( array( 'youtube_page', 'youtube_video' ), get_permalink() );
                $requested_video = isset( $_GET['youtube_video'] ) && is_scalar( $_GET['youtube_video'] ) ? sanitize_text_field( wp_unslash( $_GET['youtube_video'] ) ) : '';
                $selected_video  = $page_videos[0];

                foreach ( $page_videos as $video ) {
                    if ( $video['id'] === $requested_video ) {
                        $selected_video = $video;
                        break;
                    }
                }
                ?>
                <div
                    class="youtube-video-browser"
                    data-youtube-video-browser
                    data-page-id="<?php echo esc_attr( get_queried_object_id() ); ?>"
                    data-current-page="<?php echo esc_attr( $current_page ); ?>"
                    data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
                    data-ajax-nonce="<?php echo esc_attr( wp_create_nonce( 'carolinaeslava_youtube_pagination' ) ); ?>"
                    data-title-translations="<?php echo esc_attr( wp_json_encode( $video_title_translations ) ); ?>">
                    <div class="youtube-player">
                        <a
                            class="youtube-player-poster"
                            href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $selected_video['id'] ); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-video-id="<?php echo esc_attr( $selected_video['id'] ); ?>"
                            data-video-title="<?php echo esc_attr( $selected_video['title'] ); ?>"
                            data-video-thumbnail="<?php echo esc_url( $selected_video['thumbnail'] ); ?>"
                            aria-label="<?php echo esc_attr( ( $homepage_is_english ? 'Play video: ' : 'Reproducir video: ' ) . $selected_video['title'] ); ?>">
                            <img src="<?php echo esc_url( $selected_video['thumbnail'] ); ?>" alt="" width="480" height="360" decoding="async">
                            <span class="youtube-play-icon" aria-hidden="true"></span>
                        </a>
                    </div>
                    <div class="youtube-playlist">
                        <ul class="youtube-video-list">
                            <?php foreach ( $page_videos as $video ) : ?>
                                <?php
                                $is_selected   = $video['id'] === $selected_video['id'];
                                $video_url_args = array( 'youtube_video' => $video['id'] );

                                if ( $current_page > 1 ) {
                                    $video_url_args['youtube_page'] = $current_page;
                                }
                                $video_select_url = add_query_arg( $video_url_args, $pagination_base ) . '#youtube-videos';
                                ?>
                                <li class="youtube-video<?php echo $is_selected ? ' selected' : ''; ?>">
                                    <a
                                        class="youtube-video-select"
                                        href="<?php echo esc_url( $video_select_url ); ?>"
                                        data-video-id="<?php echo esc_attr( $video['id'] ); ?>"
                                        data-video-title="<?php echo esc_attr( $video['title'] ); ?>"
                                        data-video-url="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $video['id'] ); ?>"
                                        data-video-thumbnail="<?php echo esc_url( $video['thumbnail'] ); ?>"
                                        <?php if ( $is_selected ) : ?>aria-current="true"<?php endif; ?>>
                                        <?php echo esc_html( $video['title'] ); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <nav class="youtube-pagination" aria-label="<?php echo esc_attr( $homepage_translate_text( 'Paginación de videos' ) ); ?>"<?php echo $total_pages <= 1 ? ' hidden' : ''; ?>>
                            <?php for ( $page = 1; $page <= $total_pages; $page++ ) : ?>
                                <?php if ( $page === $current_page ) : ?>
                                    <span class="youtube-page current" aria-current="page" tabindex="-1"><?php echo esc_html( (string) $page ); ?></span>
                                <?php else : ?>
                                    <?php
                                    $page_url = $page === 1
                                        ? $pagination_base . '#youtube-videos'
                                        : add_query_arg( 'youtube_page', $page, $pagination_base ) . '#youtube-videos';
                                    ?>
                                    <a class="youtube-page" href="<?php echo esc_url( $page_url ); ?>" aria-label="<?php echo esc_attr( $homepage_is_english ? sprintf( 'Go to video page %d', $page ) : sprintf( 'Ir a la página %d de videos', $page ) ); ?>"><?php echo esc_html( (string) $page ); ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </nav>
                        <p class="youtube-ajax-status" role="status" aria-live="polite" hidden></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- <section id="contact" class="block">
        <div class="content">
            <section id="atmeetly"></section>
        </div>
    </section> -->
    <section id="cta" class="block">
		<div class="content">
			<div>
				<p class="ce-eyebrow"><?php echo esc_html( $homepage_content['cta']['eyebrow'] ); ?></p>
				<h2 class="ce-contact-title"><?php echo esc_html( $homepage_content['cta']['title'] ); ?></h2>
				<p><?php echo esc_html( $homepage_content['cta']['description'] ); ?></p>
			</div>
			<div class="ce-contact__details">
				<?php
				$stories_options = get_option( 'stories_theme_options', array() );
				$stories_options = is_array( $stories_options ) ? $stories_options : array();
				$contact_items   = isset( $stories_options['contact_items'] ) && is_array( $stories_options['contact_items'] )
					? $stories_options['contact_items']
					: array();
				$contact_types   = function_exists( 'stories_get_contact_item_types' ) ? stories_get_contact_item_types() : array();

				if ( empty( $contact_items ) ) :
					?>
					<div class="phone whatsapp">
						<h3><?php echo esc_html( $homepage_translate_text( 'Teléfono/Whatsapp' ) ); ?></h3>
						<span class="cta-contact-phone">
							<?php echo stories_get_svg( 'phone', array( 'size' => 17 ) ); ?>
							<a href="tel:5533347314">(55) 3334-7314</a>
						</span>,
						<a class="link" data-reveal="right"
							data-whatsapp-message="Hola, vi su página y quiero pedir un presupuesto."
							target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( $homepage_translate_text( 'Escribir por WhatsApp' ) ); ?>
						</a>
					</div>
					<div class="location" data-reveal="up">
						<h3><?php echo esc_html( $homepage_translate_text( 'Oficina' ) ); ?></h3>
						<p><?php echo esc_html( $homepage_translate_text( 'Calle Volcán 150 Piso 4 Int 400, Lomas de Chapultepec III sección, Miguel Hidalgo CDMX CP 11000' ) ); ?></p>
					</div>
					<div class="schedule" data-reveal="up">
						<h3><?php echo esc_html( $homepage_translate_text( 'Horarios de atención' ) ); ?></h3>
						<p><?php echo esc_html( $homepage_translate_text( 'Lunes a viernes de 9:00 a 18:00 · Sábados con cita previa' ) ); ?></p>
					</div>
					<?php
				else :
					$phone_items    = array();
					$whatsapp_items = array();
					$other_items    = array();

					foreach ( $contact_items as $contact_item ) {
						if ( ! is_array( $contact_item ) || empty( $contact_item['value'] ) || ! is_string( $contact_item['value'] ) ) {
							continue;
						}

						$type = isset( $contact_item['type'] ) && is_string( $contact_item['type'] ) ? sanitize_key( $contact_item['type'] ) : '';
						if ( ! isset( $contact_types[ $type ] ) ) {
							continue;
						}

						if ( 'phone' === $type ) {
							if ( '' === preg_replace( '/\D+/', '', $contact_item['value'] ) ) {
								continue;
							}
							$phone_items[] = $contact_item;
						} elseif ( 'whatsapp' === $type ) {
							if ( '' === preg_replace( '/\D+/', '', $contact_item['value'] ) ) {
								continue;
							}
							$whatsapp_items[] = $contact_item;
						} else {
							$other_items[] = $contact_item;
						}
					}

					if ( ! empty( $phone_items ) || ! empty( $whatsapp_items ) ) :
						?>
						<div class="phone whatsapp" data-reveal="up">
							<h3><?php echo esc_html( $homepage_translate_text( 'Teléfono/Whatsapp' ) ); ?></h3>
							<?php if ( ! empty( $phone_items ) ) : ?>
								<span class="cta-contact-phone">
									<?php echo stories_get_svg( 'phone', array( 'size' => 17 ) ); ?>
									<?php foreach ( $phone_items as $phone_index => $phone_item ) : ?>
										<?php
										$phone_value  = $phone_item['value'];
										$phone_digits = preg_replace( '/\D+/', '', $phone_value );
										if ( '' === $phone_digits ) {
											continue;
										}

										$phone_prefix  = 0 === strpos( trim( $phone_value ), '+' ) ? '+' : '';
										$phone_display = $phone_value;
										if ( 10 === strlen( $phone_digits ) ) {
											$phone_display = '(' . substr( $phone_digits, 0, 2 ) . ') ' . substr( $phone_digits, 2, 4 ) . '-' . substr( $phone_digits, 6, 4 );
										} elseif ( 12 === strlen( $phone_digits ) && 0 === strpos( $phone_digits, '52' ) ) {
											$phone_display = '+52 (' . substr( $phone_digits, 2, 2 ) . ') ' . substr( $phone_digits, 4, 4 ) . '-' . substr( $phone_digits, 8, 4 );
											$phone_prefix  = '';
										}
										?>
										<?php if ( 0 < $phone_index ) : ?>, <?php endif; ?>
										<a href="<?php echo esc_url( 'tel:' . $phone_prefix . $phone_digits ); ?>"><?php echo esc_html( $phone_display ); ?></a>
									<?php endforeach; ?>
								</span>
							<?php endif; ?>
							<?php if ( ! empty( $phone_items ) && ! empty( $whatsapp_items ) ) : ?>, <?php endif; ?>
							<?php foreach ( $whatsapp_items as $whatsapp_index => $whatsapp_item ) : ?>
								<?php
								$whatsapp_digits = preg_replace( '/\D+/', '', $whatsapp_item['value'] );
								if ( '' === $whatsapp_digits ) {
									continue;
								}

								$whatsapp_label = isset( $whatsapp_item['label'] ) && is_string( $whatsapp_item['label'] ) && '' !== $whatsapp_item['label']
									? $whatsapp_item['label']
									: 'Escribir por WhatsApp';
								$whatsapp_label = $homepage_translate_text( $whatsapp_label );
								?>
								<?php if ( 0 < $whatsapp_index ) : ?>, <?php endif; ?>
								<a class="link" href="<?php echo esc_url( 'https://wa.me/' . $whatsapp_digits ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $whatsapp_label ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php foreach ( $other_items as $contact_item ) : ?>
						<?php
						$type  = sanitize_key( $contact_item['type'] );
						$value = $contact_item['value'];
						$label = isset( $contact_item['label'] ) && is_string( $contact_item['label'] ) && '' !== $contact_item['label']
							? $contact_item['label']
							: $contact_types[ $type ];
						$label = $homepage_translate_text( $label );
						$value = $homepage_translate_text( $value );
						$url  = isset( $contact_item['url'] ) && is_string( $contact_item['url'] ) ? $contact_item['url'] : '';
						$href = '';

						if ( 'email' === $type ) {
							$email = sanitize_email( $value );
							if ( '' !== $email ) {
								$href = 'mailto:' . $email;
							}
						} elseif ( in_array( $type, array( 'address', 'website', 'custom' ), true ) && '' !== $url ) {
							$href = $url;
						}
						?>
						<div class="contact-item contact-item-<?php echo esc_attr( $type ); ?>" data-reveal="up">
							<h3><?php echo esc_html( $label ); ?></h3>
							<?php if ( '' !== $href ) : ?>
								<a href="<?php echo esc_url( $href ); ?>"><?php echo nl2br( esc_html( $value ) ); ?></a>
							<?php else : ?>
								<p><?php echo nl2br( esc_html( $value ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
