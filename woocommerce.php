<?php
/**
 * WooCommerce Wrapper Template — Tattva Shala
 * Integra el catálogo digital, carrito, checkout y panel de descargas (PDF / EPUB Kindle)
 * dentro de la estética editorial de Tattva Shala sin estilos invasivos.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="bg-[#F4F1EA] min-h-screen pt-32 md:pt-40 pb-24">
	<div class="max-w-[1120px] mx-auto px-6 md:px-10">
		<div class="tattva-woocommerce-shell">
			<?php
			if ( function_exists( 'woocommerce_content' ) ) {
				woocommerce_content();
			}
			?>
		</div>
	</div>
</main>

<?php
get_footer();