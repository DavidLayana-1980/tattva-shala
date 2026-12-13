<?php
/**
 * Single Post Template — Bitácora Editorial Gráfica (Estilo Cereal / Kinfolk)
 * En laptop/escritorio, el texto y las imágenes comparten exactamente el mismo ancho (980px).
 * Las fotografías verticales se adaptan íntegramente sin recortar encuadres ni rostros.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Barra de progreso de lectura ultrasutil -->
<div class="tattva-reading-progress" aria-hidden="true">
	<div class="tattva-reading-progress-bar" data-reading-progress-bar></div>
</div>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24">
	<?php
	while ( have_posts() ) :
		the_post();
		$post_id        = get_the_ID();
		$categories     = get_the_category( $post_id );
		$primary_cat    = ! empty( $categories ) ? $categories[0] : null;
		$cat_name       = $primary_cat ? $primary_cat->name : __( 'Bitácora', 'tattva-shala' );
		$cat_link       = $primary_cat ? get_category_link( $primary_cat->term_id ) : '';
		$blog_url       = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' );
		$cover_url      = tattva_get_post_cover_url( $post_id, 'tattva-editorial-wide' );
		$cover_fallback = function_exists( 'tattva_get_post_cover_fallback_url' ) ? tattva_get_post_cover_fallback_url( $post_id ) : '';
		$cover_alt      = function_exists( 'tattva_get_post_cover_alt' ) ? tattva_get_post_cover_alt( $post_id ) : wp_strip_all_tags( get_the_title() );
		$cover_caption  = get_post_meta( $post_id, '_tattva_external_cover_caption', true );
		if ( empty( $cover_caption ) && has_post_thumbnail( $post_id ) ) {
			$cover_caption = get_the_post_thumbnail_caption( $post_id );
		}
		$subtitle    = function_exists( 'tattva_get_post_subtitle' ) ? tattva_get_post_subtitle( $post_id ) : ( has_excerpt() ? get_the_excerpt() : '' );
		$location    = trim( (string) get_post_meta( $post_id, '_tattva_post_location', true ) );
		$author_name = function_exists( 'tattva_get_public_author_name' ) ? tattva_get_public_author_name( $post_id ) : 'David Layana';
		$post_tags   = get_the_tags( $post_id );
		$permalink   = get_permalink( $post_id );
		$share_title = wp_strip_all_tags( get_the_title( $post_id ) );
		$origen_url  = function_exists( 'tattva_get_origen_url' ) ? tattva_get_origen_url() : home_url( '/origen/' );
		$clases_url  = home_url( '/clases/' );

		// Artículos relacionados: prioriza etiquetas compartidas y categoría principal (hasta 3 entradas).
		$related_ids = array();
		$tag_ids     = ( ! empty( $post_tags ) && ! is_wp_error( $post_tags ) ) ? wp_list_pluck( $post_tags, 'term_id' ) : array();

		if ( ! empty( $tag_ids ) ) {
			$tag_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'post__not_in'        => array( $post_id ),
					'tag__in'             => $tag_ids,
					'ignore_sticky_posts' => true,
					'fields'              => 'ids',
				)
			);
			$related_ids = array_merge( $related_ids, $tag_query->posts );
		}

		if ( count( $related_ids ) < 3 && $primary_cat ) {
			$cat_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3 - count( $related_ids ),
					'post__not_in'        => array_merge( array( $post_id ), $related_ids ),
					'cat'                 => (int) $primary_cat->term_id,
					'ignore_sticky_posts' => true,
					'fields'              => 'ids',
				)
			);
			$related_ids = array_merge( $related_ids, $cat_query->posts );
		}

		if ( count( $related_ids ) < 3 ) {
			$fallback_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3 - count( $related_ids ),
					'post__not_in'        => array_merge( array( $post_id ), $related_ids ),
					'ignore_sticky_posts' => true,
					'fields'              => 'ids',
				)
			);
			$related_ids = array_merge( $related_ids, $fallback_query->posts );
		}

		$related_query = ! empty( $related_ids ) ? new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'post__in'            => $related_ids,
				'orderby'             => 'post__in',
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
			)
		) : null;
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> data-editorial-article>
			<!-- Cabecera editorial -->
			<header class="max-w-[980px] mx-auto px-6 md:px-10 text-center">
				<?php
				if ( function_exists( 'tattva_render_breadcrumbs' ) ) {
					$crumbs = array(
						array(
							'label' => 'Inicio',
							'url'   => home_url( '/' ),
						),
						array(
							'label' => 'Bitácora',
							'url'   => $blog_url,
						),
					);
					if ( $primary_cat ) {
						$crumbs[] = array(
							'label' => $cat_name,
							'url'   => $cat_link,
						);
					}
					$crumbs[] = array(
						'label' => $share_title,
						'url'   => '',
					);
					echo '<div class="mb-6 flex justify-center">';
					tattva_render_breadcrumbs( $crumbs );
					echo '</div>';
				}
				?>
				<div class="flex flex-wrap items-center justify-center gap-2 text-xs text-[#526670]">
					<?php if ( ! empty( $cat_link ) ) : ?>
						<a href="<?php echo esc_url( $cat_link ); ?>" class="text-[#86552E] font-medium hover:underline"><?php echo esc_html( $cat_name ); ?></a>
					<?php else : ?>
						<span class="text-[#86552E] font-medium"><?php echo esc_html( $cat_name ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $location ) : ?>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html( $location ); ?></span>
					<?php endif; ?>
					<span aria-hidden="true">·</span>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( tattva_reading_time( $post_id ) ); ?></span>
				</div>

				<h1 class="mt-5 font-editorial font-normal text-[clamp(2.25rem,4.4vw,3.65rem)] leading-[1.08] text-[#1C2226]">
					<?php the_title(); ?>
				</h1>

				<?php if ( '' !== $subtitle ) : ?>
					<p class="mt-5 font-editorial italic text-xl md:text-2xl leading-[1.48] text-[#526670] max-w-2xl mx-auto">
						<?php echo esc_html( $subtitle ); ?>
					</p>
				<?php endif; ?>

				<p class="mt-7 pt-5 border-t border-hairline text-xs text-[#526670]">
					<?php
					printf(
						/* translators: %s: author name */
						esc_html__( 'Por %s · Tattva Shala', 'tattva-shala' ),
						esc_html( $author_name )
					);
					?>
				</p>
			</header>

			<!-- Fotografía destacada: mismo ancho exacto que el texto (980px), sin recortar fotos verticales -->
			<?php if ( ! empty( $cover_url ) ) : ?>
				<figure class="tattva-single-cover mt-12 md:mt-16 w-full max-w-[980px] mx-auto px-6 md:px-10">
					<div class="tattva-cover-frame bg-[#EBE6DC] overflow-hidden flex items-center justify-center">
						<img
							src="<?php echo esc_url( $cover_url ); ?>"
							alt="<?php echo esc_attr( $cover_alt ); ?>"
							loading="eager"
							fetchpriority="high"
							decoding="async"
							referrerpolicy="no-referrer"
							data-tattva-editorial-img="1"
							data-tattva-cover-img="1"
							<?php echo '' !== $cover_fallback ? 'data-tattva-drive-fallback="' . esc_url( $cover_fallback ) . '"' : ''; ?>
							class="tattva-cover-img"
						>
					</div>
					<?php if ( ! empty( $cover_caption ) ) : ?>
						<figcaption class="mt-3 text-xs md:text-sm font-editorial italic text-[#526670]">
							<?php echo esc_html( $cover_caption ); ?>
						</figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<!-- Cuerpo del ensayo: exactamente el mismo ancho (980px) que las imágenes en laptop/escritorio -->
			<div class="mt-14 md:mt-16 w-full max-w-[980px] mx-auto px-6 md:px-10 tattva-prose" data-reading-content>
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="mt-10 pt-6 border-t border-hairline text-xs text-[#526670]">' . esc_html__( 'Páginas:', 'tattva-shala' ),
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<!-- Etiquetas temáticas y barra sobria para compartir -->
			<footer class="mt-16 max-w-[980px] mx-auto px-6 md:px-10">
				<div class="pt-8 border-t border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-6">
					<div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-[#526670]">
						<?php if ( ! empty( $post_tags ) && ! is_wp_error( $post_tags ) ) : ?>
							<span class="tracking-[0.08em] uppercase text-[11px] text-[#526670]"><?php esc_html_e( 'Temas:', 'tattva-shala' ); ?></span>
							<?php foreach ( $post_tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="text-[#1C2226] border-b border-hairline hover:border-[#86552E] hover:text-[#86552E] transition-colors pb-0.5">
									#<?php echo esc_html( $tag->name ); ?>
								</a>
							<?php endforeach; ?>
						<?php else : ?>
							<span><?php echo esc_html( $cat_name ); ?><?php echo '' !== $location ? ' · ' . esc_html( $location ) : ''; ?></span>
						<?php endif; ?>
					</div>

					<div class="flex flex-wrap items-center gap-4 text-xs">
						<span class="tracking-[0.08em] uppercase text-[11px] text-[#526670]"><?php esc_html_e( 'Compartir:', 'tattva-shala' ); ?></span>
						<button
							type="button"
							data-copy-article-url="<?php echo esc_url( $permalink ); ?>"
							class="text-[#1C2226] hover:text-[#86552E] border-b border-hairline hover:border-[#86552E] pb-0.5 transition-colors cursor-pointer"
						>
							<?php esc_html_e( 'Copiar enlace', 'tattva-shala' ); ?>
						</button>
						<a
							href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( $share_title . ' — ' . $permalink ) ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="text-[#526670] hover:text-[#1C2226] transition-colors"
						>
							WhatsApp ↗
						</a>
						<a
							href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $permalink ) ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="text-[#526670] hover:text-[#1C2226] transition-colors"
						>
							Facebook ↗
						</a>
						<a
							href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $permalink ) ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="text-[#526670] hover:text-[#1C2226] transition-colors"
						>
							LinkedIn ↗
						</a>
					</div>
				</div>

				<!-- Colofón editorial discreto: puente sobrio hacia el resto de Tattva Shala -->
				<aside aria-label="<?php esc_attr_e( 'Acerca del autor y la escuela', 'tattva-shala' ); ?>" class="mt-12 bg-[#EBE6DC] border border-hairline p-7 md:p-9 flex flex-col md:flex-row md:items-center justify-between gap-6">
					<div class="max-w-xl">
						<p class="text-[11px] tracking-[0.14em] uppercase text-[#86552E] mb-2">
							<?php echo esc_html( $author_name ); ?> · Tattva Shala
						</p>
						<p class="font-editorial text-xl md:text-2xl text-[#1C2226] leading-snug">
							<?php esc_html_e( 'Ensayos de práctica, estudio tradicional y crónicas de camino.', 'tattva-shala' ); ?>
						</p>
						<p class="mt-2 text-xs md:text-sm leading-[1.7] text-[#526670]">
							<?php esc_html_e( 'Si este texto resonó con tu práctica, puedes recorrer el origen de la escuela, explorar sesiones abiertas o conocer las próximas inmersiones.', 'tattva-shala' ); ?>
						</p>
					</div>
					<div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium shrink-0">
						<a href="<?php echo esc_url( $origen_url ); ?>" class="text-[#1C2226] hover:text-[#86552E] border-b border-hairline hover:border-[#86552E] pb-0.5 transition-colors">
							<?php esc_html_e( 'Origen →', 'tattva-shala' ); ?>
						</a>
						<a href="<?php echo esc_url( $clases_url ); ?>" class="text-[#1C2226] hover:text-[#86552E] border-b border-hairline hover:border-[#86552E] pb-0.5 transition-colors">
							<?php esc_html_e( 'Clases →', 'tattva-shala' ); ?>
						</a>
						<a href="<?php echo esc_url( home_url( '/#en-ruta' ) ); ?>" class="text-[#1C2226] hover:text-[#86552E] border-b border-hairline hover:border-[#86552E] pb-0.5 transition-colors">
							<?php esc_html_e( 'Inmersiones →', 'tattva-shala' ); ?>
						</a>
					</div>
				</aside>
			</footer>

			<!-- Continuar leyendo: hasta 3 artículos relacionados -->
			<?php if ( $related_query && $related_query->have_posts() ) : ?>
				<section aria-label="<?php esc_attr_e( 'Continuar leyendo', 'tattva-shala' ); ?>" class="mt-20 max-w-[980px] mx-auto px-6 md:px-10 pt-12 border-t border-hairline">
					<div class="flex items-end justify-between gap-4 mb-8">
						<div>
							<p class="text-[11px] tracking-[0.14em] uppercase text-[#526670] mb-2"><?php esc_html_e( 'En la Bitácora', 'tattva-shala' ); ?></p>
							<h2 class="font-editorial text-2xl md:text-3xl text-[#1C2226] leading-tight"><?php esc_html_e( 'Continuar leyendo', 'tattva-shala' ); ?></h2>
						</div>
						<a href="<?php echo esc_url( $blog_url ); ?>" class="text-xs font-medium text-[#526670] hover:text-[#86552E] transition-colors whitespace-nowrap">
							<?php esc_html_e( 'Ver toda la Bitácora →', 'tattva-shala' ); ?>
						</a>
					</div>

					<div class="grid grid-cols-1 md:grid-cols-3 gap-7">
						<?php
						while ( $related_query->have_posts() ) :
							$related_query->the_post();
							$rel_id       = get_the_ID();
							$rel_cover    = tattva_get_post_cover_url( $rel_id, 'tattva-editorial-card' );
							$rel_fallback = function_exists( 'tattva_get_post_cover_fallback_url' ) ? tattva_get_post_cover_fallback_url( $rel_id ) : '';
							$rel_alt      = function_exists( 'tattva_get_post_cover_alt' ) ? tattva_get_post_cover_alt( $rel_id ) : wp_strip_all_tags( get_the_title() );
							$rel_cats     = get_the_category( $rel_id );
							$rel_cat_name = ! empty( $rel_cats ) ? $rel_cats[0]->name : __( 'Bitácora', 'tattva-shala' );
							$rel_loc      = trim( (string) get_post_meta( $rel_id, '_tattva_post_location', true ) );
							?>
							<article class="bg-[#EBE6DC] border border-hairline flex flex-col justify-between">
								<a href="<?php the_permalink(); ?>" class="tattva-card-media-wrap block overflow-hidden aspect-[4/3] bg-[#EBE6DC] flex items-center justify-center">
									<?php if ( ! empty( $rel_cover ) ) : ?>
										<img
											src="<?php echo esc_url( $rel_cover ); ?>"
											alt="<?php echo esc_attr( $rel_alt ); ?>"
											loading="lazy"
											decoding="async"
											referrerpolicy="no-referrer"
											data-tattva-card-img="1"
											<?php echo '' !== $rel_fallback ? 'data-tattva-drive-fallback="' . esc_url( $rel_fallback ) . '"' : ''; ?>
											class="w-full h-full object-cover transition-transform duration-500 hover:scale-[1.02]"
										>
									<?php else : ?>
										<?php
										tattva_render_theme_image(
											'cronicas-india.jpg',
											$rel_alt,
											array(
												'class' => 'w-full h-full object-cover transition-transform duration-500 hover:scale-[1.02]',
												'sizes' => '(max-width: 768px) 100vw, 33vw',
											)
										);
										?>
									<?php endif; ?>
								</a>
								<div class="p-6 flex-1 flex flex-col justify-between">
									<div>
										<p class="text-[11px] text-[#526670]">
											<span class="text-[#86552E] font-medium"><?php echo esc_html( $rel_cat_name ); ?></span>
											<?php if ( '' !== $rel_loc ) : ?>
												<span aria-hidden="true"> · </span>
												<span><?php echo esc_html( $rel_loc ); ?></span>
											<?php endif; ?>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( tattva_reading_time( $rel_id ) ); ?></span>
										</p>
										<h3 class="mt-2.5 font-editorial text-xl text-[#1C2226] leading-snug">
											<a href="<?php the_permalink(); ?>" class="hover:text-[#86552E] transition-colors"><?php the_title(); ?></a>
										</h3>
									</div>
									<a href="<?php the_permalink(); ?>" class="mt-5 pt-3 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#86552E]">
										<?php esc_html_e( 'Leer →', 'tattva-shala' ); ?>
									</a>
								</div>
							</article>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					</div>
				</section>
			<?php endif; ?>

			<!-- Navegación entre entradas de la Bitácora -->
			<nav aria-label="<?php esc_attr_e( 'Navegación de artículos', 'tattva-shala' ); ?>" class="mt-16 max-w-[980px] mx-auto px-6 md:px-10 pt-10 border-t border-hairline grid grid-cols-1 sm:grid-cols-2 gap-8">
				<div>
					<?php
					$prev_post = get_previous_post();
					if ( $prev_post ) :
						?>
						<span class="text-xs text-[#526670] block mb-2"><?php esc_html_e( '← Entrada anterior', 'tattva-shala' ); ?></span>
						<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="font-editorial text-2xl text-[#1C2226] hover:text-[#86552E] transition-colors">
							<?php echo esc_html( get_the_title( $prev_post ) ); ?>
						</a>
					<?php endif; ?>
				</div>

				<div class="sm:text-right">
					<?php
					$next_post = get_next_post();
					if ( $next_post ) :
						?>
						<span class="text-xs text-[#526670] block mb-2"><?php esc_html_e( 'Entrada siguiente →', 'tattva-shala' ); ?></span>
						<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="font-editorial text-2xl text-[#1C2226] hover:text-[#86552E] transition-colors">
							<?php echo esc_html( get_the_title( $next_post ) ); ?>
						</a>
					<?php endif; ?>
				</div>
			</nav>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();