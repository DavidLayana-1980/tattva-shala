<?php
/**
 * 404 Error Template — Tattva Shala
 * Mantiene retención de usuarios y enlazado interno limpio hacia las secciones principales.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="bg-[#F4F1EA] min-h-[75vh] pt-36 md:pt-44 pb-24 flex items-center">
	<div class="max-w-[960px] mx-auto px-6 md:px-10 w-full">
		<section class="border-t border-b border-hairline py-14 md:py-20">
			<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium tabular-nums mb-4">Error 404 · Ruta no encontrada</p>
			<h1 class="font-editorial font-normal text-[clamp(2.25rem,4.5vw,3.75rem)] leading-[1.08] text-[#1C2226]">
				Esta página no forma parte del archivo actual.
			</h1>
			<p class="mt-5 text-[15px] leading-[1.75] text-[#526670] max-w-xl">
				Es posible que el enlace haya cambiado o que la dirección contenga un error tipográfico. Puedes regresar a la portada o acceder directamente a las secciones principales de Tattva Shala.
			</p>

			<nav aria-label="<?php esc_attr_e( 'Accesos principales', 'tattva-shala' ); ?>" class="mt-10 flex flex-wrap items-center gap-4">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#86552E] transition-colors whitespace-nowrap">
					<?php esc_html_e( 'Volver al Inicio', 'tattva-shala' ); ?>
				</a>
				<a href="<?php echo esc_url( tattva_get_origen_url() ); ?>" class="inline-flex items-center justify-center px-6 py-3.5 border border-hairline text-[#1C2226] text-[13px] font-medium hover:border-[#1C2226] transition-colors whitespace-nowrap">
					<?php esc_html_e( 'Origen · Acerca de mí', 'tattva-shala' ); ?>
				</a>
				<a href="<?php echo esc_url( function_exists( 'tattva_get_clases_url' ) ? tattva_get_clases_url() : home_url( '/clases/' ) ); ?>" class="inline-flex items-center justify-center px-6 py-3.5 border border-hairline text-[#1C2226] text-[13px] font-medium hover:border-[#1C2226] transition-colors whitespace-nowrap">
					<?php esc_html_e( 'Clases en Video', 'tattva-shala' ); ?>
				</a>
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' ) ); ?>" class="inline-flex items-center justify-center px-6 py-3.5 border border-hairline text-[#1C2226] text-[13px] font-medium hover:border-[#1C2226] transition-colors whitespace-nowrap">
					<?php esc_html_e( 'Bitácora Editorial', 'tattva-shala' ); ?>
				</a>
			</nav>
		</section>
	</div>
</main>

<?php
get_footer();