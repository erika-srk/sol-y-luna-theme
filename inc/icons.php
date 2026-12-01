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
 * @param string $name car / hands / calendar / leaf
 */
function sly_icon( string $name ): string {
	$paths = array(
		// 車（駐車場）
		'car'      => '<path d="M3 16v-3.5L5.5 8h13l2.5 4.5V16z"/><path d="M5 12.5h14"/><circle cx="7.5" cy="16.5" r="1.8"/><circle cx="16.5" cy="16.5" r="1.8"/>',
		// 両手を上げた「万歳」（手ぶら）
		'hands'    => '<path transform="rotate(-12 7 21)" d="M4.5 21v-3.5L3 13.5v-4a1 1 0 0 1 2 0V12M5 12V7a1 1 0 0 1 2 0v5M7 12V6.5a1 1 0 0 1 2 0V12M9 12V7.5a1 1 0 0 1 2 0V15l-1.5 2.5V21"/><path transform="rotate(12 17 21)" d="M19.5 21v-3.5l1.5-4v-4a1 1 0 0 0-2 0V12M19 12V7a1 1 0 0 0-2 0v5M17 12V6.5a1 1 0 0 0-2 0V12M15 12V7.5a1 1 0 0 0-2 0V15l1.5 2.5V21"/>',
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
