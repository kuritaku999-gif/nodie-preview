<?php
/**
 * Theme Customizer — site-wide & top page storytelling settings.
 *
 * @package NODIE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values (also used as fallbacks in templates).
 */
function nodie_defaults() {
	return array(
		'nodie_donate_url'    => '#',

		'nodie_hero_title'    => "誰も、\nひとりにしない。",
		'nodie_hero_sub'      => "家族を失った子どもたちに、\nあたたかい居場所と、\n未来への第一歩を。",

		'nodie_bases_head'    => 'グローバル拠点',
		'nodie_bases_lead'    => '世界中に、子どもたちの居場所を広げています。',

		'nodie_belief_title'  => 'Our Belief',
		'nodie_belief_text'   => "ゼロから始まる子どもたちがいます。\n家族も、家も、明日の約束もない。\nでも「何もない」は「何にでもなれる」と同じこと。\nNØDiEは、そんな子どもたちの「最初の居場所」になります。",

		'nodie_ns_head'       => 'Name Story',
		'nodie_ns_sub'        => 'NØDiEに込めた想い',
		'nodie_ns1_key'       => 'Node',
		'nodie_ns1_word'      => 'つながりの起点',
		'nodie_ns1_desc'      => "子どもたちが世界と出会い、\nつながっていく最初の場所",
		'nodie_ns2_key'       => 'Ø',
		'nodie_ns2_word'      => '無限の可能性',
		'nodie_ns2_desc'      => "「ゼロ」は空っぽじゃない\n何にでもなれる可能性の器",
		'nodie_ns3_key'       => 'i',
		'nodie_ns3_word'      => '見えない未来',
		'nodie_ns3_desc'      => "まだ目には見えないけれど、\n確かにそこにある未来",
		'nodie_ns4_key'       => 'No Die',
		'nodie_ns4_word'      => '見捨てない',
		'nodie_ns4_desc'      => "どんな状況でも、\n私たちはこの手を離さない",

		'nodie_story_text'    => "世界中に、今この瞬間も\nひとりぼっちで夜を過ごす\n子どもたちがいます。\n私たちは、その子たちの手を取り、\n「おかえり」と言える場所をつくります。",
		'nodie_promise_eyebrow' => '— Our Promise —',
		'nodie_promise_big'   => 'この手は、離さない。',

		'nodie_ww_text'       => "NØDiEは、国境を越えて子どもたちを支える\nグローバルな孤児院ネットワークを\n目指しています。",
		'nodie_ww_more_url'   => '#',
		'nodie_stat1_label'   => '拠点数',
		'nodie_stat1_num'     => '4',
		'nodie_stat1_small'   => 'ヶ国',
		'nodie_stat1_note'    => '（拡大中）',
		'nodie_stat2_label'   => '支援する子どもたち',
		'nodie_stat2_num'     => '500+',
		'nodie_stat2_small'   => '人以上',
		'nodie_stat2_note'    => '※延べ',
		'nodie_stat3_label'   => '現地スタッフ',
		'nodie_stat3_num'     => '100+',
		'nodie_stat3_small'   => '人以上',
		'nodie_stat3_note'    => '',
		'nodie_stat4_label'   => '支援者・パートナー',
		'nodie_stat4_num'     => '1,000+',
		'nodie_stat4_small'   => '人以上',
		'nodie_stat4_note'    => '',

		'nodie_cta_title'     => '一緒に、居場所をつくりませんか。',
		'nodie_cta_sub'       => 'あなたの力が、子どもたちの未来になります。',
		'nodie_cta_btn2_label'=> '活動を知る',
		'nodie_cta_btn2_url'  => '#',

		'nodie_footer_copy'   => '© 2026 NØDiE Global Orphanage Network',
		'nodie_sns_instagram' => '',
		'nodie_sns_facebook'  => '',
		'nodie_sns_x'         => '',
		'nodie_sns_youtube'   => '',
	);
}

/**
 * Get a customizer value with default fallback.
 */
function nodie_opt( $key ) {
	$defaults = nodie_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

function nodie_customize_register( $wp_customize ) {
	$defaults = nodie_defaults();

	// Helper closures.
	$add_text = function ( $section, $key, $label, $type = 'text' ) use ( $wp_customize, $defaults ) {
		$wp_customize->add_setting( $key, array(
			'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
			'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : ( false !== strpos( $key, '_url' ) || false !== strpos( $key, 'sns_' ) ? 'esc_url_raw' : 'wp_kses_post' ),
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		) );
	};

	$add_image = function ( $section, $key, $label ) use ( $wp_customize ) {
		$wp_customize->add_setting( $key, array( 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $key, array(
			'label'     => $label,
			'section'   => $section,
			'mime_type' => 'image',
		) ) );
	};

	/* ===== Panel: NØDiE site settings ===== */

	// Global.
	$wp_customize->add_section( 'nodie_global', array( 'title' => 'NØDiE｜全体設定', 'priority' => 20 ) );
	$add_text( 'nodie_global', 'nodie_donate_url', '寄付ボタンのリンクURL', 'url' );
	$add_text( 'nodie_global', 'nodie_footer_copy', 'フッターのコピーライト' );
	$add_text( 'nodie_global', 'nodie_sns_instagram', 'Instagram URL', 'url' );
	$add_text( 'nodie_global', 'nodie_sns_facebook', 'Facebook URL', 'url' );
	$add_text( 'nodie_global', 'nodie_sns_x', 'X (Twitter) URL', 'url' );
	$add_text( 'nodie_global', 'nodie_sns_youtube', 'YouTube URL', 'url' );

	// Hero.
	$wp_customize->add_section( 'nodie_hero', array( 'title' => 'NØDiE｜ヒーロー', 'priority' => 21 ) );
	$add_text( 'nodie_hero', 'nodie_hero_title', 'メインコピー（改行可）', 'textarea' );
	$add_text( 'nodie_hero', 'nodie_hero_sub', 'サブコピー（改行可）', 'textarea' );
	$add_image( 'nodie_hero', 'nodie_hero_image', 'PC用 背景写真' );
	$add_image( 'nodie_hero', 'nodie_hero_image_tablet', 'タブレット/スマホ用 背景写真（未設定ならPC用を使用）' );

	// Bases heading.
	$wp_customize->add_section( 'nodie_bases', array( 'title' => 'NØDiE｜拠点セクション見出し', 'priority' => 22 ) );
	$add_text( 'nodie_bases', 'nodie_bases_head', '見出し' );
	$add_text( 'nodie_bases', 'nodie_bases_lead', 'リード文' );

	// Belief + name story.
	$wp_customize->add_section( 'nodie_belief', array( 'title' => 'NØDiE｜想い・ネームストーリー', 'priority' => 23 ) );
	$add_text( 'nodie_belief', 'nodie_belief_title', '見出し（例: Our Belief）' );
	$add_text( 'nodie_belief', 'nodie_belief_text', '本文', 'textarea' );
	$add_image( 'nodie_belief', 'nodie_belief_photo', '写真' );
	$add_text( 'nodie_belief', 'nodie_ns_head', 'ネームストーリー見出し（英）' );
	$add_text( 'nodie_belief', 'nodie_ns_sub', 'ネームストーリー サブ' );
	foreach ( array( 1, 2, 3, 4 ) as $n ) {
		$add_text( 'nodie_belief', "nodie_ns{$n}_key", "項目{$n} 見出し（英）" );
		$add_text( 'nodie_belief', "nodie_ns{$n}_word", "項目{$n} キーワード（日）" );
		$add_text( 'nodie_belief', "nodie_ns{$n}_desc", "項目{$n} 説明（改行可）", 'textarea' );
	}

	// Story / Promise.
	$wp_customize->add_section( 'nodie_story', array( 'title' => 'NØDiE｜ストーリー / プロミス', 'priority' => 24 ) );
	$add_text( 'nodie_story', 'nodie_story_text', 'Our Story 本文', 'textarea' );
	$add_image( 'nodie_story', 'nodie_story_image', 'Our Story 背景写真' );
	$add_text( 'nodie_story', 'nodie_promise_eyebrow', 'Our Promise 小見出し' );
	$add_text( 'nodie_story', 'nodie_promise_big', 'Our Promise 大コピー（改行可）', 'textarea' );
	$add_image( 'nodie_story', 'nodie_promise_image', 'Our Promise 写真' );

	// Worldwide.
	$wp_customize->add_section( 'nodie_ww', array( 'title' => 'NØDiE｜Worldwide（活動）', 'priority' => 25 ) );
	$add_text( 'nodie_ww', 'nodie_ww_text', '本文', 'textarea' );
	$add_text( 'nodie_ww', 'nodie_ww_more_url', '「もっと見る」リンクURL', 'url' );
	$add_image( 'nodie_ww', 'nodie_ww_map', '世界地図グラフィック' );
	foreach ( array( 1, 2, 3, 4 ) as $n ) {
		$add_text( 'nodie_ww', "nodie_stat{$n}_label", "統計{$n} ラベル" );
		$add_text( 'nodie_ww', "nodie_stat{$n}_num", "統計{$n} 数字" );
		$add_text( 'nodie_ww', "nodie_stat{$n}_small", "統計{$n} 単位" );
		$add_text( 'nodie_ww', "nodie_stat{$n}_note", "統計{$n} 補足（任意）" );
	}

	// CTA banner.
	$wp_customize->add_section( 'nodie_cta', array( 'title' => 'NØDiE｜CTAバナー', 'priority' => 26 ) );
	$add_text( 'nodie_cta', 'nodie_cta_title', 'タイトル' );
	$add_text( 'nodie_cta', 'nodie_cta_sub', 'サブ' );
	$add_image( 'nodie_cta', 'nodie_cta_image', '写真' );
	$add_text( 'nodie_cta', 'nodie_cta_btn2_label', '2つ目のボタン ラベル' );
	$add_text( 'nodie_cta', 'nodie_cta_btn2_url', '2つ目のボタン URL', 'url' );
}
add_action( 'customize_register', 'nodie_customize_register' );
