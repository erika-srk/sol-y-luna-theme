<?php
/**
 * 料金表のデータ。1回あたりの金額と「人気」の印。
 * 金額はサンプルの値（月4回 9,900円 など）で確かめる。
 */

$sly_rows = array();
foreach ( sly_price_rows() as $sly_row ) {
	$sly_rows[ $sly_row['key'] ] = $sly_row;
}

sly_assert_same( '2,475円', $sly_rows['price_4']['unit'], '月4回は 1回あたり 2,475円' );
sly_assert_same( '1,925円', $sly_rows['price_8']['unit'], '月8回は 1回あたり 1,925円' );
sly_assert_same( '1,650円', $sly_rows['price_12']['unit'], '月12回は 1回あたり 1,650円' );
sly_assert_same( '', $sly_rows['price_unlimited']['unit'], '通い放題は回数が決まらないので 1回あたりを出さない' );
sly_assert_same( '', $sly_rows['price_trial']['unit'], '体験は 1回あたりを出さない' );

sly_assert_same( true, $sly_rows['price_4']['popular'], '「人気」は月4回だけ' );
sly_assert_same( 1, count( array_filter( array_column( $sly_rows, 'popular' ) ) ), '「人気」の印は1つだけ' );

sly_assert_same( '5,500円', sly_price_admission(), '入会金は 5,500円' );
