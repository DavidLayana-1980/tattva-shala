<?php
/**
 * Main Fallback Index Template — Tattva Shala
 * Garantiza cumplimiento del estándar de temas WordPress y estructura HTML semántica limpia.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$img_base = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24">
	<div class="max-w-[1280px] mx-auto px-6 md:px-10">
		<header class="pb-10 border-b border-hairline">
			<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Archivo · Tattva Shala</p>
			<h1 class="font-editorial font-normal text-[clamp(2.25rem,4.5vw,3.75rem)] leading-[1.06] text-[#1C2226]">
				<?php
				if ( is_search() ) {
					printf(
						/* translators: %s: search query */
						esc_html__( 'Búsqueda: «%s»', 'tattva-shala' ),
						esc_html( get_search_query() )
					);
				} else {
					esc_html_e( 'Bitácora Tattva Shala', 'tattva-shala' );
				}
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php
				while ( have_posts() ) :
					the_post();
					$cover_url = tattva_get_post_cover_url( get_the_ID(), 'tattva-editorial-card' ) ?: $img_base . 'cronicas-india.jpg';
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-[#EBE6DC] border border-hairline flex flex-col justify-between' ); ?>>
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
						<div class="p-7 flex-1 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#526670]">
									<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<span aria-hidden="true"> · </span>
									<span><?php echo esc_html( tattva_reading_time() ); ?></span>
								</p>
								<h2 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug">
									<a href="<?php the_permalink(); ?>" class="hover:text-[#B8865B] transition-colors"><?php the_title(); ?></a>
								</h2>
								<div class="mt-3 text-sm leading-[1.7] text-[#526670]">
									<?php the_excerpt(); ?>
								</div>
							</div>
							<a href="<?php the_permalink(); ?>" class="mt-6 pt-4 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#B8865B]">
								<?php esc_html_e( 'Leer ensayo →', 'tattva-shala' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Paginación de entradas', 'tattva-shala' ); ?>" class="mt-14 pt-8 border-t border-hairline flex justify-center gap-4 text-xs">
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
				<?php esc_html_e( 'No se encontraron publicaciones disponibles.', 'tattva-shala' ); ?>
			</p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();