<?php
/**
 * Task 7：予約の受付（sly_reserve）。
 * サンプルの枠は使わず、テスト用の枠を作ってから試し、最後に消す。
 */

/** テスト用のレッスン枠を作る。 */
$sly_make_lesson = static function ( int $capacity, int $booked, bool $canceled = false ): int {
	$id = wp_insert_post( array( 'post_type' => 'lesson', 'post_title' => 'テスト用の枠', 'post_status' => 'publish' ) );
	foreach ( array( 'weekday' => '3', 'start_time' => '12:00', 'end_time' => '13:00', 'capacity' => $capacity, 'booked' => $booked, 'canceled' => $canceled ? 1 : 0 ) as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
	return (int) $id;
};
$sly_code = static fn( $result ) => is_wp_error( $result ) ? $result->get_error_code() : 'ok';

sly_assert_same( true, function_exists( 'sly_reserve' ), 'sly_reserve がある' );

if ( function_exists( 'sly_reserve' ) ) {
	// 残り1枠に予約できる
	$sly_l      = $sly_make_lesson( 8, 7 );
	$sly_result = sly_reserve( $sly_l, 'テスト 花子', 'hanako@example.com' );
	sly_assert_same( 'ok', $sly_code( $sly_result ), '残り1の枠に予約できる' );
	sly_assert_same( 8, (int) get_post_meta( $sly_l, 'booked', true ), '予約数が 7 → 8 になる' );
	if ( ! is_wp_error( $sly_result ) ) {
		sly_assert_same( 'reservation', get_post_type( $sly_result ), '予約が記録される' );
		sly_assert_same( $sly_l, (int) get_post_meta( $sly_result, 'lesson_id', true ), '予約にどの枠かが記録される' );
		sly_assert_same( 'hanako@example.com', get_post_meta( $sly_result, 'email', true ), '予約にメールが記録される' );
		wp_delete_post( $sly_result, true );
	}

	// 満席になった枠には予約できず、予約数も変わらない
	sly_assert_same( 'full', $sly_code( sly_reserve( $sly_l, 'テスト 花子', 'hanako@example.com' ) ), '満席の枠は full' );
	sly_assert_same( 8, (int) get_post_meta( $sly_l, 'booked', true ), '満席のとき予約数は変わらない' );
	wp_delete_post( $sly_l, true );

	// 休講
	$sly_l = $sly_make_lesson( 8, 2, true );
	sly_assert_same( 'canceled', $sly_code( sly_reserve( $sly_l, 'テスト 花子', 'hanako@example.com' ) ), '休講の枠は canceled' );
	wp_delete_post( $sly_l, true );

	// 入力のまちがい
	$sly_l = $sly_make_lesson( 8, 0 );
	sly_assert_same( 'invalid_name', $sly_code( sly_reserve( $sly_l, '  ', 'hanako@example.com' ) ), '名前が空なら invalid_name' );
	sly_assert_same( 'invalid_email', $sly_code( sly_reserve( $sly_l, 'テスト 花子', 'abc' ) ), 'メールの形がおかしければ invalid_email' );
	sly_assert_same( 0, (int) get_post_meta( $sly_l, 'booked', true ), '入力のまちがいでは予約数は変わらない' );
	wp_delete_post( $sly_l, true );

	// 存在しない枠・レッスン枠ではない投稿
	sly_assert_same( 'invalid_lesson', $sly_code( sly_reserve( 999999, 'テスト 花子', 'hanako@example.com' ) ), '存在しない枠は invalid_lesson' );
	$sly_page = (int) get_option( 'page_on_front' );
	sly_assert_same( 'invalid_lesson', $sly_code( sly_reserve( $sly_page, 'テスト 花子', 'hanako@example.com' ) ), 'レッスン枠ではない投稿は invalid_lesson' );
}

// 予約のフォームに出すメッセージ
sly_assert_same( true, function_exists( 'sly_reserve_message' ), 'sly_reserve_message がある' );
if ( function_exists( 'sly_reserve_message' ) ) {
	sly_assert_same( true, str_contains( sly_reserve_message( 'full' ), '満席' ), 'full のメッセージに「満席」' );
	sly_assert_same( true, '' !== sly_reserve_message( 'unknown' ), '知らないコードでも空にしない' );
}
