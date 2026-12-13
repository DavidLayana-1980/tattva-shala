<?php
/**
 * Archive & Category Template — Silos Temáticos de la Bitácora Tattva Shala
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$blog_url   = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' );
$term_title = single_term_title( '', false ) ?: wp_strip_all_tags( get_the_archive_title() );
$term_desc  = term_description();
$cat_prac   = get_category_by_slug( 'practica-y-tecnica' );
$cat_ruta   = get_category_by_slug( 'en-ruta-y-viajes' );
?>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24">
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
						'label' => 'Bitácora',
						'url'   => $blog_url,
					),
					array(
						'label' => $term_title,
						'url'   => '',
					),
				)
			);
			echo '</div>';
		}
		?>

		<header class="pb-10 border-b border-hairline flex flex-col lg:flex-row lg:items-end justify-between gap-6">
			<div class="max-w-2xl">
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Archivo de Categoría · Bitácora Tattva Shala</p>
				<h1 class="font-editorial font-normal text-[clamp(2.25rem,4.5vw,3.75rem)] leading-[1.06] text-[#1C2226]">
					<?php echo esc_html( $term_title ); ?>
				</h1>
				<?php if ( ! empty( $term_desc ) ) : ?>
					<div class="mt-4 text-sm leading-[1.7] text-[#526670]">
						<?php echo wp_kses_post( $term_desc ); ?>
					</div>
				<?php endif; ?>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Secciones de la Bitácora', 'tattva-shala' ); ?>" class="flex flex-wrap items-center gap-2">
				<a href="<?php echo esc_url( $blog_url ); ?>" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] transition-colors whitespace-nowrap">
					Todas las Entradas
				</a>
				<?php if ( $cat_prac ) : ?>
					<a
						href="<?php echo esc_url( get_category_link( $cat_prac->term_id ) ); ?>"
						class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo is_category( 'practica-y-tecnica' ) ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>"
					>
						Práctica &amp; Técnica
					</a>
				<?php endif; ?>
				<?php if ( $cat_ruta ) : ?>
					<a
						href="<?php echo esc_url( get_category_link( $cat_ruta->term_id ) ); ?>"
						class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo is_category( 'en-ruta-y-viajes' ) ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>"
					>
						En Ruta &amp; Crónicas de Viaje
					</a>
				<?php endif; ?>
			</nav>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php
				$idx = 0;
				while ( have_posts() ) :
					the_post();
					$is_first       = ( 0 === $idx && ! is_paged() );
					$card_id        = get_the_ID();
					$cover_url      = tattva_get_post_cover_url( $card_id, 'tattva-editorial-card' );
					$cover_fallback = function_exists( 'tattva_get_post_cover_fallback_url' ) ? tattva_get_post_cover_fallback_url( $card_id ) : '';
					$cover_alt      = function_exists( 'tattva_get_post_cover_alt' ) ? tattva_get_post_cover_alt( $card_id ) : wp_strip_all_tags( get_the_title() );
					$card_location  = trim( (string) get_post_meta( $card_id, '_tattva_post_location', true ) );
					$cats           = get_the_category( $card_id );
					$cat_name       = ! empty( $cats ) ? $cats[0]->name : __( 'Bitácora', 'tattva-shala' );
					$idx++;
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-[#EBE6DC] border border-hairline flex flex-col justify-between' ); ?>>
						<a href="<?php the_permalink(); ?>" class="tattva-card-media-wrap block overflow-hidden aspect-[4/3] bg-[#EBE6DC] flex items-center justify-center">
							<?php if ( ! empty( $cover_url ) ) : ?>
								<img
									src="<?php echo esc_url( $cover_url ); ?>"
									alt="<?php echo esc_attr( $cover_alt ); ?>"
									loading="<?php echo $is_first ? 'eager' : 'lazy'; ?>"
									<?php echo $is_first ? 'fetchpriority="high"' : ''; ?>
									decoding="async"
									referrerpolicy="no-referrer"
									data-tattva-card-img="1"
									<?php echo '' !== $cover_fallback ? 'data-tattva-drive-fallback="' . esc_url( $cover_fallback ) . '"' : ''; ?>
									class="w-full h-full object-cover transition-transform duration-500 hover:scale-[1.03]"
								>
							<?php else : ?>
								<?php
								tattva_render_theme_image(
									'cronicas-india.jpg',
									$cover_alt,
									array(
										'loading'       => $is_first ? 'eager' : 'lazy',
										'fetchpriority' => $is_first ? 'high' : '',
										'class'         => 'w-full h-full object-cover transition-transform duration-500 hover:scale-[1.03]',
										'sizes'         => '(max-width: 768px) 100vw, 33vw',
									)
								);
								?>
							<?php endif; ?>
						</a>
						<div class="p-7 flex-1 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#526670]">
									<span class="text-[#86552E] font-medium"><?php echo esc_html( $cat_name ); ?></span>
									<?php if ( '' !== $card_location ) : ?>
										<span aria-hidden="true"> · </span>
										<span><?php echo esc_html( $card_location ); ?></span>
									<?php endif; ?>
									<span aria-hidden="true"> · </span>
									<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<span aria-hidden="true"> · </span>
									<span><?php echo esc_html( tattva_reading_time( $card_id ) ); ?></span>
								</p>
								<h2 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug">
									<a href="<?php the_permalink(); ?>" class="hover:text-[#86552E] transition-colors"><?php the_title(); ?></a>
								</h2>
								<div class="mt-3 text-sm leading-[1.7] text-[#526670]">
									<?php the_excerpt(); ?>
								</div>
							</div>
							<a href="<?php the_permalink(); ?>" class="mt-6 pt-4 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#86552E]">
								<?php esc_html_e( 'Leer ensayo completo →', 'tattva-shala' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Paginación de archivo', 'tattva-shala' ); ?>" class="tattva-pagination mt-14 pt-8 border-t border-hairline flex flex-wrap justify-center gap-2 text-xs">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'prev_text' => '← Anterior',
							'next_text' => 'Siguiente →',
						)
					)
				);
				?>
			</nav>
		<?php else : ?>
			<p class="mt-12 text-sm text-[#526670]">
				<?php esc_html_e( 'Aún no existen ensayos publicados en esta categoría.', 'tattva-shala' ); ?>
			</p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();