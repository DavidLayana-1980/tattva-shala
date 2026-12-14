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
	add_editor_style( 'assets/css/editor-style.css' );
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
	add_image_size( 'tattva-editorial-wide', 1600, 0, false );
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
 * Fuentes editoriales y asistente de Google Drive en el editor de bloques (vista previa fiel).
 */
function tattva_enqueue_block_editor_assets() {
	wp_enqueue_style(
		'tattva-editor-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap',
		array(),
		null
	);

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && in_array( $screen->post_type, array( 'post', 'inmersion_shala' ), true ) ) {
		wp_enqueue_script(
			'tattva-editor-drive',
			get_template_directory_uri() . '/assets/js/tattva-editor-drive.js',
			array(),
			tattva_asset_version( 'assets/js/tattva-editor-drive.js' ),
			true
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'tattva_enqueue_block_editor_assets' );

/**
 * Carga el asistente de vista previa de portada Drive y contador SEO también en el editor clásico.
 */
function tattva_enqueue_post_metabox_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->post_type, array( 'post', 'inmersion_shala' ), true ) ) {
		return;
	}
	wp_enqueue_script(
		'tattva-editor-drive',
		get_template_directory_uri() . '/assets/js/tattva-editor-drive.js',
		array(),
		tattva_asset_version( 'assets/js/tattva-editor-drive.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'tattva_enqueue_post_metabox_assets' );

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
		__( 'Bitácora · Subtítulo, Portada HD (Google Drive), Ubicación y SEO', 'tattva-shala' ),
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
 * Meta Box unificado de Bitácora: Subtítulo, Ubicación, Portada Google Drive con vista previa fiel y SEO.
 */
function tattva_render_post_external_media_metabox( $post ) {
	wp_nonce_field( 'tattva_save_post_external_media', 'tattva_post_external_media_nonce' );

	$subtitle      = get_post_meta( $post->ID, '_tattva_post_subtitle', true );
	$location      = get_post_meta( $post->ID, '_tattva_post_location', true );
	$cover_url     = get_post_meta( $post->ID, '_tattva_external_cover_url', true );
	$cover_caption = get_post_meta( $post->ID, '_tattva_external_cover_caption', true );
	$cover_alt     = get_post_meta( $post->ID, '_tattva_external_cover_alt', true );
	$seo_title     = get_post_meta( $post->ID, '_tattva_seo_title', true );
	$seo_desc      = get_post_meta( $post->ID, '_tattva_seo_description', true );
	$seo_keywords  = get_post_meta( $post->ID, '_tattva_seo_keywords', true );
	$preview       = tattva_get_post_cover_url( $post->ID, 'tattva-editorial-wide' );
	$fallback_prev = tattva_get_gdrive_fallback_url( $cover_url );
	?>
	<div class="tattva-post-metabox" style="padding-top:4px;">
		<p class="description" style="margin:0 0 14px;padding:10px 12px;background:#f4f1ea;border-left:3px solid #86552e;color:#1c2226;">
			<strong>Imágenes de Google Drive directamente en el texto:</strong> puedes pegar el enlace compartido de cualquier foto de Google Drive en una línea nueva dentro del artículo (o <code>URL | Pie de foto</code>) y se convertirá automáticamente en fotografía HD sin recortar fotos verticales. Asegúrate de compartir el archivo en Drive como <em>«Cualquier persona con el enlace»</em>.
		</p>

		<table class="form-table" role="presentation" style="margin-top:0;">
			<tr>
				<th><label for="tattva_post_subtitle"><?php esc_html_e( 'Subtítulo / Bajada editorial', 'tattva-shala' ); ?></label></th>
				<td>
					<input type="text" id="tattva_post_subtitle" name="tattva_post_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="large-text" placeholder="Ej. Apuntes de práctica matinal y silencio frente al Ganges.">
					<p class="description">Aparece en cursiva debajo del título principal. Si lo dejas vacío, el tema usará el extracto si existe.</p>
				</td>
			</tr>
			<tr>
				<th><label for="tattva_post_location"><?php esc_html_e( 'Ubicación / Crónica', 'tattva-shala' ); ?></label></th>
				<td>
					<input type="text" id="tattva_post_location" name="tattva_post_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" placeholder="Rishikesh, India / Guayaquil, Ecuador">
					<p class="description">Opcional. Se muestra en la cabecera del artículo y enriquece los datos estructurados de lugar.</p>
				</td>
			</tr>
			<tr>
				<th><label for="tattva_external_cover_url"><?php esc_html_e( 'Portada HD (Google Drive o URL)', 'tattva-shala' ); ?></label></th>
				<td>
					<input type="url" id="tattva_external_cover_url" name="tattva_external_cover_url" value="<?php echo esc_url( $cover_url ); ?>" class="large-text" placeholder="Pega aquí el enlace compartido de Google Drive (view?usp=sharing, uc?id=...) o CDN">
					<p class="description">Respeta la proporción original (horizontal o vertical sin recortes). Si lo dejas vacío, se usa la Imagen Destacada de WordPress.</p>
					<div id="tattva-cover-preview-box" style="margin-top:12px;<?php echo empty( $preview ) ? 'display:none;' : ''; ?>">
						<div style="display:inline-flex;align-items:center;justify-content:center;background:#ebe6dc;border:1px solid rgba(28,34,38,0.15);padding:8px;max-width:360px;">
							<img
								id="tattva-cover-preview-img"
								src="<?php echo esc_url( $preview ); ?>"
								data-fallback="<?php echo esc_url( $fallback_prev ); ?>"
								alt=""
								referrerpolicy="no-referrer"
								style="max-height:220px;max-width:100%;width:auto;height:auto;object-fit:contain;display:block;"
							>
						</div>
						<p id="tattva-cover-preview-meta" class="description" style="margin-top:6px;"></p>
						<p id="tattva-cover-preview-error" style="display:none;margin-top:6px;padding:8px 10px;background:#fcf0f1;border-left:3px solid #d63638;color:#1c2226;font-size:12px;"></p>
					</div>
				</td>
			</tr>
			<tr>
				<th><label for="tattva_external_cover_caption"><?php esc_html_e( 'Pie de foto de portada', 'tattva-shala' ); ?></label></th>
				<td>
					<input type="text" id="tattva_external_cover_caption" name="tattva_external_cover_caption" value="<?php echo esc_attr( $cover_caption ); ?>" class="large-text" placeholder="Fig. 1 — Luz matinal sobre el puente Lakshman Jhula.">
				</td>
			</tr>
			<tr>
				<th><label for="tattva_external_cover_alt"><?php esc_html_e( 'Texto alternativo (alt) de portada', 'tattva-shala' ); ?></label></th>
				<td>
					<input type="text" id="tattva_external_cover_alt" name="tattva_external_cover_alt" value="<?php echo esc_attr( $cover_alt ); ?>" class="large-text" placeholder="Opcional: describe la escena para buscadores y lectores de pantalla">
					<p class="description">Si queda vacío, el tema genera un <code>alt</code> descriptivo limpio usando el pie de foto, subtítulo o título.</p>
				</td>
			</tr>
		</table>

		<details style="margin-top:12px;padding:12px 14px;background:#faf9f7;border:1px solid #dcdcde;" <?php echo ( '' !== $seo_title || '' !== $seo_desc || '' !== $seo_keywords ) ? 'open' : ''; ?>>
			<summary style="cursor:pointer;font-weight:600;color:#1c2226;">
				<?php esc_html_e( 'SEO y metadatos para buscadores y redes (opcional · automático si se deja vacío)', 'tattva-shala' ); ?>
			</summary>
			<table class="form-table" role="presentation" style="margin-top:8px;">
				<tr>
					<th><label for="tattva_seo_title"><?php esc_html_e( 'Título SEO personalizado', 'tattva-shala' ); ?></label></th>
					<td>
						<input type="text" id="tattva_seo_title" name="tattva_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" class="large-text" maxlength="120" placeholder="Opcional: si se deja vacío usa el título del artículo">
						<p class="description"><span id="tattva-seo-title-count">0</span> / 60 caracteres recomendados.</p>
					</td>
				</tr>
				<tr>
					<th><label for="tattva_seo_description"><?php esc_html_e( 'Meta descripción SEO', 'tattva-shala' ); ?></label></th>
					<td>
						<textarea id="tattva_seo_description" name="tattva_seo_description" rows="2" class="large-text" maxlength="220" placeholder="Resumen claro que aparece en Google y al compartir el enlace en WhatsApp/redes..."><?php echo esc_textarea( $seo_desc ); ?></textarea>
						<p class="description"><span id="tattva-seo-desc-count">0</span> / 155 caracteres recomendados. Si queda vacía, se toma del subtítulo o inicio del ensayo.</p>
					</td>
				</tr>
				<tr>
					<th><label for="tattva_seo_keywords"><?php esc_html_e( 'Palabras clave / temas', 'tattva-shala' ); ?></label></th>
					<td>
						<input type="text" id="tattva_seo_keywords" name="tattva_seo_keywords" value="<?php echo esc_attr( $seo_keywords ); ?>" class="large-text" placeholder="Ej. crónica de viaje India, Rishikesh, pranayama, práctica diaria">
						<p class="description">Separadas por comas. Complementa las <strong>Etiquetas</strong> de la barra lateral en los datos estructurados (Schema.org).</p>
					</td>
				</tr>
			</table>
		</details>
	</div>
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

	if ( isset( $_POST['tattva_post_subtitle'] ) ) {
		update_post_meta( $post_id, '_tattva_post_subtitle', sanitize_text_field( wp_unslash( $_POST['tattva_post_subtitle'] ) ) );
	}
	if ( isset( $_POST['tattva_external_cover_url'] ) ) {
		update_post_meta( $post_id, '_tattva_external_cover_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_external_cover_url'] ) ) );
	}
	if ( isset( $_POST['tattva_external_cover_caption'] ) ) {
		update_post_meta( $post_id, '_tattva_external_cover_caption', sanitize_text_field( wp_unslash( $_POST['tattva_external_cover_caption'] ) ) );
	}
	if ( isset( $_POST['tattva_external_cover_alt'] ) ) {
		update_post_meta( $post_id, '_tattva_external_cover_alt', sanitize_text_field( wp_unslash( $_POST['tattva_external_cover_alt'] ) ) );
	}
	if ( isset( $_POST['tattva_post_location'] ) ) {
		update_post_meta( $post_id, '_tattva_post_location', sanitize_text_field( wp_unslash( $_POST['tattva_post_location'] ) ) );
	}
	if ( isset( $_POST['tattva_seo_title'] ) ) {
		update_post_meta( $post_id, '_tattva_seo_title', sanitize_text_field( wp_unslash( $_POST['tattva_seo_title'] ) ) );
	}
	if ( isset( $_POST['tattva_seo_description'] ) ) {
		update_post_meta( $post_id, '_tattva_seo_description', sanitize_textarea_field( wp_unslash( $_POST['tattva_seo_description'] ) ) );
	}
	if ( isset( $_POST['tattva_seo_keywords'] ) ) {
		update_post_meta( $post_id, '_tattva_seo_keywords', sanitize_text_field( wp_unslash( $_POST['tattva_seo_keywords'] ) ) );
	}

	if ( 'publish' === get_post_status( $post_id ) && function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'post saved' );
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
 * Detecta si una URL corresponde a Google Drive o su CDN directa de archivos.
 */
function tattva_is_gdrive_url( $url ) {
	$decoded = html_entity_decode( trim( (string) $url ), ENT_QUOTES, 'UTF-8' );
	if ( '' === $decoded ) {
		return false;
	}
	return (bool) preg_match( '#^https?://(?:drive\.google\.com|drive\.usercontent\.google\.com|docs\.google\.com/uc|lh3\.googleusercontent\.com/d/)#i', $decoded );
}

/**
 * Extrae el ID de archivo de cualquier formato de enlace compartido de Google Drive.
 * Soporta: /file/d/ID/view?usp=sharing, /u/0/file/d/ID, open?id=ID, uc?export=view&id=ID,
 * thumbnail?id=ID, drive.usercontent.google.com/download?id=ID y lh3.googleusercontent.com/d/ID.
 */
function tattva_extract_gdrive_id( $url ) {
	$decoded = html_entity_decode( trim( (string) $url ), ENT_QUOTES, 'UTF-8' );
	if ( '' === $decoded ) {
		return '';
	}
	if ( preg_match( '#lh3\.googleusercontent\.com/d/([a-zA-Z0-9_-]{10,})#i', $decoded, $matches ) ) {
		return $matches[1];
	}
	if ( preg_match( '#/(?:u/\d+/)?file/d/([a-zA-Z0-9_-]{10,})#i', $decoded, $matches ) ) {
		return $matches[1];
	}
	if ( preg_match( '#[?&]id=([a-zA-Z0-9_-]{10,})#i', $decoded, $matches ) ) {
		return $matches[1];
	}
	return '';
}

/**
 * Genera la URL de respaldo de Google Drive (thumbnail HD) para tolerancia a fallos.
 */
function tattva_get_gdrive_fallback_url( $url ) {
	if ( ! tattva_is_gdrive_url( $url ) ) {
		return '';
	}
	$file_id = tattva_extract_gdrive_id( $url );
	if ( '' === $file_id ) {
		return '';
	}
	return 'https://drive.google.com/thumbnail?id=' . rawurlencode( $file_id ) . '&sz=w2000';
}

/**
 * Convierte enlaces de Google Drive o GitHub blob en URLs directas HD sin compresión WP.
 */
function tattva_normalize_external_image_url( $url ) {
	$decoded = html_entity_decode( trim( (string) $url ), ENT_QUOTES, 'UTF-8' );
	$url     = tattva_sanitize_external_url( $decoded );
	if ( '' === $url ) {
		return '';
	}

	if ( tattva_is_gdrive_url( $url ) ) {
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
 * Devuelve el subtítulo editorial del artículo (prioriza el campo dedicado y respalda con extracto).
 */
function tattva_get_post_subtitle( $post_id = null ) {
	$post_id  = $post_id ?: get_the_ID();
	$subtitle = trim( (string) get_post_meta( $post_id, '_tattva_post_subtitle', true ) );
	if ( '' !== $subtitle ) {
		return $subtitle;
	}
	if ( has_excerpt( $post_id ) ) {
		return trim( wp_strip_all_tags( (string) get_the_excerpt( $post_id ) ) );
	}
	return '';
}

/**
 * Construye un atributo alt descriptivo y limpio a partir de alt manual, pie de foto, subtítulo, ubicación o título.
 */
function tattva_build_editorial_alt( $post_id = null, $caption = '', $custom_alt = '' ) {
	$post_id    = $post_id ?: get_the_ID();
	$custom_alt = trim( wp_strip_all_tags( (string) $custom_alt ) );
	if ( '' !== $custom_alt ) {
		return $custom_alt;
	}

	$caption = trim( wp_strip_all_tags( (string) $caption ) );
	if ( '' !== $caption ) {
		$clean_caption = trim( preg_replace( '/^Fig\.?\s*\d+\s*[—–\-:]\s*/iu', '', $caption ) );
		return '' !== $clean_caption ? $clean_caption : $caption;
	}

	$title    = trim( wp_strip_all_tags( (string) get_the_title( $post_id ) ) );
	$location = trim( (string) get_post_meta( $post_id, '_tattva_post_location', true ) );
	$subtitle = tattva_get_post_subtitle( $post_id );

	if ( '' !== $title && '' !== $location ) {
		return $title . ' — ' . $location;
	}
	if ( '' !== $title && '' !== $subtitle ) {
		return $title . ' — ' . wp_trim_words( $subtitle, 14, '' );
	}
	return '' !== $title ? $title : 'Fotografía editorial — Tattva Shala';
}

/**
 * Devuelve el texto alternativo (alt) limpio para la portada del artículo.
 */
function tattva_get_post_cover_alt( $post_id = null ) {
	$post_id    = $post_id ?: get_the_ID();
	$custom_alt = get_post_meta( $post_id, '_tattva_external_cover_alt', true );
	$caption    = get_post_meta( $post_id, '_tattva_external_cover_caption', true );

	if ( '' === trim( (string) $custom_alt ) && has_post_thumbnail( $post_id ) ) {
		$thumb_id   = get_post_thumbnail_id( $post_id );
		$thumb_alt  = trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) );
		$custom_alt = $thumb_alt;
		if ( '' === trim( (string) $caption ) ) {
			$caption = get_the_post_thumbnail_caption( $post_id );
		}
	}

	return tattva_build_editorial_alt( $post_id, $caption, $custom_alt );
}

/**
 * Devuelve la URL de respaldo para la portada del artículo si proviene de Google Drive.
 */
function tattva_get_post_cover_fallback_url( $post_id = null ) {
	$post_id      = $post_id ?: get_the_ID();
	$external_url = get_post_meta( $post_id, '_tattva_external_cover_url', true );
	if ( ! empty( $external_url ) ) {
		return tattva_get_gdrive_fallback_url( $external_url );
	}
	$plugin_url = tattva_get_third_party_external_image_url( $post_id );
	if ( ! empty( $plugin_url ) ) {
		return tattva_get_gdrive_fallback_url( $plugin_url );
	}
	return '';
}

/**
 * Comprueba si una URL externa corresponde a una fotografía renderizable (Drive, CDN o extensión de imagen).
 */
function tattva_is_external_image_candidate( $raw_url ) {
	$decoded = html_entity_decode( trim( (string) $raw_url ), ENT_QUOTES, 'UTF-8' );
	if ( '' === $decoded || (bool) preg_match( '/\.pdf(\?.*)?$/i', $decoded ) ) {
		return false;
	}
	return (bool) preg_match( '/\.(jpe?g|png|webp|avif|gif)(\?.*)?$/i', $decoded )
		|| tattva_is_gdrive_url( $decoded )
		|| false !== strpos( $decoded, 'cdn.jsdelivr.net' );
}

/**
 * Construye una figura editorial estandarizada con soporte de respaldo Google Drive y alt automático.
 */
function tattva_build_editorial_figure_html( $raw_url, $caption = '', $custom_alt = '', $post_id = null ) {
	$hd_url = tattva_normalize_external_image_url( $raw_url );
	if ( '' === $hd_url ) {
		return '';
	}

	$fallback = tattva_get_gdrive_fallback_url( $raw_url );
	$alt_text = tattva_build_editorial_alt( $post_id, $caption, $custom_alt );
	$caption  = trim( (string) $caption );

	$fb_attr = '' !== $fallback ? ' data-tattva-drive-fallback="' . esc_url( $fallback ) . '"' : '';
	$html    = '<figure class="tattva-editorial-figure">';
	$html   .= '<div class="tattva-editorial-media-frame">';
	$html   .= sprintf(
		'<img src="%s" alt="%s" loading="lazy" decoding="async" referrerpolicy="no-referrer" data-tattva-editorial-img="1"%s>',
		esc_url( $hd_url ),
		esc_attr( $alt_text ),
		$fb_attr
	);
	$html   .= '</div>';
	if ( '' !== $caption ) {
		$html .= '<figcaption>' . esc_html( $caption ) . '</figcaption>';
	}
	$html .= '</figure>';

	return $html;
}

/**
 * Filtro editorial sobre the_content:
 * - Convierte enlaces de Google Drive pegados directamente (en texto plano, con "| Pie", o autolink <a>).
 * - Normaliza imágenes, hereda alt desde figcaption o contexto y añade respaldo ante fallos de Drive.
 * - Degrada cualquier <h1> accidental en el cuerpo a <h2> para mantener jerarquía SEO limpia.
 * - Mantiene videos centrados (horizontales 16:9 y verticales 9:16).
 */
function tattva_enhance_external_editorial_media( $content ) {
	if ( is_admin() || ! is_singular( array( 'post', 'inmersion_shala' ) ) ) {
		return $content;
	}

	$post_id = get_the_ID();

	// 1. Mantener H1 único en el título del artículo (cualquier H1 accidental en el cuerpo pasa a H2).
	$content = preg_replace( '#<h1(\b[^>]*)>#i', '<h2$1>', $content );
	$content = preg_replace( '#</h1>#i', '</h2>', $content );

	// 2. Párrafos con enlace autogenerado (<p><a href="URL">texto</a> [| pie]</p>) de Google Drive o imagen directa.
	$content = preg_replace_callback(
		'#<p(?:\s+[^>]*)?>\s*<a\b[^>]*href=(["\'])(https?://[^"\']+)\1[^>]*>(.*?)</a>(?:\s*\|\s*([^<]+))?\s*</p>#is',
		function ( $matches ) use ( $post_id ) {
			$raw_url = html_entity_decode( $matches[2], ENT_QUOTES, 'UTF-8' );
			if ( ! tattva_is_external_image_candidate( $raw_url ) ) {
				return $matches[0];
			}
			$link_text = trim( wp_strip_all_tags( $matches[3] ) );
			$pipe_cap  = isset( $matches[4] ) ? trim( wp_strip_all_tags( $matches[4] ) ) : '';
			$caption   = '' !== $pipe_cap ? $pipe_cap : ( ( '' !== $link_text && ! preg_match( '#^https?://#i', $link_text ) ) ? $link_text : '' );
			$figure    = tattva_build_editorial_figure_html( $raw_url, $caption, '', $post_id );
			return '' !== $figure ? $figure : $matches[0];
		},
		$content
	);

	// 3. Párrafos con URL suelta o "URL | Pie de foto" pegada directamente en el texto.
	$content = preg_replace_callback(
		'#<p(?:\s+[^>]*)?>\s*(https?://[^\s<]+)(?:\s*\|\s*([^<]+))?\s*</p>#i',
		function ( $matches ) use ( $post_id ) {
			$raw_url = html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' );
			if ( ! tattva_is_external_image_candidate( $raw_url ) ) {
				return $matches[0];
			}
			$caption = isset( $matches[2] ) ? trim( wp_strip_all_tags( html_entity_decode( $matches[2], ENT_QUOTES, 'UTF-8' ) ) ) : '';
			$figure  = tattva_build_editorial_figure_html( $raw_url, $caption, '', $post_id );
			return '' !== $figure ? $figure : $matches[0];
		},
		$content
	);

	// 4. En <figure>: detectar orientación en servidor para imágenes locales (wp-image-ID) y heredar alt desde <figcaption>.
	$content = preg_replace_callback(
		'#<figure\b[^>]*>.*?</figure>#is',
		function ( $matches ) use ( $post_id ) {
			$figure_html = $matches[0];

			// 4a. Si la imagen es un adjunto de WordPress (wp-image-123), añadir clase de orientación sin esperar a JS.
			if ( preg_match( '/\bwp-image-(\d+)\b/i', $figure_html, $id_match ) ) {
				$att_id   = absint( $id_match[1] );
				$att_meta = $att_id ? wp_get_attachment_metadata( $att_id ) : false;
				if ( is_array( $att_meta ) && ! empty( $att_meta['width'] ) && ! empty( $att_meta['height'] ) ) {
					$w     = (int) $att_meta['width'];
					$h     = (int) $att_meta['height'];
					$ratio = $w / max( 1, $h );
					if ( $w < 420 && $h < 420 ) {
						$orient = 'tattva-orient-small';
					} elseif ( $ratio >= 1.05 ) {
						$orient = 'tattva-orient-landscape';
					} elseif ( $ratio >= 0.92 ) {
						$orient = 'tattva-orient-square';
					} elseif ( $ratio >= 0.62 ) {
						$orient = 'tattva-orient-portrait';
					} else {
						$orient = 'tattva-orient-portrait-tall';
					}

					if ( false === strpos( $figure_html, 'tattva-orient-' ) ) {
						if ( preg_match( '/^<figure\b[^>]*class=(["\'])(.*?)\1/i', $figure_html ) ) {
							$figure_html = preg_replace( '/^(<figure\b[^>]*class=["\'][^"\']*)(["\'])/i', '$1 ' . $orient . '$2', $figure_html, 1 );
						} else {
							$figure_html = preg_replace( '/^<figure\b/i', '<figure class="' . $orient . '"', $figure_html, 1 );
						}
					}
				}
			}

			// 4b. Si tiene <figcaption> pero <img> trae alt="" vacío o sin alt, heredar el pie como alt.
			$caption = '';
			if ( preg_match( '#<figcaption\b[^>]*>(.*?)</figcaption>#is', $figure_html, $cm ) ) {
				$caption = trim( wp_strip_all_tags( html_entity_decode( $cm[1], ENT_QUOTES, 'UTF-8' ) ) );
			}
			if ( '' === $caption ) {
				return $figure_html;
			}
			$smart_alt = tattva_build_editorial_alt( $post_id, $caption );
			return preg_replace_callback(
				'#<img\b[^>]*>#i',
				function ( $im ) use ( $smart_alt ) {
					$tag = $im[0];
					if ( preg_match( '/\balt=(["\'])\s*\1/i', $tag ) ) {
						return preg_replace( '/\balt=(["\'])\s*\1/i', 'alt="' . esc_attr( $smart_alt ) . '"', $tag, 1 );
					}
					if ( false === stripos( $tag, 'alt=' ) ) {
						return preg_replace( '/<img\b/i', '<img alt="' . esc_attr( $smart_alt ) . '"', $tag, 1 );
					}
					return $tag;
				},
				$figure_html,
				1
			);
		},
		$content
	);

	// 5. Normalizar todos los <img> (Drive/GitHub HD, respaldo Drive, orientación adaptable y alt seguro).
	$content = preg_replace_callback(
		'#<img\s+([^>]*?)src=(["\'])(https?://[^"\']+)\2([^>]*)>#i',
		function ( $matches ) use ( $post_id ) {
			$raw_src = html_entity_decode( $matches[3], ENT_QUOTES, 'UTF-8' );
			$hd_url  = tattva_normalize_external_image_url( $raw_src );
			if ( empty( $hd_url ) ) {
				return $matches[0];
			}

			$attrs = trim( $matches[1] . ' ' . $matches[4] );
			$attrs = preg_replace( '/\s*(width|height)=["\'][^"\']*["\']/i', '', $attrs );

			if ( preg_match( '/\balt=(["\'])\s*\1/i', $attrs ) ) {
				$attrs = preg_replace( '/\balt=(["\'])\s*\1/i', 'alt="' . esc_attr( tattva_build_editorial_alt( $post_id ) ) . '"', $attrs, 1 );
			} elseif ( false === stripos( $attrs, 'alt=' ) ) {
				$attrs .= ' alt="' . esc_attr( tattva_build_editorial_alt( $post_id ) ) . '"';
			}

			if ( false === stripos( $attrs, 'referrerpolicy=' ) ) {
				$attrs .= ' referrerpolicy="no-referrer"';
			}
			if ( false === stripos( $attrs, 'loading=' ) ) {
				$attrs .= ' loading="lazy" decoding="async"';
			}
			if ( false === stripos( $attrs, 'data-tattva-editorial-img=' ) ) {
				$attrs .= ' data-tattva-editorial-img="1"';
			}

			$fallback = tattva_get_gdrive_fallback_url( $raw_src );
			if ( '' !== $fallback && false === stripos( $attrs, 'data-tattva-drive-fallback=' ) ) {
				$attrs .= ' data-tattva-drive-fallback="' . esc_url( $fallback ) . '"';
			}

			return sprintf( '<img src="%s" %s>', esc_url( $hd_url ), trim( $attrs ) );
		},
		$content
	);

	// 6. Videos embebidos responsivos (16:9 y verticales 9:16).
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
function tattva_format_substack_body( $raw_text, $fallback_title = '' ) {
	$raw_text = str_replace( array( "\r\n", "\r" ), "\n", trim( (string) $raw_text ) );
	$blocks   = preg_split( "/\n{2,}/", $raw_text );
	$html     = array();

	foreach ( $blocks as $block ) {
		$block = trim( $block );
		if ( '' === $block ) {
			continue;
		}

		// Separador editorial de escena (--- o ***).
		if ( preg_match( '/^(\-{3,}|\*{3,})$/', $block ) ) {
			$html[] = '<hr>';
			continue;
		}

		// Imagen en sintaxis Markdown: ![Pie | Alt opcional](URL) o ![Pie](URL).
		if ( preg_match( '/^!\[(.*?)\]\((https?:\/\/[^\s)]+)\)$/', $block, $m ) ) {
			$raw_label = sanitize_text_field( $m[1] );
			$caption   = $raw_label;
			$alt_text  = '';
			if ( false !== strpos( $raw_label, '|' ) ) {
				$parts    = array_map( 'trim', explode( '|', $raw_label, 2 ) );
				$caption  = $parts[0];
				$alt_text = $parts[1];
			}
			$img_url  = tattva_normalize_external_image_url( $m[2] );
			$fallback = tattva_get_gdrive_fallback_url( $m[2] );
			if ( ! empty( $img_url ) ) {
				$final_alt = '' !== $alt_text ? $alt_text : ( '' !== $caption ? $caption : ( '' !== $fallback_title ? $fallback_title : 'Fotografía editorial — Tattva Shala' ) );
				$fb_attr   = '' !== $fallback ? ' data-tattva-drive-fallback="' . esc_url( $fallback ) . '"' : '';
				$fig       = '<figure class="tattva-editorial-figure"><div class="tattva-editorial-media-frame">';
				$fig      .= '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $final_alt ) . '" loading="lazy" decoding="async" referrerpolicy="no-referrer" data-tattva-editorial-img="1"' . $fb_attr . '>';
				$fig      .= '</div>';
				if ( '' !== $caption ) {
					$fig .= '<figcaption>' . esc_html( $caption ) . '</figcaption>';
				}
				$fig   .= '</figure>';
				$html[] = $fig;
				continue;
			}
		}

		// URL directa de Google Drive o imagen externa pegada sola (con pie opcional "URL | Pie de foto").
		if ( preg_match( '#^(https?://[^\s]+)(?:\s*\|\s*(.+))?$#i', $block, $m ) && tattva_is_external_image_candidate( $m[1] ) ) {
			$img_url  = tattva_normalize_external_image_url( $m[1] );
			$fallback = tattva_get_gdrive_fallback_url( $m[1] );
			$caption  = isset( $m[2] ) ? sanitize_text_field( trim( $m[2] ) ) : '';
			if ( ! empty( $img_url ) ) {
				$final_alt = '' !== $caption ? $caption : ( '' !== $fallback_title ? $fallback_title : 'Fotografía editorial — Tattva Shala' );
				$fb_attr   = '' !== $fallback ? ' data-tattva-drive-fallback="' . esc_url( $fallback ) . '"' : '';
				$fig       = '<figure class="tattva-editorial-figure"><div class="tattva-editorial-media-frame">';
				$fig      .= '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $final_alt ) . '" loading="lazy" decoding="async" referrerpolicy="no-referrer" data-tattva-editorial-img="1"' . $fb_attr . '>';
				$fig      .= '</div>';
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
		// Tanto ## como # accidental se renderizan como <h2> para mantener un único H1 en el título.
		if ( preg_match( '/^#{1,2}\s+(.+)$/', $block, $m ) ) {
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
	$cover_alt     = isset( $_POST['article_cover_alt'] ) ? sanitize_text_field( wp_unslash( $_POST['article_cover_alt'] ) ) : '';
	$tags_raw      = isset( $_POST['article_tags'] ) ? sanitize_text_field( wp_unslash( $_POST['article_tags'] ) ) : '';
	$seo_title     = isset( $_POST['article_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['article_seo_title'] ) ) : '';
	$seo_desc      = isset( $_POST['article_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['article_seo_description'] ) ) : '';
	$seo_keywords  = isset( $_POST['article_seo_keywords'] ) ? sanitize_text_field( wp_unslash( $_POST['article_seo_keywords'] ) ) : '';
	$action_mode   = isset( $_POST['publish_mode'] ) && 'draft' === $_POST['publish_mode'] ? 'draft' : 'publish';

	if ( '' === $title || '' === trim( (string) $body_raw ) ) {
		wp_safe_redirect( add_query_arg( array( 'studio_notice' => 'missing_fields', 'tab' => 'ensayo' ), $redirect_url ) );
		exit;
	}

	$cat_term = get_category_by_slug( $category_slug );
	$cat_ids  = $cat_term ? array( (int) $cat_term->term_id ) : array();
	$tags_arr = '' !== $tags_raw ? array_values( array_filter( array_map( 'trim', explode( ',', $tags_raw ) ) ) ) : array();

	$post_id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => $action_mode,
			'post_title'    => $title,
			'post_excerpt'  => $subtitle,
			'post_content'  => tattva_format_substack_body( $body_raw, $title ),
			'post_author'   => get_current_user_id(),
			'post_category' => $cat_ids,
			'tags_input'    => $tags_arr,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( array( 'studio_notice' => 'error', 'tab' => 'ensayo' ), $redirect_url ) );
		exit;
	}

	if ( '' !== $subtitle ) {
		update_post_meta( $post_id, '_tattva_post_subtitle', $subtitle );
	}
	if ( '' !== $cover_url ) {
		update_post_meta( $post_id, '_tattva_external_cover_url', $cover_url );
	}
	if ( '' !== $cover_caption ) {
		update_post_meta( $post_id, '_tattva_external_cover_caption', $cover_caption );
	}
	if ( '' !== $cover_alt ) {
		update_post_meta( $post_id, '_tattva_external_cover_alt', $cover_alt );
	}
	if ( '' !== $location ) {
		update_post_meta( $post_id, '_tattva_post_location', $location );
	}
	if ( '' !== $seo_title ) {
		update_post_meta( $post_id, '_tattva_seo_title', $seo_title );
	}
	if ( '' !== $seo_desc ) {
		update_post_meta( $post_id, '_tattva_seo_description', $seo_desc );
	}
	if ( '' !== $seo_keywords ) {
		update_post_meta( $post_id, '_tattva_seo_keywords', $seo_keywords );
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

/**
 * Cuenta palabras respetando tildes, ñ y caracteres Unicode en español.
 */
function tattva_count_words_unicode( $text ) {
	$clean = trim( wp_strip_all_tags( strip_shortcodes( (string) $text ) ) );
	if ( '' === $clean ) {
		return 0;
	}
	$words = preg_split( '/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY );
	return is_array( $words ) ? count( $words ) : 0;
}

function tattva_reading_time( $post_id = null ) {
	$content    = get_post_field( 'post_content', $post_id ?: get_the_ID() );
	$word_count = tattva_count_words_unicode( $content );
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