<?php
/**
 * Funciones principales de Tattva Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function tattva_shala_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

    register_nav_menus( array(
        'primary' => __( 'Menú Principal', 'tattva-shala' ),
        'footer'  => __( 'Menú Pie de Página', 'tattva-shala' ),
    ) );
}
add_action( 'after_setup_theme', 'tattva_shala_setup' );

function tattva_shala_enqueue_assets() {
    // Tipografías editoriales: Italiana (Logo) + Cormorant Garamond (Titulares) + Plus Jakarta Sans (Cuerpo)
    wp_enqueue_style(
        'tattva-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Italiana&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap',
        array(),
        null
    );

    // Estilos compilados de Tailwind CSS
    $css_version = file_exists( get_template_directory() . '/assets/css/main.css' )
        ? filemtime( get_template_directory() . '/assets/css/main.css' )
        : '1.0.0';

    wp_enqueue_style(
        'tattva-main-css',
        get_template_directory_uri() . '/assets/css/main.css',
        array( 'tattva-fonts' ),
        $css_version
    );

    // Librerías de animación desde CDN (GSAP + ScrollTrigger + Draggable + Lenis)
    wp_enqueue_script( 'lenis', 'https://unpkg.com/lenis@1.1.13/dist/lenis.min.js', array(), '1.1.13', true );
    wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
    wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'gsap' ), '3.12.5', true );
    wp_enqueue_script( 'gsap-draggable', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/Draggable.min.js', array( 'gsap' ), '3.12.5', true );

    // Script principal del tema (Ahora sí encolado correctamente)
    $js_version = file_exists( get_template_directory() . '/assets/js/main.js' )
        ? filemtime( get_template_directory() . '/assets/js/main.js' )
        : '1.0.0';

    wp_enqueue_script(
        'tattva-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array( 'lenis', 'gsap', 'gsap-scrolltrigger', 'gsap-draggable' ),
        $js_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'tattva_shala_enqueue_assets' );