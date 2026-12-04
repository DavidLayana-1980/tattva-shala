</main>

<!-- Píldora flotante del cursor para el carrusel arrastrable (Desktop) -->
<div id="drag-cursor" class="fixed top-0 left-0 pointer-events-none z-50 hidden md:flex items-center justify-center w-20 h-20 rounded-full bg-[#1E3540] text-[#F7F7F5] text-[10px] uppercase tracking-[0.2em] font-medium opacity-0 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2">
    Drag
</div>

<footer id="contacto" class="border-t border-[rgba(30,53,64,0.14)] bg-[#EFECE6] px-6 md:px-14 pt-20 pb-12 mt-24 text-[#1E3540]">
    <div class="max-w-[1480px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-12 pb-16 border-b border-[rgba(30,53,64,0.14)]">
        <!-- Columna 1: Manifiesto breve -->
        <div class="md:col-span-5">
            <p class="text-xs uppercase tracking-[0.2em] text-[#C6A984] mb-4">Tattva Shala — Yoga & Movimiento</p>
            <h2 class="font-editorial text-3xl md:text-4xl leading-snug mb-6">
                Rigor técnico, respiración consciente y práctica real sin adornos.
            </h2>
            <p class="text-sm text-[#526670] leading-relaxed max-w-md">
                Sede permanente abierta todo el año en Guayaquil y encuentros itinerantes de Ashtanga, Hatha y Bikram alrededor del mundo.
            </p>
        </div>

        <!-- Columna 2: Navegación -->
        <div class="md:col-span-3 md:col-start-7">
            <p class="text-xs uppercase tracking-[0.2em] text-[#526670] mb-4">Explorar</p>
            <ul class="space-y-3 text-sm">
                <li><a href="<?php echo esc_url( home_url( '/#filosofia' ) ); ?>" class="hover:text-[#C6A984] transition-colors">Los 5 Pilares</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#estudio' ) ); ?>" class="hover:text-[#C6A984] transition-colors">Estudio Permanente (Guayaquil)</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#retiros' ) ); ?>" class="hover:text-[#C6A984] transition-colors">Próximas Paradas & Lodges</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#bitacora' ) ); ?>" class="hover:text-[#C6A984] transition-colors">Bitácora de Viaje y Filosofía</a></li>
            </ul>
        </div>

        <!-- Columna 3: Contacto Directo -->
        <div class="md:col-span-3">
            <p class="text-xs uppercase tracking-[0.2em] text-[#526670] mb-4">Conexión Directa</p>
            <ul class="space-y-3 text-sm">
                <li><a href="https://wa.me/593000000000" target="_blank" rel="noopener" class="hover:text-[#C6A984] transition-colors">WhatsApp de la Shala →</a></li>
                <li><a href="mailto:hola@tattvashala.com" class="hover:text-[#C6A984] transition-colors">hola@tattvashala.com</a></li>
                <li class="pt-2 flex gap-4 text-xs uppercase tracking-widest text-[#526670]">
                    <a href="#" class="hover:text-[#1E3540]">Instagram</a>
                    <a href="#" class="hover:text-[#1E3540]">YouTube</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="max-w-[1480px] mx-auto pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-[#526670] gap-4">
        <p>© <?php echo date( 'Y' ); ?> Tattva Shala — David Layana. Todos los derechos reservados.</p>
        <p class="tracking-widest uppercase text-[10px]">Ashtanga · Hatha · Bikram</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
