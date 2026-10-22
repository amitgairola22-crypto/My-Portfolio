<?php
/**
 * One-time, admin-click-triggered migration: imports the 122 News/
 * Newsletter/Press-Release blog posts seeded locally (client's old
 * 2015-2021 blog archive) into whatever DB this runs on. Same pattern as
 * migrate-2026-bracket-fix.php (and the earlier seed-2026-field.php /
 * fix-2026-teams-games.php / migrate-create-recruits-pages.php
 * migrations) — DB content doesn't travel through the theme-files deploy
 * pipeline, so this is how it reaches production. Waits for a manual
 * admin click rather than auto-running on deploy. Self-destructs after a
 * successful run: removes its own require_once line from functions.php,
 * deletes this file, the data JSON, and the bundled image assets.
 *
 * Source data: inc/migrate-2026-news-import-data.json (exported from the
 * local `post` table — title, slug, content, excerpt, date, status,
 * categories, featured-image filename). Nine distinct featured-image
 * files are bundled in inc/migrate-2026-news-import-assets/.
 *
 * Idempotent per post: skipped (not duplicated) if a post of type `post`
 * with the same slug already exists on the target DB.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_import_2026_news' );
	$url   = admin_url( 'admin-post.php?action=cop_import_2026_news&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — imports the 122 News/Newsletter/Press-Release blog posts (with featured images) into this site. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_import_2026_news', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_import_2026_news' ) ) {
		wp_die( 'Not authorized.' );
	}

	$log      = array();
	$dir      = get_stylesheet_directory() . '/inc';
	$data_file = $dir . '/migrate-2026-news-import-data.json';
	$assets_dir = $dir . '/migrate-2026-news-import-assets';

	$posts = json_decode( file_get_contents( $data_file ), true );
	if ( ! is_array( $posts ) ) {
		wp_die( 'Could not read migration data file.' );
	}

	$author_id   = get_current_user_id();
	$created     = 0;
	$skipped     = 0;
	$attached_fx = array(); // cache: filename -> attachment ID, so repeated images upload once per run.

	foreach ( $posts as $row ) {
		$existing = get_page_by_path( $row['slug'], OBJECT, 'post' );
		if ( $existing ) {
			$log[] = "Post \"{$row['slug']}\": already exists (ID {$existing->ID}), skipped";
			$skipped++;
			continue;
		}

		$post_id = wp_insert_post( array(
			'post_type'    => 'post',
			'post_status'  => $row['status'],
			'post_title'   => $row['title'],
			'post_name'    => $row['slug'],
			'post_content' => $row['content'],
			'post_excerpt' => $row['excerpt'],
			'post_date'    => $row['date'],
			'post_author'  => $author_id,
		), true );

		if ( is_wp_error( $post_id ) ) {
			$log[] = "Post \"{$row['slug']}\": FAILED to insert - " . $post_id->get_error_message();
			continue;
		}

		// Categories: match by name, create if missing (mirrors local taxonomy).
		$term_ids = array();
		foreach ( $row['categories'] as $slug => $name ) {
			$term = get_term_by( 'slug', $slug, 'category' );
			if ( ! $term ) {
				$new_term = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
				$term_ids[] = is_wp_error( $new_term ) ? null : $new_term['term_id'];
			} else {
				$term_ids[] = $term->term_id;
			}
		}
		wp_set_post_categories( $post_id, array_filter( $term_ids ) );

		// Featured image: copy the bundled file into this site's uploads dir for the post's month, then attach.
		if ( ! empty( $row['thumb_file'] ) ) {
			$filename = $row['thumb_file'];
			if ( isset( $attached_fx[ $filename ] ) ) {
				set_post_thumbnail( $post_id, $attached_fx[ $filename ] );
			} else {
				$src = $assets_dir . '/' . $filename;
				if ( ! file_exists( $src ) ) {
					$log[] = "Post \"{$row['slug']}\": image asset \"$filename\" not found, skipped image";
				} else {
					$upload_dir = wp_upload_dir( $row['date'] );
					$unique     = wp_unique_filename( $upload_dir['path'], $filename );
					$dest       = $upload_dir['path'] . '/' . $unique;
					if ( copy( $src, $dest ) ) {
						$filetype   = wp_check_filetype( $unique );
						$attach_id  = wp_insert_attachment( array(
							'post_mime_type' => $filetype['type'],
							'post_title'     => sanitize_file_name( $unique ),
							'post_status'    => 'inherit',
						), $dest, $post_id );
						require_once ABSPATH . 'wp-admin/includes/image.php';
						wp_update_attachment_metadata( $attach_id, wp_generate_attachment_metadata( $attach_id, $dest ) );
						if ( ! empty( $row['thumb_alt'] ) ) {
							update_post_meta( $attach_id, '_wp_attachment_image_alt', $row['thumb_alt'] );
						}
						set_post_thumbnail( $post_id, $attach_id );
						$attached_fx[ $filename ] = $attach_id;
					} else {
						$log[] = "Post \"{$row['slug']}\": could not copy image \"$filename\"";
					}
				}
			}
		}

		$log[] = "Post \"{$row['slug']}\": created (ID $post_id)";
		$created++;
	}

	array_unshift( $log, "Done: $created created, $skipped already existed and were skipped." );

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}

	// Self-destruct: drop the require_once line from functions.php, delete this file, the data JSON, and the image assets.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/migrate-2026-news-import.php';";
	if ( false !== strpos( $contents, $needle ) ) {
		$contents = str_replace( "\n" . $needle, '', $contents );
		$contents = str_replace( $needle, '', $contents );
		file_put_contents( $functions_file, $contents );
		$log[] = 'Removed require_once from functions.php.';
	}

	@unlink( $data_file );
	foreach ( glob( $assets_dir . '/*' ) as $f ) {
		@unlink( $f );
	}
	@rmdir( $assets_dir );

	$self = __FILE__;
	register_shutdown_function( function () use ( $self ) {
		@unlink( $self );
	} );

	// Self-destruct removes this file's own admin_notices hook before any
	// later page load fires, so render the confirmation directly, now, in
	// this same request, instead of redirect-and-show-notice.
	wp_die(
		'<h1>City of Palms news import complete</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
