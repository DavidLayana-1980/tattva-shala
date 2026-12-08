<?php
/**
 * Módulo de Administración Nativa — Tattva Shala
 * Permite gestionar sin editar PHP:
 * - Sede Guayaquil (interruptor ocultar/habilitar, dirección/sector, Maps, coordenadas, horarios, indicaciones)
 * - Clases: Horarios, Tarifas, Para Principiantes (borrador), Cómo Empezar (borrador) y Forma de Reservar
 * - Redes sociales (Instagram, Facebook, YouTube, LinkedIn), Contacto y Pantalla de Entrada
 * - Preguntas Frecuentes (FAQ), Testimonios y Páginas Legales / Políticas
 * - CPT `instructor_shala` (David Layana y futuros instructores)
 * - CPT `disciplina_shala` (Disciplinas administrables con respaldo editorial limpio)
 *
 * No publica secciones incompletas ni sobrescribe valores reales ya configurados.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================================
 * 1. PURGA SEGURA DE CACHÉ (LiteSpeed Cache en Hostinger + WP Object Cache)
 * =========================================================================
 */
function tattva_purge_site_cache( $reason = '' ) {
	if ( has_action( 'litespeed_purge_all' ) ) {
		do_action( 'litespeed_purge_all', $reason ? 'Tattva Shala: ' . sanitize_text_field( $reason ) : 'Tattva Shala' );
	}
	if ( function_exists( 'wp_cache_flush' ) ) {
		wp_cache_flush();
	}
}

/**
 * =========================================================================
 * 2. LECTORES DE CONFIGURACIÓN CON VALORES SEGUROS (NUNCA INVENTA DATOS)
 * =========================================================================
 */

/**
 * Devuelve la configuración de la Sede de Guayaquil.
 * Desactivada por defecto hasta que David la habilite explícitamente.
 */
function tattva_get_sede_settings() {
	$defaults = array(
		'enabled'         => false,
		'public_name'     => '',
		'address_sector'  => '',
		'postal_code'     => '',
		'maps_url'        => '',
		'lat'             => '',
		'lng'             => '',
		'phone'           => '',
		'email'           => '',
		'hours_display'   => '',
		'hours_schema'    => '',
		'directions'      => '',
		'practical_notes' => '',
	);
	$saved = get_option( 'tattva_sede_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$merged            = wp_parse_args( $saved, $defaults );
	$merged['enabled'] = ! empty( $merged['enabled'] );
	return $merged;
}

function tattva_is_sede_enabled() {
	$sede = tattva_get_sede_settings();
	return ! empty( $sede['enabled'] );
}

/**
 * Devuelve textos de muestra en BORRADOR (desactivados) para Principiantes y Cómo Empezar,
 * junto con horarios, tarifas y forma de reservar.
 */
function tattva_get_clases_info_settings() {
	$sample_beginners = "No necesitas flexibilidad previa ni experiencia en yoga para comenzar. La práctica se adapta progresivamente a tu estructura articular, respiración y punto de partida actual.\n\n[Borrador de muestra — validar antes de publicar: indica si se requiere evaluación previa, qué implementos trae el alumno y cualquier consideración para personas con lesiones previas.]";

	$sample_start = "1. Escríbenos indicando tu experiencia previa, disponibilidad horaria y si tienes alguna molestia o lesión física.\n2. Te orientaremos sobre la disciplina y modalidad más adecuada para empezar con seguridad.\n3. Coordinamos tu primera sesión y las recomendaciones prácticas previas.\n\n[Borrador de muestra — validar antes de publicar: confirma si ofrecerás clase de prueba, sesión de evaluación inicial o ingreso directo a horarios regulares.]";

	$defaults = array(
		'beginners_enabled' => false,
		'beginners_title'   => 'Para principiantes',
		'beginners_body'    => $sample_beginners,
		'start_enabled'     => false,
		'start_title'       => 'Cómo empezar',
		'start_body'        => $sample_start,
		'booking_enabled'   => false,
		'booking_text'      => '',
		'booking_url'       => '',
		'booking_cta_label' => 'Consultar disponibilidad',
		'schedules_enabled' => false,
		'schedules'         => array(),
		'pricing_enabled'   => false,
		'pricing'           => array(),
	);

	$saved = get_option( 'tattva_clases_info_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, $defaults );
}

/**
 * Devuelve configuración de FAQ, Testimonios y Políticas legales.
 */
function tattva_get_confianza_settings() {
	$defaults = array(
		'faq_enabled'          => false,
		'faqs'                 => array(),
		'testimonials_enabled' => false,
		'testimonials'         => array(),
		'policy_privacy_page'  => 0,
		'policy_terms_page'    => 0,
		'policy_refunds_page'  => 0,
		'policy_health_page'   => 0,
	);
	$saved = get_option( 'tattva_confianza_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, $defaults );
}

/**
 * Devuelve los enlaces legales solo si la página existe y está publicada.
 */
function tattva_get_published_policy_links() {
	$conf = tattva_get_confianza_settings();
	$map  = array(
		'policy_privacy_page' => __( 'Privacidad', 'tattva-shala' ),
		'policy_terms_page'   => __( 'Términos y Condiciones', 'tattva-shala' ),
		'policy_refunds_page' => __( 'Reembolsos', 'tattva-shala' ),
		'policy_health_page'  => __( 'Aviso de Salud y Práctica', 'tattva-shala' ),
	);

	$links = array();
	foreach ( $map as $key => $fallback_label ) {
		$pid = absint( $conf[ $key ] );
		if ( $pid > 0 && 'publish' === get_post_status( $pid ) ) {
			$links[] = array(
				'label' => get_the_title( $pid ) ?: $fallback_label,
				'url'   => get_permalink( $pid ),
			);
		}
	}
	return $links;
}

/**
 * =========================================================================
 * 3. CPT: instructor_shala — Perfiles de David Layana y futuros instructores
 * =========================================================================
 */
function tattva_register_instructor_cpt() {
	$labels = array(
		'name'               => __( 'Instructores', 'tattva-shala' ),
		'singular_name'      => __( 'Instructor', 'tattva-shala' ),
		'menu_name'          => __( 'Instructores', 'tattva-shala' ),
		'add_new'            => __( 'Añadir Instructor', 'tattva-shala' ),
		'add_new_item'       => __( 'Añadir perfil de instructor', 'tattva-shala' ),
		'edit_item'          => __( 'Editar instructor', 'tattva-shala' ),
		'new_item'           => __( 'Nuevo instructor', 'tattva-shala' ),
		'search_items'       => __( 'Buscar instructores', 'tattva-shala' ),
		'not_found'          => __( 'Aún no hay instructores registrados.', 'tattva-shala' ),
		'not_found_in_trash' => __( 'No hay instructores en la papelera.', 'tattva-shala' ),
	);

	register_post_type(
		'instructor_shala',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => 'tattva-shala-panel',
			'show_in_rest'        => true,
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'tattva_register_instructor_cpt' );

function tattva_register_instructor_metabox() {
	add_meta_box(
		'tattva_instructor_meta',
		__( 'Perfil Docente, Certificaciones y Contacto (Opcionales)', 'tattva-shala' ),
		'tattva_render_instructor_metabox',
		'instructor_shala',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tattva_register_instructor_metabox' );

function tattva_render_instructor_metabox( $post ) {
	wp_nonce_field( 'tattva_save_instructor_meta', 'tattva_instructor_nonce' );

	$role          = get_post_meta( $post->ID, '_tattva_inst_role', true );
	$certs         = get_post_meta( $post->ID, '_tattva_inst_certs', true );
	$photo_url     = get_post_meta( $post->ID, '_tattva_inst_photo_url', true );
	$contact_url   = get_post_meta( $post->ID, '_tattva_inst_contact_url', true );
	$contact_label = get_post_meta( $post->ID, '_tattva_inst_contact_label', true );
	$preview       = ! empty( $photo_url ) ? tattva_normalize_external_image_url( $photo_url ) : get_the_post_thumbnail_url( $post->ID, 'medium' );
	?>
	<p class="description">Usa el título para el nombre completo y el editor principal para la biografía. Puedes guardar como borrador hasta completar el perfil.</p>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_inst_role"><?php esc_html_e( 'Función o especialidad', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_inst_role" name="tattva_inst_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="Fundador · Ashtanga, Hatha, Ghosh 26+2, Pranayama">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_inst_certs"><?php esc_html_e( 'Formación y certificaciones (una por línea)', 'tattva-shala' ); ?></label></th>
			<td>
				<textarea id="tattva_inst_certs" name="tattva_inst_certs" rows="4" class="large-text" placeholder="200-Hour YTTC · AATM Yogshala, Rishikesh (Yoga Alliance RYS 200)&#10;Curso residencial de 10 días · Dhamma Birāṭa, Nepal"><?php echo esc_textarea( $certs ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_inst_photo_url"><?php esc_html_e( 'Fotografía HD externa (opcional)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_inst_photo_url" name="tattva_inst_photo_url" value="<?php echo esc_url( $photo_url ); ?>" class="large-text" placeholder="https://drive.google.com/file/d/.../view o URL directa">
				<p class="description">También puedes usar la «Imagen destacada» de WordPress si prefieres subirla a la Biblioteca de Medios.</p>
				<?php if ( ! empty( $preview ) ) : ?>
					<div style="margin-top:10px;">
						<img src="<?php echo esc_url( $preview ); ?>" alt="" referrerpolicy="no-referrer" style="max-height:130px;width:auto;border:1px solid #dcdcde;padding:3px;background:#fff;">
					</div>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_inst_contact_url"><?php esc_html_e( 'Enlace de contacto (opcional)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_inst_contact_url" name="tattva_inst_contact_url" value="<?php echo esc_url( $contact_url ); ?>" class="large-text" placeholder="https://wa.me/... o https://instagram.com/...">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_inst_contact_label"><?php esc_html_e( 'Texto del enlace de contacto', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_inst_contact_label" name="tattva_inst_contact_label" value="<?php echo esc_attr( $contact_label ); ?>" class="regular-text" placeholder="Contactar">
			</td>
		</tr>
	</table>
	<?php
}

function tattva_save_instructor_meta( $post_id ) {
	if ( ! isset( $_POST['tattva_instructor_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tattva_instructor_nonce'] ) ), 'tattva_save_instructor_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'tattva_inst_role'          => '_tattva_inst_role',
		'tattva_inst_contact_label' => '_tattva_inst_contact_label',
	);
	foreach ( $text_fields as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	if ( isset( $_POST['tattva_inst_certs'] ) ) {
		update_post_meta( $post_id, '_tattva_inst_certs', sanitize_textarea_field( wp_unslash( $_POST['tattva_inst_certs'] ) ) );
	}
	if ( isset( $_POST['tattva_inst_photo_url'] ) ) {
		update_post_meta( $post_id, '_tattva_inst_photo_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_inst_photo_url'] ) ) );
	}
	if ( isset( $_POST['tattva_inst_contact_url'] ) ) {
		update_post_meta( $post_id, '_tattva_inst_contact_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_inst_contact_url'] ) ) );
	}

	tattva_purge_site_cache( 'instructor updated' );
}
add_action( 'save_post_instructor_shala', 'tattva_save_instructor_meta' );

/**
 * Devuelve los perfiles publicados de instructores ordenados por menu_order.
 */
function tattva_get_published_instructors() {
	$posts = get_posts(
		array(
			'post_type'      => 'instructor_shala',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);

	$list = array();
	foreach ( $posts as $p ) {
		$pid       = $p->ID;
		$photo_raw = get_post_meta( $pid, '_tattva_inst_photo_url', true );
		$photo_url = ! empty( $photo_raw )
			? tattva_normalize_external_image_url( $photo_raw )
			: ( has_post_thumbnail( $pid ) ? (string) get_the_post_thumbnail_url( $pid, 'large' ) : '' );
		$certs_raw = (string) get_post_meta( $pid, '_tattva_inst_certs', true );
		$certs     = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $certs_raw ) ) ) );

		$list[] = array(
			'id'            => $pid,
			'name'          => get_the_title( $pid ),
			'role'          => get_post_meta( $pid, '_tattva_inst_role', true ),
			'bio'           => apply_filters( 'the_content', $p->post_content ),
			'excerpt'       => has_excerpt( $pid ) ? get_the_excerpt( $pid ) : '',
			'certs'         => $certs,
			'photo_url'     => $photo_url,
			'contact_url'   => tattva_sanitize_external_url( get_post_meta( $pid, '_tattva_inst_contact_url', true ) ),
			'contact_label' => get_post_meta( $pid, '_tattva_inst_contact_label', true ) ?: __( 'Contactar', 'tattva-shala' ),
		);
	}

	return $list;
}

/**
 * =========================================================================
 * 4. CPT: disciplina_shala — Disciplinas editables sin tocar front-page.php
 * =========================================================================
 */
function tattva_register_disciplina_cpt() {
	$labels = array(
		'name'               => __( 'Disciplinas', 'tattva-shala' ),
		'singular_name'      => __( 'Disciplina', 'tattva-shala' ),
		'menu_name'          => __( 'Disciplinas', 'tattva-shala' ),
		'add_new'            => __( 'Añadir Disciplina', 'tattva-shala' ),
		'add_new_item'       => __( 'Añadir nueva disciplina', 'tattva-shala' ),
		'edit_item'          => __( 'Editar disciplina', 'tattva-shala' ),
		'new_item'           => __( 'Nueva disciplina', 'tattva-shala' ),
		'search_items'       => __( 'Buscar disciplinas', 'tattva-shala' ),
		'not_found'          => __( 'Aún no hay disciplinas personalizadas (se muestra el respaldo editorial del tema).', 'tattva-shala' ),
		'not_found_in_trash' => __( 'No hay disciplinas en la papelera.', 'tattva-shala' ),
	);

	register_post_type(
		'disciplina_shala',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => 'tattva-shala-panel',
			'show_in_rest'        => true,
			'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'tattva_register_disciplina_cpt' );

function tattva_register_disciplina_metabox() {
	add_meta_box(
		'tattva_disciplina_meta',
		__( 'Ficha Técnica de la Disciplina (Portada y Clases)', 'tattva-shala' ),
		'tattva_render_disciplina_metabox',
		'disciplina_shala',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tattva_register_disciplina_metabox' );

function tattva_render_disciplina_metabox( $post ) {
	wp_nonce_field( 'tattva_save_disciplina_meta', 'tattva_disciplina_nonce' );

	$tab_label  = get_post_meta( $post->ID, '_tattva_disc_tab_label', true );
	$sanskrit   = get_post_meta( $post->ID, '_tattva_disc_sanskrit', true );
	$subtitle   = get_post_meta( $post->ID, '_tattva_disc_subtitle', true );
	$biomech    = get_post_meta( $post->ID, '_tattva_disc_biomech', true );
	$structure  = get_post_meta( $post->ID, '_tattva_disc_structure', true );
	$modality   = get_post_meta( $post->ID, '_tattva_disc_modality', true );
	$level      = get_post_meta( $post->ID, '_tattva_disc_level', true );
	$schedule   = get_post_meta( $post->ID, '_tattva_disc_schedule', true );
	$pricing    = get_post_meta( $post->ID, '_tattva_disc_pricing', true );
	$image_url  = get_post_meta( $post->ID, '_tattva_disc_image_url', true );
	$caption    = get_post_meta( $post->ID, '_tattva_disc_caption', true );
	$cta_label  = get_post_meta( $post->ID, '_tattva_disc_cta_label', true );
	$wa_message = get_post_meta( $post->ID, '_tattva_disc_wa_message', true );
	$preview    = ! empty( $image_url ) ? tattva_normalize_external_image_url( $image_url ) : get_the_post_thumbnail_url( $post->ID, 'medium' );
	?>
	<p class="description">Usa el título para el nombre completo (ej. «Ghosh Yoga · secuencia 26+2») y el extracto para la descripción principal. Deja en blanco los campos que aún no apliquen (por ejemplo, horarios o tarifas); no se mostrarán filas vacías en la web.</p>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_disc_tab_label"><?php esc_html_e( 'Etiqueta corta en pestaña', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_tab_label" name="tattva_disc_tab_label" value="<?php echo esc_attr( $tab_label ); ?>" class="regular-text" placeholder="Ghosh 26+2"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_sanskrit"><?php esc_html_e( 'Referencia tradicional / sánscrito', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_sanskrit" name="tattva_disc_sanskrit" value="<?php echo esc_attr( $sanskrit ); ?>" class="regular-text" placeholder="Secuencia 26+2"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_subtitle"><?php esc_html_e( 'Subtítulo editorial', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_subtitle" name="tattva_disc_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="large-text" placeholder="Precisión repetitiva, respiración y control postural."></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_biomech"><?php esc_html_e( 'Enfoque biomecánico (opcional)', 'tattva-shala' ); ?></label></th>
			<td><textarea id="tattva_disc_biomech" name="tattva_disc_biomech" rows="2" class="large-text"><?php echo esc_textarea( $biomech ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_structure"><?php esc_html_e( 'Estructura de la sesión (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_structure" name="tattva_disc_structure" value="<?php echo esc_attr( $structure ); ?>" class="large-text" placeholder="Serie fija de 26 posturas y 2 ejercicios respiratorios"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_modality"><?php esc_html_e( 'Modalidad (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_modality" name="tattva_disc_modality" value="<?php echo esc_attr( $modality ); ?>" class="regular-text" placeholder="Online · Itinerante · Presencial (cuando aplique)"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_level"><?php esc_html_e( 'Niveles (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_level" name="tattva_disc_level" value="<?php echo esc_attr( $level ); ?>" class="regular-text" placeholder="Todos los niveles"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_schedule"><?php esc_html_e( 'Horarios (opcional)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_disc_schedule" name="tattva_disc_schedule" value="<?php echo esc_attr( $schedule ); ?>" class="large-text" placeholder="Déjalo vacío si aún no hay horario fijo">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_disc_pricing"><?php esc_html_e( 'Tarifa o modalidad de acceso (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_pricing" name="tattva_disc_pricing" value="<?php echo esc_attr( $pricing ); ?>" class="regular-text" placeholder="Déjalo vacío si se consulta de forma directa"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_image_url"><?php esc_html_e( 'URL de imagen HD externa (opcional)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_disc_image_url" name="tattva_disc_image_url" value="<?php echo esc_url( $image_url ); ?>" class="large-text" placeholder="https://drive.google.com/file/d/.../view o CDN">
				<?php if ( ! empty( $preview ) ) : ?>
					<div style="margin-top:10px;">
						<img src="<?php echo esc_url( $preview ); ?>" alt="" referrerpolicy="no-referrer" style="max-height:120px;width:auto;border:1px solid #dcdcde;padding:3px;background:#fff;">
					</div>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_disc_caption"><?php esc_html_e( 'Pie de foto (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_caption" name="tattva_disc_caption" value="<?php echo esc_attr( $caption ); ?>" class="large-text"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_cta_label"><?php esc_html_e( 'Texto del botón de consulta', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_cta_label" name="tattva_disc_cta_label" value="<?php echo esc_attr( $cta_label ); ?>" class="regular-text" placeholder="Consultar sobre esta disciplina"></td>
		</tr>
		<tr>
			<th><label for="tattva_disc_wa_message"><?php esc_html_e( 'Mensaje sugerido de WhatsApp', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_disc_wa_message" name="tattva_disc_wa_message" value="<?php echo esc_attr( $wa_message ); ?>" class="large-text" placeholder="Hola David, quisiera consultar sobre Ghosh Yoga · secuencia 26+2."></td>
		</tr>
	</table>
	<?php
}

function tattva_save_disciplina_meta( $post_id ) {
	if ( ! isset( $_POST['tattva_disciplina_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tattva_disciplina_nonce'] ) ), 'tattva_save_disciplina_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_map = array(
		'tattva_disc_tab_label'  => '_tattva_disc_tab_label',
		'tattva_disc_sanskrit'   => '_tattva_disc_sanskrit',
		'tattva_disc_subtitle'   => '_tattva_disc_subtitle',
		'tattva_disc_structure'  => '_tattva_disc_structure',
		'tattva_disc_modality'   => '_tattva_disc_modality',
		'tattva_disc_level'      => '_tattva_disc_level',
		'tattva_disc_schedule'   => '_tattva_disc_schedule',
		'tattva_disc_pricing'    => '_tattva_disc_pricing',
		'tattva_disc_caption'    => '_tattva_disc_caption',
		'tattva_disc_cta_label'  => '_tattva_disc_cta_label',
		'tattva_disc_wa_message' => '_tattva_disc_wa_message',
	);
	foreach ( $text_map as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	if ( isset( $_POST['tattva_disc_biomech'] ) ) {
		update_post_meta( $post_id, '_tattva_disc_biomech', sanitize_textarea_field( wp_unslash( $_POST['tattva_disc_biomech'] ) ) );
	}
	if ( isset( $_POST['tattva_disc_image_url'] ) ) {
		update_post_meta( $post_id, '_tattva_disc_image_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_disc_image_url'] ) ) );
	}

	tattva_purge_site_cache( 'disciplina updated' );
}
add_action( 'save_post_disciplina_shala', 'tattva_save_disciplina_meta' );

/**
 * Devuelve las disciplinas para la portada desde CPT `disciplina_shala` si hay publicadas,
 * o un respaldo editorial limpio (con Ghosh Yoga · secuencia 26+2 y sin horarios ficticios de sede cerrada).
 */
function tattva_get_disciplines_for_frontpage() {
	$posts = get_posts(
		array(
			'post_type'      => 'disciplina_shala',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);

	if ( ! empty( $posts ) ) {
		$items = array();
		foreach ( $posts as $p ) {
			$pid        = $p->ID;
			$title      = get_the_title( $pid );
			$tab_label  = get_post_meta( $pid, '_tattva_disc_tab_label', true ) ?: $title;
			$img_ext    = get_post_meta( $pid, '_tattva_disc_image_url', true );
			$image_url  = ! empty( $img_ext )
				? tattva_normalize_external_image_url( $img_ext )
				: ( has_post_thumbnail( $pid ) ? (string) get_the_post_thumbnail_url( $pid, 'tattva-editorial-card' ) : '' );

			$items[] = array(
				'id'         => sanitize_title( $tab_label ) . '-' . $pid,
				'label'      => $tab_label,
				'sanskrit'   => get_post_meta( $pid, '_tattva_disc_sanskrit', true ),
				'title'      => $title,
				'subtitle'   => get_post_meta( $pid, '_tattva_disc_subtitle', true ),
				'desc'       => has_excerpt( $pid ) ? get_the_excerpt( $pid ) : '',
				'biomech'    => get_post_meta( $pid, '_tattva_disc_biomech', true ),
				'structure'  => get_post_meta( $pid, '_tattva_disc_structure', true ),
				'modality'   => get_post_meta( $pid, '_tattva_disc_modality', true ),
				'level'      => get_post_meta( $pid, '_tattva_disc_level', true ),
				'schedule'   => get_post_meta( $pid, '_tattva_disc_schedule', true ),
				'pricing'    => get_post_meta( $pid, '_tattva_disc_pricing', true ),
				'image_url'  => $image_url,
				'local_img'  => 'practica-biomecanica.jpg',
				'caption'    => get_post_meta( $pid, '_tattva_disc_caption', true ),
				'cta'        => get_post_meta( $pid, '_tattva_disc_cta_label', true ) ?: __( 'Consultar sobre esta práctica', 'tattva-shala' ),
				'wa_message' => get_post_meta( $pid, '_tattva_disc_wa_message', true ) ?: sprintf( 'Hola David, deseo consultar información sobre %s.', $title ),
			);
		}
		return $items;
	}

	// Respaldo editorial sobrio (sin horarios inventados de sede cerrada; actualizado a Ghosh Yoga · secuencia 26+2).
	return array(
		array(
			'id'         => 'ashtanga',
			'label'      => 'Ashtanga',
			'sanskrit'   => 'Aṣṭāṅga Vinyāsa',
			'title'      => 'Ashtanga Mysore & Guiada',
			'subtitle'   => 'Secuencia progresiva, respiración ujjāyī y transmisión individualizada.',
			'desc'       => 'Práctica progresiva siguiendo el método tradicional de Mysore y sesiones guiadas. Cada practicante avanza a su propio ritmo respiratorio con ajustes basados en biomecánica articular real.',
			'biomech'    => 'Control escapular en transiciones, bandhas sin rigidez diafragmática y distribución de carga en muñecas y columna.',
			'structure'  => 'Serie Primaria y progresiones adaptadas',
			'modality'   => 'Online · Tutoría 1 a 1 · Inmersiones',
			'level'      => 'Principiantes a practicantes con experiencia',
			'schedule'   => '',
			'pricing'    => '',
			'image_url'  => '',
			'local_img'  => 'practica-biomecanica.jpg',
			'caption'    => 'Fig. 2 — Enraizamiento palmar y alineación metatarsiana en práctica.',
			'cta'        => 'Consultar sobre Ashtanga',
			'wa_message' => 'Hola David, deseo información para practicar Ashtanga en Tattva Shala.',
		),
		array(
			'id'         => 'hatha',
			'label'      => 'Hatha',
			'sanskrit'   => 'Haṭha Vidyā',
			'title'      => 'Hatha Clásico & Biomecánica',
			'subtitle'   => 'Permanencia consciente, arquitectura postural y claridad neuromuscular.',
			'desc'       => 'Estudio pausado de las posturas fundamentales de la tradición clásica para reorganizar tensiones y estabilizar el sistema nervioso.',
			'biomech'    => 'Diferenciación entre movilidad pasiva y control activo en cadera, rotación torácica y estabilidad cervical.',
			'structure'  => 'Śodhana, Āsana sostenido y Śavāsana largo',
			'modality'   => 'Online · Tutoría 1 a 1 · Inmersiones',
			'level'      => 'Todos los niveles',
			'schedule'   => '',
			'pricing'    => '',
			'image_url'  => '',
			'local_img'  => 'sede-guayaquil.jpg',
			'caption'    => 'Fig. 3 — Práctica pausada con bloques de corcho y soportes clásicos.',
			'cta'        => 'Consultar sobre Hatha',
			'wa_message' => 'Hola David, me gustaría consultar información sobre Hatha Clásico en Tattva Shala.',
		),
		array(
			'id'         => 'ghosh-26-2',
			'label'      => 'Ghosh 26+2',
			'sanskrit'   => 'Secuencia Fija 26+2',
			'title'      => 'Ghosh Yoga · secuencia 26+2',
			'subtitle'   => 'Veintiséis posturas, dos ejercicios respiratorios y precisión repetitiva.',
			'desc'       => 'Práctica estructurada de la secuencia fija de 26 posturas y 2 ejercicios respiratorios, abordada con atención técnica, alineación articular y progresión honesta.',
			'biomech'    => 'Compresión y descompresión articular controlada y alineación axial en extensiones y equilibrios.',
			'structure'  => 'Secuencia fija de 26 posturas y 2 ejercicios respiratorios',
			'modality'   => 'Online · Tutoría 1 a 1 · Inmersiones',
			'level'      => 'Todos los niveles',
			'schedule'   => '',
			'pricing'    => '',
			'image_url'  => '',
			'local_img'  => 'hero-shala.jpg',
			'caption'    => 'Fig. 4 — Precisión postural y continuidad en la secuencia 26+2.',
			'cta'        => 'Consultar sobre secuencia 26+2',
			'wa_message' => 'Hola David, deseo consultar información sobre Ghosh Yoga · secuencia 26+2.',
		),
		array(
			'id'         => 'pranayama',
			'label'      => 'Pranayama',
			'sanskrit'   => 'Prāṇāyāma & Vipassanā',
			'title'      => 'Pranayama y Quietud Vipassana',
			'subtitle'   => 'Arquitectura del aliento, retenciones seguras y observación ecuánime.',
			'desc'       => 'Sesiones dedicadas a la mecánica respiratoria clásica seguidas de práctica silenciosa de atención en la tradición Vipassana.',
			'biomech'    => 'Excursión diafragmática tridimensional y regulación del sistema nervioso mediante exhalaciones prolongadas.',
			'structure'  => 'Prāṇāyāma técnico y meditación silenciosa',
			'modality'   => 'Online · Inmersiones',
			'level'      => 'Todos los niveles',
			'schedule'   => '',
			'pricing'    => '',
			'image_url'  => '',
			'local_img'  => 'biblioteca-textos.jpg',
			'caption'    => 'Fig. 5 — Textos de estudio y cuaderno de observaciones sobre Prāṇāyāma.',
			'cta'        => 'Consultar sobre Pranayama',
			'wa_message' => 'Hola David, quiero información sobre Pranayama y meditación Vipassana.',
		),
		array(
			'id'         => 'en-ruta',
			'label'      => 'En Ruta',
			'sanskrit'   => 'Yātrā · Inmersiones',
			'title'      => 'Retiros e Inmersiones Itinerantes',
			'subtitle'   => 'Convivencia de práctica intensiva en enclaves de silencio.',
			'desc'       => 'Trasladamos el rigor cotidiano de la práctica a entornos de quietud: sesiones diarias, estudio técnico y lectura de fuentes tradicionales.',
			'biomech'    => 'Desmontaje de hábitos compensatorios acumulados a través de varios días de continuidad.',
			'structure'  => 'Práctica matinal, taller técnico y estudio de textos',
			'modality'   => 'Presencial itinerante',
			'level'      => 'Según convocatoria de cada ruta',
			'schedule'   => '',
			'pricing'    => '',
			'image_url'  => '',
			'local_img'  => 'valle-sagrado.jpg',
			'caption'    => 'Fig. 6 — Entornos de montaña y silencio para inmersiones itinerantes.',
			'cta'        => 'Consultar próximas rutas',
			'wa_message' => 'Hola David, deseo recibir información sobre las próximas inmersiones itinerantes.',
		),
		array(
			'id'         => 'privadas',
			'label'      => 'Clases Privadas',
			'sanskrit'   => 'Paramparā · 1 a 1',
			'title'      => 'Tutoría Privada y Adaptación',
			'subtitle'   => 'Evaluación individual y diseño de práctica personal sostenible.',
			'desc'       => 'Acompañamiento directo uno a uno para adaptar la secuencia a tu anatomía, acompañar recuperación gradual o estructurar una práctica doméstica sólida.',
			'biomech'    => 'Observación articular individual y ajuste progresivo de la secuencia.',
			'structure'  => 'Evaluación inicial y seguimiento personalizado',
			'modality'   => 'Online · Presencial según disponibilidad',
			'level'      => 'Personalizado',
			'schedule'   => '',
			'pricing'    => '',
			'image_url'  => '',
			'local_img'  => 'cronicas-india.jpg',
			'caption'    => 'Fig. 7 — La transmisión directa exige escucha técnica y adaptación real.',
			'cta'        => 'Consultar tutoría 1 a 1',
			'wa_message' => 'Hola David, quisiera consultar disponibilidad para una clase privada 1 a 1.',
		),
	);
}

/**
 * =========================================================================
 * 5. PANEL DE ADMINISTRACIÓN UNIFICADO: WP ADMIN → TATTVA SHALA
 * =========================================================================
 */
function tattva_register_admin_menu() {
	add_menu_page(
		__( 'Gestión Tattva Shala', 'tattva-shala' ),
		__( 'Tattva Shala', 'tattva-shala' ),
		'manage_options',
		'tattva-shala-panel',
		'tattva_render_admin_panel_page',
		'dashicons-admin-home',
		3
	);

	add_submenu_page(
		'tattva-shala-panel',
		__( 'Configuración General', 'tattva-shala' ),
		__( 'Configuración General', 'tattva-shala' ),
		'manage_options',
		'tattva-shala-panel',
		'tattva_render_admin_panel_page'
	);
}
add_action( 'admin_menu', 'tattva_register_admin_menu' );

function tattva_handle_save_panel_settings() {
	if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Acceso restringido.', 'tattva-shala' ), 403 );
	}
	check_admin_referer( 'tattva_save_panel_action', 'tattva_panel_nonce' );

	$tab = isset( $_POST['tattva_tab'] ) ? sanitize_key( wp_unslash( $_POST['tattva_tab'] ) ) : 'sede';

	if ( 'sede' === $tab ) {
		$lat_raw = isset( $_POST['sede_lat'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['sede_lat'] ) ) ) : '';
		$lng_raw = isset( $_POST['sede_lng'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['sede_lng'] ) ) ) : '';

		$sede_data = array(
			'enabled'         => ! empty( $_POST['sede_enabled'] ),
			'public_name'     => isset( $_POST['sede_public_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sede_public_name'] ) ) : '',
			'address_sector'  => isset( $_POST['sede_address_sector'] ) ? sanitize_text_field( wp_unslash( $_POST['sede_address_sector'] ) ) : '',
			'postal_code'     => isset( $_POST['sede_postal_code'] ) ? sanitize_text_field( wp_unslash( $_POST['sede_postal_code'] ) ) : '',
			'maps_url'        => isset( $_POST['sede_maps_url'] ) ? tattva_sanitize_external_url( wp_unslash( $_POST['sede_maps_url'] ) ) : '',
			'lat'             => is_numeric( $lat_raw ) ? (string) (float) $lat_raw : '',
			'lng'             => is_numeric( $lng_raw ) ? (string) (float) $lng_raw : '',
			'phone'           => isset( $_POST['sede_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['sede_phone'] ) ) : '',
			'email'           => isset( $_POST['sede_email'] ) ? sanitize_email( wp_unslash( $_POST['sede_email'] ) ) : '',
			'hours_display'   => isset( $_POST['sede_hours_display'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sede_hours_display'] ) ) : '',
			'hours_schema'    => isset( $_POST['sede_hours_schema'] ) ? sanitize_text_field( wp_unslash( $_POST['sede_hours_schema'] ) ) : '',
			'directions'      => isset( $_POST['sede_directions'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sede_directions'] ) ) : '',
			'practical_notes' => isset( $_POST['sede_practical_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sede_practical_notes'] ) ) : '',
		);
		update_option( 'tattva_sede_options', $sede_data, true );

	} elseif ( 'clases_info' === $tab ) {
		$schedules = array();
		if ( ! empty( $_POST['sched_day'] ) && is_array( $_POST['sched_day'] ) ) {
			$days   = array_map( 'sanitize_text_field', wp_unslash( $_POST['sched_day'] ) );
			$hours  = isset( $_POST['sched_time'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['sched_time'] ) ) : array();
			$discs  = isset( $_POST['sched_discipline'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['sched_discipline'] ) ) : array();
			$mods   = isset( $_POST['sched_modality'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['sched_modality'] ) ) : array();
			$levels = isset( $_POST['sched_level'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['sched_level'] ) ) : array();

			foreach ( $days as $i => $day ) {
				$disc = isset( $discs[ $i ] ) ? trim( $discs[ $i ] ) : '';
				$time = isset( $hours[ $i ] ) ? trim( $hours[ $i ] ) : '';
				if ( '' !== trim( $day ) || '' !== $disc || '' !== $time ) {
					$schedules[] = array(
						'day'        => trim( $day ),
						'time'       => $time,
						'discipline' => $disc,
						'modality'   => isset( $mods[ $i ] ) ? trim( $mods[ $i ] ) : '',
						'level'      => isset( $levels[ $i ] ) ? trim( $levels[ $i ] ) : '',
					);
				}
			}
		}

		$pricing = array();
		if ( ! empty( $_POST['price_name'] ) && is_array( $_POST['price_name'] ) ) {
			$p_names   = array_map( 'sanitize_text_field', wp_unslash( $_POST['price_name'] ) );
			$p_amounts = isset( $_POST['price_amount'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['price_amount'] ) ) : array();
			$p_details = isset( $_POST['price_detail'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['price_detail'] ) ) : array();

			foreach ( $p_names as $i => $name ) {
				$amount = isset( $p_amounts[ $i ] ) ? trim( $p_amounts[ $i ] ) : '';
				if ( '' !== trim( $name ) || '' !== $amount ) {
					$pricing[] = array(
						'name'   => trim( $name ),
						'amount' => $amount,
						'detail' => isset( $p_details[ $i ] ) ? trim( $p_details[ $i ] ) : '',
					);
				}
			}
		}

		$clases_info = array(
			'beginners_enabled' => ! empty( $_POST['beginners_enabled'] ),
			'beginners_title'   => isset( $_POST['beginners_title'] ) ? sanitize_text_field( wp_unslash( $_POST['beginners_title'] ) ) : 'Para principiantes',
			'beginners_body'    => isset( $_POST['beginners_body'] ) ? sanitize_textarea_field( wp_unslash( $_POST['beginners_body'] ) ) : '',
			'start_enabled'     => ! empty( $_POST['start_enabled'] ),
			'start_title'       => isset( $_POST['start_title'] ) ? sanitize_text_field( wp_unslash( $_POST['start_title'] ) ) : 'Cómo empezar',
			'start_body'        => isset( $_POST['start_body'] ) ? sanitize_textarea_field( wp_unslash( $_POST['start_body'] ) ) : '',
			'booking_enabled'   => ! empty( $_POST['booking_enabled'] ),
			'booking_text'      => isset( $_POST['booking_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['booking_text'] ) ) : '',
			'booking_url'       => isset( $_POST['booking_url'] ) ? tattva_sanitize_external_url( wp_unslash( $_POST['booking_url'] ) ) : '',
			'booking_cta_label' => isset( $_POST['booking_cta_label'] ) ? sanitize_text_field( wp_unslash( $_POST['booking_cta_label'] ) ) : 'Consultar disponibilidad',
			'schedules_enabled' => ! empty( $_POST['schedules_enabled'] ),
			'schedules'         => $schedules,
			'pricing_enabled'   => ! empty( $_POST['pricing_enabled'] ),
			'pricing'           => $pricing,
		);
		update_option( 'tattva_clases_info_options', $clases_info, true );

	} elseif ( 'contacto' === $tab ) {
		if ( isset( $_POST['tattva_whatsapp_number'] ) ) {
			set_theme_mod( 'tattva_whatsapp_number', tattva_sanitize_phone( wp_unslash( $_POST['tattva_whatsapp_number'] ) ) );
		}
		if ( isset( $_POST['tattva_contact_email'] ) ) {
			set_theme_mod( 'tattva_contact_email', sanitize_email( wp_unslash( $_POST['tattva_contact_email'] ) ) );
		}
		foreach ( array( 'tattva_social_instagram', 'tattva_social_facebook', 'tattva_social_youtube', 'tattva_social_linkedin' ) as $mod ) {
			if ( isset( $_POST[ $mod ] ) ) {
				set_theme_mod( $mod, tattva_sanitize_external_url( wp_unslash( $_POST[ $mod ] ) ) );
			}
		}
		set_theme_mod( 'tattva_enable_preloader', ! empty( $_POST['tattva_enable_preloader'] ) );
		if ( isset( $_POST['tattva_entry_button_label'] ) ) {
			set_theme_mod( 'tattva_entry_button_label', sanitize_text_field( wp_unslash( $_POST['tattva_entry_button_label'] ) ) );
		}
		if ( isset( $_POST['tattva_entry_lineage_label'] ) ) {
			set_theme_mod( 'tattva_entry_lineage_label', sanitize_text_field( wp_unslash( $_POST['tattva_entry_lineage_label'] ) ) );
		}
		if ( isset( $_POST['tattva_hero_eyebrow'] ) ) {
			set_theme_mod( 'tattva_hero_eyebrow', sanitize_text_field( wp_unslash( $_POST['tattva_hero_eyebrow'] ) ) );
		}
		if ( isset( $_POST['tattva_hero_title'] ) ) {
			set_theme_mod( 'tattva_hero_title', sanitize_text_field( wp_unslash( $_POST['tattva_hero_title'] ) ) );
		}
		if ( isset( $_POST['tattva_hero_subtitle'] ) ) {
			set_theme_mod( 'tattva_hero_subtitle', sanitize_textarea_field( wp_unslash( $_POST['tattva_hero_subtitle'] ) ) );
		}

	} elseif ( 'confianza' === $tab ) {
		$faqs = array();
		if ( ! empty( $_POST['faq_q'] ) && is_array( $_POST['faq_q'] ) ) {
			$qs = array_map( 'sanitize_text_field', wp_unslash( $_POST['faq_q'] ) );
			$as = isset( $_POST['faq_a'] ) ? array_map( 'sanitize_textarea_field', wp_unslash( (array) $_POST['faq_a'] ) ) : array();
			foreach ( $qs as $i => $q ) {
				$a = isset( $as[ $i ] ) ? trim( $as[ $i ] ) : '';
				if ( '' !== trim( $q ) && '' !== $a ) {
					$faqs[] = array(
						'q' => trim( $q ),
						'a' => $a,
					);
				}
			}
		}

		$testimonials = array();
		if ( ! empty( $_POST['test_quote'] ) && is_array( $_POST['test_quote'] ) ) {
			$quotes   = array_map( 'sanitize_textarea_field', wp_unslash( $_POST['test_quote'] ) );
			$authors  = isset( $_POST['test_author'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['test_author'] ) ) : array();
			$contexts = isset( $_POST['test_context'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['test_context'] ) ) : array();
			foreach ( $quotes as $i => $quote ) {
				if ( '' !== trim( $quote ) ) {
					$testimonials[] = array(
						'quote'   => trim( $quote ),
						'author'  => isset( $authors[ $i ] ) ? trim( $authors[ $i ] ) : '',
						'context' => isset( $contexts[ $i ] ) ? trim( $contexts[ $i ] ) : '',
					);
				}
			}
		}

		$confianza = array(
			'faq_enabled'          => ! empty( $_POST['faq_enabled'] ),
			'faqs'                 => $faqs,
			'testimonials_enabled' => ! empty( $_POST['testimonials_enabled'] ),
			'testimonials'         => $testimonials,
			'policy_privacy_page'  => isset( $_POST['policy_privacy_page'] ) ? absint( $_POST['policy_privacy_page'] ) : 0,
			'policy_terms_page'    => isset( $_POST['policy_terms_page'] ) ? absint( $_POST['policy_terms_page'] ) : 0,
			'policy_refunds_page'  => isset( $_POST['policy_refunds_page'] ) ? absint( $_POST['policy_refunds_page'] ) : 0,
			'policy_health_page'   => isset( $_POST['policy_health_page'] ) ? absint( $_POST['policy_health_page'] ) : 0,
		);
		update_option( 'tattva_confianza_options', $confianza, true );
	}

	tattva_purge_site_cache( 'panel settings saved: ' . $tab );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'    => 'tattva-shala-panel',
				'tab'     => $tab,
				'updated' => '1',
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_tattva_save_panel_settings', 'tattva_handle_save_panel_settings' );

/**
 * Renderiza el panel de gestión con pestañas limpias, ayudas y vista previa.
 */
function tattva_render_admin_panel_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'sede';
	if ( ! in_array( $active_tab, array( 'sede', 'clases_info', 'contacto', 'confianza' ), true ) ) {
		$active_tab = 'sede';
	}
	$updated = ! empty( $_GET['updated'] );

	$tabs = array(
		'sede'        => __( 'Sede Guayaquil', 'tattva-shala' ),
		'clases_info' => __( 'Clases, Horarios, Tarifas y Principiantes', 'tattva-shala' ),
		'contacto'    => __( 'Redes, Contacto y Pantalla de Entrada', 'tattva-shala' ),
		'confianza'   => __( 'FAQ, Testimonios y Políticas', 'tattva-shala' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Tattva Shala — Gestión Editorial y Operativa', 'tattva-shala' ); ?></h1>
		<p class="description">
			<?php esc_html_e( 'Administra desde aquí la sede, horarios, tarifas, textos para principiantes, redes, pantalla de entrada y políticas sin editar código. Ninguna sección incompleta o en borrador se muestra al público.', 'tattva-shala' ); ?>
		</p>

		<?php if ( $updated ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Cambios guardados y caché actualizada.', 'tattva-shala' ); ?></p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper" style="margin-top:16px;">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a
					href="<?php echo esc_url( add_query_arg( array( 'page' => 'tattva-shala-panel', 'tab' => $slug ), admin_url( 'admin.php' ) ) ); ?>"
					class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>"
				>
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div style="margin-top:12px;padding:12px 16px;background:#fff;border:1px solid #dcdcde;display:flex;flex-wrap:wrap;gap:14px;align-items:center;">
			<strong><?php esc_html_e( 'Accesos rápidos de contenido:', 'tattva-shala' ); ?></strong>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=disciplina_shala' ) ); ?>"><?php esc_html_e( 'Disciplinas', 'tattva-shala' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=instructor_shala' ) ); ?>"><?php esc_html_e( 'Instructores', 'tattva-shala' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=inmersion_shala' ) ); ?>"><?php esc_html_e( 'Inmersiones & Rutas', 'tattva-shala' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=clase_shala' ) ); ?>"><?php esc_html_e( 'Clases en Video', 'tattva-shala' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=libro_fuente' ) ); ?>"><?php esc_html_e( 'Biblioteca Shala', 'tattva-shala' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><?php esc_html_e( 'Bitácora (Entradas)', 'tattva-shala' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" style="margin-left:auto;"><?php esc_html_e( 'Ver sitio en vivo ↗', 'tattva-shala' ); ?></a>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:20px;max-width:980px;">
			<input type="hidden" name="action" value="tattva_save_panel_settings">
			<input type="hidden" name="tattva_tab" value="<?php echo esc_attr( $active_tab ); ?>">
			<?php wp_nonce_field( 'tattva_save_panel_action', 'tattva_panel_nonce' ); ?>

			<?php if ( 'sede' === $active_tab ) : ?>
				<?php $sede = tattva_get_sede_settings(); ?>
				<div style="background:#fff;border:1px solid #dcdcde;padding:16px 20px;margin-bottom:18px;">
					<strong><?php esc_html_e( 'Estado público actual:', 'tattva-shala' ); ?></strong>
					<?php if ( $sede['enabled'] ) : ?>
						<span style="color:#1b6e35;font-weight:600;"><?php esc_html_e( 'Habilitada — visible en portada, pie de página y SEO local.', 'tattva-shala' ); ?></span>
					<?php else : ?>
						<span style="color:#86552E;font-weight:600;"><?php esc_html_e( 'Oculta (borrador) — la web no afirma sede física abierta ni dirección en Guayaquil.', 'tattva-shala' ); ?></span>
					<?php endif; ?>
				</div>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Habilitar Sede Guayaquil', 'tattva-shala' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="sede_enabled" value="1" <?php checked( $sede['enabled'] ); ?>>
								<?php esc_html_e( 'Mostrar la información de la sede física en Guayaquil en la web y en los datos estructurados locales', 'tattva-shala' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Mientras permanezca desactivado, puedes completar estos campos con calma sin publicarlos.', 'tattva-shala' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="sede_public_name"><?php esc_html_e( 'Nombre público de la sede', 'tattva-shala' ); ?></label></th>
						<td><input type="text" id="sede_public_name" name="sede_public_name" value="<?php echo esc_attr( $sede['public_name'] ); ?>" class="regular-text" placeholder="Tattva Shala · Guayaquil"></td>
					</tr>
					<tr>
						<th><label for="sede_address_sector"><?php esc_html_e( 'Dirección o sector', 'tattva-shala' ); ?></label></th>
						<td>
							<input type="text" id="sede_address_sector" name="sede_address_sector" value="<?php echo esc_attr( $sede['address_sector'] ); ?>" class="large-text" placeholder="Ej. Urdesa Central / Calle y referencia">
							<p class="description"><?php esc_html_e( 'Puede ser solo el sector si prefieres entregar la dirección exacta al confirmar la reserva.', 'tattva-shala' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="sede_postal_code"><?php esc_html_e( 'Código postal (opcional)', 'tattva-shala' ); ?></label></th>
						<td><input type="text" id="sede_postal_code" name="sede_postal_code" value="<?php echo esc_attr( $sede['postal_code'] ); ?>" class="small-text" placeholder="090511"></td>
					</tr>
					<tr>
						<th><label for="sede_maps_url"><?php esc_html_e( 'Enlace a Google Maps (opcional)', 'tattva-shala' ); ?></label></th>
						<td><input type="url" id="sede_maps_url" name="sede_maps_url" value="<?php echo esc_url( $sede['maps_url'] ); ?>" class="large-text" placeholder="https://maps.google.com/..."></td>
					</tr>
					<tr>
						<th><label for="sede_lat"><?php esc_html_e( 'Coordenadas opcionales (Latitud / Longitud)', 'tattva-shala' ); ?></label></th>
						<td>
							<input type="text" id="sede_lat" name="sede_lat" value="<?php echo esc_attr( $sede['lat'] ); ?>" class="small-text" placeholder="-2.1709">
							<input type="text" id="sede_lng" name="sede_lng" value="<?php echo esc_attr( $sede['lng'] ); ?>" class="small-text" placeholder="-79.9224">
							<p class="description"><?php esc_html_e( 'Usadas en el Schema local de Google Maps cuando la sede esté habilitada.', 'tattva-shala' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="sede_phone"><?php esc_html_e( 'Teléfono / WhatsApp de la sede (opcional)', 'tattva-shala' ); ?></label></th>
						<td><input type="text" id="sede_phone" name="sede_phone" value="<?php echo esc_attr( $sede['phone'] ); ?>" class="regular-text" placeholder="+593 ..."></td>
					</tr>
					<tr>
						<th><label for="sede_email"><?php esc_html_e( 'Correo de la sede (opcional)', 'tattva-shala' ); ?></label></th>
						<td><input type="email" id="sede_email" name="sede_email" value="<?php echo esc_attr( $sede['email'] ); ?>" class="regular-text" placeholder="hola@tudominio.com"></td>
					</tr>
					<tr>
						<th><label for="sede_hours_display"><?php esc_html_e( 'Horarios visibles de atención/práctica', 'tattva-shala' ); ?></label></th>
						<td><textarea id="sede_hours_display" name="sede_hours_display" rows="3" class="large-text" placeholder="Ej. Lunes a Viernes · 06:00 – 09:00 y 18:00 – 20:00"><?php echo esc_textarea( $sede['hours_display'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="sede_hours_schema"><?php esc_html_e( 'Horario estructurado para Google (opcional)', 'tattva-shala' ); ?></label></th>
						<td>
							<input type="text" id="sede_hours_schema" name="sede_hours_schema" value="<?php echo esc_attr( $sede['hours_schema'] ); ?>" class="regular-text" placeholder="Mo-Fr 06:00-09:00, Sa 08:00-10:00">
							<p class="description"><?php esc_html_e( 'Formato Schema.org: Mo, Tu, We, Th, Fr, Sa, Su.', 'tattva-shala' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="sede_directions"><?php esc_html_e( 'Indicaciones de llegada (opcional)', 'tattva-shala' ); ?></label></th>
						<td><textarea id="sede_directions" name="sede_directions" rows="3" class="large-text"><?php echo esc_textarea( $sede['directions'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="sede_practical_notes"><?php esc_html_e( 'Datos prácticos (estacionamiento, qué llevar, aforo)', 'tattva-shala' ); ?></label></th>
						<td><textarea id="sede_practical_notes" name="sede_practical_notes" rows="3" class="large-text"><?php echo esc_textarea( $sede['practical_notes'] ); ?></textarea></td>
					</tr>
				</table>

			<?php elseif ( 'clases_info' === $active_tab ) : ?>
				<?php
				$ci        = tattva_get_clases_info_settings();
				$schedules = ! empty( $ci['schedules'] ) ? $ci['schedules'] : array();
				$pricing   = ! empty( $ci['pricing'] ) ? $ci['pricing'] : array();
				// Garantizar al menos 3 filas editables listas para llenar.
				while ( count( $schedules ) < 4 ) {
					$schedules[] = array( 'day' => '', 'time' => '', 'discipline' => '', 'modality' => '', 'level' => '' );
				}
				while ( count( $pricing ) < 3 ) {
					$pricing[] = array( 'name' => '', 'amount' => '', 'detail' => '' );
				}
				?>
				<h2><?php esc_html_e( '1. Información para principiantes y cómo empezar (Borradores editables)', 'tattva-shala' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Incluyen textos de muestra en estado BORRADOR (desactivados). Revisa, corrige cualquier dato operativo y marca «Publicar» solo cuando estén aprobados.', 'tattva-shala' ); ?></p>

				<table class="form-table" role="presentation">
					<tr>
						<th><?php esc_html_e( 'Bloque «Para principiantes»', 'tattva-shala' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="beginners_enabled" value="1" <?php checked( ! empty( $ci['beginners_enabled'] ) ); ?>>
								<strong><?php esc_html_e( 'Publicar en la web', 'tattva-shala' ); ?></strong>
								<?php if ( empty( $ci['beginners_enabled'] ) ) : ?>
									<span style="color:#86552E;">(Borrador — oculto al público)</span>
								<?php endif; ?>
							</label>
							<p style="margin-top:8px;">
								<input type="text" name="beginners_title" value="<?php echo esc_attr( $ci['beginners_title'] ); ?>" class="regular-text" placeholder="Para principiantes">
							</p>
							<p style="margin-top:8px;">
								<textarea name="beginners_body" rows="5" class="large-text"><?php echo esc_textarea( $ci['beginners_body'] ); ?></textarea>
							</p>
						</td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Bloque «Cómo empezar»', 'tattva-shala' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="start_enabled" value="1" <?php checked( ! empty( $ci['start_enabled'] ) ); ?>>
								<strong><?php esc_html_e( 'Publicar en la web', 'tattva-shala' ); ?></strong>
								<?php if ( empty( $ci['start_enabled'] ) ) : ?>
									<span style="color:#86552E;">(Borrador — oculto al público)</span>
								<?php endif; ?>
							</label>
							<p style="margin-top:8px;">
								<input type="text" name="start_title" value="<?php echo esc_attr( $ci['start_title'] ); ?>" class="regular-text" placeholder="Cómo empezar">
							</p>
							<p style="margin-top:8px;">
								<textarea name="start_body" rows="5" class="large-text"><?php echo esc_textarea( $ci['start_body'] ); ?></textarea>
							</p>
						</td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Forma de reservar', 'tattva-shala' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="booking_enabled" value="1" <?php checked( ! empty( $ci['booking_enabled'] ) ); ?>>
								<strong><?php esc_html_e( 'Publicar bloque de reservas', 'tattva-shala' ); ?></strong>
							</label>
							<p style="margin-top:8px;">
								<textarea name="booking_text" rows="3" class="large-text" placeholder="Explica el proceso de inscripción o coordinación de clases..."><?php echo esc_textarea( $ci['booking_text'] ); ?></textarea>
							</p>
							<p style="margin-top:8px;">
								<input type="url" name="booking_url" value="<?php echo esc_url( $ci['booking_url'] ); ?>" class="large-text" placeholder="URL opcional de formulario o calendario (si lo dejas vacío usa WhatsApp si está configurado)">
							</p>
							<p style="margin-top:8px;">
								<input type="text" name="booking_cta_label" value="<?php echo esc_attr( $ci['booking_cta_label'] ); ?>" class="regular-text" placeholder="Consultar disponibilidad">
							</p>
						</td>
					</tr>
				</table>

				<hr>
				<h2><?php esc_html_e( '2. Tabla de horarios (opcional)', 'tattva-shala' ); ?></h2>
				<p>
					<label>
						<input type="checkbox" name="schedules_enabled" value="1" <?php checked( ! empty( $ci['schedules_enabled'] ) ); ?>>
						<strong><?php esc_html_e( 'Publicar tabla de horarios en la web', 'tattva-shala' ); ?></strong>
					</label>
				</p>
				<table class="widefat striped" style="margin-top:10px;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Día(s)', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Horario', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Disciplina', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Modalidad', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Nivel', 'tattva-shala' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $schedules as $row ) : ?>
							<tr>
								<td><input type="text" name="sched_day[]" value="<?php echo esc_attr( $row['day'] ); ?>" class="regular-text" style="width:100%;" placeholder="Lun y Mié"></td>
								<td><input type="text" name="sched_time[]" value="<?php echo esc_attr( $row['time'] ); ?>" class="regular-text" style="width:100%;" placeholder="06:30 – 08:00"></td>
								<td><input type="text" name="sched_discipline[]" value="<?php echo esc_attr( $row['discipline'] ); ?>" class="regular-text" style="width:100%;" placeholder="Ghosh Yoga · secuencia 26+2"></td>
								<td><input type="text" name="sched_modality[]" value="<?php echo esc_attr( $row['modality'] ); ?>" class="regular-text" style="width:100%;" placeholder="Presencial / Online"></td>
								<td><input type="text" name="sched_level[]" value="<?php echo esc_attr( $row['level'] ); ?>" class="regular-text" style="width:100%;" placeholder="Todos los niveles"></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p class="description"><?php esc_html_e( 'Las filas vacías se ignoran. Al guardar con filas llenas, se añaden automáticamente más espacios vacíos si necesitas ampliar.', 'tattva-shala' ); ?></p>

				<hr style="margin-top:24px;">
				<h2><?php esc_html_e( '3. Tarifas y planes (opcional)', 'tattva-shala' ); ?></h2>
				<p>
					<label>
						<input type="checkbox" name="pricing_enabled" value="1" <?php checked( ! empty( $ci['pricing_enabled'] ) ); ?>>
						<strong><?php esc_html_e( 'Publicar bloque de tarifas en la web', 'tattva-shala' ); ?></strong>
					</label>
				</p>
				<table class="widefat striped" style="margin-top:10px;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Plan o modalidad', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Precio', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Detalle / frecuencia', 'tattva-shala' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $pricing as $row ) : ?>
							<tr>
								<td><input type="text" name="price_name[]" value="<?php echo esc_attr( $row['name'] ); ?>" class="regular-text" style="width:100%;" placeholder="Ej. Clase suelta / Mensualidad"></td>
								<td><input type="text" name="price_amount[]" value="<?php echo esc_attr( $row['amount'] ); ?>" class="regular-text" style="width:100%;" placeholder="Ej. USD $..."></td>
								<td><input type="text" name="price_detail[]" value="<?php echo esc_attr( $row['detail'] ); ?>" class="regular-text" style="width:100%;" placeholder="Ej. 3 sesiones por semana"></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

			<?php elseif ( 'contacto' === $active_tab ) : ?>
				<?php
				$wa_num        = tattva_get_whatsapp_number();
				$contact_email = get_theme_mod( 'tattva_contact_email', '' );
				$ig            = get_theme_mod( 'tattva_social_instagram', '' );
				$fb            = get_theme_mod( 'tattva_social_facebook', '' );
				$yt            = get_theme_mod( 'tattva_social_youtube', '' );
				$li            = get_theme_mod( 'tattva_social_linkedin', '' );
				$entry_on      = (bool) get_theme_mod( 'tattva_enable_preloader', true );
				$entry_btn     = get_theme_mod( 'tattva_entry_button_label', 'Entrar' );
				$entry_lin     = get_theme_mod( 'tattva_entry_lineage_label', 'Yoga Sūtra I.2 · En honor a Śiva, Ādi Yogī' );
				$hero_eyebrow  = get_theme_mod( 'tattva_hero_eyebrow', '' );
				$hero_title    = get_theme_mod( 'tattva_hero_title', '' );
				$hero_subtitle = get_theme_mod( 'tattva_hero_subtitle', '' );
				?>
				<h2><?php esc_html_e( 'Contacto y Redes Sociales', 'tattva-shala' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Sincronizado con Apariencia → Personalizar. Si dejas una red vacía (por ejemplo Facebook), no se mostrará en la web ni en el Schema.', 'tattva-shala' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="tattva_whatsapp_number"><?php esc_html_e( 'WhatsApp oficial (código país + número)', 'tattva-shala' ); ?></label></th>
						<td>
							<input type="text" id="tattva_whatsapp_number" name="tattva_whatsapp_number" value="<?php echo esc_attr( $wa_num ); ?>" class="regular-text" placeholder="593991234567">
							<p class="description"><?php esc_html_e( 'Solo dígitos, sin signos ni espacios. Si está vacío, no se muestran enlaces ficticios de WhatsApp.', 'tattva-shala' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="tattva_contact_email"><?php esc_html_e( 'Correo público de contacto (opcional)', 'tattva-shala' ); ?></label></th>
						<td><input type="email" id="tattva_contact_email" name="tattva_contact_email" value="<?php echo esc_attr( $contact_email ); ?>" class="regular-text" placeholder="contacto@tudominio.com"></td>
					</tr>
					<tr>
						<th><label for="tattva_social_instagram"><?php esc_html_e( 'Instagram (URL completa)', 'tattva-shala' ); ?></label></th>
						<td><input type="url" id="tattva_social_instagram" name="tattva_social_instagram" value="<?php echo esc_url( $ig ); ?>" class="large-text" placeholder="https://www.instagram.com/..."></td>
					</tr>
					<tr>
						<th><label for="tattva_social_facebook"><?php esc_html_e( 'Facebook (URL completa)', 'tattva-shala' ); ?></label></th>
						<td>
							<input type="url" id="tattva_social_facebook" name="tattva_social_facebook" value="<?php echo esc_url( $fb ); ?>" class="large-text" placeholder="https://www.facebook.com/...">
							<p class="description"><?php esc_html_e( 'Mientras permanezca vacío, no aparece ningún enlace de Facebook en el pie de página.', 'tattva-shala' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="tattva_social_youtube"><?php esc_html_e( 'YouTube (URL del canal)', 'tattva-shala' ); ?></label></th>
						<td><input type="url" id="tattva_social_youtube" name="tattva_social_youtube" value="<?php echo esc_url( $yt ); ?>" class="large-text" placeholder="https://www.youtube.com/..."></td>
					</tr>
					<tr>
						<th><label for="tattva_social_linkedin"><?php esc_html_e( 'LinkedIn (URL completa)', 'tattva-shala' ); ?></label></th>
						<td><input type="url" id="tattva_social_linkedin" name="tattva_social_linkedin" value="<?php echo esc_url( $li ); ?>" class="large-text" placeholder="https://www.linkedin.com/in/..."></td>
					</tr>
				</table>

				<hr>
				<h2><?php esc_html_e( 'Pantalla de Entrada de la Portada', 'tattva-shala' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th><?php esc_html_e( 'Activar pantalla de entrada', 'tattva-shala' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="tattva_enable_preloader" value="1" <?php checked( $entry_on ); ?>>
								<?php esc_html_e( 'Mostrar pantalla de entrada sánscrita una sola vez al iniciar nueva sesión (acceso inmediato al pulsar Entrar)', 'tattva-shala' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th><label for="tattva_entry_button_label"><?php esc_html_e( 'Texto del botón de acceso', 'tattva-shala' ); ?></label></th>
						<td><input type="text" id="tattva_entry_button_label" name="tattva_entry_button_label" value="<?php echo esc_attr( $entry_btn ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="tattva_entry_lineage_label"><?php esc_html_e( 'Línea inferior de la pantalla de entrada', 'tattva-shala' ); ?></label></th>
						<td><input type="text" id="tattva_entry_lineage_label" name="tattva_entry_lineage_label" value="<?php echo esc_attr( $entry_lin ); ?>" class="large-text"></td>
					</tr>
				</table>

				<hr>
				<h2><?php esc_html_e( 'Textos Principales de la Portada (Opcionales)', 'tattva-shala' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Si los dejas vacíos, se usan los textos editoriales por defecto del tema.', 'tattva-shala' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="tattva_hero_eyebrow"><?php esc_html_e( 'Línea superior (Eyebrow)', 'tattva-shala' ); ?></label></th>
						<td><input type="text" id="tattva_hero_eyebrow" name="tattva_hero_eyebrow" value="<?php echo esc_attr( $hero_eyebrow ); ?>" class="large-text" placeholder="Yoga Tradicional · Inmersiones Itinerantes · Linaje Clásico"></td>
					</tr>
					<tr>
						<th><label for="tattva_hero_title"><?php esc_html_e( 'Titular principal (H1)', 'tattva-shala' ); ?></label></th>
						<td><input type="text" id="tattva_hero_title" name="tattva_hero_title" value="<?php echo esc_attr( $hero_title ); ?>" class="large-text" placeholder="Rigor técnico, biomecánica y práctica real."></td>
					</tr>
					<tr>
						<th><label for="tattva_hero_subtitle"><?php esc_html_e( 'Descripción del Hero', 'tattva-shala' ); ?></label></th>
						<td><textarea id="tattva_hero_subtitle" name="tattva_hero_subtitle" rows="3" class="large-text"><?php echo esc_textarea( $hero_subtitle ); ?></textarea></td>
					</tr>
				</table>

			<?php elseif ( 'confianza' === $active_tab ) : ?>
				<?php
				$conf  = tattva_get_confianza_settings();
				$faqs  = ! empty( $conf['faqs'] ) ? $conf['faqs'] : array();
				$tests = ! empty( $conf['testimonials'] ) ? $conf['testimonials'] : array();
				while ( count( $faqs ) < 4 ) {
					$faqs[] = array( 'q' => '', 'a' => '' );
				}
				while ( count( $tests ) < 3 ) {
					$tests[] = array( 'author' => '', 'context' => '', 'quote' => '' );
				}
				?>
				<h2><?php esc_html_e( '1. Preguntas Frecuentes (FAQ)', 'tattva-shala' ); ?></h2>
				<p>
					<label>
						<input type="checkbox" name="faq_enabled" value="1" <?php checked( ! empty( $conf['faq_enabled'] ) ); ?>>
						<strong><?php esc_html_e( 'Publicar sección de Preguntas Frecuentes (y emitir Schema FAQPage)', 'tattva-shala' ); ?></strong>
					</label>
				</p>
				<table class="widefat striped" style="margin-top:10px;">
					<thead>
						<tr>
							<th style="width:38%;"><?php esc_html_e( 'Pregunta', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Respuesta', 'tattva-shala' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $faqs as $f ) : ?>
							<tr>
								<td><input type="text" name="faq_q[]" value="<?php echo esc_attr( $f['q'] ); ?>" style="width:100%;" placeholder="Ej. ¿Necesito experiencia previa para comenzar?"></td>
								<td><textarea name="faq_a[]" rows="2" style="width:100%;" placeholder="Respuesta clara y verificada..."><?php echo esc_textarea( $f['a'] ); ?></textarea></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<hr style="margin-top:24px;">
				<h2><?php esc_html_e( '2. Testimonios de alumnos e inmersiones', 'tattva-shala' ); ?></h2>
				<p>
					<label>
						<input type="checkbox" name="testimonials_enabled" value="1" <?php checked( ! empty( $conf['testimonials_enabled'] ) ); ?>>
						<strong><?php esc_html_e( 'Publicar testimonios en la portada', 'tattva-shala' ); ?></strong>
					</label>
				</p>
				<table class="widefat striped" style="margin-top:10px;">
					<thead>
						<tr>
							<th style="width:22%;"><?php esc_html_e( 'Nombre', 'tattva-shala' ); ?></th>
							<th style="width:24%;"><?php esc_html_e( 'Contexto (opcional)', 'tattva-shala' ); ?></th>
							<th><?php esc_html_e( 'Testimonio real', 'tattva-shala' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $tests as $t ) : ?>
							<tr>
								<td><input type="text" name="test_author[]" value="<?php echo esc_attr( $t['author'] ); ?>" style="width:100%;"></td>
								<td><input type="text" name="test_context[]" value="<?php echo esc_attr( $t['context'] ); ?>" style="width:100%;" placeholder="Ej. Práctica 1 a 1 / Inmersión"></td>
								<td><textarea name="test_quote[]" rows="2" style="width:100%;"><?php echo esc_textarea( $t['quote'] ); ?></textarea></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<hr style="margin-top:24px;">
				<h2><?php esc_html_e( '3. Páginas Legales y Políticas (Pie de página)', 'tattva-shala' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Crea cada página en Páginas → Añadir nueva (en borrador mientras la revisas) y selecciónala aquí. Solo se enlazan en el pie de página cuando estén en estado Publicado.', 'tattva-shala' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					$policy_fields = array(
						'policy_privacy_page' => __( 'Política de Privacidad', 'tattva-shala' ),
						'policy_terms_page'   => __( 'Términos y Condiciones', 'tattva-shala' ),
						'policy_refunds_page' => __( 'Política de Reembolsos y Cancelaciones', 'tattva-shala' ),
						'policy_health_page'  => __( 'Aviso de Salud y Responsabilidad en Práctica', 'tattva-shala' ),
					);
					foreach ( $policy_fields as $field_name => $label ) :
						?>
						<tr>
							<th><label for="<?php echo esc_attr( $field_name ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td>
								<?php
								wp_dropdown_pages(
									array(
										'name'              => $field_name,
										'id'                => $field_name,
										'selected'          => absint( $conf[ $field_name ] ),
										'show_option_none'  => __( '— No mostrar todavía —', 'tattva-shala' ),
										'option_none_value' => '0',
										'post_status'       => array( 'publish', 'draft' ),
									)
								);
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endif; ?>

			<?php submit_button( __( 'Guardar cambios', 'tattva-shala' ) ); ?>
		</form>
	</div>
	<?php
}