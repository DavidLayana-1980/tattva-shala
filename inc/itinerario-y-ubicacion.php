<?php
/**
 * Módulo de Inmersiones, Páginas Individuales Opcionales y Geolocalizador Itinerante
 * - CPT inmersion_shala: permite crear borradores y habilitar página individual (/inmersiones/slug/) solo cuando esté completa.
 * - Archivo histórico automático por fecha con purga de LiteSpeed Cache (al guardar y chequeo diario).
 * - Geolocalizador itinerante no bloqueante (WP-Cron en segundo plano + botón manual) con IP confiable.
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================================
 * 1. CPT: inmersion_shala — Inmersiones Activas, Páginas Propias y Archivo
 * =========================================================================
 */
function tattva_register_inmersion_cpt() {
	$labels = array(
		'name'               => __( 'Inmersiones & Rutas', 'tattva-shala' ),
		'singular_name'      => __( 'Inmersión / Ruta', 'tattva-shala' ),
		'menu_name'          => __( 'Inmersiones & Rutas', 'tattva-shala' ),
		'add_new'            => __( 'Nueva Inmersión', 'tattva-shala' ),
		'add_new_item'       => __( 'Añadir nueva inmersión o retiro', 'tattva-shala' ),
		'edit_item'          => __( 'Editar inmersión', 'tattva-shala' ),
		'new_item'           => __( 'Nueva inmersión', 'tattva-shala' ),
		'view_item'          => __( 'Ver página de inmersión', 'tattva-shala' ),
		'search_items'       => __( 'Buscar inmersiones', 'tattva-shala' ),
		'not_found'          => __( 'Aún no hay inmersiones registradas.', 'tattva-shala' ),
		'not_found_in_trash' => __( 'No hay inmersiones en la papelera.', 'tattva-shala' ),
	);

	register_post_type(
		'inmersion_shala',
		array(
			'labels'              => $labels,
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 7,
			'menu_icon'           => 'dashicons-location-alt',
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'has_archive'         => false,
			'rewrite'             => array(
				'slug'       => 'inmersiones',
				'with_front' => false,
			),
			'exclude_from_search' => false,
		)
	);

	// Refrescar reglas de enlaces permanentes una sola vez al actualizar la versión del tema.
	if ( get_option( 'tattva_rewrite_version' ) !== TATTVA_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'tattva_rewrite_version', TATTVA_VERSION, true );
	}
}
add_action( 'init', 'tattva_register_inmersion_cpt' );

/**
 * Comprueba si una inmersión tiene habilitada y lista su página individual pública.
 */
function tattva_inmersion_has_public_page( $post_id ) {
	if ( 'publish' !== get_post_status( $post_id ) ) {
		return false;
	}
	return '1' === (string) get_post_meta( $post_id, '_tattva_imm_enable_single', true );
}

/**
 * Evita publicar páginas individuales vacías o no habilitadas de inmersion_shala.
 */
function tattva_guard_inmersion_single_page() {
	if ( ! is_singular( 'inmersion_shala' ) ) {
		return;
	}
	if ( current_user_can( 'edit_posts' ) ) {
		return;
	}
	$post_id = get_queried_object_id();
	if ( ! tattva_inmersion_has_public_page( $post_id ) ) {
		wp_safe_redirect( home_url( '/#en-ruta' ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'tattva_guard_inmersion_single_page' );

/**
 * Meta Boxes nativos de Inmersiones (Operativa, Página Individual y Archivo Histórico).
 */
function tattva_register_inmersion_metaboxes() {
	add_meta_box(
		'tattva_inmersion_operativa_meta',
		__( 'Fechas, Ubicación, Cupos y Página Individual', 'tattva-shala' ),
		'tattva_render_inmersion_operativa_metabox',
		'inmersion_shala',
		'normal',
		'high'
	);

	add_meta_box(
		'tattva_inmersion_detalles_meta',
		__( 'Detalles de la Experiencia (Para la página individual de la inmersión)', 'tattva-shala' ),
		'tattva_render_inmersion_detalles_metabox',
		'inmersion_shala',
		'normal',
		'default'
	);

	add_meta_box(
		'tattva_inmersion_archivo_meta',
		__( 'Archivo Histórico (Se muestra automáticamente al finalizar la fecha de término)', 'tattva-shala' ),
		'tattva_render_inmersion_archivo_metabox',
		'inmersion_shala',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'tattva_register_inmersion_metaboxes' );

function tattva_render_inmersion_operativa_metabox( $post ) {
	wp_nonce_field( 'tattva_save_inmersion_meta', 'tattva_inmersion_nonce' );

	$enable_single = '1' === (string) get_post_meta( $post->ID, '_tattva_imm_enable_single', true );
	$location      = get_post_meta( $post->ID, '_tattva_imm_location', true );
	$start_date    = get_post_meta( $post->ID, '_tattva_imm_start_date', true );
	$end_date      = get_post_meta( $post->ID, '_tattva_imm_end_date', true );
	$date_label    = get_post_meta( $post->ID, '_tattva_imm_date_label', true );
	$spots_total   = get_post_meta( $post->ID, '_tattva_imm_spots_total', true );
	$spots_booked  = get_post_meta( $post->ID, '_tattva_imm_spots_booked', true );
	$cover_url     = get_post_meta( $post->ID, '_tattva_imm_cover_url', true );
	$wa_msg        = get_post_meta( $post->ID, '_tattva_imm_wa_msg', true );

	$spots_total  = '' !== $spots_total ? absint( $spots_total ) : 14;
	$spots_booked = '' !== $spots_booked ? absint( $spots_booked ) : 0;
	$preview      = ! empty( $cover_url ) ? tattva_normalize_external_image_url( $cover_url ) : get_the_post_thumbnail_url( $post->ID, 'medium' );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><?php esc_html_e( 'Página individual pública', 'tattva-shala' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="tattva_imm_enable_single" value="1" <?php checked( $enable_single ); ?>>
					<strong><?php esc_html_e( 'Habilitar página dedicada (/inmersiones/...)', 'tattva-shala' ); ?></strong>
				</label>
				<p class="description">Actívalo solo cuando la inmersión tenga descripción e información suficiente. Mientras esté desactivado (o la entrada en borrador), no se publicará una página vacía.</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_location"><?php esc_html_e( 'Ubicación (Ciudad / País)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_imm_location" name="tattva_imm_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" placeholder="Ej. Valle Sagrado, Perú"></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_start_date"><?php esc_html_e( 'Fecha de inicio', 'tattva-shala' ); ?></label></th>
			<td><input type="date" id="tattva_imm_start_date" name="tattva_imm_start_date" value="<?php echo esc_attr( $start_date ); ?>"></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_end_date"><?php esc_html_e( 'Fecha de finalización (automatiza el archivo)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="date" id="tattva_imm_end_date" name="tattva_imm_end_date" value="<?php echo esc_attr( $end_date ); ?>">
				<p class="description">Al pasar esta fecha, la inmersión migra automáticamente al bloque «Inmersiones Realizadas / Archivo».</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_date_label"><?php esc_html_e( 'Etiqueta editorial de fechas (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_imm_date_label" name="tattva_imm_date_label" value="<?php echo esc_attr( $date_label ); ?>" class="regular-text" placeholder="Si lo dejas vacío se formatea automáticamente"></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_spots_total"><?php esc_html_e( 'Cupo máximo total', 'tattva-shala' ); ?></label></th>
			<td><input type="number" min="1" max="200" id="tattva_imm_spots_total" name="tattva_imm_spots_total" value="<?php echo esc_attr( (string) $spots_total ); ?>" class="small-text"></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_spots_booked"><?php esc_html_e( 'Cupos inscritos / reservados', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="number" min="0" max="200" id="tattva_imm_spots_booked" name="tattva_imm_spots_booked" value="<?php echo esc_attr( (string) $spots_booked ); ?>" class="small-text">
				<p class="description">Cuando inscritos sea igual o mayor al cupo máximo, el botón de reserva se desactiva automáticamente mostrando «Cupo Completo».</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_cover_url"><?php esc_html_e( 'Fotografía principal HD (URL externa)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_imm_cover_url" name="tattva_imm_cover_url" value="<?php echo esc_url( $cover_url ); ?>" class="large-text" placeholder="https://drive.google.com/file/d/.../view o CDN">
				<?php if ( ! empty( $preview ) ) : ?>
					<div style="margin-top:10px;">
						<img src="<?php echo esc_url( $preview ); ?>" alt="" referrerpolicy="no-referrer" style="max-height:120px;width:auto;border:1px solid #dcdcde;padding:3px;background:#fff;">
					</div>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_wa_msg"><?php esc_html_e( 'Mensaje personalizado de WhatsApp (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_imm_wa_msg" name="tattva_imm_wa_msg" value="<?php echo esc_attr( $wa_msg ); ?>" class="large-text" placeholder="Hola David, deseo consultar cupo para esta inmersión."></td>
		</tr>
	</table>
	<?php
}

function tattva_render_inmersion_detalles_metabox( $post ) {
	$modality    = get_post_meta( $post->ID, '_tattva_imm_modality', true );
	$price       = get_post_meta( $post->ID, '_tattva_imm_price', true );
	$includes    = get_post_meta( $post->ID, '_tattva_imm_includes', true );
	$excludes    = get_post_meta( $post->ID, '_tattva_imm_excludes', true );
	$lodging     = get_post_meta( $post->ID, '_tattva_imm_lodging', true );
	$itinerary   = get_post_meta( $post->ID, '_tattva_imm_itinerary', true );
	$booking_url = get_post_meta( $post->ID, '_tattva_imm_booking_url', true );
	?>
	<p class="description">Todos los campos son opcionales; cualquier campo vacío se omite automáticamente en la página individual.</p>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_imm_modality"><?php esc_html_e( 'Enfoque / Nivel recomendado', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_imm_modality" name="tattva_imm_modality" value="<?php echo esc_attr( $modality ); ?>" class="regular-text" placeholder="Ej. Todos los niveles · Práctica intensiva"></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_price"><?php esc_html_e( 'Inversión / Tarifa (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="text" id="tattva_imm_price" name="tattva_imm_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" placeholder="Ej. USD $... (o dejar vacío)"></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_includes"><?php esc_html_e( 'Qué incluye (una línea por punto)', 'tattva-shala' ); ?></label></th>
			<td><textarea id="tattva_imm_includes" name="tattva_imm_includes" rows="4" class="large-text"><?php echo esc_textarea( $includes ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_excludes"><?php esc_html_e( 'Qué no incluye (una línea por punto)', 'tattva-shala' ); ?></label></th>
			<td><textarea id="tattva_imm_excludes" name="tattva_imm_excludes" rows="3" class="large-text"><?php echo esc_textarea( $excludes ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_lodging"><?php esc_html_e( 'Alojamiento y alimentación (opcional)', 'tattva-shala' ); ?></label></th>
			<td><textarea id="tattva_imm_lodging" name="tattva_imm_lodging" rows="3" class="large-text"><?php echo esc_textarea( $lodging ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_itinerary"><?php esc_html_e( 'Estructura diaria o itinerario (opcional)', 'tattva-shala' ); ?></label></th>
			<td><textarea id="tattva_imm_itinerary" name="tattva_imm_itinerary" rows="5" class="large-text"><?php echo esc_textarea( $itinerary ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_booking_url"><?php esc_html_e( 'Enlace externo de inscripción / pago (opcional)', 'tattva-shala' ); ?></label></th>
			<td><input type="url" id="tattva_imm_booking_url" name="tattva_imm_booking_url" value="<?php echo esc_url( $booking_url ); ?>" class="large-text" placeholder="Si lo dejas vacío se usa WhatsApp cuando esté configurado"></td>
		</tr>
	</table>
	<?php
}

function tattva_render_inmersion_archivo_metabox( $post ) {
	$chronicle    = get_post_meta( $post->ID, '_tattva_imm_chronicle', true );
	$thanks       = get_post_meta( $post->ID, '_tattva_imm_thanks', true );
	$gallery_urls = get_post_meta( $post->ID, '_tattva_imm_gallery_urls', true );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_imm_chronicle"><?php esc_html_e( 'Crónica textual de la inmersión', 'tattva-shala' ); ?></label></th>
			<td><textarea id="tattva_imm_chronicle" name="tattva_imm_chronicle" rows="5" class="large-text" placeholder="Relato sobrio de los días de práctica, condiciones del lugar, estudio y observaciones..."><?php echo esc_textarea( $chronicle ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_thanks"><?php esc_html_e( 'Agradecimientos y comunidad', 'tattva-shala' ); ?></label></th>
			<td><textarea id="tattva_imm_thanks" name="tattva_imm_thanks" rows="3" class="large-text"><?php echo esc_textarea( $thanks ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="tattva_imm_gallery_urls"><?php esc_html_e( 'Galería gráfica externa (una URL por línea)', 'tattva-shala' ); ?></label></th>
			<td>
				<textarea id="tattva_imm_gallery_urls" name="tattva_imm_gallery_urls" rows="5" class="large-text" placeholder="https://drive.google.com/file/d/.../view&#10;https://youtu.be/..."><?php echo esc_textarea( $gallery_urls ); ?></textarea>
				<p class="description">Admite hasta 6 enlaces externos (fotos HD de Google Drive / jsDelivr o videos de YouTube/Vimeo).</p>
			</td>
		</tr>
	</table>
	<?php
}

function tattva_sanitize_iso_date( $raw ) {
	$clean = sanitize_text_field( (string) $raw );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $clean ) ? $clean : '';
}

function tattva_save_inmersion_meta( $post_id ) {
	if ( ! isset( $_POST['tattva_inmersion_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tattva_inmersion_nonce'] ) ), 'tattva_save_inmersion_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_tattva_imm_enable_single', ! empty( $_POST['tattva_imm_enable_single'] ) ? '1' : '0' );

	$text_map = array(
		'tattva_imm_location'   => '_tattva_imm_location',
		'tattva_imm_date_label' => '_tattva_imm_date_label',
		'tattva_imm_wa_msg'     => '_tattva_imm_wa_msg',
		'tattva_imm_modality'   => '_tattva_imm_modality',
		'tattva_imm_price'      => '_tattva_imm_price',
	);
	foreach ( $text_map as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	$textarea_map = array(
		'tattva_imm_includes'  => '_tattva_imm_includes',
		'tattva_imm_excludes'  => '_tattva_imm_excludes',
		'tattva_imm_lodging'   => '_tattva_imm_lodging',
		'tattva_imm_itinerary' => '_tattva_imm_itinerary',
		'tattva_imm_chronicle' => '_tattva_imm_chronicle',
		'tattva_imm_thanks'    => '_tattva_imm_thanks',
	);
	foreach ( $textarea_map as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	if ( isset( $_POST['tattva_imm_start_date'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_start_date', tattva_sanitize_iso_date( wp_unslash( $_POST['tattva_imm_start_date'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_end_date'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_end_date', tattva_sanitize_iso_date( wp_unslash( $_POST['tattva_imm_end_date'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_spots_total'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_spots_total', max( 1, absint( $_POST['tattva_imm_spots_total'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_spots_booked'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_spots_booked', absint( $_POST['tattva_imm_spots_booked'] ) );
	}
	if ( isset( $_POST['tattva_imm_cover_url'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_cover_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_imm_cover_url'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_booking_url'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_booking_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_imm_booking_url'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_gallery_urls'] ) ) {
		$raw_lines   = preg_split( '/\r\n|\r|\n/', (string) wp_unslash( $_POST['tattva_imm_gallery_urls'] ) );
		$clean_lines = array();
		foreach ( $raw_lines as $line ) {
			$url = tattva_sanitize_external_url( $line );
			if ( '' !== $url ) {
				$clean_lines[] = $url;
			}
		}
		update_post_meta( $post_id, '_tattva_imm_gallery_urls', implode( "\n", array_slice( $clean_lines, 0, 6 ) ) );
	}

	if ( function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'inmersion saved' );
	}
}
add_action( 'save_post_inmersion_shala', 'tattva_save_inmersion_meta' );

function tattva_inmersion_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Inmersión', 'tattva-shala' ),
		'imm_location' => __( 'Ubicación', 'tattva-shala' ),
		'imm_dates'    => __( 'Fechas', 'tattva-shala' ),
		'imm_spots'    => __( 'Cupos', 'tattva-shala' ),
		'imm_page'     => __( 'Página propia', 'tattva-shala' ),
		'imm_status'   => __( 'Estado Automático', 'tattva-shala' ),
	);
}
add_filter( 'manage_inmersion_shala_posts_columns', 'tattva_inmersion_columns' );

function tattva_inmersion_column_content( $column, $post_id ) {
	$today        = current_time( 'Y-m-d' );
	$start        = get_post_meta( $post_id, '_tattva_imm_start_date', true );
	$end          = get_post_meta( $post_id, '_tattva_imm_end_date', true ) ?: $start;
	$spots_total  = max( 1, (int) ( get_post_meta( $post_id, '_tattva_imm_spots_total', true ) ?: 14 ) );
	$spots_booked = max( 0, (int) get_post_meta( $post_id, '_tattva_imm_spots_booked', true ) );
	$is_archived  = '' !== $end && $end < $today;
	$is_full      = $spots_booked >= $spots_total;

	if ( 'imm_location' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_tattva_imm_location', true ) ?: '—' );
	} elseif ( 'imm_dates' === $column ) {
		echo esc_html( tattva_format_inmersion_dates( $post_id ) );
	} elseif ( 'imm_spots' === $column ) {
		echo esc_html( $spots_booked . ' / ' . $spots_total );
	} elseif ( 'imm_page' === $column ) {
		echo tattva_inmersion_has_public_page( $post_id )
			? '<a href="' . esc_url( get_permalink( $post_id ) ) . '" target="_blank" rel="noopener noreferrer">Activa ↗</a>'
			: '<span style="color:#526670;">Oculta</span>';
	} elseif ( 'imm_status' === $column ) {
		if ( $is_archived ) {
			echo '<span style="color:#526670;">Archivo Histórico</span>';
		} elseif ( $is_full ) {
			echo '<strong style="color:#86552E;">Cupo Completo</strong>';
		} else {
			echo '<strong style="color:#1C2226;">Activa / Abierta</strong>';
		}
	}
}
add_action( 'manage_inmersion_shala_posts_custom_column', 'tattva_inmersion_column_content', 10, 2 );

function tattva_format_inmersion_dates( $post_id ) {
	$custom = get_post_meta( $post_id, '_tattva_imm_date_label', true );
	if ( ! empty( $custom ) ) {
		return $custom;
	}

	$start = get_post_meta( $post_id, '_tattva_imm_start_date', true );
	$end   = get_post_meta( $post_id, '_tattva_imm_end_date', true );

	if ( empty( $start ) && empty( $end ) ) {
		return __( 'Fechas por confirmar', 'tattva-shala' );
	}

	$start_ts = $start ? strtotime( $start ) : false;
	$end_ts   = $end ? strtotime( $end ) : false;

	if ( $start_ts && $end_ts && $start !== $end ) {
		return date_i18n( 'j M', $start_ts ) . ' – ' . date_i18n( 'j M, Y', $end_ts );
	}

	return date_i18n( 'j F, Y', $start_ts ?: $end_ts );
}

/**
 * Devuelve las inmersiones divididas en 'activas' y 'realizadas' (con memoización estática por petición).
 */
function tattva_get_inmersiones_split( $force_refresh = false ) {
	static $cached = null;
	if ( null !== $cached && ! $force_refresh ) {
		return $cached;
	}

	$today = current_time( 'Y-m-d' );

	$all_posts = get_posts(
		array(
			'post_type'      => 'inmersion_shala',
			'post_status'    => 'publish',
			'posts_per_page' => 40,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$activas    = array();
	$realizadas = array();
	$img_base   = get_template_directory_uri() . '/assets/images/';

	foreach ( $all_posts as $post ) {
		$pid          = $post->ID;
		$start_date   = get_post_meta( $pid, '_tattva_imm_start_date', true );
		$end_date     = get_post_meta( $pid, '_tattva_imm_end_date', true ) ?: $start_date;
		$spots_total  = max( 1, (int) ( get_post_meta( $pid, '_tattva_imm_spots_total', true ) ?: 14 ) );
		$spots_booked = max( 0, (int) get_post_meta( $pid, '_tattva_imm_spots_booked', true ) );
		$spots_avail  = max( 0, $spots_total - $spots_booked );
		$is_full      = $spots_booked >= $spots_total;
		$percent      = min( 100, (int) round( ( $spots_booked / $spots_total ) * 100 ) );
		$raw_cover    = get_post_meta( $pid, '_tattva_imm_cover_url', true );
		$cover_url    = ! empty( $raw_cover )
			? tattva_normalize_external_image_url( $raw_cover )
			: ( has_post_thumbnail( $pid ) ? (string) get_the_post_thumbnail_url( $pid, 'tattva-editorial-wide' ) : $img_base . 'valle-sagrado.jpg' );

		$gallery_raw  = (string) get_post_meta( $pid, '_tattva_imm_gallery_urls', true );
		$gallery_list = array_values(
			array_filter(
				array_map( 'tattva_sanitize_external_url', preg_split( '/\r\n|\r|\n/', $gallery_raw ) )
			)
		);

		$has_single = tattva_inmersion_has_public_page( $pid );

		$item = array(
			'id'            => $pid,
			'title'         => get_the_title( $pid ),
			'excerpt'       => has_excerpt( $pid ) ? get_the_excerpt( $pid ) : '',
			'location'      => get_post_meta( $pid, '_tattva_imm_location', true ) ?: 'Ruta Itinerante',
			'start_date'    => $start_date,
			'end_date'      => $end_date,
			'date_label'    => tattva_format_inmersion_dates( $pid ),
			'spots_total'   => $spots_total,
			'spots_booked'  => $spots_booked,
			'spots_avail'   => $spots_avail,
			'is_full'       => $is_full,
			'percent'       => $percent,
			'cover_url'     => $cover_url,
			'has_page'      => $has_single,
			'permalink'     => $has_single ? get_permalink( $pid ) : '',
			'booking_url'   => tattva_sanitize_external_url( get_post_meta( $pid, '_tattva_imm_booking_url', true ) ),
			'price'         => get_post_meta( $pid, '_tattva_imm_price', true ),
			'wa_msg'        => get_post_meta( $pid, '_tattva_imm_wa_msg', true ) ?: sprintf( 'Hola David, deseo consultar cupo para la inmersión «%s».', get_the_title( $pid ) ),
			'chronicle'     => get_post_meta( $pid, '_tattva_imm_chronicle', true ),
			'thanks'        => get_post_meta( $pid, '_tattva_imm_thanks', true ),
			'gallery'       => $gallery_list,
		);

		if ( '' !== $end_date && $end_date < $today ) {
			$realizadas[] = $item;
		} else {
			$activas[] = $item;
		}
	}

	usort(
		$activas,
		function ( $a, $b ) {
			$da = $a['start_date'] ?: '9999-12-31';
			$db = $b['start_date'] ?: '9999-12-31';
			return strcmp( $da, $db );
		}
	);

	usort(
		$realizadas,
		function ( $a, $b ) {
			return strcmp( $b['end_date'], $a['end_date'] );
		}
	);

	$cached = array(
		'activas'    => $activas,
		'realizadas' => $realizadas,
	);

	return $cached;
}

/**
 * Tarea diaria WP-Cron: purga LiteSpeed Cache el día que vence una inmersión
 * para que pase automáticamente a «Archivo Histórico» sin quedar en caché obsoleta.
 */
function tattva_schedule_daily_inmersion_cache_check() {
	if ( ! wp_next_scheduled( 'tattva_daily_inmersion_expiry_event' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'tattva_daily_inmersion_expiry_event' );
	}
}
add_action( 'init', 'tattva_schedule_daily_inmersion_cache_check' );

function tattva_run_daily_inmersion_expiry_check() {
	$today      = current_time( 'Y-m-d' );
	$last_check = (string) get_option( 'tattva_last_inmersion_expiry_check', '' );

	if ( $last_check === $today ) {
		return;
	}

	$expired_recently = get_posts(
		array(
			'post_type'      => 'inmersion_shala',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => '_tattva_imm_end_date',
					'value'   => $today,
					'compare' => '<',
					'type'    => 'DATE',
				),
				array(
					'key'     => '_tattva_imm_end_date',
					'value'   => '' !== $last_check ? $last_check : '1970-01-01',
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
		)
	);

	update_option( 'tattva_last_inmersion_expiry_check', $today, false );

	if ( ! empty( $expired_recently ) && function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'inmersion expired to archive' );
	}
}
add_action( 'tattva_daily_inmersion_expiry_event', 'tattva_run_daily_inmersion_expiry_check' );

/**
 * =========================================================================
 * 2. GEOLOCALIZADOR ITINERANTE NO BLOQUEANTE (IP confiable + WP-Cron + Purga)
 * =========================================================================
 */

/**
 * Obtiene la IP pública real priorizando REMOTE_ADDR.
 * Solo acepta cabeceras de proxy (Cloudflare/Reverse Proxy) si REMOTE_ADDR es un proxy interno
 * o si el administrador activa explícitamente el filtro `tattva_trust_proxy_headers`.
 */
function tattva_get_valid_public_client_ip() {
	$remote_addr = ! empty( $_SERVER['REMOTE_ADDR'] )
		? trim( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) )
		: '';

	// 1. Si REMOTE_ADDR ya es una IP pública válida y no se fuerza confianza en proxy, usarla directamente.
	$trust_proxy = (bool) apply_filters( 'tattva_trust_proxy_headers', false );
	$remote_is_public = '' !== $remote_addr && (bool) filter_var( $remote_addr, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );

	if ( $remote_is_public && ! $trust_proxy && empty( $_SERVER['HTTP_CF_RAY'] ) ) {
		return $remote_addr;
	}

	// 2. Solo consultar cabeceras reenviadas cuando estamos detrás de Cloudflare (CF_RAY) o proxy local.
	$candidates = array();
	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) && ! empty( $_SERVER['HTTP_CF_RAY'] ) ) {
		$candidates[] = trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) );
	}
	if ( ( ! $remote_is_public || $trust_proxy ) && ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$forwarded = explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
		foreach ( $forwarded as $part ) {
			$candidates[] = trim( $part );
		}
	}
	if ( $remote_is_public ) {
		$candidates[] = $remote_addr;
	}

	foreach ( $candidates as $ip ) {
		if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
			return $ip;
		}
	}

	return '';
}

/**
 * Realiza la consulta HTTPS de geolocalización para una IP validada y purga LiteSpeed Cache si cambia la ciudad.
 */
function tattva_perform_geo_lookup_for_ip( $ip, $force = false ) {
	if ( ! filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
		return false;
	}

	$mode = get_option( 'tattva_geo_mode', 'auto' );
	if ( 'manual' === $mode && ! $force ) {
		return false;
	}

	$ip_hash      = wp_hash( $ip );
	$stored_hash  = get_option( 'tattva_geo_last_ip_hash', '' );
	$recent_check = get_transient( 'tattva_geo_recent_check' );

	if ( ! $force && $stored_hash === $ip_hash && false !== $recent_check ) {
		return false;
	}

	$city    = '';
	$country = '';

	$response = wp_remote_get(
		'https://ipwho.is/' . rawurlencode( $ip ) . '?fields=success,city,country',
		array(
			'timeout'     => 2,
			'sslverify'   => true,
			'redirection' => 2,
			'user-agent'  => 'TattvaShala-WordPress/' . TATTVA_VERSION,
		)
	);

	if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( is_array( $body ) && ! empty( $body['success'] ) && ! empty( $body['city'] ) && ! empty( $body['country'] ) ) {
			$city    = sanitize_text_field( $body['city'] );
			$country = sanitize_text_field( $body['country'] );
		}
	}

	if ( '' === $city || '' === $country ) {
		$fallback = wp_remote_get(
			'https://ipapi.co/' . rawurlencode( $ip ) . '/json/',
			array(
				'timeout'     => 2,
				'sslverify'   => true,
				'redirection' => 2,
				'user-agent'  => 'TattvaShala-WordPress/' . TATTVA_VERSION,
			)
		);
		if ( ! is_wp_error( $fallback ) && 200 === (int) wp_remote_retrieve_response_code( $fallback ) ) {
			$data = json_decode( wp_remote_retrieve_body( $fallback ), true );
			if ( is_array( $data ) && ! empty( $data['city'] ) && ! empty( $data['country_name'] ) ) {
				$city    = sanitize_text_field( $data['city'] );
				$country = sanitize_text_field( $data['country_name'] );
			}
		}
	}

	set_transient( 'tattva_geo_recent_check', '1', 6 * HOUR_IN_SECONDS );

	if ( '' !== $city && '' !== $country ) {
		$prev_city    = (string) get_option( 'tattva_live_location_city', '' );
		$prev_country = (string) get_option( 'tattva_live_location_country', '' );

		update_option( 'tattva_live_location_city', $city, true );
		update_option( 'tattva_live_location_country', $country, true );
		update_option( 'tattva_live_location_updated', current_time( 'mysql' ), false );
		update_option( 'tattva_geo_last_ip_hash', $ip_hash, false );

		if ( $prev_city !== $city || $prev_country !== $country ) {
			if ( function_exists( 'tattva_purge_site_cache' ) ) {
				tattva_purge_site_cache( 'itinerant location changed' );
			}
		}
		return true;
	}

	return false;
}

/**
 * Evento asíncrono WP-Cron para consultar geolocalización sin bloquear el panel de administración.
 */
function tattva_async_geo_cron_handler( $ip ) {
	tattva_perform_geo_lookup_for_ip( (string) $ip, false );
}
add_action( 'tattva_async_geo_lookup_event', 'tattva_async_geo_cron_handler', 10, 1 );

/**
 * Encola la actualización asíncrona (no bloqueante) al iniciar sesión como administrador.
 */
function tattva_schedule_geo_on_admin_login( $user_login, $user ) {
	if ( ! ( $user instanceof WP_User ) || ! user_can( $user, 'manage_options' ) ) {
		return;
	}
	if ( 'manual' === get_option( 'tattva_geo_mode', 'auto' ) ) {
		return;
	}
	$ip = tattva_get_valid_public_client_ip();
	if ( '' === $ip ) {
		return;
	}
	$ip_hash = wp_hash( $ip );
	if ( get_option( 'tattva_geo_last_ip_hash', '' ) !== $ip_hash || false === get_transient( 'tattva_geo_recent_check' ) ) {
		if ( ! wp_next_scheduled( 'tattva_async_geo_lookup_event', array( $ip ) ) ) {
			wp_schedule_single_event( time() + 2, 'tattva_async_geo_lookup_event', array( $ip ) );
		}
	}
}
add_action( 'wp_login', 'tattva_schedule_geo_on_admin_login', 10, 2 );

function tattva_get_current_itinerant_location() {
	$mode = get_option( 'tattva_geo_mode', 'auto' );

	if ( 'manual' === $mode ) {
		$manual = trim( (string) get_option( 'tattva_manual_location', '' ) );
		if ( '' !== $manual ) {
			return $manual;
		}
	}

	$city    = trim( (string) get_option( 'tattva_live_location_city', '' ) );
	$country = trim( (string) get_option( 'tattva_live_location_country', '' ) );

	if ( '' !== $city && '' !== $country ) {
		return $city . ', ' . $country;
	}

	return 'Guayaquil, Ecuador';
}

function tattva_register_geo_dashboard_widget() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_add_dashboard_widget(
		'tattva_geo_itinerante_widget',
		__( 'Ubicación Itinerante — Tattva Shala', 'tattva-shala' ),
		'tattva_render_geo_dashboard_widget'
	);
}
add_action( 'wp_dashboard_setup', 'tattva_register_geo_dashboard_widget' );

function tattva_render_geo_dashboard_widget() {
	$current = tattva_get_current_itinerant_location();
	$mode    = get_option( 'tattva_geo_mode', 'auto' );
	$manual  = get_option( 'tattva_manual_location', 'Guayaquil, Ecuador' );
	$updated = get_option( 'tattva_live_location_updated', '' );
	?>
	<p>
		<strong><?php esc_html_e( 'Ubicación visible en la web:', 'tattva-shala' ); ?></strong>
		<span><?php echo esc_html( $current ); ?></span>
	</p>
	<?php if ( ! empty( $updated ) ) : ?>
		<p style="color:#526670;font-size:12px;">
			<?php
			printf(
				/* translators: %s: timestamp */
				esc_html__( 'Última detección por red: %s', 'tattva-shala' ),
				esc_html( $updated )
			);
			?>
		</p>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px;">
		<input type="hidden" name="action" value="tattva_update_geo_settings">
		<?php wp_nonce_field( 'tattva_update_geo_nonce', 'tattva_geo_nonce' ); ?>
		<p>
			<label style="display:block;margin-bottom:6px;">
				<input type="radio" name="tattva_geo_mode" value="auto" <?php checked( $mode, 'auto' ); ?>>
				<strong>Automático al iniciar sesión</strong> (se consulta en segundo plano sin frenar el panel)
			</label>
			<label style="display:block;">
				<input type="radio" name="tattva_geo_mode" value="manual" <?php checked( $mode, 'manual' ); ?>>
				<strong>Fijar manualmente</strong> (recomendado si usas VPN)
			</label>
		</p>
		<p>
			<input type="text" name="tattva_manual_location" value="<?php echo esc_attr( $manual ); ?>" class="regular-text" placeholder="Rishikesh, India">
		</p>
		<p style="display:flex;gap:8px;align-items:center;">
			<button type="submit" name="geo_action" value="save" class="button button-primary">Guardar modo</button>
			<button type="submit" name="geo_action" value="refresh_now" class="button">Detectar mi red ahora</button>
		</p>
	</form>
	<?php
}

function tattva_handle_update_geo_settings() {
	if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Acceso restringido.', 'tattva-shala' ), 403 );
	}
	check_admin_referer( 'tattva_update_geo_nonce', 'tattva_geo_nonce' );

	$mode = isset( $_POST['tattva_geo_mode'] ) && 'manual' === $_POST['tattva_geo_mode'] ? 'manual' : 'auto';
	update_option( 'tattva_geo_mode', $mode, true );

	if ( isset( $_POST['tattva_manual_location'] ) ) {
		update_option( 'tattva_manual_location', sanitize_text_field( wp_unslash( $_POST['tattva_manual_location'] ) ), true );
	}

	if ( isset( $_POST['geo_action'] ) && 'refresh_now' === $_POST['geo_action'] ) {
		update_option( 'tattva_geo_mode', 'auto', true );
		$ip = tattva_get_valid_public_client_ip();
		if ( '' !== $ip ) {
			tattva_perform_geo_lookup_for_ip( $ip, true );
		}
	}

	if ( function_exists( 'tattva_purge_site_cache' ) ) {
		tattva_purge_site_cache( 'geo settings updated' );
	}

	wp_safe_redirect( admin_url( 'index.php' ) );
	exit;
}
add_action( 'admin_post_tattva_update_geo_settings', 'tattva_handle_update_geo_settings' );