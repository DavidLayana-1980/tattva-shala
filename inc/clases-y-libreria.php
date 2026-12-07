<?php
/**
 * Módulo de Clases (Públicas YouTube + Sala Privada de Miembros)
 * y Comercio Digital Open Source (WooCommerce para Estante II · Obra Propia: PDF + EPUB Kindle).
 *
 * @package Tattva_Shala
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================================
 * 1. ROL DE MEMBRESÍA Y CONTROL DE ACCESO A CLASES PRIVADAS (Server-Side)
 * =========================================================================
 */
function tattva_register_member_role() {
	if ( ! get_role( 'miembro_shala' ) ) {
		add_role(
			'miembro_shala',
			__( 'Miembro Tattva Shala', 'tattva-shala' ),
			array(
				'read'                         => true,
				'tattva_access_private_classes' => true,
			)
		);
	}

	$admin = get_role( 'administrator' );
	if ( $admin && ! $admin->has_cap( 'tattva_access_private_classes' ) ) {
		$admin->add_cap( 'tattva_access_private_classes' );
	}
}
add_action( 'init', 'tattva_register_member_role' );

/**
 * Verifica del lado del servidor si el usuario autenticado puede ver la Sala Privada.
 * Soporta:
 * 1) Administrador o rol nativo `miembro_shala`
 * 2) Compra verificada de un producto de membresía en WooCommerce (si se configura su ID en el Customizer)
 */
function tattva_user_can_access_private_classes( $user_id = null ) {
	if ( ! is_user_logged_in() ) {
		return false;
	}

	$user_id = $user_id ?: get_current_user_id();

	if ( user_can( $user_id, 'manage_options' ) || user_can( $user_id, 'tattva_access_private_classes' ) ) {
		return true;
	}

	// Integración automática con WooCommerce: si el alumno compró el producto de membresía configurado.
	$membership_product_id = absint( get_theme_mod( 'tattva_wc_membership_product_id', 0 ) );
	if ( $membership_product_id > 0 && function_exists( 'wc_customer_bought_product' ) ) {
		$user = get_userdata( $user_id );
		if ( $user && wc_customer_bought_product( $user->user_email, $user_id, $membership_product_id ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Si un cliente compra el producto de membresía en WooCommerce, le asigna automáticamente acceso a la Sala Privada.
 */
function tattva_grant_member_access_on_wc_order( $order_id ) {
	$membership_product_id = absint( get_theme_mod( 'tattva_wc_membership_product_id', 0 ) );
	if ( $membership_product_id <= 0 || ! function_exists( 'wc_get_order' ) ) {
		return;
	}

	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}

	$user_id = $order->get_user_id();
	if ( ! $user_id ) {
		return;
	}

	foreach ( $order->get_items() as $item ) {
		if ( (int) $item->get_product_id() === $membership_product_id ) {
			$user = get_user_by( 'id', $user_id );
			if ( $user && ! user_can( $user, 'manage_options' ) ) {
				$user->add_cap( 'tattva_access_private_classes' );
			}
			break;
		}
	}
}
add_action( 'woocommerce_order_status_completed', 'tattva_grant_member_access_on_wc_order' );

/**
 * =========================================================================
 * 2. CPT: clase_shala — Clases Públicas (YouTube) y Privadas (Membresía)
 * =========================================================================
 */
function tattva_register_clase_shala_cpt() {
	$labels = array(
		'name'               => __( 'Clases Shala', 'tattva-shala' ),
		'singular_name'      => __( 'Clase', 'tattva-shala' ),
		'menu_name'          => __( 'Clases Shala', 'tattva-shala' ),
		'add_new'            => __( 'Añadir Clase', 'tattva-shala' ),
		'add_new_item'       => __( 'Añadir nueva clase de video', 'tattva-shala' ),
		'edit_item'          => __( 'Editar clase', 'tattva-shala' ),
		'new_item'           => __( 'Nueva clase', 'tattva-shala' ),
		'search_items'       => __( 'Buscar clases', 'tattva-shala' ),
		'not_found'          => __( 'No hay clases cargadas todavía.', 'tattva-shala' ),
		'not_found_in_trash' => __( 'No hay clases en la papelera.', 'tattva-shala' ),
	);

	register_post_type(
		'clase_shala',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 8,
			'menu_icon'           => 'dashicons-video-alt3',
			'supports'            => array( 'title', 'excerpt', 'page-attributes' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'tattva_register_clase_shala_cpt' );

function tattva_register_clase_metabox() {
	add_meta_box(
		'tattva_clase_shala_meta',
		__( 'Video Externo (YouTube / Vimeo) y Control de Acceso', 'tattva-shala' ),
		'tattva_render_clase_metabox',
		'clase_shala',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tattva_register_clase_metabox' );

function tattva_render_clase_metabox( $post ) {
	wp_nonce_field( 'tattva_save_clase_meta', 'tattva_clase_nonce' );

	$access     = get_post_meta( $post->ID, '_tattva_class_access', true ) ?: 'publica';
	$discipline = get_post_meta( $post->ID, '_tattva_class_discipline', true ) ?: 'Ashtanga';
	$level      = get_post_meta( $post->ID, '_tattva_class_level', true ) ?: 'Todos los niveles';
	$duration   = get_post_meta( $post->ID, '_tattva_class_duration', true );
	$video_url  = get_post_meta( $post->ID, '_tattva_class_video_url', true );
	$notes      = get_post_meta( $post->ID, '_tattva_class_notes', true );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="tattva_class_access"><?php esc_html_e( 'Tipo de acceso', 'tattva-shala' ); ?></label></th>
			<td>
				<select id="tattva_class_access" name="tattva_class_access">
					<option value="publica" <?php selected( $access, 'publica' ); ?>>Pública · Abierta (YouTube)</option>
					<option value="privada" <?php selected( $access, 'privada' ); ?>>Privada · Solo Miembros Autenticados (YouTube Oculto / Vimeo)</option>
				</select>
				<p class="description">Las clases privadas jamás exponen la URL del video en el HTML si el visitante no ha iniciado sesión como miembro.</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_class_discipline"><?php esc_html_e( 'Disciplina', 'tattva-shala' ); ?></label></th>
			<td>
				<select id="tattva_class_discipline" name="tattva_class_discipline">
					<?php
					$disciplines = array( 'Ashtanga', 'Hatha', 'Bikram', 'Pranayama', 'Vipassana', 'Biomecánica' );
					foreach ( $disciplines as $d ) {
						printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $d ), selected( $discipline, $d, false ) );
					}
					?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_class_duration"><?php esc_html_e( 'Duración', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_class_duration" name="tattva_class_duration" value="<?php echo esc_attr( $duration ); ?>" class="regular-text" placeholder="45 min">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_class_level"><?php esc_html_e( 'Nivel / Enfoque', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="text" id="tattva_class_level" name="tattva_class_level" value="<?php echo esc_attr( $level ); ?>" class="regular-text" placeholder="Fundamentos · Serie Primaria">
			</td>
		</tr>
		<tr>
			<th><label for="tattva_class_video_url"><?php esc_html_e( 'URL del video (YouTube o Vimeo)', 'tattva-shala' ); ?></label></th>
			<td>
				<input type="url" id="tattva_class_video_url" name="tattva_class_video_url" value="<?php echo esc_url( $video_url ); ?>" class="large-text" placeholder="https://www.youtube.com/watch?v=... o https://vimeo.com/...">
				<p class="description">Para clases privadas, sube el video como «Oculto / No listado» en YouTube o con restricción de dominio en Vimeo. Cero consumo de ancho de banda en Hostinger.</p>
			</td>
		</tr>
		<tr>
			<th><label for="tattva_class_notes"><?php esc_html_e( 'Nota biomecánica (opcional)', 'tattva-shala' ); ?></label></th>
			<td>
				<textarea id="tattva_class_notes" name="tattva_class_notes" rows="3" class="large-text" placeholder="Indicaciones clave sobre respiración, apoyos o progresiones articulares..."><?php echo esc_textarea( $notes ); ?></textarea>
			</td>
		</tr>
	</table>
	<?php
}

function tattva_save_clase_meta( $post_id ) {
	if ( ! isset( $_POST['tattva_clase_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tattva_clase_nonce'] ) ), 'tattva_save_clase_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['tattva_class_access'] ) ) {
		$access = 'privada' === $_POST['tattva_class_access'] ? 'privada' : 'publica';
		update_post_meta( $post_id, '_tattva_class_access', $access );
	}
	if ( isset( $_POST['tattva_class_discipline'] ) ) {
		update_post_meta( $post_id, '_tattva_class_discipline', sanitize_text_field( wp_unslash( $_POST['tattva_class_discipline'] ) ) );
	}
	if ( isset( $_POST['tattva_class_duration'] ) ) {
		update_post_meta( $post_id, '_tattva_class_duration', sanitize_text_field( wp_unslash( $_POST['tattva_class_duration'] ) ) );
	}
	if ( isset( $_POST['tattva_class_level'] ) ) {
		update_post_meta( $post_id, '_tattva_class_level', sanitize_text_field( wp_unslash( $_POST['tattva_class_level'] ) ) );
	}
	if ( isset( $_POST['tattva_class_video_url'] ) ) {
		update_post_meta( $post_id, '_tattva_class_video_url', tattva_sanitize_external_url( wp_unslash( $_POST['tattva_class_video_url'] ) ) );
	}
	if ( isset( $_POST['tattva_class_notes'] ) ) {
		update_post_meta( $post_id, '_tattva_class_notes', sanitize_textarea_field( wp_unslash( $_POST['tattva_class_notes'] ) ) );
	}
}
add_action( 'save_post_clase_shala', 'tattva_save_clase_meta' );

function tattva_clase_columns( $columns ) {
	return array(
		'cb'               => $columns['cb'],
		'title'            => __( 'Clase', 'tattva-shala' ),
		'class_access'     => __( 'Acceso', 'tattva-shala' ),
		'class_discipline' => __( 'Disciplina', 'tattva-shala' ),
		'class_duration'   => __( 'Duración', 'tattva-shala' ),
	);
}
add_filter( 'manage_clase_shala_posts_columns', 'tattva_clase_columns' );

function tattva_clase_column_content( $column, $post_id ) {
	if ( 'class_access' === $column ) {
		$access = get_post_meta( $post_id, '_tattva_class_access', true );
		echo 'privada' === $access ? '<strong style="color:#B8865B;">Privada (Miembros)</strong>' : 'Pública (YouTube)';
	} elseif ( 'class_discipline' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_tattva_class_discipline', true ) ?: '—' );
	} elseif ( 'class_duration' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_tattva_class_duration', true ) ?: '—' );
	}
}
add_action( 'manage_clase_shala_posts_custom_column', 'tattva_clase_column_content', 10, 2 );

/**
 * Devuelve la URL de la página «Clases» si existe con la plantilla page-clases.php.
 */
function tattva_get_clases_url() {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'page-clases.php',
			'number'     => 1,
		)
	);
	if ( ! empty( $pages ) && isset( $pages[0]->ID ) ) {
		return get_permalink( $pages[0]->ID );
	}
	return home_url( '/clases/' );
}

/**
 * Renderiza reproductor ligero YouTube (nocookie) / Vimeo con carga perezosa.
 */
function tattva_render_class_video_embed( $raw_url, $title ) {
	$clean_url = tattva_sanitize_external_url( $raw_url );

	echo '<div class="relative aspect-video bg-[#1C2226] overflow-hidden">';

	if ( '' !== $clean_url && preg_match( '#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})#', $clean_url, $m ) ) {
		$embed_url = 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $m[1] ) . '?rel=0&modestbranding=1';
		echo '<iframe src="' . esc_url( $embed_url ) . '" title="' . esc_attr( $title ) . '" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full border-0"></iframe>';
		echo '</div>';
		return;
	}

	if ( '' !== $clean_url && preg_match( '#vimeo\.com/(?:video/)?([0-9]+)#', $clean_url, $m ) ) {
		$embed_url = 'https://player.vimeo.com/video/' . rawurlencode( $m[1] ) . '?dnt=1&title=0&byline=0&portrait=0';
		echo '<iframe src="' . esc_url( $embed_url ) . '" title="' . esc_attr( $title ) . '" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full border-0"></iframe>';
		echo '</div>';
		return;
	}

	echo '<div class="absolute inset-0 flex items-center justify-center p-6 text-center text-xs text-[#F4F1EA]/70">';
	echo esc_html__( 'Enlace de video pendiente de configurar en WP Admin → Clases Shala.', 'tattva-shala' );
	echo '</div>';
	echo '</div>';
}

/**
 * =========================================================================
 * 3. LIBRERÍA DIGITAL OPEN SOURCE (WooCommerce para Estante II · Obra Propia)
 * =========================================================================
 */
function tattva_woocommerce_theme_support() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'tattva_woocommerce_theme_support' );

/**
 * Autocompleta pedidos 100% digitales/descargables (libros PDF/EPUB) apenas se confirma el pago,
 * liberando de inmediato los enlaces seguros de descarga con límite de intentos sin intervención manual.
 */
function tattva_autocomplete_digital_book_orders( $status, $order_id, $order ) {
	if ( ! $order || 'processing' !== $status ) {
		return $status;
	}

	$all_digital = true;
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		if ( ! $product || ! $product->is_virtual() || ! $product->is_downloadable() ) {
			$all_digital = false;
			break;
		}
	}

	return $all_digital ? 'completed' : $status;
}
add_filter( 'woocommerce_payment_complete_order_status', 'tattva_autocomplete_digital_book_orders', 10, 3 );

/**
 * Aplica límites seguros por defecto (3 descargas / 30 días) a libros digitales nuevos en WooCommerce
 * si no se especificó un límite personalizado.
 */
function tattva_default_digital_download_limits( $product ) {
	if ( ! $product->is_downloadable() ) {
		return;
	}
	if ( -1 === (int) $product->get_download_limit() || '' === (string) $product->get_download_limit() ) {
		$product->set_download_limit( 3 );
	}
	if ( -1 === (int) $product->get_download_expiry() || '' === (string) $product->get_download_expiry() ) {
		$product->set_download_expiry( 30 );
	}
}
add_action( 'woocommerce_admin_process_product_object', 'tattva_default_digital_download_limits' );

/**
 * Permite subir archivos .epub y .mobi en WordPress/WooCommerce para libros digitales de autor.
 */
function tattva_allow_ebook_mimes( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['epub'] = 'application/epub+zip';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'tattva_allow_ebook_mimes' );

/**
 * Devuelve datos de compra directa (precio formateado y enlace a checkout) si el libro del Estante II
 * está vinculado a un producto descargable de WooCommerce.
 */
function tattva_get_book_commerce_data( $book_post_id ) {
	$wc_product_id = absint( get_post_meta( $book_post_id, '_tattva_book_wc_product_id', true ) );
	$formats       = get_post_meta( $book_post_id, '_tattva_book_formats', true );
	$price_label   = get_post_meta( $book_post_id, '_tattva_book_price_label', true );

	$data = array(
		'is_wc_ready'  => false,
		'product_id'   => $wc_product_id,
		'price_html'   => $price_label,
		'checkout_url' => '',
		'product_url'  => '',
		'formats'      => $formats ?: 'PDF · EPUB (Kindle)',
	);

	if ( $wc_product_id > 0 && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $wc_product_id );
		if ( $product && $product->is_purchasable() && $product->is_in_stock() ) {
			$checkout_base        = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
			$data['is_wc_ready']  = true;
			$data['price_html']   = wp_strip_all_tags( wc_price( $product->get_price() ) );
			$data['checkout_url'] = add_query_arg( 'add-to-cart', $wc_product_id, $checkout_base );
			$data['product_url']  = get_permalink( $wc_product_id );
		}
	}

	return $data;
}