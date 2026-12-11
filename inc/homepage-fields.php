<?php
/**
 * Editable content groups for the Inicio 2027 page template.
 *
 * @package CarolinaEslava
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the initial content currently used by the homepage.
 *
 * @return array
 */
function carolinaeslava_homepage_default_content() {
	return array(
		'hero'       => array(
			'title'         => 'Comunica con claridad y toma el control en tiempos de crisis',
			'headlines'     => array(
				'Comunica con claridad y toma el control en tiempos de crisis',
				'Lidera bajo presión y domina cada conversación crítica',
				'Anticípate a las crisis y comunica con autoridad cuando más importa',
			),
			'subtitle'      => 'Capacito a directivos y a equipos a prevenir crisis, dominar sus apariciones en medios y hablar en público con seguridad en la era digital y de la IA.',
			'subtitles'     => array(
				'Capacito a directivos y a equipos a prevenir crisis, dominar sus apariciones en medios y hablar en público con seguridad en la era digital y de la IA.',
				'Entreno a directivos y equipos para anticipar crisis, enfrentar a los medios y comunicar con impacto en entornos digitales y en la era de la IA.',
				'Preparo a líderes y equipos para manejar crisis, hablar ante los medios y comunicar con claridad en un mundo digital marcado por la IA generativa.',
			),
			'primary_label' => 'Hablemos',
			'primary_url'   => '#contact',
			'secondary_label' => 'Cursos',
			'secondary_url' => '#services',
			'image_url'     => get_stylesheet_directory_uri() . '/assets/img/carolina-eslava-hero.webp',
			'image_alt'     => 'Carolina',
		),
		'biography'  => array(
			'title'       => 'Quién soy',
			'subtitle'    => 'Asesoro a directivos y organizaciones en resolución de crisis, media training y comunicación ejecutiva; fortalezco sus habilidades para hablar en público y presentar con impacto en entornos digitales y en la era de la IA generativa.',
			'button_label' => 'Saber más',
			'button_url'  => 'https://www.carolinaeslava.com/biography',
			'lightbox_title' => 'Carolina Eslava',
			'lightbox_body' => <<<'HTML'
<p>Con 30 años de experiencia en medios, agencias y empresas internacionales, Carolina ha asesorado a corporaciones, gobiernos y líderes para planear e implementar acciones de comunicación que contribuyan a alcanzar sus objetivos.</p>
<p>Hoy enfoca su trabajo en la resolución de crisis, el media training para directivos y voceros, y el desarrollo de habilidades para hablar en público y presentar con impacto en un entorno digital transformado por la IA generativa.</p>
<p>Trabaja de manera estratégica e intensiva con quienes toman decisiones en las empresas, como directores generales, vicepresidentes y directivos. Ha desarrollado métodos para mapear las competencias de comunicación de quienes participan en sus capacitaciones y ha formado a más de 7,000 voceros de empresas, organizaciones civiles y gobiernos para relacionarse exitosamente con los medios.</p>
<p>Es asesora de comunicación para el manejo de crisis y escándalos en línea y fuera de línea. Ha desarrollado auditorías y manuales de respuesta para equipos directivos de más de cien organizaciones. Fue una de las primeras mujeres en México certificadas en Manejo de Emergencias Mayores por el National Safety Council.</p>
<p>Ha capacitado a secretarios de Estado, embajadores y gobernadores para manejar discursos, debates y declaraciones ante los medios. Ha participado en casi 50 campañas políticas presidenciales, estatales, municipales y legislativas en México y Latinoamérica. También participó en el proyecto SUMA por la Igualdad, apoyado por ONU Mujeres e INMUJERES, para formar a más de cien mujeres líderes en México en un nuevo discurso.</p>
<p>Es licenciada en Comunicación y Relaciones Públicas, y cuenta con estudios de maestría en Comunicación y Marketing Político por la Universitat Autònoma de Barcelona, Marketing y Comunicación Digital por Cambridge, y Leading Through the Changing Media Landscape por Harvard Kennedy School.</p>
<p>Es profesora de Comunicación Institucional en la maestría del Instituto Ortega y Gasset, de Debate en el Diplomado de Comunicación Política de la UNAM y de Comunicación de Gobierno en el ITESM. Participa como ponente en los Seminarios de Comunicación Electoral y Política del ITAM y preside la asociación Conocer para Vivir AC, que apoya a personas con cáncer y a sus familias.</p>
HTML,
			'stats'       => array(
				array(
					'class'   => 'experience',
					'face'    => 'front',
					'number'  => '30+ años',
					'title'   => 'de experiencia',
					'excerpt' => 'Trayectoria en medios, agencias y empresas internacionales.',
				),
				array(
					'class'   => 'clients',
					'face'    => 'right',
					'number'  => '2,000+',
					'title'   => 'Clientes',
					'excerpt' => 'Empresas, instituciones, OSC, startups, cámaras y organismos empresariales.',
				),
				array(
					'class'   => 'spokespeople',
					'face'    => 'back',
					'number'  => '7,000+',
					'title'   => 'Voceros capacitados',
					'excerpt' => 'De empresas, organizaciones civiles y gobiernos, para relacionarse con los medios.',
				),
				array(
					'class'   => 'organizations',
					'face'    => 'left',
					'number'  => '100+',
					'title'   => 'Organizaciones',
					'excerpt' => 'Con auditorías y manuales de respuesta para sus equipos directivos.',
				),
				array(
					'class'   => 'crisis-committees',
					'face'    => 'top',
					'number'  => '25 años',
					'title'   => 'Formando comités de crisis',
					'excerpt' => 'Preparación de equipos en empresas multinacionales a través de The Crisis Academy.',
				),
				array(
					'class'   => 'campaigns',
					'face'    => 'bottom',
					'number'  => 'Casi 50',
					'title'   => 'Campañas políticas',
					'excerpt' => 'Presidenciales, estatales, municipales y legislativas en México y Latinoamérica.',
				),
			),
		),
		'services'   => array(
			'title'        => 'Crisis, media training y comunicación ejecutiva',
			'subtitle'     => 'Preparación estratégica para los momentos que definen la confianza y la reputación.',
			'intro'         => 'Acompaño a directivos y equipos a anticipar y resolver crisis, prepararse para entrevistas, hablar en público y crear presentaciones de alto impacto. Integramos herramientas digitales e IA generativa con criterio, sin sustituir la voz ni el juicio de las personas.',
			'button_label' => 'Saber más',
			'items'    => array(
				array(
					'title'   => 'Communication LeadershipLab',
					'excerpt' => 'Aprenderás a compartir tu visión, estrategia y propósito con tus stakeholders; tu meta y logro será persuadir, inspirar y lograr mayores resultados.',
					'url'     => 'https://www.carolinaeslava.com/cursos#comunicación-leadershiplab',
					'meta'    => 'Taller individual para CEOs, C-suite y alta dirección. Modalidad híbrida.',
					'body'    => <<<'HTML'
<p>La era actual exige un nuevo estilo de liderazgo: líderes capaces de compartir su visión, estrategia y propósito con sus stakeholders; de inspirar, persuadir y lograr resultados.</p>
<p>Los directivos que desarrollan al máximo sus habilidades de comunicación motivan a sus equipos para aprovechar oportunidades, desempeñarse con alto rendimiento y compromiso. También generan confianza en consumidores, comunidad, autoridades e inversionistas al compartir el impacto positivo de la empresa en su entorno.</p>
<p>El CommLead es un taller de cuatro sesiones intensivas de 60 minutos. Sus contenidos son:</p>
<ol><li>Temas, tono, estilo y retos de comunicación personal (autoevaluación y scorecard de habilidades).</li><li>Discursos y presentaciones que inspiran.</li><li>Successful Speech Map: el sistema.</li><li>Storytelling como herramienta de negocio.</li><li>Claves de la persuasión ética.</li><li>Proyección del liderazgo: voz y lenguaje corporal.</li></ol>
<p>En cada sesión se realizan prácticas para convertir la información en aprendizajes y culminar con el dominio de una nueva competencia.</p>
<h3>Entregables</h3>
<ul><li>Scorecard de habilidades y recomendaciones.</li><li>Guía de temas, tono y estilo, con líneas de mensajes y esbozo de storytelling.</li><li>Videos de ejercicios de voz, manejo del espacio y respiración.</li></ul>
HTML,
				),
				array(
					'title'   => 'Habilidades de storytelling para directivos',
					'excerpt' => 'Aprenderás a tomar el control de la narrativa para convertirla en una experiencia memorable y trascendente, haciendo eficaz y eficiente tu comunicación.',
					'url'     => 'https://www.carolinaeslava.com/cursos#habilidades-storytelling',
					'meta'    => 'Taller individual o grupal para nivel directivo y gerencial. Formato virtual o presencial.',
					'body'    => <<<'HTML'
<p>Una de las técnicas de comunicación más eficaces es el storytelling. Apoyar los objetivos de una institución con una comunicación basada en la narrativa vuelve memorable cualquier presentación, entrevista o participación en público. En este taller, las personas participantes conocerán sus elementos básicos para aplicarlos en sus apariciones públicas, desde llamadas trimestrales con accionistas hasta reuniones con colaboradores o la comunidad.</p>
<ol><li>Las “storystocks”: cómo aumentar el valor del negocio.</li><li>Bases neurológicas y de comunicación del storytelling.</li><li>Storytelling institucional: modelos de narrativa.</li><li>Universo narrativo: conflicto, protagonista, suspenso, trama, aprendizaje, valores en acción y emoción.</li><li>La narrativa en 30 segundos, en una presentación completa y en fragmentos.</li></ol>
<p>Se trabaja en dos sesiones de dos horas. En la primera se construyen el lineamiento general y el universo narrativo; en la segunda se realizan prácticas intensivas para que la verbalización sea comprensible y se adapte a distintos formatos y tiempos.</p>
<h3>Entregables</h3>
<p>Documento inicial con los lineamientos del storytelling y el fraseo en distintas versiones: breve, informal, formal y completa.</p>
HTML,
				),
				array(
					'title'   => 'Hablar en público y presentaciones de alto impacto',
					'excerpt' => 'Conecta con tu audiencia, comunica ideas complejas con claridad y crea presentaciones memorables para escenarios presenciales y digitales, con apoyo responsable de IA generativa.',
					'url'     => 'https://www.carolinaeslava.com/cursos#presentation-booster',
					'meta'    => 'Taller individual o para grupos de hasta cuatro directivos o gerentes. Formato virtual o presencial.',
					'body'    => <<<'HTML'
<p>Las presentaciones de hoy deben captar la atención, hacer memorable el mensaje e inspirar acción, tanto en el escenario como en pantalla. El entrenamiento desarrolla conexión con la audiencia, storytelling, claridad al presentar datos y uso responsable de herramientas de IA generativa como apoyo para preparar ideas y materiales, sin perder autenticidad ni criterio propio.</p>
<p>El método combina investigaciones recientes de psicología y ciencias cognitivas y conductuales para preparar y presentar con éxito. Es una asesoría a medida que utiliza un Speaker Scorecard para analizar el estilo de comunicación y mapear fortalezas, avances y áreas de oportunidad.</p>
<ol><li>Successful Speech Map®: el método.</li><li>Captar la atención: visualización, emocionalidad y heurísticos mentales.</li><li>Storytelling: el modelo narrativo para presentar.</li><li>Presentar datos, cifras y evidencia.</li><li>Competencias de quien presenta con éxito: conexión, imagen, lenguaje no verbal, voz y liderazgo.</li></ol>
<p>La ruta de aprendizaje comprende dos sesiones de 90 minutos. En ellas se transforma una ponencia o conferencia actual a partir del método y se realizan tres prácticas intensivas.</p>
<h3>Entregables</h3>
<p>Successful Speech Map, videos y Speaker Scorecard para seguir fortaleciendo la competencia de presentación.</p>
HTML,
				),
				array(
					'title'   => 'Media training para directivos y voceros',
					'excerpt' => 'Prepara entrevistas y mensajes claros, convincentes y relevantes para medios, plataformas digitales y las audiencias que importan.',
					'url'     => 'https://www.carolinaeslava.com/cursos#media-training1',
					'meta'    => 'Para directivos y especialistas de la organización. Taller individual o grupal, virtual.',
					'body'    => <<<'HTML'
<p>La capacidad de atención del público es más corta que nunca. Por eso, quienes son designados como portavoces de una empresa deben comunicarse de forma eficaz, contundente y persuasiva.</p>
<p>Este taller analiza la nueva lógica de los medios y las plataformas informativas, así como las reglas no escritas de una entrevista. Presenta una metodología para construir mensajes atractivos y noticiosos para diversas audiencias, y brinda herramientas para que las entrevistas y apariciones mediáticas logren el impacto y los objetivos deseados.</p>
<h3>Contenidos</h3>
<ol><li>Responsabilidades y riesgos en la vocería.</li><li>La noticia en la era de la inmediatez.</li><li>Medios tradicionales, plataformas, medios nativos digitales y periodismo de autor.</li><li>Método Canvas7® de preparación de entrevistas.</li><li>Nuevos mensajes con impacto digital.</li><li>Tipos de preguntas y técnicas de respuesta.</li></ol>
<p>El taller se realiza en dos sesiones con prácticas intensivas en video y análisis de avances y riesgos.</p>
<h3>Entregables</h3>
<p>Guía para ser vocero, MapCo® con análisis de desempeño y recomendaciones, y videos de las prácticas.</p>
HTML,
				),
				array(
					'title'   => 'Media training avanzado: técnicas de persuasión',
					'excerpt' => 'Conocerás los resultados de modernas investigaciones para que cada entrevista sea una máquina de persuasión eficaz.',
					'url'     => 'https://www.carolinaeslava.com/cursos#media-training-avanzado',
					'meta'    => 'Para directivos, CCO y voceros. Taller individual virtual.',
					'body'    => <<<'HTML'
<p>Los voceros experimentados necesitan información actualizada sobre el ecosistema mediático y sus tendencias, así como herramientas para persuadir mejor en entrevistas y contactos con informadores. En este taller conocerán investigaciones de neurociencias y principios de influencia de Robert Cialdini para lograr entrevistas más persuasivas.</p>
<ol><li>Tendencias en periodismo y creación de contenido. Nuevos líderes.</li><li>Heurísticos (atajos cognitivos) y cómo utilizarlos: priming, efecto de suficiencia y aversión a la pérdida.</li><li>Diez técnicas de persuasión para entrevistas.</li><li>Tono y técnicas para entrevistas noticiosas, podcasts, medios de autor y creadores de contenido.</li><li>Método multicapa (R. Lakoff) frente a ataques y percepciones negativas.</li><li>Tipos de preguntas y construcción de respuestas.</li></ol>
<p>El taller se realiza en dos sesiones que combinan práctica y teoría.</p>
<h3>Entregables</h3>
<p>Guía para el vocero, MapCo® con análisis de desempeño y recomendaciones, y videos de las prácticas.</p>
HTML,
				),
				array(
					'title'   => 'Presencia ejecutiva e influencia',
					'excerpt' => 'Este taller ayuda a transmitir mensajes claros, convincentes y congruentes a través de la presencia e imagen que proyecta cada participante.',
					'url'     => 'https://www.carolinaeslava.com/cursos#presencia-ejecutiva-e-influencia',
					'meta'    => 'Taller individual o grupal para nivel directivo, gerencial o representantes de la empresa (máximo cuatro personas por grupo). Formato virtual o presencial.',
					'body'    => <<<'HTML'
<p>El lenguaje corporal, la voz y la imagen tienen un gran impacto en la percepción de autoridad y confianza en el entorno profesional. Este taller ayuda a transmitir mensajes claros, convincentes y congruentes a través de la presencia e imagen de cada participante.</p>
<p>Se basa en investigaciones sobre la construcción de la percepción, los aspectos que se evalúan inconscientemente sobre una persona, las características más valoradas, la psicología del color y la semiótica de la imagen.</p>
<ol><li>Características de las personas con autoridad y liderazgo.</li><li>Semiótica de la imagen: mensajes que transmiten la ropa y los accesorios.</li><li>La voz del liderazgo.</li><li>Tipos de movimiento, gestualidad, mirada y postura.</li><li>Plano de Identidad Visual® personal.</li></ol>
<p>Las personas participantes realizan ejercicios y prácticas para mejorar su imagen y proyección. Cada una recibe retroalimentación individual y su Guía de Presencia e Influencia, basada en su Plano de Identidad Visual, con recomendaciones particulares.</p>
HTML,
				),
				array(
					'title'   => 'Resolución de crisis y protección de la reputación',
					'excerpt' => 'Prepara a tu organización para anticipar escenarios, coordinar respuestas y comunicar con claridad cuando más importa.',
					'url'     => 'https://www.carolinaeslava.com/cursos#comunicación-reputacion-y-proposito',
					'meta'    => 'Taller grupal para el equipo de dirección. Modalidad presencial o virtual.',
					'body'    => <<<'HTML'
<p>Una crisis pone a prueba la capacidad de decidir y comunicar bajo presión. Acompaño a equipos directivos a anticipar escenarios, organizar la respuesta y proteger la confianza de sus públicos.</p>
<p>El trabajo se adapta al contexto de cada organización y puede incluir diagnóstico de riesgos de comunicación, auditorías, manuales y protocolos de respuesta, preparación de voceros y desarrollo de mensajes para medios, equipos internos y otros stakeholders.</p>
<h3>Enfoque de trabajo</h3>
<ol><li>Identificar escenarios, vulnerabilidades y audiencias clave.</li><li>Definir responsabilidades y rutas de decisión.</li><li>Preparar mensajes claros y consistentes para cada público.</li><li>Fortalecer la preparación de directivos y voceros ante entrevistas y preguntas difíciles.</li><li>Revisar aprendizajes y próximos pasos para recuperar confianza.</li></ol>
<h3>Entregables</h3>
<p>Recomendaciones y herramientas de comunicación ajustadas al contexto, los riesgos y las necesidades del equipo directivo.</p>
HTML,
				),
			),
		),
		'testimonies' => array(
			'title' => 'Asesoramos a grandes personas. Tenemos grandes referencias para ti. Haz la diferencia.',
			'items' => array(
				array(
					'quote' => '“Carolina es la mejor entrenadora de medios y experta en manejo de crisis de México. Trabajé cinco años con ella y siempre se ha caracterizado por su profesionalismo, entrega a su trabajo y la maravillosa calidad de sus servicios. La recomiendo ampliamente“.',
					'name'  => 'Spinto',
					'role'  => 'CEO at Spinto Talent',
					'image' => get_stylesheet_directory_uri() . '/assets/testimonies/spinto.webp',
					'initials' => '',
				),
				array(
					'quote' => '“Sin duda, Carolina es la mejor entrenadora en medios para voceros en México, tanto en el sector público como en el privado; con una amplia experiencia en el ámbito de las comunicaciones que la avala. En momentos de gestión y comunicación de crisis, las habilidades de Carolina son sobresalientes”.',
					'name'  => 'Gabriel Santiago',
					'role'  => 'Ingeniería electoral para triunfar',
					'image' => get_stylesheet_directory_uri() . '/assets/testimonies/gabriel.webp',
					'initials' => '',
				),
				array(
					'quote' => '“Trabajar con Carolina Eslava, sea en talleres de formación de voceros o en talleres de comunicación en crisis, es una experiencia profesional muy enriquecedora. Posee el conocimiento y la experiencia para darle a sus clientes las mejores soluciones en comunicación, que en cada caso requieran”.',
					'name'  => 'Raúl Luna',
					'role'  => 'Nómada digital',
					'image' => get_stylesheet_directory_uri() . '/assets/testimonies/raul.webp',
					'initials' => '',
				),
				array(
					'quote' => '“Carolina Eslava es una de esas estudiantes altamente comprometidas, siempre dispuesta a aprender más sobre el tema en el que está siendo capacitada. Definitivamente es una persona muy exitosa que ha logrado importantes objetivos en su carrera. Su uso del idioma inglés y sus habilidades comunicativas son las de una estudiante sólida de nivel C1 según el MCER (Marco Común Europeo de Referencia para las Lenguas)”.',
					'name'  => 'Sarah Arce',
					'role'  => 'Elte International School',
					'image' => get_stylesheet_directory_uri() . '/assets/testimonies/sarah.webp',
					'initials' => '',
				),
				array(
					'quote' => '“Carolina nos ayudó a comunicar nuestras ideas con mayor claridad y confianza. Su acompañamiento fue clave para preparar nuestros mensajes y fortalecer nuestra presencia ante los medios”.',
					'name'  => 'Andrea Ruiz',
					'role'  => 'Directora de Comunicación',
					'image' => '',
					'initials' => 'AR',
				),
			),
		),
		'blog'       => array(
			'title'          => 'Blog',
			'subtitle'       => 'Ideas para anticipar y resolver crisis, fortalecer la reputación y comunicar con impacto en medios, escenarios y plataformas digitales.',
			'all_posts_label' => 'Ver todos los artículos',
		),
		'youtube'    => array(
			'channel_id'              => 'UCBi2aE8Fp0jsPthP0xo1crQ',
			'video_title_translations' => array(),
		),
		'cta'        => array(
			'eyebrow'     => 'Prepárate para comunicar cuando más importa',
			'title'       => 'Confianza y claridad, incluso en los momentos difíciles.',
			'description' => 'Estrategia, preparación y práctica para resolver crisis, fortalecer voceros y presentar tus ideas con impacto.',
		),
	);
}

/**
 * Include editable homepage field groups when cloning this page to another language.
 *
 * @param array   $meta_keys Meta keys selected for cloning.
 * @param int     $post_id   Source page ID.
 * @param WP_Post $post      Source page.
 * @return array
 */
function carolinaeslava_homepage_clone_meta_keys( $meta_keys, $post_id, $post ) {
	if ( ! $post instanceof WP_Post || 'templates/inicio-2027.php' !== get_page_template_slug( $post_id ) ) {
		return $meta_keys;
	}

	foreach ( array_keys( carolinaeslava_homepage_default_content() ) as $group ) {
		$meta_key = '_carolinaeslava_homepage_' . $group;
		if ( metadata_exists( 'post', $post_id, $meta_key ) ) {
			$meta_keys[] = $meta_key;
		}
	}

	return array_values( array_unique( $meta_keys ) );
}
add_filter( 'stories_clone_post_meta_keys', 'carolinaeslava_homepage_clone_meta_keys', 10, 3 );

/**
 * Read saved homepage content and fall back to the original page copy.
 *
 * @param int $post_id Homepage page ID.
 * @return array
 */
function carolinaeslava_get_homepage_content( $post_id ) {
	$content     = carolinaeslava_homepage_default_content();
	$legacy_blog = get_post_meta( $post_id, '_carolinaeslava_homepage_blog', true );
	$repeaters   = array(
		'hero'       => array( 'headlines', 'subtitles' ),
		'biography'  => array( 'stats' ),
		'services'   => array( 'items' ),
		'testimonies' => array( 'items' ),
	);

	foreach ( $content as $group => $fields ) {
		$saved = get_post_meta( $post_id, '_carolinaeslava_homepage_' . $group, true );
		if ( ! is_array( $saved ) ) {
			continue;
		}

		foreach ( $fields as $key => $default_value ) {
			if ( ! array_key_exists( $key, $saved ) ) {
				continue;
			}

			if ( isset( $repeaters[ $group ] ) && in_array( $key, $repeaters[ $group ], true ) ) {
				if ( is_array( $saved[ $key ] ) ) {
					if ( 'hero' === $group && in_array( $key, array( 'headlines', 'subtitles' ), true ) ) {
						$variants    = carolinaeslava_homepage_sanitize_text_variants( $saved[ $key ] );
						$fallback_key = 'headlines' === $key ? 'title' : 'subtitle';
						$content[ $group ][ $key ] = ! empty( $variants )
							? $variants
							: array( ! empty( $saved[ $fallback_key ] ) ? sanitize_text_field( $saved[ $fallback_key ] ) : $content[ $group ][ $fallback_key ] );
					} else {
						$content[ $group ][ $key ] = array_values( $saved[ $key ] );
					}
				}
			} elseif ( 'youtube' === $group && 'channel_id' === $key && is_string( $saved[ $key ] ) ) {
				$content[ $group ][ $key ] = carolinaeslava_homepage_sanitize_channel_id( $saved[ $key ] );
			} elseif ( 'youtube' === $group && 'video_title_translations' === $key && is_array( $saved[ $key ] ) ) {
				$content[ $group ][ $key ] = carolinaeslava_homepage_sanitize_video_title_translations( $saved[ $key ] );
			} elseif ( is_string( $saved[ $key ] ) ) {
				$content[ $group ][ $key ] = $saved[ $key ];
			}
		}
	}

	// Avatars saved with the old theme path now live in this theme's assets/testimonies folder.
	if ( ! empty( $content['testimonies']['items'] ) && is_array( $content['testimonies']['items'] ) ) {
		foreach ( $content['testimonies']['items'] as $index => $testimony ) {
			if ( ! is_array( $testimony ) || empty( $testimony['image'] ) || ! is_string( $testimony['image'] ) ) {
				continue;
			}

			if ( preg_match( '#/renata-spanish/assets/img/frontpage/testimonies/([\w.-]+\.webp)$#', $testimony['image'], $match ) ) {
				$content['testimonies']['items'][ $index ]['image'] = get_stylesheet_directory_uri() . '/assets/testimonies/' . $match[1];
			}
		}
	}

	if ( is_array( $legacy_blog ) && isset( $legacy_blog['video_title_translations'] ) && is_array( $legacy_blog['video_title_translations'] ) ) {
		$legacy_translations = carolinaeslava_homepage_sanitize_video_title_translations( $legacy_blog['video_title_translations'] );
		$content['youtube']['video_title_translations'] = array_merge(
			$legacy_translations,
			$content['youtube']['video_title_translations']
		);
	}

	return $content;
}

/**
 * Register the homepage editor field groups on the page using this template.
 *
 * @param WP_Post $post Current page.
 */
function carolinaeslava_add_homepage_field_groups( $post ) {
	if ( ! $post instanceof WP_Post || 'templates/inicio-2027.php' !== get_page_template_slug( $post->ID ) ) {
		return;
	}

	add_meta_box(
		'carolinaeslava-homepage-fields',
		'Contenido de Inicio 2027',
		'carolinaeslava_render_homepage_fields',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_page', 'carolinaeslava_add_homepage_field_groups' );

/**
 * Return the homepage field groups and their labels.
 *
 * @return array
 */
function carolinaeslava_homepage_field_groups() {
	return array(
		'hero'        => 'Portada',
		'biography'   => 'Biografía',
		'services'    => 'Servicios',
		'testimonies' => 'Testimonios',
		'blog'        => 'Blog',
		'youtube'     => 'YouTube',
		'cta'         => 'CTA',
	);
}

/**
 * Render the homepage fields inside tabbed panels.
 *
 * @param WP_Post $post Current page.
 */
function carolinaeslava_render_homepage_fields( $post ) {
	$groups       = carolinaeslava_homepage_field_groups();
	$active_group = key( $groups );
	wp_nonce_field( 'carolinaeslava_save_homepage_fields', 'carolinaeslava_homepage_fields_nonce' );
	?>
	<div class="ce-homepage-editor" data-homepage-tabs>
		<div class="nav-tab-wrapper ce-homepage-tabs__nav" role="tablist" aria-label="Secciones de Inicio 2027">
			<?php foreach ( $groups as $group => $label ) : ?>
				<button
					type="button"
					class="nav-tab<?php echo $active_group === $group ? ' nav-tab-active' : ''; ?>"
					id="ce-homepage-tab-<?php echo esc_attr( $group ); ?>"
					role="tab"
					aria-controls="ce-homepage-panel-<?php echo esc_attr( $group ); ?>"
					aria-selected="<?php echo $active_group === $group ? 'true' : 'false'; ?>"
					tabindex="<?php echo $active_group === $group ? '0' : '-1'; ?>"
					data-homepage-tab="<?php echo esc_attr( $group ); ?>"
				><?php echo esc_html( $label ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $groups as $group => $label ) : ?>
			<div
				class="ce-homepage-tab-panel"
				id="ce-homepage-panel-<?php echo esc_attr( $group ); ?>"
				role="tabpanel"
				aria-labelledby="ce-homepage-tab-<?php echo esc_attr( $group ); ?>"
				tabindex="0"
				data-homepage-panel="<?php echo esc_attr( $group ); ?>"
			>
				<?php carolinaeslava_render_homepage_field_group( $post, $group ); ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Register an editable template selector on the page configured as the front page.
 *
 * @param WP_Post $post Current page.
 */
function carolinaeslava_add_homepage_template_selector( $post ) {
	if ( ! $post instanceof WP_Post || (int) get_option( 'page_on_front' ) !== (int) $post->ID ) {
		return;
	}

	add_meta_box(
		'carolinaeslava-homepage-template',
		'Plantilla de portada',
		'carolinaeslava_render_homepage_template_selector',
		'page',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes_page', 'carolinaeslava_add_homepage_template_selector' );

/**
 * Render the front-page template selector.
 *
 * @param WP_Post $post Current page.
 */
function carolinaeslava_render_homepage_template_selector( $post ) {
	$templates        = wp_get_theme()->get_page_templates( $post );
	$current_template = get_page_template_slug( $post->ID );
	$current_template = '' === $current_template ? 'default' : $current_template;
	?>
	<?php wp_nonce_field( 'carolinaeslava_save_homepage_template', 'carolinaeslava_homepage_template_nonce' ); ?>
	<p><label for="carolinaeslava-homepage-template-select">Selecciona la plantilla que utilizará la portada.</label></p>
	<select id="carolinaeslava-homepage-template-select" name="carolinaeslava_homepage_template" class="widefat">
		<option value="default" <?php selected( 'default', $current_template ); ?>>Plantilla por defecto</option>
		<?php foreach ( $templates as $template_file => $template_name ) : ?>
			<option value="<?php echo esc_attr( $template_file ); ?>" <?php selected( $template_file, $current_template ); ?>><?php echo esc_html( $template_name ); ?></option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Save the selected front-page template.
 *
 * @param int $post_id Saved page ID.
 */
function carolinaeslava_save_homepage_template_selection( $post_id ) {
	if ( ! isset( $_POST['carolinaeslava_homepage_template_nonce'], $_POST['carolinaeslava_homepage_template'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['carolinaeslava_homepage_template_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'carolinaeslava_save_homepage_template' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_page', $post_id ) || (int) get_option( 'page_on_front' ) !== (int) $post_id ) {
		return;
	}

	$template = isset( $_POST['carolinaeslava_homepage_template'] ) && is_string( $_POST['carolinaeslava_homepage_template'] )
		? sanitize_text_field( wp_unslash( $_POST['carolinaeslava_homepage_template'] ) )
		: '';

	if ( 'default' === $template ) {
		update_post_meta( $post_id, '_wp_page_template', 'default' );
		return;
	}

	$templates = wp_get_theme()->get_page_templates( get_post( $post_id ) );
	if ( ! array_key_exists( $template, $templates ) ) {
		wp_die( esc_html__( 'La plantilla seleccionada no está disponible.', 'carolinaeslava' ) );
	}

	update_post_meta( $post_id, '_wp_page_template', $template );
}
add_action( 'save_post_page', 'carolinaeslava_save_homepage_template_selection' );

/**
 * Enqueue assets for the custom homepage metaboxes.
 *
 * @param string $hook Current admin screen hook.
 */
function carolinaeslava_homepage_fields_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen  = get_current_screen();
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	if ( ! $screen || 'page' !== $screen->post_type || ! $post_id || 'templates/inicio-2027.php' !== get_page_template_slug( $post_id ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_editor();
	wp_enqueue_style(
		'carolinaeslava-homepage-fields',
		get_stylesheet_directory_uri() . '/assets/css/admin-homepage-fields.css',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/css/admin-homepage-fields.css' )
	);
	wp_enqueue_script(
		'carolinaeslava-homepage-fields',
		get_stylesheet_directory_uri() . '/assets/js/admin-homepage-fields.js',
		array( 'editor' ),
		filemtime( get_stylesheet_directory() . '/assets/js/admin-homepage-fields.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'carolinaeslava_homepage_fields_admin_assets' );

/**
 * Render one homepage field group.
 *
 * @param WP_Post $post Current page.
 * @param string   $group Field group key.
 */
function carolinaeslava_render_homepage_field_group( $post, $group ) {
	$content = carolinaeslava_get_homepage_content( $post->ID );

	if ( 'hero' === $group ) {
		carolinaeslava_homepage_render_text_variant_repeater(
			'headlines',
			'Variantes del H1',
			'Frase H1',
			'Añadir variante de H1',
			'Se mostrará una sola frase al azar en cada carga de la portada. Para traducirlas, edita las variantes en la página de inicio del idioma correspondiente.',
			$content['hero']['headlines']
		);
		carolinaeslava_homepage_render_text_variant_repeater(
			'subtitles',
			'Variantes del subtítulo',
			'Subtítulo',
			'Añadir variante de subtítulo',
			'Se mostrará un solo subtítulo al azar junto con el H1. Edita las traducciones desde la página de inicio del idioma correspondiente.',
			$content['hero']['subtitles']
		);
		carolinaeslava_homepage_render_text_field( $group, 'primary_label', 'Texto del botón principal', $content['hero']['primary_label'] );
		carolinaeslava_homepage_render_text_field( $group, 'primary_url', 'Enlace del botón principal', $content['hero']['primary_url'], 'url' );
		carolinaeslava_homepage_render_text_field( $group, 'secondary_label', 'Texto del botón secundario', $content['hero']['secondary_label'] );
		carolinaeslava_homepage_render_text_field( $group, 'secondary_url', 'Enlace del botón secundario', $content['hero']['secondary_url'], 'url' );
		carolinaeslava_homepage_render_image_field( $group, 'image_url', 'Imagen de portada', $content['hero']['image_url'] );
		carolinaeslava_homepage_render_text_field( $group, 'image_alt', 'Texto alternativo de la imagen', $content['hero']['image_alt'] );
	} elseif ( 'biography' === $group ) {
		carolinaeslava_homepage_render_text_field( $group, 'title', 'Título', $content['biography']['title'], 'inline_editor', 'Usa Código para aplicar clases; por ejemplo: <span class="wavy">texto</span>.' );
		carolinaeslava_homepage_render_text_field( $group, 'subtitle', 'Descripción', $content['biography']['subtitle'], 'textarea' );
		carolinaeslava_homepage_render_text_field( $group, 'button_label', 'Texto del botón', $content['biography']['button_label'] );
		carolinaeslava_homepage_render_text_field( $group, 'button_url', 'Enlace alternativo', $content['biography']['button_url'], 'url' );
		carolinaeslava_homepage_render_text_field( $group, 'lightbox_title', 'Título de la ventana Biografía', $content['biography']['lightbox_title'] );
		carolinaeslava_homepage_render_text_field( $group, 'lightbox_body', 'Contenido de la ventana Biografía', $content['biography']['lightbox_body'], 'editor', 'Usa las pestañas Visual y Código para dar formato o editar HTML.' );
		carolinaeslava_homepage_render_stats_fields( $content['biography']['stats'] );
	} elseif ( 'services' === $group ) {
		carolinaeslava_homepage_render_text_field( $group, 'title', 'Título de la sección', $content['services']['title'], 'inline_editor', 'Usa Código para aplicar clases; por ejemplo: <span class="wavy">texto</span>.' );
		carolinaeslava_homepage_render_text_field( $group, 'subtitle', 'Subtítulo', $content['services']['subtitle'], 'textarea' );
		carolinaeslava_homepage_render_text_field( $group, 'intro', 'Descripción', $content['services']['intro'], 'textarea' );
		carolinaeslava_homepage_render_text_field( $group, 'button_label', 'Texto de los enlaces', $content['services']['button_label'] );
		carolinaeslava_homepage_render_service_repeater( $content['services']['items'] );
	} elseif ( 'testimonies' === $group ) {
		carolinaeslava_homepage_render_text_field( $group, 'title', 'Título de la sección', $content['testimonies']['title'], 'inline_editor', 'Usa Código para aplicar clases; por ejemplo: <span class="wavy">texto</span>.' );
		carolinaeslava_homepage_render_testimony_repeater( $content['testimonies']['items'] );
	} elseif ( 'blog' === $group ) {
		carolinaeslava_homepage_render_text_field( $group, 'title', 'Título de la sección', $content['blog']['title'], 'inline_editor', 'Usa Código para aplicar clases; por ejemplo: <span class="wavy">texto</span>.' );
		carolinaeslava_homepage_render_text_field( $group, 'subtitle', 'Subtítulo', $content['blog']['subtitle'], 'textarea' );
		carolinaeslava_homepage_render_text_field( $group, 'all_posts_label', 'Texto del enlace a todos los artículos', $content['blog']['all_posts_label'] );
	} elseif ( 'youtube' === $group ) {
		carolinaeslava_homepage_render_text_field(
			'youtube',
			'channel_id',
			'ID o URL del canal de YouTube',
			$content['youtube']['channel_id'],
			'text',
			'El feed RSS requiere un ID que empiece con UC o una URL /channel/UC…; el nombre visible o @handle no bastan.'
		);
		carolinaeslava_homepage_render_video_title_translations(
			$content['youtube']['channel_id'],
			$content['youtube']['video_title_translations']
		);
	} elseif ( 'cta' === $group ) {
		carolinaeslava_homepage_render_text_field( $group, 'eyebrow', 'Texto superior', $content['cta']['eyebrow'] );
		carolinaeslava_homepage_render_text_field( $group, 'title', 'Título', $content['cta']['title'] );
		carolinaeslava_homepage_render_text_field( $group, 'description', 'Descripción', $content['cta']['description'], 'textarea' );
	}
}

/**
 * Render a text, URL, textarea, or rich-text field.
 *
 * @param string $group Field group key.
 * @param string $key   Field key.
 * @param string $label Label.
 * @param string $value Current value.
 * @param string $type  Field type.
 * @param string $help  Optional description.
 */
function carolinaeslava_homepage_render_text_field( $group, $key, $label, $value, $type = 'text', $help = '' ) {
	$id   = 'ce-homepage-' . $group . '-' . $key;
	$name = 'carolinaeslava_homepage[' . $group . '][' . $key . ']';
	?>
	<div class="ce-homepage-field">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<?php if ( in_array( $type, array( 'editor', 'inline_editor' ), true ) ) : ?>
			<?php
			$editor_settings = array(
				'textarea_name' => $name,
				'textarea_rows' => 'editor' === $type ? 12 : 2,
				'media_buttons' => false,
				'quicktags'     => true,
				'wpautop'       => 'inline_editor' !== $type,
			);

			if ( 'inline_editor' === $type ) {
				$editor_settings['tinymce'] = array(
					'forced_root_block' => false,
					'toolbar1'          => 'bold,italic,underline,strikethrough,link,unlink,removeformat',
					'toolbar2'          => '',
				);
				$editor_settings['quicktags'] = array(
					'buttons' => 'strong,em,link,close',
				);
			}

			wp_editor( $value, $id, $editor_settings );
			?>
		<?php elseif ( 'textarea' === $type ) : ?>
			<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
		<?php else : ?>
			<input id="<?php echo esc_attr( $id ); ?>" type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text">
		<?php endif; ?>
		<?php if ( '' !== $help ) : ?>
			<p class="description"><?php echo esc_html( $help ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render local English title overrides for the current YouTube feed.
 *
 * @param string $channel_id Channel ID or URL.
 * @param array $translations Video IDs mapped to English titles.
 */
function carolinaeslava_homepage_render_video_title_translations( $channel_id, $translations ) {
	$videos           = carolinaeslava_get_youtube_videos( $channel_id );
	$rendered_ids     = array();
	$feed_unavailable = is_wp_error( $videos );
	$videos           = $feed_unavailable ? array() : $videos;
	?>
	<fieldset class="ce-homepage-video-title-translations">
		<legend>Títulos de videos en inglés</legend>
		<p class="description">Las traducciones se guardan en esta página por ID de video. El título original seguirá viniendo del canal seleccionado.</p>
		<?php if ( $feed_unavailable ) : ?>
			<p class="description">No se pudo cargar el feed ahora. Las traducciones guardadas se conservan y todavía se pueden editar.</p>
		<?php endif; ?>
		<?php foreach ( $videos as $video ) : ?>
			<?php
			$video_id = isset( $video['id'] ) && is_string( $video['id'] ) ? $video['id'] : '';
			if ( ! preg_match( '/^[A-Za-z0-9_-]{11}$/', $video_id ) ) {
				continue;
			}
			$rendered_ids[ $video_id ] = true;
			?>
			<?php carolinaeslava_homepage_render_video_title_translation_row( $video_id, $video['title'], isset( $translations[ $video_id ] ) ? $translations[ $video_id ] : '' ); ?>
		<?php endforeach; ?>
		<?php foreach ( $translations as $video_id => $translation ) : ?>
			<?php
			$video_id = (string) $video_id;
			if ( isset( $rendered_ids[ $video_id ] ) || ! preg_match( '/^[A-Za-z0-9_-]{11}$/', $video_id ) ) {
				continue;
			}
			?>
			<?php carolinaeslava_homepage_render_video_title_translation_row( $video_id, 'Video no longer in the latest feed', $translation ); ?>
		<?php endforeach; ?>
		<?php if ( empty( $videos ) && empty( $translations ) ) : ?>
			<p class="description">No hay videos disponibles para traducir por ahora.</p>
		<?php endif; ?>
	</fieldset>
	<?php
}

/**
 * Render one locally stored video title translation.
 *
 * @param string $video_id       YouTube video ID.
 * @param string $original_title Original feed title.
 * @param string $translation    Saved English title.
 */
function carolinaeslava_homepage_render_video_title_translation_row( $video_id, $original_title, $translation ) {
	$field_id = 'ce-homepage-video-title-' . $video_id;
	$field_name = 'carolinaeslava_homepage[youtube][video_title_translations][' . $video_id . ']';
	?>
	<div class="ce-homepage-video-title-row">
		<div>
			<strong><?php echo esc_html( $original_title ); ?></strong>
			<p class="description">Video ID: <?php echo esc_html( $video_id ); ?></p>
		</div>
		<div class="ce-homepage-field">
			<label for="<?php echo esc_attr( $field_id ); ?>">Título en inglés</label>
			<input id="<?php echo esc_attr( $field_id ); ?>" type="text" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $translation ); ?>" class="large-text">
		</div>
	</div>
	<?php
}

/**
 * Render an image URL field with the Media Library picker.
 *
 * @param string $group Field group key.
 * @param string $key   Field key.
 * @param string $label Label.
 * @param string $value Current image URL.
 */
function carolinaeslava_homepage_render_image_field( $group, $key, $label, $value ) {
	$id = 'ce-homepage-' . $group . '-' . $key;
	?>
	<div class="ce-homepage-field">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<div class="ce-homepage-image-field">
			<input id="<?php echo esc_attr( $id ); ?>" type="url" name="carolinaeslava_homepage[<?php echo esc_attr( $group ); ?>][<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_url( $value ); ?>" class="regular-text">
			<button type="button" class="button" data-homepage-image-select data-target="<?php echo esc_attr( $id ); ?>">Elegir imagen</button>
		</div>
		<?php if ( '' !== $value ) : ?>
			<img class="ce-homepage-image-preview" src="<?php echo esc_url( $value ); ?>" alt="" loading="lazy">
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render the six fixed statistic faces in the biography cube.
 *
 * @param array $stats Statistic values.
 */
function carolinaeslava_homepage_render_stats_fields( $stats ) {
	?>
	<fieldset class="ce-homepage-stats">
		<legend>Datos del cubo de estadísticas</legend>
		<?php foreach ( $stats as $index => $stat ) : ?>
			<div class="ce-homepage-stat">
				<strong><?php echo esc_html( $stat['title'] ); ?></strong>
				<input type="hidden" name="carolinaeslava_homepage[biography][stats][<?php echo esc_attr( $index ); ?>][class]" value="<?php echo esc_attr( $stat['class'] ); ?>">
				<input type="hidden" name="carolinaeslava_homepage[biography][stats][<?php echo esc_attr( $index ); ?>][face]" value="<?php echo esc_attr( $stat['face'] ); ?>">
				<?php foreach ( array( 'number' => 'Dato destacado', 'title' => 'Título', 'excerpt' => 'Descripción' ) as $key => $label ) : ?>
					<label>
						<span><?php echo esc_html( $label ); ?></span>
						<input type="text" name="carolinaeslava_homepage[biography][stats][<?php echo esc_attr( $index ); ?>][<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $stat[ $key ] ); ?>" class="regular-text">
					</label>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</fieldset>
	<?php
}

/**
 * Render service card and lightbox content repeater.
 *
 * @param array $items Service rows.
 */
function carolinaeslava_homepage_render_service_repeater( $items ) {
	$items = array_values( $items );
	?>
	<fieldset class="ce-homepage-repeater" data-homepage-repeater data-next-index="<?php echo esc_attr( count( $items ) ); ?>">
		<legend>Cursos y talleres</legend>
		<div data-homepage-repeater-items>
			<?php foreach ( $items as $index => $item ) : ?>
				<?php carolinaeslava_homepage_render_service_row( (string) $index, $item ); ?>
			<?php endforeach; ?>
		</div>
		<template data-homepage-repeater-template>
			<?php carolinaeslava_homepage_render_service_row( '__INDEX__', array_fill_keys( array( 'title', 'excerpt', 'url', 'meta', 'body' ), '' ) ); ?>
		</template>
		<button type="button" class="button button-secondary" data-homepage-repeater-add>Añadir curso o taller</button>
	</fieldset>
	<?php
}

/**
 * Render one service repeater row.
 *
 * @param string $index Repeater index.
 * @param array  $item  Service data.
 */
function carolinaeslava_homepage_render_service_row( $index, $item ) {
	$base    = 'carolinaeslava_homepage[services][items][' . $index . ']';
	$body_id = 'ce-homepage-service-' . $index . '-body';
	?>
	<div class="ce-homepage-repeater-row" data-homepage-repeater-row>
		<div class="ce-homepage-repeater-heading">
			<strong>Curso o taller</strong>
			<button type="button" class="button-link-delete" data-homepage-repeater-remove>Eliminar</button>
		</div>
		<div class="ce-homepage-field">
			<label for="ce-homepage-service-<?php echo esc_attr( $index ); ?>-title">Nombre</label>
			<input id="ce-homepage-service-<?php echo esc_attr( $index ); ?>-title" type="text" name="<?php echo esc_attr( $base ); ?>[title]" value="<?php echo esc_attr( $item['title'] ); ?>" class="large-text">
		</div>
		<div class="ce-homepage-field">
			<label for="ce-homepage-service-<?php echo esc_attr( $index ); ?>-excerpt">Descripción de la tarjeta</label>
			<textarea id="ce-homepage-service-<?php echo esc_attr( $index ); ?>-excerpt" name="<?php echo esc_attr( $base ); ?>[excerpt]" rows="2" class="large-text"><?php echo esc_textarea( $item['excerpt'] ); ?></textarea>
		</div>
		<div class="ce-homepage-field">
			<label for="ce-homepage-service-<?php echo esc_attr( $index ); ?>-url">URL original del curso (respaldo)</label>
			<input id="ce-homepage-service-<?php echo esc_attr( $index ); ?>-url" type="url" name="<?php echo esc_attr( $base ); ?>[url]" value="<?php echo esc_url( $item['url'] ); ?>" class="large-text">
		</div>
		<div class="ce-homepage-field">
			<label for="ce-homepage-service-<?php echo esc_attr( $index ); ?>-meta">Modalidad o información breve</label>
			<textarea id="ce-homepage-service-<?php echo esc_attr( $index ); ?>-meta" name="<?php echo esc_attr( $base ); ?>[meta]" rows="2" class="large-text"><?php echo esc_textarea( $item['meta'] ); ?></textarea>
		</div>
		<div class="ce-homepage-field">
			<label for="<?php echo esc_attr( $body_id ); ?>">Contenido de «Saber más»</label>
			<?php if ( '__INDEX__' === $index ) : ?>
				<textarea id="<?php echo esc_attr( $body_id ); ?>" name="<?php echo esc_attr( $base ); ?>[body]" rows="10" class="large-text" data-homepage-rich-editor><?php echo esc_textarea( $item['body'] ); ?></textarea>
			<?php else : ?>
				<?php
				wp_editor(
					$item['body'],
					$body_id,
					array(
						'textarea_name' => $base . '[body]',
						'textarea_rows' => 10,
						'media_buttons' => false,
						'quicktags'     => true,
						'wpautop'       => true,
					)
				);
				?>
			<?php endif; ?>
			<p class="description">Usa las pestañas Visual y Código para dar formato o editar HTML.</p>
		</div>
	</div>
	<?php
}

/**
 * Render testimonials repeater.
 *
 * @param array $items Testimonial rows.
 */
function carolinaeslava_homepage_render_testimony_repeater( $items ) {
	$items = array_values( $items );
	?>
	<fieldset class="ce-homepage-repeater" data-homepage-repeater data-next-index="<?php echo esc_attr( count( $items ) ); ?>">
		<legend>Testimonios</legend>
		<div data-homepage-repeater-items>
			<?php foreach ( $items as $index => $item ) : ?>
				<?php carolinaeslava_homepage_render_testimony_row( (string) $index, $item ); ?>
			<?php endforeach; ?>
		</div>
		<template data-homepage-repeater-template>
			<?php carolinaeslava_homepage_render_testimony_row( '__INDEX__', array_fill_keys( array( 'quote', 'name', 'role', 'image', 'initials' ), '' ) ); ?>
		</template>
		<button type="button" class="button button-secondary" data-homepage-repeater-add>Añadir testimonio</button>
	</fieldset>
	<?php
}

/**
 * Render one testimony repeater row.
 *
 * @param string $index Repeater index.
 * @param array  $item  Testimony data.
 */
function carolinaeslava_homepage_render_testimony_row( $index, $item ) {
	$base = 'carolinaeslava_homepage[testimonies][items][' . $index . ']';
	?>
	<div class="ce-homepage-repeater-row" data-homepage-repeater-row>
		<div class="ce-homepage-repeater-heading">
			<strong>Testimonio</strong>
			<button type="button" class="button-link-delete" data-homepage-repeater-remove>Eliminar</button>
		</div>
		<div class="ce-homepage-field">
			<label for="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-quote">Testimonio</label>
			<textarea id="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-quote" name="<?php echo esc_attr( $base ); ?>[quote]" rows="4" class="large-text"><?php echo esc_textarea( $item['quote'] ); ?></textarea>
		</div>
		<div class="ce-homepage-field">
			<label for="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-name">Nombre</label>
			<input id="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-name" type="text" name="<?php echo esc_attr( $base ); ?>[name]" value="<?php echo esc_attr( $item['name'] ); ?>" class="regular-text">
		</div>
		<div class="ce-homepage-field">
			<label for="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-role">Cargo o empresa</label>
			<input id="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-role" type="text" name="<?php echo esc_attr( $base ); ?>[role]" value="<?php echo esc_attr( $item['role'] ); ?>" class="regular-text">
		</div>
		<?php carolinaeslava_homepage_render_image_field( 'testimonies][items][' . $index, 'image', 'Foto', $item['image'] ); ?>
		<div class="ce-homepage-field">
			<label for="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-initials">Iniciales si no hay foto</label>
			<input id="ce-homepage-testimony-<?php echo esc_attr( $index ); ?>-initials" type="text" name="<?php echo esc_attr( $base ); ?>[initials]" value="<?php echo esc_attr( $item['initials'] ); ?>" class="small-text" maxlength="4">
		</div>
	</div>
	<?php
}

/**
 * Render alternative H1 headlines for the homepage hero.
 *
 * @param array $headlines Headline strings.
 */
function carolinaeslava_homepage_render_text_variant_repeater( $key, $legend, $row_label, $button_label, $description, $variants ) {
	$variants = array_values( $variants );
	?>
	<fieldset class="ce-homepage-repeater" data-homepage-repeater data-next-index="<?php echo esc_attr( count( $variants ) ); ?>">
		<legend><?php echo esc_html( $legend ); ?></legend>
		<p class="description"><?php echo esc_html( $description ); ?></p>
		<div data-homepage-repeater-items>
			<?php foreach ( $variants as $index => $variant ) : ?>
				<?php carolinaeslava_homepage_render_text_variant_row( $key, (string) $index, $variant, $row_label ); ?>
			<?php endforeach; ?>
		</div>
		<template data-homepage-repeater-template>
			<?php carolinaeslava_homepage_render_text_variant_row( $key, '__INDEX__', '', $row_label ); ?>
		</template>
		<button type="button" class="button button-secondary" data-homepage-repeater-add><?php echo esc_html( $button_label ); ?></button>
	</fieldset>
	<?php
}

/**
 * Render one editable hero text variant.
 *
 * @param string $key       Hero field key.
 * @param string $index     Repeater index.
 * @param string $variant   Text variant.
 * @param string $row_label Row label.
 */
function carolinaeslava_homepage_render_text_variant_row( $key, $index, $variant, $row_label ) {
	$field_id   = 'ce-homepage-' . sanitize_key( $key ) . '-' . $index;
	$field_name = 'carolinaeslava_homepage[hero][' . sanitize_key( $key ) . '][' . $index . ']';
	?>
	<div class="ce-homepage-repeater-row" data-homepage-repeater-row>
		<div class="ce-homepage-repeater-heading">
			<strong><?php echo esc_html( $row_label ); ?></strong>
			<button type="button" class="button-link-delete" data-homepage-repeater-remove>Eliminar</button>
		</div>
		<div class="ce-homepage-field">
			<label for="<?php echo esc_attr( $field_id ); ?>">Texto</label>
			<input id="<?php echo esc_attr( $field_id ); ?>" type="text" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $variant ); ?>" class="large-text">
		</div>
	</div>
	<?php
}

/**
 * Save the homepage field groups.
 *
 * @param int $post_id Saved page ID.
 */
function carolinaeslava_save_homepage_field_groups( $post_id ) {
	if ( ! isset( $_POST['carolinaeslava_homepage_fields_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['carolinaeslava_homepage_fields_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'carolinaeslava_save_homepage_fields' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	if ( 'templates/inicio-2027.php' !== get_page_template_slug( $post_id ) || ! isset( $_POST['carolinaeslava_homepage'] ) || ! is_array( $_POST['carolinaeslava_homepage'] ) ) {
		return;
	}

	$input    = wp_unslash( $_POST['carolinaeslava_homepage'] );
	$defaults = carolinaeslava_homepage_default_content();

	foreach ( $defaults as $group => $default_fields ) {
		if ( ! isset( $input[ $group ] ) || ! is_array( $input[ $group ] ) ) {
			continue;
		}

		$raw   = $input[ $group ];
		$saved = array();
		$existing = get_post_meta( $post_id, '_carolinaeslava_homepage_' . $group, true );
		if ( ! is_array( $existing ) ) {
			$existing = array();
		}

		foreach ( $default_fields as $key => $default_value ) {
			if ( 'hero' === $group && in_array( $key, array( 'headlines', 'subtitles' ), true ) ) {
				$variants = isset( $raw[ $key ] ) && is_array( $raw[ $key ] ) ? $raw[ $key ] : array();
				$saved[ $key ] = carolinaeslava_homepage_sanitize_text_variants( $variants );
				continue;
			}

			if ( 'hero' === $group && in_array( $key, array( 'title', 'subtitle' ), true ) && ! isset( $raw[ $key ] ) ) {
				$saved[ $key ] = ! empty( $existing[ $key ] ) && is_string( $existing[ $key ] ) ? $existing[ $key ] : $default_value;
				continue;
			}

			if ( 'youtube' === $group && 'video_title_translations' === $key ) {
				$translations = isset( $raw[ $key ] ) && is_array( $raw[ $key ] ) ? $raw[ $key ] : array();
				$saved[ $key ] = carolinaeslava_homepage_sanitize_video_title_translations( $translations );
				continue;
			}

			if ( 'youtube' === $group && 'channel_id' === $key ) {
				$value = isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) ? $raw[ $key ] : '';
				$saved[ $key ] = carolinaeslava_homepage_sanitize_channel_id( $value );
				continue;
			}

			if ( in_array( $key, array( 'stats', 'items' ), true ) ) {
				if ( ! isset( $raw[ $key ] ) || ! is_array( $raw[ $key ] ) ) {
					$saved[ $key ] = array();
					continue;
				}

				$saved[ $key ] = 'stats' === $key
					? carolinaeslava_homepage_sanitize_stats( $raw[ $key ], $default_value )
					: carolinaeslava_homepage_sanitize_repeater( $group, $raw[ $key ] );
				continue;
			}

			$value = isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) ? $raw[ $key ] : '';
			if ( in_array( $key, array( 'image_url' ), true ) ) {
				$saved[ $key ] = esc_url_raw( $value );
			} elseif ( in_array( $key, array( 'button_url', 'primary_url', 'secondary_url' ), true ) ) {
				$saved[ $key ] = esc_url_raw( $value );
			} elseif ( 'lightbox_body' === $key || ( 'title' === $key && in_array( $group, array( 'hero', 'biography', 'services', 'testimonies', 'blog' ), true ) ) ) {
				$saved[ $key ] = wp_kses_post( $value );
			} elseif ( 'services' === $group && 'intro' === $key ) {
				$saved[ $key ] = sanitize_textarea_field( $value );
			} elseif ( 'cta' === $group && 'description' === $key ) {
				$saved[ $key ] = sanitize_textarea_field( $value );
			} else {
				$saved[ $key ] = sanitize_text_field( $value );
			}
		}

		update_post_meta( $post_id, '_carolinaeslava_homepage_' . $group, $saved );
	}
}
add_action( 'save_post_page', 'carolinaeslava_save_homepage_field_groups' );

/**
 * Sanitize a list of hero text variants.
 *
 * @param array $variants Raw text values.
 * @return array
 */
function carolinaeslava_homepage_sanitize_text_variants( $variants ) {
	$sanitized = array();

	foreach ( $variants as $variant ) {
		if ( ! is_string( $variant ) ) {
			continue;
		}

		$variant = sanitize_text_field( $variant );
		if ( '' !== $variant ) {
			$sanitized[] = $variant;
		}
	}

	return $sanitized;
}

/**
 * Validate and sanitize English video title overrides.
 *
 * @param array $translations Submitted video title overrides.
 * @return array
 */
function carolinaeslava_homepage_sanitize_video_title_translations( $translations ) {
	$sanitized = array();

	foreach ( $translations as $video_id => $title ) {
		$video_id = (string) $video_id;
		if ( ! preg_match( '/^[A-Za-z0-9_-]{11}$/', $video_id ) || ! is_string( $title ) ) {
			continue;
		}

		$title = sanitize_text_field( $title );
		if ( '' !== $title ) {
			$sanitized[ $video_id ] = $title;
		}
	}

	return $sanitized;
}

/**
 * Normalize a YouTube channel ID or /channel/ URL while preserving invalid input for correction.
 *
 * @param string $channel_id Channel ID or URL.
 * @return string
 */
function carolinaeslava_homepage_sanitize_channel_id( $channel_id ) {
	$channel_id = is_string( $channel_id ) ? trim( sanitize_text_field( $channel_id ) ) : '';
	$normalized = carolinaeslava_normalize_youtube_channel_id( $channel_id );

	return '' !== $normalized ? $normalized : $channel_id;
}

/**
 * Sanitize a statistic face.
 *
 * @param array $rows     Submitted statistics.
 * @param array $defaults Default statistics.
 * @return array
 */
function carolinaeslava_homepage_sanitize_stats( $rows, $defaults ) {
	$sanitized = array();
	foreach ( $defaults as $index => $default ) {
		$row = isset( $rows[ $index ] ) && is_array( $rows[ $index ] ) ? $rows[ $index ] : array();
		$sanitized[] = array(
			'class'   => $default['class'],
			'face'    => $default['face'],
			'number'  => isset( $row['number'] ) && is_string( $row['number'] ) ? sanitize_text_field( $row['number'] ) : '',
			'title'   => isset( $row['title'] ) && is_string( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '',
			'excerpt' => isset( $row['excerpt'] ) && is_string( $row['excerpt'] ) ? sanitize_text_field( $row['excerpt'] ) : '',
		);
	}

	return $sanitized;
}

/**
 * Sanitize the services and testimonies repeaters.
 *
 * @param string $group Repeater group name.
 * @param array  $rows  Submitted rows.
 * @return array
 */
function carolinaeslava_homepage_sanitize_repeater( $group, $rows ) {
	$sanitized = array();

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		if ( 'services' === $group ) {
			$item = array(
				'title'   => isset( $row['title'] ) && is_string( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '',
				'excerpt' => isset( $row['excerpt'] ) && is_string( $row['excerpt'] ) ? sanitize_textarea_field( $row['excerpt'] ) : '',
				'url'     => isset( $row['url'] ) && is_string( $row['url'] ) ? esc_url_raw( $row['url'] ) : '',
				'meta'    => isset( $row['meta'] ) && is_string( $row['meta'] ) ? sanitize_textarea_field( $row['meta'] ) : '',
				'body'    => isset( $row['body'] ) && is_string( $row['body'] ) ? wp_kses_post( $row['body'] ) : '',
			);
			if ( '' !== $item['title'] || '' !== $item['excerpt'] || '' !== $item['body'] ) {
				$sanitized[] = $item;
			}
		} elseif ( 'testimonies' === $group ) {
			$item = array(
				'quote'    => isset( $row['quote'] ) && is_string( $row['quote'] ) ? sanitize_textarea_field( $row['quote'] ) : '',
				'name'     => isset( $row['name'] ) && is_string( $row['name'] ) ? sanitize_text_field( $row['name'] ) : '',
				'role'     => isset( $row['role'] ) && is_string( $row['role'] ) ? sanitize_text_field( $row['role'] ) : '',
				'image'    => isset( $row['image'] ) && is_string( $row['image'] ) ? esc_url_raw( $row['image'] ) : '',
				'initials' => isset( $row['initials'] ) && is_string( $row['initials'] ) ? sanitize_text_field( $row['initials'] ) : '',
			);
			if ( '' !== $item['quote'] || '' !== $item['name'] ) {
				$sanitized[] = $item;
			}
		}
	}

	return $sanitized;
}
