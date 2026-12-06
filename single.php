<?php

/**
 * Single Post Template — Bitácora Editorial Gráfica (Estilo Cereal / Kinfolk)
 * Prioriza fotografías HD desde URLs externas (Google Drive / jsDelivr / CDN)
 * sin compresión destructiva de WordPress y soporta bloques fluidos de video.
 *
 * @package Tattva_Shala
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24">
    <?php
    while (have_posts()) :
        the_post();
        $categories    = get_the_category();
        $cat_name      = ! empty($categories) ? $categories[0]->name : __('Bitácora', 'tattva-shala');
        $cover_url     = tattva_get_post_cover_url(get_the_ID(), 'tattva-editorial-wide');
        $cover_caption = get_post_meta(get_the_ID(), '_tattva_external_cover_caption', true);
        if (empty($cover_caption) && has_post_thumbnail()) {
            $cover_caption = get_the_post_thumbnail_caption();
        }
        $location = get_post_meta(get_the_ID(), '_tattva_post_location', true);
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <!-- Cabecera editorial -->
            <header class="max-w-[920px] mx-auto px-6 md:px-10 text-center">
                <div class="flex flex-wrap items-center justify-center gap-2 text-xs text-[#526670]">
                    <span class="text-[#B8865B] font-medium"><?php echo esc_html($cat_name); ?></span>
                    <?php if (! empty($location)) : ?>
                        <span aria-hidden="true">·</span>
                        <span><?php echo esc_html($location); ?></span>
                    <?php endif; ?>
                    <span aria-hidden="true">·</span>
                    <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                    <span aria-hidden="true">·</span>
                    <span><?php echo esc_html(tattva_reading_time()); ?></span>
                </div>

                <h1 class="mt-5 font-editorial font-normal text-[clamp(2.25rem,4.5vw,3.75rem)] leading-[1.08] text-[#1C2226]">
                    <?php the_title(); ?>
                </h1>

                <?php if (has_excerpt()) : ?>
                    <p class="mt-5 font-editorial italic text-xl md:text-2xl leading-[1.45] text-[#526670] max-w-2xl mx-auto">
                        <?php echo esc_html(get_the_excerpt()); ?>
                    </p>
                <?php endif; ?>

                <p class="mt-7 pt-5 border-t border-hairline text-xs text-[#526670]">
                    <?php
                    printf(
                        /* translators: %s: author name */
                        esc_html__('Por %s · Tattva Shala', 'tattva-shala'),
                        esc_html(get_the_author())
                    );
                    ?>
                </p>
            </header>

            <!-- Fotografía destacada a ancho completo HD (Externa o Local) -->
            <?php if (! empty($cover_url)) : ?>
                <figure class="mt-12 md:mt-16 max-w-[1440px] mx-auto px-0 md:px-10">
                    <div class="overflow-hidden bg-[#EBE6DC] aspect-[16/9]">
                        <img
                            src="<?php echo esc_url($cover_url); ?>"
                            alt="<?php the_title_attribute(); ?>"
                            loading="eager"
                            decoding="async"
                            referrerpolicy="no-referrer"
                            class="w-full h-full object-cover object-center">
                    </div>
                    <?php if (! empty($cover_caption)) : ?>
                        <figcaption class="mt-3 px-6 md:px-0 text-xs font-editorial italic text-[#526670]">
                            <?php echo esc_html($cover_caption); ?>
                        </figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <!-- Cuerpo del ensayo con soporte automático para fotos externas HD a ancho completo -->
            <div class="mt-14 md:mt-20 max-w-[740px] mx-auto px-6 md:px-8 tattva-prose">
                <?php
                the_content();

                wp_link_pages(
                    array(
                        'before' => '<nav class="mt-10 pt-6 border-t border-hairline text-xs text-[#526670]">' . esc_html__('Páginas:', 'tattva-shala'),
                        'after'  => '</nav>',
                    )
                );
                ?>
            </div>

            <!-- Navegación entre entradas de la Bitácora -->
            <nav aria-label="<?php esc_attr_e('Navegación de artículos', 'tattva-shala'); ?>" class="mt-20 max-w-[1040px] mx-auto px-6 md:px-10 pt-10 border-t border-hairline grid grid-cols-1 sm:grid-cols-2 gap-8">
                <div>
                    <?php
                    $prev_post = get_previous_post();
                    if ($prev_post) :
                    ?>
                        <span class="text-xs text-[#526670] block mb-2"><?php esc_html_e('← Entrada anterior', 'tattva-shala'); ?></span>
                        <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="font-editorial text-2xl text-[#1C2226] hover:text-[#B8865B] transition-colors">
                            <?php echo esc_html(get_the_title($prev_post)); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="sm:text-right">
                    <?php
                    $next_post = get_next_post();
                    if ($next_post) :
                    ?>
                        <span class="text-xs text-[#526670] block mb-2"><?php esc_html_e('Entrada siguiente →', 'tattva-shala'); ?></span>
                        <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="font-editorial text-2xl text-[#1C2226] hover:text-[#B8865B] transition-colors">
                            <?php echo esc_html(get_the_title($next_post)); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>
        </article>
    <?php endwhile; ?>
</main>

<?php
get_footer();
