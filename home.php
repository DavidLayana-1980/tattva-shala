<?php

/**
 * Blog Index Template (Bitácora Editorial Centralizada) — Tattva Shala
 * Permite alternar visualmente entre [Práctica & Técnica] y [En Ruta & Crónicas de Viaje]
 * con portadas HD externas.
 *
 * @package Tattva_Shala
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$img_base   = get_template_directory_uri() . '/assets/images/';
$active_cat = isset($_GET['categoria']) ? sanitize_key(wp_unslash($_GET['categoria'])) : 'all';
$paged      = max(1, (int) get_query_var('paged'));

$query_args = array(
    'post_type'      => 'post',
    'posts_per_page' => 9,
    'paged'          => $paged,
);

if (in_array($active_cat, array('practica-y-tecnica', 'en-ruta-y-viajes'), true)) {
    $query_args['category_name'] = $active_cat;
}

$bitacora_query = new WP_Query($query_args);
$blog_url       = get_permalink(get_option('page_for_posts')) ?: home_url('/bitacora/');
?>

<main id="primary" class="bg-[#F4F1EA] pt-28 md:pt-36 pb-24">
    <div class="max-w-[1280px] mx-auto px-6 md:px-10">
        <header class="pb-10 border-b border-hairline flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Bitácora Editorial · Revista de Práctica y Viaje</p>
                <h1 class="font-editorial font-normal text-[clamp(2.25rem,4.5vw,3.75rem)] leading-[1.06] text-[#1C2226]">
                    Bitácora Tattva Shala
                </h1>
            </div>

            <nav aria-label="<?php esc_attr_e('Filtrar bitácora por sección', 'tattva-shala'); ?>" class="flex flex-wrap items-center gap-2">
                <a
                    href="<?php echo esc_url($blog_url); ?>"
                    class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'all' === $active_cat ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>">
                    Todas las Entradas
                </a>
                <a
                    href="<?php echo esc_url(add_query_arg('categoria', 'practica-y-tecnica', $blog_url)); ?>"
                    class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'practica-y-tecnica' === $active_cat ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>">
                    Práctica &amp; Técnica
                </a>
                <a
                    href="<?php echo esc_url(add_query_arg('categoria', 'en-ruta-y-viajes', $blog_url)); ?>"
                    class="px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'en-ruta-y-viajes' === $active_cat ? 'bg-[#1C2226] text-[#F4F1EA]' : 'border border-hairline text-[#526670] hover:text-[#1C2226]'; ?>">
                    En Ruta &amp; Crónicas de Viaje
                </a>
            </nav>
        </header>

        <?php if ($bitacora_query->have_posts()) : ?>
            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $post_index = 0;
                while ($bitacora_query->have_posts()) :
                    $bitacora_query->the_post();
                    $is_lead   = (0 === $post_index && 1 === $paged);
                    $cats      = get_the_category();
                    $cat_name  = ! empty($cats) ? $cats[0]->name : __('Bitácora', 'tattva-shala');
                    $cover_url = tattva_get_post_cover_url(get_the_ID(), $is_lead ? 'tattva-editorial-wide' : 'tattva-editorial-card');
                    if (empty($cover_url)) {
                        $cover_url = $img_base . 'cronicas-india.jpg';
                    }
                    $post_index++;
                ?>
                    <article class="<?php echo $is_lead ? 'md:col-span-2 lg:col-span-3 grid grid-cols-1 lg:grid-cols-12 border border-hairline bg-[#EBE6DC]' : 'bg-[#EBE6DC] border border-hairline flex flex-col justify-between'; ?>">
                        <a href="<?php the_permalink(); ?>" class="<?php echo $is_lead ? 'lg:col-span-7 block overflow-hidden aspect-[16/10] bg-[#1C2226]' : 'block overflow-hidden aspect-[4/3] bg-[#1C2226]'; ?>">
                            <img
                                src="<?php echo esc_url($cover_url); ?>"
                                alt="<?php the_title_attribute(); ?>"
                                loading="<?php echo $is_lead ? 'eager' : 'lazy'; ?>"
                                decoding="async"
                                referrerpolicy="no-referrer"
                                class="w-full h-full object-cover">
                        </a>

                        <div class="<?php echo $is_lead ? 'lg:col-span-5 p-8 md:p-10 flex flex-col justify-between' : 'p-7 flex-1 flex flex-col justify-between'; ?>">
                            <div>
                                <p class="text-xs text-[#526670]">
                                    <span class="text-[#B8865B]"><?php echo esc_html($cat_name); ?></span>
                                    <span aria-hidden="true"> · </span>
                                    <span><?php echo esc_html(get_the_date()); ?></span>
                                    <span aria-hidden="true"> · </span>
                                    <span><?php echo esc_html(tattva_reading_time()); ?></span>
                                </p>
                                <h2 class="mt-3 font-editorial <?php echo $is_lead ? 'text-3xl md:text-4xl' : 'text-2xl'; ?> text-[#1C2226] leading-tight">
                                    <a href="<?php the_permalink(); ?>" class="hover:text-[#B8865B] transition-colors"><?php the_title(); ?></a>
                                </h2>
                                <div class="mt-4 text-sm leading-[1.7] text-[#526670]">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="mt-6 pt-4 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#B8865B]">
                                <?php esc_html_e('Leer ensayo →', 'tattva-shala'); ?>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="mt-14 pt-8 border-t border-hairline flex justify-center gap-4 text-xs">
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
            </div>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <p class="mt-12 text-sm text-[#526670]"><?php esc_html_e('No se encontraron entradas en esta sección.', 'tattva-shala'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
