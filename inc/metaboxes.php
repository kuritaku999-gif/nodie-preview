<?php
/**
 * Meta boxes for the orphanage CPT.
 *
 * @package NODIE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes.
 */
function nodie_add_meta_boxes() {
	add_meta_box( 'nodie_basic', '拠点の基本情報', 'nodie_mb_basic', 'orphanage', 'normal', 'high' );
	add_meta_box( 'nodie_stats', '統計データ（開設年・人数など）', 'nodie_mb_stats', 'orphanage', 'normal', 'high' );
	add_meta_box( 'nodie_images', 'ギャラリー画像', 'nodie_mb_images', 'orphanage', 'normal', 'default' );
	add_meta_box( 'nodie_need', '今、必要な支援', 'nodie_mb_need', 'orphanage', 'normal', 'default' );
	add_meta_box( 'nodie_owner', 'オーナー紹介', 'nodie_mb_owner', 'orphanage', 'normal', 'default' );
	add_meta_box( 'nodie_supporters', 'サポーター', 'nodie_mb_supporters', 'orphanage', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'nodie_add_meta_boxes' );

/**
 * Field render helpers.
 */
function nodie_text_field( $post_id, $key, $label, $placeholder = '' ) {
	$val = esc_attr( get_post_meta( $post_id, $key, true ) );
	echo '<p><label style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html( $label ) . '</label>';
	echo '<input type="text" name="' . esc_attr( $key ) . '" value="' . $val . '" placeholder="' . esc_attr( $placeholder ) . '" style="width:100%;" /></p>';
}

function nodie_textarea_field( $post_id, $key, $label, $rows = 4 ) {
	$val = esc_textarea( get_post_meta( $post_id, $key, true ) );
	echo '<p><label style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html( $label ) . '</label>';
	echo '<textarea name="' . esc_attr( $key ) . '" rows="' . (int) $rows . '" style="width:100%;">' . $val . '</textarea></p>';
}

/**
 * Single image picker.
 */
function nodie_image_field( $post_id, $key, $label ) {
	$id  = (int) get_post_meta( $post_id, $key, true );
	$src = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	echo '<div class="nodie-img-field" style="margin-bottom:14px;">';
	echo '<label style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html( $label ) . '</label>';
	echo '<div class="nodie-img-preview" style="margin-bottom:6px;">';
	if ( $src ) {
		echo '<img src="' . esc_url( $src ) . '" style="max-width:160px;height:auto;border-radius:8px;border:1px solid #ddd;" />';
	}
	echo '</div>';
	echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $id ) . '" class="nodie-img-id" />';
	echo '<button type="button" class="button nodie-img-select">画像を選択</button> ';
	echo '<button type="button" class="button nodie-img-remove">削除</button>';
	echo '</div>';
}

/**
 * Multi image (gallery) picker — stores comma-separated attachment IDs.
 */
function nodie_gallery_field( $post_id, $key, $label, $hint = '' ) {
	$ids = get_post_meta( $post_id, $key, true );
	echo '<div class="nodie-gallery-field" style="margin-bottom:14px;">';
	echo '<label style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html( $label ) . '</label>';
	if ( $hint ) {
		echo '<p class="description" style="margin:0 0 6px;">' . esc_html( $hint ) . '</p>';
	}
	echo '<div class="nodie-gallery-preview" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:6px;">';
	if ( $ids ) {
		foreach ( array_filter( array_map( 'intval', explode( ',', $ids ) ) ) as $iid ) {
			$u = wp_get_attachment_image_url( $iid, 'thumbnail' );
			if ( $u ) {
				echo '<img src="' . esc_url( $u ) . '" style="width:72px;height:72px;object-fit:cover;border-radius:6px;border:1px solid #ddd;" />';
			}
		}
	}
	echo '</div>';
	echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $ids ) . '" class="nodie-gallery-ids" />';
	echo '<button type="button" class="button nodie-gallery-select">画像を選択／追加</button> ';
	echo '<button type="button" class="button nodie-gallery-clear">クリア</button>';
	echo '</div>';
}

/* ---------- Meta box renderers ---------- */

function nodie_mb_basic( $post ) {
	wp_nonce_field( 'nodie_save_meta', 'nodie_meta_nonce' );
	echo '<p class="description">タイトル欄に拠点名（例: ネパール カトマンズ孤児院）、本文に「この孤児院について」の説明文、抜粋にトップページのカードに出る短い紹介文を入力してください。アイキャッチ画像が詳細ページのヒーローとカードの写真になります。</p>';
	nodie_text_field( $post->ID, '_nodie_city_en', '英語地名（ヒーローに表示）', '例: Kathmandu, Nepal' );
	nodie_textarea_field( $post->ID, '_nodie_lead', 'ヒーローのリード文（改行可）', 3 );
	nodie_image_field( $post->ID, '_nodie_flag', '国旗画像' );
}

function nodie_mb_stats( $post ) {
	echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:0 20px;">';
	nodie_text_field( $post->ID, '_nodie_year', '開設年', '例: 2018' );
	nodie_text_field( $post->ID, '_nodie_children', '子どもたちの数', '例: 56' );
	nodie_text_field( $post->ID, '_nodie_staff', 'スタッフ数', '例: 12' );
	nodie_text_field( $post->ID, '_nodie_age', '対象年齢', '例: 3歳〜18歳' );
	echo '</div>';
}

function nodie_mb_images( $post ) {
	nodie_gallery_field( $post->ID, '_nodie_thumbs', '「この孤児院について」のサムネイル（3枚推奨）', '横並びの小さい写真。' );
	nodie_gallery_field( $post->ID, '_nodie_gallery', '「孤児院の様子」ギャラリー（4枚推奨）', '正方形グリッドの写真。' );
}

function nodie_mb_need( $post ) {
	nodie_textarea_field( $post->ID, '_nodie_need', '今、必要な支援の説明文（改行可）', 3 );
}

function nodie_mb_owner( $post ) {
	nodie_text_field( $post->ID, '_nodie_owner_name', 'オーナー名', '例: サンディープ・タパ' );
	nodie_text_field( $post->ID, '_nodie_owner_name_en', 'オーナー名（英語）', '例: Sandeep Thapa' );
	nodie_image_field( $post->ID, '_nodie_owner_photo', 'オーナー写真' );
	nodie_textarea_field( $post->ID, '_nodie_owner_text', '紹介文', 5 );
	nodie_text_field( $post->ID, '_nodie_owner_quote', '一言メッセージ（引用として表示）', '例: すべての子どもに、愛される経験を。' );
}

function nodie_mb_supporters( $post ) {
	$rows = get_post_meta( $post->ID, '_nodie_supporters', true );
	$rows = is_array( $rows ) ? $rows : array();
	echo '<p class="description">サポーターを行で追加できます。写真・お名前・地域を入力してください。</p>';
	echo '<div id="nodie-sup-rows">';
	if ( empty( $rows ) ) {
		nodie_sup_row( 0, array() );
	} else {
		$i = 0;
		foreach ( $rows as $row ) {
			nodie_sup_row( $i, $row );
			$i++;
		}
	}
	echo '</div>';
	echo '<button type="button" class="button button-primary" id="nodie-sup-add">＋ サポーターを追加</button>';

	// Template row for JS cloning.
	echo '<script type="text/html" id="nodie-sup-tpl">';
	nodie_sup_row( '__INDEX__', array() );
	echo '</script>';
}

function nodie_sup_row( $i, $row ) {
	$photo = isset( $row['photo'] ) ? (int) $row['photo'] : 0;
	$name  = isset( $row['name'] ) ? esc_attr( $row['name'] ) : '';
	$loc   = isset( $row['loc'] ) ? esc_attr( $row['loc'] ) : '';
	$src   = $photo ? wp_get_attachment_image_url( $photo, 'thumbnail' ) : '';
	echo '<div class="nodie-sup-row" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;padding:8px;background:#f6f7f7;border-radius:8px;">';
	echo '<div class="nodie-sup-img" style="flex:none;">';
	echo $src ? '<img src="' . esc_url( $src ) . '" style="width:54px;height:54px;border-radius:50%;object-fit:cover;" />' : '<span style="display:inline-block;width:54px;height:54px;border-radius:50%;background:#ddd;"></span>';
	echo '</div>';
	echo '<input type="hidden" class="nodie-sup-photo" name="_nodie_supporters[' . esc_attr( $i ) . '][photo]" value="' . esc_attr( $photo ) . '" />';
	echo '<button type="button" class="button nodie-sup-select">写真</button>';
	echo '<input type="text" class="nodie-sup-name" name="_nodie_supporters[' . esc_attr( $i ) . '][name]" value="' . $name . '" placeholder="お名前" style="flex:1;" />';
	echo '<input type="text" class="nodie-sup-loc" name="_nodie_supporters[' . esc_attr( $i ) . '][loc]" value="' . $loc . '" placeholder="地域" style="width:120px;" />';
	echo '<button type="button" class="button nodie-sup-remove">削除</button>';
	echo '</div>';
}

/**
 * Save meta.
 */
function nodie_save_meta( $post_id ) {
	if ( ! isset( $_POST['nodie_meta_nonce'] ) || ! wp_verify_nonce( $_POST['nodie_meta_nonce'], 'nodie_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_keys = array(
		'_nodie_city_en', '_nodie_lead', '_nodie_year', '_nodie_children', '_nodie_staff',
		'_nodie_age', '_nodie_need', '_nodie_owner_name', '_nodie_owner_name_en',
		'_nodie_owner_text', '_nodie_owner_quote',
	);
	foreach ( $text_keys as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $post_id, $k, sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) );
		}
	}

	$id_keys = array( '_nodie_flag', '_nodie_owner_photo' );
	foreach ( $id_keys as $k ) {
		update_post_meta( $post_id, $k, isset( $_POST[ $k ] ) ? (int) $_POST[ $k ] : 0 );
	}

	$gallery_keys = array( '_nodie_thumbs', '_nodie_gallery' );
	foreach ( $gallery_keys as $k ) {
		$raw   = isset( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : '';
		$clean = implode( ',', array_filter( array_map( 'intval', explode( ',', $raw ) ) ) );
		update_post_meta( $post_id, $k, $clean );
	}

	// Supporters repeater.
	$sup = array();
	if ( isset( $_POST['_nodie_supporters'] ) && is_array( $_POST['_nodie_supporters'] ) ) {
		foreach ( $_POST['_nodie_supporters'] as $row ) {
			$name  = isset( $row['name'] ) ? sanitize_text_field( wp_unslash( $row['name'] ) ) : '';
			$loc   = isset( $row['loc'] ) ? sanitize_text_field( wp_unslash( $row['loc'] ) ) : '';
			$photo = isset( $row['photo'] ) ? (int) $row['photo'] : 0;
			if ( '' === $name && '' === $loc && ! $photo ) {
				continue;
			}
			$sup[] = array( 'photo' => $photo, 'name' => $name, 'loc' => $loc );
		}
	}
	update_post_meta( $post_id, '_nodie_supporters', $sup );
}
add_action( 'save_post_orphanage', 'nodie_save_meta' );

/**
 * Admin assets (media uploader + repeater JS).
 */
function nodie_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'orphanage' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'nodie-admin', NODIE_URI . '/assets/js/admin-media.js', array( 'jquery' ), NODIE_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'nodie_admin_assets' );
