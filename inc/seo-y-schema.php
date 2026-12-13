<?php
/**
 * Módulo de SEO Técnico, Meta Etiquetas Sociales y Datos Estructurados (Schema.org JSON-LD)
 * - Compatible con plugins SEO externos (evita duplicados automáticamente).
 * - Canónicas paginadas correctas (cada página apunta a su propia URL).
 * - Respeta el estado de Sede Guayaquil (no afirma dirección ni sala física abierta si está desactivada).
 * - Actualizado a Ghosh Yoga · secuencia 26+2, Facebook en sameAs y autor público sincronizado.
 *
 * @package Tattva_Shala
 * @version 2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function tattva_has_external_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'AIOSEO_VERSION' );
}

function tattva_seo_truncate( $text, $max_chars = 155 ) {
	$clean = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( '' === $clean ) {
		return '';
	}
	if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) ) {
		if ( mb_strlen( $clean, 'UTF-8' ) <= $max_chars ) {
			return $clean;
		}
		$cut = mb_substr( $clean, 0, $max_chars - 1, 'UTF-8' );
		$cut = preg_replace( '/\s+\S*$/u', '', $cut );
		return rtrim( $cut, ' ,.;:-' ) . '…';
	}
	if ( strlen( $clean ) <= $max_chars ) {
		return $clean;
	}
	return rtrim( substr( $clean, 0, $max_chars - 1 ), ' ,.;:-' ) . '…';
}

function tattva_seo_default_image_url() {
	$poster = get_theme_mod( 'tattva_hero_poster_url', '' );
	if ( ! empty( $poster ) ) {
		return tattva_normalize_external_image_url( $poster );
	}
	return get_template_directory_uri() . '/assets/images/hero-shala.jpg';
}

/**
 * Construye el contexto SEO unificado respetando paginación y estado real de Sede Guayaquil.
 */
function tattva_get_seo_context() {
	$site_name    = get_bloginfo( 'name' ) ?: 'Tattva Shala';
	$default_img  = tattva_seo_default_image_url();
	$sede_enabled = function_exists( 'tattva_is_sede_enabled' ) && tattva_is_sede_enabled();

	$home_title = $sede_enabled
		? 'Tattva Shala — Yoga Tradicional y Biomecánica en Guayaquil'
		: 'Tattva Shala — Yoga Tradicional, Biomecánica e Inmersiones';

	$home_desc = $sede_enabled
		? 'Práctica de Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), Pranayama y Vipassana en Guayaquil e inmersiones itinerantes guiadas por David Layana.'
		: 'Práctica de Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), Pranayama, meditación Vipassana e inmersiones itinerantes guiadas por David Layana.';

	$ctx = array(
		'title'       => $home_title,
		'description' => $home_desc,
		'canonical'   => home_url( '/' ),
		'og_type'     => 'website',
		'image'       => $default_img,
		'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
	);

	if ( is_page_template( 'page-redactar.php' ) ) {
		$ctx['title']       = 'Estudio de Redacción — ' . $site_name;
		$ctx['description'] = 'Interfaz privada de publicación editorial de Tattva Shala.';
		$ctx['canonical']   = get_permalink();
		$ctx['robots']      = 'noindex, nofollow';
		return $ctx;
	}

	if ( is_404() ) {
		$ctx['title']       = 'Página no encontrada — ' . $site_name;
		$ctx['description'] = 'La ruta solicitada no existe en Tattva Shala. Explora disciplinas, clases, biblioteca y bitácora.';
		$ctx['canonical']   = home_url( '/' );
		$ctx['robots']      = 'noindex, follow';
		return $ctx;
	}

	if ( is_search() ) {
		$ctx['title']       = sprintf( 'Resultados de búsqueda — %s', $site_name );
		$ctx['description'] = 'Resultados de búsqueda en la Bitácora y contenidos de Tattva Shala.';
		$ctx['canonical']   = home_url( '/' );
		$ctx['robots']      = 'noindex, follow';
		return $ctx;
	}

	if ( is_front_page() ) {
		return $ctx;
	}

	if ( is_page_template( 'page-origen.php' ) ) {
		$hero_raw           = get_theme_mod( 'tattva_origen_hero_url', '' );
		$ctx['title']       = 'Origen y Formación — David Layana | Tattva Shala';
		$ctx['description'] = 'Formación de 200 horas en AATM Yogshala (Rishikesh), práctica cotidiana en India y meditación Vipassana en Dhamma Birāṭa (Nepal). El origen real de Tattva Shala.';
		$ctx['canonical']   = get_permalink();
		$ctx['og_type']     = 'profile';
		$ctx['image']       = ! empty( $hero_raw ) ? tattva_normalize_external_image_url( $hero_raw ) : get_template_directory_uri() . '/assets/images/cronicas-india.jpg';
		return $ctx;
	}

	if ( is_page_template( 'page-clases.php' ) ) {
		$ctx['title']       = 'Clases de Yoga Online: Abiertas y Sala Privada | Tattva Shala';
		$ctx['description'] = 'Practica Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), Pranayama y biomecánica aplicada. Sesiones abiertas en YouTube y secuencias en la Sala Privada.';
		$ctx['canonical']   = get_permalink();
		$ctx['image']       = get_template_directory_uri() . '/assets/images/practica-biomecanica.jpg';
		return $ctx;
	}

	if ( is_singular( 'inmersion_shala' ) ) {
		$post_id            = get_queried_object_id();
		$raw_cover          = get_post_meta( $post_id, '_tattva_imm_cover_url', true );
		$imm_cover          = ! empty( $raw_cover )
			? tattva_normalize_external_image_url( $raw_cover )
			: ( has_post_thumbnail( $post_id ) ? (string) get_the_post_thumbnail_url( $post_id, 'tattva-editorial-wide' ) : $default_img );
		$raw_excerpt        = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : get_post_field( 'post_content', $post_id );
		$ctx['title']       = wp_strip_all_tags( get_the_title( $post_id ) ) . ' — Inmersiones ' . $site_name;
		$ctx['description'] = tattva_seo_truncate( $raw_excerpt, 155 ) ?: $ctx['description'];
		$ctx['canonical']   = get_permalink( $post_id );
		$ctx['image']       = $imm_cover;
		return $ctx;
	}

	if ( is_singular( 'post' ) ) {
		$post_id            = get_queried_object_id();
		$custom_seo_title   = trim( (string) get_post_meta( $post_id, '_tattva_seo_title', true ) );
		$custom_seo_desc    = trim( (string) get_post_meta( $post_id, '_tattva_seo_description', true ) );
		$subtitle           = function_exists( 'tattva_get_post_subtitle' ) ? tattva_get_post_subtitle( $post_id ) : '';
		$raw_excerpt        = '' !== $custom_seo_desc
			? $custom_seo_desc
			: ( '' !== $subtitle ? $subtitle : ( has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : get_post_field( 'post_content', $post_id ) ) );
		$post_cover         = tattva_get_post_cover_url( $post_id, 'tattva-editorial-wide' );
		$cover_alt          = function_exists( 'tattva_get_post_cover_alt' ) ? tattva_get_post_cover_alt( $post_id ) : wp_strip_all_tags( get_the_title( $post_id ) );
		$base_title         = '' !== $custom_seo_title ? $custom_seo_title : wp_strip_all_tags( get_the_title( $post_id ) );
		$ctx['title']       = $base_title . ' — ' . $site_name;
		$ctx['description'] = tattva_seo_truncate( $raw_excerpt, 155 ) ?: $ctx['description'];
		$ctx['canonical']   = get_permalink( $post_id );
		$ctx['og_type']     = 'article';
		$ctx['image']       = $post_cover ?: $default_img;
		$ctx['image_alt']   = $cover_alt;
		return $ctx;
	}

	if ( is_home() ) {
		$paged      = max( 1, (int) get_query_var( 'paged' ) );
		$blog_url   = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' );
		$active_cat = isset( $_GET['categoria'] ) ? sanitize_key( wp_unslash( $_GET['categoria'] ) ) : '';

		$ctx['title']       = ( $paged > 1 ? sprintf( 'Bitácora (Página %d) — ', $paged ) : 'Bitácora Editorial de Yoga y Viajes — ' ) . $site_name;
		$ctx['description'] = 'Ensayos técnicos sobre biomecánica, Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), Pranayama y crónicas de viaje por David Layana.';
		$ctx['canonical']   = $paged > 1 ? get_pagenum_link( $paged ) : $blog_url;
		$ctx['image']       = get_template_directory_uri() . '/assets/images/cronicas-india.jpg';

		if ( in_array( $active_cat, array( 'practica-y-tecnica', 'en-ruta-y-viajes' ), true ) ) {
			$term = get_category_by_slug( $active_cat );
			if ( $term && ! is_wp_error( $term ) ) {
				$ctx['canonical'] = get_category_link( $term->term_id );
				$ctx['robots']    = 'noindex, follow';
			}
		}
		return $ctx;
	}

	if ( is_category() || is_tag() || is_archive() ) {
		$paged     = max( 1, (int) get_query_var( 'paged' ) );
		$term      = get_queried_object();
		$term_name = single_term_title( '', false ) ?: get_the_archive_title();
		$term_desc = term_description();

		$ctx['title']       = wp_strip_all_tags( $term_name ) . ( $paged > 1 ? sprintf( ' (Página %d)', $paged ) : '' ) . ' — Bitácora ' . $site_name;
		$ctx['description'] = tattva_seo_truncate( $term_desc, 155 ) ?: sprintf( 'Archivo editorial de %s en la Bitácora de Tattva Shala: práctica tradicional, técnica y crónicas de campo.', wp_strip_all_tags( $term_name ) );

		if ( $paged > 1 ) {
			$ctx['canonical'] = get_pagenum_link( $paged );
		} elseif ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$ctx['canonical'] = $link;
			}
		}
		return $ctx;
	}

	if ( is_page() ) {
		$post_id            = get_queried_object_id();
		$raw_excerpt        = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : get_post_field( 'post_content', $post_id );
		$ctx['title']       = wp_strip_all_tags( get_the_title( $post_id ) ) . ' — ' . $site_name;
		$ctx['description'] = tattva_seo_truncate( $raw_excerpt, 155 ) ?: $ctx['description'];
		$ctx['canonical']   = get_permalink( $post_id );
		if ( has_post_thumbnail( $post_id ) ) {
			$ctx['image'] = (string) get_the_post_thumbnail_url( $post_id, 'tattva-editorial-wide' );
		}
		return $ctx;
	}

	return $ctx;
}

function tattva_filter_document_title_parts( $title ) {
	if ( tattva_has_external_seo_plugin() ) {
		return $title;
	}

	$sede_enabled = function_exists( 'tattva_is_sede_enabled' ) && tattva_is_sede_enabled();

	if ( is_front_page() ) {
		return array(
			'title' => $sede_enabled
				? 'Tattva Shala — Yoga Tradicional y Biomecánica en Guayaquil'
				: 'Tattva Shala — Yoga Tradicional, Biomecánica e Inmersiones',
		);
	}
	if ( is_page_template( 'page-origen.php' ) ) {
		return array( 'title' => 'Origen y Formación — David Layana | Tattva Shala' );
	}
	if ( is_page_template( 'page-clases.php' ) ) {
		return array( 'title' => 'Clases de Yoga Online: Abiertas y Privadas | Tattva Shala' );
	}
	if ( is_singular( 'post' ) ) {
		$custom_seo_title = trim( (string) get_post_meta( get_queried_object_id(), '_tattva_seo_title', true ) );
		if ( '' !== $custom_seo_title ) {
			$title['title'] = $custom_seo_title;
		}
	}
	return $title;
}
add_filter( 'document_title_parts', 'tattva_filter_document_title_parts', 20 );

function tattva_output_seo_meta_tags() {
	if ( tattva_has_external_seo_plugin() ) {
		return;
	}

	$ctx       = tattva_get_seo_context();
	$site_name = get_bloginfo( 'name' ) ?: 'Tattva Shala';
	$locale    = str_replace( '-', '_', get_bloginfo( 'language' ) ?: 'es_EC' );

	echo "\n<!-- Tattva Shala Technical & Social SEO -->\n";
	echo '<meta name="description" content="' . esc_attr( $ctx['description'] ) . '">' . "\n";
	echo '<meta name="robots" content="' . esc_attr( $ctx['robots'] ) . '">' . "\n";

	if ( ! is_singular() && ! empty( $ctx['canonical'] ) ) {
		echo '<link rel="canonical" href="' . esc_url( $ctx['canonical'] ) . '">' . "\n";
	}

	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $ctx['og_type'] ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $ctx['title'] ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $ctx['description'] ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $ctx['canonical'] ) . '">' . "\n";
	if ( ! empty( $ctx['image'] ) ) {
		$img_alt = ! empty( $ctx['image_alt'] ) ? $ctx['image_alt'] : $ctx['title'];
		echo '<meta property="og:image" content="' . esc_url( $ctx['image'] ) . '">' . "\n";
		echo '<meta property="og:image:alt" content="' . esc_attr( $img_alt ) . '">' . "\n";
	}

	if ( is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( DATE_W3C, $post_id ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( DATE_W3C, $post_id ) ) . '">' . "\n";
		$cats = get_the_category( $post_id );
		if ( ! empty( $cats ) ) {
			echo '<meta property="article:section" content="' . esc_attr( $cats[0]->name ) . '">' . "\n";
		}
		$tags = get_the_tags( $post_id );
		if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
			foreach ( $tags as $tag ) {
				echo '<meta property="article:tag" content="' . esc_attr( $tag->name ) . '">' . "\n";
			}
		}
	}

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $ctx['title'] ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $ctx['description'] ) . '">' . "\n";
	if ( ! empty( $ctx['image'] ) ) {
		$img_alt = ! empty( $ctx['image_alt'] ) ? $ctx['image_alt'] : $ctx['title'];
		echo '<meta name="twitter:image" content="' . esc_url( $ctx['image'] ) . '">' . "\n";
		echo '<meta name="twitter:image:alt" content="' . esc_attr( $img_alt ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'tattva_output_seo_meta_tags', 2 );

/**
 * Excluye del sitemap XML nativo la página privada /redactar/ y cualquier inmersión sin página pública habilitada.
 */
function tattva_exclude_private_content_from_sitemap( $args, $post_type ) {
	if ( 'page' === $post_type ) {
		$private_pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => 'page-redactar.php',
			)
		);
		if ( ! empty( $private_pages ) ) {
			$exclude_ids          = wp_list_pluck( $private_pages, 'ID' );
			$existing_excluded    = isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array();
			$args['post__not_in'] = array_unique( array_merge( $existing_excluded, $exclude_ids ) );
		}
	}

	if ( 'inmersion_shala' === $post_type ) {
		$args['meta_query'] = array(
			array(
				'key'     => '_tattva_imm_enable_single',
				'value'   => '1',
				'compare' => '=',
			),
		);
	}

	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'tattva_exclude_private_content_from_sitemap', 10, 2 );

/**
 * =========================================================================
 * DATOS ESTRUCTURADOS SCHEMA.ORG (JSON-LD @graph)
 * =========================================================================
 */
function tattva_output_json_ld_schema() {
	if ( tattva_has_external_seo_plugin() || is_page_template( 'page-redactar.php' ) || is_404() ) {
		return;
	}

	$home_url    = trailingslashit( home_url( '/' ) );
	$site_name   = get_bloginfo( 'name' ) ?: 'Tattva Shala';
	$default_img = tattva_seo_default_image_url();
	$sede        = function_exists( 'tattva_get_sede_settings' ) ? tattva_get_sede_settings() : array( 'enabled' => false );

	// Perfiles oficiales (Instagram, Facebook, YouTube, LinkedIn — nunca vacíos).
	$same_as = array();
	foreach ( array( 'tattva_social_instagram', 'tattva_social_facebook', 'tattva_social_youtube', 'tattva_social_linkedin' ) as $mod ) {
		$u = tattva_sanitize_external_url( get_theme_mod( $mod, '' ) );
		if ( '' !== $u ) {
			$same_as[] = $u;
		}
	}

	$person_id = $home_url . '#david-layana';
	$org_id    = $home_url . '#organization';
	$site_id   = $home_url . '#website';

	$graph = array();

	// 1. WebSite.
	$graph[] = array(
		'@type'      => 'WebSite',
		'@id'        => $site_id,
		'url'        => $home_url,
		'name'       => $site_name,
		'inLanguage' => 'es',
		'publisher'  => array( '@id' => $org_id ),
	);

	// 2. Organization o LocalBusiness/ExerciseGym (solo LocalBusiness físico si Sede Guayaquil está habilitada).
	if ( ! empty( $sede['enabled'] ) ) {
		$org = array(
			'@type'       => array( 'ExerciseGym', 'LocalBusiness' ),
			'@id'         => $org_id,
			'name'        => ! empty( $sede['public_name'] ) ? $sede['public_name'] : $site_name,
			'url'         => $home_url,
			'description' => 'Estudio dedicado al yoga tradicional (Ashtanga, Hatha, Ghosh Yoga secuencia 26+2), Pranayama, biomecánica aplicada y meditación Vipassana en Guayaquil e inmersiones itinerantes.',
			'image'       => $default_img,
			'founder'     => array( '@id' => $person_id ),
			'address'     => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Guayaquil',
				'addressRegion'   => 'Guayas',
				'addressCountry'  => 'EC',
			),
		);

		if ( ! empty( $sede['address_sector'] ) ) {
			$org['address']['streetAddress'] = $sede['address_sector'];
		}
		if ( ! empty( $sede['postal_code'] ) ) {
			$org['address']['postalCode'] = $sede['postal_code'];
		}
		if ( '' !== $sede['lat'] && '' !== $sede['lng'] ) {
			$org['geo'] = array(
				'@type'     => 'GeoCoordinates',
				'latitude'  => (float) $sede['lat'],
				'longitude' => (float) $sede['lng'],
			);
		}
		if ( ! empty( $sede['maps_url'] ) ) {
			$org['hasMap'] = $sede['maps_url'];
		}
		if ( ! empty( $sede['phone'] ) ) {
			$org['telephone'] = $sede['phone'];
		}
		if ( ! empty( $sede['email'] ) ) {
			$org['email'] = $sede['email'];
		}
		if ( ! empty( $sede['hours_schema'] ) ) {
			$org['openingHours'] = array_values( array_filter( array_map( 'trim', explode( ',', $sede['hours_schema'] ) ) ) );
		}
	} else {
		$org = array(
			'@type'       => 'Organization',
			'@id'         => $org_id,
			'name'        => $site_name,
			'url'         => $home_url,
			'description' => 'Proyecto de yoga tradicional (Ashtanga, Hatha, Ghosh Yoga secuencia 26+2), Pranayama, biomecánica aplicada, meditación Vipassana e inmersiones itinerantes guiado por David Layana.',
			'image'       => $default_img,
			'founder'     => array( '@id' => $person_id ),
		);
		$contact_email = get_theme_mod( 'tattva_contact_email', '' );
		if ( ! empty( $contact_email ) ) {
			$org['email'] = $contact_email;
		}
	}

	if ( ! empty( $same_as ) ) {
		$org['sameAs'] = $same_as;
	}
	$graph[] = $org;

	// 3. Person (David Layana).
	$person = array(
		'@type'         => 'Person',
		'@id'           => $person_id,
		'name'          => 'David Layana',
		'url'           => tattva_get_origen_url(),
		'jobTitle'      => 'Instructor de Yoga Tradicional y Meditación',
		'worksFor'      => array( '@id' => $org_id ),
		'knowsAbout'    => array( 'Ashtanga Vinyasa Yoga', 'Hatha Yoga', 'Ghosh Yoga secuencia 26+2', 'Pranayama', 'Meditación Vipassana', 'Biomecánica aplicada al yoga' ),
		'hasCredential' => array(
			'@type'              => 'EducationalOccupationalCredential',
			'name'               => '200-Hour Yoga Teacher Training (RYS 200)',
			'credentialCategory' => 'Certification',
			'recognizedBy'       => array(
				'@type' => 'Organization',
				'name'  => 'AATM Yogshala · Rishikesh, India (Yoga Alliance RYS 200)',
			),
		),
	);
	if ( ! empty( $same_as ) ) {
		$person['sameAs'] = $same_as;
	}
	$graph[] = $person;

	// 4. Portada: Eventos de Inmersiones Activas reales + FAQPage solo si está publicado.
	if ( is_front_page() ) {
		if ( function_exists( 'tattva_get_inmersiones_split' ) ) {
			$split = tattva_get_inmersiones_split();
			foreach ( $split['activas'] as $imm ) {
				if ( empty( $imm['start_date'] ) ) {
					continue;
				}
				$offer_url = ! empty( $imm['permalink'] ) ? $imm['permalink'] : ( $home_url . '#en-ruta' );
				$graph[]   = array(
					'@type'               => 'Event',
					'name'                => $imm['title'],
					'description'         => $imm['excerpt'] ?: $imm['title'],
					'startDate'           => $imm['start_date'],
					'endDate'             => $imm['end_date'] ?: $imm['start_date'],
					'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
					'eventStatus'         => 'https://schema.org/EventScheduled',
					'image'               => array( $imm['cover_url'] ),
					'location'            => array(
						'@type' => 'Place',
						'name'  => $imm['location'],
					),
					'organizer'           => array( '@id' => $org_id ),
					'performer'           => array( '@id' => $person_id ),
					'offers'              => array(
						'@type'        => 'Offer',
						'url'          => $offer_url,
						'availability' => $imm['is_full'] ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
					),
				);
			}
		}

		if ( function_exists( 'tattva_get_confianza_settings' ) ) {
			$conf = tattva_get_confianza_settings();
			if ( ! empty( $conf['faq_enabled'] ) && ! empty( $conf['faqs'] ) ) {
				$faq_entities = array();
				foreach ( $conf['faqs'] as $faq ) {
					if ( ! empty( $faq['q'] ) && ! empty( $faq['a'] ) ) {
						$faq_entities[] = array(
							'@type'          => 'Question',
							'name'           => $faq['q'],
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $faq['a'],
							),
						);
					}
				}
				if ( ! empty( $faq_entities ) ) {
					$graph[] = array(
						'@type'      => 'FAQPage',
						'mainEntity' => $faq_entities,
					);
				}
			}
		}
	}

	// 5. Página individual de Inmersión (Event + BreadcrumbList).
	if ( is_singular( 'inmersion_shala' ) ) {
		$post_id = get_queried_object_id();
		$start   = get_post_meta( $post_id, '_tattva_imm_start_date', true );
		$end     = get_post_meta( $post_id, '_tattva_imm_end_date', true ) ?: $start;
		$loc     = get_post_meta( $post_id, '_tattva_imm_location', true );
		$total   = max( 1, (int) ( get_post_meta( $post_id, '_tattva_imm_spots_total', true ) ?: 14 ) );
		$booked  = max( 0, (int) get_post_meta( $post_id, '_tattva_imm_spots_booked', true ) );
		$raw_cov = get_post_meta( $post_id, '_tattva_imm_cover_url', true );
		$cover   = ! empty( $raw_cov )
			? tattva_normalize_external_image_url( $raw_cov )
			: ( has_post_thumbnail( $post_id ) ? (string) get_the_post_thumbnail_url( $post_id, 'tattva-editorial-wide' ) : $default_img );

		if ( ! empty( $start ) && ! empty( $loc ) ) {
			$graph[] = array(
				'@type'               => 'Event',
				'name'                => wp_strip_all_tags( get_the_title( $post_id ) ),
				'description'         => tattva_seo_truncate( has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : get_post_field( 'post_content', $post_id ), 160 ),
				'startDate'           => $start,
				'endDate'             => $end,
				'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
				'eventStatus'         => 'https://schema.org/EventScheduled',
				'image'               => array( $cover ),
				'location'            => array(
					'@type' => 'Place',
					'name'  => $loc,
				),
				'organizer'           => array( '@id' => $org_id ),
				'performer'           => array( '@id' => $person_id ),
				'offers'              => array(
					'@type'        => 'Offer',
					'url'          => get_permalink( $post_id ),
					'availability' => ( $booked >= $total ) ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
				),
			);
		}

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $home_url ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Inmersiones', 'item' => $home_url . '#en-ruta' ),
				array( '@type' => 'ListItem', 'position' => 3, 'name' => wp_strip_all_tags( get_the_title( $post_id ) ), 'item' => get_permalink( $post_id ) ),
			),
		);
	}

	// 6. Artículo individual de la Bitácora (BlogPosting + BreadcrumbList).
	if ( is_singular( 'post' ) ) {
		$post_id          = get_queried_object_id();
		$cover_url        = tattva_get_post_cover_url( $post_id, 'tattva-editorial-wide' ) ?: $default_img;
		$cats             = get_the_category( $post_id );
		$primary_cat      = ! empty( $cats ) ? $cats[0] : null;
		$raw_content      = get_post_field( 'post_content', $post_id );
		$word_count       = function_exists( 'tattva_count_words_unicode' ) ? tattva_count_words_unicode( $raw_content ) : str_word_count( wp_strip_all_tags( $raw_content ) );
		$custom_seo_desc  = trim( (string) get_post_meta( $post_id, '_tattva_seo_description', true ) );
		$subtitle         = function_exists( 'tattva_get_post_subtitle' ) ? tattva_get_post_subtitle( $post_id ) : '';
		$excerpt          = '' !== $custom_seo_desc ? $custom_seo_desc : ( '' !== $subtitle ? $subtitle : ( has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : $raw_content ) );
		$location         = trim( (string) get_post_meta( $post_id, '_tattva_post_location', true ) );
		$custom_keywords  = trim( (string) get_post_meta( $post_id, '_tattva_seo_keywords', true ) );
		$author_name      = function_exists( 'tattva_get_public_author_name' ) ? tattva_get_public_author_name( $post_id ) : 'David Layana';

		$keyword_list = array();
		if ( '' !== $custom_keywords ) {
			foreach ( explode( ',', $custom_keywords ) as $kw ) {
				$kw = trim( $kw );
				if ( '' !== $kw ) {
					$keyword_list[] = $kw;
				}
			}
		}
		$post_tags = get_the_tags( $post_id );
		if ( ! empty( $post_tags ) && ! is_wp_error( $post_tags ) ) {
			foreach ( $post_tags as $tag ) {
				$keyword_list[] = $tag->name;
			}
		}
		$keyword_list = array_values( array_unique( $keyword_list ) );

		$author_node = ( 'David Layana' === $author_name )
			? array( '@id' => $person_id )
			: array( '@type' => 'Person', 'name' => $author_name );

		$article = array(
			'@type'            => 'BlogPosting',
			'@id'              => get_permalink( $post_id ) . '#article',
			'headline'         => wp_strip_all_tags( get_the_title( $post_id ) ),
			'description'      => tattva_seo_truncate( $excerpt, 160 ),
			'image'            => array( $cover_url ),
			'datePublished'    => get_the_date( DATE_W3C, $post_id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
			'wordCount'        => $word_count,
			'inLanguage'       => 'es',
			'author'           => $author_node,
			'publisher'        => array( '@id' => $org_id ),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => get_permalink( $post_id ),
			),
		);
		if ( $primary_cat ) {
			$article['articleSection'] = $primary_cat->name;
		}
		if ( ! empty( $keyword_list ) ) {
			$article['keywords'] = implode( ', ', $keyword_list );
		}
		if ( '' !== $location ) {
			$article['contentLocation'] = array(
				'@type' => 'Place',
				'name'  => $location,
			);
		}
		$graph[] = $article;

		$crumbs = array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $home_url ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Bitácora', 'item' => get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' ) ),
		);
		$pos = 3;
		if ( $primary_cat ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => $pos++,
				'name'     => $primary_cat->name,
				'item'     => get_category_link( $primary_cat->term_id ),
			);
		}
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => wp_strip_all_tags( get_the_title( $post_id ) ),
			'item'     => get_permalink( $post_id ),
		);
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $crumbs,
		);
	}

	// 7. Página Origen (ProfilePage + BreadcrumbList).
	if ( is_page_template( 'page-origen.php' ) ) {
		$graph[] = array(
			'@type'      => 'ProfilePage',
			'@id'        => get_permalink() . '#profilepage',
			'url'        => get_permalink(),
			'name'       => 'Origen y Formación — David Layana | Tattva Shala',
			'mainEntity' => array( '@id' => $person_id ),
			'inLanguage' => 'es',
		);
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $home_url ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Origen · Acerca de mí', 'item' => get_permalink() ),
			),
		);
	}

	// 8. Página Clases (Solo videos PÚBLICOS en VideoObject).
	if ( is_page_template( 'page-clases.php' ) ) {
		$pub_query = new WP_Query(
			array(
				'post_type'      => 'clase_shala',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'meta_query'     => array(
					'relation' => 'OR',
					array( 'key' => '_tattva_class_access', 'value' => 'publica', 'compare' => '=' ),
					array( 'key' => '_tattva_class_access', 'compare' => 'NOT EXISTS' ),
				),
			)
		);

		$videos = array();
		if ( $pub_query->have_posts() ) {
			while ( $pub_query->have_posts() ) {
				$pub_query->the_post();
				$v_url = get_post_meta( get_the_ID(), '_tattva_class_video_url', true );
				if ( preg_match( '#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})#', (string) $v_url, $m ) ) {
					$yt_id    = $m[1];
					$videos[] = array(
						'@type'        => 'VideoObject',
						'name'         => wp_strip_all_tags( get_the_title() ),
						'description'  => tattva_seo_truncate( has_excerpt() ? get_the_excerpt() : get_the_title(), 160 ),
						'thumbnailUrl' => 'https://i.ytimg.com/vi/' . rawurlencode( $yt_id ) . '/hqdefault.jpg',
						'uploadDate'   => get_the_date( DATE_W3C ),
						'embedUrl'     => 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $yt_id ),
						'inLanguage'   => 'es',
						'publisher'    => array( '@id' => $org_id ),
					);
				}
			}
			wp_reset_postdata();
		}

		$collection = array(
			'@type'      => 'CollectionPage',
			'@id'        => get_permalink() . '#collection',
			'url'        => get_permalink(),
			'name'       => 'Clases de Yoga Online — Tattva Shala',
			'inLanguage' => 'es',
		);
		if ( ! empty( $videos ) ) {
			$collection['hasPart'] = $videos;
		}
		$graph[] = $collection;

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $home_url ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Clases', 'item' => get_permalink() ),
			),
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'tattva_output_json_ld_schema', 3 );

/**
 * Helper visual reutilizable para Migas de Pan (Breadcrumbs) editoriales.
 */
function tattva_render_breadcrumbs( $items ) {
	if ( empty( $items ) ) {
		return;
	}
	echo '<nav aria-label="' . esc_attr__( 'Ruta de navegación', 'tattva-shala' ) . '" class="text-xs text-[#526670]">';
	echo '<ol class="flex flex-wrap items-center gap-2">';
	$total = count( $items );
	foreach ( $items as $idx => $item ) {
		$is_last = ( $idx === $total - 1 );
		echo '<li class="inline-flex items-center gap-2">';
		if ( ! $is_last && ! empty( $item['url'] ) ) {
			echo '<a href="' . esc_url( $item['url'] ) . '" class="hover:text-[#1C2226] transition-colors">' . esc_html( $item['label'] ) . '</a>';
			echo '<span aria-hidden="true" class="text-[#1C2226]/30">/</span>';
		} else {
			echo '<span aria-current="page" class="text-[#1C2226]">' . esc_html( $item['label'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol>';
	echo '</nav>';
}