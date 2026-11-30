<?php
/**
 * Task 4：レッスン表のデータと、空き状況・難易度・時間帯の判定。
 * run.php が最初にサンプルの内容を入れ直すので、その状態で動く。
 */

// --- 時間帯（16:00 より前なら Sol） ---
foreach ( array( '09:30' => 'sol', '15:59' => 'sol', '16:00' => 'luna', '19:00' => 'luna', '9:30' => 'sol' ) as $sly_time => $sly_expected ) {
	sly_assert_same( $sly_expected, function_exists( 'sly_time_slot' ) ? sly_time_slot( $sly_time ) : null, "{$sly_time} は {$sly_expected}" );
}

// --- 空き状況 ---
$sly_cases = array(
	array( 8, 0, 'open', 8 ),
	array( 8, 4, 'open', 4 ),
	array( 8, 5, 'few', 3 ),
	array( 8, 7, 'few', 1 ),
	array( 8, 8, 'full', 0 ),
	array( 8, 9, 'full', 0 ),  // 入力ミス：予約数が定員より多い
	array( 0, 0, 'full', 0 ),  // 入力ミス：定員0
);
foreach ( $sly_cases as list( $sly_cap, $sly_booked, $sly_status, $sly_rest ) ) {
	$sly_a = function_exists( 'sly_availability' ) ? sly_availability( $sly_cap, $sly_booked ) : array();
	sly_assert_same( $sly_status, $sly_a['status'] ?? null, "定員{$sly_cap}・予約{$sly_booked} は {$sly_status}" );
	sly_assert_same( $sly_rest, $sly_a['remaining'] ?? null, "定員{$sly_cap}・予約{$sly_booked} の残りは {$sly_rest}" );
}
$sly_labels = array( 'open' => '空きあり', 'few' => '残りわずか', 'full' => '満席' );
foreach ( array( array( 8, 0, 'open' ), array( 8, 6, 'few' ), array( 8, 8, 'full' ) ) as list( $sly_cap, $sly_booked, $sly_status ) ) {
	$sly_a = function_exists( 'sly_availability' ) ? sly_availability( $sly_cap, $sly_booked ) : array();
	sly_assert_same( $sly_labels[ $sly_status ], $sly_a['label'] ?? null, "{$sly_status} の表示は {$sly_labels[ $sly_status ]}" );
}
$sly_a = function_exists( 'sly_availability' ) ? sly_availability( 8, 2, true ) : array();
sly_assert_same( 'canceled', $sly_a['status'] ?? null, '休講の状態' );
sly_assert_same( '休講', $sly_a['label'] ?? null, '休講の表示' );

// --- 難易度 ---
foreach ( array( 1 => 'やさしい', 2 => 'ふつう', 3 => 'しっかり' ) as $sly_level => $sly_word ) {
	sly_assert_same( $sly_word, function_exists( 'sly_difficulty_label' ) ? sly_difficulty_label( $sly_level ) : null, "難易度{$sly_level} は {$sly_word}" );
}

// --- 週の表 ---
$sly_week  = function_exists( 'sly_get_week_schedule' ) ? sly_get_week_schedule() : array();
$sly_total = array_sum( array_map( 'count', $sly_week ) );
sly_assert_same( 23, $sly_total, '週の表は23枠' );
sly_assert_same( array( 1, 2, 3, 4, 5, 6 ), array_keys( $sly_week ), '曜日は月〜土の6日（枠がない日も空で持つ）' );
sly_assert_same( '09:30', $sly_week[1][0]['start'] ?? null, '月曜の1枠目は 09:30' );
sly_assert_same( 'luna', $sly_week[1][3]['slot'] ?? null, '月曜の4枠目（19:00）は luna' );
sly_assert_same( 'アドバンス', $sly_week[1][3]['class_name'] ?? null, '月曜 19:00 はアドバンス' );
sly_assert_same( 3, $sly_week[1][3]['difficulty'] ?? null, 'アドバンスの難易度は 3（数値）' );
sly_assert_same( 'full', $sly_week[1][3]['availability']['status'] ?? null, '月曜 19:00 は満席' );
sly_assert_same( 'Mio', $sly_week[1][3]['instructor_name'] ?? null, '月曜 19:00 の担当は Mio' );

// ACF がない状態でも、表のデータは作れる（真っ白にならない）
$sly_week_no_acf = function_exists( 'sly_get_week_schedule' ) ? sly_get_week_schedule( false ) : array();
sly_assert_same( 23, array_sum( array_map( 'count', $sly_week_no_acf ) ), 'ACF なしでも23枠を読める' );

// クラス未設定の枠：警告を出さずに「クラス未設定」と表示する
$sly_tmp = wp_insert_post( array( 'post_type' => 'lesson', 'post_title' => 'テスト用', 'post_status' => 'publish' ) );
update_post_meta( $sly_tmp, 'weekday', '2' );
update_post_meta( $sly_tmp, 'start_time', '12:00' );
$sly_warnings = 0;
set_error_handler(
	static function () use ( &$sly_warnings ) {
		$sly_warnings++;
		return true;
	}
);
$sly_week_tmp = function_exists( 'sly_get_week_schedule' ) ? sly_get_week_schedule() : array( 2 => array() );
restore_error_handler();
$sly_row = null;
foreach ( $sly_week_tmp[2] ?? array() as $sly_r ) {
	if ( $sly_tmp === $sly_r['id'] ) {
		$sly_row = $sly_r;
	}
}
sly_assert_same( 'クラス未設定', $sly_row['class_name'] ?? null, 'クラス未設定の枠の表示' );
sly_assert_same( 0, $sly_warnings, 'クラス未設定の枠で警告が出ない' );
wp_delete_post( $sly_tmp, true );

// --- Task 5：クラスごとの開講日時 ---
$sly_advance_id = sly_seed_find( 'yoga_class', 'アドバンス' );
$sly_adv_rows   = function_exists( 'sly_lessons_for_class' ) ? sly_lessons_for_class( $sly_advance_id ) : array();
sly_assert_same( 3, count( $sly_adv_rows ), 'アドバンスは週3枠' );
sly_assert_same( array( 'luna' ), array_values( array_unique( array_column( $sly_adv_rows, 'slot' ) ) ), 'アドバンスは全部 Luna' );
sly_assert_same( array( 1, 3, 5 ), array_column( $sly_adv_rows, 'weekday' ), 'アドバンスは月・水・金（曜日順）' );
sly_assert_same( array(), function_exists( 'sly_lessons_for_class' ) ? sly_lessons_for_class( 0 ) : null, '存在しないクラスは空' );
