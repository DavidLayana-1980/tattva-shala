<?php
/**
 * Front Page Template — Tattva Shala
 * Integra: Hero Cinemagráfico, Propuesta de Sede, Selector Interactivo de Disciplinas,
 * Módulos de Instructor Itinerante con Cupos, Carrusel Arrastrable de 5 Pilares (GSAP Draggable),
 * Biblioteca Shala Dinámica (CPT libro_fuente con PDFs externos) y Bitácora Editorial HD externa.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base        = get_template_directory_uri() . '/assets/images/';
$hero_video_url  = get_theme_mod( 'tattva_hero_video_url', '' );
$hero_poster_url = get_theme_mod( 'tattva_hero_poster_url', '' );
if ( empty( $hero_poster_url ) ) {
	$hero_poster_url = $img_base . 'hero-shala.jpg';
}

$spots_available = (int) get_theme_mod( 'tattva_retreat_spots_available', 3 );
$spots_total     = max( 1, (int) get_theme_mod( 'tattva_retreat_spots_total', 14 ) );
$spots_occupied  = max( 0, $spots_total - $spots_available );
$spots_percent   = min( 100, (int) round( ( $spots_occupied / $spots_total ) * 100 ) );

$practices = array(
	array(
		'id'         => 'ashtanga',
		'label'      => 'Ashtanga',
		'sanskrit'   => 'Aṣṭāṅga Vinyāsa',
		'title'      => 'Ashtanga Mysore & Guiada',
		'subtitle'   => 'Secuencia progresiva, respiración ujjāyī y transmisión individualizada.',
		'desc'       => 'Práctica diaria siguiendo el método tradicional de Mysore. Cada practicante avanza a su propio ritmo respiratorio con ajustes basados en biomecánica articular real.',
		'biomech'    => 'Control escapular en transiciones, bandhas sin rigidez diafragmática y distribución de carga en muñecas y columna.',
		'structure'  => 'Serie Primaria y transiciones a Intermedia',
		'schedule'   => 'Lun a Vie · 06:00 – 09:00 · Sede Guayaquil',
		'image'      => $img_base . 'practica-biomecanica.jpg',
		'caption'    => 'Fig. 2 — Enraizamiento palmar y alineación metatarsiana en Mysore.',
		'cta'        => 'Reservar semana de Mysore',
		'wa_message' => 'Hola David, deseo información para iniciar práctica de Ashtanga en Tattva Shala Guayaquil.',
	),
	array(
		'id'         => 'hatha',
		'label'      => 'Hatha',
		'sanskrit'   => 'Haṭha Vidyā',
		'title'      => 'Hatha Clásico & Biomecánica',
		'subtitle'   => 'Permanencia consciente, arquitectura postural y claridad neuromuscular.',
		'desc'       => 'Estudio pausado de las posturas fundamentales de la tradición clásica para reorganizar tensiones fasciales y estabilizar el sistema nervioso.',
		'biomech'    => 'Diferenciación entre movilidad pasiva y control activo en cadera, rotación torácica y estabilidad cervical.',
		'structure'  => 'Śodhana, Āsana sostenido y Śavāsana largo',
		'schedule'   => 'Mar y Jue · 18:30 · Sáb · 08:30 · Sede Guayaquil',
		'image'      => $img_base . 'sede-guayaquil.jpg',
		'caption'    => 'Fig. 3 — Sala principal preparada con bloques de corcho y mantas de algodón.',
		'cta'        => 'Consultar cupo Hatha',
		'wa_message' => 'Hola David, me gustaría reservar un lugar en Hatha Clásico en Guayaquil.',
	),
	array(
		'id'         => 'bikram',
		'label'      => 'Bikram',
		'sanskrit'   => 'Tapas & Serie 26+2',
		'title'      => 'Secuencia Terapéutica 26+2',
		'subtitle'   => 'Precisión repetitiva, termorregulación y resistencia mental.',
		'desc'       => 'Trabajo estructurado sobre las 26 posturas y 2 ejercicios respiratorios bajo calor controlado, abordados desde la anatomía moderna.',
		'biomech'    => 'Compresión y descompresión articular controlada y alineación axial en extensiones.',
		'structure'  => 'Serie fija 26+2 con corrección técnica verbal',
		'schedule'   => 'Lun, Mié y Vie · 17:30 · Sede Guayaquil',
		'image'      => $img_base . 'hero-shala.jpg',
		'caption'    => 'Fig. 4 — Práctica vespertina con enfoque en precisión postural y resistencia.',
		'cta'        => 'Reservar sesión 26+2',
		'wa_message' => 'Hola David, deseo consultar horarios para la serie Bikram 26+2.',
	),
	array(
		'id'         => 'pranayama',
		'label'      => 'Pranayama',
		'sanskrit'   => 'Prāṇāyāma & Vipassanā',
		'title'      => 'Pranayama y Quietud Vipassana',
		'subtitle'   => 'Arquitectura del aliento, retenciones seguras y observación ecuánime.',
		'desc'       => 'Sesiones dedicadas a la mecánica respiratoria clásica seguidas de meditación silenciosa en la tradición Vipassana.',
		'biomech'    => 'Excursión diafragmática tridimensional y regulación del tono vagal mediante exhalaciones prolongadas.',
		'structure'  => '30 min Prāṇāyāma · 30 min Vipassana en silencio',
		'schedule'   => 'Mié y Sáb · 07:00 · Presencial y Online',
		'image'      => $img_base . 'biblioteca-textos.jpg',
		'caption'    => 'Fig. 5 — Textos de estudio y cuaderno de observaciones sobre Kumbhaka.',
		'cta'        => 'Unirme al ciclo de Pranayama',
		'wa_message' => 'Hola David, quiero información sobre Pranayama y Vipassana.',
	),
	array(
		'id'         => 'en-ruta',
		'label'      => 'En Ruta',
		'sanskrit'   => 'Yātrā · Inmersiones',
		'title'      => 'Retiros e Inmersiones Itinerantes',
		'subtitle'   => 'Convivencia de práctica intensiva en los Andes, Pacífico e India.',
		'desc'       => 'Trasladamos el rigor cotidiano de la Shala a enclaves de silencio geográfico: doble práctica diaria, laboratorio biomecánico y estudio de textos.',
		'biomech'    => 'Desmontaje de hábitos compensatorios acumulados a través de 5 a 14 días de continuidad.',
		'structure'  => 'Mysore matinal, taller técnico y estudio de Sūtras',
		'schedule'   => 'Calendario anual · Perú, Ecuador e India',
		'image'      => $img_base . 'valle-sagrado.jpg',
		'caption'    => 'Fig. 6 — Valle Sagrado, Perú. Pabellón de adobe para la inmersión andina.',
		'cta'        => 'Solicitar dossier de rutas',
		'wa_message' => 'Hola David, deseo recibir el dossier de próximas inmersiones itinerantes.',
	),
	array(
		'id'         => 'privadas',
		'label'      => 'Clases Privadas',
		'sanskrit'   => 'Paramparā · 1 a 1',
		'title'      => 'Tutoría Privada y Rehabilitación',
		'subtitle'   => 'Diagnóstico biomecánico individual y diseño de práctica personal.',
		'desc'       => 'Acompañamiento directo uno a uno en Guayaquil u online para recuperación de lesiones, profesores o práctica doméstica sólida.',
		'biomech'    => 'Evaluación articular completa y adaptación terapéutica de la secuencia.',
		'structure'  => 'Evaluación inicial + plan escrito de 4 semanas',
		'schedule'   => 'Agenda directa · 4 horarios semanales',
		'image'      => $img_base . 'cronicas-india.jpg',
		'caption'    => 'Fig. 7 — La transmisión directa exige escucha técnica y adaptación real.',
		'cta'        => 'Agendar evaluación 1 a 1',
		'wa_message' => 'Hola David, quisiera agendar una clase privada / evaluación biomecánica.',
	),
);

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
		'alt'          => 'Sthira y Sukha — Estabilidad estructural y espacio en la sala de práctica',
	),
	array(
		'index'        => 5,
		'number'       => '05',
		'devanagari'   => 'यात्रा',
		'title'        => 'Yātrā',
		'subtitle'     => 'La práctica en camino',
		'body'         => 'Tanto en Guayaquil como en los Andes o la India, el viaje depura la atención hasta volver a lo esencial.',
		'reference'    => 'Tradición Itinerante',
		'fallback_img' => 'valle-sagrado.jpg',
		'alt'          => 'Yātrā — Práctica itinerante en los Andes e inmersiones de silencio',
	),
);

// Consultas dinámicas para los dos estantes del CPT libro_fuente.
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
		<div class="absolute inset-0 overflow-hidden" aria-hidden="true">
			<?php if ( ! empty( $hero_video_url ) ) : ?>
				<video autoplay muted loop playsinline poster="<?php echo esc_url( $hero_poster_url ); ?>" class="w-full h-full object-cover object-center opacity-85">
					<source src="<?php echo esc_url( $hero_video_url ); ?>" type="video/mp4">
				</video>
			<?php else : ?>
				<img
					src="<?php echo esc_url( $hero_poster_url ); ?>"
					alt="<?php esc_attr_e( 'Práctica de yoga tradicional en Tattva Shala Guayaquil — Ashtanga, Hatha y Biomecánica', 'tattva-shala' ); ?>"
					width="1920"
					height="1080"
					loading="eager"
					fetchpriority="high"
					decoding="async"
					class="w-full h-full object-cover object-center hero-ambient-motion"
				>
			<?php endif; ?>
			<div class="absolute inset-0 bg-gradient-to-t from-[#1C2226]/88 via-[#1C2226]/42 to-[#1C2226]/38"></div>
		</div>

		<div class="relative z-10 w-full max-w-[1280px] mx-auto px-6 md:px-10 pt-32 pb-16 md:pb-24">
			<div class="max-w-3xl">
				<p class="hero-stagger text-[13px] tracking-[0.14em] text-[#F4F1EA]/80 mb-5">
					Guayaquil, Ecuador · Inmersiones Itinerantes · Linaje Clásico
				</p>
				<h1 class="hero-stagger font-editorial font-normal text-[clamp(2.5rem,5.2vw,4.5rem)] leading-[1.04] text-[#F4F1EA]">
					Rigor técnico, biomecánica y práctica real.
				</h1>
				<p class="hero-stagger mt-6 max-w-xl text-[15px] md:text-base leading-[1.7] text-[#F4F1EA]/85">
					Estudio dedicado al Ashtanga, Hatha, Bikram y meditación Vipassana. Sin adornos comerciales ni espiritualidad superficial: disciplina sostenida y estudio directo de la tradición.
				</p>
				<div class="hero-stagger mt-10 flex flex-wrap items-center gap-4">
					<a href="#sede" class="inline-flex items-center justify-center px-7 py-3.5 bg-[#F4F1EA] text-[#1C2226] text-[13px] font-medium tracking-[0.04em] hover:bg-[#B8865B] hover:text-[#F4F1EA] transition-colors whitespace-nowrap">
						<?php esc_html_e( 'Sede Guayaquil', 'tattva-shala' ); ?>
					</a>
					<a href="#en-ruta" class="inline-flex items-center justify-center px-7 py-3.5 border border-[#F4F1EA]/45 text-[#F4F1EA] text-[13px] font-medium tracking-[0.04em] hover:border-[#F4F1EA] hover:bg-[#F4F1EA]/10 transition-colors whitespace-nowrap">
						<?php esc_html_e( 'Próximas Rutas', 'tattva-shala' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- C.1 Propuesta de Sede: Tu Práctica, Elevada -->
	<section id="sede" class="bg-[#F4F1EA] border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-stretch">
				<div class="lg:col-span-6 flex flex-col justify-between reveal-section">
					<div>
						<p class="text-xs tracking-[0.14em] text-[#526670] mb-4">Propuesta de Sede · Estudio Permanente &amp; Itinerancia</p>
						<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">
							Tu práctica, elevada desde la raíz y la estructura.
						</h2>
						<p class="mt-5 text-[15px] leading-[1.75] text-[#526670] max-w-xl">
							Tattva Shala articula el anclaje diario de una sala permanente en Guayaquil con inmersiones intensivas en los Andes, el Pacífico y la India.
						</p>
					</div>

					<ol class="mt-10 divide-y divide-hairline border-t border-hairline">
						<li class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2">
							<span class="sm:col-span-2 font-editorial text-lg text-[#B8865B] tabular-nums">01.</span>
							<div class="sm:col-span-10">
								<h3 class="text-[15px] font-medium text-[#1C2226]">Sede permanente en Guayaquil</h3>
								<p class="mt-1 text-sm leading-[1.65] text-[#526670]">Sala silenciosa para Mysore diario, Hatha clásico y serie 26+2 con grupos reducidos de máximo 14 practicantes.</p>
							</div>
						</li>
						<li class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2">
							<span class="sm:col-span-2 font-editorial text-lg text-[#B8865B] tabular-nums">02.</span>
							<div class="sm:col-span-10">
								<h3 class="text-[15px] font-medium text-[#1C2226]">Biomecánica al servicio del linaje</h3>
								<p class="mt-1 text-sm leading-[1.65] text-[#526670]">Cada ajuste respeta la anatomía articular real para cultivar longevidad física y estabilidad nerviosa.</p>
							</div>
						</li>
						<li class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2">
							<span class="sm:col-span-2 font-editorial text-lg text-[#B8865B] tabular-nums">03.</span>
							<div class="sm:col-span-10">
								<h3 class="text-[15px] font-medium text-[#1C2226]">Inmersiones itinerantes en ruta</h3>
								<p class="mt-1 text-sm leading-[1.65] text-[#526670]">Retiros de estudio sin espectáculo turístico en el Valle Sagrado de Perú, costa del Pacífico e India.</p>
							</div>
						</li>
					</ol>

					<div class="mt-6 pt-5 border-t border-hairline">
						<a href="<?php echo esc_url( tattva_get_origen_url() ); ?>" class="inline-flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-[#1C2226] hover:text-[#B8865B] transition-colors">
							<span><?php esc_html_e( 'Leer el origen de la práctica: Rishikesh, India y Dhamma Birāṭa →', 'tattva-shala' ); ?></span>
						</a>
					</div>
				</div>

				<figure class="lg:col-span-6 flex flex-col reveal-section">
					<div class="flex-1 overflow-hidden bg-[#EBE6DC] min-h-[340px]">
						<img src="<?php echo esc_url( $img_base . 'sede-guayaquil.jpg' ); ?>" alt="Interior de la sala permanente de yoga tradicional Tattva Shala en Guayaquil" width="1200" height="900" loading="lazy" decoding="async" class="w-full h-full object-cover">
					</div>
					<figcaption class="mt-3 text-xs font-editorial italic text-[#526670]">
						Fig. 1 — Sede permanente, Guayaquil. Materiales nobles y luz natural.
					</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<!-- C.2 Selector Interactivo de Prácticas / Disciplinas -->
	<section id="disciplinas" class="bg-[#EBE6DC] border-b border-hairline" data-practice-tabs>
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10 border-b border-hairline">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Movimiento, Respiración y Método</p>
					<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Disciplinas de la Shala</h2>
				</div>
				<p class="text-sm text-[#526670] max-w-md">Selecciona una disciplina para revisar su enfoque biomecánico y horarios en sede o en ruta.</p>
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
						class="px-5 py-3 text-[13px] font-medium tracking-[0.04em] transition-colors whitespace-nowrap shrink-0 cursor-pointer border-b-2 -mb-[9px] <?php echo 0 === $index ? 'border-[#B8865B] text-[#1C2226] bg-[#F4F1EA]' : 'border-transparent text-[#526670] hover:text-[#1C2226]'; ?>"
					>
						<?php echo esc_html( $item['label'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="mt-10">
				<?php foreach ( $practices as $index => $item ) : ?>
					<div
						role="tabpanel"
						id="panel-<?php echo esc_attr( $item['id'] ); ?>"
						aria-labelledby="tab-<?php echo esc_attr( $item['id'] ); ?>"
						data-practice-panel="<?php echo esc_attr( $item['id'] ); ?>"
						class="<?php echo 0 === $index ? '' : 'hidden'; ?> grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch"
					>
						<figure class="lg:col-span-5 flex flex-col">
							<div class="flex-1 overflow-hidden bg-[#F4F1EA] min-h-[300px] lg:min-h-[420px]">
								<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" width="960" height="720" loading="lazy" decoding="async" class="w-full h-full object-cover object-center">
							</div>
							<figcaption class="mt-3 text-xs font-editorial italic text-[#526670]">
								<?php echo esc_html( $item['caption'] ); ?>
							</figcaption>
						</figure>

						<div class="lg:col-span-7 bg-[#F4F1EA] border border-hairline p-7 md:p-10 flex flex-col justify-between">
							<div>
								<p class="font-editorial italic text-sm text-[#B8865B]"><?php echo esc_html( $item['sanskrit'] ); ?></p>
								<h3 class="mt-2 font-editorial text-3xl md:text-4xl text-[#1C2226]"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="mt-2 font-editorial italic text-lg text-[#526670]"><?php echo esc_html( $item['subtitle'] ); ?></p>
								<p class="mt-5 text-[15px] leading-[1.75] text-[#1C2226]/90"><?php echo esc_html( $item['desc'] ); ?></p>

								<div class="mt-6 p-5 bg-[#EBE6DC] border border-hairline">
									<p class="text-xs tracking-[0.12em] text-[#526670] mb-1">Enfoque Biomecánico</p>
									<p class="text-sm leading-[1.65] text-[#1C2226]"><?php echo esc_html( $item['biomech'] ); ?></p>
								</div>

								<dl class="mt-6 divide-y divide-hairline border-t border-b border-hairline text-sm">
									<div class="py-3 grid grid-cols-1 sm:grid-cols-12 gap-1">
										<dt class="sm:col-span-4 text-[#526670]">Estructura</dt>
										<dd class="sm:col-span-8 text-[#1C2226]"><?php echo esc_html( $item['structure'] ); ?></dd>
									</div>
									<div class="py-3 grid grid-cols-1 sm:grid-cols-12 gap-1">
										<dt class="sm:col-span-4 text-[#526670]">Horarios y Sede</dt>
										<dd class="sm:col-span-8 text-[#1C2226] tabular-nums"><?php echo esc_html( $item['schedule'] ); ?></dd>
									</div>
								</dl>
							</div>

							<div class="mt-8">
								<a href="<?php echo tattva_whatsapp_url( $item['wa_message'] ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#B8865B] transition-colors whitespace-nowrap">
									<?php echo esc_html( $item['cta'] ); ?>
								</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- C.3 Módulos de Conversión para Instructor Itinerante (Activas vs. Archivo Histórico Automático) -->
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
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Calendario de Instructor Itinerante · Cupos en Tiempo Real</p>
					<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Próximas Rutas e Inmersiones</h2>
				</div>

				<!-- Indicador discreto de geolocalización itinerante automática -->
				<div class="md:text-right border-t md:border-t-0 pt-4 md:pt-0 border-hairline">
					<p class="text-[11px] uppercase tracking-[0.14em] text-[#526670]">Ubicación actual en ruta</p>
					<p class="mt-1 font-editorial text-xl text-[#1C2226]"><?php echo esc_html( $live_location ); ?></p>
				</div>
			</div>

			<!-- Bloque 1: Inmersiones Activas / Próximas -->
			<?php if ( ! empty( $imm_activas ) ) : ?>
				<div class="mt-12 space-y-10">
					<?php foreach ( $imm_activas as $imm ) : ?>
						<article class="grid grid-cols-1 lg:grid-cols-12 border border-hairline bg-[#EBE6DC] reveal-section">
							<div class="lg:col-span-7 min-h-[320px] bg-[#1C2226] overflow-hidden">
								<img
									src="<?php echo esc_url( $imm['cover_url'] ); ?>"
									alt="<?php echo esc_attr( $imm['title'] ); ?>"
									loading="lazy"
									decoding="async"
									referrerpolicy="no-referrer"
									class="w-full h-full object-cover"
								>
							</div>
							<div class="lg:col-span-5 p-7 md:p-10 flex flex-col justify-between">
								<div>
									<p class="text-xs text-[#526670]">
										<span class="<?php echo $imm['is_full'] ? 'text-[#526670]' : 'text-[#B8865B]'; ?> font-medium">
											<?php echo $imm['is_full'] ? esc_html__( 'Cupo Completo', 'tattva-shala' ) : esc_html__( 'Próxima Inmersión', 'tattva-shala' ); ?>
										</span>
										<span aria-hidden="true"> · </span>
										<span><?php echo esc_html( $imm['location'] ); ?></span>
									</p>
									<p class="mt-1.5 text-xs text-[#526670] tabular-nums"><?php echo esc_html( $imm['date_label'] ); ?></p>
									<h3 class="mt-3 font-editorial text-3xl text-[#1C2226] leading-tight"><?php echo esc_html( $imm['title'] ); ?></h3>
									<?php if ( ! empty( $imm['excerpt'] ) ) : ?>
										<p class="mt-4 text-[15px] leading-[1.7] text-[#1C2226]/90"><?php echo esc_html( $imm['excerpt'] ); ?></p>
									<?php endif; ?>
								</div>

								<div class="mt-8 pt-6 border-t border-hairline space-y-5">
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

									<?php if ( $imm['is_full'] ) : ?>
										<button
											type="button"
											disabled
											aria-disabled="true"
											class="w-full inline-flex items-center justify-center px-6 py-3.5 border border-hairline bg-[#F4F1EA]/70 text-[#526670] text-[13px] font-medium cursor-not-allowed select-none"
										>
											<?php esc_html_e( 'Cupo Completo', 'tattva-shala' ); ?>
										</button>
									<?php else : ?>
										<a
											href="<?php echo tattva_whatsapp_url( $imm['wa_msg'] ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#B8865B] transition-colors"
										>
											<?php esc_html_e( 'Asegurar cupo vía WhatsApp', 'tattva-shala' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<?php $fallback_is_full = $spots_available <= 0; ?>
				<!-- Respaldo editorial inicial hasta crear inmersiones en WP Admin → Inmersiones & Rutas -->
				<article class="mt-12 grid grid-cols-1 lg:grid-cols-12 border border-hairline bg-[#EBE6DC] reveal-section">
					<div class="lg:col-span-7 min-h-[320px] bg-[#1C2226] overflow-hidden">
						<img src="<?php echo esc_url( $img_base . 'valle-sagrado.jpg' ); ?>" alt="Valle Sagrado, Perú" loading="lazy" class="w-full h-full object-cover">
					</div>
					<div class="lg:col-span-5 p-7 md:p-10 flex flex-col justify-between">
						<div>
							<p class="text-xs text-[#526670]">
								<span class="<?php echo $fallback_is_full ? 'text-[#526670]' : 'text-[#B8865B]'; ?> font-medium">
									<?php echo $fallback_is_full ? esc_html__( 'Cupo Completo', 'tattva-shala' ) : esc_html__( 'Próxima Inmersión', 'tattva-shala' ); ?>
								</span> · Valle Sagrado, Perú
							</p>
							<h3 class="mt-3 font-editorial text-3xl text-[#1C2226] leading-tight">Inmersión Andina: Ashtanga, Biomecánica y Silencio</h3>
							<p class="mt-4 text-[15px] leading-[1.7] text-[#1C2226]/90">
								Siete mañanas de práctica ininterrumpida a 2.870 metros de altitud. Mysore diario, laboratorio de columna y Vipassana al atardecer.
							</p>
						</div>

						<div class="mt-8 pt-6 border-t border-hairline space-y-5">
							<div>
								<div class="flex justify-between text-xs mb-2 tabular-nums">
									<span class="font-medium text-[#1C2226]">
										<?php
										if ( $fallback_is_full ) {
											esc_html_e( 'Cupos agotados · Grupo cerrado', 'tattva-shala' );
										} else {
											printf(
												/* translators: 1: spots available, 2: total spots */
												esc_html__( '%1$d de %2$d cupos disponibles', 'tattva-shala' ),
												$spots_available,
												$spots_total
											);
										}
										?>
									</span>
									<span class="text-[#526670]"><?php echo esc_html( $spots_occupied . '/' . $spots_total ); ?> inscritos</span>
								</div>
								<div class="w-full h-1 bg-[#1C2226]/12">
									<div class="h-full <?php echo $fallback_is_full ? 'bg-[#526670]' : 'bg-[#B8865B]'; ?>" style="width: <?php echo esc_attr( (string) $spots_percent ); ?>%;"></div>
								</div>
							</div>

							<?php if ( $fallback_is_full ) : ?>
								<button
									type="button"
									disabled
									aria-disabled="true"
									class="w-full inline-flex items-center justify-center px-6 py-3.5 border border-hairline bg-[#F4F1EA]/70 text-[#526670] text-[13px] font-medium cursor-not-allowed select-none"
								>
									<?php esc_html_e( 'Cupo Completo', 'tattva-shala' ); ?>
								</button>
							<?php else : ?>
								<a href="<?php echo tattva_whatsapp_url( 'Hola David, quiero asegurar mi cupo para el retiro en Valle Sagrado, Perú.' ); ?>" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#B8865B] transition-colors">
									<?php esc_html_e( 'Asegurar cupo vía WhatsApp', 'tattva-shala' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endif; ?>

			<!-- Bloque 2: Archivo Histórico Automático (Inmersiones cuya fecha de finalización ya pasó) -->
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
												loading="lazy"
												decoding="async"
												referrerpolicy="no-referrer"
												class="w-full h-full object-cover"
											>
										</div>
									</div>

									<div class="lg:col-span-7">
										<p class="text-xs text-[#526670] tabular-nums">
											<span class="text-[#B8865B] font-medium"><?php esc_html_e( 'Inmersión Realizada', 'tattva-shala' ); ?></span>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $past['location'] ); ?></span>
											<span aria-hidden="true"> · </span>
											<span><?php echo esc_html( $past['date_label'] ); ?></span>
										</p>
										<h4 class="mt-2 font-editorial text-3xl text-[#1C2226] leading-snug"><?php echo esc_html( $past['title'] ); ?></h4>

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

	<!-- D. Carrusel Arrastrable de los 5 Pilares (GSAP Draggable + Píldora Indicadora) -->
	<section id="pilares" class="bg-[#EBE6DC] border-b border-hairline overflow-hidden" data-pillars-carousel>
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 pt-20 md:pt-28 pb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
			<div>
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Fundamentos de la Enseñanza · Arrastra para explorar</p>
				<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Los Cinco Pilares de la Práctica</h2>
			</div>
			<div class="flex items-center gap-3">
				<button type="button" data-pillars-prev aria-label="Pilar anterior" class="w-11 h-11 border border-hairline bg-[#F4F1EA] text-[#1C2226] cursor-pointer">&larr;</button>
				<button type="button" data-pillars-next aria-label="Siguiente pilar" class="w-11 h-11 border border-hairline bg-[#F4F1EA] text-[#1C2226] cursor-pointer">&rarr;</button>
			</div>
		</div>

		<div data-pillars-viewport class="w-full overflow-hidden pl-6 md:pl-[max(2.5rem,calc((100vw-1280px)/2+2.5rem))] pr-6 cursor-grab select-none">
			<div data-pillars-track class="flex items-stretch gap-6 w-max pr-16">
				<?php foreach ( $pillars as $p ) : ?>
					<?php
					$pillar_img_url = function_exists( 'tattva_get_pillar_image_url' )
						? tattva_get_pillar_image_url( $p['index'], $p['fallback_img'] )
						: $img_base . $p['fallback_img'];
					?>
					<article data-pillar-card class="group w-[310px] sm:w-[370px] md:w-[410px] shrink-0 bg-[#F4F1EA] border border-hairline flex flex-col justify-between overflow-hidden">
						<div>
							<div class="aspect-[16/10] bg-[#1C2226] border-b border-hairline overflow-hidden">
								<img
									src="<?php echo esc_url( $pillar_img_url ); ?>"
									alt="<?php echo esc_attr( $p['alt'] ); ?>"
									width="800"
									height="500"
									loading="lazy"
									decoding="async"
									referrerpolicy="no-referrer"
									draggable="false"
									class="w-full h-full object-cover object-center pointer-events-none select-none transition-transform duration-700 group-hover:scale-[1.03]"
								>
							</div>
							<div class="p-7 md:p-8 pb-0">
								<div class="flex items-center justify-between pb-4 border-b border-hairline">
									<span class="font-editorial text-2xl text-[#B8865B] tabular-nums"><?php echo esc_html( $p['number'] ); ?></span>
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
				<div data-pillars-progress-track class="relative w-40 h-1.5 rounded-full bg-[#1C2226]/12 cursor-pointer overflow-hidden">
					<div data-pillars-progress-thumb class="absolute top-0 left-0 h-full w-1/5 rounded-full bg-[#B8865B]"></div>
				</div>
				<span data-pillars-active-label class="text-xs text-[#526670]">Abhyāsa</span>
			</div>
		</div>
	</section>

	<!-- E. Librería de Autor Dinámica (CPT libro_fuente + PDFs Externos + Comercio Digital Open Source) -->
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
											<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" class="font-medium text-[#1C2226] hover:text-[#B8865B] transition-colors">
												<?php esc_html_e( 'Consultar PDF ↗', 'tattva-shala' ); ?>
											</a>
										<?php else : ?>
											<span class="text-[#526670]"><?php echo esc_html( $status ?: 'Referencia en sede' ); ?></span>
										<?php endif; ?>
									</div>
								</div>
							</article>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					<?php else : ?>
						<!-- Respaldo editorial inicial hasta que añadas libros en Biblioteca Shala -->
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

			<!-- Estante II: Obra Propia (David Layana) · Edición Digital PDF & EPUB (Kindle) -->
			<div class="mt-16">
				<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-hairline">
					<h3 class="font-editorial text-2xl text-[#1C2226]">Estante II · Obra Propia (David Layana)</h3>
					<p class="text-xs text-[#526670]">Edición directa en PDF &amp; EPUB (Kindle) · Entrega digital inmediata</p>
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
							?>
							<article class="group bg-[#EBE6DC] border border-hairline flex flex-col justify-between transition-colors hover:border-[#1C2226]/35">
								<?php if ( ! empty( $cover_url ) ) : ?>
									<?php if ( ! empty( $cover_link ) ) : ?>
										<a href="<?php echo esc_url( $cover_link ); ?>" <?php echo $commerce['is_wc_ready'] ? '' : 'target="_blank" rel="noopener noreferrer"'; ?> class="aspect-[3/4] bg-[#E5E0D5] p-5 flex items-center justify-center border-b border-hairline overflow-hidden">
											<img
												src="<?php echo esc_url( $cover_url ); ?>"
												alt="<?php the_title_attribute(); ?>"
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
											<span class="text-[#B8865B]"><?php echo esc_html( $code ); ?></span>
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
												class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-[#1C2226] text-[#F4F1EA] font-medium hover:bg-[#B8865B] transition-colors"
											>
												<?php esc_html_e( 'Adquirir Edición Digital →', 'tattva-shala' ); ?>
											</a>
											<?php if ( ! empty( $pdf_url ) ) : ?>
												<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-center text-[#526670] hover:text-[#1C2226] transition-colors pt-1">
													<?php esc_html_e( 'Ver muestra PDF ↗', 'tattva-shala' ); ?>
												</a>
											<?php endif; ?>
										<?php elseif ( ! empty( $pdf_url ) ) : ?>
											<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" class="font-medium text-[#1C2226] hover:text-[#B8865B] transition-colors">
												<?php esc_html_e( 'Leer PDF de autor ↗', 'tattva-shala' ); ?>
											</a>
										<?php elseif ( ! empty( $commerce['price_html'] ) ) : ?>
											<a href="<?php echo tattva_whatsapp_url( sprintf( 'Hola David, deseo adquirir la edición digital de «%s».', get_the_title() ) ); ?>" target="_blank" rel="noopener noreferrer" class="font-medium text-[#1C2226] hover:text-[#B8865B] transition-colors">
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
						<!-- Respaldo editorial inicial hasta que añadas títulos propios -->
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#B8865B] tabular-nums">OP · 01</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Cuadernos de Biomecánica en Ashtanga</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · Monografía técnica</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">PDF · EPUB (Kindle)</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#B8865B] tabular-nums">OP · 02</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">De Guayaquil a Mysore</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · Diarios de práctica</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">PDF · EPUB (Kindle)</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#B8865B] tabular-nums">OP · 03</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Silencio y Estructura: Vipassana</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · En edición</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">PDF · EPUB (Kindle)</p>
						</article>
						<article class="bg-[#EBE6DC] border border-hairline p-6 flex flex-col justify-between">
							<div>
								<p class="text-xs text-[#B8865B] tabular-nums">OP · 04</p>
								<h4 class="mt-3 font-editorial text-2xl text-[#1C2226]">Mecánica del Aliento</h4>
								<p class="mt-2 text-xs text-[#526670]">David Layana · Cuaderno de Prāṇāyāma</p>
							</div>
							<p class="mt-6 pt-4 border-t border-hairline text-[11px] text-[#526670]">PDF · EPUB (Kindle)</p>
						</article>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- F. Bitácora Editorial Gráfica (Práctica vs. Viajes — Portadas HD Externas) -->
	<section id="bitacora" class="bg-[#EBE6DC]" data-journal-section>
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-10 border-b border-hairline">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Bitácora Editorial · Archivo Central</p>
					<h2 class="font-editorial font-normal text-[clamp(2rem,3.6vw,3.15rem)] leading-[1.08] text-[#1C2226]">Práctica, Técnica y Crónicas de Viaje</h2>
				</div>

				<div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtrar bitácora">
					<button type="button" data-journal-filter="all" class="px-4 py-2 text-xs font-medium bg-[#1C2226] text-[#F4F1EA] cursor-pointer whitespace-nowrap">Todas</button>
					<button type="button" data-journal-filter="practica-y-tecnica" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">Práctica &amp; Técnica</button>
					<button type="button" data-journal-filter="en-ruta-y-viajes" class="px-4 py-2 text-xs font-medium border border-hairline text-[#526670] hover:text-[#1C2226] cursor-pointer whitespace-nowrap">En Ruta &amp; Crónicas de Viaje</button>
				</div>
			</div>

			<?php
			$journal_query = new WP_Query(
				array(
					'post_type'      => 'post',
					'posts_per_page' => 6,
					'post_status'    => 'publish',
				)
			);
			?>

			<?php if ( $journal_query->have_posts() ) : ?>
				<div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php
					while ( $journal_query->have_posts() ) :
						$journal_query->the_post();
						$cats      = get_the_category();
						$cat_slugs = implode( ' ', wp_list_pluck( $cats, 'slug' ) );
						$cat_name  = ! empty( $cats ) ? $cats[0]->name : __( 'Bitácora', 'tattva-shala' );
						$cover_url = tattva_get_post_cover_url( get_the_ID(), 'tattva-editorial-card' );
						if ( empty( $cover_url ) ) {
							$cover_url = $img_base . 'cronicas-india.jpg';
						}
						?>
						<article data-journal-card data-categories="<?php echo esc_attr( $cat_slugs ); ?>" class="bg-[#F4F1EA] border border-hairline flex flex-col justify-between">
							<a href="<?php the_permalink(); ?>" class="block overflow-hidden aspect-[4/3] bg-[#EBE6DC]">
								<img
									src="<?php echo esc_url( $cover_url ); ?>"
									alt="<?php the_title_attribute(); ?>"
									width="960"
									height="720"
									loading="lazy"
									decoding="async"
									referrerpolicy="no-referrer"
									class="w-full h-full object-cover transition-transform duration-500 hover:scale-[1.03]"
								>
							</a>
							<div class="p-7 flex-1 flex flex-col justify-between">
								<div>
									<p class="text-xs text-[#526670]">
										<?php if ( ! empty( $cats ) ) : ?>
											<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" class="text-[#B8865B] hover:underline"><?php echo esc_html( $cat_name ); ?></a>
										<?php else : ?>
											<span class="text-[#B8865B]"><?php echo esc_html( $cat_name ); ?></span>
										<?php endif; ?>
										<span aria-hidden="true"> · </span>
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
										<span aria-hidden="true"> · </span>
										<span><?php echo esc_html( tattva_reading_time() ); ?></span>
									</p>
									<h3 class="mt-3 font-editorial text-2xl text-[#1C2226] leading-snug">
										<a href="<?php the_permalink(); ?>" class="hover:text-[#B8865B] transition-colors"><?php the_title(); ?></a>
									</h3>
									<div class="mt-3 text-sm leading-[1.7] text-[#526670]">
										<?php the_excerpt(); ?>
									</div>
								</div>
								<a href="<?php the_permalink(); ?>" class="mt-6 pt-4 border-t border-hairline text-xs font-medium text-[#1C2226] hover:text-[#B8865B]">
									<?php esc_html_e( 'Leer ensayo completo →', 'tattva-shala' ); ?>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
				<?php
				$bitacora_archive_url = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/bitacora/' );
				?>
				<div class="mt-12 pt-8 border-t border-hairline flex justify-end">
					<a href="<?php echo esc_url( $bitacora_archive_url ); ?>" class="inline-flex items-center gap-2 text-xs font-medium tracking-[0.06em] text-[#1C2226] hover:text-[#B8865B] transition-colors">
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