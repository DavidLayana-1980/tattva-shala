<?php
/**
 * Search Results Template — Tattva Shala
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24 min-h-[75vh]">
	<div class="max-w-[1280px] mx-auto px-6 md:px-10">
		<header class="pb-10 border-b border-hairline flex flex-col lg:flex-row lg:items-end justify-between gap-6">
			<div>
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Resultados de búsqueda · Tattva Shala</p>
				<h1 class="font-editorial font-normal text-[clamp(2.2rem,4.4vw,3.6rem)] leading-[1.06] text-[#1C2226]">
					<?php
					printf(
						/* translators: %s: search query */
						esc_html__( 'Búsqueda: «%s»', 'tattva-shala' ),
						esc_html( get_search_query() )
					);
					?>
				</h1>
			</div>

			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-stretch">
				<label for="search-results-input" class="sr-only"><?php esc_html_e( 'Buscar en Tattva Shala', 'tattva-shala' ); ?></label>
				<input
					id="search-results-input"
					type="search"
					name="s"
					value="<?php echo esc_attr( get_search_query() ); ?>"
					placeholder="<?php esc_attr_e( 'Buscar...', 'tattva-shala' ); ?>"
					class="bg-[#EBE6DC] border border-hairline px-4 py-2.5 text-sm text-[#1C2226] placeholder:text-[#526670] w-56 sm:w-64"
				>
				<button type="submit" class="px-5 py-2.5 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#86552E] transition-colors cursor-pointer whitespace-nowrap">
					<?php esc_html_e( 'Buscar', 'tattva-shala' ); ?>
				</button>
			</form>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php
				while ( have_posts() ) :
					the_post();
					$cover_url = tattva_get_post_cover_url( get_the_ID(), 'tattva-editorial-card' );
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-[#EBE6DC] border border-hairline flex flex-col justify-between' ); ?>>
						<?php if ( ! empty( $cover_url ) ) : ?>
							<a href="<?php the_permalink(); ?>" class="block overflow-hidden aspect-[4/3] bg-[#1C2226]">
								<img
									src="<?php echo esc_url( $cover_url ); ?>"
									alt="<?php the_title_attribute(); ?>"
									width="960"
									height="720"
									loading="lazy"
									decoding="async"
									referrerpolicy="no-referrer"
									class="w-full h-full object-cover"
								>
							</a>
						<?php endif; ?>
						<div class="p-7 flex-1 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#526670]">
									<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								</p>
								<h2 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug">
									<a href="<?php the_permalink(); ?>" class="hover:text-[#86552E] transition-colors"><?php the_title(); ?></a>
								</h2>
								<div class="mt-3 text-sm leading-[1.7] text-[#526670]">
									<?php the_excerpt(); ?>
								</div>
							</div>
							<a href="<?php the_permalink(); ?>" class="mt-6 pt-4 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#86552E]">
								<?php esc_html_e( 'Abrir resultado →', 'tattva-shala' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Paginación de resultados', 'tattva-shala' ); ?>" class="tattva-pagination mt-14 pt-8 border-t border-hairline flex flex-wrap justify-center gap-2 text-xs">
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
			<div class="mt-12 bg-[#EBE6DC] border border-hairline p-8 max-w-xl">
				<p class="text-sm text-[#526670] leading-relaxed">
					<?php esc_html_e( 'No se encontraron publicaciones que coincidan con tu búsqueda. Prueba con otro término o regresa a la Bitácora.', 'tattva-shala' ); ?>
				</p>
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' ) ); ?>" class="mt-5 inline-block text-xs font-medium text-[#1C2226] hover:text-[#86552E]">
					<?php esc_html_e( 'Ir a la Bitácora →', 'tattva-shala' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();