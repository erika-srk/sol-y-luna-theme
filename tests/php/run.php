<?php
/**
 * PHP の小さなテストを全部まとめて実行する。
 * 実行: studio の wp eval-file wp-content/themes/sol-y-luna/tests/php/run.php
 * 最後に「OK (n tests)」か「FAIL (失敗 m / n tests)」を出す。失敗があれば終了コード 1。
 */

$GLOBALS['sly_test_count'] = 0;
$GLOBALS['sly_test_failures'] = array();

/**
 * 期待した値と実際の値が「型まで同じ」か比べる。
 */
function sly_assert_same( $expected, $actual, string $label ): void {
	$GLOBALS['sly_test_count']++;
	if ( $expected !== $actual ) {
		$GLOBALS['sly_test_failures'][] = sprintf(
			'%s: 期待 %s / 実際 %s',
			$label,
			var_export( $expected, true ),
			var_export( $actual, true )
		);
	}
}

// 前のテストが途中で止まって残った「テスト用」の投稿を消す（テストが作る投稿は全部この名前で始まる）
global $wpdb;
foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_title LIKE %s", $wpdb->esc_like( 'テスト用' ) . '%' ) ) as $sly_leftover ) {
	wp_delete_post( (int) $sly_leftover, true );
}

// どのテストも同じ状態から始められるよう、最初にサンプルの内容を入れ直す
define( 'SLY_SEED_NO_RUN', true );
require_once get_template_directory() . '/sample-content/seed.php';
sly_seed_sample_content();

foreach ( glob( __DIR__ . '/test-*.php' ) as $sly_test_file ) {
	require $sly_test_file;
}

$sly_total    = $GLOBALS['sly_test_count'];
$sly_failures = $GLOBALS['sly_test_failures'];

foreach ( $sly_failures as $sly_message ) {
	echo 'NG  ' . $sly_message . PHP_EOL;
}

if ( $sly_failures ) {
	echo sprintf( 'FAIL (失敗 %d / %d tests)', count( $sly_failures ), $sly_total ) . PHP_EOL;
	exit( 1 );
}

echo sprintf( 'OK (%d tests)', $sly_total ) . PHP_EOL;
