<?php
/**
 * Módulo de Automatización:
 * 1) CPT inmersion_shala (Inmersiones Próximas con cupo automático vs. Archivo Histórico automático por fecha)
 * 2) Geolocalizador Itinerante Automático (Ciudad, País vía red del administrador con respaldo manual)
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================================
 * 1. CPT: inmersion_shala — Inmersiones Activas y Archivo Histórico Automático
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
		'search_items'       => __( 'Buscar inmersiones', 'tattva-shala' ),
		'not_found'          => __( 'Aún no hay inmersiones registradas.', 'tattva-shala' ),
		'not_found_in_trash' => __( 'No hay inmersiones en la papelera.', 'tattva-shala' ),
	);

	register_post_type(
		'inmersion_shala',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 7,
			'menu_icon'           => 'dashicons-location-alt',
			'supports'            => array( 'title', 'excerpt', 'thumbnail' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'tattva_register_inmersion_cpt' );

/**
 * Meta Boxes nativos de Inmersiones (Datos operativos + Archivo Histórico Automático).
 */
function tattva_register_inmersion_metaboxes() {
	add_meta_box(
		'tattva_inmersion_operativa_meta',
		__( 'Fechas, Ubicación y Control Automático de Cupos', 'tattva-shala' ),
		'tattva_render_inmersion_operativa_metabox',
		'inmersion_shala',
		'normal',
		'high'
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

	$location     = get_post_meta( $post->ID, '_tattva_imm_location', true );
	$start_date   = get_post_meta( $post->ID, '_tattva_imm_start_date', true );
	$end_date     = get_post_meta( $post->ID, '_tattva_imm_end_date', true );
	$date_label   = get_post_meta( $post->ID, '_tattva_imm_date_label', true );
	$spots_total  = get_post_meta( $post->ID, '_tattva_imm_spots_total', true );
	$spots_booked = get_post_meta( $post->ID, '_tattva_imm_spots_booked', true );
	$cover_url    = get_post_meta( $post->ID, '_tattva_imm_cover_url', true );
	$wa_msg       = get_post_meta( $post->ID, '_tattva_imm_wa_msg', true );

	$spots_total  = '' !== $spots_total ? absint( $spots_total ) : 14;
	$spots_booked = '' !== $spots_booked ? absint( $spots_booked ) : 0;
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_imm_location"><?php esc_html_e( 'Ubicación (Ciudad / País)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_imm_location" name="tattva_imm_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" placeholder="Valle Sagrado, Perú">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_start_date"><?php esc_html_e( 'Fecha de inicio', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="date" id="tattva_imm_start_date" name="tattva_imm_start_date" value="<?php echo esc_attr( $start_date ); ?>">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_end_date"><?php esc_html_e( 'Fecha de finalización (automatiza el archivo)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="date" id="tattva_imm_end_date" name="tattva_imm_end_date" value="<?php echo esc_attr( $end_date ); ?>">
				<p class="description">Al pasar esta fecha, la inmersión migra automáticamente al bloque «Inmersiones Realizadas / Archivo» sin intervención manual.</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_date_label"><?php esc_html_e( 'Etiqueta editorial de fechas (opcional)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_imm_date_label" name="tattva_imm_date_label" value="<?php echo esc_attr( $date_label ); ?>" class="regular-text" placeholder="14 – 21 de Mayo, 2027">
				<p class="description">Si lo dejas vacío, se formatea automáticamente a partir de las fechas de inicio y fin.</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_spots_total"><?php esc_html_e( 'Cupo máximo total', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="number" min="1" max="200" id="tattva_imm_spots_total" name="tattva_imm_spots_total" value="<?php echo esc_attr( (string) $spots_total ); ?>" class="small-text">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_spots_booked"><?php esc_html_e( 'Cupos inscritos / reservados', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="number" min="0" max="200" id="tattva_imm_spots_booked" name="tattva_imm_spots_booked" value="<?php echo esc_attr( (string) $spots_booked ); ?>" class="small-text">
				<p class="description">Cuando inscritos sea igual o mayor al cupo máximo (ej. 14/14), el botón de WhatsApp se desactiva automáticamente mostrando «Cupo Completo».</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_cover_url"><?php esc_html_e( 'Fotografía principal HD (URL externa)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_imm_cover_url" name="tattva_imm_cover_url" value="<?php echo esc_url( $cover_url ); ?>" class="large-text" placeholder="https://drive.google.com/file/d/.../view o https://cdn.jsdelivr.net/gh/.../foto.jpg">
				<p class="description">Se sirve externamente (Google Drive público o jsDelivr) sin ocupar almacenamiento en Hostinger.</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_wa_msg"><?php esc_html_e( 'Mensaje personalizado de WhatsApp (opcional)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_imm_wa_msg" name="tattva_imm_wa_msg" value="<?php echo esc_attr( $wa_msg ); ?>" class="large-text" placeholder="Hola David, deseo asegurar mi cupo para la inmersión en Valle Sagrado.">
			</td>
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
			<td>
				<textarea id="tattva_imm_chronicle" name="tattva_imm_chronicle" rows="5" class="large-text" placeholder="Relato sobrio de los días de práctica, condiciones del lugar, estudio y observaciones..."><?php echo esc_textarea( $chronicle ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_thanks"><?php esc_html_e( 'Agradecimientos y comunidad', 'tattva-shala' ); ?></label></th>
			<td>
				<textarea id="tattva_imm_thanks" name="tattva_imm_thanks" rows="3" class="large-text" placeholder="Agradecimiento a los practicantes asistentes, anfitriones locales y maestros colaboradores..."><?php echo esc_textarea( $thanks ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_imm_gallery_urls"><?php esc_html_e( 'Galería gráfica externa (una URL por línea)', 'tattva-shala' ); ?></label></th>
			<td>
				<textarea id="tattva_imm_gallery_urls" name="tattva_imm_gallery_urls" rows="5" class="large-text" placeholder="https://drive.google.com/file/d/.../view&#10;https://cdn.jsdelivr.net/gh/.../foto-2.jpg&#10;https://youtu.be/..."><?php echo esc_textarea( $gallery_urls ); ?></textarea>
				<p class="description">Admite hasta 6 enlaces externos (fotos HD de Google Drive / jsDelivr o videos de YouTube/Vimeo). Cero consumo de disco en Hostinger.</p>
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

	if ( isset( $_POST['tattva_imm_location'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_location', sanitize_text_field( wp_unslash( $_POST['tattva_imm_location'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_start_date'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_start_date', tattva_sanitize_iso_date( wp_unslash( $_POST['tattva_imm_start_date'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_end_date'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_end_date', tattva_sanitize_iso_date( wp_unslash( $_POST['tattva_imm_end_date'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_date_label'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_date_label', sanitize_text_field( wp_unslash( $_POST['tattva_imm_date_label'] ) ) );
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
	if ( isset( $_POST['tattva_imm_wa_msg'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_wa_msg', sanitize_text_field( wp_unslash( $_POST['tattva_imm_wa_msg'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_chronicle'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_chronicle', sanitize_textarea_field( wp_unslash( $_POST['tattva_imm_chronicle'] ) ) );
	}
	if ( isset( $_POST['tattva_imm_thanks'] ) ) {
		update_post_meta( $post_id, '_tattva_imm_thanks', sanitize_textarea_field( wp_unslash( $_POST['tattva_imm_thanks'] ) ) );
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
}
add_action( 'save_post_inmersion_shala', 'tattva_save_inmersion_meta' );

/**
 * Columnas de administración con estado automático en tiempo real.
 */
function tattva_inmersion_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Inmersión', 'tattva-shala' ),
		'imm_location' => __( 'Ubicación', 'tattva-shala' ),
		'imm_dates'    => __( 'Fechas', 'tattva-shala' ),
		'imm_spots'    => __( 'Cupos', 'tattva-shala' ),
		'imm_status'   => __( 'Estado Automático', 'tattva-shala' ),
	);
}
add_filter( 'manage_inmersion_shala_posts_columns', 'tattva_inmersion_columns' );

function tattva_inmersion_column_content( $column, $post_id ) {
	$today        = current_time( 'Y-m-d' );
	$start        = get_post_meta( $post_id, '_tattva_imm_start_date', true );
	$end          = get_post_meta( $post_id, '_tattva_imm_end_date', true ) ?: $start;
	$spots_total  = max( 1, (int) get_post_meta( $post_id, '_tattva_imm_spots_total', true ) ?: 14 );
	$spots_booked = max( 0, (int) get_post_meta( $post_id, '_tattva_imm_spots_booked', true ) );
	$is_archived  = '' !== $end && $end < $today;
	$is_full      = $spots_booked >= $spots_total;

	if ( 'imm_location' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_tattva_imm_location', true ) ?: '—' );
	} elseif ( 'imm_dates' === $column ) {
		echo esc_html( tattva_format_inmersion_dates( $post_id ) );
	} elseif ( 'imm_spots' === $column ) {
		echo esc_html( $spots_booked . ' / ' . $spots_total );
	} elseif ( 'imm_status' === $column ) {
		if ( $is_archived ) {
			echo '<span style="color:#526670;">Archivo Histórico</span>';
		} elseif ( $is_full ) {
			echo '<strong style="color:#B8865B;">Cupo Completo</strong>';
		} else {
			echo '<strong style="color:#1C2226;">Activa / Abierta</strong>';
		}
	}
}
add_action( 'manage_inmersion_shala_posts_custom_column', 'tattva_inmersion_column_content', 10, 2 );

/**
 * Formatea las fechas de una inmersión en español editorial.
 */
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
 * Devuelve las inmersiones divididas automáticamente en:
 * - 'activas': fecha de fin >= hoy (o sin fecha definida aún), ordenadas por la más próxima
 * - 'realizadas': fecha de fin < hoy, ordenadas de la más reciente a la más antigua
 */
function tattva_get_inmersiones_split() {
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

		$item = array(
			'id'           => $pid,
			'title'        => get_the_title( $pid ),
			'excerpt'      => get_the_excerpt( $pid ),
			'location'     => get_post_meta( $pid, '_tattva_imm_location', true ) ?: 'Ruta Itinerante',
			'start_date'   => $start_date,
			'end_date'     => $end_date,
			'date_label'   => tattva_format_inmersion_dates( $pid ),
			'spots_total'  => $spots_total,
			'spots_booked' => $spots_booked,
			'spots_avail'  => $spots_avail,
			'is_full'      => $is_full,
			'percent'      => $percent,
			'cover_url'    => $cover_url,
			'wa_msg'       => get_post_meta( $pid, '_tattva_imm_wa_msg', true ) ?: sprintf( 'Hola David, deseo consultar cupo para la inmersión «%s».', get_the_title( $pid ) ),
			'chronicle'    => get_post_meta( $pid, '_tattva_imm_chronicle', true ),
			'thanks'       => get_post_meta( $pid, '_tattva_imm_thanks', true ),
			'gallery'      => $gallery_list,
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

	return array(
		'activas'    => $activas,
		'realizadas' => $realizadas,
	);
}

/**
 * =========================================================================
 * 2. GEOLOCALIZADOR ITINERANTE AUTOMÁTICO (Ciudad, País por red del Admin)
 * =========================================================================
 */

/**
 * Obtiene la IP pública real del administrador autenticado (descartando rangos locales/privados).
 */
function tattva_get_valid_public_client_ip() {
	$candidates = array();

	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
		$candidates[] = trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) );
	}
	if ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$forwarded = explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
		foreach ( $forwarded as $part ) {
			$candidates[] = trim( $part );
		}
	}
	if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		$candidates[] = trim( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) );
	}

	foreach ( $candidates as $ip ) {
		if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
			return $ip;
		}
	}

	return '';
}

/**
 * Consulta segura de geolocalización IP (solo desde servidor y solo para el administrador).
 * Usa proveedores HTTPS gratuitos sin clave API (ipwho.is con respaldo ipapi.co).
 */
function tattva_sync_admin_network_location( $force = false ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return false;
	}

	$mode = get_option( 'tattva_geo_mode', 'auto' );
	if ( 'manual' === $mode && ! $force ) {
		return false;
	}

	$ip = tattva_get_valid_public_client_ip();
	if ( '' === $ip ) {
		return false;
	}

	$ip_hash      = wp_hash( $ip );
	$stored_hash  = get_option( 'tattva_geo_last_ip_hash', '' );
	$recent_check = get_transient( 'tattva_geo_recent_check' );

	// Evita consultas innecesarias si el administrador sigue en la misma red.
	if ( ! $force && $stored_hash === $ip_hash && false !== $recent_check ) {
		return false;
	}

	$city    = '';
	$country = '';

	// Proveedor 1: ipwho.is (gratuito, HTTPS, sin API key).
	$response = wp_remote_get(
		'https://ipwho.is/' . rawurlencode( $ip ) . '?fields=success,city,country',
		array(
			'timeout'     => 3,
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

	// Proveedor 2 (respaldo): ipapi.co (gratuito, HTTPS).
	if ( '' === $city || '' === $country ) {
		$fallback = wp_remote_get(
			'https://ipapi.co/' . rawurlencode( $ip ) . '/json/',
			array(
				'timeout'     => 3,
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
		update_option( 'tattva_live_location_city', $city, true );
		update_option( 'tattva_live_location_country', $country, true );
		update_option( 'tattva_live_location_updated', current_time( 'mysql' ), false );
		update_option( 'tattva_geo_last_ip_hash', $ip_hash, false );
		return true;
	}

	return false;
}

/**
 * Dispara la actualización automática cuando David inicia sesión o abre el panel WP / Estudio Privado.
 */
function tattva_geo_on_admin_login( $user_login, $user ) {
	if ( $user instanceof WP_User && user_can( $user, 'manage_options' ) ) {
		wp_set_current_user( $user->ID );
		tattva_sync_admin_network_location( true );
	}
}
add_action( 'wp_login', 'tattva_geo_on_admin_login', 10, 2 );

function tattva_geo_on_admin_visit() {
	if ( is_user_logged_in() && current_user_can( 'manage_options' ) && ! wp_doing_ajax() ) {
		tattva_sync_admin_network_location( false );
	}
}
add_action( 'admin_init', 'tattva_geo_on_admin_visit' );
add_action( 'wp', 'tattva_geo_on_admin_visit' );

/**
 * Devuelve la ubicación itinerante actual lista para mostrar ("Ciudad, País").
 */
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

/**
 * Widget limpio en el Escritorio de WordPress para supervisar o ajustar el Geolocalizador Itinerante.
 */
function tattva_register_geo_dashboard_widget() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_add_dashboard_widget(
		'tattva_geo_itinerante_widget',
		__( 'Ubicación Itinerante Automática — Tattva Shala', 'tattva-shala' ),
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
				esc_html__( 'Última detección automática por red: %s', 'tattva-shala' ),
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
				<strong>Automático por red</strong> (se actualiza solo cuando te conectas desde otra ciudad)
			</label>
			<label style="display:block;">
				<input type="radio" name="tattva_geo_mode" value="manual" <?php checked( $mode, 'manual' ); ?>>
				<strong>Fijar manualmente</strong> (útil si navegas con VPN)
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
		tattva_sync_admin_network_location( true );
	}

	wp_safe_redirect( admin_url( 'index.php' ) );
	exit;
}
add_action( 'admin_post_tattva_update_geo_settings', 'tattva_handle_update_geo_settings' );