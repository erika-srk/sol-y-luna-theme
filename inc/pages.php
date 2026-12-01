<?php
/**
 * 固定ページまわりの小さな道具（料金の読み出しなど）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 料金を入れている固定ページ（テンプレート「料金」）の ID。なければ 0。
 */
function sly_price_page_id(): int {
	$ids = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_wp_page_template',
			'meta_value'  => 'page-price.php',
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * 数字を「9,900円」の形にする。空なら空文字。
 */
function sly_yen( $value ): string {
	if ( '' === $value || null === $value ) {
		return '';
	}
	return number_format( (int) $value ) . '円';
}

/**
 * 料金表の行。トップと料金ページで同じものを使う。
 * count … 月の回数（体験・通い放題は 0）。1回あたりの金額はここから計算する。
 *
 * @return array<int, array{key:string, name:string, note:string, for:string, price:string, unit:string, popular:bool}>
 */
function sly_price_rows(): array {
	$page_id = sly_price_page_id();
	$plans   = array(
		// key => array( 名前, 回数のめやす, 誰に向いているか, 月の回数 )
		'price_trial'     => array( '体験レッスン', 'はじめての方、1回だけ', '', 0 ),
		'price_4'         => array( '月4回', '週1回のペース', 'はじめての方・忙しい方に', 4 ),
		'price_8'         => array( '月8回', '週2回のペース', '体の変化を感じたい方に', 8 ),
		'price_12'        => array( '月12回', '週3回のペース', 'しっかり続けたい方に', 12 ),
		'price_unlimited' => array( '通い放題', '1日1回まで', '週4回以上通う方に', 0 ),
	);
	$rows = array();
	foreach ( $plans as $key => list( $name, $note, $for, $count ) ) {
		$amount = $page_id ? (int) sly_field( $key, $page_id ) : 0;
		$rows[] = array(
			'key'     => $key,
			'name'    => $name,
			'note'    => $note,
			'for'     => $for,
			'price'   => $amount ? sly_yen( $amount ) : '',
			'unit'    => ( $amount && $count ) ? sly_yen( (int) round( $amount / $count ) ) : '',
			'popular' => 'price_4' === $key, // 「人気」の印は1つだけ（たくさん付けると目立たなくなる）
		);
	}
	return $rows;
}

/**
 * 入会金（「5,500円」の形）。入れていなければ空文字。
 */
function sly_price_admission(): string {
	$page_id = sly_price_page_id();
	return $page_id ? sly_yen( sly_field( 'price_admission', $page_id ) ) : '';
}

/**
 * Google マップに出す場所（住所や地名）。スタジオは架空なので、目安の場所を返す。
 * 本番の住所に変えるときは、add_filter( 'sly_map_query', ... ) で差し替える。
 */
function sly_map_query(): string {
	return (string) apply_filters( 'sly_map_query', '東京都世田谷区' );
}
