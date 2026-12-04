<?php get_header(); ?>

<article class="px-6 md:px-14 pt-36 pb-24 max-w-[920px] mx-auto">
    <?php while ( have_posts() ) : the_post(); ?>
        <header class="mb-12 pb-8 border-b border-[var(--color-border)]">
            <div class="flex items-center gap-4 text-xs uppercase tracking-[0.2em] text-[var(--color-sand)] mb-4">
                <span><?php echo get_the_date( 'd M Y' ); ?></span>
                <span>·</span>
                <span><?php the_category( ', ' ); ?></span>
            </div>
            <h1 class="font-editorial text-4xl md:text-6xl leading-tight text-[var(--color-slate)]">
                <?php the_title(); ?>
            </h1>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="mb-12 overflow-hidden bg-[var(--color-paper-alt)]">
                <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
            </div>
        <?php endif; ?>

        <div class="space-y-6 text-base md:text-lg leading-relaxed text-[var(--color-slate)]">
            <?php the_content(); ?>
        </div>

        <footer class="mt-16 pt-8 border-t border-[var(--color-border)] flex justify-between items-center text-xs uppercase tracking-[0.18em]">
            <a href="<?php echo esc_url( home_url( '/#bitacora' ) ); ?>" class="hover:text-[var(--color-sand)] transition-colors">
                ← Volver a la Bitácora
            </a>
        </footer>
    <?php endwhile; ?>
</article>

<?php get_footer(); ?>