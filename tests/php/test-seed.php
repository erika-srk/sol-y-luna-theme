<?php
/**
 * Task 3：サンプルの内容。2回入れても同じ数になり、ユーザーが作った投稿は消さない。
 * 注意：このテストを実行すると、サンプルの内容は最初の状態に戻る。
 */

if ( ! defined( 'SLY_SEED_NO_RUN' ) ) {
	define( 'SLY_SEED_NO_RUN', true );
}
require_once get_template_directory() . '/sample-content/seed.php';

// ユーザーが自分で作った投稿（サンプルの印なし）
$sly_own = wp_insert_post( array( 'post_type' => 'post', 'post_title' => 'テスト用：自分で書いたお知らせ', 'post_status' => 'publish' ) );

sly_seed_sample_content();
sly_seed_sample_content();

$sly_count = static function ( string $type ): int {
	return count( get_posts( array( 'post_type' => $type, 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids' ) ) );
};

sly_assert_same( 23, $sly_count( 'lesson' ), 'レッスン枠は23件（2回入れても増えない）' );
sly_assert_same( 5, $sly_count( 'yoga_class' ), 'クラスは5件（同じ名前のクラスは作り直さず使う）' );
sly_assert_same( 2, $sly_count( 'instructor' ), 'インストラクターは2名' );
sly_assert_same( 'publish', get_post_status( $sly_own ), '自分で書いた投稿は消えない' );

// 中身の確認（設計書3章）
$sly_advance = sly_seed_find( 'yoga_class', 'アドバンス' );
sly_assert_same( '3', $sly_advance ? (string) get_post_meta( $sly_advance, 'difficulty', true ) : null, 'アドバンスは難易度3' );

$sly_price_page = get_page_by_path( 'price' );
sly_assert_same( '9900', $sly_price_page ? (string) get_post_meta( $sly_price_page->ID, 'price_4', true ) : null, '月4回は 9,900円' );

$sly_statuses = array();
foreach ( get_posts( array( 'post_type' => 'lesson', 'numberposts' => -1 ) ) as $sly_l ) {
	$sly_cap    = (int) get_post_meta( $sly_l->ID, 'capacity', true );
	$sly_booked = (int) get_post_meta( $sly_l->ID, 'booked', true );
	$sly_rest   = $sly_cap - $sly_booked;
	if ( get_post_meta( $sly_l->ID, 'canceled', true ) ) {
		$sly_statuses['canceled'] = true;
	} elseif ( $sly_rest <= 0 ) {
		$sly_statuses['full'] = true;
	} elseif ( $sly_rest <= 3 ) {
		$sly_statuses['few'] = true;
	} else {
		$sly_statuses['open'] = true;
	}
}
ksort( $sly_statuses );
sly_assert_same( array( 'canceled', 'few', 'full', 'open' ), array_keys( $sly_statuses ), '空きあり・残りわずか・満席・休講が全部そろう' );

// インストラクターの画像（2回入れても、画像は増えない）
foreach ( array( 'Hina', 'Mio' ) as $sly_name ) {
	$sly_person = sly_seed_find( 'instructor', $sly_name );
	sly_assert_same( true, has_post_thumbnail( $sly_person ), "{$sly_name} にアイキャッチ画像がある" );
	sly_assert_same( true, '' !== (string) get_post_meta( (int) get_post_thumbnail_id( $sly_person ), '_wp_attachment_image_alt', true ), "{$sly_name} の画像に代替テキストがある" );
}
$sly_images = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_sly_sample_file' ) );
$sly_files = glob( get_template_directory() . '/sample-content/images/*.jpg' );
sly_assert_same( count( $sly_files ), count( $sly_images ), 'サンプルの画像は、フォルダの画像と同じ枚数（2回入れても増えない）' );
foreach ( array( 'はじめてのヨガ', 'リラックスハタ', 'ベーシックハタ', 'ハタフロー', 'アドバンス' ) as $sly_title ) {
	sly_assert_same( true, has_post_thumbnail( sly_seed_find( 'yoga_class', $sly_title ) ), "{$sly_title} に写真がある" );
}

// トップの写真と、はじめての方への写真
$sly_home = (int) get_option( 'page_on_front' );
foreach ( array( 'fv_image_sol', 'fv_image_luna', 'photo_1', 'photo_2' ) as $sly_name ) {
	$sly_image = (int) get_post_meta( $sly_home, $sly_name, true );
	sly_assert_same( 'attachment', get_post_type( $sly_image ), "トップの {$sly_name} に画像が入っている" );
	sly_assert_same( true, '' !== (string) get_post_meta( $sly_image, '_wp_attachment_image_alt', true ), "トップの {$sly_name} に代替テキストがある" );
}
sly_assert_same( true, has_post_thumbnail( get_page_by_path( 'first' ) ), 'はじめての方へに写真がある' );

wp_delete_post( $sly_own, true );

// --- ヘッダーのメニュー ---
$sly_menu_id = (int) ( get_nav_menu_locations()['primary'] ?? 0 );
$sly_menu_titles = array_map( static fn( $i ) => $i->title, (array) wp_get_nav_menu_items( $sly_menu_id ) );
sly_assert_same( array( 'スケジュール', 'クラス', 'インストラクター', '料金', 'はじめての方へ', 'アクセス', 'お知らせ' ), $sly_menu_titles, 'ヘッダーのメニューの並び（2回入れても増えない）' );
