<?php
/**
 * テーマの基本設定：使う機能、メニューの位置、CSS・JS・フォントの読み込み。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマが使う WordPress の機能を有効にする。
 */
function sly_setup(): void {
	add_theme_support( 'title-tag' );        // <title> を WordPress に任せる
	add_theme_support( 'post-thumbnails' );  // アイキャッチ画像
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	register_nav_menus(
		array(
			'primary' => 'ヘッダーのメニュー',
		)
	);
}
add_action( 'after_setup_theme', 'sly_setup' );

/**
 * ファイルの更新日時をバージョン番号にする（CSS を直したらブラウザに古いものが残らない）。
 */
function sly_asset_version( string $relative_path ): string {
	$path = get_template_directory() . $relative_path;
	return file_exists( $path ) ? (string) filemtime( $path ) : '0';
}

/**
 * フォント・CSS・JS を読み込む。
 */
function sly_enqueue_assets(): void {
	wp_enqueue_style(
		'sly-fonts',
		'https://fonts.googleapis.com/css2?family=Zen+Kaku+Gothic+New:wght@400;500&family=Zen+Old+Mincho:wght@500&family=Italiana&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sly-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'sly-fonts' ),
		sly_asset_version( '/assets/css/main.css' )
	);

	wp_enqueue_script(
		'sly-nav',
		get_template_directory_uri() . '/assets/js/nav.js',
		array(),
		sly_asset_version( '/assets/js/nav.js' ),
		array( 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'sly-time-of-day',
		get_template_directory_uri() . '/assets/js/time-of-day.js',
		array(),
		sly_asset_version( '/assets/js/time-of-day.js' ),
		array( 'strategy' => 'defer' )
	);

	// お問い合わせのページだけで使う
	if ( is_page( 'contact' ) ) {
		wp_enqueue_script(
			'sly-contact',
			get_template_directory_uri() . '/assets/js/contact.js',
			array(),
			sly_asset_version( '/assets/js/contact.js' ),
			array( 'strategy' => 'defer' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'sly_enqueue_assets' );

/**
 * Google Fonts へ先につないでおく（表示を少し速くする）。
 */
function sly_resource_hints( array $urls, string $relation_type ): array {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'sly_resource_hints', 10, 2 );

/**
 * 時間帯（Sol / Luna）を、ページが描かれる前に決める。
 * CSS や画面が出てから切り替えると一瞬ちらつくので、<head> のいちばん最初に小さく書く。
 * 決め方：見る人が選んだもの（localStorage）→ なければ端末の時刻（5:00〜15:59 は Sol）。
 */
function sly_time_of_day_head_script(): void {
	?>
	<script>
	(function () {
		var t = null;
		try { t = localStorage.getItem('sly-time'); } catch (e) {}
		if (t !== 'sol' && t !== 'luna') {
			var h = new Date().getHours();
			t = (h >= 5 && h < 16) ? 'sol' : 'luna';
		}
		document.documentElement.setAttribute('data-time', t);
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'sly_time_of_day_head_script', 1 );
