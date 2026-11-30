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
 * 料金表の行（名前・説明・金額）。トップと料金ページで同じものを使う。
 *
 * @return array<int, array{key:string, name:string, note:string, price:string}>
 */
function sly_price_rows(): array {
	$page_id = sly_price_page_id();
	$plans   = array(
		'price_trial'     => array( '体験レッスン', 'はじめての方、1回だけ' ),
		'price_4'         => array( '月4回', '週1回のペースで' ),
		'price_8'         => array( '月8回', '週2回のペースで' ),
		'price_12'        => array( '月12回', '週3回のペースで' ),
		'price_unlimited' => array( '通い放題', '1日1回まで' ),
	);
	$rows = array();
	foreach ( $plans as $key => list( $name, $note ) ) {
		$rows[] = array(
			'key'   => $key,
			'name'  => $name,
			'note'  => $note,
			'price' => $page_id ? sly_yen( sly_field( $key, $page_id ) ) : '',
		);
	}
	return $rows;
}
