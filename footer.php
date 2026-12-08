<?php
/**
 * Footer Template — Tattva Shala
 * Conecta menú de pie de página, respeta interruptor de Sede Guayaquil,
 * enlaza redes sociales configuradas (Instagram, Facebook, YouTube, LinkedIn) y políticas publicadas.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sede             = function_exists( 'tattva_get_sede_settings' ) ? tattva_get_sede_settings() : array( 'enabled' => false );
$sede_enabled     = ! empty( $sede['enabled'] );
$whatsapp_general = tattva_whatsapp_url( 'Hola David, deseo recibir información sobre clases y programas de Tattva Shala.' );
$contact_email    = sanitize_email( get_theme_mod( 'tattva_contact_email', '' ) );
if ( empty( $contact_email ) && $sede_enabled && ! empty( $sede['email'] ) ) {
	$contact_email = sanitize_email( $sede['email'] );
}
$live_location = function_exists( 'tattva_get_current_itinerant_location' ) ? tattva_get_current_itinerant_location() : 'Guayaquil, Ecuador';
$social_links  = function_exists( 'tattva_get_social_links' ) ? tattva_get_social_links() : array();
$policy_links  = function_exists( 'tattva_get_published_policy_links' ) ? tattva_get_published_policy_links() : array();
$clases_url    = function_exists( 'tattva_get_clases_url' ) ? tattva_get_clases_url() : home_url( '/clases/' );

$social_icons = array(
	'instagram' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>',
	'facebook'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>',
	'youtube'   => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>',
	'linkedin'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>',
	'whatsapp'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>',
);
?>

<footer class="bg-[#1C2226] text-[#F4F1EA]">
	<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-16 md:py-24">
		<div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-14 border-b border-[#F4F1EA]/15">
			<div class="md:col-span-5">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-logo text-3xl tracking-[0.06em] text-[#F4F1EA]">
					<?php bloginfo( 'name' ); ?>
				</a>
				<p class="mt-4 text-sm leading-[1.75] text-[#F4F1EA]/75 max-w-sm">
					<?php
					if ( $sede_enabled ) {
						esc_html_e( 'Yoga tradicional, rigor técnico, biomecánica aplicada y estudio directo del linaje clásico. Sede en Guayaquil e inmersiones itinerantes.', 'tattva-shala' );
					} else {
						esc_html_e( 'Yoga tradicional, rigor técnico, biomecánica aplicada y estudio directo del linaje clásico. Clases guiadas, estudio y práctica itinerante.', 'tattva-shala' );
					}
					?>
				</p>
				<p lang="sa" class="mt-6 font-devanagari text-sm text-[#B8865B]">
					योगश्चित्तवृत्तिनीरोधः
				</p>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Navegación de pie de página', 'tattva-shala' ); ?>" class="md:col-span-3">
				<h2 class="text-xs font-normal tracking-[0.14em] text-[#F4F1EA]/60 mb-5">
					<?php esc_html_e( 'Secciones', 'tattva-shala' ); ?>
				</h2>
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'items_wrap'     => '<ul class="tattva-footer-menu space-y-3 text-sm">%3$s</ul>',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="space-y-3 text-sm text-[#F4F1EA]/80">
						<li><a href="<?php echo esc_url( tattva_get_origen_url() ); ?>" class="hover:text-[#B8865B] transition-colors">Origen · Acerca de mí</a></li>
						<?php if ( $sede_enabled ) : ?>
							<li><a href="<?php echo esc_url( home_url( '/#sede' ) ); ?>" class="hover:text-[#B8865B] transition-colors">Sede Guayaquil</a></li>
						<?php endif; ?>
						<li><a href="<?php echo esc_url( home_url( '/#disciplinas' ) ); ?>" class="hover:text-[#B8865B] transition-colors">Disciplinas &amp; Método</a></li>
						<li><a href="<?php echo esc_url( $clases_url ); ?>" class="hover:text-[#B8865B] transition-colors">Clases · Públicas y Privadas</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#en-ruta' ) ); ?>" class="hover:text-[#B8865B] transition-colors">Próximas Rutas &amp; Archivo</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#biblioteca' ) ); ?>" class="hover:text-[#B8865B] transition-colors">Biblioteca &amp; Librería</a></li>
						<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' ) ); ?>" class="hover:text-[#B8865B] transition-colors">Bitácora Editorial</a></li>
					</ul>
				<?php endif; ?>
			</nav>

			<div class="md:col-span-4">
				<h2 class="text-xs font-normal tracking-[0.14em] text-[#F4F1EA]/60 mb-5">
					<?php esc_html_e( 'Contacto Directo & Ubicación', 'tattva-shala' ); ?>
				</h2>

				<?php if ( $sede_enabled ) : ?>
					<address class="not-italic text-sm text-[#F4F1EA]/80 leading-relaxed space-y-1">
						<?php if ( ! empty( $sede['public_name'] ) ) : ?>
							<p class="font-medium text-[#F4F1EA]"><?php echo esc_html( $sede['public_name'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $sede['address_sector'] ) ) : ?>
							<p><?php echo esc_html( $sede['address_sector'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $sede['hours_display'] ) ) : ?>
							<p class="text-[#F4F1EA]/70"><?php echo nl2br( esc_html( $sede['hours_display'] ) ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $sede['maps_url'] ) ) : ?>
							<p class="pt-1">
								<a href="<?php echo esc_url( $sede['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="text-xs text-[#B8865B] hover:underline">
									<?php esc_html_e( 'Ver ubicación en Google Maps ↗', 'tattva-shala' ); ?>
								</a>
							</p>
						<?php endif; ?>
					</address>
				<?php endif; ?>

				<!-- Indicador discreto de ubicación itinerante automática -->
				<div class="<?php echo $sede_enabled ? 'mt-5 pt-4 border-t border-[#F4F1EA]/12' : ''; ?>">
					<p class="text-[11px] uppercase tracking-[0.14em] text-[#F4F1EA]/55">
						<?php esc_html_e( 'Ubicación actual', 'tattva-shala' ); ?>
					</p>
					<p class="mt-1 font-editorial text-lg text-[#F4F1EA]">
						<?php echo esc_html( $live_location ); ?>
					</p>
				</div>

				<?php if ( ! empty( $contact_email ) ) : ?>
					<p class="mt-4 text-xs text-[#F4F1EA]/75">
						<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>" class="hover:text-[#B8865B] transition-colors">
							<?php echo esc_html( $contact_email ); ?>
						</a>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $whatsapp_general ) ) : ?>
					<a
						href="<?php echo esc_url( $whatsapp_general ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						class="mt-6 inline-flex items-center justify-center px-6 py-3 border border-[#B8865B] text-[#F4F1EA] text-xs font-medium tracking-[0.06em] hover:bg-[#B8865B] hover:text-[#1C2226] transition-colors whitespace-nowrap"
					>
						<?php esc_html_e( 'Escribir por WhatsApp', 'tattva-shala' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<!-- Franja minimalista de Redes Sociales (solo redes con URL real configurada) -->
		<?php if ( ! empty( $social_links ) ) : ?>
			<div class="py-7 border-b border-[#F4F1EA]/12 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
				<p class="text-[11px] uppercase tracking-[0.14em] text-[#F4F1EA]/55">
					<?php esc_html_e( 'Canales Oficiales', 'tattva-shala' ); ?>
				</p>
				<nav aria-label="<?php esc_attr_e( 'Redes sociales de Tattva Shala', 'tattva-shala' ); ?>" class="flex flex-wrap items-center gap-x-6 gap-y-3">
					<?php foreach ( $social_links as $network => $item ) : ?>
						<a
							href="<?php echo esc_url( $item['url'] ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="inline-flex items-center gap-2 text-xs text-[#F4F1EA]/80 hover:text-[#B8865B] transition-colors whitespace-nowrap"
						>
							<?php echo isset( $social_icons[ $network ] ) ? $social_icons[ $network ] : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG ?>
							<span><?php echo esc_html( $item['label'] ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			</div>
		<?php endif; ?>

		<div class="pt-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-xs text-[#F4F1EA]/60">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Tattva Shala · David Layana. <?php esc_html_e( 'Todos los derechos reservados.', 'tattva-shala' ); ?></p>
			<div class="flex flex-wrap items-center gap-x-5 gap-y-2">
				<?php if ( ! empty( $policy_links ) ) : ?>
					<?php foreach ( $policy_links as $plink ) : ?>
						<a href="<?php echo esc_url( $plink['url'] ); ?>" class="hover:text-[#B8865B] transition-colors">
							<?php echo esc_html( $plink['label'] ); ?>
						</a>
					<?php endforeach; ?>
					<span aria-hidden="true" class="text-[#F4F1EA]/25">·</span>
				<?php endif; ?>
				<p>Ashtanga · Hatha · Ghosh 26+2 · Vipassana</p>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>