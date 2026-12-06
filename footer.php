<?php

/**
 * Footer Template — Tattva Shala
 *
 * @package Tattva_Shala
 */

if (! defined('ABSPATH')) {
    exit;
}

$whatsapp_general = tattva_whatsapp_url('Hola David, deseo recibir información sobre horarios y programas de Tattva Shala.');
?>

<footer class="bg-[#1C2226] text-[#F4F1EA]">
    <div class="max-w-[1280px] mx-auto px-6 md:px-10 py-16 md:py-24">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-14 border-b border-[#F4F1EA]/15">
            <div class="md:col-span-5">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="font-logo text-3xl tracking-[0.06em] text-[#F4F1EA]">
                    <?php bloginfo('name'); ?>
                </a>
                <p class="mt-4 text-sm leading-[1.75] text-[#F4F1EA]/75 max-w-sm">
                    Yoga tradicional, rigor técnico, biomecánica aplicada y estudio directo del linaje clásico. Sede permanente en Guayaquil e inmersiones itinerantes.
                </p>
                <p lang="sa" class="mt-6 font-devanagari text-sm text-[#B8865B]">
                    योगश्चित्तवृत्तिनीरोधः
                </p>
            </div>

            <div class="md:col-span-3">
                <h3 class="text-xs tracking-[0.14em] text-[#F4F1EA]/55 mb-5">
                    <?php esc_html_e('Secciones', 'tattva-shala'); ?>
                </h3>
                <ul class="space-y-3 text-sm text-[#F4F1EA]/80">
                    <li><a href="<?php echo esc_url(tattva_get_origen_url()); ?>" class="hover:text-[#B8865B] transition-colors">Origen · Acerca de mí</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#sede')); ?>" class="hover:text-[#B8865B] transition-colors">Sede Guayaquil</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#disciplinas')); ?>" class="hover:text-[#B8865B] transition-colors">Disciplinas &amp; Método</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#en-ruta')); ?>" class="hover:text-[#B8865B] transition-colors">Próximas Rutas</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#biblioteca')); ?>" class="hover:text-[#B8865B] transition-colors">Biblioteca Shala</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#bitacora')); ?>" class="hover:text-[#B8865B] transition-colors">Bitácora Editorial</a></li>
                </ul>
            </div>

            <div class="md:col-span-4">
                <h3 class="text-xs tracking-[0.14em] text-[#F4F1EA]/55 mb-5">
                    <?php esc_html_e('Contacto Directo & Sede', 'tattva-shala'); ?>
                </h3>
                <p class="text-sm text-[#F4F1EA]/80 leading-relaxed">
                    Guayaquil, Ecuador<br>
                    Práctica matinal Mysore · Lunes a Sábado
                </p>
                <a
                    href="<?php echo $whatsapp_general; ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-6 inline-flex items-center justify-center px-6 py-3 border border-[#B8865B] text-[#F4F1EA] text-xs font-medium tracking-[0.06em] hover:bg-[#B8865B] transition-colors whitespace-nowrap">
                    <?php esc_html_e('Escribir por WhatsApp', 'tattva-shala'); ?>
                </a>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-[#F4F1EA]/55">
            <p>&copy; <?php echo esc_html(gmdate('Y')); ?> Tattva Shala · David Layana. <?php esc_html_e('Todos los derechos reservados.', 'tattva-shala'); ?></p>
            <p>Ashtanga · Hatha · Bikram · Vipassana</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>