<?php
/**
 * Task 3：ACF の入力欄と、安全な読み出し口 sly_field。
 */

// --- 入力欄のグループが全部登録されている ---
$sly_groups = function_exists( 'acf_get_local_field_groups' ) ? wp_list_pluck( acf_get_local_field_groups(), 'key' ) : array();
foreach ( array( 'group_sly_class', 'group_sly_instructor', 'group_sly_lesson', 'group_sly_front', 'group_sly_price' ) as $sly_key ) {
	sly_assert_same( true, in_array( $sly_key, $sly_groups, true ), "入力欄のグループ {$sly_key} がある" );
}

// レッスン枠の入力欄の名前（以降のタスクはこの名前で読む）
$sly_lesson_fields = function_exists( 'acf_get_fields' ) ? wp_list_pluck( (array) acf_get_fields( 'group_sly_lesson' ), 'name' ) : array();
sly_assert_same(
	array( 'weekday', 'start_time', 'end_time', 'yoga_class', 'instructor', 'capacity', 'booked', 'canceled' ),
	array_values( $sly_lesson_fields ),
	'レッスン枠の入力欄の名前と順番'
);

// --- sly_field_raw：ACF がないときも、保存された値をそのまま読める ---
$sly_tmp = wp_insert_post( array( 'post_type' => 'lesson', 'post_title' => 'テスト用', 'post_status' => 'draft' ) );
update_post_meta( $sly_tmp, 'capacity', '8' );

sly_assert_same( true, function_exists( 'sly_field_raw' ), 'sly_field_raw がある' );
if ( function_exists( 'sly_field_raw' ) ) {
	sly_assert_same( '8', sly_field_raw( 'capacity', $sly_tmp, false ), 'ACF なし：保存された値を読む' );
	sly_assert_same( '', sly_field_raw( 'booked', $sly_tmp, false ), 'ACF なし：値がなければ空文字（エラーにしない）' );
	sly_assert_same( 8, (int) sly_field_raw( 'capacity', $sly_tmp, true ), 'ACF あり：同じ値を読む' );
}
wp_delete_post( $sly_tmp, true );
