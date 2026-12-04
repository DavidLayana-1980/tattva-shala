<?php get_header(); ?>

<section class="px-6 md:px-14 pt-36 pb-24 max-w-[1080px] mx-auto">
    <?php while ( have_posts() ) : the_post(); ?>
        <header class="mb-12 pb-8 border-b border-[var(--color-border)]">
            <h1 class="font-editorial text-4xl md:text-6xl leading-tight text-[var(--color-slate)]">
                <?php the_title(); ?>
            </h1>
        </header>

        <div class="space-y-6 text-base leading-relaxed text-[var(--color-slate)]">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>
</section>

<?php get_footer(); ?>