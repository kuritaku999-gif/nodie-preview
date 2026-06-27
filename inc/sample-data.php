<?php
/**
 * Sample data importer — runs once on theme activation.
 * Sideloads bundled images into the media library and creates 4 orphanage posts,
 * a primary menu, and flushes rewrite rules so the site looks like the preview immediately.
 *
 * @package NODIE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sideload a bundled theme image into the media library (cached per path).
 *
 * @param string $rel Relative path under assets/img/.
 * @return int Attachment ID (0 on failure).
 */
function nodie_sideload_asset( $rel ) {
	static $cache = array();
	if ( isset( $cache[ $rel ] ) ) {
		return $cache[ $rel ];
	}

	$file = NODIE_DIR . '/assets/img/' . $rel;
	if ( ! file_exists( $file ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload = wp_upload_bits( basename( $file ), null, file_get_contents( $file ) );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $upload['file'], null );
	$attach   = array(
		'post_mime_type' => $filetype['type'],
		'post_title'     => sanitize_file_name( pathinfo( $file, PATHINFO_FILENAME ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);
	$attach_id = wp_insert_attachment( $attach, $upload['file'] );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}
	$meta = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
	wp_update_attachment_metadata( $attach_id, $meta );

	$cache[ $rel ] = $attach_id;
	return $attach_id;
}

/**
 * Sideload a comma list of relative paths → comma list of attachment IDs.
 */
function nodie_sideload_list( $paths ) {
	$ids = array();
	foreach ( $paths as $p ) {
		$id = nodie_sideload_asset( $p );
		if ( $id ) {
			$ids[] = $id;
		}
	}
	return implode( ',', $ids );
}

/**
 * Orphanage seed data.
 */
function nodie_sample_orphanages() {
	$about_extra = "教育や食事の支援はもちろん、心のケアも大切にし、一人ひとりの「自分らしい未来」を応援しています。";
	$thumbs      = array( 'detail/02_left_thumb_meal.jpg', 'detail/03_left_thumb_group.jpg', 'detail/04_left_thumb_room.jpg' );
	$gallery     = array( 'detail/06_right_grid_meal.jpg', 'detail/07_right_grid_group.jpg', 'detail/08_right_grid_room.jpg', 'detail/09_right_grid_study.jpg' );
	$supporters  = array(
		array( 'photo' => 'supporters/left_supporter_01.jpg', 'name' => '山本 優子さん', 'loc' => '東京都' ),
		array( 'photo' => 'supporters/left_supporter_02.jpg', 'name' => '佐藤 健一さん', 'loc' => '大阪府' ),
		array( 'photo' => 'supporters/right_supporter_01.jpg', 'name' => 'Emily Brown さん', 'loc' => 'Australia' ),
		array( 'photo' => 'supporters/right_supporter_02.jpg', 'name' => '鈴木ファミリーさん', 'loc' => '愛知県' ),
		array( 'photo' => 'supporters/right_supporter_03.jpg', 'name' => '田中 翔太さん', 'loc' => '福岡県' ),
		array( 'photo' => 'supporters/right_supporter_04.jpg', 'name' => '株式会社グローバルリンク', 'loc' => '東京都' ),
	);

	return array(
		array(
			'title'    => 'ネパール カトマンズ孤児院',
			'excerpt'  => "カトマンズの丘の上にある小さな家。\n家庭的な環境で、子どもたちが\n安心して暮らしています。",
			'photo'    => 'photos/02_nepal_kathmandu_photo.png',
			'flag'     => 'flags/flag_nepal.png',
			'city_en'  => 'Kathmandu, Nepal',
			'lead'     => "ヒマラヤのふもとで、\n子どもたちの未来を育んでいます。",
			'year'     => '2018', 'children' => '56', 'staff' => '12', 'age' => '3歳〜18歳',
			'about'    => 'カトマンズの丘の上にある小さな家。家庭的な環境で、子どもたちが安心して暮らしています。' . $about_extra,
			'thumbs'   => $thumbs, 'gallery' => $gallery,
			'owner_name' => 'サンディープ・タパ', 'owner_en' => 'Sandeep Thapa', 'owner_photo' => 'detail/10_right_owner_portrait.jpg',
			'owner_text' => '子どもたちが安心して笑える「家」をつくりたいという想いから、この孤児院を開設しました。ここでは、宿泊や食事だけでなく、教育の機会や心のケアを大切にしています。子どもたちが自分の夢を持ち、未来に向かって歩いていけるよう、地域の方々や世界中の支援者の皆さまと共に、日々取り組んでいます。',
			'owner_quote' => 'すべての子どもに、愛される経験を。',
			'need'     => "冬の防寒着や学用品が不足しています。\n子どもたちの学びと成長を、温かく長期的につないでください。",
			'supporters' => $supporters,
		),
		array(
			'title'    => 'スリランカ コロンボ孤児院',
			'excerpt'  => "コロンボ郊外の緑に囲まれた施設。\n教育と栄養を大切にしながら、\n笑顔あふれる毎日を送っています。",
			'photo'    => 'photos/03_sri_lanka_colombo_photo.png',
			'flag'     => 'flags/flag_sri_lanka.png',
			'city_en'  => 'Colombo, Sri Lanka',
			'lead'     => "緑あふれる街で、\n学びと笑顔を育んでいます。",
			'year'     => '2019', 'children' => '48', 'staff' => '10', 'age' => '4歳〜18歳',
			'about'    => 'コロンボ郊外の緑に囲まれた施設。教育と栄養を大切にしながら、笑顔あふれる毎日を送っています。' . $about_extra,
			'thumbs'   => $thumbs, 'gallery' => $gallery,
			'owner_name' => '', 'owner_en' => '', 'owner_photo' => '',
			'owner_text' => '', 'owner_quote' => '',
			'need'     => "学用品と給食の支援を必要としています。\n子どもたちの学びを支えてください。",
			'supporters' => array_slice( $supporters, 0, 4 ),
		),
		array(
			'title'    => 'ベトナム ハノイ孤児院',
			'excerpt'  => "ハノイの中心部で運営する施設。\n学びや遊びの機会を通して、\n子どもたちの可能性を育んでいます。",
			'photo'    => 'photos/04_vietnam_hanoi_photo.png',
			'flag'     => 'flags/flag_vietnam.png',
			'city_en'  => 'Hanoi, Vietnam',
			'lead'     => "街の中心で、\n子どもたちの可能性を広げています。",
			'year'     => '2020', 'children' => '42', 'staff' => '9', 'age' => '3歳〜18歳',
			'about'    => 'ハノイの中心部で運営する施設。学びや遊びの機会を通して、子どもたちの可能性を育んでいます。' . $about_extra,
			'thumbs'   => $thumbs, 'gallery' => $gallery,
			'owner_name' => '', 'owner_en' => '', 'owner_photo' => '',
			'owner_text' => '', 'owner_quote' => '',
			'need'     => "学びと遊びのための環境整備を進めています。\nあたたかいご支援をお願いします。",
			'supporters' => array_slice( $supporters, 0, 4 ),
		),
		array(
			'title'    => 'アフガニスタン カブール孤児院',
			'excerpt'  => "カブールの安全な地域にある施設。\n心のケアと教育支援を中心に、\n子どもたちの未来を支えています。",
			'photo'    => 'photos/05_afghanistan_kabul_photo.png',
			'flag'     => 'flags/flag_afghanistan.png',
			'city_en'  => 'Kabul, Afghanistan',
			'lead'     => "安全な居場所で、\n子どもたちの心と未来を守っています。",
			'year'     => '2021', 'children' => '38', 'staff' => '8', 'age' => '5歳〜18歳',
			'about'    => 'カブールの安全な地域にある施設。心のケアと教育支援を中心に、子どもたちの未来を支えています。' . $about_extra,
			'thumbs'   => $thumbs, 'gallery' => $gallery,
			'owner_name' => '', 'owner_en' => '', 'owner_photo' => '',
			'owner_text' => '', 'owner_quote' => '',
			'need'     => "防寒具や医療品が不足しています。\n子どもたちの安全な毎日を支えてください。",
			'supporters' => array_slice( $supporters, 0, 4 ),
		),
	);
}

/**
 * Run the importer once on activation.
 */
function nodie_run_sample_import() {
	// Always (re)register CPT + flush so permalinks work.
	if ( function_exists( 'nodie_register_cpt' ) ) {
		nodie_register_cpt();
	}
	flush_rewrite_rules();

	if ( get_option( 'nodie_sample_imported' ) ) {
		return;
	}

	$menu_items = array();

	foreach ( nodie_sample_orphanages() as $data ) {
		// Skip if a post with this title already exists.
		$dupes = get_posts( array(
			'post_type'      => 'orphanage',
			'title'          => $data['title'],
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		) );
		if ( ! empty( $dupes ) ) {
			continue;
		}

		$post_id = wp_insert_post( array(
			'post_type'    => 'orphanage',
			'post_status'  => 'publish',
			'post_title'   => $data['title'],
			'post_content' => $data['about'],
			'post_excerpt' => $data['excerpt'],
		) );
		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		// Featured image.
		$thumb_id = nodie_sideload_asset( $data['photo'] );
		if ( $thumb_id ) {
			set_post_thumbnail( $post_id, $thumb_id );
		}

		update_post_meta( $post_id, '_nodie_flag', nodie_sideload_asset( $data['flag'] ) );
		update_post_meta( $post_id, '_nodie_city_en', $data['city_en'] );
		update_post_meta( $post_id, '_nodie_lead', $data['lead'] );
		update_post_meta( $post_id, '_nodie_year', $data['year'] );
		update_post_meta( $post_id, '_nodie_children', $data['children'] );
		update_post_meta( $post_id, '_nodie_staff', $data['staff'] );
		update_post_meta( $post_id, '_nodie_age', $data['age'] );
		update_post_meta( $post_id, '_nodie_thumbs', nodie_sideload_list( $data['thumbs'] ) );
		update_post_meta( $post_id, '_nodie_gallery', nodie_sideload_list( $data['gallery'] ) );
		update_post_meta( $post_id, '_nodie_need', $data['need'] );
		update_post_meta( $post_id, '_nodie_owner_name', $data['owner_name'] );
		update_post_meta( $post_id, '_nodie_owner_name_en', $data['owner_en'] );
		update_post_meta( $post_id, '_nodie_owner_photo', $data['owner_photo'] ? nodie_sideload_asset( $data['owner_photo'] ) : 0 );
		update_post_meta( $post_id, '_nodie_owner_text', $data['owner_text'] );
		update_post_meta( $post_id, '_nodie_owner_quote', $data['owner_quote'] );

		$sup_rows = array();
		foreach ( $data['supporters'] as $s ) {
			$sup_rows[] = array(
				'photo' => nodie_sideload_asset( $s['photo'] ),
				'name'  => $s['name'],
				'loc'   => $s['loc'],
			);
		}
		update_post_meta( $post_id, '_nodie_supporters', $sup_rows );
	}

	nodie_create_primary_menu();

	update_option( 'nodie_sample_imported', 1 );
}
add_action( 'after_switch_theme', 'nodie_run_sample_import' );

/**
 * Create a primary nav menu if none assigned.
 */
function nodie_create_primary_menu() {
	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! empty( $locations['primary'] ) ) {
		return;
	}

	$menu_name = 'メインメニュー';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = $menu->term_id;
	}
	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	$home    = home_url( '/' );
	$archive = get_post_type_archive_link( 'orphanage' );
	$items   = array(
		array( 'title' => 'グローバル拠点', 'url' => $home . '#bases' ),
		array( 'title' => '想い', 'url' => $home . '#belief' ),
		array( 'title' => '活動', 'url' => $home . '#worldwide' ),
		array( 'title' => '拠点一覧', 'url' => $archive ? $archive : $home ),
	);
	foreach ( $items as $it ) {
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'  => $it['title'],
			'menu-item-url'    => $it['url'],
			'menu-item-status' => 'publish',
			'menu-item-type'   => 'custom',
		) );
	}

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}
