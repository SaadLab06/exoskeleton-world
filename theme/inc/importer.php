<?php
/**
 * One-click product importer.
 *
 * Adds Tools → "Import exoskeletons". Reads the bundled data/products.json and
 * creates exoskeleton posts with meta + brand/segment terms. Idempotent: each
 * product is keyed by `import_key`, so re-running skips (or updates) existing
 * entries instead of duplicating. No WP-CLI or plugin required.
 *
 * @package EXOVIA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function exovia_import_data_path() {
	return get_template_directory() . '/data/products.json';
}

function exovia_import_menu() {
	add_management_page(
		__( 'Import exoskeletons', 'exovia' ),
		__( 'Import exoskeletons', 'exovia' ),
		'manage_options',
		'exovia-import',
		'exovia_import_render_page'
	);
}
add_action( 'admin_menu', 'exovia_import_menu' );

function exovia_import_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$result = null;
	if ( isset( $_POST['exovia_import_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['exovia_import_nonce'] ), 'exovia_import' ) ) {
		$result = exovia_run_import( ! empty( $_POST['exovia_update_existing'] ), ! empty( $_POST['exovia_sideload_images'] ) );
	}

	$path   = exovia_import_data_path();
	$exists = file_exists( $path );
	$count  = 0;
	if ( $exists ) {
		$data  = json_decode( (string) file_get_contents( $path ), true );
		$count = ( $data && ! empty( $data['products'] ) ) ? count( $data['products'] ) : 0;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Import exoskeletons', 'exovia' ); ?></h1>
		<p style="max-width:640px"><?php esc_html_e( 'Creates catalog entries from the dataset bundled with the theme (data/products.json), including brand and segment terms. Safe to run more than once. Products already imported are skipped unless you choose to update them.', 'exovia' ); ?></p>

		<?php if ( $result ) : ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				printf(
					/* translators: 1: created, 2: updated, 3: skipped, 4: errors, 5: images. */
					esc_html__( 'Done: %1$d created, %2$d updated, %3$d skipped, %4$d error(s), %5$d image(s).', 'exovia' ),
					(int) $result['created'],
					(int) $result['updated'],
					(int) $result['skipped'],
					(int) $result['errors'],
					(int) $result['images']
				);
				?>
			</p></div>
		<?php endif; ?>

		<?php if ( ! $exists ) : ?>
			<div class="notice notice-error"><p>
				<?php
				/* translators: %s: file path. */
				printf( esc_html__( 'Dataset not found at %s', 'exovia' ), '<code>' . esc_html( $path ) . '</code>' );
				?>
			</p></div>
		<?php else : ?>
			<p>
				<?php
				/* translators: %s: number of products. */
				printf( esc_html( _n( '%s product is ready to import.', '%s products are ready to import.', $count, 'exovia' ) ), '<strong>' . esc_html( number_format_i18n( $count ) ) . '</strong>' );
				?>
			</p>
			<form method="post">
				<?php wp_nonce_field( 'exovia_import', 'exovia_import_nonce' ); ?>
				<p>
					<label>
						<input type="checkbox" name="exovia_update_existing" value="1" />
						<?php esc_html_e( 'Update entries already imported (otherwise leave them untouched)', 'exovia' ); ?>
					</label>
				</p>
				<p>
					<label>
						<input type="checkbox" name="exovia_sideload_images" value="1" />
						<?php esc_html_e( 'Download each product’s source image as its Featured image', 'exovia' ); ?>
					</label>
					<br><span class="description"><?php esc_html_e( 'Images are pulled from moj-egzoszkielet.pl. Only enable this if you have the right to use those images. Otherwise leave unticked and add your own licensed photos.', 'exovia' ); ?></span>
				</p>
				<p>
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Import now', 'exovia' ); ?></button>
					<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=exoskeleton' ) ); ?>"><?php esc_html_e( 'View exoskeletons', 'exovia' ); ?></a>
				</p>
			</form>
			<p class="description" style="max-width:640px"><?php esc_html_e( 'Note: ratings and editorial verdicts in the bundled dataset are drafts, and featured images use neutral placeholders. Replace them with your own reviews and licensed photos before launch.', 'exovia' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Run the import.
 *
 * @param bool $update_existing Update already-imported products instead of skipping.
 * @return array{created:int,updated:int,skipped:int,errors:int}
 */
function exovia_run_import( $update_existing = false, $sideload_images = false, $offset = 0, $limit = 0 ) {
	$res  = array( 'created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => 0, 'images' => 0, 'total' => 0, 'processed' => 0 );
	$path = exovia_import_data_path();

	if ( ! file_exists( $path ) ) {
		$res['errors']++;
		return $res;
	}
	$data = json_decode( (string) file_get_contents( $path ), true );
	if ( ! $data || empty( $data['products'] ) || ! is_array( $data['products'] ) ) {
		$res['errors']++;
		return $res;
	}

	$res['total'] = count( $data['products'] );
	$batch        = ( $limit > 0 ) ? array_slice( $data['products'], (int) $offset, (int) $limit ) : array_slice( $data['products'], (int) $offset );

	$meta_keys = array( 'model', 'type', 'body_area', 'weight', 'assist', 'rating', 'price', 'price_num', 'source_url', 'specs', 'verdict', 'pros', 'cons' );

	foreach ( $batch as $p ) {
		$res['processed']++;
		$key   = ! empty( $p['import_key'] ) ? sanitize_title( $p['import_key'] ) : '';
		$model = ! empty( $p['model'] ) ? sanitize_text_field( $p['model'] ) : '';
		if ( ! $key || ! $model ) {
			$res['errors']++;
			continue;
		}

		// Idempotency: locate any prior import by its key.
		$found = get_posts( array(
			'post_type'        => 'exoskeleton',
			'post_status'      => 'any',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'meta_key'         => '_exovia_import_key',
			'meta_value'       => $key,
			'suppress_filters' => false,
		) );
		$existing_id = $found ? (int) $found[0] : 0;

		if ( $existing_id && ! $update_existing ) {
			$res['skipped']++;
			continue;
		}

		// Clean, stable slug from brand + model (mirrors the H1 dedup): fixes
		// Polish residue slugs and the broken numeric "2385" slug on re-import.
		$ev_brand_slug = isset( $p['brand'] ) ? trim( (string) $p['brand'] ) : '';
		$ev_slug_src   = ( '' !== $ev_brand_slug && stripos( $model, $ev_brand_slug ) === false ) ? $ev_brand_slug . ' ' . $model : $model;

		$postarr = array(
			'post_type'    => 'exoskeleton',
			'post_title'   => $model,
			'post_name'    => sanitize_title( $ev_slug_src ),
			'post_status'  => 'publish',
			'post_content' => isset( $p['content'] ) ? wp_kses_post( $p['content'] ) : '',
			'post_excerpt' => isset( $p['summary'] ) ? sanitize_text_field( $p['summary'] ) : '',
		);
		if ( $existing_id ) {
			$postarr['ID'] = $existing_id;
			$post_id       = wp_update_post( $postarr, true );
		} else {
			$post_id = wp_insert_post( $postarr, true );
		}
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$res['errors']++;
			continue;
		}

		update_post_meta( $post_id, '_exovia_import_key', $key );

		foreach ( $meta_keys as $mk ) {
			if ( ! array_key_exists( $mk, $p ) ) {
				continue;
			}
			$val = $p[ $mk ];
			if ( 'source_url' === $mk ) {
				$val = esc_url_raw( $val );
			} elseif ( 'rating' === $mk || 'price_num' === $mk ) {
				$val = ( '' === $val || null === $val ) ? '' : ( $val + 0 );
			} elseif ( 'specs' === $mk || 'verdict' === $mk ) {
				$val = sanitize_textarea_field( $val );
			} else {
				$val = sanitize_text_field( $val );
			}
			if ( '' === $val ) {
				delete_post_meta( $post_id, '_exovia_' . $mk );
			} else {
				update_post_meta( $post_id, '_exovia_' . $mk, $val );
			}
		}

		// Brand term (created on demand).
		if ( ! empty( $p['brand'] ) ) {
			wp_set_object_terms( $post_id, sanitize_text_field( $p['brand'] ), 'brand', false );
		}

		// Segment term (match the seeded term by slug; create by name as fallback).
		if ( ! empty( $p['segment'] ) ) {
			$slug = sanitize_title( $p['segment'] );
			$term = get_term_by( 'slug', $slug, 'segment' );
			if ( $term && ! is_wp_error( $term ) ) {
				wp_set_object_terms( $post_id, (int) $term->term_id, 'segment', false );
			} else {
				wp_set_object_terms( $post_id, ucfirst( $slug ), 'segment', false );
			}
		}

		// Optional: sideload the source image as the featured image.
		if ( $sideload_images && ! empty( $p['image_url'] ) && ! has_post_thumbnail( $post_id ) && function_exists( 'media_handle_sideload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$tmp = download_url( esc_url_raw( $p['image_url'] ) );
			if ( ! is_wp_error( $tmp ) ) {
				$name = basename( (string) wp_parse_url( $p['image_url'], PHP_URL_PATH ) );
				$att  = media_handle_sideload( array( 'name' => $name ? $name : $key . '.jpg', 'tmp_name' => $tmp ), $post_id, $model );
				if ( is_wp_error( $att ) ) {
					@unlink( $tmp );
				} else {
					set_post_thumbnail( $post_id, $att );
					$res['images']++;
				}
			}
		}

		if ( $existing_id ) {
			$res['updated']++;
		} else {
			$res['created']++;
		}
	}

	return $res;
}

/**
 * REST trigger for the importer — lets an authorised admin run the import
 * remotely (and in batches via offset/limit). Writes meta directly with
 * update_post_meta(), so it has none of the core meta-in-REST restrictions.
 *
 * POST /wp-json/exovia/v1/import?images=1&update=1&offset=0&limit=10
 */
function exovia_register_import_route() {
	register_rest_route( 'exovia/v1', '/import', array(
		'methods'             => 'POST',
		'permission_callback' => function () { return current_user_can( 'manage_options' ); },
		'callback'            => function ( $req ) {
			@set_time_limit( 0 );
			return exovia_run_import(
				(bool) $req->get_param( 'update' ),
				(bool) $req->get_param( 'images' ),
				(int) $req->get_param( 'offset' ),
				(int) $req->get_param( 'limit' )
			);
		},
	) );
}
add_action( 'rest_api_init', 'exovia_register_import_route' );
