<?php get_header(); ?>

<section class="px-6 md:px-14 pt-36 pb-24 max-w-[1480px] mx-auto">
    <header class="mb-14 pb-8 border-b border-[var(--color-border)]">
        <p class="text-xs uppercase tracking-[0.22em] text-[var(--color-sand)] mb-3">Archivo Editorial</p>
        <h1 class="font-editorial text-4xl md:text-6xl leading-none text-[var(--color-slate)]">
            Bitácora de Práctica y Viaje
        </h1>
    </header>

    <?php if ( have_posts() ) : ?>
        <div class="border-t border-[var(--color-slate)]">
            <?php while ( have_posts() ) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="group py-7 border-b border-[var(--color-border)] flex flex-col md:flex-row md:items-center justify-between gap-4 hover:px-3 transition-all duration-300">
                    <h2 class="font-editorial text-2xl md:text-3xl group-hover:text-[var(--color-sand)] transition-colors">
                        <?php the_title(); ?>
                    </h2>
                    <div class="flex items-center gap-6 text-xs uppercase tracking-[0.16em] text-[var(--color-slate-muted)]">
                        <span><?php echo get_the_date( 'M Y' ); ?></span>
                        <span>→</span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p class="text-sm text-[var(--color-slate-muted)]">No hay publicaciones disponibles todavía.</p>
    <?php endif; ?>
</section>

<?php get_footer(); ?>