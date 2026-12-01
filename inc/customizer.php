<?php
/**
 * 管理画面の「外観 → カスタマイズ」に、デザインの項目を足す。
 * いまは「FV の一言の書体」だけ。選んだ書体だけを Google Fonts から読み込む。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * FV の一言に使える書体。
 *
 * @return array<string, array{label:string, google:string, stack:string}>
 *   google … Google Fonts の指定（本文と同じで読み込み済みなら空）
 */
function sly_fv_fonts(): array {
	return array(
		'mincho' => array(
			'label'  => '明朝（Zen Old Mincho）',
			'google' => 'Zen+Old+Mincho:wght@500',
			'stack'  => '"Zen Old Mincho", "Yu Mincho", serif',
		),
		'gothic' => array(
			'label'  => 'ゴシック（本文と同じ Zen Kaku Gothic New）',
			'google' => '',
			'stack'  => '"Zen Kaku Gothic New", "Noto Sans JP", sans-serif',
		),
		'maru'   => array(
			'label'  => '丸ゴシック（Zen Maru Gothic）',
			'google' => 'Zen+Maru+Gothic:wght@500',
			'stack'  => '"Zen Maru Gothic", "Zen Kaku Gothic New", sans-serif',
		),
	);
}

/**
 * 保存する前に、決まった選択肢かを確かめる。違えば既定の明朝。
 */
function sly_sanitize_fv_font( $value ): string {
	return array_key_exists( (string) $value, sly_fv_fonts() ) ? (string) $value : 'mincho';
}

/**
 * いま選ばれている書体の情報。
 */
function sly_current_fv_font(): array {
	return sly_fv_fonts()[ sly_sanitize_fv_font( get_theme_mod( 'sly_fv_font', 'mincho' ) ) ];
}

/**
 * Google Fonts の URL（本文の書体 ＋ 欧文 ＋ 選んだ一言の書体だけ）。
 */
function sly_google_fonts_url(): string {
	$families = array( 'Zen+Kaku+Gothic+New:wght@400;500' );
	$extra    = sly_current_fv_font()['google'];
	if ( '' !== $extra ) {
		$families[] = $extra;
	}
	$families[] = 'Italiana';
	return 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $families ) . '&display=swap';
}

/**
 * 一言の書体を CSS の変数で渡す。
 */
function sly_fv_font_css(): string {
	return ':root { --sly-font-fv: ' . sly_current_fv_font()['stack'] . '; }';
}

/**
 * カスタマイズの画面に項目を出す。
 */
function sly_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'sly_design',
		array(
			'title'    => 'Sol y Luna のデザイン',
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'sly_fv_font',
		array(
			'default'           => 'mincho',
			'sanitize_callback' => 'sly_sanitize_fv_font',
		)
	);

	$wp_customize->add_control(
		'sly_fv_font',
		array(
			'label'       => 'トップの一言の書体',
			'description' => '「朝の光の中で…」「一日の終わりに…」の書体。ほかの見出しや本文は変わりません。',
			'section'     => 'sly_design',
			'type'        => 'radio',
			'choices'     => wp_list_pluck( sly_fv_fonts(), 'label' ),
		)
	);
}
add_action( 'customize_register', 'sly_customize_register' );
