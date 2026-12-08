<?php
/**
 * Header Template — Tattva Shala
 * Incluye Pantalla de Entrada Sánscrita instantánea (sin espera fija, una vez por sesión)
 * y Barra de Navegación de 3 zonas sincronizada con Apariencia → Menús.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_front          = is_front_page();
$entry_enabled     = $is_front && (bool) get_theme_mod( 'tattva_enable_preloader', true );
$entry_btn_label   = get_theme_mod( 'tattva_entry_button_label', 'Entrar' ) ?: 'Entrar';
$entry_lineage     = get_theme_mod( 'tattva_entry_lineage_label', 'Yoga Sūtra I.2 · En honor a Śiva, Ādi Yogī' ) ?: 'Yoga Sūtra I.2 · En honor a Śiva, Ādi Yogī';
$sede_enabled      = function_exists( 'tattva_is_sede_enabled' ) && tattva_is_sede_enabled();
$whatsapp_reserve  = tattva_whatsapp_url( 'Hola David, quisiera consultar disponibilidad y opciones para practicar en Tattva Shala.' );
$clases_url        = function_exists( 'tattva_get_clases_url' ) ? tattva_get_clases_url() : home_url( '/clases/' );
$origen_url        = tattva_get_origen_url();
$is_origen         = is_page_template( 'page-origen.php' );
$is_clases         = is_page_template( 'page-clases.php' );
?>
<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#F4F1EA] text-[#1C2226] antialiased selection:bg-[#B8865B]/25 selection:text-[#1C2226]' ); ?>>
<?php wp_body_open(); ?>
<a href="#primary" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2 focus:bg-[#1C2226] focus:text-[#F4F1EA] focus:text-xs">
	<?php esc_html_e( 'Saltar al contenido principal', 'tattva-shala' ); ?>
</a>

<?php if ( $entry_enabled ) : ?>
	<!-- Pantalla de entrada: oculta por defecto en HTML para nunca bloquear si falla JS o sessionStorage -->
	<div
		id="tattva-entry-screen"
		data-entry-screen
		role="dialog"
		aria-modal="true"
		aria-labelledby="tattva-entry-title"
		aria-hidden="true"
		class="tattva-entry-overlay hidden fixed inset-0 z-50 flex flex-col items-center justify-center bg-[#F4F1EA] px-6 text-center"
	>
		<div class="max-w-xl w-full flex flex-col items-center">
			<p id="tattva-entry-title" data-entry-reveal lang="sa" class="font-devanagari text-2xl sm:text-3xl md:text-4xl text-[#1C2226] tracking-wide leading-relaxed">
				योगश्चित्तवृत्तिनीरोधः
			</p>
			<p data-entry-reveal class="font-editorial italic text-xl sm:text-2xl md:text-[1.75rem] text-[#1C2226]/90 mt-4 font-normal tracking-wide">
				Yogaś citta-vṛtti-nirodhaḥ
			</p>
			<div data-entry-rule class="w-20 h-px bg-[#B8865B] my-6 origin-center" aria-hidden="true"></div>
			<p data-entry-reveal class="text-xs sm:text-[13px] tracking-[0.14em] text-[#526670]">
				<?php echo esc_html( $entry_lineage ); ?>
			</p>
			<button
				type="button"
				data-entry-enter
				data-entry-reveal
				class="mt-10 inline-flex items-center justify-center px-8 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium tracking-[0.14em] uppercase hover:bg-[#86552E] transition-colors cursor-pointer whitespace-nowrap"
			>
				<?php echo esc_html( $entry_btn_label ); ?>
			</button>
		</div>
	</div>
	<script>
		(function () {
			try {
				var k = 'tattva_entry_seen';
				var t = '__tattva_test__';
				window.sessionStorage.setItem(t, '1');
				window.sessionStorage.removeItem(t);
				if (window.sessionStorage.getItem(k) === '1') {
					var existing = document.getElementById('tattva-entry-screen');
					if (existing) existing.remove();
					return;
				}
				var el = document.getElementById('tattva-entry-screen');
				if (!el) return;
				el.classList.remove('hidden');
				el.removeAttribute('aria-hidden');
				document.body.classList.add('overflow-hidden');
				var btn = el.querySelector('[data-entry-enter]');
				if (btn) {
					btn.addEventListener('click', function () {
						if (el.getAttribute('data-js-ready') === '1') return;
						try { window.sessionStorage.setItem(k, '1'); } catch (e) {}
						document.body.classList.remove('overflow-hidden');
						el.remove();
					});
				}
			} catch (e) {}
		})();
	</script>
<?php endif; ?>

<header
	id="site-header"
	data-site-header
	data-transparent="<?php echo $is_front ? 'true' : 'false'; ?>"
	class="fixed top-0 inset-x-0 z-40 transition-colors duration-300 <?php echo $is_front ? 'bg-transparent border-b border-white/15 text-[#F4F1EA]' : 'bg-[#F4F1EA]/95 backdrop-blur-sm border-b border-hairline text-[#1C2226]'; ?>"
>
	<div class="max-w-[1280px] mx-auto px-6 md:px-10 h-16 md:h-[72px] flex items-center justify-between gap-8">
		<!-- Zona 1: Wordmark limpio -->
		<a
			href="<?php echo esc_url( home_url( '/' ) ); ?>"
			aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Inicio', 'tattva-shala' ) ); ?>"
			class="font-logo text-[26px] md:text-[30px] tracking-[0.06em] whitespace-nowrap shrink-0 leading-none"
		>
			<?php bloginfo( 'name' ); ?>
		</a>

		<!-- Zona 2: Enlaces de navegación principal -->
		<nav aria-label="<?php esc_attr_e( 'Navegación principal', 'tattva-shala' ); ?>" class="hidden lg:flex items-center gap-6 xl:gap-8 text-[13px] font-medium tracking-[0.04em]">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '<ul class="tattva-primary-menu flex items-center gap-6 xl:gap-8">%3$s</ul>',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<a href="<?php echo esc_url( $origen_url ); ?>" class="whitespace-nowrap shrink-0 py-1 border-b <?php echo $is_origen ? 'border-[#B8865B]' : 'border-transparent hover:border-[#B8865B]'; ?> transition-colors">Origen</a>
				<?php if ( $sede_enabled ) : ?>
					<a href="<?php echo esc_url( home_url( '/#sede' ) ); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Sede Guayaquil</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( home_url( '/#disciplinas' ) ); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Disciplinas</a>
				<a href="<?php echo esc_url( $clases_url ); ?>" class="whitespace-nowrap shrink-0 py-1 border-b <?php echo $is_clases ? 'border-[#B8865B]' : 'border-transparent hover:border-[#B8865B]'; ?> transition-colors">Clases</a>
				<a href="<?php echo esc_url( home_url( '/#en-ruta' ) ); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">En Ruta</a>
				<a href="<?php echo esc_url( home_url( '/#biblioteca' ) ); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Biblioteca</a>
				<a href="<?php echo esc_url( home_url( '/#bitacora' ) ); ?>" class="whitespace-nowrap shrink-0 py-1 border-b border-transparent hover:border-[#B8865B] transition-colors">Bitácora</a>
			<?php endif; ?>
		</nav>

		<!-- Zona 3: Acción primaria + menú móvil -->
		<div class="flex items-center gap-4 shrink-0">
			<?php if ( ! empty( $whatsapp_reserve ) ) : ?>
				<a
					href="<?php echo esc_url( $whatsapp_reserve ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					data-header-cta
					class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 text-[13px] font-medium tracking-[0.03em] transition-colors whitespace-nowrap shrink-0 <?php echo $is_front ? 'bg-[#F4F1EA] text-[#1C2226] hover:bg-[#86552E] hover:text-[#F4F1EA]' : 'bg-[#1C2226] text-[#F4F1EA] hover:bg-[#86552E]'; ?>"
				>
					<?php esc_html_e( 'Consultar Práctica', 'tattva-shala' ); ?>
				</a>
			<?php else : ?>
				<a
					href="<?php echo esc_url( home_url( '/#disciplinas' ) ); ?>"
					data-header-cta
					class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 text-[13px] font-medium tracking-[0.03em] transition-colors whitespace-nowrap shrink-0 <?php echo $is_front ? 'bg-[#F4F1EA] text-[#1C2226] hover:bg-[#86552E] hover:text-[#F4F1EA]' : 'bg-[#1C2226] text-[#F4F1EA] hover:bg-[#86552E]'; ?>"
				>
					<?php esc_html_e( 'Disciplinas', 'tattva-shala' ); ?>
				</a>
			<?php endif; ?>

			<button
				type="button"
				data-mobile-toggle
				aria-expanded="false"
				aria-controls="mobile-nav-drawer"
				aria-label="<?php esc_attr_e( 'Abrir menú', 'tattva-shala' ); ?>"
				class="lg:hidden inline-flex items-center justify-center w-11 h-11 cursor-pointer"
			>
				<span class="sr-only"><?php esc_html_e( 'Menú', 'tattva-shala' ); ?></span>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
					<line x1="3" y1="7" x2="21" y2="7"></line>
					<line x1="3" y1="17" x2="21" y2="17"></line>
				</svg>
			</button>
		</div>
	</div>

	<div id="mobile-nav-drawer" data-mobile-drawer class="hidden lg:hidden bg-[#F4F1EA] border-t border-hairline px-6 py-6 text-[#1C2226]">
		<nav aria-label="<?php esc_attr_e( 'Navegación móvil', 'tattva-shala' ); ?>">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '<ul class="tattva-mobile-menu flex flex-col divide-y divide-hairline">%3$s</ul>',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<div class="flex flex-col divide-y divide-hairline">
					<a href="<?php echo esc_url( $origen_url ); ?>" class="py-3.5 text-base font-editorial">Origen · Acerca de mí</a>
					<?php if ( $sede_enabled ) : ?>
						<a href="<?php echo esc_url( home_url( '/#sede' ) ); ?>" class="py-3.5 text-base font-editorial">Sede Guayaquil</a>
					<?php endif; ?>
					<a href="<?php echo esc_url( home_url( '/#disciplinas' ) ); ?>" class="py-3.5 text-base font-editorial">Disciplinas</a>
					<a href="<?php echo esc_url( $clases_url ); ?>" class="py-3.5 text-base font-editorial">Clases · Públicas y Privadas</a>
					<a href="<?php echo esc_url( home_url( '/#en-ruta' ) ); ?>" class="py-3.5 text-base font-editorial">En Ruta</a>
					<a href="<?php echo esc_url( home_url( '/#biblioteca' ) ); ?>" class="py-3.5 text-base font-editorial">Biblioteca</a>
					<a href="<?php echo esc_url( home_url( '/#bitacora' ) ); ?>" class="py-3.5 text-base font-editorial">Bitácora</a>
				</div>
			<?php endif; ?>
		</nav>
		<?php if ( ! empty( $whatsapp_reserve ) ) : ?>
			<a
				href="<?php echo esc_url( $whatsapp_reserve ); ?>"
				target="_blank"
				rel="noopener noreferrer"
				class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 text-sm font-medium bg-[#1C2226] text-[#F4F1EA]"
			>
				<?php esc_html_e( 'Consultar por WhatsApp', 'tattva-shala' ); ?>
			</a>
		<?php endif; ?>
	</div>
</header>