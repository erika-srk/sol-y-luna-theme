<?php
/**
 * 細い線のアイコン（SVG）。色は文字色（currentColor）に合わせる。
 * 太陽・月などのシンボルは使わない（設計書のルール）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * アイコンの SVG を返す。飾りなので読み上げからは外す（aria-hidden）。
 *
 * @param string $name car / mat / calendar / leaf
 */
function sly_icon( string $name ): string {
	$paths = array(
		// 車（駐車場）
		'car'      => '<path d="M3 16v-3.5L5.5 8h13l2.5 4.5V16z"/><path d="M5 12.5h14"/><circle cx="7.5" cy="16.5" r="1.8"/><circle cx="16.5" cy="16.5" r="1.8"/>',
		// 丸めたマット（手ぶら）
		'mat'      => '<circle cx="7" cy="9" r="4"/><circle cx="7" cy="9" r="1.5"/><path d="M7 5h12v8H7"/><path d="M3 19h18"/>',
		// カレンダーと矢印（振替）
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/><path d="M9 15.5h6m-2-2 2 2-2 2"/>',
		// 若葉（はじめて）
		'leaf'     => '<path d="M12 21v-8"/><path d="M12 13c0-4 3-7 8-7 0 5-3 7-8 7z"/><path d="M12 15c0-3-2-5-6-5 0 4 2 5 6 5z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}
