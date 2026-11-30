<?php
/**
 * 予約のデモ：フォームから送られた予約を受け付け、レッスン枠の予約数を1増やす。
 * 本物の予約システムではない（日付ごとに分けない・メールも送らない）。設計書7章。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 入力欄に値を入れる（ACF があれば ACF の形で、なければそのまま保存）。
 */
function sly_update_field( string $name, $value, int $post_id ): void {
	if ( function_exists( 'update_field' ) && function_exists( 'acf_get_field' ) && acf_get_field( 'field_sly_' . $name ) ) {
		update_field( 'field_sly_' . $name, $value, $post_id );
		return;
	}
	update_post_meta( $post_id, $name, $value );
}

/**
 * 予約を1件受け付ける。
 *
 * @return int|WP_Error 成功なら予約（reservation）の ID。
 *   エラーコード: invalid_lesson / canceled / full / invalid_name / invalid_email
 */
function sly_reserve( int $lesson_id, string $name, string $email ) {
	if ( ! $lesson_id || 'lesson' !== get_post_type( $lesson_id ) || 'publish' !== get_post_status( $lesson_id ) ) {
		return new WP_Error( 'invalid_lesson' );
	}

	$name  = trim( $name );
	$email = trim( $email );
	if ( '' === $name ) {
		return new WP_Error( 'invalid_name' );
	}
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email' );
	}

	// 満席かどうかは、送られてきたこの時点の値で判断する
	$capacity     = (int) sly_field( 'capacity', $lesson_id );
	$booked       = (int) sly_field( 'booked', $lesson_id );
	$availability = sly_availability( $capacity, $booked, (bool) sly_field( 'canceled', $lesson_id ) );
	if ( 'canceled' === $availability['status'] ) {
		return new WP_Error( 'canceled' );
	}
	if ( 'full' === $availability['status'] ) {
		return new WP_Error( 'full' );
	}

	$reservation_id = wp_insert_post(
		array(
			'post_type'   => 'reservation',
			'post_status' => 'publish',
			'post_title'  => $name . '（' . get_the_title( $lesson_id ) . '）',
		),
		true
	);
	if ( is_wp_error( $reservation_id ) ) {
		return $reservation_id;
	}
	update_post_meta( $reservation_id, 'lesson_id', $lesson_id );
	update_post_meta( $reservation_id, 'email', $email );

	sly_update_field( 'booked', $booked + 1, $lesson_id );

	return (int) $reservation_id;
}

/**
 * 結果のメッセージ（フォームの上に出す）。
 */
function sly_reserve_message( string $code ): string {
	$messages = array(
		'ok'             => 'ご予約を受け付けました（デモのため、実際の予約にはなっていません）。',
		'full'           => 'この枠はちょうど満席になりました。ほかの枠をお選びください。',
		'canceled'       => 'この枠は休講です。ほかの枠をお選びください。',
		'invalid_name'   => 'お名前を入力してください。',
		'invalid_email'  => 'メールアドレスの形をご確認ください。',
		'invalid_lesson' => '枠を選び直してください。',
	);
	return $messages[ $code ] ?? '予約できませんでした。もう一度お試しください。';
}

/**
 * フォームから送られた予約を受け付ける（admin-post.php で呼ばれる）。
 * 結果は元のページに「?reserve=ok」などを付けて戻す。戻すので、再読み込みしても二重に予約されない。
 */
function sly_handle_reserve_post(): void {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/trial/' );
	$back = remove_query_arg( array( 'reserve', 'lesson' ), $back );

	if ( ! isset( $_POST['_sly_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_sly_nonce'] ) ), 'sly_reserve' ) ) {
		wp_safe_redirect( add_query_arg( 'reserve', 'invalid_lesson', $back ) . '#reserve' );
		exit;
	}

	$lesson_id = isset( $_POST['lesson_id'] ) ? absint( $_POST['lesson_id'] ) : 0;
	$name      = isset( $_POST['reserve_name'] ) ? sanitize_text_field( wp_unslash( $_POST['reserve_name'] ) ) : '';
	$email     = isset( $_POST['reserve_email'] ) ? sanitize_email( wp_unslash( $_POST['reserve_email'] ) ) : '';

	$result = sly_reserve( $lesson_id, $name, $email );
	$code   = is_wp_error( $result ) ? $result->get_error_code() : 'ok';

	wp_safe_redirect( add_query_arg( 'reserve', $code, $back ) . '#reserve' );
	exit;
}
add_action( 'admin_post_sly_reserve', 'sly_handle_reserve_post' );
add_action( 'admin_post_nopriv_sly_reserve', 'sly_handle_reserve_post' );

/**
 * 静的に書き出したサイトかどうか（書き出す前に、このオプションを 1 にする）。
 */
function sly_is_static_mode(): bool {
	return (bool) get_option( 'sly_static_mode', false );
}

/**
 * 管理画面の予約一覧に「枠・メール」の列を出す。
 */
function sly_reservation_columns( array $columns ): array {
	return array(
		'cb'         => $columns['cb'],
		'title'      => 'お名前（枠）',
		'sly_lesson' => 'レッスン枠',
		'sly_email'  => 'メール',
		'date'       => '受付日時',
	);
}
add_filter( 'manage_reservation_posts_columns', 'sly_reservation_columns' );

function sly_reservation_column_content( string $column, int $post_id ): void {
	if ( 'sly_lesson' === $column ) {
		echo esc_html( get_the_title( (int) get_post_meta( $post_id, 'lesson_id', true ) ) );
	}
	if ( 'sly_email' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, 'email', true ) );
	}
}
add_action( 'manage_reservation_posts_custom_column', 'sly_reservation_column_content', 10, 2 );
