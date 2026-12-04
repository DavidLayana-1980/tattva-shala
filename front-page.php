<?php get_header(); ?>


<!-- =========================================================
     00. HERO MONUMENTAL (Escalera en móvil + Superposición en desktop)
========================================================= -->
<section class="hy-hero" style="padding-top: 135px !important;">
    <div class="hy-top-row hy-reveal-item">
        <div class="hy-line-mask">
            <h1 class="hy-word-line">YOGA</h1>
        </div>

        <div class="hy-seal-giant hy-fade-late">
            <svg viewBox="0 0 200 200" fill="none" class="seal-spin">
                <path d="M100 10 C112 10, 118 22, 130 25 C142 28, 152 20, 162 28 C172 36, 168 49, 175 60 C182 71, 195 72, 197 85 C199 98, 187 105, 187 118 C187 131, 197 140, 192 152 C187 164, 174 163, 165 172 C156 181, 158 194, 146 198 C134 202, 126 191, 113 192 C100 193, 94 204, 81 201 C68 198, 67 185, 55 179 C43 173, 32 180, 23 171 C14 162, 22 150, 16 138 C10 126, -2 124, 1 111 C4 98, 16 94, 18 81 C20 68, 10 58, 17 47 C24 36, 37 40, 47 31 C57 22, 57 9, 70 6 C83 3, 88 10, 100 10 Z" stroke="currentColor" stroke-width="0.7"/>
                <path transform="rotate(15 100 100)" d="M100 10 C112 10, 118 22, 130 25 C142 28, 152 20, 162 28 C172 36, 168 49, 175 60 C182 71, 195 72, 197 85 C199 98, 187 105, 187 118 C187 131, 197 140, 192 152 C187 164, 174 163, 165 172 C156 181, 158 194, 146 198 C134 202, 126 191, 113 192 C100 193, 94 204, 81 201 C68 198, 67 185, 55 179 C43 173, 32 180, 23 171 C14 162, 22 150, 16 138 C10 126, -2 124, 1 111 C4 98, 16 94, 18 81 C20 68, 10 58, 17 47 C24 36, 37 40, 47 31 C57 22, 57 9, 70 6 C83 3, 88 10, 100 10 Z" stroke="currentColor" stroke-width="0.5"/>
            </svg>
            <div class="hy-seal-text">
                Shala Permanente<br>& Retiros en Ruta
            </div>
        </div>
    </div>

    <div class="hy-bottom-row">
        <div class="hy-photo-box hy-photo-enter">
            <div class="hy-photo-frame">
                <img 
                    src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=900&q=85" 
                    alt="Práctica de Ashtanga, Hatha Y Bikram Yoga en Tattva Shala"
                >
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:0.75rem; font-size:10px; letter-spacing:0.2em; text-transform:uppercase; color:var(--color-slate-muted);">
                <span>Guayaquil · Ecuador</span>
                <span>Ashtanga · Hatha · Bikram</span>
            </div>
        </div>

        <div class="hy-overlap-text">
            <div class="hy-reveal-item">
                <div class="hy-line-mask">
                    <p class="hy-word-line">ESPACIO</p>
                </div>
            </div>
            <p class="hy-subline-italic hy-fade-late">práctica y quietud.</p>

            <div class="hy-hero-copy hy-fade-late">
                <p style="font-size:15px; line-height:1.7; color:var(--color-slate-muted); margin-bottom:1.75rem;">
                    La casa de la esencia: estudio dedicado al rigor técnico, el discernimiento y la práctica real del yoga tradicional, con sede permanente e inmersiones itinerantes.
                </p>
                <div style="display:flex; flex-wrap:wrap; gap:1rem;">
                    <a href="#estudio" class="btn-slate-solid">Shala (Horarios)</a>
                    <a href="#retiros" class="btn-slate-outline">Próximas Rutas</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     01. CARRUSEL FOTOGRÁFICO — LOS 5 PILARES DE LA PRÁCTICA
========================================================= -->
<section id="filosofia" class="py-24 md:py-32 border-b border-[var(--color-border)] overflow-hidden">
    <div class="px-6 md:px-14 max-w-[1480px] mx-auto mb-14 flex flex-col md:flex-row md:items-end justify-between gap-6 reveal-up">
        <div>
            <p class="text-xs uppercase tracking-[0.22em] text-[var(--color-sand)] mb-3">001 — Fundamentos</p>
            <h2 class="font-editorial text-4xl md:text-6xl leading-none">Cinco principios de práctica</h2>
        </div>
        <p class="text-xs uppercase tracking-[0.2em] text-[var(--color-slate-muted)]">
            <span class="hidden md:inline">Arrastra para navegar →</span>
            <span class="md:hidden">Desliza para navegar →</span>
        </p>
    </div>

    <div id="pillars-wrapper" class="w-full overflow-x-auto md:overflow-visible no-scrollbar px-6 md:px-14 snap-x snap-mandatory cursor-grab">
        <div id="pillars-track" class="reveal-stagger flex gap-8 md:gap-10 w-max select-none">
            <?php
            $pilares = array(
                array(
                    'num'   => '01',
                    'tag'   => 'Abhyasa',
                    'title' => 'Disciplina Constante',
                    'desc'  => 'La repetición consciente en Ashtanga y Bikram construye estabilidad física y claridad mental sin depender del estado de ánimo.',
                    'img'   => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=800&q=80',
                ),
                array(
                    'num'   => '02',
                    'tag'   => 'Pranayama',
                    'title' => 'Respiración como Ancla',
                    'desc'  => 'El movimiento sigue al aliento, nunca al revés. El control respiratorio regula el sistema nervioso dentro y fuera del mat.',
                    'img'   => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=800&q=80',
                ),
                array(
                    'num'   => '03',
                    'tag'   => 'Viveka',
                    'title' => 'Rigor sin Adornos',
                    'desc'  => 'Alejados de clichés superficiales, estudiamos la biomecánica, la alineación real y la filosofía clásica del yoga con honestidad.',
                    'img'   => 'https://images.unsplash.com/photo-1545205597-3d9d02c29597?auto=format&fit=crop&w=800&q=80',
                ),
                array(
                    'num'   => '04',
                    'tag'   => 'Sthira & Sukha',
                    'title' => 'Firmeza y Espacio',
                    'desc'  => 'El equilibrio exacto entre el esfuerzo sostenido de la postura y la ausencia de tensión innecesaria en el cuerpo.',
                    'img'   => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=800&q=80',
                ),
                array(
                    'num'   => '05',
                    'tag'   => 'Yatra',
                    'title' => 'Práctica en Ruta',
                    'desc'  => 'Llevar Shala a distintos territorios nos recuerda que el verdadero espacio de estudio es la atención presente en cualquier lugar.',
                    'img'   => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=800&q=80',
                ),
            );

            foreach ( $pilares as $pilar ) :
            ?>
                <article class="pillar-card hy-pillar-card snap-center">
                    <div class="hy-pillar-img">
                        <img src="<?php echo esc_url( $pilar['img'] ); ?>" alt="<?php echo esc_attr( $pilar['title'] ); ?>" draggable="false">
                    </div>
                    <div class="hy-pillar-meta">
                        <span class="font-editorial text-3xl text-[var(--color-slate)]"><?php echo esc_html( $pilar['num'] ); ?></span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-[var(--color-sand)]"><?php echo esc_html( $pilar['tag'] ); ?></span>
                    </div>
                    <h3 class="font-editorial text-3xl mb-3"><?php echo esc_html( $pilar['title'] ); ?></h3>
                    <p class="text-sm text-[var(--color-slate-muted)] leading-relaxed">
                        <?php echo esc_html( $pilar['desc'] ); ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================
     02. SHALA PERMANENTE (Operación Continua)
========================================================= -->
<section id="estudio" class="px-6 md:px-14 py-24 md:py-32 max-w-[1480px] mx-auto border-b border-[var(--color-border)]">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        <div class="lg:col-span-5 reveal-up">
            <p class="text-xs uppercase tracking-[0.22em] text-[var(--color-sand)] mb-3">002 — Sede Base</p>
            <h2 class="font-editorial text-4xl md:text-6xl leading-tight mb-6">
                Tattva Shala Guayaquil
            </h2>
            <p class="text-sm md:text-base text-[var(--color-slate-muted)] leading-relaxed mb-8">
                Nuestro estudio físico permanece abierto durante todo el año bajo la guía de nuestro equipo de instructores residentes, garantizando continuidad en tu práctica diaria incluso durante mis residencias en el extranjero.
            </p>
            <div class="p-6 bg-[var(--color-paper-alt)] border border-[var(--color-border)] space-y-2 text-sm">
                <p class="font-medium">Estado de la Sede: <span class="text-[var(--color-sand)]">Abierta · Clases Regulares</span></p>
                <p class="text-[var(--color-slate-muted)]">Dirección: Guayaquil, Ecuador (Próxima apertura)</p>
                <p class="text-[var(--color-slate-muted)]">Modalidades: Grupal presencial y sesiones privadas</p>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="border-t border-[var(--color-slate)]">
                <?php
                $clases = array(
                    array( 'disciplina' => 'Ashtanga Vinyasa (Mysore & Guiada)', 'dias' => 'Lun · Mié · Vie', 'hora' => '07:00 — 08:30', 'nivel' => 'Todos los niveles' ),
                    array( 'disciplina' => 'Hatha Clásico & Pranayama', 'dias' => 'Mar · Jue', 'hora' => '08:30 — 09:45', 'nivel' => 'Todos los niveles' ),
                    array( 'disciplina' => 'Bikram Series (26+2)', 'dias' => 'Lun · Mié · Sáb', 'hora' => '18:00 — 19:30', 'nivel' => 'Intermedio / Intenso' ),
                    array( 'disciplina' => 'Movilidad & Alineación Técnica', 'dias' => 'Mar · Jue', 'hora' => '18:30 — 19:30', 'nivel' => 'Abierto' ),
                );
                foreach ( $clases as $clase ) :
                ?>
                    <div class="shala-class-row py-6 border-b border-[var(--color-border)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="font-editorial text-2xl"><?php echo esc_html( $clase['disciplina'] ); ?></h3>
                            <p class="text-xs uppercase tracking-[0.15em] text-[var(--color-slate-muted)] mt-1"><?php echo esc_html( $clase['nivel'] ); ?></p>
                        </div>
                        <div class="sm:text-right">
                            <p class="text-sm font-medium"><?php echo esc_html( $clase['dias'] ); ?></p>
                            <p class="text-xs text-[var(--color-slate-muted)]"><?php echo esc_html( $clase['hora'] ); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-8 flex justify-end">
                <a href="#contacto" class="text-xs uppercase tracking-[0.18em] border-b border-[var(--color-slate)] pb-1 hover:text-[var(--color-sand)] hover:border-[var(--color-sand)] transition-colors">
                    Reservar clase de prueba en Shala →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     03. EN RUTA (Retiros y Clases en Lodges programadas)
========================================================= -->
<section id="retiros" class="px-6 md:px-14 py-24 md:py-32 max-w-[1480px] mx-auto border-b border-[var(--color-border)]">
    <div class="reveal-up flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
        <div>
            <p class="text-xs uppercase tracking-[0.22em] text-[var(--color-sand)] mb-3">003 — Agenda Itinerante</p>
            <h2 class="font-editorial text-4xl md:text-6xl leading-none">Práctica en Ruta & Lodges</h2>
        </div>
        <p class="text-sm text-[var(--color-slate-muted)] max-w-md">
            Fechas confirmadas en alianza con eco-lodges y centros anfitriones. Reserva tu cupo con anticipación antes de cada viaje.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 reveal-stagger">
        <?php
        $rutas = array(
            array(
                'estado'     => 'Inscripciones Abiertas',
                'fechas'     => '14 — 21 Marzo 2027',
                'destino'    => 'Valle Sagrado, Perú',
                'sede'       => 'Sede Anfitriona: Eco-Lodge Andino',
                'enfoque'    => 'Inmersión de 7 días en Ashtanga Mysore, Pranayama en altura y silencio.',
            ),
            array(
                'estado'     => 'Próxima Parada',
                'fechas'     => '05 — 18 Mayo 2027',
                'destino'    => 'Santa Teresa, Costa Rica',
                'sede'       => 'Sede Anfitriona: Shala del Pacífico',
                'enfoque'    => 'Clases abiertas (Drop-in) de Hatha, Bikram y talleres de movilidad frente al mar.',
            ),
        );
        foreach ( $rutas as $ruta ) :
        ?>
            <article class="bg-[var(--color-paper-alt)] border border-[var(--color-border)] p-8 md:p-10 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <span class="text-[11px] uppercase tracking-[0.18em] px-3 py-1 bg-[var(--color-paper)] border border-[var(--color-border)] text-[var(--color-sand)]">
                            <?php echo esc_html( $ruta['estado'] ); ?>
                        </span>
                        <span class="text-xs uppercase tracking-[0.15em] text-[var(--color-slate-muted)]">
                            <?php echo esc_html( $ruta['fechas'] ); ?>
                        </span>
                    </div>
                    <h3 class="font-editorial text-3xl md:text-4xl mb-2"><?php echo esc_html( $ruta['destino'] ); ?></h3>
                    <p class="text-xs uppercase tracking-[0.15em] text-[var(--color-slate-muted)] mb-6"><?php echo esc_html( $ruta['sede'] ); ?></p>
                    <p class="text-sm text-[var(--color-slate-muted)] leading-relaxed mb-8">
                        <?php echo esc_html( $ruta['enfoque'] ); ?>
                    </p>
                </div>
                <div class="pt-6 border-t border-[var(--color-border)] flex items-center justify-between">
                    <a href="#contacto" class="text-xs uppercase tracking-[0.18em] font-medium hover:text-[var(--color-sand)] transition-colors">
                        Solicitar información y cupo →
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- =========================================================
     04. BITÁCORA EDITORIAL (Blog conectado a WordPress)
========================================================= -->
<section id="bitacora" class="px-6 md:px-14 py-24 md:py-32 max-w-[1480px] mx-auto">
    <div class="reveal-up flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
        <div>
            <p class="text-xs uppercase tracking-[0.22em] text-[var(--color-sand)] mb-3">004 — Escritos</p>
            <h2 class="font-editorial text-4xl md:text-6xl leading-none">Bitácora de Práctica y Viaje</h2>
        </div>
        <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog' ) ); ?>" class="text-xs uppercase tracking-[0.18em] border-b border-[var(--color-slate)] pb-1 hover:text-[var(--color-sand)] transition-colors">
            Ver todos los artículos →
        </a>
    </div>

    <div class="border-t border-[var(--color-slate)] reveal-up">
        <?php
        $blog_query = new WP_Query( array(
            'post_type'      => 'post',
            'posts_per_page' => 4,
            'post_status'    => 'publish',
        ) );

        if ( $blog_query->have_posts() ) :
            $index = 1;
            while ( $blog_query->have_posts() ) : $blog_query->the_post();
                $categorias = get_the_category();
                $cat_nombre = ! empty( $categorias ) ? $categorias[0]->name : 'Bitácora';
        ?>
            <a href="<?php the_permalink(); ?>" class="group py-7 border-b border-[var(--color-border)] flex flex-col md:flex-row md:items-center justify-between gap-4 hover:px-3 transition-all duration-300">
                <div class="flex items-baseline gap-6">
                    <span class="font-editorial text-xl text-[var(--color-sand)]">0<?php echo $index; ?></span>
                    <h3 class="font-editorial text-2xl md:text-3xl group-hover:text-[var(--color-sand)] transition-colors">
                        <?php the_title(); ?>
                    </h3>
                </div>
                <div class="flex items-center gap-6 text-xs uppercase tracking-[0.16em] text-[var(--color-slate-muted)] pl-11 md:pl-0">
                    <span><?php echo esc_html( $cat_nombre ); ?></span>
                    <span><?php echo get_the_date( 'M Y' ); ?></span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </a>
        <?php
            $index++;
            endwhile;
            wp_reset_postdata();
        else :
        ?>
            <div class="py-10 text-sm text-[var(--color-slate-muted)]">
                Aún no hay entradas publicadas. Crea tu primer artículo desde el panel de WordPress (<em>Entradas > Añadir nueva</em>) y aparecerá aquí automáticamente.
            </div>
        <?php endif; ?>
    </div>
</section>


<?php get_footer(); ?>
