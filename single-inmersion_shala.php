<?php
/**
 * Single Immersion Template — Página Individual de Inmersión o Retiro (CPT inmersion_shala)
 * Solo accesible públicamente cuando el administrador activa la casilla «Habilitar página dedicada».
 * Todos los bloques opcionales se omiten limpiamente si están vacíos.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24">
	<?php
	while ( have_posts() ) :
		the_post();
		$pid          = get_the_ID();
		$today        = current_time( 'Y-m-d' );
		$is_public    = function_exists( 'tattva_inmersion_has_public_page' ) && tattva_inmersion_has_public_page( $pid );
		$location     = get_post_meta( $pid, '_tattva_imm_location', true ) ?: 'Ruta Itinerante';
		$start_date   = get_post_meta( $pid, '_tattva_imm_start_date', true );
		$end_date     = get_post_meta( $pid, '_tattva_imm_end_date', true ) ?: $start_date;
		$date_label   = function_exists( 'tattva_format_inmersion_dates' ) ? tattva_format_inmersion_dates( $pid ) : '';
		$spots_total  = max( 1, (int) ( get_post_meta( $pid, '_tattva_imm_spots_total', true ) ?: 14 ) );
		$spots_booked = max( 0, (int) get_post_meta( $pid, '_tattva_imm_spots_booked', true ) );
		$spots_avail  = max( 0, $spots_total - $spots_booked );
		$is_full      = $spots_booked >= $spots_total;
		$percent      = min( 100, (int) round( ( $spots_booked / $spots_total ) * 100 ) );
		$is_archived  = '' !== $end_date && $end_date < $today;

		$raw_cover    = get_post_meta( $pid, '_tattva_imm_cover_url', true );
		$cover_url    = ! empty( $raw_cover )
			? tattva_normalize_external_image_url( $raw_cover )
			: ( has_post_thumbnail( $pid ) ? (string) get_the_post_thumbnail_url( $pid, 'tattva-editorial-wide' ) : '' );

		$modality     = get_post_meta( $pid, '_tattva_imm_modality', true );
		$price        = get_post_meta( $pid, '_tattva_imm_price', true );
		$includes_raw = (string) get_post_meta( $pid, '_tattva_imm_includes', true );
		$excludes_raw = (string) get_post_meta( $pid, '_tattva_imm_excludes', true );
		$includes     = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $includes_raw ) ) ) );
		$excludes     = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $excludes_raw ) ) ) );
		$lodging      = get_post_meta( $pid, '_tattva_imm_lodging', true );
		$itinerary    = get_post_meta( $pid, '_tattva_imm_itinerary', true );
		$booking_url  = tattva_sanitize_external_url( get_post_meta( $pid, '_tattva_imm_booking_url', true ) );
		$wa_msg       = get_post_meta( $pid, '_tattva_imm_wa_msg', true ) ?: sprintf( 'Hola David, deseo consultar información sobre la inmersión «%s».', get_the_title() );
		$cta_href     = ! empty( $booking_url ) ? $booking_url : tattva_whatsapp_url( $wa_msg );

		$chronicle    = get_post_meta( $pid, '_tattva_imm_chronicle', true );
		$thanks       = get_post_meta( $pid, '_tattva_imm_thanks', true );
		$gallery_raw  = (string) get_post_meta( $pid, '_tattva_imm_gallery_urls', true );
		$gallery      = array_values( array_filter( array_map( 'tattva_sanitize_external_url', preg_split( '/\r\n|\r|\n/', $gallery_raw ) ) ) );
		?>
		<article id="inmersion-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="max-w-[1120px] mx-auto px-6 md:px-10">
				<?php if ( ! $is_public && current_user_can( 'edit_posts' ) ) : ?>
					<div class="mb-8 p-4 bg-[#EBE6DC] border border-[#86552E] text-xs text-[#1C2226]">
						<strong><?php esc_html_e( 'Vista previa privada:', 'tattva-shala' ); ?></strong>
						<?php esc_html_e( 'esta página aún no está abierta al público. Cuando completes la información, activa «Habilitar página dedicada» en el editor de la inmersión.', 'tattva-shala' ); ?>
					</div>
				<?php endif; ?>

				<?php
				if ( function_exists( 'tattva_render_breadcrumbs' ) ) {
					echo '<div class="mb-6">';
					tattva_render_breadcrumbs(
						array(
							array(
								'label' => 'Inicio',
								'url'   => home_url( '/' ),
							),
							array(
								'label' => 'En Ruta',
								'url'   => home_url( '/#en-ruta' ),
							),
							array(
								'label' => wp_strip_all_tags( get_the_title() ),
								'url'   => '',
							),
						)
					);
					echo '</div>';
				}
				?>

				<header class="pb-10 border-b border-hairline">
					<p class="text-xs tracking-[0.12em] text-[#526670] tabular-nums">
						<span class="text-[#86552E] font-medium">
							<?php
							if ( $is_archived ) {
								esc_html_e( 'Inmersión Realizada · Archivo', 'tattva-shala' );
							} elseif ( $is_full ) {
								esc_html_e( 'Cupo Completo', 'tattva-shala' );
							} else {
								esc_html_e( 'Próxima Inmersión', 'tattva-shala' );
							}
							?>
						</span>
						<span aria-hidden="true"> · </span>
						<span><?php echo esc_html( $location ); ?></span>
						<?php if ( ! empty( $date_label ) ) : ?>
							<span aria-hidden="true"> · </span>
							<span><?php echo esc_html( $date_label ); ?></span>
						<?php endif; ?>
					</p>

					<h1 class="mt-4 font-editorial font-normal text-[clamp(2.25rem,4.6vw,3.9rem)] leading-[1.06] text-[#1C2226]">
						<?php the_title(); ?>
					</h1>

					<?php if ( has_excerpt() ) : ?>
						<p class="mt-5 font-editorial italic text-xl md:text-2xl leading-[1.45] text-[#526670] max-w-3xl">
							<?php echo esc_html( get_the_excerpt() ); ?>
						</p>
					<?php endif; ?>
				</header>

				<?php if ( ! empty( $cover_url ) ) : ?>
					<figure class="mt-10 overflow-hidden bg-[#EBE6DC] aspect-[16/9]">
						<img
							src="<?php echo esc_url( $cover_url ); ?>"
							alt="<?php the_title_attribute(); ?>"
							width="1600"
							height="900"
							loading="eager"
							fetchpriority="high"
							decoding="async"
							referrerpolicy="no-referrer"
							class="w-full h-full object-cover object-center"
						>
					</figure>
				<?php endif; ?>

				<!-- Contenido principal + Ficha operativa lateral -->
				<div class="mt-12 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
					<div class="lg:col-span-8 space-y-10">
						<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
							<div class="tattva-prose">
								<?php the_content(); ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $includes ) || ! empty( $excludes ) ) : ?>
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
								<?php if ( ! empty( $includes ) ) : ?>
									<section class="bg-[#EBE6DC] border border-hairline p-7">
										<h2 class="font-editorial text-2xl text-[#1C2226] pb-3 border-b border-hairline">Qué incluye</h2>
										<ul class="mt-4 space-y-2 text-sm text-[#1C2226]/90">
											<?php foreach ( $includes as $inc ) : ?>
												<li>· <?php echo esc_html( $inc ); ?></li>
											<?php endforeach; ?>
										</ul>
									</section>
								<?php endif; ?>
								<?php if ( ! empty( $excludes ) ) : ?>
									<section class="bg-[#EBE6DC] border border-hairline p-7">
										<h2 class="font-editorial text-2xl text-[#1C2226] pb-3 border-b border-hairline">Qué no incluye</h2>
										<ul class="mt-4 space-y-2 text-sm text-[#526670]">
											<?php foreach ( $excludes as $exc ) : ?>
												<li>· <?php echo esc_html( $exc ); ?></li>
											<?php endforeach; ?>
										</ul>
									</section>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $lodging ) ) : ?>
							<section class="border-t border-hairline pt-8">
								<h2 class="font-editorial text-3xl text-[#1C2226]">Alojamiento y alimentación</h2>
								<div class="mt-4 text-[15px] leading-[1.8] text-[#1C2226]/90 space-y-3">
									<?php echo wp_kses_post( wpautop( esc_html( $lodging ) ) ); ?>
								</div>
							</section>
						<?php endif; ?>

						<?php if ( ! empty( $itinerary ) ) : ?>
							<section class="border-t border-hairline pt-8">
								<h2 class="font-editorial text-3xl text-[#1C2226]">Estructura diaria e itinerario</h2>
								<div class="mt-4 text-[15px] leading-[1.8] text-[#1C2226]/90 space-y-3">
									<?php echo wp_kses_post( wpautop( esc_html( $itinerary ) ) ); ?>
								</div>
							</section>
						<?php endif; ?>

						<?php if ( $is_archived && ( ! empty( $chronicle ) || ! empty( $thanks ) || ! empty( $gallery ) ) ) : ?>
							<section class="border-t border-hairline pt-10 space-y-8">
								<h2 class="font-editorial text-3xl text-[#1C2226]">Crónica y registro de campo</h2>
								<?php if ( ! empty( $chronicle ) ) : ?>
									<div class="text-[15px] leading-[1.8] text-[#1C2226]/90 space-y-3">
										<?php echo wp_kses_post( wpautop( esc_html( $chronicle ) ) ); ?>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $thanks ) ) : ?>
									<div class="bg-[#EBE6DC] border border-hairline p-6">
										<p class="text-xs uppercase tracking-[0.12em] text-[#526670] mb-2">Agradecimientos</p>
										<p class="font-editorial italic text-lg text-[#1C2226]"><?php echo nl2br( esc_html( $thanks ) ); ?></p>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $gallery ) ) : ?>
									<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
										<?php foreach ( $gallery as $idx => $g_url ) : ?>
											<div>
												<?php
												tattva_render_external_field_media(
													$g_url,
													sprintf( '%s — Registro %d', get_the_title(), $idx + 1 ),
													$cover_url ?: get_template_directory_uri() . '/assets/images/valle-sagrado.jpg',
													'aspect-[4/3]'
												);
												?>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</section>
						<?php endif; ?>
					</div>

					<!-- Ficha operativa lateral -->
					<aside class="lg:col-span-4 lg:sticky lg:top-28 bg-[#EBE6DC] border border-hairline p-7 space-y-6">
						<div>
							<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium mb-2">Ficha Operativa</p>
							<dl class="divide-y divide-hairline border-t border-b border-hairline text-sm">
								<div class="py-3">
									<dt class="text-xs text-[#526670]">Ubicación</dt>
									<dd class="mt-0.5 text-[#1C2226] font-medium"><?php echo esc_html( $location ); ?></dd>
								</div>
								<?php if ( ! empty( $date_label ) ) : ?>
									<div class="py-3">
										<dt class="text-xs text-[#526670]">Fechas</dt>
										<dd class="mt-0.5 text-[#1C2226] tabular-nums"><?php echo esc_html( $date_label ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $modality ) ) : ?>
									<div class="py-3">
										<dt class="text-xs text-[#526670]">Enfoque / Nivel</dt>
										<dd class="mt-0.5 text-[#1C2226]"><?php echo esc_html( $modality ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $price ) ) : ?>
									<div class="py-3">
										<dt class="text-xs text-[#526670]">Inversión</dt>
										<dd class="mt-0.5 text-[#1C2226] font-medium tabular-nums"><?php echo esc_html( $price ); ?></dd>
									</div>
								<?php endif; ?>
							</dl>
						</div>

						<?php if ( ! $is_archived ) : ?>
							<div>
								<div class="flex justify-between text-xs mb-2 tabular-nums">
									<span class="font-medium text-[#1C2226]">
										<?php
										if ( $is_full ) {
											esc_html_e( 'Cupos agotados', 'tattva-shala' );
										} else {
											printf(
												/* translators: 1: spots available, 2: total spots */
												esc_html__( '%1$d de %2$d cupos disponibles', 'tattva-shala' ),
												(int) $spots_avail,
												(int) $spots_total
											);
										}
										?>
									</span>
									<span class="text-[#526670]"><?php echo esc_html( $spots_booked . '/' . $spots_total ); ?></span>
								</div>
								<div class="w-full h-1 bg-[#1C2226]/12">
									<div class="h-full <?php echo $is_full ? 'bg-[#526670]' : 'bg-[#B8865B]'; ?>" style="width: <?php echo esc_attr( (string) $percent ); ?>%;"></div>
								</div>
							</div>

							<?php if ( $is_full ) : ?>
								<button type="button" disabled aria-disabled="true" class="w-full px-6 py-3.5 border border-hairline bg-[#F4F1EA]/70 text-[#526670] text-xs font-medium cursor-not-allowed">
									<?php esc_html_e( 'Cupo Completo', 'tattva-shala' ); ?>
								</button>
							<?php elseif ( ! empty( $cta_href ) ) : ?>
								<a href="<?php echo esc_url( $cta_href ); ?>" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#86552E] transition-colors">
									<?php echo ! empty( $booking_url ) ? esc_html__( 'Inscribirme en esta inmersión ↗', 'tattva-shala' ) : esc_html__( 'Consultar cupo por WhatsApp', 'tattva-shala' ); ?>
								</a>
							<?php endif; ?>
						<?php endif; ?>

						<div class="pt-2 border-t border-hairline">
							<a href="<?php echo esc_url( home_url( '/#en-ruta' ) ); ?>" class="text-xs text-[#526670] hover:text-[#1C2226]">
								← <?php esc_html_e( 'Volver a Próximas Rutas', 'tattva-shala' ); ?>
							</a>
						</div>
					</aside>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();