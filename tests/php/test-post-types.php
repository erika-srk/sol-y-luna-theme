<?php
/**
 * Task 2：カスタム投稿4種が、決めたとおりの設定で登録されているか。
 */

foreach ( array( 'yoga_class', 'instructor', 'lesson', 'reservation' ) as $sly_type ) {
	sly_assert_same( true, post_type_exists( $sly_type ), "投稿タイプ {$sly_type} がある" );
}

// 訪問者が見られるもの
foreach ( array( 'yoga_class' => 'class', 'instructor' => 'instructor', 'lesson' => 'lesson' ) as $sly_type => $sly_slug ) {
	$sly_obj = get_post_type_object( $sly_type );
	sly_assert_same( true, $sly_obj ? $sly_obj->public : null, "{$sly_type} は公開" );
	sly_assert_same( $sly_slug, $sly_obj ? $sly_obj->has_archive : null, "{$sly_type} の一覧の URL は /{$sly_slug}/" );
}

// 予約は管理画面だけ。外からは見えない
$sly_reservation = get_post_type_object( 'reservation' );
sly_assert_same( false, $sly_reservation ? $sly_reservation->public : null, 'reservation は非公開' );
sly_assert_same( true, $sly_reservation ? $sly_reservation->show_ui : null, 'reservation は管理画面に出る' );
sly_assert_same( 'edit.php?post_type=lesson', $sly_reservation ? $sly_reservation->show_in_menu : null, 'reservation はレッスンのメニューの下' );
