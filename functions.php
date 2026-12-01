<?php
/**
 * Sol y Luna テーマの入口。
 * 中身は inc/ に役割ごとに分けてあり、ここではそれを読み込むだけ。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 読み込む順番に意味がある（入力欄 → それを使う処理）。まだないファイルは飛ばす。
$sly_includes = array(
	'setup',
	'icons',
	'customizer',
	'post-types',
	'fields',
	'schedule',
	'pages',
	'reservation',
);

foreach ( $sly_includes as $sly_file ) {
	$sly_path = get_template_directory() . '/inc/' . $sly_file . '.php';
	if ( file_exists( $sly_path ) ) {
		require_once $sly_path;
	}
}
