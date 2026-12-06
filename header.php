<?php

/**
 * Header Template — Tattva Shala
 * Incluye Preloader Sánscrito inicial (Yoga Sūtra I.2 & Śiva Ādi Yogī) y Barra de Navegación de 3 zonas.
 *
 * @package Tattva_Shala
 */

if (! defined('ABSPATH')) {
    exit;
}

$is_front          = is_front_page();
$preloader_enabled = $is_front && get_theme_mod('tattva_enable_preloader', true);
$whatsapp_reserve  = tattva_whatsapp_url('Hola David, quisiera consultar horarios y reservar mi práctica en Tattva Shala Guayaquil.');
?>
<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-[#F4F1EA] text-[#1C2226] antialiased selection:bg-[#B8865B]/25 selection:text-[#1C2226]'); ?>>
    <?php wp_body_open(); ?>

    <?php if ($preloader_enabled) : ?>
        <div
            id="tattva-preloader"
            data-preloader
            role="status"
            aria-live="polite"
            aria-label="<?php esc_attr_e('Cargando Tattva Shala', 'tattva-shala'); ?>"
            class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-[#F4F1EA] px-6 text-center">
            <div class="max-w-xl w-full flex flex-col items-center">
                <p data-preloader-devanagari lang="sa" class="font-devanagari text-2xl sm:text-3xl md:text-4xl text-[#1C2226] tracking-wide leading-relaxed opacity-0">
                    योगश्चित्तवृत्तिनीरोधः
                </p>
                <p data-preloader-translit class="font-editorial italic text-xl sm:text-2xl md:text-[1.75rem] text-[#1C2226]/90 mt-4 font-normal tracking-wide opacity-0">
                    Yogaś citta-vṛtti-nirodhaḥ
                </p>
                <div data-preloader-rule class="w-20 h-px bg-[#B8865B] my-6 origin-center scale-x-0" aria-hidden="true"></div>
                <p data-preloader-lineage class="text-xs sm:text-[13px] tracking-[0.14em] text-[#526670] opacity-0">
                    Yoga Sūtra I.2 · En honor a Śiva, Ādi Yogī
                </p>
            </div>

            <button
                type="button"
                data-preloader-skip
                class="absolute bottom-8 text-xs tracking-[0.14em] text-[#526670] hover:text-[#1C2226] transition-colors py-2 px-4 whitespace-nowrap cursor-pointer">
                <?php esc_html_e('Entrar a la Shala', 'tattva-shala'); ?>
            </button>
        </div>
    <?php endif; ?>

    <header
        id="site-header"
        data-site-header
        data-transparent="<?php echo $is_front ? 'true' : 'false'; ?>"
        class="fixed top-0 inset-x-0 z-40 transition-colors duration-300 <?php echo $is_front ? 'bg-transparent border-b border-white/15 text-[#F4F1EA]' : 'bg-[#F4F1EA]/95 backdrop-blur-sm border-b border-hairline text-[#1C2226]'; ?>">
        <div class="max-w-[1280px] mx-auto px-6 md:px-10 h-16 md:h-[72px] flex items-center justify-between gap-8">
            <!-- Zona 1: Wordmark limpio -->
            <a
                href="<?php echo esc_url(home_url('/')); ?>"
                class="font-logo text-[26px] md:text-[30px] tracking-[0.06em] whitespace-nowrap shrink-0 leading-none">
                <?php bloginfo('name'); ?>
            </a>

            <!-- Zona 2: Enlaces de navegación principal -->
            <nav aria-label="<?php esc_attr_e('Navegación principal', 'tattva-shala'); ?>" class="hidden lg:flex items-center gap-6 xl:gap-8 text-[13px] font-medium tracking-[0.04em]">
                <?php if (has_nav_menu('primary')) : ?>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'container'      => false,
                            'items_wrap'     => '<ul class="flex items-center gap-6 xl:gap-8">%3$s</ul>',
                            'depth'          => 1,
                        )
                    );
                    ?>
                <?php else : ?>
                    <?php
                    $origen_url = tattva_get_origen_url();
                    $is_origen  = is_page_template('page-origen.php');
                    ?>
                    <a href="<?php echo esc_url($origen_url); ?>" class="whitespace-nowrap shrink-0 py-1 border-b <?php echo $is_origen ? 'border-[#B8865B]' : 'border-transparent hover:border-[#B8865B]'; ?> transition-colors">Origen</a>
                    <a href="<?php echo esc_url(home_url('/#sede')); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Sede</a>
                    <a href="<?php echo esc_url(home_url('/#disciplinas')); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Disciplinas</a>
                    <a href="<?php echo esc_url(home_url('/#en-ruta')); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">En Ruta</a>
                    <a href="<?php echo esc_url(home_url('/#biblioteca')); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Biblioteca</a>
                    <a href="<?php echo esc_url(home_url('/#bitacora')); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Bitácora</a>
                <?php endif; ?>
            </nav>

            <!-- Zona 3: Acción primaria + menú móvil -->
            <div class="flex items-center gap-4 shrink-0">
                <a
                    href="<?php echo $whatsapp_reserve; ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-header-cta
                    class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 text-[13px] font-medium tracking-[0.03em] transition-colors whitespace-nowrap shrink-0 <?php echo $is_front ? 'bg-[#F4F1EA] text-[#1C2226] hover:bg-[#B8865B] hover:text-[#F4F1EA]' : 'bg-[#1C2226] text-[#F4F1EA] hover:bg-[#B8865B]'; ?>">
                    <?php esc_html_e('Reservar Práctica', 'tattva-shala'); ?>
                </a>

                <button
                    type="button"
                    data-mobile-toggle
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="<?php esc_attr_e('Abrir menú', 'tattva-shala'); ?>"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 cursor-pointer">
                    <span class="sr-only"><?php esc_html_e('Menú', 'tattva-shala'); ?></span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <line x1="3" y1="7" x2="21" y2="7"></line>
                        <line x1="3" y1="17" x2="21" y2="17"></line>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav-drawer" data-mobile-drawer class="hidden lg:hidden bg-[#F4F1EA] border-t border-hairline px-6 py-6 text-[#1C2226]">
            <nav class="flex flex-col divide-y divide-hairline">
                <a href="<?php echo esc_url(tattva_get_origen_url()); ?>" class="py-3.5 text-base font-editorial">Origen · Acerca de mí</a>
                <a href="<?php echo esc_url(home_url('/#sede')); ?>" class="py-3.5 text-base font-editorial">Sede Guayaquil</a>
                <a href="<?php echo esc_url(home_url('/#disciplinas')); ?>" class="py-3.5 text-base font-editorial">Disciplinas</a>
                <a href="<?php echo esc_url(home_url('/#en-ruta')); ?>" class="py-3.5 text-base font-editorial">En Ruta</a>
                <a href="<?php echo esc_url(home_url('/#biblioteca')); ?>" class="py-3.5 text-base font-editorial">Biblioteca</a>
                <a href="<?php echo esc_url(home_url('/#bitacora')); ?>" class="py-3.5 text-base font-editorial">Bitácora</a>
            </nav>
            <a
                href="<?php echo $whatsapp_reserve; ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 text-sm font-medium bg-[#1C2226] text-[#F4F1EA]">
                <?php esc_html_e('Reservar por WhatsApp', 'tattva-shala'); ?>
            </a>
        </div>
    </header>