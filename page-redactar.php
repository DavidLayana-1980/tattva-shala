<?php

/**
 * Template Name: Estudio de Redacción Privado (Substack)
 * Interfaz minimalista restringida exclusivamente al administrador autenticado
 * para publicar ensayos con fotos HD externas y añadir libros al estante (libro_fuente)
 * sin abrir Gutenberg ni tocar código.
 *
 * @package Tattva_Shala
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$is_admin      = is_user_logged_in() && current_user_can('manage_options');
$active_tab    = isset($_GET['tab']) && 'libro' === sanitize_key(wp_unslash($_GET['tab'])) ? 'libro' : 'ensayo';
$studio_notice = isset($_GET['studio_notice']) ? sanitize_key(wp_unslash($_GET['studio_notice'])) : '';
$created_id    = isset($_GET['created_id']) ? absint($_GET['created_id']) : 0;
$studio_url    = get_permalink();
?>

<main id="primary" class="bg-[#F4F1EA] min-h-screen pt-28 md:pt-36 pb-24">
    <div class="max-w-[960px] mx-auto px-6 md:px-10">
        <?php if (! is_user_logged_in()) : ?>
            <!-- Acceso privado con las credenciales nativas de WordPress -->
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
                            'redirect'       => esc_url_raw($studio_url),
                            'label_username' => __('Usuario o correo', 'tattva-shala'),
                            'label_password' => __('Contraseña', 'tattva-shala'),
                            'label_remember' => __('Mantener sesión iniciada', 'tattva-shala'),
                            'label_log_in'   => __('Entrar al Estudio', 'tattva-shala'),
                        )
                    );
                    ?>
                </div>
            </section>

        <?php elseif (! $is_admin) : ?>
            <section class="max-w-lg mx-auto bg-[#EBE6DC] border border-hairline p-8">
                <h1 class="font-editorial text-2xl text-[#1C2226]"><?php esc_html_e('Acceso restringido', 'tattva-shala'); ?></h1>
                <p class="mt-3 text-sm text-[#526670]">
                    <?php esc_html_e('Esta interfaz de publicación está reservada exclusivamente al administrador de Tattva Shala.', 'tattva-shala'); ?>
                </p>
            </section>

        <?php else : ?>
            <!-- Cabecera del Estudio Privado -->
            <header class="pb-8 border-b border-hairline flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <p class="text-xs tracking-[0.14em] text-[#526670] mb-2">
                        Estudio Privado · Sesión de <?php echo esc_html(wp_get_current_user()->display_name); ?>
                    </p>
                    <h1 class="font-editorial font-normal text-4xl md:text-5xl text-[#1C2226] leading-none">
                        Mesa de Redacción
                    </h1>
                </div>

                <div class="flex items-center gap-4 text-xs">
                    <a href="<?php echo esc_url(home_url('/#bitacora')); ?>" class="text-[#526670] hover:text-[#1C2226] transition-colors whitespace-nowrap">
                        Ver Bitácora ↗
                    </a>
                    <span aria-hidden="true" class="text-[#1C2226]/25">·</span>
                    <a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>" class="text-[#526670] hover:text-[#B8865B] transition-colors whitespace-nowrap">
                        Cerrar sesión
                    </a>
                </div>
            </header>

            <!-- Avisos de estado -->
            <?php if ('article_published' === $studio_notice) : ?>
                <div class="mt-8 p-5 bg-[#EBE6DC] border border-[#B8865B] flex flex-wrap items-center justify-between gap-4 text-sm text-[#1C2226]">
                    <span>Ensayo publicado correctamente en la Bitácora.</span>
                    <?php if ($created_id) : ?>
                        <a href="<?php echo esc_url(get_permalink($created_id)); ?>" class="font-medium text-[#B8865B] hover:underline whitespace-nowrap">
                            Ver entrada en vivo →
                        </a>
                    <?php endif; ?>
                </div>
            <?php elseif ('draft_saved' === $studio_notice) : ?>
                <div class="mt-8 p-5 bg-[#EBE6DC] border border-hairline text-sm text-[#1C2226]">
                    Borrador guardado correctamente en WordPress.
                </div>
            <?php elseif ('book_published' === $studio_notice) : ?>
                <div class="mt-8 p-5 bg-[#EBE6DC] border border-[#B8865B] flex flex-wrap items-center justify-between gap-4 text-sm text-[#1C2226]">
                    <span>Libro añadido al estante dinámico de la Biblioteca Shala.</span>
                    <a href="<?php echo esc_url(home_url('/#biblioteca')); ?>" class="font-medium text-[#B8865B] hover:underline whitespace-nowrap">
                        Ver en Biblioteca →
                    </a>
                </div>
            <?php elseif ('missing_fields' === $studio_notice) : ?>
                <div class="mt-8 p-5 bg-[#EBE6DC] border border-[#1C2226] text-sm text-[#1C2226]">
                    Completa el título y el contenido antes de publicar.
                </div>
            <?php endif; ?>

            <!-- Selector de modo: Ensayo vs Libro -->
            <nav class="mt-8 flex items-center gap-2 border-b border-hairline pb-4" aria-label="Modo de publicación">
                <a
                    href="<?php echo esc_url(add_query_arg('tab', 'ensayo', $studio_url)); ?>"
                    class="px-5 py-2.5 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'ensayo' === $active_tab ? 'bg-[#1C2226] text-[#F4F1EA]' : 'bg-[#EBE6DC] text-[#526670] hover:text-[#1C2226]'; ?>">
                    Nuevo Ensayo (Bitácora)
                </a>
                <a
                    href="<?php echo esc_url(add_query_arg('tab', 'libro', $studio_url)); ?>"
                    class="px-5 py-2.5 text-xs font-medium transition-colors whitespace-nowrap <?php echo 'libro' === $active_tab ? 'bg-[#1C2226] text-[#F4F1EA]' : 'bg-[#EBE6DC] text-[#526670] hover:text-[#1C2226]'; ?>">
                    Añadir Libro al Estante (PDF)
                </a>
            </nav>

            <?php if ('ensayo' === $active_tab) : ?>
                <!-- MODO 1: EDITOR ESTILO SUBSTACK / MEDIUM -->
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="mt-10 space-y-8">
                    <input type="hidden" name="action" value="tattva_publish_article">
                    <?php wp_nonce_field('tattva_studio_publish_article', 'tattva_studio_nonce'); ?>

                    <!-- Título y subtítulo estilo hoja de papel -->
                    <div class="space-y-4">
                        <input
                            type="text"
                            name="article_title"
                            required
                            placeholder="Título del ensayo o crónica..."
                            class="w-full bg-transparent border-0 border-b border-hairline pb-3 font-editorial text-3xl md:text-5xl text-[#1C2226] placeholder:text-[#526670]/50 focus:outline-none focus:border-[#B8865B]">

                        <input
                            type="text"
                            name="article_subtitle"
                            placeholder="Subtítulo o bajada editorial (opcional)..."
                            class="w-full bg-transparent border-0 border-b border-hairline pb-3 font-editorial italic text-xl text-[#526670] placeholder:text-[#526670]/45 focus:outline-none focus:border-[#B8865B]">
                    </div>

                    <!-- Metadatos limpios -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-[#EBE6DC] border border-hairline p-6">
                        <div>
                            <label for="article_category" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
                                Sección de la Bitácora
                            </label>
                            <select
                                id="article_category"
                                name="article_category"
                                class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
                                <option value="practica-y-tecnica">Práctica &amp; Técnica</option>
                                <option value="en-ruta-y-viajes">En Ruta &amp; Crónicas de Viaje</option>
                            </select>
                        </div>

                        <div>
                            <label for="article_location" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
                                Ubicación (opcional)
                            </label>
                            <input
                                type="text"
                                id="article_location"
                                name="article_location"
                                placeholder="Guayaquil, Ecuador / Mysore, India"
                                class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
                        </div>

                        <div class="md:col-span-2">
                            <label for="article_cover_url" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
                                URL de Fotografía Portada HD (Google Drive, jsDelivr o CDN directo — 0 MB en Hostinger)
                            </label>
                            <input
                                type="url"
                                id="article_cover_url"
                                name="article_cover_url"
                                placeholder="https://cdn.jsdelivr.net/gh/.../foto.jpg o enlace compartido de Google Drive"
                                class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
                        </div>

                        <div class="md:col-span-2">
                            <label for="article_cover_caption" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">
                                Pie de fotografía (opcional)
                            </label>
                            <input
                                type="text"
                                id="article_cover_caption"
                                name="article_cover_caption"
                                placeholder="Fig. 1 — Amanecer en el pabellón de práctica."
                                class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]">
                        </div>
                    </div>

                    <!-- Barra minimalista de formato editorial -->
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-hairline">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <button type="button" data-md-insert="## Subtítulo de sección" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
                                    + Subtítulo
                                </button>
                                <button type="button" data-md-insert="> «Cita destacada editorial.»" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
                                    + Cita
                                </button>
                                <button type="button" data-md-insert="![Fig. 2 — Descripción de fotografía](https://URL-IMAGEN-HD)" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
                                    + Foto HD externa
                                </button>
                                <button type="button" data-md-insert="https://vimeo.com/ID-DEL-VIDEO" class="px-3 py-1.5 bg-[#EBE6DC] border border-hairline text-[#1C2226] hover:border-[#1C2226] cursor-pointer">
                                    + Video (Vimeo/YouTube)
                                </button>
                            </div>
                            <span id="tattva-word-counter" class="text-xs text-[#526670] tabular-nums">0 palabras</span>
                        </div>

                        <textarea
                            id="article_body"
                            name="article_body"
                            rows="16"
                            required
                            placeholder="Escribe aquí con total calma... Separa párrafos con una línea en blanco. Puedes usar **negrita**, *cursiva*, ## subtítulos, > citas y ![Pie de foto](URL) para fotografías en alta resolución."
                            class="mt-4 w-full bg-transparent border border-hairline p-6 text-base leading-[1.85] text-[#1C2226] placeholder:text-[#526670]/50 focus:outline-none focus:border-[#B8865B] resize-y"></textarea>
                    </div>

                    <div class="pt-4 border-t border-hairline flex flex-wrap items-center justify-between gap-4">
                        <p class="text-xs text-[#526670]">
                            Las fotografías de Google Drive y GitHub se optimizan automáticamente a enlace directo HD.
                        </p>
                        <div class="flex items-center gap-3">
                            <button
                                type="submit"
                                name="publish_mode"
                                value="draft"
                                class="px-5 py-3 border border-[#1C2226] text-[#1C2226] text-xs font-medium hover:bg-[#EBE6DC] transition-colors cursor-pointer whitespace-nowrap">
                                Guardar borrador
                            </button>
                            <button
                                type="submit"
                                name="publish_mode"
                                value="publish"
                                class="px-6 py-3 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#B8865B] transition-colors cursor-pointer whitespace-nowrap">
                                Publicar en la Bitácora
                            </button>
                        </div>
                    </div>
                </form>

            <?php else : ?>
                <!-- MODO 2: AÑADIR LIBRO AL ESTANTE DINÁMICO (libro_fuente) -->
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="mt-10 bg-[#EBE6DC] border border-hairline p-7 md:p-10 space-y-6">
                    <input type="hidden" name="action" value="tattva_publish_book">
                    <?php wp_nonce_field('tattva_studio_publish_book', 'tattva_book_studio_nonce'); ?>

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
                            <label for="book_excerpt" class="block text-xs tracking-[0.1em] text-[#526670] mb-2">Nota breve de estudio (opcional)</label>
                            <textarea id="book_excerpt" name="book_excerpt" rows="3" placeholder="Breve descripción o referencia de estudio para la tarjeta..." class="w-full bg-[#F4F1EA] border border-hairline px-4 py-2.5 text-sm text-[#1C2226]"></textarea>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-hairline flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-[#1C2226] text-[#F4F1EA] text-xs font-medium hover:bg-[#B8865B] transition-colors cursor-pointer">
                            Añadir libro a la Biblioteca Shala
                        </button>
                    </div>
                </form>
            <?php endif; ?>

            <!-- Script ligero para los botones de formato y contador de palabras -->
            <script>
                (function() {
                    const textarea = document.getElementById('article_body');
                    const counter = document.getElementById('tattva-word-counter');
                    if (!textarea) return;

                    function updateCount() {
                        const words = textarea.value.trim() ? textarea.value.trim().split(/\s+/).length : 0;
                        const mins = Math.max(1, Math.ceil(words / 200));
                        if (counter) counter.textContent = words + ' palabras · ' + mins + ' min';
                    }

                    textarea.addEventListener('input', updateCount);
                    updateCount();

                    document.querySelectorAll('[data-md-insert]').forEach(function(btn) {
                        btn.addEventListener('click', function() {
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
