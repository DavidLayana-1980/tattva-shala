<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="hy-header" style="top: <?php echo is_admin_bar_showing() ? '32px' : '0px'; ?>;">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hy-logo">
        <svg width="64" height="64" viewBox="0 0 48 48" fill="none" stroke="#C6A984" stroke-width="1.1">
            <circle cx="24" cy="24" r="21" />
            <path d="M24 9 C28 16, 28 24, 24 31 C20 24, 20 16, 24 9 Z" />
            <path d="M24 31 C17 29, 12 24, 11 18 C17 19, 22 24, 24 31 Z" />
            <path d="M24 31 C31 29, 36 24, 37 18 C31 19, 26 24, 24 31 Z" />
            <path d="M15 34 Q24 38 33 34" />
        </svg>
        <div class="hy-logo-text">
            <span class="hy-logo-title">Tattva Shala</span>
            <span class="hy-logo-sub">Yoga & Movimiento</span>
        </div>
    </a>

    <!-- Navegación Desktop (4 enlaces limpios, proporción exacta al modelo) -->
    <nav class="hy-nav">
        <a href="<?php echo esc_url( home_url( '/#retiros' ) ); ?>">Retiros</a>
        <a href="<?php echo esc_url( home_url( '/#estudio' ) ); ?>">Shala</a>
        <a href="<?php echo esc_url( home_url( '/#filosofia' ) ); ?>">Método</a>
        <a href="<?php echo esc_url( home_url( '/#bitacora' ) ); ?>">Bitácora</a>
        <a href="<?php echo esc_url( home_url( '/#contacto' ) ); ?>">Reservar Práctica</a>
    </nav>

    <!-- Botón Circular Arena para Móvil -->
    <button id="mobile-menu-toggle" aria-label="Abrir menú" class="hy-burger-btn">
        <span class="hy-burger-line"></span>
        <span class="hy-burger-line"></span>
    </button>
</header>

<!-- Menú Editorial a Pantalla Completa (Móvil) -->
<div id="mobile-menu-drawer" class="hy-mobile-drawer">
    <div class="hy-drawer-inner">
        <div>
            <p class="hy-drawer-label">Explorar</p>
            <nav class="hy-drawer-links">
                <a href="<?php echo esc_url( home_url( '/#estudio' ) ); ?>" class="mobile-nav-link">LA SHALA</a>
                <a href="<?php echo esc_url( home_url( '/#retiros' ) ); ?>" class="mobile-nav-link">EN RUTA</a>
                <a href="<?php echo esc_url( home_url( '/#filosofia' ) ); ?>" class="mobile-nav-link">LOS 5 PILARES</a>
                <a href="<?php echo esc_url( home_url( '/#bitacora' ) ); ?>" class="mobile-nav-link">BITÁCORA</a>
                <a href="<?php echo esc_url( home_url( '/#contacto' ) ); ?>" class="mobile-nav-link">RESERVAR CLASE</a>
            </nav>
        </div>

        <div style="margin-top: 2.5rem;">
            <p class="hy-drawer-label">Conectar</p>
            <div class="hy-drawer-social">
                <a href="https://wa.me/593000000000" target="_blank" rel="noopener">WHATSAPP</a>
                <a href="#" target="_blank" rel="noopener">INSTAGRAM</a>
                <a href="#" target="_blank" rel="noopener">YOUTUBE</a>
            </div>
        </div>
    </div>
</div>

<main id="primary">