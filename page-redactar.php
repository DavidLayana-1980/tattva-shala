<?php
/**
 * Template Name: Estudio de Redacción Privado (Substack)
 * Interfaz minimalista restringida exclusivamente al administrador autenticado
 * para publicar ensayos con fotos HD externas (Google Drive directo), campos SEO
 * opcionales, vista previa editorial fiel (980px) y libros al estante (libro_fuente).
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$is_admin      = is_user_logged_in() && current_user_can( 'manage_options' );
$active_tab    = isset( $_GET['tab'] ) && 'libro' === sanitize_key( wp_unslash( $_GET['tab'] ) ) ? 'libro' : 'ensayo';
$studio_notice = isset( $_GET['studio_notice'] ) ? sanitize_key( wp_unslash( $_GET['studio_notice'] ) ) : '';
$created_id    = isset( $_GET['created_id'] ) ? absint( $_GET['created_id'] ) : 0;
$studio_url    = get_permalink();
$author_public = function_exists( 'tattva_get_public_author_name' ) ? tattva_get_public_author_name() : 'David Layana';
?>

<main id="primary" class="bg-[#F4F1EA] min-h-screen pt-28 md:pt-36 pb-24">
	<div class="max-w-[980px] mx-auto px-6 md:px-10">
		<?php if ( ! is_user_logged_in() ) : ?>
			<section class="max-w-md mx-auto bg-[#EBE6DC] border border-hairline p-8 md:p-10">
				<p class="text-xs tracking-[0.14em] text-[#526670] mb-3">Acceso Privado · Tattva Shala</p>
				<h1 class="font-editorial text-3xl text-[#1C2226] leading-tight">Estudio de Redacción</h1>
				<p class="mt-3 text-sm text-[#526670] leading-relaxed">
					Inicia sesión con tu cuenta de administrador de WordPress para redactar ensayos o añadir libros al estante.
				</p>

				<div class="mt-7 tattva-login-form">
					<?php
					wp_login_form(
						array(
							'redirect'       => esc_url_raw( $studio_url ),
							'label_username' => __( 'Usuario o correo', 'tattva-shala' ),
							'label_password' => __( 'Contraseña', 'tattva-shala' ),
							'label_remember' => __( 'Mantener sesión iniciada', 'tattva-shala' ),
							'label_log_in'   => __( 'Entrar al Estudio', 'tattva-shala' ),
						)
					);
					?>
				</div>
			</section>

		<?php elseif ( ! $is_admin ) : ?>
			<section class="max-w-lg mx-auto bg-[#EBE6DC] border border-hairline p-8">
				<h1 class="font-editorial text-2xl text-[#1C2226]"><?php esc_html_e( 'Acceso restringido', 'tattva-shala' ); ?></h1>
				<p class="mt-3 text-sm text-[#526670]">
					<?php esc_html_e( 'Esta interfaz de publicación está reservada exclusivamente al administrador de Tattva Shala.', 'tattva-shala' ); ?>
				</p>
			</section>

		<?php else : ?>
			<header class="pb-8 border-b border-hairline flex flex-col sm:flex-row sm:items-end justify-between gap-6">
				<div>
					<p class="text-xs tracking-[0.14em] text-[#526670] mb-2">
						Estudio Privado · Sesión de <?php echo esc_html( $author_public ); ?>
					</p>
					<h1 class="font-editorial font-normal text-4xl md:text-5xl text-[#1C2226] leading-none">
						Mesa de Redacción
					</h1>
				</div>

				<div class="flex items-center gap-4 text-xs">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tattva-shala-panel' ) ); ?>" class="text-[#526670] hover:text-[#1C2226] transition-colors whitespace-nowrap">
						Panel Tattva Shala ↗
					</a>
					<span aria-hidden="true" class="text-[#1C2226]/25">·</span>
					<a href="<?php echo esc_url( home_url( '/#bitacora' ) ); ?>" class="text-[#526670] hover:text-[#1C2226] transition-colors whitespace-nowrap">
						Ver Bitácora ↗
					</a>
					<span aria-hidden="true" class="text-[#1C2226]/25">·</span>
					<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="text-[#526670] hover:text-[#86552E] transition-colors whitespace-nowrap">
						Cerrar sesión
					</a>
				</div>
			</header>

			<?php if ( 'article_published' === $studio_notice ) : ?>
				<div class="mt-8 p-5 bg-[#EBE6DC] border border-[#B8865B] flex flex-wrap items-center justify-between gap-4 text-sm text-[#1C2226]">
					<span>Ensayo publicado correctamente en la Bitácora.</span>
					<?php if ( $created_id ) : ?>
						<a href="<?php echo esc_url( get_permalink( $created_id ) ); ?>" class="font-medium text-[#86552E] hover:underline whitespace-nowrap">
							Ver entrada en vivo →
						</a>
					<?php endif; ?>
				</div>
			<?php elseif ( 'draft_saved' === $studio_notice ) : ?>
				<div class="mt-8 p-5 bg-[#EBE6DC] border border-hairline text-sm text-[#1C2226]">
					Borrador guardado correctamente en WordPress.
				</div>
			<?php elseif ( 'book_published' === $studio_notice ) : ?>
				<div class="mt-8 p-5 bg-[#EBE6DC] border border-[#B8865B] flex flex-wrap items-center justify-between gap-4 text-sm text-[#1C2226]">
					<span>Libro añadido al estante dinámico de la Biblioteca Shala.</span>
					<a href="<?php echo esc_url( home_url( '/#biblioteca' ) ); ?>" class="font-medium text-[#86552E] hover:underline whitespace-nowrap">
						Ver en Biblioteca →
					</a>
				</div>
			<?php elseif ( 'missing_fields' === $studio_notice ) : ?>
				<div class="mt-8 p-5 bg-[#EBE6DC] border border-[#1C2226] text-sm text-[#1C2226]">
					Completa el título y el contenido antes de publicar.
				</div>
			<?php endif; ?>

			<nav class="mt-8 flex items-center gap-2 border-b border-hairline pb-4" aria-label="<?php esc_attr_e( 'Modo de publicación', 'tattva-shala' ); ?>">
				<a
					href="<?php echo esc_url( add_query_arg( 'tab', 'ensayo', $studio_url ) ); ?>"
					class="px-5 py-2.5 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'ensayo' === $active_tab ? 'bg-[#1C2226] text-[#F4F1EA]' : 'bg-[#EBE6DC] text-[#526670] hover:text-[#1C2226]'; ?>"
				>
					Nuevo Ensayo (Bitácora)
				</a>
				<a
					href="<?php echo esc_url( add_query_arg( 'tab', 'libro', $studio_url ) ); ?>"
					class="px-5 py-2.5 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'libro' === $active_tab ? 'bg-[#1C2226] text-[#F4F1EA]' : 'bg-[#EBE6DC] text-[#526670] hover:text-[#1C2226]'; ?>"
				>
					Añadir Libro al Estante (PDF)
				</a>
			</nav>

			<?php if ( 'ensayo' === $active_tab ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="mt-10 space-y-8" id="tattva-studio-form">
					<input type="hidden" name="action" value="tattva_publish_article">
					<?php wp_nonce_field( 'tattva_studio_publish_article', 'tattva_studio_nonce' ); ?>

					<div class="space-y-4">
						<div>
							<label for="article_title" class="sr-only"><?php esc_html_e( 'Título del ensayo o crónica', 'tattva-shala' ); ?></label>
							<input
								id="article_title"
								type="text"
								name="article_title"
								required
								placeholder="Título del ensayo o crónica..."
								class="w-full bg-transparent border-0 border-b border-hairline pb-3 font-editorial text-3xl md:text-5xl text-[#1C2226] placeholder:text-[#526670]/60 focus:outline-none focus:border-[#86552E]"
							>
						</div>

						<div>
							<label for="article_subtitle" class="sr-only"><?php esc_html_e( 'Subtítulo o bajada editorial', 'tattva-shala' ); ?></label>
							<input
								id="article_subtitle"
								type="text"
								name="article_subtitle"
								placeholder="Subtítulo o bajada editorial (opcional)..."
								class="w-full bg-transparent border-0 border-b border-hairline pb-3 font-editorial italic text-xl text-[#526670] placeholder:text-[#526670]/55 focus:outline-none focus:border-[#86552E]"
							>
						</div>
					</div>

					<div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-[#EBE6DC] border border-hairline p-6">
						<div>
							<label for="article_category" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								Sección de la Bitácora
							</label>
							<select
								id="article_category"
								name="article_category"
								class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"
							>
								<option value="practica-y-tecnica">Práctica &amp; Técnica</option>
								<option value="en-ruta-y-viajes">En Ruta &amp; Crónicas de Viaje</option>
							</select>
						</div>

						<div>
							<label for="article_location" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								Ubicación / Crónica (opcional)
							</label>
							<input
								type="text"
								id="article_location"
								name="article_location"
								placeholder="Guayaquil, Ecuador / Rishikesh, India"
								class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"
							>
						</div>

						<div class="md:col-span-2">
							<label for="article_tags" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								Etiquetas temáticas (opcional, separadas por coma)
							</label>
							<input
								type="text"
								id="article_tags"
								name="article_tags"
								placeholder="India, Rishikesh, pranayama, diario de viaje"
								class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"
							>
						</div>

						<div class="md:col-span-2">
							<label for="article_cover_url" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								Fotografía Portada HD (pega el enlace de Google Drive o CDN directo)
							</label>
							<input
								type="url"
								id="article_cover_url"
								name="article_cover_url"
								placeholder="https://drive.google.com/file/d/.../view?usp=sharing"
								class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"
							>
							<div id="studio-cover-check" class="hidden mt-3 p-3 bg-[#F4F1EA] border border-hairline">
								<div class="flex flex-col sm:flex-row sm:items-center gap-4">
									<img id="studio-cover-thumb" src="" alt="" referrerpolicy="no-referrer" class="max-h-36 max-w-[200px] w-auto h-auto object-contain bg-[#EBE6DC] p-1">
									<div class="text-xs text-[#526670] space-y-1">
										<p id="studio-cover-status" class="font-medium text-[#1C2226]"></p>
										<p>Las fotos verticales se muestran enteras sin recortes.</p>
									</div>
								</div>
							</div>
						</div>

						<div>
							<label for="article_cover_caption" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								Pie de fotografía (opcional)
							</label>
							<input
								type="text"
								id="article_cover_caption"
								name="article_cover_caption"
								placeholder="Fig. 1 — Amanecer en la ruta."
								class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"
							>
						</div>

						<div>
							<label for="article_cover_alt" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								Texto alternativo alt (opcional · automático si se deja vacío)
							</label>
							<input
								type="text"
								id="article_cover_alt"
								name="article_cover_alt"
								placeholder="Descripción breve de la imagen para SEO"
								class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"
							>
						</div>

						<details class="md:col-span-2 pt-3 border-t border-hairline">
							<summary class="cursor-pointer text-xs font-medium tracking-[0.06em] text-[#1C2226]">
								SEO y metadatos para buscadores (opcional · se completa automáticamente)
							</summary>
							<div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
								<div>
									<label for="article_seo_title" class="block text-xs text-[#526670] mb-1.5">Título SEO opcional</label>
									<input type="text" id="article_seo_title" name="article_seo_title" maxlength="120" placeholder="Si lo dejas vacío usa el título del artículo" class="w-full bg-[#F4F1EA] border border-hairline px-3.5 py-2 text-sm text-[#1C2226]">
								</div>
								<div>
									<label for="article_seo_keywords" class="block text-xs text-[#526670] mb-1.5">Palabras clave (separadas por coma)</label>
									<input type="text" id="article_seo_keywords" name="article_seo_keywords" placeholder="crónica de viaje, yoga tradicional, pranayama" class="w-full bg-[#F4F1EA] border border-hairline px-3.5 py-2 text-sm text-[#1C2226]">
								</div>
								<div class="md:col-span-2">
									<div class="flex items-center justify-between mb-1.5">
										<label for="article_seo_description" class="text-xs text-[#526670]">Meta descripción SEO</label>
										<span id="studio-seo-desc-count" class="text-[11px] text-[#526670] tabular-nums">0 / 155</span>
									</div>
									<textarea id="article_seo_description" name="article_seo_description" rows="2" maxlength="220" placeholder="Resumen breve que aparece en Google y al compartir el enlace..." class="w-full bg-[#F4F1EA] border border-hairline px-3.5 py-2 text-sm text-[#1C2226]"></textarea>
								</div>
							</div>
						</details>
					</div>

					<!-- Editor con alternador Escribir / Vista previa fiel -->
					<div>
						<div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-hairline">
							<div class="flex flex-wrap items-center gap-2 text-xs">
								<button type="button" data-studio-mode="write" aria-pressed="true" class="px-3.5 py-1.5 bg-[#1C2226] text-[#F4F1EA] cursor-pointer">
									Escribir
								</button>
								<button type="button" data-studio-mode="preview" aria-pressed="false" class="px-3.5 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
									Vista previa fiel
								</button>
								<span aria-hidden="true" class="text-[#1C2226]/20 px-1">|</span>
								<button type="button" data-md-insert="## Subtítulo de sección" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
									+ Subtítulo
								</button>
								<button type="button" data-md-insert="> «Cita destacada editorial.»" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
									+ Cita
								</button>
								<button type="button" data-md-insert="https://drive.google.com/file/d/ID-AQUI/view?usp=sharing | Pie de fotografía opcional" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
									+ Foto Drive
								</button>
								<button type="button" data-md-insert="---" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
									+ Separador
								</button>
								<button type="button" data-md-insert="https://vimeo.com/ID-DEL-VIDEO" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
									+ Video
								</button>
							</div>
							<span id="tattva-word-counter" class="text-xs text-[#526670] tabular-nums">0 palabras · 1 min</span>
						</div>

						<div id="studio-write-pane">
							<label for="article_body" class="sr-only"><?php esc_html_e( 'Cuerpo del ensayo', 'tattva-shala' ); ?></label>
							<textarea
								id="article_body"
								name="article_body"
								rows="16"
								required
								placeholder="Escribe aquí con total calma... Separa párrafos con una línea en blanco. Puedes pegar cualquier enlace compartido de Google Drive directamente en una línea (o añadir ' | Pie de foto' al final), usar **negrita**, *cursiva*, ## subtítulos, > citas y --- para separadores de escena."
								class="mt-4 w-full bg-transparent border border-hairline p-6 text-base leading-[1.85] text-[#1C2226] placeholder:text-[#526670]/55 focus:outline-none focus:border-[#86552E] resize-y"
							></textarea>
						</div>

						<div id="studio-preview-pane" class="hidden mt-6 bg-[#F4F1EA] border border-hairline p-6 md:p-10">
							<div id="studio-preview-output"></div>
						</div>
					</div>

					<div class="pt-4 border-t border-hairline flex flex-wrap items-center justify-between gap-4">
						<p class="text-xs text-[#526670]">
							Pega enlaces de Google Drive directamente en el texto o portada; se convierten a HD con respaldo automático y sin recortar fotos verticales.
						</p>
						<div class="flex items-center gap-3">
							<button
								type="submit"
								name="publish_mode"
								value="draft"
								class="px-5 py-3 border border-[#1C2226] text-[#1C2226] text-xs font-medium hover:bg-[#EBE6DC] transition-colors cursor-pointer whitespace-nowrap"
							>
								Guardar borrador
							</button>
							<button
								type="submit"
								name="publish_mode"
								value="publish"
								class="px-6 py-3 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#86552E] transition-colors cursor-pointer whitespace-nowrap"
							>
								Publicar en la Bitácora
							</button>
						</div>
					</div>
				</form>

			<?php else : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="mt-10 bg-[#EBE6DC] border border-hairline p-7 md:p-10 space-y-6">
					<input type="hidden" name="action" value="tattva_publish_book">
					<?php wp_nonce_field( 'tattva_studio_publish_book', 'tattva_book_studio_nonce' ); ?>

					<div class="grid grid-cols-1 md:grid-cols-12 gap-6">
						<div class="md:col-span-4">
							<label for="book_shelf" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">Estante</label>
							<select id="book_shelf" name="book_shelf" class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
								<option value="clasicos">Estante I · Fuentes Clásicas</option>
								<option value="obra-propia">Estante II · Obra Propia</option>
							</select>
						</div>

						<div class="md:col-span-3">
							<label for="book_code" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">Código</label>
							<input type="text" id="book_code" name="book_code" required placeholder="FC · 01" class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
						</div>

						<div class="md:col-span-5">
							<label for="book_status" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">Edición / Estado (opcional)</label>
							<input type="text" id="book_status" name="book_status" placeholder="Edición de estudio · PDF" class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
						</div>

						<div class="md:col-span-6">
							<label for="book_title" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">Título del Libro</label>
							<input type="text" id="book_title" name="book_title" required placeholder="Yoga Sūtras de Patañjali" class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
						</div>

						<div class="md:col-span-6">
							<label for="book_author" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">Autor / Subtítulo</label>
							<input type="text" id="book_author" name="book_author" required placeholder="Patañjali · Comentario de Vyāsa" class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
						</div>

						<div class="md:col-span-12">
							<label for="book_pdf_url" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								URL externa del PDF (Google Drive público, GitHub + jsDelivr o Internet Archive)
							</label>
							<input type="url" id="book_pdf_url" name="book_pdf_url" placeholder="https://drive.google.com/file/d/.../view" class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
						</div>

						<div class="md:col-span-12">
							<label for="book_cover_url" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
								URL externa de la Portada del Libro (Google Drive público, GitHub + jsDelivr o CDN — opcional)
							</label>
							<input type="url" id="book_cover_url" name="book_cover_url" placeholder="https://drive.google.com/file/d/.../view o https://cdn.jsdelivr.net/gh/.../portada.jpg" class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
						</div>

						<div class="md:col-span-12">
							<label for="book_excerpt" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">Nota breve de estudio (opcional)</label>
							<textarea id="book_excerpt" name="book_excerpt" rows="3" placeholder="Breve descripción o referencia de estudio para la tarjeta..." class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"></textarea>
						</div>
					</div>

					<div class="pt-4 border-t border-hairline flex justify-end">
						<button type="submit" class="px-6 py-3 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#86552E] transition-colors cursor-pointer">
							Añadir libro a la Biblioteca Shala
						</button>
					</div>
				</form>
			<?php endif; ?>

			<script>
				(function () {
					const textarea = document.getElementById('article_body');
					const counter = document.getElementById('tattva-word-counter');
					if (!textarea) return;

					const titleInput = document.getElementById('article_title');
					const subtitleInput = document.getElementById('article_subtitle');
					const catSelect = document.getElementById('article_category');
					const locInput = document.getElementById('article_location');
					const coverInput = document.getElementById('article_cover_url');
					const coverCaptionInput = document.getElementById('article_cover_caption');
					const seoDescInput = document.getElementById('article_seo_description');
					const seoDescCount = document.getElementById('studio-seo-desc-count');
					const coverCheckBox = document.getElementById('studio-cover-check');
					const coverThumb = document.getElementById('studio-cover-thumb');
					const coverStatus = document.getElementById('studio-cover-status');
					const writePane = document.getElementById('studio-write-pane');
					const previewPane = document.getElementById('studio-preview-pane');
					const previewOutput = document.getElementById('studio-preview-output');
					const modeBtns = document.querySelectorAll('[data-studio-mode]');

					function escapeHtml(str) {
						return String(str || '')
							.replace(/&/g, '&amp;')
							.replace(/</g, '&lt;')
							.replace(/>/g, '&gt;')
							.replace(/"/g, '&quot;')
							.replace(/'/g, '&#39;');
					}

					function extractDriveId(url) {
						const raw = String(url || '').trim();
						let m = raw.match(/lh3\.googleusercontent\.com\/d\/([a-zA-Z0-9_-]{10,})/i);
						if (m) return m[1];
						m = raw.match(/\/(?:u\/\d+\/)?file\/d\/([a-zA-Z0-9_-]{10,})/i);
						if (m) return m[1];
						m = raw.match(/[?&]id=([a-zA-Z0-9_-]{10,})/i);
						if (m) return m[1];
						return '';
					}

					function isDriveUrl(url) {
						return /^https?:\/\/(?:drive\.google\.com|drive\.usercontent\.google\.com|docs\.google\.com\/uc|lh3\.googleusercontent\.com\/d\/)/i.test(String(url || '').trim());
					}

					function normalizeImageUrl(url) {
						const raw = String(url || '').trim();
						if (!/^https?:\/\//i.test(raw)) return { primary: '', fallback: '' };
						if (isDriveUrl(raw)) {
							const id = extractDriveId(raw);
							if (id) {
								return {
									primary: 'https://lh3.googleusercontent.com/d/' + encodeURIComponent(id) + '=w2400',
									fallback: 'https://drive.google.com/thumbnail?id=' + encodeURIComponent(id) + '&sz=w2000',
								};
							}
						}
						const gh = raw.match(/^https:\/\/github\.com\/([^/]+)\/([^/]+)\/blob\/([^/]+)\/(.+)$/);
						if (gh) {
							return { primary: 'https://cdn.jsdelivr.net/gh/' + gh[1] + '/' + gh[2] + '@' + gh[3] + '/' + gh[4], fallback: '' };
						}
						return { primary: raw, fallback: '' };
					}

					function isImageCandidate(url) {
						if (!/^https?:\/\//i.test(url) || /\.pdf(\?.*)?$/i.test(url)) return false;
						return /\.(jpe?g|png|webp|avif|gif)(\?.*)?$/i.test(url) || isDriveUrl(url) || url.indexOf('cdn.jsdelivr.net') !== -1;
					}

					function updateCount() {
						const text = textarea.value.trim();
						const words = text ? text.split(/\s+/).filter(Boolean).length : 0;
						const mins = Math.max(1, Math.ceil(words / 200));
						if (counter) counter.textContent = words + ' palabras · ' + mins + ' min';
						return mins;
					}

					textarea.addEventListener('input', updateCount);
					updateCount();

					if (seoDescInput && seoDescCount) {
						const syncSeoCount = function () {
							seoDescCount.textContent = seoDescInput.value.length + ' / 155';
						};
						seoDescInput.addEventListener('input', syncSeoCount);
						syncSeoCount();
					}

					// Verificación en tiempo real de portada Drive.
					if (coverInput && coverCheckBox && coverThumb && coverStatus) {
						let coverTimer = null;
						const checkCover = function () {
							const val = coverInput.value.trim();
							if (!val) {
								coverCheckBox.classList.add('hidden');
								return;
							}
							const urls = normalizeImageUrl(val);
							if (!urls.primary) {
								coverCheckBox.classList.remove('hidden');
								coverThumb.classList.add('hidden');
								coverStatus.textContent = 'Enlace no válido. Usa una URL completa https://...';
								return;
							}
							coverCheckBox.classList.remove('hidden');
							coverThumb.classList.remove('hidden');
							coverStatus.textContent = 'Comprobando fotografía...';
							coverThumb.dataset.triedFallback = '0';
							coverThumb.onload = function () {
								const orient = coverThumb.naturalHeight > coverThumb.naturalWidth ? 'Vertical (sin recorte)' : 'Horizontal';
								coverStatus.textContent = 'Lista · ' + orient + ' (' + coverThumb.naturalWidth + ' × ' + coverThumb.naturalHeight + ' px)';
							};
							coverThumb.onerror = function () {
								if (urls.fallback && coverThumb.dataset.triedFallback !== '1') {
									coverThumb.dataset.triedFallback = '1';
									coverThumb.src = urls.fallback;
									return;
								}
								coverThumb.classList.add('hidden');
								coverStatus.textContent = 'No se pudo cargar la imagen. Si es de Google Drive, compártela como «Cualquier persona con el enlace».';
							};
							coverThumb.src = urls.primary;
						};
						coverInput.addEventListener('input', function () {
							window.clearTimeout(coverTimer);
							coverTimer = window.setTimeout(checkCover, 350);
						});
					}

					function renderFigureHtml(url, caption) {
						const urls = normalizeImageUrl(url);
						if (!urls.primary) return '';
						const fbAttr = urls.fallback ? ' data-tattva-drive-fallback="' + escapeHtml(urls.fallback) + '"' : '';
						let html = '<figure class="tattva-editorial-figure"><div class="tattva-editorial-media-frame">';
						html += '<img src="' + escapeHtml(urls.primary) + '" alt="' + escapeHtml(caption || titleInput.value || 'Fotografía editorial') + '" referrerpolicy="no-referrer" data-tattva-editorial-img="1"' + fbAttr + '>';
						html += '</div>';
						if (caption) html += '<figcaption>' + escapeHtml(caption) + '</figcaption>';
						html += '</figure>';
						return html;
					}

					function renderPreview() {
						const mins = updateCount();
						const title = titleInput.value.trim() || 'Título del ensayo o crónica';
						const subtitle = subtitleInput.value.trim();
						const catText = catSelect.options[catSelect.selectedIndex] ? catSelect.options[catSelect.selectedIndex].text : 'Bitácora';
						const loc = locInput.value.trim();
						const coverRaw = coverInput.value.trim();
						const coverCap = coverCaptionInput.value.trim();

						let html = '<header class="text-center">';
						html += '<p class="text-xs text-[#526670]"><span class="text-[#86552E] font-medium">' + escapeHtml(catText) + '</span>';
						if (loc) html += ' · ' + escapeHtml(loc);
						html += ' · ' + mins + ' min de lectura</p>';
						html += '<h1 class="mt-4 font-editorial font-normal text-[clamp(2rem,4vw,3.4rem)] leading-[1.08] text-[#1C2226]">' + escapeHtml(title) + '</h1>';
						if (subtitle) {
							html += '<p class="mt-4 font-editorial italic text-xl md:text-2xl leading-[1.48] text-[#526670] max-w-2xl mx-auto">' + escapeHtml(subtitle) + '</p>';
						}
						html += '<p class="mt-6 pt-4 border-t border-hairline text-xs text-[#526670]">Por <?php echo esc_js( $author_public ); ?> · Tattva Shala</p>';
						html += '</header>';

						if (coverRaw) {
							const cov = normalizeImageUrl(coverRaw);
							if (cov.primary) {
								const fbAttr = cov.fallback ? ' data-tattva-drive-fallback="' + escapeHtml(cov.fallback) + '"' : '';
								html += '<figure class="tattva-single-cover mt-10"><div class="tattva-cover-frame bg-[#EBE6DC] overflow-hidden flex items-center justify-center">';
								html += '<img src="' + escapeHtml(cov.primary) + '" alt="' + escapeHtml(coverCap || title) + '" referrerpolicy="no-referrer" data-tattva-editorial-img="1" data-tattva-cover-img="1"' + fbAttr + ' class="tattva-cover-img">';
								html += '</div>';
								if (coverCap) html += '<figcaption class="mt-3 text-xs md:text-sm font-editorial italic text-[#526670]">' + escapeHtml(coverCap) + '</figcaption>';
								html += '</figure>';
							}
						}

						const blocks = textarea.value.replace(/\r\n|\r/g, '\n').trim().split(/\n{2,}/);
						html += '<div class="mt-12 tattva-prose">';
						blocks.forEach(function (block) {
							const b = block.trim();
							if (!b) return;
							if (/^(-{3,}|\*{3,})$/.test(b)) {
								html += '<hr>';
								return;
							}
							const mdImg = b.match(/^!\[(.*?)\]\((https?:\/\/[^\s)]+)\)$/);
							if (mdImg) {
								const cap = mdImg[1].split('|')[0].trim();
								html += renderFigureHtml(mdImg[2], cap);
								return;
							}
							const rawLine = b.match(/^(https?:\/\/[^\s]+)(?:\s*\|\s*(.+))?$/i);
							if (rawLine && isImageCandidate(rawLine[1])) {
								html += renderFigureHtml(rawLine[1], rawLine[2] ? rawLine[2].trim() : '');
								return;
							}
							const h3 = b.match(/^###\s+(.+)$/);
							if (h3) {
								html += '<h3>' + escapeHtml(h3[1].trim()) + '</h3>';
								return;
							}
							const h2 = b.match(/^#{1,2}\s+(.+)$/);
							if (h2) {
								html += '<h2>' + escapeHtml(h2[1].trim()) + '</h2>';
								return;
							}
							if (b.startsWith('>')) {
								const q = b.replace(/^>\s?/gm, '').trim();
								html += '<blockquote><p>' + escapeHtml(q).replace(/\n/g, '<br>') + '</p></blockquote>';
								return;
							}
							let p = escapeHtml(b)
								.replace(/\*\*(.+?)\*\*/gs, '<strong>$1</strong>')
								.replace(/\*(.+?)\*/gs, '<em>$1</em>')
								.replace(/\n/g, '<br>');
							html += '<p>' + p + '</p>';
						});
						html += '</div>';

						previewOutput.innerHTML = html;
						if (typeof window.tattvaBindEditorialImages === 'function') {
							window.tattvaBindEditorialImages(previewOutput);
						}
					}

					modeBtns.forEach(function (btn) {
						btn.addEventListener('click', function () {
							const mode = btn.getAttribute('data-studio-mode');
							const isPreview = mode === 'preview';
							modeBtns.forEach(function (b) {
								const active = b === btn;
								b.setAttribute('aria-pressed', String(active));
								b.classList.toggle('bg-[#1C2226]', active);
								b.classList.toggle('text-[#F4F1EA]', active);
								b.classList.toggle('bg-[#EBE6DC]', !active);
								b.classList.toggle('border', !active);
								b.classList.toggle('border-hairline', !active);
								b.classList.toggle('text-[#1C2226]', !active);
							});
							if (isPreview) {
								renderPreview();
								writePane.classList.add('hidden');
								previewPane.classList.remove('hidden');
							} else {
								previewPane.classList.add('hidden');
								writePane.classList.remove('hidden');
							}
						});
					});

					document.querySelectorAll('[data-md-insert]').forEach(function (btn) {
						btn.addEventListener('click', function () {
							const snippet = btn.getAttribute('data-md-insert');
							const start = textarea.selectionStart;
							const end = textarea.selectionEnd;
							const before = textarea.value.substring(0, start);
							const after = textarea.value.substring(end);
							const prefix = before.length && !before.endsWith('\n\n') ? '\n\n' : '';
							textarea.value = before + prefix + snippet + '\n\n' + after;
							textarea.focus();
							updateCount();
						});
					});
				})();
			</script>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();