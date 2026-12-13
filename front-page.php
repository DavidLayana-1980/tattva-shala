<?php
/**
 * Front Page Template — Tattva Shala
 * Administrable desde WP Admin → Tattva Shala (Sede, Disciplinas, Instructores, Horarios,
 * Tarifas, Principiantes, Inmersiones, Biblioteca, FAQ, Testimonios) y Bitácora (máx. 8 recientes).
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$sede            = function_exists( 'tattva_get_sede_settings' ) ? tattva_get_sede_settings() : array( 'enabled' => false );
$sede_enabled    = ! empty( $sede['enabled'] );
$clases_info     = function_exists( 'tattva_get_clases_info_settings' ) ? tattva_get_clases_info_settings() : array();
$confianza       = function_exists( 'tattva_get_confianza_settings' ) ? tattva_get_confianza_settings() : array();
$instructors     = function_exists( 'tattva_get_published_instructors' ) ? tattva_get_published_instructors() : array();
$practices       = function_exists( 'tattva_get_disciplines_for_frontpage' ) ? tattva_get_disciplines_for_frontpage() : array();
$hero_video_url  = get_theme_mod( 'tattva_hero_video_url', '' );
$hero_poster_url = get_theme_mod( 'tattva_hero_poster_url', '' );
$img_base        = get_template_directory_uri() . '/assets/images/';

$default_eyebrow = $sede_enabled
	? 'Guayaquil, Ecuador · Inmersiones Itinerantes · Linaje Clásico'
	: 'Yoga Tradicional · Biomecánica · Inmersiones Itinerantes';
$hero_eyebrow    = get_theme_mod( 'tattva_hero_eyebrow', '' ) ?: $default_eyebrow;
$hero_title      = get_theme_mod( 'tattva_hero_title', '' ) ?: 'Rigor técnico, biomecánica y práctica real.';
$hero_subtitle   = get_theme_mod( 'tattva_hero_subtitle', '' ) ?: 'Estudio dedicado al Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), Pranayama y meditación Vipassana. Sin adornos comerciales ni espiritualidad superficial: disciplina sostenida y estudio directo de la tradición.';

$pillars = array(
	array(
		'index'        => 1,
		'number'       => '01',
		'devanagari'   => 'अभ्यास',
		'title'        => 'Abhyāsa',
		'subtitle'     => 'Constancia sin prisa',
		'body'         => 'La práctica real se consolida cuando el esfuerzo se sostiene durante años, con respeto hacia el propio proceso fisiológico.',
		'reference'    => 'Yoga Sūtra I.14',
		'fallback_img' => 'hero-shala.jpg',
		'alt'          => 'Abhyāsa — Constancia sostenida en la práctica matinal de yoga tradicional',
	),
	array(
		'index'        => 2,
		'number'       => '02',
		'devanagari'   => 'प्राणायाम',
		'title'        => 'Prāṇāyāma',
		'subtitle'     => 'Arquitectura del aliento',
		'body'         => 'Antes de forzar una forma externa, estudiamos la mecánica del diafragma y la pausa entre inhalación y exhalación.',
		'reference'    => 'Yoga Sūtra II.49',
		'fallback_img' => 'biblioteca-textos.jpg',
		'alt'          => 'Prāṇāyāma — Estudio de la mecánica respiratoria y fuentes clásicas',
	),
	array(
		'index'        => 3,
		'number'       => '03',
		'devanagari'   => 'विवेक',
		'title'        => 'Viveka',
		'subtitle'     => 'Discernimiento técnico',
		'body'         => 'Comprender la diferencia entre un límite óseo, una restricción muscular y un hábito mental repetido.',
		'reference'    => 'Yoga Sūtra II.26',
		'fallback_img' => 'practica-biomecanica.jpg',
		'alt'          => 'Viveka — Discernimiento técnico y biomecánica articular en la postura',
	),
	array(
		'index'        => 4,
		'number'       => '04',
		'devanagari'   => 'स्थिर सुख',
		'title'        => 'Sthira & Sukha',
		'subtitle'     => 'Firmeza y espacio',
		'body'         => 'La postura nace en el punto exacto donde coexisten integridad estructural y quietud libre de tensión reactiva.',
		'reference'    => 'Yoga Sūtra II.46',
		'fallback_img' => 'sede-guayaquil.jpg',
		'alt'          => 'Sthira y Sukha — Estabilidad estructural y espacio en la práctica',
	),
	array(
		'index'        => 5,
		'number'       => '05',
		'devanagari'   => 'यात्रा',
		'title'        => 'Yātrā',
		'subtitle'     => 'La práctica en camino',
		'body'         => 'Tanto en la práctica diaria como en los Andes o la India, el viaje depura la atención hasta volver a lo esencial.',
		'reference'    => 'Tradición Itinerante',
		'fallback_img' => 'valle-sagrado.jpg',
		'alt'          => 'Yātrā — Práctica itinerante en los Andes e inmersiones de silencio',
	),
);

$estante_clasicos = new WP_Query(
	array(
		'post_type'      => 'libro_fuente',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'meta_query'     => array(
			'relation' => 'OR',
			array(
				'key'     => '_tattva_book_shelf',
				'value'   => 'clasicos',
				'compare' => '=',
			),
			array(
				'key'     => '_tattva_book_shelf',
				'compare' => 'NOT EXISTS',
			),
		),
	)
);

$estante_obra_propia = new WP_Query(
	array(
		'post_type'      => 'libro_fuente',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'meta_query'     => array(
			array(
				'key'     => '_tattva_book_shelf',
				'value'   => 'obra-propia',
				'compare' => '=',
			),
		),
	)
);
?>

<main id="primary">
	<!-- B. Hero Cinemagráfico -->
	<section id="inicio" class="relative min-h-[92vh] w-full flex items-end overflow-hidden bg-[#1C2226]">
		<div class="absolute inset-0 overflow-hidden">
			<?php if ( ! empty( $hero_video_url ) ) : ?>
				<video autoplay muted loop playsinline aria-hidden="true" poster="<?php echo esc_url( $hero_poster_url ?: $img_base . 'hero-shala.jpg' ); ?>" class="w-full h-full object-cover object-center opacity-85">
					<source src="<?php echo esc_url( $hero_video_url ); ?>" type="video/mp4">
				</video>
			<?php elseif ( ! empty( $hero_poster_url ) ) : ?>
				<img
					src="<?php echo esc_url( $hero_poster_url ); ?>"
					alt="<?php esc_attr_e( 'Práctica de yoga tradicional en Tattva Shala — Ashtanga, Hatha, Ghosh 26+2 y Biomecánica', 'tattva-shala' ); ?>"
					width="1920"
					height="1080"
					loading="eager"
					fetchpriority="high"
					decoding="async"
					class="w-full h-full object-cover object-center hero-ambient-motion"
				>
			<?php else : ?>
				<?php
				tattva_render_theme_image(
					'hero-shala.jpg',
					__( 'Práctica de yoga tradicional en Tattva Shala — Ashtanga, Hatha, Ghosh 26+2 y Biomecánica', 'tattva-shala' ),
					array(
						'class'         => 'w-full h-full object-cover object-center hero-ambient-motion',
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'sizes'         => '100vw',
					)
				);
				?>
			<?php endif; ?>
			<div class="absolute inset-0 bg-gradient-to-t from-[#1C2226]/88 via-[#1C2226]/42 to-[#1C2226]/38" aria-hidden="true"></div>
		</div>

		<div class="relative z-10 w-full max-w-[1280px] mx-auto px-6 md:px-10 pt-32 pb-16 md:pb-24">
			<div class="max-w-3xl">
				<p class="hero-stagger text-[13px] tracking-[0.14em] text-[#F4F1EA]/85 mb-5">
					<?php echo esc_html( $hero_eyebrow ); ?>
				</p>
				<h1 class="hero-stagger font-editorial font-normal text-[clamp(2.5rem,5.2vw,4.5rem)] leading-[1.04] text-[#F4F1EA]">
					<?php echo esc_html( $hero_title ); ?>
				</h1>
				<p class="hero-stagger mt-6 max-w-xl text-[15px] md:text-base leading-[1.7] text-[#F4F1EA]/88">
					<?php echo esc_html( $hero_subtitle ); ?>
				</p>
				<div class="hero-stagger mt-10 flex flex-wrap items-center gap-4">
					<?php if ( $sede_enabled ) : ?>
						<a href="#sede" class="inline-flex items-center justify-center px-7 py-3.5 bg-[#F4F1EA] text-[#1C2226] text-[13px] font-medium tracking-[0.04em] hover:bg-[#B8865B] hover:text-[#F4F1EA] transition-colors whitespace-nowrap">
							<?php esc_html_e( 'Sede Guayaquil', 'tattva-shala' ); ?>
						</a>
					<?php else : ?>
						<a href="#disciplinas" class="inline-flex items-center justify-center px-7 py-3.5 bg-[#F4F1EA] text-[#1C2226] text-[13px] font-medium tracking-[0.04em] hover:bg-[#B8865B] hover:text-[#F4F1EA] transition-colors whitespace-nowrap">
							<?php esc_html_e( 'Ver Disciplinas', 'tattva-shala' ); ?>
						</a>
					<?php endif; ?>
					<a href="#en-ruta" class="inline-flex items-center justify-center px-7 py-3.5 border border-[#F4F1EA]/50 text-[#F4F1EA] text-[13px] font-medium tracking-[0.04em] hover:border-[#F4F1EA] hover:bg-[#F4F1EA]/10 transition-colors whitespace-nowrap">
						<?php esc_html_e( 'Próximas Rutas', 'tattva-shala' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- C.1 Sede Guayaquil (solo si está habilitada) o Enfoque de la Práctica -->
	<?php if ( $sede_enabled ) : ?>
		<section id="sede" class="bg-[#F4F1EA] border-b border-hairline">
			<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
				<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-stretch">
					<div class="lg:col-span-6 flex flex-col justify-between reveal-section">
						<div>
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-4">Sede Guayaquil · Práctica Presencial</p>
							<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">
								<?php echo esc_html( ! empty( $sede['public_name'] ) ? $sede['public_name'] : 'Tattva Shala · Sede Guayaquil' ); ?>
							</h2>
							<?php if ( ! empty( $sede['practical_notes'] ) ) : ?>
								<p class="mt-5 text-[15px] leading-[1.75] text-[#526670] max-w-xl">
									<?php echo nl2br( esc_html( $sede['practical_notes'] ) ); ?>
								</p>
							<?php endif; ?>
						</div>

						<dl class="mt-10 divide-y divide-hairline border-t border-b border-hairline text-sm">
							<?php if ( ! empty( $sede['address_sector'] ) ) : ?>
								<div class="py-4 grid grid-cols-1 sm:grid-cols-12 gap-2">
									<dt class="sm:col-span-4 text-xs uppercase tracking-[0.1em] text-[#86552E] font-medium">Ubicación</dt>
									<dd class="sm:col-span-8 text-[#1C2226]">
										<?php echo esc_html( $sede['address_sector'] ); ?>
										<?php if ( ! empty( $sede['maps_url'] ) ) : ?>
											<br><a href="<?php echo esc_url( $sede['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="text-xs text-[#86552E] underline hover:text-[#1C2226]">Abrir en Google Maps ↗</a>
										<?php endif; ?>
									</dd>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $sede['hours_display'] ) ) : ?>
								<div class="py-4 grid grid-cols-1 sm:grid-cols-12 gap-2">
									<dt class="sm:col-span-4 text-xs uppercase tracking-[0.1em] text-[#86552E] font-medium">Horarios</dt>
									<dd class="sm:col-span-8 text-[#1C2226] tabular-nums"><?php echo nl2br( esc_html( $sede['hours_display'] ) ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $sede['directions'] ) ) : ?>
								<div class="py-4 grid grid-cols-1 sm:grid-cols-12 gap-2">
									<dt class="sm:col-span-4 text-xs uppercase tracking-[0.1em] text-[#86552E] font-medium">Cómo llegar</dt>
									<dd class="sm:col-span-8 text-[#526670] leading-relaxed"><?php echo nl2br( esc_html( $sede['directions'] ) ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $sede['phone'] ) || ! empty( $sede['email'] ) ) : ?>
								<div class="py-4 grid grid-cols-1 sm:grid-cols-12 gap-2">
									<dt class="sm:col-span-4 text-xs uppercase tracking-[0.1em] text-[#86552E] font-medium">Contacto</dt>
									<dd class="sm:col-span-8 text-[#1C2226] space-y-1">
										<?php if ( ! empty( $sede['phone'] ) ) : ?>
											<p><?php echo esc_html( $sede['phone'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $sede['email'] ) ) : ?>
											<p><a href="<?php echo esc_url( 'mailto:' . $sede['email'] ); ?>" class="underline hover:text-[#86552E]"><?php echo esc_html( $sede['email'] ); ?></a></p>
										<?php endif; ?>
									</dd>
								</div>
							<?php endif; ?>
						</dl>

						<div class="mt-6 pt-5 flex flex-wrap items-center justify-between gap-4">
							<a href="<?php echo esc_url( tattva_get_origen_url() ); ?>" class="inline-flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-[#1C2226] hover:text-[#86552E] transition-colors">
								<span><?php esc_html_e( 'Leer el origen de la práctica →', 'tattva-shala' ); ?></span>
							</a>
							<?php $sede_wa = tattva_whatsapp_url( 'Hola David, quisiera consultar información sobre la Sede Guayaquil de Tattva Shala.' ); ?>
							<?php if ( ! empty( $sede_wa ) ) : ?>
								<a href="<?php echo esc_url( $sede_wa ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-6 py-3 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#86552E] transition-colors">
									<?php esc_html_e( 'Consultar por WhatsApp', 'tattva-shala' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<figure class="lg:col-span-6 flex flex-col reveal-section">
						<div class="flex-1 overflow-hidden bg-[#EBE6DC] min-h-[340px]">
							<?php
							tattva_render_theme_image(
								'sede-guayaquil.jpg',
								__( 'Sala de práctica tradicional Tattva Shala en Guayaquil', 'tattva-shala' ),
								array( 'sizes' => '(max-width: 1024px) 100vw, 50vw' )
							);
							?>
						</div>
						<figcaption class="mt-3 text-xs font-editorial italic text-[#526670]">
							Fig. 1 — Tattva Shala, Guayaquil. Materiales nobles y luz natural.
						</figcaption>
					</figure>
				</div>
			</div>
		</section>
	<?php else : ?>
		<section id="enfoque" class="bg-[#F4F1EA] border-b border-hairline">
			<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
				<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-stretch">
					<div class="lg:col-span-6 flex flex-col justify-between reveal-section">
						<div>
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-4">Enfoque de la Escuela · Técnica, Tradición e Itinerancia</p>
							<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">
								Tu práctica, construida desde la raíz y la estructura.
							</h2>
							<p class="mt-5 text-[15px] leading-[1.75] text-[#526670] max-w-xl">
								Tattva Shala reúne la disciplina del yoga tradicional con el análisis biomecánico aplicado, en clases guiadas, tutoría directa e inmersiones itinerantes.
							</p>
						</div>

						<ol class="mt-10 divide-y divide-hairline border-t border-hairline">
							<li class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2">
								<span class="sm:col-span-2 font-editorial text-lg text-[#86552E] tabular-nums">01.</span>
								<div class="sm:col-span-10">
									<h3 class="text-[15px] font-medium text-[#1C2226]">Disciplinas clásicas sin artificios</h3>
									<p class="mt-1 text-sm leading-[1.65] text-[#526670]">Ashtanga, Hatha clásico, Ghosh Yoga (secuencia 26+2), Prāṇāyāma y meditación silenciosa Vipassana.</p>
								</div>
							</li>
							<li class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2">
								<span class="sm:col-span-2 font-editorial text-lg text-[#86552E] tabular-nums">02.</span>
								<div class="sm:col-span-10">
									<h3 class="text-[15px] font-medium text-[#1C2226]">Biomecánica al servicio del linaje</h3>
									<p class="mt-1 text-sm leading-[1.65] text-[#526670]">Cada progresión respeta la anatomía articular real para cultivar longevidad física y estabilidad nerviosa.</p>
								</div>
							</li>
							<li class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2">
								<span class="sm:col-span-2 font-editorial text-lg text-[#86552E] tabular-nums">03.</span>
								<div class="sm:col-span-10">
									<h3 class="text-[15px] font-medium text-[#1C2226]">Práctica itinerante y estudio continuo</h3>
									<p class="mt-1 text-sm leading-[1.65] text-[#526670]">Inmersiones presenciales en ruta, archivo de clases en video, biblioteca de fuentes clásicas y bitácora de campo.</p>
								</div>
							</li>
						</ol>

						<div class="mt-6 pt-5 border-t border-hairline">
							<a href="<?php echo esc_url( tattva_get_origen_url() ); ?>" class="inline-flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-[#1C2226] hover:text-[#86552E] transition-colors">
								<span><?php esc_html_e( 'Leer el origen de la práctica: Rishikesh, India y Dhamma Birāṭa →', 'tattva-shala' ); ?></span>
							</a>
						</div>
					</div>

					<figure class="lg:col-span-6 flex flex-col reveal-section">
						<div class="flex-1 overflow-hidden bg-[#EBE6DC] min-h-[340px]">
							<?php
							tattva_render_theme_image(
								'sede-guayaquil.jpg',
								__( 'Espacio de práctica silenciosa con materiales nobles y luz natural', 'tattva-shala' ),
								array( 'sizes' => '(max-width: 1024px) 100vw, 50vw' )
							);
							?>
						</div>
						<figcaption class="mt-3 text-xs font-editorial italic text-[#526670]">
							Fig. 1 — Sobriedad espacial, soportes clásicos y atención directa al cuerpo.
						</figcaption>
					</figure>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- C.2 Selector Interactivo de Disciplinas (CPT disciplina_shala o respaldo editorial limpio) -->
	<?php if ( ! empty( $practices ) ) : ?>
		<section id="disciplinas" class="bg-[#EBE6DC] border-b border-hairline" data-practice-tabs>
			<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
				<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10 border-b border-hairline">
					<div>
						<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Movimiento, Respiración y Método</p>
						<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Disciplinas de la Shala</h2>
					</div>
					<p class="text-sm text-[#526670] max-w-md">Selecciona una disciplina para revisar su enfoque biomecánico, estructura y modalidad de práctica.</p>
				</div>

				<div role="tablist" aria-label="<?php esc_attr_e( 'Disciplinas de Tattva Shala', 'tattva-shala' ); ?>" class="mt-8 flex items-center gap-2 overflow-x-auto no-scrollbar pb-2 border-b border-hairline">
					<?php foreach ( $practices as $index => $item ) : ?>
						<button
							type="button"
							role="tab"
							id="tab-<?php echo esc_attr( $item['id'] ); ?>"
							aria-controls="panel-<?php echo esc_attr( $item['id'] ); ?>"
							data-practice-tab="<?php echo esc_attr( $item['id'] ); ?>"
							aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
							tabindex="<?php echo 0 === $index ? '0' : '-1'; ?>"
							class="px-5 py-3 text-[13px] font-medium tracking-[0.04em] transition-colors whitespace-nowrap shrink-0 cursor-pointer border-b-2 -mb-[9px] <?php echo 0 === $index ? 'border-[#B8865B] text-[#1C2226] bg-[#F4F1EA]' : 'border-transparent text-[#526670] hover:text-[#1C2226]'; ?>"
						>
							<?php echo esc_html( $item['label'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="mt-10">
					<?php foreach ( $practices as $index => $item ) : ?>
						<?php $disc_wa = tattva_whatsapp_url( $item['wa_message'] ); ?>
						<div
							role="tabpanel"
							id="panel-<?php echo esc_attr( $item['id'] ); ?>"
							aria-labelledby="tab-<?php echo esc_attr( $item['id'] ); ?>"
							data-practice-panel="<?php echo esc_attr( $item['id'] ); ?>"
							class="<?php echo 0 === $index ? '' : 'hidden'; ?> grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch"
						>
							<figure class="lg:col-span-5 flex flex-col">
								<div class="flex-1 overflow-hidden bg-[#F4F1EA] min-h-[300px] lg:min-h-[420px]">
									<?php if ( ! empty( $item['image_url'] ) ) : ?>
										<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" width="960" height="720" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="w-full h-full object-cover object-center">
									<?php else : ?>
										<?php
										tattva_render_theme_image(
											! empty( $item['local_img'] ) ? $item['local_img'] : 'practica-biomecanica.jpg',
											$item['title'],
											array( 'sizes' => '(max-width: 1024px) 100vw, 42vw' )
										);
										?>
									<?php endif; ?>
								</div>
								<?php if ( ! empty( $item['caption'] ) ) : ?>
									<figcaption class="mt-3 text-xs font-editorial italic text-[#526670]">
										<?php echo esc_html( $item['caption'] ); ?>
									</figcaption>
								<?php endif; ?>
							</figure>

							<div class="lg:col-span-7 bg-[#F4F1EA] border border-hairline p-7 md:p-10 flex flex-col justify-between">
								<div>
									<?php if ( ! empty( $item['sanskrit'] ) ) : ?>
										<p class="font-editorial italic text-sm text-[#86552E] font-medium"><?php echo esc_html( $item['sanskrit'] ); ?></p>
									<?php endif; ?>
									<h3 class="mt-2 font-editorial text-3xl md:text-4xl text-[#1C2226]"><?php echo esc_html( $item['title'] ); ?></h3>
									<?php if ( ! empty( $item['subtitle'] ) ) : ?>
										<p class="mt-2 font-editorial italic text-lg text-[#526670]"><?php echo esc_html( $item['subtitle'] ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $item['desc'] ) ) : ?>
										<p class="mt-5 text-[15px] leading-[1.75] text-[#1C2226]/90"><?php echo esc_html( $item['desc'] ); ?></p>
									<?php endif; ?>

									<?php if ( ! empty( $item['biomech'] ) ) : ?>
										<div class="mt-6 p-5 bg-[#EBE6DC] border border-hairline">
											<p class="text-xs tracking-[0.12em] text-[#526670] mb-1">Enfoque Biomecánico</p>
											<p class="text-sm leading-[1.65] text-[#1C2226]"><?php echo esc_html( $item['biomech'] ); ?></p>
										</div>
									<?php endif; ?>

									<?php
									$meta_rows = array_filter(
										array(
											'Estructura' => ! empty( $item['structure'] ) ? $item['structure'] : '',
											'Modalidad'  => ! empty( $item['modality'] ) ? $item['modality'] : '',
											'Niveles'    => ! empty( $item['level'] ) ? $item['level'] : '',
											'Horarios'   => ! empty( $item['schedule'] ) ? $item['schedule'] : '',
											'Tarifa'     => ! empty( $item['pricing'] ) ? $item['pricing'] : '',
										)
									);
									?>
									<?php if ( ! empty( $meta_rows ) ) : ?>
										<dl class="mt-6 divide-y divide-hairline border-t border-b border-hairline text-sm">
											<?php foreach ( $meta_rows as $dt => $dd ) : ?>
												<div class="py-3 grid grid-cols-1 sm:grid-cols-12 gap-1">
													<dt class="sm:col-span-4 text-[#526670]"><?php echo esc_html( $dt ); ?></dt>
													<dd class="sm:col-span-8 text-[#1C2226] tabular-nums"><?php echo esc_html( $dd ); ?></dd>
												</div>
											<?php endforeach; ?>
										</dl>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $disc_wa ) ) : ?>
									<div class="mt-8">
										<a href="<?php echo esc_url( $disc_wa ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#86552E] transition-colors whitespace-nowrap">
											<?php echo esc_html( $item['cta'] ); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Bloques condicionales de Horarios, Tarifas, Principiantes y Cómo Empezar (solo si David los activa) -->
	<?php
	$show_schedules = ! empty( $clases_info['schedules_enabled'] ) && ! empty( $clases_info['schedules'] );
	$show_pricing   = ! empty( $clases_info['pricing_enabled'] ) && ! empty( $clases_info['pricing'] );
	$show_beginners = ! empty( $clases_info['beginners_enabled'] ) && '' !== trim( (string) $clases_info['beginners_body'] );
	$show_start     = ! empty( $clases_info['start_enabled'] ) && '' !== trim( (string) $clases_info['start_body'] );
	$show_booking   = ! empty( $clases_info['booking_enabled'] ) && ( '' !== trim( (string) $clases_info['booking_text'] ) || ! empty( $clases_info['booking_url'] ) );

	if ( $show_schedules || $show_pricing || $show_beginners || $show_start || $show_booking ) :
		?>
		<section id="horarios-y-como-empezar" class="bg-[#F4F1EA] border-b border-hairline">
			<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-24 space-y-16">
				<?php if ( $show_beginners || $show_start ) : ?>
					<div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
						<?php if ( $show_beginners ) : ?>
							<div class="bg-[#EBE6DC] border border-hairline p-8 md:p-10">
								<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium mb-3">Guía de Ingreso</p>
								<h2 class="font-editorial text-3xl text-[#1C2226]"><?php echo esc_html( $clases_info['beginners_title'] ?: 'Para principiantes' ); ?></h2>
								<div class="mt-4 text-sm leading-[1.8] text-[#1C2226]/90 space-y-3">
									<?php echo wp_kses_post( wpautop( esc_html( $clases_info['beginners_body'] ) ) ); ?>
								</div>
							</div>
						<?php endif; ?>
						<?php if ( $show_start ) : ?>
							<div class="bg-[#EBE6DC] border border-hairline p-8 md:p-10">
								<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium mb-3">Primeros Pasos</p>
								<h2 class="font-editorial text-3xl text-[#1C2226]"><?php echo esc_html( $clases_info['start_title'] ?: 'Cómo empezar' ); ?></h2>
								<div class="mt-4 text-sm leading-[1.8] text-[#1C2226]/90 space-y-3">
									<?php echo wp_kses_post( wpautop( esc_html( $clases_info['start_body'] ) ) ); ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $show_schedules ) : ?>
					<div>
						<div class="pb-6 border-b border-hairline">
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">Calendario de Clases</p>
							<h2 class="font-editorial text-3xl md:text-4xl text-[#1C2226]">Horarios vigentes</h2>
						</div>
						<div class="mt-6 overflow-x-auto">
							<table class="w-full text-left border-collapse text-sm">
								<thead>
									<tr class="border-b border-hairline text-xs uppercase tracking-[0.08em] text-[#526670]">
										<th class="py-3 pr-4 font-medium">Días</th>
										<th class="py-3 pr-4 font-medium">Hora</th>
										<th class="py-3 pr-4 font-medium">Disciplina</th>
										<th class="py-3 pr-4 font-medium">Modalidad</th>
										<th class="py-3 font-medium">Nivel</th>
									</tr>
								</thead>
								<tbody class="divide-y divide-hairline">
									<?php foreach ( $clases_info['schedules'] as $row ) : ?>
										<tr>
											<td class="py-3.5 pr-4 font-medium text-[#1C2226]"><?php echo esc_html( $row['day'] ); ?></td>
											<td class="py-3.5 pr-4 tabular-nums text-[#1C2226]"><?php echo esc_html( $row['time'] ); ?></td>
											<td class="py-3.5 pr-4 text-[#1C2226]"><?php echo esc_html( $row['discipline'] ); ?></td>
											<td class="py-3.5 pr-4 text-[#526670]"><?php echo esc_html( $row['modality'] ); ?></td>
											<td class="py-3.5 text-[#526670]"><?php echo esc_html( $row['level'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $show_pricing ) : ?>
					<div>
						<div class="pb-6 border-b border-hairline">
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">Modalidades de Acceso</p>
							<h2 class="font-editorial text-3xl md:text-4xl text-[#1C2226]">Tarifas</h2>
						</div>
						<div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
							<?php foreach ( $clases_info['pricing'] as $plan ) : ?>
								<div class="bg-[#EBE6DC] border border-hairline p-7 flex flex-col justify-between">
									<div>
										<h3 class="font-editorial text-2xl text-[#1C2226]"><?php echo esc_html( $plan['name'] ); ?></h3>
										<?php if ( ! empty( $plan['amount'] ) ) : ?>
											<p class="mt-3 text-xl font-medium text-[#86552E] tabular-nums"><?php echo esc_html( $plan['amount'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $plan['detail'] ) ) : ?>
											<p class="mt-3 text-xs leading-[1.7] text-[#526670]"><?php echo esc_html( $plan['detail'] ); ?></p>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $show_booking ) : ?>
					<?php
					$booking_href = ! empty( $clases_info['booking_url'] )
						? $clases_info['booking_url']
						: tattva_whatsapp_url( 'Hola David, quisiera consultar disponibilidad para iniciar clases.' );
					?>
					<div class="bg-[#EBE6DC] border border-hairline p-8 md:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
						<div class="max-w-2xl">
							<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium mb-2">Reservas e Inscripción</p>
							<?php if ( ! empty( $clases_info['booking_text'] ) ) : ?>
								<p class="text-sm leading-[1.75] text-[#1C2226]"><?php echo nl2br( esc_html( $clases_info['booking_text'] ) ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $booking_href ) ) : ?>
							<a href="<?php echo esc_url( $booking_href ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#86552E] transition-colors whitespace-nowrap shrink-0">
								<?php echo esc_html( $clases_info['booking_cta_label'] ?: 'Consultar disponibilidad' ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- C.3 Módulos de Instructor Itinerante (Activas vs. Archivo Histórico Automático — sin retiros ficticios) -->
	<?php
	$inmersiones_split = function_exists( 'tattva_get_inmersiones_split' ) ? tattva_get_inmersiones_split() : array(
		'activas'    => array(),
		'realizadas' => array(),
	);
	$imm_activas       = $inmersiones_split['activas'];
	$imm_realizadas    = $inmersiones_split['realizadas'];
	$live_location     = function_exists( 'tattva_get_current_itinerant_location' ) ? tattva_get_current_itinerant_location() : 'Guayaquil, Ecuador';
	?>
	<section id="en-ruta" class="bg-[#F4F1EA] border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="pb-12 border-b border-hairline flex flex-col md:flex-row md:items-end justify-between gap-6">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Calendario Itinerante · Inmersiones y Retiros</p>
					<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Próximas Rutas e Inmersiones</h2>
				</div>

				<div class="md:text-right border-t md:border-t-0 pt-4 md:pt-0 border-hairline">
					<p class="text-[11px] uppercase tracking-[0.14em] text-[#526670]">Ubicación actual en ruta</p>
					<p class="mt-1 font-editorial text-xl text-[#1C2226]"><?php echo esc_html( $live_location ); ?></p>
				</div>
			</div>

			<?php if ( ! empty( $imm_activas ) ) : ?>
				<div class="mt-12 space-y-10">
					<?php foreach ( $imm_activas as $imm ) : ?>
						<?php
						$cta_href = ! empty( $imm['booking_url'] ) ? $imm['booking_url'] : tattva_whatsapp_url( $imm['wa_msg'] );
						?>
						<article class="grid grid-cols-1 lg:grid-cols-12 border border-hairline bg-[#EBE6DC] reveal-section">
							<div class="lg:col-span-7 min-h-[320px] bg-[#1C2226] overflow-hidden">
								<img
									src="<?php echo esc_url( $imm['cover_url'] ); ?>"
									alt="<?php echo esc_attr( $imm['title'] ); ?>"
									width="1200"
									height="800"
									loading="lazy"
									decoding="async"
									referrerpolicy="no-referrer"
									class="w-full h-full object-cover"
								>
							</div>
							<div class="lg:col-span-5 p-7 md:p-10 flex flex-col justify-between">
								<div>
									<p class="text-xs text-[#526670]">
										<span class="<?php echo $imm['is_full'] ? 'text-[#526670]' : 'text-[#86552E]'; ?> font-medium">
											<?php echo $imm['is_full'] ? esc_html__( 'Cupo Completo', 'tattva-shala' ) : esc_html__( 'Próxima Inmersión', 'tattva-shala' ); ?>
										</span>
										<span aria-hidden="true"> · </span>
										<span><?php echo esc_html( $imm['location'] ); ?></span>
									</p>
									<p class="mt-1.5 text-xs text-[#526670] tabular-nums">
										<?php echo esc_html( $imm['date_label'] ); ?>
										<?php if ( ! empty( $imm['price'] ) ) : ?>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $imm['price'] ); ?></span>
										<?php endif; ?>
									</p>
									<h3 class="mt-3 font-editorial text-3xl text-[#1C2226] leading-tight">
										<?php if ( ! empty( $imm['has_page'] ) && ! empty( $imm['permalink'] ) ) : ?>
											<a href="<?php echo esc_url( $imm['permalink'] ); ?>" class="hover:text-[#86552E] transition-colors">
												<?php echo esc_html( $imm['title'] ); ?>
											</a>
										<?php else : ?>
											<?php echo esc_html( $imm['title'] ); ?>
										<?php endif; ?>
									</h3>
									<?php if ( ! empty( $imm['excerpt'] ) ) : ?>
										<p class="mt-4 text-[15px] leading-[1.7] text-[#1C2226]/90"><?php echo esc_html( $imm['excerpt'] ); ?></p>
									<?php endif; ?>
								</div>

								<div class="mt-8 pt-6 border-t border-hairline space-y-4">
									<div>
										<div class="flex justify-between text-xs mb-2 tabular-nums">
											<span class="font-medium text-[#1C2226]">
												<?php
												if ( $imm['is_full'] ) {
													esc_html_e( 'Cupos agotados · Grupo cerrado', 'tattva-shala' );
												} else {
													printf(
														/* translators: 1: spots available, 2: total spots */
														esc_html__( '%1$d de %2$d cupos disponibles', 'tattva-shala' ),
														(int) $imm['spots_avail'],
														(int) $imm['spots_total']
													);
												}
												?>
											</span>
											<span class="text-[#526670]"><?php echo esc_html( $imm['spots_booked'] . '/' . $imm['spots_total'] ); ?> inscritos</span>
										</div>
										<div class="w-full h-1 bg-[#1C2226]/12">
											<div class="h-full <?php echo $imm['is_full'] ? 'bg-[#526670]' : 'bg-[#B8865B]'; ?>" style="width: <?php echo esc_attr( (string) $imm['percent'] ); ?>%;"></div>
										</div>
									</div>

									<?php if ( ! empty( $imm['has_page'] ) && ! empty( $imm['permalink'] ) ) : ?>
										<a
											href="<?php echo esc_url( $imm['permalink'] ); ?>"
											class="w-full inline-flex items-center justify-center px-6 py-3 border border-[#1C2226] text-[#1C2226] text-[13px] font-medium hover:bg-[#F4F1EA] transition-colors"
										>
											<?php esc_html_e( 'Ver detalles de la inmersión →', 'tattva-shala' ); ?>
										</a>
									<?php endif; ?>

									<?php if ( $imm['is_full'] ) : ?>
										<button
											type="button"
											disabled
											aria-disabled="true"
											class="w-full inline-flex items-center justify-center px-6 py-3.5 border border-hairline bg-[#F4F1EA]/70 text-[#526670] text-[13px] font-medium cursor-not-allowed select-none"
										>
											<?php esc_html_e( 'Cupo Completo', 'tattva-shala' ); ?>
										</button>
									<?php elseif ( ! empty( $cta_href ) ) : ?>
										<a
											href="<?php echo esc_url( $cta_href ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#86552E] transition-colors"
										>
											<?php echo ! empty( $imm['booking_url'] ) ? esc_html__( 'Inscribirme en esta inmersión ↗', 'tattva-shala' ) : esc_html__( 'Consultar cupo vía WhatsApp', 'tattva-shala' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<!-- Estado sobrio sin inventar fechas ni cupos hasta publicar una inmersión real -->
				<div class="mt-12 grid grid-cols-1 lg:grid-cols-12 border border-hairline bg-[#EBE6DC] reveal-section">
					<div class="lg:col-span-6 min-h-[280px] bg-[#1C2226] overflow-hidden">
						<?php
						tattva_render_theme_image(
							'valle-sagrado.jpg',
							__( 'Paisaje de montaña para futuras inmersiones itinerantes de Tattva Shala', 'tattva-shala' ),
							array( 'sizes' => '(max-width: 1024px) 100vw, 50vw' )
						);
						?>
					</div>
					<div class="lg:col-span-6 p-8 md:p-12 flex flex-col justify-between">
						<div>
							<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium mb-3">Calendario en preparación</p>
							<h3 class="font-editorial text-3xl text-[#1C2226] leading-tight">Próximas convocatorias e inmersiones itinerantes</h3>
							<p class="mt-4 text-[15px] leading-[1.75] text-[#526670]">
								Cuando se abra una nueva inmersión presencial o retiro de práctica intensiva, encontrarás aquí las fechas confirmadas, ubicación, programa completo y cupos disponibles.
							</p>
						</div>
						<?php $imm_wa = tattva_whatsapp_url( 'Hola David, quisiera que me avises cuando se anuncien las próximas inmersiones itinerantes.' ); ?>
						<?php if ( ! empty( $imm_wa ) ) : ?>
							<div class="mt-8 pt-6 border-t border-hairline">
								<a href="<?php echo esc_url( $imm_wa ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#86552E] transition-colors">
									<?php esc_html_e( 'Consultar próximas fechas por WhatsApp', 'tattva-shala' ); ?>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<!-- Archivo Histórico Automático -->
			<?php if ( ! empty( $imm_realizadas ) ) : ?>
				<div id="archivo-inmersiones" class="mt-20 pt-14 border-t border-hairline">
					<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-hairline">
						<div>
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">Memoria de Ruta · Registro Histórico</p>
							<h3 class="font-editorial font-normal text-3xl md:text-4xl text-[#1C2226]">Inmersiones Realizadas / Archivo</h3>
						</div>
						<p class="text-xs text-[#526670] max-w-md">
							Crónicas, agradecimientos y registro fotográfico externo de las inmersiones concluidas.
						</p>
					</div>

					<div class="mt-10 space-y-12">
						<?php foreach ( $imm_realizadas as $past ) : ?>
							<article class="bg-[#EBE6DC] border border-hairline p-7 md:p-10">
								<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
									<div class="lg:col-span-5">
										<div class="aspect-[4/3] bg-[#1C2226] overflow-hidden">
											<img
												src="<?php echo esc_url( $past['cover_url'] ); ?>"
												alt="<?php echo esc_attr( $past['title'] ); ?>"
												width="960"
												height="720"
												loading="lazy"
												decoding="async"
												referrerpolicy="no-referrer"
												class="w-full h-full object-cover"
											>
										</div>
									</div>

									<div class="lg:col-span-7">
										<p class="text-xs text-[#526670] tabular-nums">
											<span class="text-[#86552E] font-medium"><?php esc_html_e( 'Inmersión Realizada', 'tattva-shala' ); ?></span>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $past['location'] ); ?></span>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $past['date_label'] ); ?></span>
										</p>
										<h4 class="mt-2 font-editorial text-3xl text-[#1C2226] leading-snug">
											<?php if ( ! empty( $past['has_page'] ) && ! empty( $past['permalink'] ) ) : ?>
												<a href="<?php echo esc_url( $past['permalink'] ); ?>" class="hover:text-[#86552E] transition-colors">
													<?php echo esc_html( $past['title'] ); ?>
												</a>
											<?php else : ?>
												<?php echo esc_html( $past['title'] ); ?>
											<?php endif; ?>
										</h4>

										<?php if ( ! empty( $past['chronicle'] ) ) : ?>
											<div class="mt-4 text-sm leading-[1.8] text-[#1C2226]/90 space-y-3">
												<?php echo wp_kses_post( wpautop( esc_html( $past['chronicle'] ) ) ); ?>
											</div>
										<?php elseif ( ! empty( $past['excerpt'] ) ) : ?>
											<p class="mt-4 text-sm leading-[1.8] text-[#1C2226]/90"><?php echo esc_html( $past['excerpt'] ); ?></p>
										<?php endif; ?>

										<?php if ( ! empty( $past['thanks'] ) ) : ?>
											<div class="mt-6 pt-5 border-t border-hairline">
												<p class="text-[11px] uppercase tracking-[0.12em] text-[#526670] mb-1.5"><?php esc_html_e( 'Agradecimientos', 'tattva-shala' ); ?></p>
												<p class="font-editorial italic text-base leading-[1.6] text-[#1C2226]">
													<?php echo nl2br( esc_html( $past['thanks'] ) ); ?>
												</p>
											</div>
										<?php endif; ?>
									</div>
								</div>

								<?php if ( ! empty( $past['gallery'] ) ) : ?>
									<div class="mt-8 pt-8 border-t border-hairline">
										<p class="text-[11px] uppercase tracking-[0.14em] text-[#526670] mb-4"><?php esc_html_e( 'Galería Gráfica de Campo', 'tattva-shala' ); ?></p>
										<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
											<?php foreach ( $past['gallery'] as $g_index => $g_url ) : ?>
												<div>
													<?php
													tattva_render_external_field_media(
														$g_url,
														sprintf( '%s — Registro %d', $past['title'], $g_index + 1 ),
														$past['cover_url'],
														'aspect-[4/3]'
													);
													?>
												</div>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- D. Carrusel Arrastrable de los 5 Pilares (ajustado en laptop para ver completa la 5.ª tarjeta) -->
	<section id="pilares" class="bg-[#EBE6DC] border-b border-hairline overflow-hidden" data-pillars-carousel>
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 pt-20 md:pt-28 pb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
			<div>
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Fundamentos de la Enseñanza · Arrastra para explorar</p>
				<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Los Cinco Pilares de la Práctica</h2>
			</div>
			<div class="flex items-center gap-3">
				<button type="button" data-pillars-prev aria-label="<?php esc_attr_e( 'Pilar anterior', 'tattva-shala' ); ?>" class="w-11 h-11 border border-hairline bg-[#F4F1EA] text-[#1C2226] hover:border-[#1C2226] transition-colors cursor-pointer">&larr;</button>
				<button type="button" data-pillars-next aria-label="<?php esc_attr_e( 'Siguiente pilar', 'tattva-shala' ); ?>" class="w-11 h-11 border border-hairline bg-[#F4F1EA] text-[#1C2226] hover:border-[#1C2226] transition-colors cursor-pointer">&rarr;</button>
			</div>
		</div>

		<!-- En móvil conserva pl-6 pr-6; en laptop desplaza ligeramente a la izquierda y garantiza recorrido completo hasta Yātrā -->
		<div data-pillars-viewport class="w-full overflow-hidden pl-6 pr-6 md:pl-10 md:pr-10 lg:pl-[max(2rem,calc((100vw-1340px)/2+1.5rem))] lg:pr-10 cursor-grab select-none">
			<div data-pillars-track class="flex items-stretch gap-6 w-max pr-6 md:pr-12">
				<?php foreach ( $pillars as $p ) : ?>
					<?php
					$pillar_ext_url = function_exists( 'tattva_get_pillar_external_image_url' )
						? tattva_get_pillar_external_image_url( $p['index'] )
						: '';
					?>
					<article
						data-pillar-card
						data-pillar-title="<?php echo esc_attr( $p['title'] ); ?>"
						class="group w-[310px] sm:w-[370px] md:w-[390px] lg:w-[400px] shrink-0 bg-[#F4F1EA] border border-hairline flex flex-col justify-between overflow-hidden"
					>
						<div>
							<div class="aspect-[16/10] bg-[#1C2226] border-b border-hairline overflow-hidden">
								<?php if ( ! empty( $pillar_ext_url ) ) : ?>
									<img
										src="<?php echo esc_url( $pillar_ext_url ); ?>"
										alt="<?php echo esc_attr( $p['alt'] ); ?>"
										width="800"
										height="500"
										loading="lazy"
										decoding="async"
										referrerpolicy="no-referrer"
										draggable="false"
										class="w-full h-full object-cover object-center pointer-events-none select-none transition-transform duration-700 group-hover:scale-[1.03]"
									>
								<?php else : ?>
									<?php
									tattva_render_theme_image(
										$p['fallback_img'],
										$p['alt'],
										array(
											'class'     => 'w-full h-full object-cover object-center pointer-events-none select-none transition-transform duration-700 group-hover:scale-[1.03]',
											'draggable' => 'false',
											'sizes'     => '(max-width: 768px) 320px, 400px',
										)
									);
									?>
								<?php endif; ?>
							</div>
							<div class="p-7 md:p-8 pb-0">
								<div class="flex items-center justify-between pb-4 border-b border-hairline">
									<span class="font-editorial text-2xl text-[#86552E] tabular-nums"><?php echo esc_html( $p['number'] ); ?></span>
									<span lang="sa" class="font-devanagari text-sm text-[#526670]"><?php echo esc_html( $p['devanagari'] ); ?></span>
								</div>
								<h3 class="mt-5 font-editorial text-3xl text-[#1C2226]"><?php echo esc_html( $p['title'] ); ?></h3>
								<p class="mt-1 text-xs text-[#526670]"><?php echo esc_html( $p['subtitle'] ); ?></p>
								<p class="mt-4 text-sm leading-[1.75] text-[#1C2226]/85"><?php echo esc_html( $p['body'] ); ?></p>
							</div>
						</div>
						<div class="px-7 md:px-8 pb-7 md:pb-8 pt-6">
							<p class="pt-4 border-t border-hairline font-editorial italic text-sm text-[#1C2226]"><?php echo esc_html( $p['reference'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="max-w-[1280px] mx-auto px-6 md:px-10 pt-10 pb-20">
			<div class="inline-flex items-center gap-4 px-5 py-2.5 rounded-full bg-[#F4F1EA] border border-hairline">
				<span data-pillars-counter class="text-xs font-medium text-[#1C2226] tabular-nums">01 / 05</span>
				<div
					data-pillars-progress-track
					role="slider"
					tabindex="0"
					aria-label="<?php esc_attr_e( 'Navegar entre los cinco pilares', 'tattva-shala' ); ?>"
					aria-valuemin="1"
					aria-valuemax="5"
					aria-valuenow="1"
					aria-valuetext="Pilar 1 de 5: Abhyāsa"
					class="relative w-40 h-1.5 rounded-full bg-[#1C2226]/12 cursor-pointer overflow-hidden"
				>
					<div data-pillars-progress-thumb class="absolute top-0 left-0 h-full w-1/5 rounded-full bg-[#B8865B]"></div>
				</div>
				<span data-pillars-active-label class="text-xs text-[#526670]">Abhyāsa</span>
			</div>
		</div>
	</section>

	<!-- Instructores (solo si hay perfiles publicados en WP Admin → Tattva Shala → Instructores) -->
	<?php if ( ! empty( $instructors ) ) : ?>
		<section id="instructores" class="bg-[#F4F1EA] border-b border-hairline">
			<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-24">
				<div class="pb-10 border-b border-hairline flex flex-col md:flex-row md:items-end justify-between gap-4">
					<div>
						<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Enseñanza Directa</p>
						<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">
							<?php echo count( $instructors ) > 1 ? esc_html__( 'Instructores', 'tattva-shala' ) : esc_html__( 'Instructor', 'tattva-shala' ); ?>
						</h2>
					</div>
				</div>

				<div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-8">
					<?php foreach ( $instructors as $inst ) : ?>
						<article class="bg-[#EBE6DC] border border-hairline p-7 md:p-9 flex flex-col justify-between">
							<div>
								<div class="flex flex-col sm:flex-row gap-6 items-start">
									<?php if ( ! empty( $inst['photo_url'] ) ) : ?>
										<div class="w-24 h-24 sm:w-28 sm:h-28 shrink-0 overflow-hidden bg-[#1C2226] border border-hairline">
											<img src="<?php echo esc_url( $inst['photo_url'] ); ?>" alt="<?php echo esc_attr( $inst['name'] ); ?>" width="224" height="224" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="w-full h-full object-cover">
										</div>
									<?php endif; ?>
									<div>
										<?php if ( ! empty( $inst['role'] ) ) : ?>
											<p class="text-xs text-[#86552E] font-medium"><?php echo esc_html( $inst['role'] ); ?></p>
										<?php endif; ?>
										<h3 class="mt-1 font-editorial text-3xl text-[#1C2226]"><?php echo esc_html( $inst['name'] ); ?></h3>
									</div>
								</div>

								<?php if ( ! empty( $inst['excerpt'] ) ) : ?>
									<p class="mt-5 text-sm leading-[1.75] text-[#1C2226]/90"><?php echo esc_html( $inst['excerpt'] ); ?></p>
								<?php elseif ( ! empty( $inst['bio'] ) ) : ?>
									<div class="mt-5 text-sm leading-[1.75] text-[#1C2226]/90 space-y-3">
										<?php echo wp_kses_post( $inst['bio'] ); ?>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $inst['certs'] ) ) : ?>
									<ul class="mt-5 pt-4 border-t border-hairline space-y-1.5 text-xs text-[#526670]">
										<?php foreach ( $inst['certs'] as $cert_line ) : ?>
											<li>· <?php echo esc_html( $cert_line ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>

							<?php if ( ! empty( $inst['contact_url'] ) ) : ?>
								<div class="mt-6 pt-4 border-t border-hairline">
									<a href="<?php echo esc_url( $inst['contact_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-[#1C2226] hover:text-[#86552E] transition-colors">
										<?php echo esc_html( $inst['contact_label'] ); ?> ↗
									</a>
								</div>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- E. Librería de Autor Dinámica (CPT libro_fuente) -->
	<section id="biblioteca" class="bg-[#F4F1EA] border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="pb-12 border-b border-hairline">
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Biblioteca Shala · Estudio y Publicaciones</p>
				<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Librería de Autor y Fuentes Clásicas</h2>
			</div>

			<!-- Estante I: Fuentes Clásicas -->
			<div class="mt-14">
				<h3 class="font-editorial text-2xl text-[#1C2226] pb-4 border-b border-hairline">Estante I · Fuentes Clásicas y Biomecánica</h3>
				<div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
					<?php if ( $estante_clasicos->have_posts() ) : ?>
						<?php
						while ( $estante_clasicos->have_posts() ) :
							$estante_clasicos->the_post();
							$code      = get_post_meta( get_the_ID(), '_tattva_book_code', true ) ?: 'FC';
							$author    = get_post_meta( get_the_ID(), '_tattva_book_author', true );
							$status    = get_post_meta( get_the_ID(), '_tattva_book_status', true );
							$pdf_url   = tattva_normalize_external_pdf_url( get_post_meta( get_the_ID(), '_tattva_book_pdf_url', true ) );
							$cover_url = tattva_get_book_cover_url( get_the_ID() );
							?>
							<article class="group bg-[#EBE6DC] border border-hairline flex flex-col justify-between transition-colors hover:border-[#1C2226]/35">
								<?php if ( ! empty( $cover_url ) ) : ?>
									<?php if ( ! empty( $pdf_url ) ) : ?>
										<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" class="aspect-[3/4] bg-[#E5E0D5] p-5 flex items-center justify-center border-b border-hairline overflow-hidden">
											<img
												src="<?php echo esc_url( $cover_url ); ?>"
												alt="<?php the_title_attribute(); ?>"
												width="600"
												height="800"
												loading="lazy"
												decoding="async"
												referrerpolicy="no-referrer"
												class="max-h-full max-w-full w-auto h-auto object-contain shadow-[0_8px_24px_rgba(28,34,38,0.14)] transition-transform duration-500 group-hover:scale-[1.03]"
											>
										</a>
									<?php else : ?>
										<div class="aspect-[3/4] bg-[#E5E0D5] p-5 flex items-center justify-center border-b border-hairline overflow-hidden">
											<img
												src="<?php echo esc_url( $cover_url ); ?>"
												alt="<?php the_title_attribute(); ?>"
												width="600"
												height="800"
												loading="lazy"
												decoding="async"
												referrerpolicy="no-referrer"
												class="max-h-full max-w-full w-auto h-auto object-contain shadow-[0_8px_24px_rgba(28,34,38,0.14)]"
											>
										</div>
									<?php endif; ?>
								<?php endif; ?>

								<div class="p-6 flex-1 flex flex-col justify-between">
									<div>
										<p class="text-xs text-[#526670] tabular-nums"><?php echo esc_html( $code ); ?></p>
										<h4 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug"><?php the_title(); ?></h4>
										<?php if ( ! empty( $author ) ) : ?>
											<p class="mt-2 text-xs text-[#526670]"><?php echo esc_html( $author ); ?></p>
										<?php endif; ?>
										<?php if ( has_excerpt() ) : ?>
											<p class="mt-3 text-xs leading-[1.65] text-[#526670]"><?php echo esc_html( get_the_excerpt() ); ?></p>
										<?php endif; ?>
									</div>

									<div class="mt-6 pt-4 border-t border-hairline flex items-center justify-between gap-2 text-xs">
										<?php if ( ! empty( $pdf_url ) ) : ?>
											<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" class="font-medium text-[#1C2226] hover:text-[#86552E] transition-colors">
												<?php esc_html_e( 'Consultar PDF ↗', 'tattva-shala' ); ?>
											</a>
										<?php else : ?>
											<span class="text-[#526670]"><?php echo esc_html( $status ?: 'Texto de referencia' ); ?></span>
										<?php endif; ?>
									</div>
								</div>
							</article>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					<?php else : ?>
						<article class="bg-[#EBE6DC] border border-hairline p-6">
							<p class="text-xs text-[#526670] tabular-nums">FC · 01</p>
							<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Yoga Sūtras de Patañjali</h4>
							<p class="mt-2 text-xs text-[#526670]">Patañjali · Comentario de Vyāsa</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6">
							<p class="text-xs text-[#526670] tabular-nums">FC · 02</p>
							<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Haṭha Yoga Pradīpikā</h4>
							<p class="mt-2 text-xs text-[#526670]">Svātmārāma · Edición bilingüe</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6">
							<p class="text-xs text-[#526670] tabular-nums">FC · 03</p>
							<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Bhagavad Gītā</h4>
							<p class="mt-2 text-xs text-[#526670]">Tradición Vedānta · Lectura permanente</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6">
							<p class="text-xs text-[#526670] tabular-nums">FC · 04</p>
							<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Anatomía &amp; Biomecánica</h4>
							<p class="mt-2 text-xs text-[#526670]">Fisiología articular aplicada a āsana</p>
						</article>
					<?php endif; ?>
				</div>
			</div>

			<!-- Estante II: Obra Propia (David Layana) -->
			<div class="mt-16">
				<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-hairline">
					<h3 class="font-editorial text-2xl text-[#1C2226]">Estante II · Obra Propia (David Layana)</h3>
					<p class="text-xs text-[#526670]">Ediciones de estudio y cuadernos técnicos</p>
				</div>
				<div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
					<?php if ( $estante_obra_propia->have_posts() ) : ?>
						<?php
						while ( $estante_obra_propia->have_posts() ) :
							$estante_obra_propia->the_post();
							$code      = get_post_meta( get_the_ID(), '_tattva_book_code', true ) ?: 'OP';
							$author    = get_post_meta( get_the_ID(), '_tattva_book_author', true ) ?: 'David Layana';
							$status    = get_post_meta( get_the_ID(), '_tattva_book_status', true );
							$pdf_url   = tattva_normalize_external_pdf_url( get_post_meta( get_the_ID(), '_tattva_book_pdf_url', true ) );
							$cover_url = tattva_get_book_cover_url( get_the_ID() );
							$commerce  = function_exists( 'tattva_get_book_commerce_data' ) ? tattva_get_book_commerce_data( get_the_ID() ) : array(
								'is_wc_ready'  => false,
								'price_html'   => '',
								'checkout_url' => '',
								'product_url'  => '',
								'formats'      => 'PDF · EPUB (Kindle)',
							);
							$cover_link = $commerce['is_wc_ready'] ? $commerce['product_url'] : $pdf_url;
							$book_wa    = tattva_whatsapp_url( sprintf( 'Hola David, deseo consultar sobre la edición digital de «%s».', get_the_title() ) );
							?>
							<article class="group bg-[#EBE6DC] border border-hairline flex flex-col justify-between transition-colors hover:border-[#1C2226]/35">
								<?php if ( ! empty( $cover_url ) ) : ?>
									<?php if ( ! empty( $cover_link ) ) : ?>
										<a href="<?php echo esc_url( $cover_link ); ?>" <?php echo $commerce['is_wc_ready'] ? '' : 'target="_blank" rel="noopener noreferrer"'; ?> class="aspect-[3/4] bg-[#E5E0D5] p-5 flex items-center justify-center border-b border-hairline overflow-hidden">
											<img
												src="<?php echo esc_url( $cover_url ); ?>"
												alt="<?php the_title_attribute(); ?>"
												width="600"
												height="800"
												loading="lazy"
												decoding="async"
												referrerpolicy="no-referrer"
												class="max-h-full max-w-full w-auto h-auto object-contain shadow-[0_8px_24px_rgba(28,34,38,0.14)] transition-transform duration-500 group-hover:scale-[1.03]"
											>
										</a>
									<?php else : ?>
										<div class="aspect-[3/4] bg-[#E5E0D5] p-5 flex items-center justify-center border-b border-hairline overflow-hidden">
											<img
												src="<?php echo esc_url( $cover_url ); ?>"
												alt="<?php the_title_attribute(); ?>"
												width="600"
												height="800"
												loading="lazy"
												decoding="async"
												referrerpolicy="no-referrer"
												class="max-h-full max-w-full w-auto h-auto object-contain shadow-[0_8px_24px_rgba(28,34,38,0.14)]"
											>
										</div>
									<?php endif; ?>
								<?php endif; ?>

								<div class="p-6 flex-1 flex flex-col justify-between">
									<div>
										<div class="flex items-center justify-between gap-2 text-xs tabular-nums">
											<span class="text-[#86552E] font-medium"><?php echo esc_html( $code ); ?></span>
											<?php if ( ! empty( $commerce['price_html'] ) ) : ?>
												<span class="font-medium text-[#1C2226]"><?php echo esc_html( $commerce['price_html'] ); ?></span>
											<?php endif; ?>
										</div>
										<h4 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug"><?php the_title(); ?></h4>
										<p class="mt-2 text-xs text-[#526670]"><?php echo esc_html( $author ); ?></p>
										<?php if ( ! empty( $commerce['formats'] ) ) : ?>
											<p class="mt-1.5 text-[11px] tracking-[0.04em] text-[#526670]"><?php echo esc_html( $commerce['formats'] ); ?></p>
										<?php endif; ?>
										<?php if ( has_excerpt() ) : ?>
											<p class="mt-3 text-xs leading-[1.65] text-[#526670]"><?php echo esc_html( get_the_excerpt() ); ?></p>
										<?php endif; ?>
									</div>

									<div class="mt-6 pt-4 border-t border-hairline flex flex-col gap-2 text-xs">
										<?php if ( $commerce['is_wc_ready'] ) : ?>
											<a
												href="<?php echo esc_url( $commerce['checkout_url'] ); ?>"
												class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-[#1C2226] text-[#F4F1EA] font-medium hover:bg-[#86552E] transition-colors"
											>
												<?php esc_html_e( 'Adquirir Edición Digital →', 'tattva-shala' ); ?>
											</a>
											<?php if ( ! empty( $pdf_url ) ) : ?>
												<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-center text-[#526670] hover:text-[#1C2226] transition-colors pt-1">
													<?php esc_html_e( 'Ver muestra PDF ↗', 'tattva-shala' ); ?>
												</a>
											<?php endif; ?>
										<?php elseif ( ! empty( $pdf_url ) ) : ?>
											<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" class="font-medium text-[#1C2226] hover:text-[#86552E] transition-colors">
												<?php esc_html_e( 'Leer PDF de autor ↗', 'tattva-shala' ); ?>
											</a>
										<?php elseif ( ! empty( $commerce['price_html'] ) && ! empty( $book_wa ) ) : ?>
											<a href="<?php echo esc_url( $book_wa ); ?>" target="_blank" rel="noopener noreferrer" class="font-medium text-[#1C2226] hover:text-[#86552E] transition-colors">
												<?php esc_html_e( 'Solicitar edición digital →', 'tattva-shala' ); ?>
											</a>
										<?php else : ?>
											<span class="text-[#526670]"><?php echo esc_html( $status ?: 'Edición de estudio' ); ?></span>
										<?php endif; ?>
									</div>
								</div>
							</article>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					<?php else : ?>
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#86552E] font-medium tabular-nums">OP · 01</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Cuadernos de Biomecánica en Ashtanga</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · En preparación</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">Edición de estudio</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#86552E] font-medium tabular-nums">OP · 02</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Notas de Práctica y Ruta</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · En preparación</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">Edición de estudio</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#86552E] font-medium tabular-nums">OP · 03</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Silencio y Estructura: Vipassana</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · En preparación</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">Edición de estudio</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#86552E] font-medium tabular-nums">OP · 04</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Mecánica del Aliento</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · En preparación</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">Edición de estudio</p>
						</article>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Testimonios y FAQ (solo si David los habilita y carga contenido real) -->
	<?php
	$show_testimonials = ! empty( $confianza['testimonials_enabled'] ) && ! empty( $confianza['testimonials'] );
	$show_faq          = ! empty( $confianza['faq_enabled'] ) && ! empty( $confianza['faqs'] );
	if ( $show_testimonials || $show_faq ) :
		?>
		<section id="preguntas-y-testimonios" class="bg-[#F4F1EA] border-b border-hairline">
			<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-24 space-y-20">
				<?php if ( $show_testimonials ) : ?>
					<div>
						<div class="pb-8 border-b border-hairline">
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">Comunidad de Práctica</p>
							<h2 class="font-editorial text-3xl md:text-4xl text-[#1C2226]">Voces de practicantes</h2>
						</div>
						<div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
							<?php foreach ( $confianza['testimonials'] as $test ) : ?>
								<blockquote class="bg-[#EBE6DC] border border-hairline p-7 flex flex-col justify-between">
									<p class="font-editorial italic text-xl leading-[1.5] text-[#1C2226]">
										«<?php echo esc_html( $test['quote'] ); ?>»
									</p>
									<?php if ( ! empty( $test['author'] ) || ! empty( $test['context'] ) ) : ?>
										<footer class="mt-6 pt-4 border-t border-hairline text-xs text-[#526670]">
											<?php if ( ! empty( $test['author'] ) ) : ?>
												<strong class="font-medium text-[#1C2226]"><?php echo esc_html( $test['author'] ); ?></strong>
											<?php endif; ?>
											<?php if ( ! empty( $test['context'] ) ) : ?>
												<span> · <?php echo esc_html( $test['context'] ); ?></span>
											<?php endif; ?>
										</footer>
									<?php endif; ?>
								</blockquote>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $show_faq ) : ?>
					<div id="preguntas-frecuentes">
						<div class="pb-8 border-b border-hairline">
							<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">Dudas Prácticas</p>
							<h2 class="font-editorial text-3xl md:text-4xl text-[#1C2226]">Preguntas frecuentes</h2>
						</div>
						<div class="mt-6 divide-y divide-hairline border-b border-hairline">
							<?php foreach ( $confianza['faqs'] as $faq ) : ?>
								<details class="py-5 group">
									<summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-editorial text-2xl text-[#1C2226] hover:text-[#86552E] transition-colors">
										<span><?php echo esc_html( $faq['q'] ); ?></span>
										<span aria-hidden="true" class="text-base text-[#526670] transition-transform group-open:rotate-45">+</span>
									</summary>
									<div class="mt-3 text-sm leading-[1.8] text-[#526670] max-w-3xl">
										<?php echo wp_kses_post( wpautop( esc_html( $faq['a'] ) ) ); ?>
									</div>
								</details>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- F. Bitácora Editorial en Portada: máximo los 8 artículos más recientes, del más nuevo al más antiguo -->
	<section id="bitacora" class="bg-[#EBE6DC]" data-journal-section>
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-10 border-b border-hairline">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Bitácora Editorial · Últimas Publicaciones</p>
					<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Práctica, Técnica y Crónicas de Viaje</h2>
				</div>

				<div class="flex flex-wrap items-center gap-2" role="group" aria-label="<?php esc_attr_e( 'Filtrar bitácora', 'tattva-shala' ); ?>">
					<button type="button" data-journal-filter="all" aria-pressed="true" class="px-4 py-2 text-xs font-medium bg-[#1C2226] text-[#F4F1EA] cursor-pointer whitespace-nowrap">Todas</button>
					<button type="button" data-journal-filter="practica-y-tecnica" aria-pressed="false" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">Práctica &amp; Técnica</button>
					<button type="button" data-journal-filter="en-ruta-y-viajes" aria-pressed="false" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">En Ruta &amp; Crónicas de Viaje</button>
				</div>
			</div>

			<?php
			$journal_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 8,
					'orderby'             => 'date',
					'order'               => 'DESC',
					'ignore_sticky_posts' => true,
				)
			);
			$bitacora_archive_url = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' );
			?>

			<?php if ( $journal_query->have_posts() ) : ?>
				<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">
					<?php
					while ( $journal_query->have_posts() ) :
						$journal_query->the_post();
						$card_id        = get_the_ID();
						$cats           = get_the_category( $card_id );
						$cat_slugs      = implode( ' ', wp_list_pluck( $cats, 'slug' ) );
						$cat_name       = ! empty( $cats ) ? $cats[0]->name : __( 'Bitácora', 'tattva-shala' );
						$cover_url      = tattva_get_post_cover_url( $card_id, 'tattva-editorial-card' );
						$cover_fallback = function_exists( 'tattva_get_post_cover_fallback_url' ) ? tattva_get_post_cover_fallback_url( $card_id ) : '';
						$cover_alt      = function_exists( 'tattva_get_post_cover_alt' ) ? tattva_get_post_cover_alt( $card_id ) : wp_strip_all_tags( get_the_title() );
						?>
						<article data-journal-card data-categories="<?php echo esc_attr( $cat_slugs ); ?>" class="bg-[#F4F1EA] border border-hairline flex flex-col justify-between">
							<a href="<?php the_permalink(); ?>" class="tattva-card-media-wrap block overflow-hidden aspect-[4/3] bg-[#EBE6DC] flex items-center justify-center">
								<?php if ( ! empty( $cover_url ) ) : ?>
									<img
										src="<?php echo esc_url( $cover_url ); ?>"
										alt="<?php echo esc_attr( $cover_alt ); ?>"
										loading="lazy"
										decoding="async"
										referrerpolicy="no-referrer"
										data-tattva-card-img="1"
										<?php echo '' !== $cover_fallback ? 'data-tattva-drive-fallback="' . esc_url( $cover_fallback ) . '"' : ''; ?>
										class="w-full h-full object-cover transition-transform duration-500 hover:scale-[1.03]"
									>
								<?php else : ?>
									<?php
									tattva_render_theme_image(
										'cronicas-india.jpg',
										$cover_alt,
										array(
											'class' => 'w-full h-full object-cover transition-transform duration-500 hover:scale-[1.03]',
											'sizes' => '(max-width: 768px) 100vw, 25vw',
										)
									);
									?>
								<?php endif; ?>
							</a>
							<div class="p-6 flex-1 flex flex-col justify-between">
								<div>
									<p class="text-xs text-[#526670]">
										<?php if ( ! empty( $cats ) ) : ?>
											<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" class="text-[#86552E] font-medium hover:underline"><?php echo esc_html( $cat_name ); ?></a>
										<?php else : ?>
											<span class="text-[#86552E] font-medium"><?php echo esc_html( $cat_name ); ?></span>
										<?php endif; ?>
										<span aria-hidden="true"> · </span>
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									</p>
									<h3 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug">
										<a href="<?php the_permalink(); ?>" class="hover:text-[#86552E] transition-colors"><?php the_title(); ?></a>
									</h3>
									<div class="mt-3 text-sm leading-[1.7] text-[#526670]">
										<?php the_excerpt(); ?>
									</div>
								</div>
								<a href="<?php the_permalink(); ?>" class="mt-6 pt-4 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#86552E]">
									<?php esc_html_e( 'Leer ensayo completo →', 'tattva-shala' ); ?>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<p data-journal-empty class="hidden mt-10 text-sm text-[#526670]">
					<?php esc_html_e( 'No hay publicaciones en esta categoría entre las 8 entradas más recientes. Explora el archivo completo de la Bitácora para ver todas las entradas.', 'tattva-shala' ); ?>
				</p>
				<?php wp_reset_postdata(); ?>
				<div class="mt-12 pt-8 border-t border-hairline flex flex-wrap items-center justify-between gap-4">
					<p class="text-xs text-[#526670]">
						<?php esc_html_e( 'Mostrando hasta las 8 publicaciones más recientes. Todas las entradas anteriores permanecen disponibles en el archivo.', 'tattva-shala' ); ?>
					</p>
					<a href="<?php echo esc_url( $bitacora_archive_url ); ?>" class="inline-flex items-center gap-2 text-xs font-medium tracking-[0.06em] text-[#1C2226] hover:text-[#86552E] transition-colors">
						<?php esc_html_e( 'Explorar el archivo completo de la Bitácora →', 'tattva-shala' ); ?>
					</a>
				</div>
			<?php else : ?>
				<p class="mt-10 text-sm text-[#526670]">
					<?php esc_html_e( 'Publica tu primera entrada en las categorías «Práctica & Técnica» o «En Ruta & Crónicas de Viaje» para mostrarla en la Bitácora.', 'tattva-shala' ); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();