<?php
/**
 * Custom Post Type: orphanage (拠点 / 孤児院)
 *
 * @package NODIE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nodie_register_cpt() {
	$labels = array(
		'name'               => __( '拠点（孤児院）', 'nodie' ),
		'singular_name'      => __( '拠点', 'nodie' ),
		'menu_name'          => __( '拠点（孤児院）', 'nodie' ),
		'add_new'            => __( '新規拠点を追加', 'nodie' ),
		'add_new_item'       => __( '新規拠点を追加', 'nodie' ),
		'edit_item'          => __( '拠点を編集', 'nodie' ),
		'new_item'           => __( '新規拠点', 'nodie' ),
		'view_item'          => __( '拠点を表示', 'nodie' ),
		'search_items'       => __( '拠点を検索', 'nodie' ),
		'not_found'          => __( '拠点が見つかりません', 'nodie' ),
		'not_found_in_trash' => __( 'ゴミ箱に拠点はありません', 'nodie' ),
		'all_items'          => __( 'すべての拠点', 'nodie' ),
	);

	$args = array(
		'labels'        => $labels,
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => true,
		'menu_icon'     => 'dashicons-location-alt',
		'menu_position' => 5,
		'rewrite'       => array( 'slug' => 'orphanage', 'with_front' => false ),
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
	);

	register_post_type( 'orphanage', $args );
}
add_action( 'init', 'nodie_register_cpt' );

/**
 * Flush rewrite rules once on activation (handled via sample-data activation hook too).
 */
function nodie_rewrite_flush() {
	nodie_register_cpt();
	flush_rewrite_rules();
}
