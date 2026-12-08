<?php
/**
 * Single Post Template — Bitácora Editorial Gráfica (Estilo Cereal / Kinfolk)
 * En laptop/escritorio, el texto de cada artículo comparte exactamente el mismo ancho
 * que las imágenes del artículo (1120px). En teléfono conserva el diseño actual.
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
		$categories    = get_the_category();
		$primary_cat   = ! empty( $categories ) ? $categories[0] : null;
		$cat_name      = $primary_cat ? $primary_cat->name : __( 'Bitácora', 'tattva-shala' );
		$cat_link      = $primary_cat ? get_category_link( $primary_cat->term_id ) : '';
		$blog_url      = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' );
		$cover_url     = tattva_get_post_cover_url( get_the_ID(), 'tattva-editorial-wide' );
		$cover_caption = get_post_meta( get_the_ID(), '_tattva_external_cover_caption', true );
		if ( empty( $cover_caption ) && has_post_thumbnail() ) {
			$cover_caption = get_the_post_thumbnail_caption();
		}
		$location    = get_post_meta( get_the_ID(), '_tattva_post_location', true );
		$author_name = function_exists( 'tattva_get_public_author_name' ) ? tattva_get_public_author_name( get_the_ID() ) : 'David Layana';
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<!-- Cabecera editorial -->
			<header class="max-w-[920px] mx-auto px-6 md:px-10 text-center">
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
						'label' => wp_strip_all_tags( get_the_title() ),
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
					<?php if ( ! empty( $location ) ) : ?>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html( $location ); ?></span>
					<?php endif; ?>
					<span aria-hidden="true">·</span>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( tattva_reading_time() ); ?></span>
				</div>

				<h1 class="mt-5 font-editorial font-normal text-[clamp(2.25rem,4.5vw,3.75rem)] leading-[1.08] text-[#1C2226]">
					<?php the_title(); ?>
				</h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="mt-5 font-editorial italic text-xl md:text-2xl leading-[1.45] text-[#526670] max-w-2xl mx-auto">
						<?php echo esc_html( get_the_excerpt() ); ?>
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

			<!-- Fotografía destacada centrada al mismo ancho exacto del cuerpo editorial (1120px) -->
			<?php if ( ! empty( $cover_url ) ) : ?>
				<figure class="tattva-single-cover mt-12 md:mt-16 w-full max-w-[1120px] mx-auto px-6 md:px-10">
					<div class="overflow-hidden bg-[#EBE6DC] aspect-[16/9]">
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
					</div>
					<?php if ( ! empty( $cover_caption ) ) : ?>
						<figcaption class="mt-3 text-xs font-editorial italic text-[#526670]">
							<?php echo esc_html( $cover_caption ); ?>
						</figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<!-- Cuerpo del ensayo con exactamente el mismo ancho que las imágenes en laptop/escritorio -->
			<div class="mt-14 md:mt-20 w-full max-w-[1120px] mx-auto px-6 md:px-10 tattva-prose">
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

			<!-- Navegación entre entradas de la Bitácora -->
			<nav aria-label="<?php esc_attr_e( 'Navegación de artículos', 'tattva-shala' ); ?>" class="mt-20 max-w-[1120px] mx-auto px-6 md:px-10 pt-10 border-t border-hairline grid grid-cols-1 sm:grid-cols-2 gap-8">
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