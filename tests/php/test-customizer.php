<?php
/**
 * カスタマイズの「FV の一言の書体」。選んだ書体だけを読み込み、変な値は既定の明朝に戻す。
 */

sly_assert_same( 'mincho', sly_sanitize_fv_font( 'mincho' ), '明朝はそのまま' );
sly_assert_same( 'maru', sly_sanitize_fv_font( 'maru' ), '丸ゴシックはそのまま' );
sly_assert_same( 'mincho', sly_sanitize_fv_font( '<script>' ), '知らない値は明朝に戻す' );

$sly_saved = get_theme_mod( 'sly_fv_font' );

set_theme_mod( 'sly_fv_font', 'mincho' );
sly_assert_same( true, str_contains( sly_google_fonts_url(), 'Zen+Old+Mincho' ), '明朝を選ぶと明朝を読み込む' );
sly_assert_same( false, str_contains( sly_google_fonts_url(), 'Zen+Maru+Gothic' ), '明朝のときは丸ゴシックを読み込まない' );

set_theme_mod( 'sly_fv_font', 'gothic' );
sly_assert_same( false, str_contains( sly_google_fonts_url(), 'Mincho' ), 'ゴシックを選ぶと明朝は読み込まない（本文のゴシックだけ）' );
sly_assert_same( true, str_contains( sly_fv_font_css(), 'Zen Kaku Gothic New' ), 'ゴシックを選ぶと一言の書体がゴシックになる' );

set_theme_mod( 'sly_fv_font', 'maru' );
sly_assert_same( true, str_contains( sly_google_fonts_url(), 'Zen+Maru+Gothic' ), '丸ゴシックを選ぶと丸ゴシックを読み込む' );

// 元に戻す
if ( false === $sly_saved ) {
	remove_theme_mod( 'sly_fv_font' );
} else {
	set_theme_mod( 'sly_fv_font', $sly_saved );
}
