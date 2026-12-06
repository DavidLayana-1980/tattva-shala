<?php

/**
 * Tattva Shala Theme Functions and Definitions
 *
 * @package Tattva_Shala
 * @version 2.0.0
 */

if (! defined('ABSPATH')) {
    exit;
}

define('TATTVA_VERSION', '2.0.0');

/**
 * 1. Configuración base del tema y soportes de WordPress.
 */
function tattva_shala_setup()
{
    load_theme_textdomain('tattva-shala', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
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

    // Tamaños de imagen optimizados para la Bitácora estilo Cereal/Kinfolk.
    add_image_size('tattva-hero', 1920, 1080, true);
    add_image_size('tattva-editorial-wide', 1600, 960, true);
    add_image_size('tattva-editorial-card', 960, 720, true);

    register_nav_menus(
        array(
            'primary' => __('Navegación Principal (Cabecera)', 'tattva-shala'),
            'footer'  => __('Enlaces de Pie de Página', 'tattva-shala'),
        )
    );
}
add_action('after_setup_theme', 'tattva_shala_setup');

/**
 * 2. Enqueue de Google Fonts, Tailwind CSS, GSAP (ScrollTrigger + Draggable) y JS del tema.
 */
function tattva_shala_scripts()
{
    // Tipografías oficiales: Italiana, Cormorant Garamond, Plus Jakarta Sans, Noto Serif Devanagari.
    wp_enqueue_style(
        'tattva-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Italiana&family=Noto+Serif+Devanagari:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap',
        array(),
        null
    );

    // Hoja compilada de Tailwind CSS.
    $tailwind_compiled = get_template_directory() . '/assets/css/tailwind.css';
    if (file_exists($tailwind_compiled)) {
        wp_enqueue_style(
            'tattva-tailwind',
            get_template_directory_uri() . '/assets/css/tailwind.css',
            array('tattva-google-fonts'),
            filemtime($tailwind_compiled)
        );
    }

    // Estilos editoriales y tokens estrictos de Tattva Shala.
    $theme_css = get_template_directory() . '/assets/css/tattva-theme.css';
    wp_enqueue_style(
        'tattva-theme',
        get_template_directory_uri() . '/assets/css/tattva-theme.css',
        array('tattva-google-fonts'),
        file_exists($theme_css) ? filemtime($theme_css) : TATTVA_VERSION
    );

    // GSAP Core + ScrollTrigger + Draggable con carga diferida (defer) para SEO y Core Web Vitals.
    wp_enqueue_script(
        'gsap-core',
        'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
        array(),
        '3.12.5',
        array('in_footer' => true, 'strategy' => 'defer')
    );

    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
        array('gsap-core'),
        '3.12.5',
        array('in_footer' => true, 'strategy' => 'defer')
    );

    wp_enqueue_script(
        'gsap-draggable',
        'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Draggable.min.js',
        array('gsap-core'),
        '3.12.5',
        array('in_footer' => true, 'strategy' => 'defer')
    );

    $theme_js = get_template_directory() . '/assets/js/tattva-shala.js';
    wp_enqueue_script(
        'tattva-shala-js',
        get_template_directory_uri() . '/assets/js/tattva-shala.js',
        array('gsap-core', 'gsap-scrolltrigger', 'gsap-draggable'),
        file_exists($theme_js) ? filemtime($theme_js) : TATTVA_VERSION,
        array('in_footer' => true, 'strategy' => 'defer')
    );

    wp_localize_script(
        'tattva-shala-js',
        'tattvaConfig',
        array(
            'ajaxUrl'        => admin_url('admin-ajax.php'),
            'whatsappNumber' => tattva_get_whatsapp_number(),
            'showPreloader'  => (bool) get_theme_mod('tattva_enable_preloader', true),
        )
    );
}
add_action('wp_enqueue_scripts', 'tattva_shala_scripts');

/**
 * 3. Preconnect a Google Fonts y limpieza de cabecera para rendimiento/SEO.
 */
function tattva_resource_hints($urls, $relation_type)
{
    if ('preconnect' === $relation_type) {
        $urls[] = array('href' => 'https://fonts.googleapis.com');
        $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin' => true);
    }
    return $urls;
}
add_filter('wp_resource_hints', 'tattva_resource_hints', 10, 2);

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');

/**
 * 4. Customizer: Hero Video, WhatsApp de la Shala y Cupos en Tiempo Real.
 */
function tattva_customize_register($wp_customize)
{
    $wp_customize->add_section(
        'tattva_shala_settings',
        array(
            'title'       => __('Tattva Shala — Sede, Video y Cupos', 'tattva-shala'),
            'priority'    => 30,
            'description' => __('Configura el video del Hero, número de WhatsApp y estado de cupos del retiro destacado.', 'tattva-shala'),
        )
    );

    // Activar/Desactivar Preloader Sánscrito.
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
            'label'   => __('Mostrar Preloader Sánscrito al entrar por primera vez', 'tattva-shala'),
            'section' => 'tattva_shala_settings',
            'type'    => 'checkbox',
        )
    );

    // URL de Video MP4 en loop para el Hero.
    $wp_customize->add_setting(
        'tattva_hero_video_url',
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        )
    );
    $wp_customize->add_control(
        'tattva_hero_video_url',
        array(
            'label'       => __('URL del Video MP4 para el Hero Cinemagráfico', 'tattva-shala'),
            'description' => __('Sube un archivo .mp4 optimizado (< 8MB) a Medios y pega su URL aquí.', 'tattva-shala'),
            'section'     => 'tattva_shala_settings',
            'type'        => 'url',
        )
    );

    // Imagen Poster / Fallback del Hero.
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
                'label'   => __('Imagen de Fondo / Poster del Hero', 'tattva-shala'),
                'section' => 'tattva_shala_settings',
            )
        )
    );

    // Número de WhatsApp internacional (sin + ni espacios).
    $wp_customize->add_setting(
        'tattva_whatsapp_number',
        array(
            'default'           => '593990000000',
            'sanitize_callback' => 'tattva_sanitize_phone',
        )
    );
    $wp_customize->add_control(
        'tattva_whatsapp_number',
        array(
            'label'       => __('WhatsApp de la Shala (código país + número)', 'tattva-shala'),
            'description' => __('Ejemplo Ecuador: 593991234567', 'tattva-shala'),
            'section'     => 'tattva_shala_settings',
            'type'        => 'text',
        )
    );

    // Cupos disponibles Retiro Valle Sagrado.
    $wp_customize->add_setting(
        'tattva_retreat_spots_available',
        array(
            'default'           => 3,
            'sanitize_callback' => 'absint',
        )
    );
    $wp_customize->add_control(
        'tattva_retreat_spots_available',
        array(
            'label'   => __('Cupos disponibles (Retiro Valle Sagrado)', 'tattva-shala'),
            'section' => 'tattva_shala_settings',
            'type'    => 'number',
        )
    );

    $wp_customize->add_setting(
        'tattva_retreat_spots_total',
        array(
            'default'           => 14,
            'sanitize_callback' => 'absint',
        )
    );
    $wp_customize->add_control(
        'tattva_retreat_spots_total',
        array(
            'label'   => __('Cupo total máximo (Retiro Valle Sagrado)', 'tattva-shala'),
            'section' => 'tattva_shala_settings',
            'type'    => 'number',
        )
    );
}
add_action('customize_register', 'tattva_customize_register');

/**
 * 5. Registro de categorías base para la Bitácora Editorial al activar el tema.
 */
function tattva_register_default_journal_categories()
{
    if (! term_exists('practica-y-tecnica', 'category')) {
        wp_insert_term(
            'Práctica & Técnica',
            'category',
            array(
                'slug'        => 'practica-y-tecnica',
                'description' => 'Ensayos sobre biomecánica, Ashtanga, Hatha, Bikram, Pranayama y Vipassana.',
            )
        );
    }
    if (! term_exists('en-ruta-y-viajes', 'category')) {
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
add_action('after_switch_theme', 'tattva_register_default_journal_categories');

/**
 * 6. Helpers seguros de plantilla.
 */
function tattva_sanitize_phone($value)
{
    return preg_replace('/[^0-9]/', '', (string) $value);
}

function tattva_get_whatsapp_number()
{
    $num = get_theme_mod('tattva_whatsapp_number', '593990000000');
    return tattva_sanitize_phone($num);
}

function tattva_whatsapp_url($message = '')
{
    $number = tattva_get_whatsapp_number();
    $query  = $message ? '?text=' . rawurlencode($message) : '';
    return esc_url('https://wa.me/' . $number . $query);
}

function tattva_reading_time($post_id = null)
{
    $content    = get_post_field('post_content', $post_id ?: get_the_ID());
    $word_count = str_word_count(wp_strip_all_tags($content));
    $minutes    = max(1, (int) ceil($word_count / 200));
    /* translators: %d: minutes to read */
    return sprintf(_n('%d min de lectura', '%d min de lectura', $minutes, 'tattva-shala'), $minutes);
}
