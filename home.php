<?php
/**
 * Blog Index Template (Bitácora Editorial Centralizada) — Tattva Shala
 * Muestra todas las publicaciones ordenadas de más nueva a más antigua con paginación
 * completa (sin límite total ni duplicados) y búsqueda discreta.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base   = get_template_directory_uri() . '/assets/images/';
$active_cat = isset( $_GET['categoria'] ) ? sanitize_key( wp_unslash( $_GET['categoria'] ) ) : 'all';
$paged      = max( 1, (int) get_query_var( 'paged' ) );

$query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 9,
	'paged'               => $paged,
	'orderby'             => 'date',
	'order'               => 'DESC',
	'ignore_sticky_posts' => true,
);

if ( in_array( $active_cat, array( 'practica-y-tecnica', 'en-ruta-y-viajes' ), true ) ) {
	$query_args['category_name'] = $active_cat;
}

$bitacora_query = new WP_Query( $query_args );
$blog_url       = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' );
$cat_prac       = get_category_by_slug( 'practica-y-tecnica' );
$cat_ruta       = get_category_by_slug( 'en-ruta-y-viajes' );
$url_prac       = $cat_prac ? get_category_link( $cat_prac->term_id ) : add_query_arg( 'categoria', 'practica-y-tecnica', $blog_url );
$url_ruta       = $cat_ruta ? get_category_link( $cat_ruta->term_id ) : add_query_arg( 'categoria', 'en-ruta-y-viajes', $blog_url );
?>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24">
	<div class="max-w-[1280px] mx-auto px-6 md:px-10">
		<header class="pb-10 border-b border-hairline flex flex-col lg:flex-row lg:items-end justify-between gap-6">
			<div>
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Bitácora Editorial · Archivo Completo</p>
				<h1 class="font-editorial font-normal text-[clamp(2.25rem,4.5vw,3.75rem)] leading-[1.06] text-[#1C2226]">
					Bitácora Tattva Shala
				</h1>
			</div>

			<div class="flex flex-col sm:flex-row sm:items-center gap-3">
				<nav aria-label="<?php esc_attr_e( 'Filtrar bitácora por sección', 'tattva-shala' ); ?>" class="flex flex-wrap items-center gap-2">
					<a
						href="<?php echo esc_url( $blog_url ); ?>"
						class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'all' === $active_cat ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>"
					>
						Todas las Entradas
					</a>
					<a
						href="<?php echo esc_url( $url_prac ); ?>"
						class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'practica-y-tecnica' === $active_cat ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>"
					>
						Práctica &amp; Técnica
					</a>
					<a
						href="<?php echo esc_url( $url_ruta ); ?>"
						class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'en-ruta-y-viajes' === $active_cat ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>"
					>
						En Ruta &amp; Crónicas de Viaje
					</a>
				</nav>

				<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-stretch">
					<label for="bitacora-search-input" class="sr-only"><?php esc_html_e( 'Buscar en la bitácora', 'tattva-shala' ); ?></label>
					<input
						id="bitacora-search-input"
						type="search"
						name="s"
						value="<?php echo esc_attr( get_search_query() ); ?>"
						placeholder="<?php esc_attr_e( 'Buscar artículo...', 'tattva-shala' ); ?>"
						class="bg-[#EBE6DC] border border-hairline px-3.5 py-2 text-xs text-[#1C2226] placeholder:text-[#526670] w-44 sm:w-48"
					>
					<button type="submit" class="px-3.5 py-2 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#86552E] transition-colors cursor-pointer whitespace-nowrap">
						<?php esc_html_e( 'Buscar', 'tattva-shala' ); ?>
					</button>
				</form>
			</div>
		</header>

		<?php if ( $bitacora_query->have_posts() ) : ?>
			<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php
				$post_index = 0;
				while ( $bitacora_query->have_posts() ) :
					$bitacora_query->the_post();
					$is_lead        = ( 0 === $post_index && 1 === $paged );
					$card_id        = get_the_ID();
					$cats           = get_the_category( $card_id );
					$cat_name       = ! empty( $cats ) ? $cats[0]->name : __( 'Bitácora', 'tattva-shala' );
					$cover_url      = tattva_get_post_cover_url( $card_id, $is_lead ? 'tattva-editorial-wide' : 'tattva-editorial-card' );
					$cover_fallback = function_exists( 'tattva_get_post_cover_fallback_url' ) ? tattva_get_post_cover_fallback_url( $card_id ) : '';
					$cover_alt      = function_exists( 'tattva_get_post_cover_alt' ) ? tattva_get_post_cover_alt( $card_id ) : wp_strip_all_tags( get_the_title() );
					$card_location  = trim( (string) get_post_meta( $card_id, '_tattva_post_location', true ) );
					$post_index++;
					?>
					<article class="<?php echo $is_lead ? 'md:col-span-2 lg:col-span-3 grid grid-cols-1 lg:grid-cols-12 border border-hairline bg-[#EBE6DC]' : 'bg-[#EBE6DC] border border-hairline flex flex-col justify-between'; ?>">
						<a href="<?php the_permalink(); ?>" class="<?php echo $is_lead ? 'tattva-card-media-wrap lg:col-span-7 block overflow-hidden aspect-[16/10] bg-[#EBE6DC] flex items-center justify-center' : 'tattva-card-media-wrap block overflow-hidden aspect-[4/3] bg-[#EBE6DC] flex items-center justify-center'; ?>">
							<?php if ( ! empty( $cover_url ) ) : ?>
								<img
									src="<?php echo esc_url( $cover_url ); ?>"
									alt="<?php echo esc_attr( $cover_alt ); ?>"
									loading="<?php echo $is_lead ? 'eager' : 'lazy'; ?>"
									<?php echo $is_lead ? 'fetchpriority="high"' : ''; ?>
									decoding="async"
									referrerpolicy="no-referrer"
									data-tattva-card-img="1"
									<?php echo '' !== $cover_fallback ? 'data-tattva-drive-fallback="' . esc_url( $cover_fallback ) . '"' : ''; ?>
									class="w-full h-full object-cover"
								>
							<?php else : ?>
								<?php
								tattva_render_theme_image(
									'cronicas-india.jpg',
									$cover_alt,
									array(
										'loading'       => $is_lead ? 'eager' : 'lazy',
										'fetchpriority' => $is_lead ? 'high' : '',
										'sizes'         => $is_lead ? '(max-width: 1024px) 100vw, 60vw' : '(max-width: 768px) 100vw, 33vw',
									)
								);
								?>
							<?php endif; ?>
						</a>

						<div class="<?php echo $is_lead ? 'lg:col-span-5 p-8 md:p-10 flex flex-col justify-between' : 'p-7 flex-1 flex flex-col justify-between'; ?>">
							<div>
								<p class="text-xs text-[#526670]">
									<?php if ( ! empty( $cats ) ) : ?>
										<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" class="text-[#86552E] font-medium hover:underline"><?php echo esc_html( $cat_name ); ?></a>
									<?php else : ?>
										<span class="text-[#86552E] font-medium"><?php echo esc_html( $cat_name ); ?></span>
									<?php endif; ?>
									<?php if ( '' !== $card_location ) : ?>
										<span aria-hidden="true"> · </span>
										<span><?php echo esc_html( $card_location ); ?></span>
									<?php endif; ?>
									<span aria-hidden="true"> · </span>
									<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<span aria-hidden="true"> · </span>
									<span><?php echo esc_html( tattva_reading_time( $card_id ) ); ?></span>
								</p>
								<h2 class="mt-3 font-editorial <?php echo $is_lead ? 'text-3xl md:text-4xl' : 'text-2xl'; ?> text-[#1C2226] leading-tight">
									<a href="<?php the_permalink(); ?>" class="hover:text-[#86552E] transition-colors"><?php the_title(); ?></a>
								</h2>
								<div class="mt-4 text-sm leading-[1.7] text-[#526670]">
									<?php the_excerpt(); ?>
								</div>
							</div>

							<a href="<?php the_permalink(); ?>" class="mt-6 pt-4 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#86552E]">
								<?php esc_html_e( 'Leer ensayo →', 'tattva-shala' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php if ( $bitacora_query->max_num_pages > 1 ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Paginación de la Bitácora', 'tattva-shala' ); ?>" class="tattva-pagination mt-14 pt-8 border-t border-hairline flex flex-wrap justify-center gap-2 text-xs">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'total'     => $bitacora_query->max_num_pages,
								'current'   => $paged,
								'prev_text' => '← Anterior',
								'next_text' => 'Siguiente →',
							)
						)
					);
					?>
				</nav>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p class="mt-12 text-sm text-[#526670]"><?php esc_html_e( 'No se encontraron entradas en esta sección.', 'tattva-shala' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();