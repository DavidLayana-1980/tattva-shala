<?php
/**
 * Template Name: Clases · Públicas y Membresía
 * Espacio dedicado de práctica en video sin saturar Hostinger:
 * - Sección 1: Prácticas Abiertas (incrustación ligera desde YouTube con youtube-nocookie.com).
 * - Sección 2: Sala Privada de Miembros (protección verificada del lado del servidor; los videos
 *   privados jamás se envían en el HTML a visitantes no autorizados).
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$can_view_private = tattva_user_can_access_private_classes();
$clases_url       = get_permalink();
$membership_pid   = absint( get_theme_mod( 'tattva_wc_membership_product_id', 0 ) );
$membership_cta   = tattva_whatsapp_url( 'Hola David, deseo información para acceder a la Sala Privada de Clases de Tattva Shala.' );

if ( $membership_pid > 0 && function_exists( 'wc_get_product' ) ) {
	$m_product = wc_get_product( $membership_pid );
	if ( $m_product && $m_product->is_purchasable() ) {
		$checkout_base  = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
		$membership_cta = add_query_arg( 'add-to-cart', $membership_pid, $checkout_base );
	}
}

$public_classes = new WP_Query(
	array(
		'post_type'      => 'clase_shala',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'meta_query'     => array(
			'relation' => 'OR',
			array(
				'key'     => '_tattva_class_access',
				'value'   => 'publica',
				'compare' => '=',
			),
			array(
				'key'     => '_tattva_class_access',
				'compare' => 'NOT EXISTS',
			),
		),
	)
);

$private_classes = new WP_Query(
	array(
		'post_type'      => 'clase_shala',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'meta_query'     => array(
			array(
				'key'     => '_tattva_class_access',
				'value'   => 'privada',
				'compare' => '=',
			),
		),
	)
);
?>

<main id="primary" class="bg-[#F4F1EA]">
	<!-- Apertura Editorial -->
	<section class="pt-32 md:pt-40 pb-16 md:pb-20 border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10">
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
							'label' => 'Clases',
							'url'   => '',
						),
					)
				);
				echo '</div>';
			}
			?>
			<div class="max-w-3xl">
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-5">
					Archivo de Práctica en Video · Acceso Abierto &amp; Sala Privada
				</p>
				<h1 class="font-editorial font-normal text-[clamp(2.4rem,4.8vw,4rem)] leading-[1.06] text-[#1C2226] text-balance">
					Clases guiadas, técnica y estudio sostenido.
				</h1>
				<p class="mt-6 text-[15px] md:text-base leading-[1.75] text-[#526670] max-w-2xl">
					Sesiones estructuradas de Ashtanga, Hatha, Pranayama y biomecánica aplicada. Las clases abiertas se transmiten desde YouTube y la sala privada reúne las secuencias completas y talleres de profundidad para alumnos miembros.
				</p>
			</div>
		</div>
	</section>

	<!-- Sección 1: Clases Públicas / Abiertas (YouTube) -->
	<section id="clases-abiertas" class="py-20 md:py-24 border-b border-hairline" data-journal-section>
		<div class="max-w-[1280px] mx-auto px-6 md:px-10">
			<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-10 border-b border-hairline">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Acceso Libre · YouTube</p>
					<h2 class="font-editorial font-normal text-[clamp(1.9rem,3.4vw,2.9rem)] leading-[1.08] text-[#1C2226]">
						Prácticas Abiertas
					</h2>
				</div>

				<div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtrar clases abiertas por disciplina">
					<button type="button" data-journal-filter="all" class="px-4 py-2 text-xs font-medium bg-[#1C2226] text-[#F4F1EA] cursor-pointer whitespace-nowrap">Todas</button>
					<button type="button" data-journal-filter="ashtanga" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">Ashtanga</button>
					<button type="button" data-journal-filter="hatha" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">Hatha</button>
					<button type="button" data-journal-filter="pranayama" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">Pranayama</button>
					<button type="button" data-journal-filter="biomecanica" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">Biomecánica</button>
				</div>
			</div>

			<?php if ( $public_classes->have_posts() ) : ?>
				<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php
					while ( $public_classes->have_posts() ) :
						$public_classes->the_post();
						$discipline = get_post_meta( get_the_ID(), '_tattva_class_discipline', true ) ?: 'Práctica';
						$duration   = get_post_meta( get_the_ID(), '_tattva_class_duration', true );
						$level      = get_post_meta( get_the_ID(), '_tattva_class_level', true );
						$video_url  = get_post_meta( get_the_ID(), '_tattva_class_video_url', true );
						$notes      = get_post_meta( get_the_ID(), '_tattva_class_notes', true );
						$disc_slug  = sanitize_title( remove_accents( $discipline ) );
						?>
						<article data-journal-card data-categories="<?php echo esc_attr( $disc_slug ); ?>" class="bg-[#EBE6DC] border border-hairline flex flex-col justify-between">
							<div>
								<?php tattva_render_class_video_embed( $video_url, get_the_title() ); ?>
								<div class="p-6">
									<p class="text-xs text-[#526670] tabular-nums">
										<span class="text-[#B8865B]"><?php echo esc_html( $discipline ); ?></span>
										<?php if ( ! empty( $duration ) ) : ?>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $duration ); ?></span>
										<?php endif; ?>
										<?php if ( ! empty( $level ) ) : ?>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $level ); ?></span>
										<?php endif; ?>
									</p>
									<h3 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug">
										<?php the_title(); ?>
									</h3>
									<?php if ( has_excerpt() ) : ?>
										<p class="mt-3 text-sm leading-[1.7] text-[#526670]"><?php echo esc_html( get_the_excerpt() ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $notes ) ) : ?>
										<p class="mt-4 pt-3 border-t border-hairline text-xs leading-[1.65] text-[#1C2226]/80">
											<?php echo esc_html( $notes ); ?>
										</p>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<div class="mt-10 bg-[#EBE6DC] border border-hairline p-8 max-w-2xl">
					<p class="text-sm text-[#526670] leading-relaxed">
						<?php esc_html_e( 'Añade tus primeras clases abiertas desde WP Admin → Clases Shala pegando el enlace de YouTube. Aparecerán automáticamente aquí con reproductor ligero y sin consumir almacenamiento de Hostinger.', 'tattva-shala' ); ?>
					</p>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Sección 2: Sala Privada de Miembros (Control de acceso en servidor) -->
	<section id="sala-privada" class="bg-[#EBE6DC] py-20 md:py-28">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10">
			<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10 border-b border-hairline">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Membresía · Acceso Protegido</p>
					<h2 class="font-editorial font-normal text-[clamp(1.9rem,3.4vw,2.9rem)] leading-[1.08] text-[#1C2226]">
						Sala Privada de Práctica
					</h2>
				</div>

				<?php if ( $can_view_private ) : ?>
					<div class="text-xs text-[#526670] flex items-center gap-3">
						<span>Sesión activa: <strong class="text-[#1C2226]"><?php echo esc_html( wp_get_current_user()->display_name ); ?></strong></span>
						<span aria-hidden="true">·</span>
						<a href="<?php echo esc_url( wp_logout_url( $clases_url ) ); ?>" class="text-[#1C2226] hover:text-[#B8865B] transition-colors">
							Cerrar sesión
						</a>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $can_view_private ) : ?>
				<?php if ( $private_classes->have_posts() ) : ?>
					<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
						<?php
						while ( $private_classes->have_posts() ) :
							$private_classes->the_post();
							$discipline = get_post_meta( get_the_ID(), '_tattva_class_discipline', true ) ?: 'Práctica';
							$duration   = get_post_meta( get_the_ID(), '_tattva_class_duration', true );
							$level      = get_post_meta( get_the_ID(), '_tattva_class_level', true );
							$video_url  = get_post_meta( get_the_ID(), '_tattva_class_video_url', true );
							$notes      = get_post_meta( get_the_ID(), '_tattva_class_notes', true );
							?>
							<article class="bg-[#F4F1EA] border border-hairline flex flex-col justify-between">
								<div>
									<?php tattva_render_class_video_embed( $video_url, get_the_title() ); ?>
									<div class="p-6">
										<p class="text-xs text-[#526670] tabular-nums">
											<span class="text-[#B8865B]">Miembros</span>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $discipline ); ?></span>
											<?php if ( ! empty( $duration ) ) : ?>
												<span aria-hidden="true"> · </span>
												<span><?php echo esc_html( $duration ); ?></span>
											<?php endif; ?>
										</p>
										<h3 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug">
											<?php the_title(); ?>
										</h3>
										<?php if ( ! empty( $level ) ) : ?>
											<p class="mt-1 text-xs text-[#526670]"><?php echo esc_html( $level ); ?></p>
										<?php endif; ?>
										<?php if ( has_excerpt() ) : ?>
											<p class="mt-3 text-sm leading-[1.7] text-[#526670]"><?php echo esc_html( get_the_excerpt() ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $notes ) ) : ?>
											<p class="mt-4 pt-3 border-t border-hairline text-xs leading-[1.65] text-[#1C2226]/80">
												<?php echo esc_html( $notes ); ?>
											</p>
										<?php endif; ?>
									</div>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<div class="mt-10 bg-[#F4F1EA] border border-hairline p-8 max-w-2xl">
						<p class="text-sm text-[#526670]">
							<?php esc_html_e( 'Tienes acceso habilitado a la Sala Privada. Cuando se publiquen clases marcadas como «Privada · Solo Miembros» en Clases Shala aparecerán aquí.', 'tattva-shala' ); ?>
						</p>
					</div>
				<?php endif; ?>

			<?php else : ?>
				<!-- Puerta de acceso protegida: los enlaces privados NO se imprimen en el HTML -->
				<div class="mt-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
					<div class="lg:col-span-7 bg-[#F4F1EA] border border-hairline p-8 md:p-10">
						<p class="text-xs tracking-[0.14em] text-[#B8865B] mb-3">Contenido reservado para alumnos miembros</p>
						<h3 class="font-editorial text-3xl text-[#1C2226] leading-tight">
							Secuencias completas, laboratorios biomecánicos y estudio de Pranayama.
						</h3>
						<p class="mt-4 text-[15px] leading-[1.75] text-[#526670]">
							La Sala Privada aloja clases de larga duración, progresiones de Serie Primaria, ajustes biomecánicos detallados y prácticas de respiración sin anuncios ni distracciones.
						</p>

						<?php if ( $private_classes->have_posts() ) : ?>
							<div class="mt-8 pt-6 border-t border-hairline">
								<p class="text-xs tracking-[0.12em] text-[#526670] mb-4">
									<?php
									printf(
										/* translators: %d: number of private classes */
										esc_html__( 'Catálogo disponible en Sala Privada (%d sesiones)', 'tattva-shala' ),
										(int) $private_classes->found_posts
									);
									?>
								</p>
								<ul class="divide-y divide-hairline border-t border-b border-hairline">
									<?php
									while ( $private_classes->have_posts() ) :
										$private_classes->the_post();
										$disc = get_post_meta( get_the_ID(), '_tattva_class_discipline', true );
										$dur  = get_post_meta( get_the_ID(), '_tattva_class_duration', true );
										?>
										<li class="py-3 flex items-center justify-between gap-4 text-sm">
											<span class="text-[#1C2226]"><?php the_title(); ?></span>
											<span class="text-xs text-[#526670] whitespace-nowrap tabular-nums">
												<?php echo esc_html( trim( $disc . ( $dur ? ' · ' . $dur : '' ) ) ); ?>
											</span>
										</li>
									<?php endwhile; ?>
								</ul>
								<?php wp_reset_postdata(); ?>
							</div>
						<?php endif; ?>

						<div class="mt-8">
							<a
								href="<?php echo esc_url( $membership_cta ); ?>"
								<?php echo $membership_pid > 0 ? '' : 'target="_blank" rel="noopener noreferrer"'; ?>
								class="inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#B8865B] transition-colors whitespace-nowrap"
							>
								<?php echo $membership_pid > 0 ? esc_html__( 'Adquirir acceso a la Sala Privada', 'tattva-shala' ) : esc_html__( 'Solicitar membresía por WhatsApp', 'tattva-shala' ); ?>
							</a>
						</div>
					</div>

					<div class="lg:col-span-5 bg-[#F4F1EA] border border-hairline p-8 md:p-10">
						<?php if ( ! is_user_logged_in() ) : ?>
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">¿Ya eres miembro?</p>
							<h3 class="font-editorial text-2xl text-[#1C2226]">Ingresar a la Sala Privada</h3>
							<div class="mt-6 tattva-login-form">
								<?php
								wp_login_form(
									array(
										'redirect'       => esc_url_raw( $clases_url . '#sala-privada' ),
										'label_username' => __( 'Usuario o correo', 'tattva-shala' ),
										'label_password' => __( 'Contraseña', 'tattva-shala' ),
										'label_remember' => __( 'Mantener sesión', 'tattva-shala' ),
										'label_log_in'   => __( 'Entrar a la Sala Privada', 'tattva-shala' ),
									)
								);
								?>
							</div>
						<?php else : ?>
							<p class="text-xs tracking-[0.14em] text-[#B8865B] mb-2">Sesión iniciada sin membresía activa</p>
							<h3 class="font-editorial text-2xl text-[#1C2226]">Tu cuenta aún no tiene acceso privado</h3>
							<p class="mt-3 text-sm leading-relaxed text-[#526670]">
								Has iniciado sesión como <strong><?php echo esc_html( wp_get_current_user()->display_name ); ?></strong>, pero tu perfil aún no cuenta con el rol «Miembro Tattva Shala». Escríbenos o completa tu inscripción para activar el acceso automáticamente.
							</p>
							<a href="<?php echo esc_url( wp_logout_url( $clases_url ) ); ?>" class="mt-6 inline-block text-xs font-medium text-[#1C2226] hover:text-[#B8865B]">
								Cambiar de cuenta →
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();