<?php
/**
 * Plugin Name: BB Articles Sync
 * Description: Brings articles, images and SEO fields from the BB-Articles GitHub repo into WordPress as drafts. Never publishes.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

const BB_SYNC_REPO = 'bbusiness2027/BB-Articles';

function bb_sync_base() {
	if ( defined( 'BB_SYNC_BASE' ) ) { return BB_SYNC_BASE; }
	$r   = wp_remote_get( 'https://api.github.com/repos/' . BB_SYNC_REPO . '/commits/main', array( 'timeout' => 15, 'headers' => array( 'Accept' => 'application/vnd.github.sha' ) ) );
	$sha = 200 === wp_remote_retrieve_response_code( $r ) ? trim( wp_remote_retrieve_body( $r ) ) : '';
	return 'https://raw.githubusercontent.com/' . BB_SYNC_REPO . '/' . ( preg_match( '/^[0-9a-f]{40}$/', $sha ) ? $sha : 'main' ) . '/';
}

function bb_sync_url( $base, $path ) {
	return $base . implode( '/', array_map( 'rawurlencode', explode( '/', $path ) ) );
}

function bb_sync_get( $base, $path ) {
	$r = wp_remote_get( bb_sync_url( $base, $path ), array( 'timeout' => 30 ) );
	if ( is_wp_error( $r ) ) { return $r; }
	if ( 200 !== wp_remote_retrieve_response_code( $r ) ) { return new WP_Error( 'bb', 'Could not read ' . $path ); }
	return wp_remote_retrieve_body( $r );
}

function bb_sync_find( $item ) {
	$q = get_posts( array( 'post_type' => 'post', 'post_status' => array( 'publish', 'draft', 'pending', 'future', 'private', 'trash' ), 'meta_key' => '_bb_article', 'meta_value' => $item['article'], 'numberposts' => 1 ) );
	if ( $q ) { return $q[0]; }
	$p = empty( $item['wp_id'] ) ? null : get_post( (int) $item['wp_id'] );
	return ( $p && 'post' === $p->post_type ) ? $p : null;
}

function bb_sync_image( $base, $folder, $img, $post_id ) {
	$file = sanitize_file_name( $img['file'] );
	$old  = empty( $img['wp_id'] ) ? null : get_post( (int) $img['wp_id'] );
	if ( $old && 'attachment' === $old->post_type && wp_basename( (string) get_attached_file( $old->ID ) ) === $file && file_exists( get_attached_file( $old->ID ) ) ) { return $old->ID; }
	$q = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_bb_image', 'meta_value' => $file, 'numberposts' => 1 ) );
	if ( $q && file_exists( (string) get_attached_file( $q[0]->ID ) ) ) { return $q[0]->ID; }
	$tmp = download_url( bb_sync_url( $base, $folder . '/images/' . $img['file'] ), 60 );
	if ( is_wp_error( $tmp ) ) { return $tmp; }
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), $post_id, null, array( 'post_title' => wp_slash( $img['title'] ), 'post_excerpt' => wp_slash( $img['caption'] ), 'post_content' => wp_slash( $img['description'] ) ) );
	if ( is_wp_error( $id ) ) { wp_delete_file( $tmp ); return $id; }
	update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $img['alt'] ) );
	update_post_meta( $id, '_bb_image', $file );
	return $id;
}

/** Writes one article. Existing posts keep their own slug, status and date. New ones are drafts. */
function bb_sync_write( $base, $item ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$json = bb_sync_get( $base, $item['folder'] . '/post.json' );
	$html = bb_sync_get( $base, $item['folder'] . '/content.html' );
	if ( is_wp_error( $json ) ) { return $json; }
	if ( is_wp_error( $html ) ) { return $html; }
	$d = json_decode( $json, true );
	if ( ! is_array( $d ) || empty( $d['title'] ) || strlen( $html ) < 200 ) { return new WP_Error( 'bb', 'Article files are incomplete' ); }

	$post = bb_sync_find( $item );
	if ( $post && 'trash' === $post->post_status ) { wp_untrash_post( $post->ID ); }
	$is_new = ! $post;
	$id     = $post ? $post->ID : 0;
	if ( $is_new ) {
		$new = array( 'post_type' => 'post', 'post_status' => 'draft', 'post_title' => $d['title'], 'post_name' => $d['slug'] );
		if ( ! empty( $item['wp_id'] ) && ! get_post( (int) $item['wp_id'] ) ) { $new['import_id'] = (int) $item['wp_id']; }
		$id = wp_insert_post( wp_slash( $new ), true );
		if ( is_wp_error( $id ) ) { return $id; }
		update_post_meta( $id, '_bb_article', $item['article'] );
	}
	foreach ( $d['images'] as $img ) {
		$att = bb_sync_image( $base, $item['folder'], $img, $id );
		if ( is_wp_error( $att ) ) { if ( $is_new ) { wp_delete_post( $id, true ); } return $att; }
		$html = str_replace( 'src="images/' . $img['file'] . '"', 'src="' . esc_url( wp_get_attachment_url( $att ) ) . '"', $html );
		$html = str_replace( array( '"id":' . $img['wp_id'] . ',', 'wp-image-' . $img['wp_id'] . '"' ), array( '"id":' . $att . ',', 'wp-image-' . $att . '"' ), $html );
	}
	$up = array( 'ID' => $id, 'post_title' => $d['title'], 'post_content' => wp_kses_post( $html ), 'post_excerpt' => $d['seo_description'] );
	if ( $post && 'trash' === $post->post_status ) { $up['post_status'] = 'draft'; }
	$r = wp_update_post( wp_slash( $up ), true );
	if ( is_wp_error( $r ) ) { return $r; }
	$cat = empty( $d['category'] ) ? false : get_term_by( 'name', $d['category'], 'category' );
	if ( $is_new && $cat ) { wp_set_post_categories( $id, array( $cat->term_id ) ); }
	$meta = array( 'rank_math_title' => $d['seo_title'], 'rank_math_description' => $d['seo_description'], 'rank_math_focus_keyword' => $d['focus_keyword'], 'rank_math_advanced_robots' => $d['advanced_robots'] );
	if ( $is_new ) { $meta['rank_math_robots'] = array( 'noindex', 'nofollow' ); }
	foreach ( $meta as $k => $v ) { update_post_meta( $id, $k, wp_slash( $v ) ); }
	bb_sync_mark( $id, $item );
	return $id;
}

function bb_sync_mark( $id, $item ) {
	update_post_meta( $id, '_bb_article', $item['article'] );
	update_post_meta( $id, '_bb_saved', get_post( $id )->post_modified_gmt );
	$seen = get_option( 'bb_sync_seen', array() );
	$seen[ $item['article'] ] = $item['hash'];
	update_option( 'bb_sync_seen', $seen, false );
}

function bb_sync_index( $base ) {
	$raw = bb_sync_get( $base, 'articles.json' );
	if ( is_wp_error( $raw ) ) { return $raw; }
	$list = json_decode( $raw, true );
	return is_array( $list ) ? $list : new WP_Error( 'bb', 'articles.json is not readable' );
}

/** Automatic run: only new or changed articles, only drafts, never a post edited by hand on the site. */
function bb_sync_run() {
	if ( get_transient( 'bb_sync_lock' ) ) { return array( 'status' => 'busy, try again in a minute' ); }
	set_transient( 'bb_sync_lock', 1, 60 );
	$base = bb_sync_base();
	$list = bb_sync_index( $base );
	if ( is_wp_error( $list ) ) { return array( 'status' => $list->get_error_message() ); }
	$out = array();
	foreach ( $list as $item ) {
		$seen = get_option( 'bb_sync_seen', array() );
		$no   = $item['article'];
		if ( isset( $seen[ $no ] ) && $seen[ $no ] === $item['hash'] ) { $out[ $no ] = 'no change'; continue; }
		$post = bb_sync_find( $item );
		if ( $post && ! isset( $seen[ $no ] ) ) { bb_sync_mark( $post->ID, $item ); $out[ $no ] = 'already on the site'; continue; }
		if ( ! $post && isset( $seen[ $no ] ) ) { $out[ $no ] = 'deleted on the site, use Restore'; continue; }
		if ( $post && 'draft' !== $post->post_status ) { $out[ $no ] = 'not a draft, left alone'; continue; }
		if ( $post && get_post_meta( $post->ID, '_bb_saved', true ) !== $post->post_modified_gmt ) { $out[ $no ] = 'edited on the site, left alone'; continue; }
		$r          = bb_sync_write( $base, $item );
		$out[ $no ] = is_wp_error( $r ) ? $r->get_error_message() : 'saved as draft ' . $r;
	}
	update_option( 'bb_sync_last', array( 'time' => time(), 'result' => $out ), false );
	return array( 'status' => 'done', 'articles' => $out );
}

add_action( 'bb_sync_hourly', 'bb_sync_run' );
register_activation_hook( __FILE__, function () { if ( ! wp_next_scheduled( 'bb_sync_hourly' ) ) { wp_schedule_event( time() + 60, 'hourly', 'bb_sync_hourly' ); } } );
register_deactivation_hook( __FILE__, function () { wp_clear_scheduled_hook( 'bb_sync_hourly' ); } );

add_action( 'admin_menu', function () { add_management_page( 'BB Articles', 'BB Articles', 'manage_options', 'bb-articles', 'bb_sync_page' ); } );

add_action( 'admin_post_bb_restore', function () {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Not allowed' ); }
	check_admin_referer( 'bb_restore' );
	$no   = isset( $_POST['article'] ) ? sanitize_text_field( wp_unslash( $_POST['article'] ) ) : '';
	$base = bb_sync_base();
	$list = bb_sync_index( $base );
	$msg  = is_wp_error( $list ) ? $list->get_error_message() : 'Article not found';
	if ( ! is_wp_error( $list ) ) {
		foreach ( $list as $item ) {
			if ( $item['article'] === $no ) { $r = bb_sync_write( $base, $item ); $msg = is_wp_error( $r ) ? $r->get_error_message() : 'Article ' . $no . ' is restored.'; }
		}
	}
	wp_safe_redirect( add_query_arg( 'bb_msg', rawurlencode( $msg ), admin_url( 'tools.php?page=bb-articles' ) ) );
	exit;
} );

function bb_sync_page() {
	$list = bb_sync_index( bb_sync_base() );
	echo '<div class="wrap"><h1>BB Articles</h1><p>Restore brings back the text, images and SEO fields from GitHub. A deleted article returns as a draft. A live article keeps its address and stays live.</p>';
	if ( isset( $_GET['bb_msg'] ) ) { echo '<div class="notice notice-info"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['bb_msg'] ) ) ) . '</p></div>'; }
	if ( is_wp_error( $list ) ) { echo '<p>' . esc_html( $list->get_error_message() ) . '</p></div>'; return; }
	echo '<table class="widefat striped"><thead><tr><th>No.</th><th>Article</th><th>On the website</th><th></th></tr></thead><tbody>';
	foreach ( $list as $item ) {
		$p = bb_sync_find( $item );
		echo '<tr><td>' . esc_html( $item['article'] ) . '</td><td>' . ( $p ? '<a href="' . esc_url( (string) get_edit_post_link( $p->ID ) ) . '">' . esc_html( $item['title'] ) . '</a>' : esc_html( $item['title'] ) ) . '</td><td>' . esc_html( $p ? $p->post_status : 'missing' ) . '</td><td><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="bb_restore"><input type="hidden" name="article" value="' . esc_attr( $item['article'] ) . '">';
		wp_nonce_field( 'bb_restore' );
		echo '<button class="button button-primary">Restore</button></form></td></tr>';
	}
	echo '</tbody></table></div>';
}
