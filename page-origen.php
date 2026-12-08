<?php
/**
 * Template Name: Acerca de mí / Origen
 * Manifiesto editorial y archivo documental de David Layana — Tattva Shala.
 * Actualizado a Ghosh Yoga · secuencia 26+2, respeta interruptor de Sede Guayaquil
 * y muestra perfiles adicionales de instructores si están publicados en WP Admin.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base     = get_template_directory_uri() . '/assets/images/';
$sede_enabled = function_exists( 'tattva_is_sede_enabled' ) && tattva_is_sede_enabled();
$instructors  = function_exists( 'tattva_get_published_instructors' ) ? tattva_get_published_instructors() : array();

$hero_raw     = get_theme_mod( 'tattva_origen_hero_url', '' );
$hero_img_url = ! empty( $hero_raw ) ? tattva_normalize_external_image_url( $hero_raw ) : '';

$cert_img_raw = get_theme_mod( 'tattva_cert_image_url', '' );
$cert_img_url = ! empty( $cert_img_raw ) ? tattva_normalize_external_image_url( $cert_img_raw ) : '';

$cert_doc_raw = get_theme_mod( 'tattva_cert_doc_url', '' );
$cert_doc_url = ! empty( $cert_doc_raw ) ? tattva_normalize_external_pdf_url( $cert_doc_raw ) : $cert_img_url;
$cert_cohort  = get_theme_mod( 'tattva_cert_cohort', '200-Hour YTTC · Yoga Alliance RYS 200 · Swargashram, Rishikesh' );

$field_1_url     = get_theme_mod( 'tattva_field_1_media_url', '' );
$field_1_caption = get_theme_mod( 'tattva_field_1_caption', 'Fig. 2 — Cierre de las 200 horas de formación en AATM Yogshala, Swargashram, Rishikesh.' );

$field_2_url     = get_theme_mod( 'tattva_field_2_media_url', '' );
$field_2_caption = get_theme_mod( 'tattva_field_2_caption', 'Fig. 3 — Celebración tradicional de Holi en el norte de la India: la calle como espacio compartido.' );

$field_3_url     = get_theme_mod( 'tattva_field_3_media_url', '' );
$field_3_caption = get_theme_mod( 'tattva_field_3_caption', 'Fig. 4 — Práctica al amanecer entre los bloques de granito y ruinas de Hampi, Karnataka.' );

$whatsapp_contact = tattva_whatsapp_url( 'Hola David, leí la página de Origen de Tattva Shala y me gustaría consultar opciones para comenzar a practicar.' );
?>

<main id="primary" class="bg-[#F4F1EA] text-[#1C2226] pt-28 md:pt-36">
	<!-- 1. Cabecera Editorial estilo Cereal / Kinfolk -->
	<section class="border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 pb-16 md:pb-24">
			<?php
			if ( function_exists( 'tattva_render_breadcrumbs' ) ) {
				echo '<div class="mb-6">';
				tattva_render_breadcrumbs(
					array(
						array(
							'label' => 'Inicio',
							'url'   => home_url( '/' ),
						),
						array(
							'label' => 'Origen · Acerca de mí',
							'url'   => '',
						),
					)
				);
				echo '</div>';
			}
			?>
			<header class="max-w-4xl">
				<div class="flex flex-wrap items-center gap-2 text-xs tracking-[0.12em] text-[#526670] mb-5">
					<span>Acerca de mí · Origen</span>
					<span aria-hidden="true">·</span>
					<span>David Layana</span>
					<span aria-hidden="true">·</span>
					<span>Rishikesh · Itahari · Guayaquil</span>
				</div>

				<h1 class="font-editorial font-normal text-[clamp(2.4rem,5vw,4.35rem)] leading-[1.05] text-[#1C2226] text-balance">
					El cuerpo como punto de partida, el silencio como método.
				</h1>

				<p class="mt-6 font-editorial italic text-xl md:text-2xl leading-[1.45] text-[#526670] max-w-3xl">
					El yoga no llegó a mi vida como una búsqueda de iluminación ni como una estética exclusiva, sino como una necesidad física urgente y una disciplina diaria capaz de ordenar lo esencial.
				</p>
			</header>

			<figure class="mt-12 md:mt-16">
				<div class="overflow-hidden bg-[#EBE6DC] aspect-[16/9]">
					<?php if ( ! empty( $hero_img_url ) ) : ?>
						<img
							src="<?php echo esc_url( $hero_img_url ); ?>"
							alt="<?php esc_attr_e( 'Práctica tradicional y estudio de campo en India — David Layana', 'tattva-shala' ); ?>"
							width="1600"
							height="900"
							loading="eager"
							fetchpriority="high"
							decoding="async"
							referrerpolicy="no-referrer"
							class="w-full h-full object-cover object-center"
						>
					<?php else : ?>
						<?php
						tattva_render_theme_image(
							'cronicas-india.jpg',
							__( 'Práctica tradicional y estudio de campo en India — David Layana', 'tattva-shala' ),
							array(
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'sizes'         => '100vw',
							)
						);
						?>
					<?php endif; ?>
				</div>
				<figcaption class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs font-editorial italic text-[#526670]">
					<span>Fig. 1 — Notas de origen: entre la disciplina de Rishikesh, las plazas abiertas de la India y el silencio de Nepal.</span>
					<span class="not-italic font-sans text-[11px] tracking-[0.08em] text-[#526670]/80">Archivo de Campo · Tattva Shala</span>
				</figcaption>
			</figure>
		</div>
	</section>

	<!-- 2. Ensayo Editorial con Notas al Margen (Maquetación Asimétrica 70 / 30) -->
	<section class="border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16 items-start">
				<article class="lg:col-span-8 max-w-[68ch] tattva-prose">
					<p>
						No viajé a la India para perseguir un personaje espiritual ni para volver convertido en un «hombre nuevo». El punto de partida fue mucho más concreto y honesto: el cuerpo había llegado a un límite. A pesar de sostener una vida que desde fuera parecía resuelta, arrastraba una colitis crónica y un dolor severo de espalda que condicionaban cada jornada. Antes de hablar de filosofía o de quietud interior, necesitaba entender qué estaba fallando en la base misma de mi salud y de mi atención.
					</p>

					<p>
						Aquel viaje no funcionó como una fuga romántica, sino como una limpieza de raíz: soltar hábitos, inercias y ruido acumulado para poder construir sobre terreno limpio. En la tradición clásica esa fuerza de ruptura tiene un nombre —Śiva, aquello que disuelve lo que estorba para que algo genuino pueda comenzar—, sin necesidad de vestirlo de misticismo ni de etiquetas religiosas forzadas. Fue, en términos simples, dejar caer lo innecesario y asumir la responsabilidad del propio cuerpo.
					</p>

					<h2>01. Rishikesh: 200 horas de disciplina antes que discurso</h2>

					<p>
						Mi formación formal tomó forma en <strong>AATM Yogshala</strong>, en Swargashram (Rishikesh, India), a través de un programa residencial intensivo de 200 horas avalado por Yoga Alliance (RYS 200). Allí el yoga se aborda desde la constancia cotidiana: mañanas tempranas de <em>sādhana</em>, estudio técnico de Hatha clásico y de la Serie Primaria de Ashtanga Vinyasa, anatomía funcional orientada a la prevención de lesiones, práctica sistemática de <em>prāṇāyāma</em>, <em>bandhas</em> y estudio directo de los <em>Yoga Sūtras</em> de Patañjali y la <em>Bhagavad Gītā</em>.
					</p>

					<p>
						Ese entrenamiento confirmó algo que hoy guía cada clase que imparto: el cuerpo es la primera puerta real de la atención. Cuando la estructura física se ordena mediante técnica, respiración y repetición honesta, el ruido mental pierde fuerza por sí solo. Ahí cobra sentido práctico el segundo aforismo de Patañjali —<em>Yogaś citta-vṛtti-nirodhaḥ</em>—: si el cuerpo se aquieta, la mente encuentra espacio para aquietarse también.
					</p>

					<blockquote>
						<p>«El yoga que encontré en la fuente no pertenece a una élite ni exige disfraces espirituales; es una disciplina sobria, corporal y abierta a cualquiera que decida sostenerla.»</p>
					</blockquote>

					<h2>02. El yoga en la calle y en las plazas abiertas</h2>

					<p>
						Tanto como el estudio dentro de la escuela, me marcó lo que observé fuera de ella al recorrer <strong>Varanasi, Mumbai, Goa, Jaipur y Hampi</strong>. En esas ciudades el yoga no ocurre encerrado en salas exclusivas ni rodeado de consumo aspiracional: sucede al amanecer junto a los <em>ghats</em>, en parques públicos, en azoteas humildes y en patios compartidos por personas de todas las edades y oficios.
					</p>

					<p>
						Ver la práctica integrada en la vida pública y cotidiana desmonta cualquier idea elitista sobre quién «encaja» en el yoga. Respeto profundamente la diversidad de caminos con los que cada persona se acerca a esta tradición; el mío nace de esa claridad popular: una herramienta directa, útil y accesible, libre de poses y cercana a la vida real.
					</p>

					<h2>03. El rigor del silencio en Dhamma Birāṭa (Itahari, Nepal)</h2>

					<p>
						Si Rishikesh me dio estructura técnica sobre el cuerpo y el aliento, mi paso por <strong>Dhamma Birāṭa</strong> —centro oficial de meditación Vipassana en Itahari, en el distrito de Sunsari, al pie de las estribaciones de los Himalayas en Nepal— afinó la observación silenciosa. Durante diez días de silencio completo, rodeado de arrozales y bosque, la práctica consiste en sentarse con rigor y observar las sensaciones tal como son, sin rechazarlas cuando duelen ni aferrarse a ellas cuando agradan.
					</p>

					<p>
						Vipassana despoja la atención de adornos. Enseña a permanecer estable frente a la incomodidad física y mental con ecuanimidad, sin dramatismo y sin atajos. Esa misma sobriedad es la que procuro llevar de vuelta a la esterilla y a la enseñanza.
					</p>

					<h2>04. Por qué existe Tattva Shala</h2>

					<p>
						<strong>Tattva Shala</strong> nace como respuesta a todo ese recorrido. No promete iluminaciones instantáneas ni ofrece escenarios de evasión. Ofrece un espacio riguroso y directo para practicar Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), <em>prāṇāyāma</em> y meditación con criterio biomecánico, respeto por los tiempos de cada articulación y honestidad intelectual.
					</p>

					<p>
						Está pensado para personas reales, con trabajos, responsabilidades, lesiones pasadas o rigideces concretas que buscan un método serio para habitar mejor su cuerpo y recuperar claridad mental a través de la práctica sostenida.
					</p>
				</article>

				<!-- Columna de Archivo / Notas al Margen -->
				<aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-10">
					<div class="bg-[#EBE6DC] border border-hairline p-7 md:p-8">
						<p class="text-xs tracking-[0.14em] text-[#526670] pb-4 border-b border-hairline">
							Itinerario de Campo
						</p>
						<dl class="divide-y divide-hairline text-sm">
							<div class="py-4">
								<dt class="text-xs text-[#86552E] font-medium tabular-nums">01 · Rishikesh, Uttarakhand</dt>
								<dd class="mt-1 font-editorial text-xl text-[#1C2226]">AATM Yogshala (Swargashram)</dd>
								<dd class="mt-1 text-xs leading-relaxed text-[#526670]">Formación intensiva de 200h (Yoga Alliance RYS 200): Hatha clásico, Ashtanga Vinyasa, Prāṇāyāma, anatomía funcional y filosofía.</dd>
							</div>
							<div class="py-4">
								<dt class="text-xs text-[#86552E] font-medium tabular-nums">02 · Ruta Popular en India</dt>
								<dd class="mt-1 font-editorial text-xl text-[#1C2226]">Varanasi · Mumbai · Goa · Jaipur · Hampi</dd>
								<dd class="mt-1 text-xs leading-relaxed text-[#526670]">Estudio y práctica cotidiana en espacios públicos, ghats y paisajes abiertos.</dd>
							</div>
							<div class="py-4">
								<dt class="text-xs text-[#86552E] font-medium tabular-nums">03 · Itahari, Nepal</dt>
								<dd class="mt-1 font-editorial text-xl text-[#1C2226]">Dhamma Birāṭa (Vipassana)</dd>
								<dd class="mt-1 text-xs leading-relaxed text-[#526670]">Inmersión silenciosa de 10 días en la tradición Vipassana, frente a las estribaciones del Himalaya.</dd>
							</div>
							<div class="py-4">
								<dt class="text-xs text-[#86552E] font-medium tabular-nums">04 · Ecuador &amp; En Ruta</dt>
								<dd class="mt-1 font-editorial text-xl text-[#1C2226]">Tattva Shala</dd>
								<dd class="mt-1 text-xs leading-relaxed text-[#526670]">
									<?php
									echo $sede_enabled
										? esc_html__( 'Sede en Guayaquil e inmersiones itinerantes enfocadas en técnica, biomecánica y práctica accesible.', 'tattva-shala' )
										: esc_html__( 'Escuela de práctica tradicional, clases guiadas e inmersiones itinerantes enfocadas en técnica, biomecánica y práctica accesible.', 'tattva-shala' );
									?>
								</dd>
							</div>
						</dl>
					</div>

					<div class="border-t border-b border-hairline py-6">
						<p lang="sa" class="font-devanagari text-lg text-[#1C2226]">
							योगश्चित्तवृत्तिनीरोधः
						</p>
						<p class="mt-2 font-editorial italic text-base text-[#526670]">
							Yogaś citta-vṛtti-nirodhaḥ
						</p>
						<p class="mt-2 text-xs leading-relaxed text-[#526670]">
							Yoga Sūtra I.2 — El yoga es el cese de las fluctuaciones de la mente. En nuestra práctica comienza por devolver quietud, orden y soporte al cuerpo.
						</p>
					</div>
				</aside>
			</div>
		</div>
	</section>

	<!-- Equipo de Instructores (solo si hay perfiles publicados en WP Admin → Tattva Shala → Instructores) -->
	<?php if ( ! empty( $instructors ) ) : ?>
		<section id="equipo-instructores" class="bg-[#F4F1EA] border-b border-hairline">
			<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-16 md:py-24">
				<div class="pb-8 border-b border-hairline">
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">Transmisión Directa</p>
					<h2 class="font-editorial font-normal text-3xl md:text-4xl text-[#1C2226]">
						<?php echo count( $instructors ) > 1 ? esc_html__( 'Instructores de Tattva Shala', 'tattva-shala' ) : esc_html__( 'Perfil del Instructor', 'tattva-shala' ); ?>
					</h2>
				</div>
				<div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
					<?php foreach ( $instructors as $inst ) : ?>
						<article class="bg-[#EBE6DC] border border-hairline p-7 flex flex-col justify-between">
							<div>
								<div class="flex gap-5 items-start">
									<?php if ( ! empty( $inst['photo_url'] ) ) : ?>
										<div class="w-20 h-20 shrink-0 overflow-hidden bg-[#1C2226] border border-hairline">
											<img src="<?php echo esc_url( $inst['photo_url'] ); ?>" alt="<?php echo esc_attr( $inst['name'] ); ?>" width="160" height="160" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="w-full h-full object-cover">
										</div>
									<?php endif; ?>
									<div>
										<?php if ( ! empty( $inst['role'] ) ) : ?>
											<p class="text-xs text-[#86552E] font-medium"><?php echo esc_html( $inst['role'] ); ?></p>
										<?php endif; ?>
										<h3 class="mt-1 font-editorial text-2xl text-[#1C2226]"><?php echo esc_html( $inst['name'] ); ?></h3>
									</div>
								</div>
								<?php if ( ! empty( $inst['bio'] ) ) : ?>
									<div class="mt-4 text-sm leading-[1.75] text-[#526670] space-y-2">
										<?php echo wp_kses_post( $inst['bio'] ); ?>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $inst['certs'] ) ) : ?>
									<ul class="mt-4 pt-3 border-t border-hairline space-y-1 text-xs text-[#526670]">
										<?php foreach ( $inst['certs'] as $cert_line ) : ?>
											<li>· <?php echo esc_html( $cert_line ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $inst['contact_url'] ) ) : ?>
								<div class="mt-5 pt-4 border-t border-hairline">
									<a href="<?php echo esc_url( $inst['contact_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-[#1C2226] hover:text-[#86552E]">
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

	<!-- 3. Exhibición de Credencial / Certificado Digital (AATM Yogshala 200h) -->
	<section id="credencial" class="bg-[#EBE6DC] border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="pb-10 border-b border-hairline flex flex-col md:flex-row md:items-end justify-between gap-4">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Archivo de Formación · Credencial Verificable</p>
					<h2 class="font-editorial font-normal text-[clamp(2rem,3.4vw,3rem)] leading-[1.08] text-[#1C2226]">
						Certificado de Formación de 200 Horas
					</h2>
				</div>
				<p class="text-xs text-[#526670] tabular-nums">
					<?php echo esc_html( $cert_cohort ); ?>
				</p>
			</div>

			<div class="mt-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">
				<div class="lg:col-span-7 bg-[#F4F1EA] border border-hairline p-5 md:p-8 flex flex-col justify-between">
					<?php if ( ! empty( $cert_img_url ) ) : ?>
						<figure class="flex-1 flex flex-col">
							<a
								href="<?php echo esc_url( $cert_doc_url ?: $cert_img_url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="block overflow-hidden bg-[#EBE6DC] border border-hairline aspect-[16/11]"
							>
								<img
									src="<?php echo esc_url( $cert_img_url ); ?>"
									alt="<?php esc_attr_e( 'Certificado de Formación de 200 Horas en AATM Yogshala, Rishikesh — David Layana', 'tattva-shala' ); ?>"
									width="1600"
									height="1100"
									loading="lazy"
									decoding="async"
									referrerpolicy="no-referrer"
									class="w-full h-full object-contain bg-[#F4F1EA]"
								>
							</a>
							<figcaption class="mt-3 text-xs font-editorial italic text-[#526670]">
								Documento digital servido en alta nitidez desde archivo externo. Haz clic sobre la imagen para ampliar el original.
							</figcaption>
						</figure>
					<?php else : ?>
						<div class="flex-1 border border-hairline bg-[#F4F1EA] p-8 md:p-12 flex flex-col justify-between min-h-[340px]">
							<div class="flex items-center justify-between text-[11px] tracking-[0.14em] text-[#526670] pb-5 border-b border-hairline">
								<span>AATM YOGSHALA · RISHIKESH</span>
								<span class="tabular-nums">RYS 200 · INDIA</span>
							</div>

							<div class="py-10 text-center">
								<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium">Certificado de Formación Docente</p>
								<h3 class="mt-3 font-editorial text-3xl md:text-4xl text-[#1C2226]">
									200-Hour Yoga Teacher Training
								</h3>
								<p class="mt-3 font-editorial italic text-xl text-[#526670]">
									Otorgado a David Layana
								</p>
								<p class="mt-5 text-xs text-[#526670] max-w-md mx-auto leading-relaxed">
									Swargashram, Rishikesh, Uttarakhand, India · Hatha Clásico, Ashtanga Vinyasa, Prāṇāyāma, Anatomía Funcional y Filosofía Clásica.
								</p>
							</div>

							<div class="pt-5 border-t border-hairline flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#526670]">
								<span>Estándar internacional Yoga Alliance (200 h)</span>
								<span>Rishikesh, India</span>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<div class="lg:col-span-5 bg-[#F4F1EA] border border-hairline p-7 md:p-10 flex flex-col justify-between">
					<div>
						<p class="text-xs tracking-[0.14em] text-[#86552E] font-medium mb-2">Ficha Técnica de Acreditación</p>
						<h3 class="font-editorial text-3xl text-[#1C2226]">AATM Yogshala · Rishikesh</h3>

						<dl class="mt-6 divide-y divide-hairline border-t border-b border-hairline text-sm">
							<div class="py-3.5 grid grid-cols-12 gap-2">
								<dt class="col-span-4 text-xs text-[#526670]">Institución</dt>
								<dd class="col-span-8 text-[#1C2226]">AATM Yogshala, Swargashram</dd>
							</div>
							<div class="py-3.5 grid grid-cols-12 gap-2">
								<dt class="col-span-4 text-xs text-[#526670]">Ubicación</dt>
								<dd class="col-span-8 text-[#1C2226]">Rishikesh, Uttarakhand, India</dd>
							</div>
							<div class="py-3.5 grid grid-cols-12 gap-2">
								<dt class="col-span-4 text-xs text-[#526670]">Carga Horaria</dt>
								<dd class="col-span-8 text-[#1C2226] tabular-nums">200 horas residenciales (RYS 200)</dd>
							</div>
							<div class="py-3.5 grid grid-cols-12 gap-2">
								<dt class="col-span-4 text-xs text-[#526670]">Currículo</dt>
								<dd class="col-span-8 text-[#1C2226]">Hatha clásico, Ashtanga Vinyasa, Prāṇāyāma, Bandhas, Anatomía Funcional, Filosofía y Metodología de Enseñanza</dd>
							</div>
							<div class="py-3.5 grid grid-cols-12 gap-2">
								<dt class="col-span-4 text-xs text-[#526670]">Complemento</dt>
								<dd class="col-span-8 text-[#1C2226]">Vipassana (10 días) · Dhamma Birāṭa, Itahari, Nepal</dd>
							</div>
						</dl>
					</div>

					<?php if ( ! empty( $cert_doc_url ) ) : ?>
						<div class="mt-8">
							<a
								href="<?php echo esc_url( $cert_doc_url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#86552E] transition-colors whitespace-nowrap"
							>
								<?php esc_html_e( 'Abrir certificado original ↗', 'tattva-shala' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. Crónica Visual de Campo -->
	<section id="cronica-campo" class="bg-[#F4F1EA] border-b border-hairline">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-28">
			<div class="pb-12 border-b border-hairline flex flex-col md:flex-row md:items-end justify-between gap-6">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Crónica Visual de Campo · Registro Documental</p>
					<h2 class="font-editorial font-normal text-[clamp(2rem,3.4vw,3rem)] leading-[1.08] text-[#1C2226]">
						Tres momentos en la India
					</h2>
				</div>
				<p class="text-sm text-[#526670] max-w-md">
					Fotografías de alta resolución y registros en video servidos desde archivo externo con carga diferida para conservar nitidez y velocidad.
				</p>
			</div>

			<div class="mt-12 grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-10">
				<figure class="lg:col-span-12 bg-[#EBE6DC] border border-hairline p-4 md:p-6">
					<?php
					tattva_render_external_field_media(
						$field_1_url,
						'Día de graduación en AATM Yogshala, Rishikesh, India',
						$img_base . 'sede-guayaquil.jpg',
						'aspect-[16/9]'
					);
					?>
					<figcaption class="mt-4 pt-3 border-t border-hairline">
						<p class="text-xs text-[#86552E] font-medium tabular-nums">01 · Rishikesh, Uttarakhand · AATM Yogshala</p>
						<h3 class="mt-1 font-editorial text-2xl text-[#1C2226]">El día de la graduación</h3>
						<p class="mt-1 text-xs font-editorial italic text-[#526670]"><?php echo esc_html( $field_1_caption ); ?></p>
					</figcaption>
				</figure>

				<figure class="lg:col-span-6 bg-[#EBE6DC] border border-hairline p-4 md:p-6 flex flex-col justify-between">
					<div>
						<?php
						tattva_render_external_field_media(
							$field_2_url,
							'Celebración tradicional del festival Holi en la India',
							$img_base . 'cronicas-india.jpg',
							'aspect-[4/3]'
						);
						?>
					</div>
					<figcaption class="mt-4 pt-3 border-t border-hairline">
						<p class="text-xs text-[#86552E] font-medium tabular-nums">02 · Norte de la India · Vida Pública</p>
						<h3 class="mt-1 font-editorial text-2xl text-[#1C2226]">Celebración tradicional de Holi</h3>
						<p class="mt-1 text-xs font-editorial italic text-[#526670]"><?php echo esc_html( $field_2_caption ); ?></p>
					</figcaption>
				</figure>

				<figure class="lg:col-span-6 bg-[#EBE6DC] border border-hairline p-4 md:p-6 flex flex-col justify-between">
					<div>
						<?php
						tattva_render_external_field_media(
							$field_3_url,
							'Práctica de yoga y paisaje entre las rocas de Hampi, Karnataka',
							$img_base . 'valle-sagrado.jpg',
							'aspect-[4/3]'
						);
						?>
					</div>
					<figcaption class="mt-4 pt-3 border-t border-hairline">
						<p class="text-xs text-[#86552E] font-medium tabular-nums">03 · Hampi, Karnataka · Práctica Abierta</p>
						<h3 class="mt-1 font-editorial text-2xl text-[#1C2226]">Entre las rocas de Hampi</h3>
						<p class="mt-1 text-xs font-editorial italic text-[#526670]"><?php echo esc_html( $field_3_caption ); ?></p>
					</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<!-- 5. Cierre Editorial -->
	<section class="bg-[#EBE6DC]">
		<div class="max-w-[1280px] mx-auto px-6 md:px-10 py-20 md:py-24 flex flex-col lg:flex-row lg:items-end justify-between gap-8">
			<div class="max-w-2xl">
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">
					<?php echo $sede_enabled ? 'Tattva Shala · Guayaquil &amp; En Ruta' : 'Tattva Shala · Práctica &amp; En Ruta'; ?>
				</p>
				<h2 class="font-editorial font-normal text-3xl md:text-4xl text-[#1C2226] leading-tight">
					Una práctica sin artificios, abierta a personas con vidas y cuerpos reales.
				</h2>
				<p class="mt-4 text-[15px] leading-[1.75] text-[#526670]">
					Si deseas iniciar o profundizar tu práctica en Ashtanga, Hatha, Ghosh Yoga (secuencia 26+2), Pranayama o Vipassana con rigor técnico y acompañamiento directo, conversemos.
				</p>
			</div>

			<div class="flex flex-wrap items-center gap-4 shrink-0">
				<a
					href="<?php echo esc_url( home_url( '/#disciplinas' ) ); ?>"
					class="inline-flex items-center justify-center px-6 py-3.5 border border-[#1C2226] text-[#1C2226] text-[13px] font-medium hover:bg-[#F4F1EA] transition-colors whitespace-nowrap"
				>
					<?php esc_html_e( 'Ver Disciplinas', 'tattva-shala' ); ?>
				</a>
				<?php if ( ! empty( $whatsapp_contact ) ) : ?>
					<a
						href="<?php echo esc_url( $whatsapp_contact ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						class="inline-flex items-center justify-center px-6 py-3.5 bg-[#1C2226] text-[#F4F1EA] text-[13px] font-medium hover:bg-[#86552E] transition-colors whitespace-nowrap"
					>
						<?php esc_html_e( 'Escribir por WhatsApp', 'tattva-shala' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();