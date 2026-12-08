<?php
/**
 * Tattva Shala Theme Functions and Definitions
 * Incluye: Cache-busting con filemtime(), SRI para scripts externos, Customizer,
 * CPT libro_fuente con Meta Boxes nativos, soporte de fotografías HD y PDFs externos,
 * helper de imágenes optimizadas (<picture> WebP + JPG), y Estudio de Redacción Privado.
 *
 * @package Tattva_Shala
 * @version 2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TATTVA_VERSION', '2.6.0' );

/**
 * 1. Configuración base del tema y soportes de WordPress.
 */
function tattva_shala_setup() {
	load_theme_textdomain( 'tattva-shala', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_image_size( 'tattva-hero', 1920, 1080, true );
	add_image_size( 'tattva-editorial-wide', 1600, 960, true );
	add_image_size( 'tattva-editorial-card', 960, 720, true );

	register_nav_menus(
		array(
			'primary' => __( 'Navegación Principal (Cabecera y Móvil)', 'tattva-shala' ),
			'footer'  => __( 'Enlaces de Pie de Página', 'tattva-shala' ),
		)
	);
}
add_action( 'after_setup_theme', 'tattva_shala_setup' );

/**
 * Helper de Cache-Busting dinámico basado en filemtime().
 *
 * @param string $relative_path Ruta relativa desde la raíz del tema.
 * @return string
 */
function tattva_asset_version( $relative_path ) {
	$full_path = get_template_directory() . '/' . ltrim( $relative_path, '/' );
	if ( file_exists( $full_path ) ) {
		return (string) filemtime( $full_path );
	}
	return TATTVA_VERSION;
}

/**
 * 2. Enqueue de Google Fonts, main.css compilado con cache-busting dinámico y GSAP con SRI.
 */
function tattva_shala_scripts() {
	wp_enqueue_style(
		'tattva-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Italiana&family=Noto+Serif+Devanagari:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap',
		array(),
		null
	);

	$main_css_rel  = 'assets/css/main.css';
	$main_css_path = get_template_directory() . '/' . $main_css_rel;

	if ( file_exists( $main_css_path ) ) {
		wp_enqueue_style(
			'tattva-main',
			get_template_directory_uri() . '/' . $main_css_rel,
			array( 'tattva-google-fonts' ),
			tattva_asset_version( $main_css_rel )
		);
	} else {
		wp_enqueue_style(
			'tattva-theme-fallback',
			get_template_directory_uri() . '/assets/css/tattva-theme.css',
			array( 'tattva-google-fonts' ),
			tattva_asset_version( 'assets/css/tattva-theme.css' )
		);
	}

	wp_enqueue_script(
		'gsap-core',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
		array(),
		'3.12.5',
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'gsap-scrolltrigger',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
		array( 'gsap-core' ),
		'3.12.5',
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'gsap-draggable',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Draggable.min.js',
		array( 'gsap-core' ),
		'3.12.5',
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'tattva-shala-js',
		get_template_directory_uri() . '/assets/js/tattva-shala.js',
		array( 'gsap-core', 'gsap-scrolltrigger', 'gsap-draggable' ),
		tattva_asset_version( 'assets/js/tattva-shala.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'tattva_shala_scripts' );

/**
 * Añade integridad subrecurso (SRI SHA-384) y crossorigin="anonymous" a los scripts externos de GSAP.
 */
function tattva_add_script_sri_attributes( $tag, $handle ) {
	$sri_hashes = array(
		'gsap-core'          => 'sha384-g4NTh/Iv5PPU4xPyhEWqPcwtNXOvdaDI8LLnyYfyNZOjKJeYQyjzQ9X5275eBjpt',
		'gsap-scrolltrigger' => 'sha384-Z3REaz79l2IaAZqJsSABtTbhjgOUYyV3p90XNnAPCSHg3EMTz1fouunq9WZRtj3d',
		'gsap-draggable'     => 'sha384-ioeiiA4Qj8TNkk15vf+DfcM4fQbw3fUabf9VWRr56yQZ2fjAWiHPV6oWH2Jo0bXE',
	);

	if ( isset( $sri_hashes[ $handle ] ) && false === strpos( $tag, 'integrity=' ) ) {
		$attrs = sprintf( ' integrity="%s" crossorigin="anonymous"', esc_attr( $sri_hashes[ $handle ] ) );
		$tag   = str_replace( ' src=', $attrs . ' src=', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'tattva_add_script_sri_attributes', 10, 2 );

/**
 * 3. Preconnect a Google Fonts y limpieza de cabecera para rendimiento/SEO.
 */
function tattva_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => true );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'tattva_resource_hints', 10, 2 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

/**
 * 4. Customizer: Pantalla de Entrada, Hero Video, WhatsApp real, Redes Sociales y Medios Externos.
 */
function tattva_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'tattva_shala_settings',
		array(
			'title'       => __( 'Tattva Shala — Entrada, Hero y Contacto', 'tattva-shala' ),
			'priority'    => 30,
			'description' => __( 'Configura la pantalla de entrada, el video del Hero y el número real de WhatsApp. También puedes gestionar sede, horarios, tarifas y políticas desde WP Admin → Tattva Shala.', 'tattva-shala' ),
		)
	);

	$wp_customize->add_setting(
		'tattva_enable_preloader',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'tattva_enable_preloader',
		array(
			'label'       => __( 'Mostrar pantalla de entrada sánscrita al iniciar nueva sesión', 'tattva-shala' ),
			'description' => __( 'Permite acceso inmediato al pulsar «Entrar» sin espera fija. Solo se muestra una vez por sesión.', 'tattva-shala' ),
			'section'     => 'tattva_shala_settings',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'tattva_entry_button_label',
		array(
			'default'           => 'Entrar',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'tattva_entry_button_label',
		array(
			'label'   => __( 'Texto del botón de la pantalla de entrada', 'tattva-shala' ),
			'section' => 'tattva_shala_settings',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'tattva_hero_video_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'tattva_sanitize_external_url',
		)
	);
	$wp_customize->add_control(
		'tattva_hero_video_url',
		array(
			'label'       => __( 'URL del Video MP4 para el Hero Cinemagráfico', 'tattva-shala' ),
			'description' => __( 'Acepta enlaces externos directos (CDN / jsDelivr / Vimeo directo) o Medios.', 'tattva-shala' ),
			'section'     => 'tattva_shala_settings',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'tattva_hero_poster_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'tattva_hero_poster_url',
			array(
				'label'   => __( 'Imagen de Fondo / Poster del Hero', 'tattva-shala' ),
				'section' => 'tattva_shala_settings',
			)
		)
	);

	$wp_customize->add_setting(
		'tattva_whatsapp_number',
		array(
			'default'           => '',
			'sanitize_callback' => 'tattva_sanitize_phone',
		)
	);
	$wp_customize->add_control(
		'tattva_whatsapp_number',
		array(
			'label'       => __( 'WhatsApp oficial (código país + número)', 'tattva-shala' ),
			'description' => __( 'Solo dígitos, sin + ni espacios. Si está vacío no se imprimen enlaces ficticios.', 'tattva-shala' ),
			'section'     => 'tattva_shala_settings',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'tattva_contact_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'tattva_contact_email',
		array(
			'label'   => __( 'Correo público de contacto (opcional)', 'tattva-shala' ),
			'section' => 'tattva_shala_settings',
			'type'    => 'email',
		)
	);

	// Sección Customizer: Página Origen (Certificado 200h + Crónica Visual Externa).
	$wp_customize->add_section(
		'tattva_origen_settings',
		array(
			'title'       => __( 'Tattva Shala — Origen, Certificado y Crónica', 'tattva-shala' ),
			'priority'    => 35,
			'description' => __( 'Configura URLs externas (Google Drive, YouTube oculto, Vimeo o jsDelivr) para la página Acerca de mí / Origen sin ocupar almacenamiento en Hostinger.', 'tattva-shala' ),
		)
	);

	$origen_fields = array(
		'tattva_origen_hero_url' => array(
			'label' => __( 'Fotografía de apertura (URL externa HD)', 'tattva-shala' ),
			'desc'  => __( 'Opcional. Acepta enlace compartido de Google Drive o jsDelivr/CDN.', 'tattva-shala' ),
			'type'  => 'url',
		),
		'tattva_cert_image_url' => array(
			'label' => __( 'Certificado 200h AATM Yogshala — Imagen HD (URL externa)', 'tattva-shala' ),
			'desc'  => __( 'Vista nítida del diploma en el marco de archivo (Google Drive / jsDelivr / CDN).', 'tattva-shala' ),
			'type'  => 'url',
		),
		'tattva_cert_doc_url' => array(
			'label' => __( 'Certificado 200h — Enlace al documento original (PDF o HD)', 'tattva-shala' ),
			'desc'  => __( 'Se abre en nueva pestaña desde el botón «Abrir certificado original».', 'tattva-shala' ),
			'type'  => 'url',
		),
		'tattva_cert_cohort' => array(
			'label'   => __( 'Registro / Cohorte del Certificado', 'tattva-shala' ),
			'desc'    => __( 'Ejemplo: 200-Hour YTTC · Yoga Alliance RYS 200 · Swargashram, Rishikesh', 'tattva-shala' ),
			'type'    => 'text',
			'default' => '200-Hour YTTC · Yoga Alliance RYS 200 · Swargashram, Rishikesh',
		),
		'tattva_field_1_media_url' => array(
			'label' => __( 'Crónica 01 (Graduación Rishikesh) — Foto HD o Video', 'tattva-shala' ),
			'desc'  => __( 'Admite fotografía externa HD o video ligero (YouTube oculto, Vimeo o MP4 externo).', 'tattva-shala' ),
			'type'  => 'url',
		),
		'tattva_field_1_caption' => array(
			'label'   => __( 'Pie editorial — Graduación Rishikesh', 'tattva-shala' ),
			'desc'    => '',
			'type'    => 'text',
			'default' => 'Fig. 2 — Cierre de las 200 horas de formación en AATM Yogshala, Swargashram, Rishikesh.',
		),
		'tattva_field_2_media_url' => array(
			'label' => __( 'Crónica 02 (Festival Holi) — Foto HD o Video', 'tattva-shala' ),
			'desc'  => __( 'Admite fotografía externa HD o video embebido responsivo.', 'tattva-shala' ),
			'type'  => 'url',
		),
		'tattva_field_2_caption' => array(
			'label'   => __( 'Pie editorial — Festival Holi', 'tattva-shala' ),
			'desc'    => '',
			'type'    => 'text',
			'default' => 'Fig. 3 — Celebración tradicional de Holi en el norte de la India: la calle como espacio compartido.',
		),
		'tattva_field_3_media_url' => array(
			'label' => __( 'Crónica 03 (Hampi) — Foto HD o Video', 'tattva-shala' ),
			'desc'  => __( 'Admite fotografía externa HD o video embebido responsivo.', 'tattva-shala' ),
			'type'  => 'url',
		),
		'tattva_field_3_caption' => array(
			'label'   => __( 'Pie editorial — Práctica en Hampi', 'tattva-shala' ),
			'desc'    => '',
			'type'    => 'text',
			'default' => 'Fig. 4 — Práctica al amanecer entre los bloques de granito y ruinas de Hampi, Karnataka.',
		),
	);

	foreach ( $origen_fields as $setting_id => $cfg ) {
		$is_url = 'url' === $cfg['type'];
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => isset( $cfg['default'] ) ? $cfg['default'] : '',
				'sanitize_callback' => $is_url ? 'tattva_sanitize_external_url' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'       => $cfg['label'],
				'description' => $cfg['desc'],
				'section'     => 'tattva_origen_settings',
				'type'        => $cfg['type'],
			)
		);
	}

	// Sección Customizer: Redes Sociales (Instagram, Facebook, YouTube, LinkedIn) y Membresía WooCommerce.
	$wp_customize->add_section(
		'tattva_social_commerce_settings',
		array(
			'title'       => __( 'Tattva Shala — Redes Sociales y Membresía', 'tattva-shala' ),
			'priority'    => 38,
			'description' => __( 'Solo se muestran en el pie de página las redes que tengan una URL configurada. Si Facebook está vacío, no aparecerá.', 'tattva-shala' ),
		)
	);

	$social_fields = array(
		'tattva_social_instagram' => __( 'Instagram (URL completa)', 'tattva-shala' ),
		'tattva_social_facebook'  => __( 'Facebook (URL completa)', 'tattva-shala' ),
		'tattva_social_youtube'   => __( 'YouTube (URL del canal)', 'tattva-shala' ),
		'tattva_social_linkedin'  => __( 'LinkedIn (URL completa)', 'tattva-shala' ),
	);

	foreach ( $social_fields as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'tattva_sanitize_external_url',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'tattva_social_commerce_settings',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_setting(
		'tattva_wc_membership_product_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'tattva_wc_membership_product_id',
		array(
			'label'       => __( 'ID de Producto WooCommerce para Membresía (Sala Privada de Clases)', 'tattva-shala' ),
			'description' => __( 'Opcional. Al completarse el pedido el alumno obtiene acceso; si se cancela o reembolsa, se revoca automáticamente.', 'tattva-shala' ),
			'section'     => 'tattva_social_commerce_settings',
			'type'        => 'number',
		)
	);

	// Sección Customizer: Fotografías HD Externas para el Carrusel de Los Cinco Pilares.
	$wp_customize->add_section(
		'tattva_pillars_settings',
		array(
			'title'       => __( 'Tattva Shala — Imágenes de los 5 Pilares', 'tattva-shala' ),
			'priority'    => 36,
			'description' => __( 'Asigna una fotografía HD externa (Google Drive público, GitHub + jsDelivr o CDN) a cada pilar del carrusel sin ocupar espacio en Hostinger.', 'tattva-shala' ),
		)
	);

	$pillar_labels = array(
		1 => __( 'Pilar 01 · Abhyāsa (URL externa HD)', 'tattva-shala' ),
		2 => __( 'Pilar 02 · Prāṇāyāma (URL externa HD)', 'tattva-shala' ),
		3 => __( 'Pilar 03 · Viveka (URL externa HD)', 'tattva-shala' ),
		4 => __( 'Pilar 04 · Sthira & Sukha (URL externa HD)', 'tattva-shala' ),
		5 => __( 'Pilar 05 · Yātrā (URL externa HD)', 'tattva-shala' ),
	);

	foreach ( $pillar_labels as $p_num => $p_label ) {
		$setting_id = 'tattva_pillar_' . $p_num . '_image_url';
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'tattva_sanitize_external_url',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'       => $p_label,
				'description' => __( 'Admite enlace compartido de Google Drive (se convierte automáticamente a HD), GitHub blob o URL directa.', 'tattva-shala' ),
				'section'     => 'tattva_pillars_settings',
				'type'        => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'tattva_customize_register' );

/**
 * Purga caché al guardar cambios en el Personalizador.
 */
function tattva_purge_cache_on_customizer_save() {
	if ( function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'customizer saved' );
	}
}
add_action( 'customize_save_after', 'tattva_purge_cache_on_customizer_save' );

/**
 * 5. Registro de categorías base para la Bitácora Editorial al activar el tema.
 */
function tattva_register_default_journal_categories() {
	if ( ! term_exists( 'practica-y-tecnica', 'category' ) ) {
		wp_insert_term(
			'Práctica & Técnica',
			'category',
			array(
				'slug'        => 'practica-y-tecnica',
				'description' => 'Ensayos sobre biomecánica, Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), Pranayama y Vipassana.',
			)
		);
	}
	if ( ! term_exists( 'en-ruta-y-viajes', 'category' ) ) {
		wp_insert_term(
			'En Ruta & Crónicas de Viaje',
			'category',
			array(
				'slug'        => 'en-ruta-y-viajes',
				'description' => 'Diarios de campo e inmersiones en India, Andes y costa del Pacífico.',
			)
		);
	}
}
add_action( 'after_switch_theme', 'tattva_register_default_journal_categories' );

/**
 * =========================================================================
 * 6. CUSTOM POST TYPE: libro_fuente (Estante Dinámico sin Plugins)
 * =========================================================================
 */
function tattva_register_libro_fuente_cpt() {
	$labels = array(
		'name'               => __( 'Biblioteca Shala', 'tattva-shala' ),
		'singular_name'      => __( 'Libro / Fuente', 'tattva-shala' ),
		'menu_name'          => __( 'Biblioteca Shala', 'tattva-shala' ),
		'add_new'            => __( 'Añadir Libro', 'tattva-shala' ),
		'add_new_item'       => __( 'Añadir nuevo libro al estante', 'tattva-shala' ),
		'edit_item'          => __( 'Editar libro', 'tattva-shala' ),
		'new_item'           => __( 'Nuevo libro', 'tattva-shala' ),
		'view_item'          => __( 'Ver libro', 'tattva-shala' ),
		'search_items'       => __( 'Buscar en biblioteca', 'tattva-shala' ),
		'not_found'          => __( 'No hay libros cargados aún.', 'tattva-shala' ),
		'not_found_in_trash' => __( 'No hay libros en la papelera.', 'tattva-shala' ),
	);

	register_post_type(
		'libro_fuente',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 6,
			'menu_icon'           => 'dashicons-book-alt',
			'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'tattva_register_libro_fuente_cpt' );

/**
 * Meta Boxes nativos para libro_fuente y para Fotografía HD Externa en Entradas.
 */
function tattva_register_meta_boxes() {
	add_meta_box(
		'tattva_libro_fuente_meta',
		__( 'Ficha Bibliográfica y PDF Externo (Sin saturar Hostinger)', 'tattva-shala' ),
		'tattva_render_libro_fuente_metabox',
		'libro_fuente',
		'normal',
		'high'
	);

	add_meta_box(
		'tattva_post_external_media_meta',
		__( 'Fotografía Portada HD Externa y Ubicación (Bitácora)', 'tattva-shala' ),
		'tattva_render_post_external_media_metabox',
		'post',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tattva_register_meta_boxes' );

function tattva_render_libro_fuente_metabox( $post ) {
	wp_nonce_field( 'tattva_save_libro_fuente_meta', 'tattva_libro_fuente_nonce' );

	$code        = get_post_meta( $post->ID, '_tattva_book_code', true );
	$author      = get_post_meta( $post->ID, '_tattva_book_author', true );
	$shelf       = get_post_meta( $post->ID, '_tattva_book_shelf', true ) ?: 'clasicos';
	$pdf_url     = get_post_meta( $post->ID, '_tattva_book_pdf_url', true );
	$cover_url   = get_post_meta( $post->ID, '_tattva_book_cover_url', true );
	$status      = get_post_meta( $post->ID, '_tattva_book_status', true );
	$wc_prod_id  = absint( get_post_meta( $post->ID, '_tattva_book_wc_product_id', true ) );
	$formats     = get_post_meta( $post->ID, '_tattva_book_formats', true );
	$price_label = get_post_meta( $post->ID, '_tattva_book_price_label', true );
	$preview     = tattva_get_book_cover_url( $post->ID );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_book_code"><?php esc_html_e( 'Código de catálogo', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_book_code" name="tattva_book_code" value="<?php echo esc_attr( $code ); ?>" class="regular-text" placeholder="FC · 01 o OP · 01"></td>
		</tr>
		<tr>
			<th><label for="tattva_book_author"><?php esc_html_e( 'Subtítulo / Autor', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_book_author" name="tattva_book_author" value="<?php echo esc_attr( $author ); ?>" class="regular-text" placeholder="Patañjali · Comentario de Vyāsa"></td>
		</tr>
		<tr>
			<th><label for="tattva_book_shelf"><?php esc_html_e( 'Estante / Categoría', 'tattva-shala' ); ?></label></th>
			<td>
				<select id="tattva_book_shelf" name="tattva_book_shelf">
					<option value="clasicos" <?php selected( $shelf, 'clasicos' ); ?>>Estante I · Fuentes Clásicas y Biomecánica</option>
					<option value="obra-propia" <?php selected( $shelf, 'obra-propia' ); ?>>Estante II · Obra Propia (David Layana)</option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_book_status"><?php esc_html_e( 'Edición o estado (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_book_status" name="tattva_book_status" value="<?php echo esc_attr( $status ); ?>" class="regular-text" placeholder="Edición bilingüe · PDF de estudio"></td>
		</tr>
		<tr>
			<th><label for="tattva_book_pdf_url"><?php esc_html_e( 'URL externa del PDF (acceso libre)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_book_pdf_url" name="tattva_book_pdf_url" value="<?php echo esc_url( $pdf_url ); ?>" class="large-text" placeholder="https://drive.google.com/file/d/... o https://cdn.jsdelivr.net/gh/.../libro.pdf">
				<p class="description">Para obras gratuitas (Estante I). Acepta Google Drive público, GitHub + jsDelivr o Internet Archive.</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_book_cover_url"><?php esc_html_e( 'URL externa de la Portada (HD)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_book_cover_url" name="tattva_book_cover_url" value="<?php echo esc_url( $cover_url ); ?>" class="large-text" placeholder="https://drive.google.com/file/d/.../view o https://cdn.jsdelivr.net/gh/.../portada.jpg">
				<p class="description">Pega el enlace compartido de la portada (Google Drive público, GitHub + jsDelivr o CDN). Se convierte automáticamente en imagen directa HD.</p>
				<?php if ( ! empty( $preview ) ) : ?>
					<div style="margin-top: 12px;">
						<img src="<?php echo esc_url( $preview ); ?>" alt="" referrerpolicy="no-referrer" style="max-height: 150px; width: auto; border: 1px solid #dcdcde; padding: 4px; background: #fff;">
					</div>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<th colspan="2" style="padding-bottom:0;">
				<hr>
				<h4 style="margin:10px 0 4px;"><?php esc_html_e( 'Venta Directa Open Source (Estante II · WooCommerce Descargable PDF / EPUB)', 'tattva-shala' ); ?></h4>
			</th>
		</tr>
		<tr>
			<th><label for="tattva_book_wc_product_id"><?php esc_html_e( 'Producto WooCommerce vinculado', 'tattva-shala' ); ?></label></th>
			<td>
				<?php if ( post_type_exists( 'product' ) ) : ?>
					<?php
					$wc_products = get_posts(
						array(
							'post_type'      => 'product',
							'post_status'    => 'publish',
							'posts_per_page' => 50,
							'orderby'        => 'title',
							'order'          => 'ASC',
						)
					);
					?>
					<select id="tattva_book_wc_product_id" name="tattva_book_wc_product_id">
						<option value="0">— Sin producto WooCommerce (solo consulta o WhatsApp) —</option>
						<?php foreach ( $wc_products as $prod ) : ?>
							<option value="<?php echo esc_attr( (string) $prod->ID ); ?>" <?php selected( $wc_prod_id, (int) $prod->ID ); ?>>
								<?php echo esc_html( $prod->post_title . ' (ID #' . $prod->ID . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<p class="description">Vincula un producto Virtual + Descargable de WooCommerce con tus archivos PDF y EPUB (Kindle) y límite automático de 3 descargas.</p>
				<?php else : ?>
					<input type="number" min="0" id="tattva_book_wc_product_id" name="tattva_book_wc_product_id" value="<?php echo esc_attr( (string) $wc_prod_id ); ?>" class="small-text">
					<p class="description">Cuando actives WooCommerce, aquí aparecerá automáticamente el selector de productos digitales.</p>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_book_formats"><?php esc_html_e( 'Formatos incluidos', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_book_formats" name="tattva_book_formats" value="<?php echo esc_attr( $formats ); ?>" class="regular-text" placeholder="PDF Alta Resolución · EPUB (Kindle)"></td>
		</tr>
		<tr>
			<th><label for="tattva_book_price_label"><?php esc_html_e( 'Precio referencial (si aún no vinculas WooCommerce)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_book_price_label" name="tattva_book_price_label" value="<?php echo esc_attr( $price_label ); ?>" class="regular-text" placeholder="USD $12 · Edición digital"></td>
		</tr>
	</table>
	<?php
}

function tattva_save_libro_fuente_meta( $post_id ) {
	if ( ! isset( $_POST['tattva_libro_fuente_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tattva_libro_fuente_nonce'] ) ), 'tattva_save_libro_fuente_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['tattva_book_code'] ) ) {
		update_post_meta( $post_id, '_tattva_book_code', sanitize_text_field( wp_unslash( $_POST['tattva_book_code'] ) ) );
	}
	if ( isset( $_POST['tattva_book_author'] ) ) {
		update_post_meta( $post_id, '_tattva_book_author', sanitize_text_field( wp_unslash( $_POST['tattva_book_author'] ) ) );
	}
	if ( isset( $_POST['tattva_book_shelf'] ) ) {
		$shelf = sanitize_key( wp_unslash( $_POST['tattva_book_shelf'] ) );
		if ( ! in_array( $shelf, array( 'clasicos', 'obra-propia' ), true ) ) {
			$shelf = 'clasicos';
		}
		update_post_meta( $post_id, '_tattva_book_shelf', $shelf );
	}
	if ( isset( $_POST['tattva_book_status'] ) ) {
		update_post_meta( $post_id, '_tattva_book_status', sanitize_text_field( wp_unslash( $_POST['tattva_book_status'] ) ) );
	}
	if ( isset( $_POST['tattva_book_pdf_url'] ) ) {
		update_post_meta( $post_id, '_tattva_book_pdf_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_book_pdf_url'] ) ) );
	}
	if ( isset( $_POST['tattva_book_cover_url'] ) ) {
		update_post_meta( $post_id, '_tattva_book_cover_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_book_cover_url'] ) ) );
	}
	if ( isset( $_POST['tattva_book_wc_product_id'] ) ) {
		update_post_meta( $post_id, '_tattva_book_wc_product_id', absint( $_POST['tattva_book_wc_product_id'] ) );
	}
	if ( isset( $_POST['tattva_book_formats'] ) ) {
		update_post_meta( $post_id, '_tattva_book_formats', sanitize_text_field( wp_unslash( $_POST['tattva_book_formats'] ) ) );
	}
	if ( isset( $_POST['tattva_book_price_label'] ) ) {
		update_post_meta( $post_id, '_tattva_book_price_label', sanitize_text_field( wp_unslash( $_POST['tattva_book_price_label'] ) ) );
	}

	if ( function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'libro_fuente saved' );
	}
}
add_action( 'save_post_libro_fuente', 'tattva_save_libro_fuente_meta' );

/**
 * Columnas limpias en el listado de Biblioteca Shala en WP Admin.
 */
function tattva_libro_fuente_columns( $columns ) {
	return array(
		'cb'          => $columns['cb'],
		'book_cover'  => __( 'Portada', 'tattva-shala' ),
		'book_code'   => __( 'Código', 'tattva-shala' ),
		'title'       => __( 'Título', 'tattva-shala' ),
		'book_author' => __( 'Autor / Subtítulo', 'tattva-shala' ),
		'book_shelf'  => __( 'Estante', 'tattva-shala' ),
		'book_pdf'    => __( 'PDF Externo', 'tattva-shala' ),
	);
}
add_filter( 'manage_libro_fuente_posts_columns', 'tattva_libro_fuente_columns' );

function tattva_libro_fuente_column_content( $column, $post_id ) {
	if ( 'book_cover' === $column ) {
		$cover = tattva_get_book_cover_url( $post_id );
		if ( $cover ) {
			echo '<img src="' . esc_url( $cover ) . '" alt="" referrerpolicy="no-referrer" style="height:48px;width:auto;border:1px solid #dcdcde;">';
		} else {
			echo '—';
		}
	} elseif ( 'book_code' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_tattva_book_code', true ) ?: '—' );
	} elseif ( 'book_author' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_tattva_book_author', true ) ?: '—' );
	} elseif ( 'book_shelf' === $column ) {
		$shelf = get_post_meta( $post_id, '_tattva_book_shelf', true );
		echo 'obra-propia' === $shelf ? 'Estante II · Obra Propia' : 'Estante I · Fuentes Clásicas';
	} elseif ( 'book_pdf' === $column ) {
		$pdf = get_post_meta( $post_id, '_tattva_book_pdf_url', true );
		echo $pdf ? '<a href="' . esc_url( $pdf ) . '" target="_blank" rel="noopener noreferrer">Abrir PDF ↗</a>' : 'Sin enlace';
	}
}
add_action( 'manage_libro_fuente_posts_custom_column', 'tattva_libro_fuente_column_content', 10, 2 );

/**
 * Meta Box de Fotografía Portada HD Externa y Ubicación en entradas de la Bitácora (con vista previa).
 */
function tattva_render_post_external_media_metabox( $post ) {
	wp_nonce_field( 'tattva_save_post_external_media', 'tattva_post_external_media_nonce' );

	$cover_url     = get_post_meta( $post->ID, '_tattva_external_cover_url', true );
	$cover_caption = get_post_meta( $post->ID, '_tattva_external_cover_caption', true );
	$location      = get_post_meta( $post->ID, '_tattva_post_location', true );
	$preview       = tattva_get_post_cover_url( $post->ID, 'tattva-editorial-card' );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_external_cover_url"><?php esc_html_e( 'URL Fotografía Portada HD (Externa)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_external_cover_url" name="tattva_external_cover_url" value="<?php echo esc_url( $cover_url ); ?>" class="large-text" placeholder="https://cdn.jsdelivr.net/gh/.../foto.jpg o enlace de Google Drive">
				<p class="description">Sustituye la imagen destacada local sin comprimir la foto ni usar disco en Hostinger.</p>
				<?php if ( ! empty( $preview ) ) : ?>
					<div style="margin-top: 10px;">
						<img src="<?php echo esc_url( $preview ); ?>" alt="" referrerpolicy="no-referrer" style="max-height: 120px; width: auto; border: 1px solid #dcdcde; padding: 3px; background: #fff;">
					</div>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_external_cover_caption"><?php esc_html_e( 'Pie de fotografía editorial', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_external_cover_caption" name="tattva_external_cover_caption" value="<?php echo esc_attr( $cover_caption ); ?>" class="large-text" placeholder="Fig. 1 — Luz matinal sobre la piedra en Varanasi."></td>
		</tr>
		<tr>
			<th><label for="tattva_post_location"><?php esc_html_e( 'Ubicación / Crónica', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_post_location" name="tattva_post_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" placeholder="Rishikesh, India / Valle Sagrado, Perú"></td>
		</tr>
	</table>
	<?php
}

function tattva_save_post_external_media( $post_id ) {
	if ( ! isset( $_POST['tattva_post_external_media_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tattva_post_external_media_nonce'] ) ), 'tattva_save_post_external_media' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['tattva_external_cover_url'] ) ) {
		update_post_meta( $post_id, '_tattva_external_cover_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_external_cover_url'] ) ) );
	}
	if ( isset( $_POST['tattva_external_cover_caption'] ) ) {
		update_post_meta( $post_id, '_tattva_external_cover_caption', sanitize_text_field( wp_unslash( $_POST['tattva_external_cover_caption'] ) ) );
	}
	if ( isset( $_POST['tattva_post_location'] ) ) {
		update_post_meta( $post_id, '_tattva_post_location', sanitize_text_field( wp_unslash( $_POST['tattva_post_location'] ) ) );
	}
}
add_action( 'save_post_post', 'tattva_save_post_external_media' );

/**
 * =========================================================================
 * 7. ALMACENAMIENTO EXTERNO HD: Normalizadores y Filtros de Revista
 * =========================================================================
 */

/**
 * Valida estrictamente URLs externas (solo http/https; bloquea javascript:, data:, etc.).
 */
function tattva_sanitize_external_url( $raw_url ) {
	$url = trim( (string) $raw_url );
	if ( '' === $url ) {
		return '';
	}
	$sanitized = esc_url_raw( $url, array( 'http', 'https' ) );
	if ( empty( $sanitized ) || ! wp_http_validate_url( $sanitized ) ) {
		return '';
	}
	return $sanitized;
}

/**
 * Extrae el ID de archivo de cualquier formato de enlace compartido de Google Drive.
 */
function tattva_extract_gdrive_id( $url ) {
	if ( preg_match( '#/file/d/([a-zA-Z0-9_-]+)#', $url, $matches ) ) {
		return $matches[1];
	}
	if ( preg_match( '#[?&]id=([a-zA-Z0-9_-]+)#', $url, $matches ) ) {
		return $matches[1];
	}
	return '';
}

/**
 * Convierte enlaces de Google Drive o GitHub blob en URLs directas HD sin compresión WP.
 */
function tattva_normalize_external_image_url( $url ) {
	$url = tattva_sanitize_external_url( $url );
	if ( '' === $url ) {
		return '';
	}

	if ( false !== strpos( $url, 'drive.google.com' ) ) {
		$file_id = tattva_extract_gdrive_id( $url );
		if ( ! empty( $file_id ) ) {
			return 'https://lh3.googleusercontent.com/d/' . rawurlencode( $file_id ) . '=w2400';
		}
	}

	if ( preg_match( '#^https://github\.com/([^/]+)/([^/]+)/blob/([^/]+)/(.+)$#', $url, $m ) ) {
		return sprintf( 'https://cdn.jsdelivr.net/gh/%s/%s@%s/%s', $m[1], $m[2], $m[3], $m[4] );
	}

	return $url;
}

/**
 * Normaliza enlaces de PDF externos (Google Drive / GitHub -> jsDelivr / Internet Archive).
 */
function tattva_normalize_external_pdf_url( $url ) {
	$url = tattva_sanitize_external_url( $url );
	if ( '' === $url ) {
		return '';
	}

	if ( false !== strpos( $url, 'drive.google.com' ) ) {
		$file_id = tattva_extract_gdrive_id( $url );
		if ( ! empty( $file_id ) ) {
			return 'https://drive.google.com/file/d/' . rawurlencode( $file_id ) . '/view';
		}
	}

	if ( preg_match( '#^https://github\.com/([^/]+)/([^/]+)/blob/([^/]+)/(.+)$#', $url, $m ) ) {
		return sprintf( 'https://cdn.jsdelivr.net/gh/%s/%s@%s/%s', $m[1], $m[2], $m[3], $m[4] );
	}

	return $url;
}

/**
 * Lee posibles metadatos de plugins externos de imagen destacada (compatibilidad retroactiva).
 */
function tattva_get_third_party_external_image_url( $post_id ) {
	$candidate_keys = array(
		'_knawatfibu_url',
		'fifu_image_url',
		'_fifu_image_url',
		'_nelioefi_url',
		'_external_featured_image',
		'external_featured_image',
		'_efi_url',
		'_fiu_image_url',
	);

	foreach ( $candidate_keys as $meta_key ) {
		$val = get_post_meta( $post_id, $meta_key, true );
		if ( is_array( $val ) && ! empty( $val['img_url'] ) ) {
			$normalized = tattva_normalize_external_image_url( $val['img_url'] );
			if ( '' !== $normalized ) {
				return $normalized;
			}
		} elseif ( is_string( $val ) && '' !== trim( $val ) ) {
			$normalized = tattva_normalize_external_image_url( $val );
			if ( '' !== $normalized ) {
				return $normalized;
			}
		}
	}

	return '';
}

function tattva_get_book_cover_url( $post_id = null ) {
	$post_id      = $post_id ?: get_the_ID();
	$external_url = get_post_meta( $post_id, '_tattva_book_cover_url', true );

	if ( ! empty( $external_url ) ) {
		return tattva_normalize_external_image_url( $external_url );
	}

	$plugin_url = tattva_get_third_party_external_image_url( $post_id );
	if ( '' !== $plugin_url ) {
		return $plugin_url;
	}

	$thumb_url = (string) get_the_post_thumbnail_url( $post_id, 'large' );
	if ( '' !== $thumb_url ) {
		return tattva_normalize_external_image_url( $thumb_url );
	}

	return '';
}

function tattva_get_post_cover_url( $post_id = null, $size = 'tattva-editorial-wide' ) {
	$post_id      = $post_id ?: get_the_ID();
	$external_url = get_post_meta( $post_id, '_tattva_external_cover_url', true );

	if ( ! empty( $external_url ) ) {
		return tattva_normalize_external_image_url( $external_url );
	}

	$plugin_url = tattva_get_third_party_external_image_url( $post_id );
	if ( '' !== $plugin_url ) {
		return $plugin_url;
	}

	if ( has_post_thumbnail( $post_id ) ) {
		return tattva_normalize_external_image_url( (string) get_the_post_thumbnail_url( $post_id, $size ) );
	}

	return '';
}

/**
 * Filtro editorial sobre the_content para fotografías HD externas y videos centrados (horizontales y verticales 9:16).
 */
function tattva_enhance_external_editorial_media( $content ) {
	if ( is_admin() || ! is_singular( array( 'post', 'inmersion_shala' ) ) ) {
		return $content;
	}

	$content = preg_replace_callback(
		'#<p>\s*(https?://[^\s<]+)\s*</p>#i',
		function ( $matches ) {
			$raw_url = html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' );
			$is_pdf  = (bool) preg_match( '/\.pdf(\?.*)?$/i', $raw_url );
			$is_img  = ! $is_pdf && (
				(bool) preg_match( '/\.(jpe?g|png|webp|avif)(\?.*)?$/i', $raw_url )
				|| false !== strpos( $raw_url, 'lh3.googleusercontent.com' )
				|| false !== strpos( $raw_url, 'drive.google.com' )
				|| false !== strpos( $raw_url, 'cdn.jsdelivr.net' )
			);

			if ( ! $is_img ) {
				return $matches[0];
			}

			$hd_url = tattva_normalize_external_image_url( $raw_url );
			if ( empty( $hd_url ) ) {
				return $matches[0];
			}

			$fallback_alt = sprintf(
				/* translators: %s: post title */
				__( 'Fotografía editorial — %s', 'tattva-shala' ),
				wp_strip_all_tags( get_the_title() )
			);

			return sprintf(
				'<figure class="tattva-editorial-figure"><img src="%s" alt="%s" loading="lazy" decoding="async" referrerpolicy="no-referrer"></figure>',
				esc_url( $hd_url ),
				esc_attr( $fallback_alt )
			);
		},
		$content
	);

	$content = preg_replace_callback(
		'#<img\s+([^>]*?)src=(["\'])(https?://[^"\']+)\2([^>]*)>#i',
		function ( $matches ) {
			$hd_url = tattva_normalize_external_image_url( html_entity_decode( $matches[3], ENT_QUOTES, 'UTF-8' ) );
			if ( empty( $hd_url ) ) {
				return $matches[0];
			}
			$attrs = trim( $matches[1] . ' ' . $matches[4] );
			$attrs = preg_replace( '/\s*(width|height)=["\'][^"\']*["\']/i', '', $attrs );
			if ( false === stripos( $attrs, 'referrerpolicy=' ) ) {
				$attrs .= ' referrerpolicy="no-referrer"';
			}
			if ( false === stripos( $attrs, 'loading=' ) ) {
				$attrs .= ' loading="lazy" decoding="async"';
			}
			return sprintf( '<img src="%s" %s>', esc_url( $hd_url ), trim( $attrs ) );
		},
		$content
	);

	$content = preg_replace_callback(
		'#(?:<p>\s*)?(<iframe\b[^>]*src=(["\'])https?://(?:www\.)?(?:youtube\.com|youtube-nocookie\.com|player\.vimeo\.com)/[^"\']+\2[^>]*>\s*</iframe>)(?:\s*</p>)?#i',
		function ( $matches ) {
			$iframe = $matches[1];
			if ( false !== strpos( $iframe, 'data-tattva-wrapped="1"' ) ) {
				return $matches[0];
			}

			$is_vertical = false;
			if ( preg_match( '/width=["\']?(\d+)/i', $iframe, $wm ) && preg_match( '/height=["\']?(\d+)/i', $iframe, $hm ) ) {
				if ( (int) $hm[1] > (int) $wm[1] ) {
					$is_vertical = true;
				}
			}
			if ( false !== stripos( $iframe, '/shorts/' ) ) {
				$is_vertical = true;
			}

			$iframe = preg_replace( '/<iframe\b/i', '<iframe data-tattva-wrapped="1" loading="lazy"', $iframe, 1 );
			$class  = $is_vertical ? 'tattva-video-embed tattva-video-vertical' : 'tattva-video-embed tattva-video-landscape';

			return '<div class="' . $class . '">' . $iframe . '</div>';
		},
		$content
	);

	return $content;
}
add_filter( 'the_content', 'tattva_enhance_external_editorial_media', 20 );

function tattva_wrap_oembed_videos( $html, $url ) {
	if ( is_admin() || empty( $html ) ) {
		return $html;
	}

	$is_video_provider = (bool) preg_match( '#(youtube\.com|youtu\.be|vimeo\.com)#i', (string) $url );
	if ( ! $is_video_provider ) {
		return $html;
	}

	$is_vertical = ( false !== stripos( (string) $url, '/shorts/' ) );
	if ( ! $is_vertical && preg_match( '/width=["\']?(\d+)/i', $html, $wm ) && preg_match( '/height=["\']?(\d+)/i', $html, $hm ) ) {
		if ( (int) $hm[1] > (int) $wm[1] ) {
			$is_vertical = true;
		}
	}

	$wrapped_iframe = preg_replace( '/<iframe\b/i', '<iframe data-tattva-wrapped="1" loading="lazy"', $html, 1 );
	$class          = $is_vertical ? 'tattva-video-embed tattva-video-vertical' : 'tattva-video-embed tattva-video-landscape';

	return '<div class="' . $class . '">' . $wrapped_iframe . '</div>';
}
add_filter( 'embed_oembed_html', 'tattva_wrap_oembed_videos', 10, 2 );

/**
 * =========================================================================
 * 8. ESTUDIO DE REDACCIÓN PRIVADO ESTILO SUBSTACK (Solo Administrador)
 * =========================================================================
 */
function tattva_format_substack_body( $raw_text ) {
	$raw_text = str_replace( array( "\r\n", "\r" ), "\n", trim( (string) $raw_text ) );
	$blocks   = preg_split( "/\n{2,}/", $raw_text );
	$html     = array();

	foreach ( $blocks as $block ) {
		$block = trim( $block );
		if ( '' === $block ) {
			continue;
		}

		if ( preg_match( '/^!\[(.*?)\]\((https?:\/\/[^\s)]+)\)$/', $block, $m ) ) {
			$img_url = tattva_normalize_external_image_url( $m[2] );
			$caption = sanitize_text_field( $m[1] );
			if ( ! empty( $img_url ) ) {
				$fig  = '<figure class="tattva-editorial-figure">';
				$fig .= '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $caption ) . '" loading="lazy" decoding="async" referrerpolicy="no-referrer">';
				if ( '' !== $caption ) {
					$fig .= '<figcaption>' . esc_html( $caption ) . '</figcaption>';
				}
				$fig   .= '</figure>';
				$html[] = $fig;
				continue;
			}
		}

		if ( preg_match( '/^###\s+(.+)$/', $block, $m ) ) {
			$html[] = '<h3>' . esc_html( trim( $m[1] ) ) . '</h3>';
			continue;
		}
		if ( preg_match( '/^##\s+(.+)$/', $block, $m ) ) {
			$html[] = '<h2>' . esc_html( trim( $m[1] ) ) . '</h2>';
			continue;
		}

		if ( 0 === strpos( $block, '>' ) ) {
			$quote  = ltrim( preg_replace( '/^>\s?/m', '', $block ) );
			$html[] = '<blockquote><p>' . nl2br( esc_html( trim( $quote ) ) ) . '</p></blockquote>';
			continue;
		}

		if ( preg_match( '#^https?://(www\.)?(youtube\.com/(watch\?v=|shorts/)|youtu\.be/|vimeo\.com/)[^\s]+$#i', $block ) ) {
			$html[] = esc_url_raw( $block );
			continue;
		}

		$escaped = esc_html( $block );
		$escaped = preg_replace( '/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $escaped );
		$escaped = preg_replace( '/\*(.+?)\*/s', '<em>$1</em>', $escaped );
		$html[]  = '<p>' . nl2br( $escaped ) . '</p>';
	}

	return wp_kses_post( implode( "\n\n", $html ) );
}

function tattva_handle_studio_publish_article() {
	if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Acceso restringido al administrador de Tattva Shala.', 'tattva-shala' ), 403 );
	}

	check_admin_referer( 'tattva_studio_publish_article', 'tattva_studio_nonce' );

	$redirect_url  = wp_get_referer() ?: home_url( '/' );
	$title         = isset( $_POST['article_title'] ) ? sanitize_text_field( wp_unslash( $_POST['article_title'] ) ) : '';
	$subtitle      = isset( $_POST['article_subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['article_subtitle'] ) ) : '';
	$body_raw      = isset( $_POST['article_body'] ) ? wp_unslash( $_POST['article_body'] ) : '';
	$category_slug = isset( $_POST['article_category'] ) ? sanitize_key( wp_unslash( $_POST['article_category'] ) ) : 'practica-y-tecnica';
	$location      = isset( $_POST['article_location'] ) ? sanitize_text_field( wp_unslash( $_POST['article_location'] ) ) : '';
	$cover_url     = isset( $_POST['article_cover_url'] ) ? tattva_sanitize_external_url( wp_unslash( $_POST['article_cover_url'] ) ) : '';
	$cover_caption = isset( $_POST['article_cover_caption'] ) ? sanitize_text_field( wp_unslash( $_POST['article_cover_caption'] ) ) : '';
	$action_mode   = isset( $_POST['publish_mode'] ) && 'draft' === $_POST['publish_mode'] ? 'draft' : 'publish';

	if ( '' === $title || '' === trim( (string) $body_raw ) ) {
		wp_safe_redirect( add_query_arg( array( 'studio_notice' => 'missing_fields', 'tab' => 'ensayo' ), $redirect_url ) );
		exit;
	}

	$cat_term = get_category_by_slug( $category_slug );
	$cat_ids  = $cat_term ? array( (int) $cat_term->term_id ) : array();

	$post_id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => $action_mode,
			'post_title'    => $title,
			'post_excerpt'  => $subtitle,
			'post_content'  => tattva_format_substack_body( $body_raw ),
			'post_author'   => get_current_user_id(),
			'post_category' => $cat_ids,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( array( 'studio_notice' => 'error', 'tab' => 'ensayo' ), $redirect_url ) );
		exit;
	}

	if ( '' !== $cover_url ) {
		update_post_meta( $post_id, '_tattva_external_cover_url', $cover_url );
	}
	if ( '' !== $cover_caption ) {
		update_post_meta( $post_id, '_tattva_external_cover_caption', $cover_caption );
	}
	if ( '' !== $location ) {
		update_post_meta( $post_id, '_tattva_post_location', $location );
	}

	if ( 'publish' === $action_mode && function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'article published' );
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'studio_notice' => 'draft' === $action_mode ? 'draft_saved' : 'article_published',
				'created_id'    => (int) $post_id,
				'tab'           => 'ensayo',
			),
			$redirect_url
		)
	);
	exit;
}
add_action( 'admin_post_tattva_publish_article', 'tattva_handle_studio_publish_article' );

function tattva_handle_studio_publish_book() {
	if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Acceso restringido al administrador de Tattva Shala.', 'tattva-shala' ), 403 );
	}

	check_admin_referer( 'tattva_studio_publish_book', 'tattva_book_studio_nonce' );

	$redirect_url = wp_get_referer() ?: home_url( '/' );
	$title        = isset( $_POST['book_title'] ) ? sanitize_text_field( wp_unslash( $_POST['book_title'] ) ) : '';
	$code         = isset( $_POST['book_code'] ) ? sanitize_text_field( wp_unslash( $_POST['book_code'] ) ) : '';
	$author       = isset( $_POST['book_author'] ) ? sanitize_text_field( wp_unslash( $_POST['book_author'] ) ) : '';
	$shelf        = isset( $_POST['book_shelf'] ) ? sanitize_key( wp_unslash( $_POST['book_shelf'] ) ) : 'clasicos';
	$status       = isset( $_POST['book_status'] ) ? sanitize_text_field( wp_unslash( $_POST['book_status'] ) ) : '';
	$excerpt      = isset( $_POST['book_excerpt'] ) ? sanitize_textarea_field( wp_unslash( $_POST['book_excerpt'] ) ) : '';
	$pdf_url      = isset( $_POST['book_pdf_url'] ) ? tattva_sanitize_external_url( wp_unslash( $_POST['book_pdf_url'] ) ) : '';
	$cover_url    = isset( $_POST['book_cover_url'] ) ? tattva_sanitize_external_url( wp_unslash( $_POST['book_cover_url'] ) ) : '';

	if ( ! in_array( $shelf, array( 'clasicos', 'obra-propia' ), true ) ) {
		$shelf = 'clasicos';
	}

	if ( '' === $title ) {
		wp_safe_redirect( add_query_arg( array( 'studio_notice' => 'missing_fields', 'tab' => 'libro' ), $redirect_url ) );
		exit;
	}

	$book_id = wp_insert_post(
		array(
			'post_type'    => 'libro_fuente',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_excerpt' => $excerpt,
			'post_author'  => get_current_user_id(),
		),
		true
	);

	if ( is_wp_error( $book_id ) ) {
		wp_safe_redirect( add_query_arg( array( 'studio_notice' => 'error', 'tab' => 'libro' ), $redirect_url ) );
		exit;
	}

	update_post_meta( $book_id, '_tattva_book_code', $code );
	update_post_meta( $book_id, '_tattva_book_author', $author );
	update_post_meta( $book_id, '_tattva_book_shelf', $shelf );
	update_post_meta( $book_id, '_tattva_book_status', $status );
	update_post_meta( $book_id, '_tattva_book_pdf_url', $pdf_url );
	update_post_meta( $book_id, '_tattva_book_cover_url', $cover_url );

	if ( function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'book published' );
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'studio_notice' => 'book_published',
				'tab'           => 'libro',
			),
			$redirect_url
		)
	);
	exit;
}
add_action( 'admin_post_tattva_publish_book', 'tattva_handle_studio_publish_book' );

/**
 * =========================================================================
 * 9. HELPERS GENERALES DE PLANTILLA, AUTOR, WHATSAPP E IMÁGENES OPTIMIZADAS
 * =========================================================================
 */
function tattva_sanitize_phone( $value ) {
	return preg_replace( '/[^0-9]/', '', (string) $value );
}

/**
 * Devuelve el número real de WhatsApp configurado (nunca devuelve el antiguo placeholder 593990000000).
 */
function tattva_get_whatsapp_number() {
	$num = tattva_sanitize_phone( get_theme_mod( 'tattva_whatsapp_number', '' ) );
	if ( '' === $num || '593990000000' === $num ) {
		return '';
	}
	return $num;
}

/**
 * Construye la URL de WhatsApp sin escapar HTML (las plantillas aplican esc_url() en el punto de salida).
 * Devuelve '' si no hay número real configurado.
 */
function tattva_whatsapp_url( $message = '' ) {
	$number = tattva_get_whatsapp_number();
	if ( '' === $number ) {
		return '';
	}
	$query = $message ? '?text=' . rawurlencode( $message ) : '';
	return esc_url_raw( 'https://wa.me/' . $number . $query );
}

/**
 * Devuelve el nombre público del autor garantizando que jamás se imprima un usuario técnico (ej. admin_tattva).
 */
function tattva_get_public_author_name( $post_id = null ) {
	$post_id   = $post_id ?: get_the_ID();
	$author_id = $post_id ? (int) get_post_field( 'post_author', $post_id ) : 0;
	$display   = $author_id ? trim( (string) get_the_author_meta( 'display_name', $author_id ) ) : '';

	if ( '' === $display || in_array( strtolower( $display ), array( 'admin', 'admin_tattva', 'administrator' ), true ) ) {
		return 'David Layana';
	}

	return $display;
}

function tattva_reading_time( $post_id = null ) {
	$content    = get_post_field( 'post_content', $post_id ?: get_the_ID() );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );
	/* translators: %d: minutes to read */
	return sprintf( _n( '%d min de lectura', '%d min de lectura', $minutes, 'tattva-shala' ), $minutes );
}

function tattva_get_origen_url() {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'page-origen.php',
			'number'     => 1,
		)
	);
	if ( ! empty( $pages ) && isset( $pages[0]->ID ) ) {
		return get_permalink( $pages[0]->ID );
	}
	return home_url( '/origen/' );
}

/**
 * Dimensiones intrínsecas reales de las imágenes locales del tema para evitar CLS.
 */
function tattva_get_local_image_dimensions( $filename ) {
	$map = array(
		'hero-shala.jpg'           => array( 'w' => 1376, 'h' => 768 ),
		'cronicas-india.jpg'       => array( 'w' => 1376, 'h' => 768 ),
		'valle-sagrado.jpg'        => array( 'w' => 1376, 'h' => 768 ),
		'sede-guayaquil.jpg'       => array( 'w' => 1200, 'h' => 896 ),
		'practica-biomecanica.jpg' => array( 'w' => 1200, 'h' => 896 ),
		'biblioteca-textos.jpg'    => array( 'w' => 1200, 'h' => 896 ),
	);
	$base = basename( (string) $filename );
	return isset( $map[ $base ] ) ? $map[ $base ] : array( 'w' => 1200, 'h' => 800 );
}

/**
 * Renderiza una imagen local del tema con soporte automático de <picture> WebP + srcset responsivo
 * y respaldo seguro al archivo JPG original con dimensiones intrínsecas exactas.
 */
function tattva_render_theme_image( $filename, $alt, $args = array() ) {
	$defaults = array(
		'class'         => 'w-full h-full object-cover object-center',
		'loading'       => 'lazy',
		'fetchpriority' => '',
		'sizes'         => '(max-width: 768px) 100vw, 50vw',
		'draggable'     => '',
	);
	$args = wp_parse_args( $args, $defaults );

	$file     = basename( (string) $filename );
	$stem     = preg_replace( '/\.[^.]+$/', '', $file );
	$dims     = tattva_get_local_image_dimensions( $file );
	$dir_path = get_template_directory() . '/assets/images/';
	$dir_uri  = get_template_directory_uri() . '/assets/images/';

	$webp_full  = $dir_path . $stem . '.webp';
	$webp_small = $dir_path . $stem . '-800.webp';
	$has_webp   = file_exists( $webp_full );

	$img_attrs = sprintf(
		'src="%s" alt="%s" width="%d" height="%d" loading="%s" decoding="async" class="%s"',
		esc_url( $dir_uri . $file ),
		esc_attr( $alt ),
		(int) $dims['w'],
		(int) $dims['h'],
		esc_attr( $args['loading'] ),
		esc_attr( $args['class'] )
	);

	if ( ! empty( $args['fetchpriority'] ) ) {
		$img_attrs .= ' fetchpriority="' . esc_attr( $args['fetchpriority'] ) . '"';
	}
	if ( '' !== $args['draggable'] ) {
		$img_attrs .= ' draggable="' . esc_attr( $args['draggable'] ) . '"';
	}

	if ( $has_webp ) {
		$srcset_parts = array();
		if ( file_exists( $webp_small ) ) {
			$srcset_parts[] = esc_url( $dir_uri . $stem . '-800.webp' ) . ' 800w';
		}
		$srcset_parts[] = esc_url( $dir_uri . $stem . '.webp' ) . ' ' . (int) $dims['w'] . 'w';

		echo '<picture>';
		echo '<source type="image/webp" srcset="' . esc_attr( implode( ', ', $srcset_parts ) ) . '" sizes="' . esc_attr( $args['sizes'] ) . '">';
		echo '<img ' . $img_attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes escaped above
		echo '</picture>';
		return;
	}

	echo '<img ' . $img_attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes escaped above
}

/**
 * Renderiza un elemento de la Crónica Visual de Campo (Foto HD externa o Video ligero/embed)
 * con dimensiones explícitas, lazy loading estricto y respaldo local optimizado.
 */
function tattva_render_external_field_media( $raw_url, $alt, $fallback_img_url, $aspect_class = 'aspect-[4/3]' ) {
	$clean_url = tattva_sanitize_external_url( $raw_url );

	echo '<div class="relative overflow-hidden bg-[#1C2226] ' . esc_attr( $aspect_class ) . '">';

	if ( '' !== $clean_url && preg_match( '#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})#', $clean_url, $m ) ) {
		$embed_url = 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $m[1] ) . '?rel=0&modestbranding=1';
		echo '<iframe src="' . esc_url( $embed_url ) . '" title="' . esc_attr( $alt ) . '" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full border-0"></iframe>';
		echo '</div>';
		return;
	}

	if ( '' !== $clean_url && preg_match( '#vimeo\.com/(?:video/)?([0-9]+)#', $clean_url, $m ) ) {
		$embed_url = 'https://player.vimeo.com/video/' . rawurlencode( $m[1] ) . '?dnt=1&title=0&byline=0&portrait=0';
		echo '<iframe src="' . esc_url( $embed_url ) . '" title="' . esc_attr( $alt ) . '" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full border-0"></iframe>';
		echo '</div>';
		return;
	}

	if ( '' !== $clean_url && preg_match( '/\.(mp4|webm)(\?.*)?$/i', $clean_url ) ) {
		echo '<video controls playsinline preload="metadata" poster="' . esc_url( $fallback_img_url ) . '" class="w-full h-full object-cover">';
		echo '<source src="' . esc_url( $clean_url ) . '" type="video/' . ( false !== stripos( $clean_url, '.webm' ) ? 'webm' : 'mp4' ) . '">';
		echo '</video>';
		echo '</div>';
		return;
	}

	if ( '' !== $clean_url ) {
		$img_url = tattva_normalize_external_image_url( $clean_url );
		echo '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $alt ) . '" width="1200" height="900" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="w-full h-full object-cover object-center transition-transform duration-700 hover:scale-[1.02]">';
	} else {
		tattva_render_theme_image(
			basename( (string) $fallback_img_url ),
			$alt,
			array(
				'class' => 'w-full h-full object-cover object-center transition-transform duration-700 hover:scale-[1.02]',
				'sizes' => '(max-width: 1024px) 100vw, 50vw',
			)
		);
	}
	echo '</div>';
}

/**
 * Devuelve las redes sociales configuradas (Instagram, Facebook, YouTube, LinkedIn; oculta las vacías).
 */
function tattva_get_social_links() {
	$links = array();

	$map = array(
		'instagram' => array(
			'label' => 'Instagram',
			'url'   => get_theme_mod( 'tattva_social_instagram', '' ),
		),
		'facebook'  => array(
			'label' => 'Facebook',
			'url'   => get_theme_mod( 'tattva_social_facebook', '' ),
		),
		'youtube'   => array(
			'label' => 'YouTube',
			'url'   => get_theme_mod( 'tattva_social_youtube', '' ),
		),
		'linkedin'  => array(
			'label' => 'LinkedIn',
			'url'   => get_theme_mod( 'tattva_social_linkedin', '' ),
		),
	);

	foreach ( $map as $key => $item ) {
		$clean = tattva_sanitize_external_url( $item['url'] );
		if ( '' !== $clean ) {
			$links[ $key ] = array(
				'label' => $item['label'],
				'url'   => $clean,
			);
		}
	}

	$wa_url = tattva_whatsapp_url( 'Hola David, te escribo desde Tattva Shala.' );
	if ( '' !== $wa_url ) {
		$links['whatsapp'] = array(
			'label' => 'WhatsApp',
			'url'   => $wa_url,
		);
	}

	return $links;
}

/**
 * Devuelve la URL externa del pilar si fue configurada en Customizer, o cadena vacía para usar imagen local optimizada.
 */
function tattva_get_pillar_external_image_url( $pillar_index ) {
	$raw_url = get_theme_mod( 'tattva_pillar_' . absint( $pillar_index ) . '_image_url', '' );
	if ( ! empty( $raw_url ) ) {
		return tattva_normalize_external_image_url( $raw_url );
	}
	return '';
}

/**
 * Compatibilidad retroactiva con llamadas previas.
 */
function tattva_get_pillar_image_url( $pillar_index, $fallback_filename ) {
	$external = tattva_get_pillar_external_image_url( $pillar_index );
	if ( '' !== $external ) {
		return $external;
	}
	return get_template_directory_uri() . '/assets/images/' . ltrim( (string) $fallback_filename, '/' );
}

/**
 * 10. Carga de módulos especializados.
 */
require_once get_template_directory() . '/inc/admin-gestion-shala.php';
require_once get_template_directory() . '/inc/itinerario-y-ubicacion.php';
require_once get_template_directory() . '/inc/clases-y-libreria.php';
require_once get_template_directory() . '/inc/seo-y-schema.php';