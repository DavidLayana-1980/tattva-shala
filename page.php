<?php

/**
 * Standard Page Template — Tattva Shala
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
    ?>
        <article id="page-<?php the_ID(); ?>" <?php post_class('max-w-[960px] mx-auto px-6 md:px-10'); ?>>
            <header class="pb-10 border-b border-hairline">
                <p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Tattva Shala</p>
                <h1 class="font-editorial font-normal text-[clamp(2.25rem,4.2vw,3.5rem)] leading-[1.08] text-[#1C2226]">
                    <?php the_title(); ?>
                </h1>
            </header>

            <?php if (has_post_thumbnail()) : ?>
                <figure class="mt-10 overflow-hidden bg-[#EBE6DC] aspect-[16/9]">
                    <?php the_post_thumbnail('tattva-editorial-wide', array('class' => 'w-full h-full object-cover')); ?>
                </figure>
            <?php endif; ?>

            <div class="mt-12 tattva-prose max-w-[740px]">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>

<?php
get_footer();
