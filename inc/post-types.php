<?php
/**
 * カスタム投稿（Sol y Luna 専用のデータの種類）を登録する。
 *
 * - yoga_class  クラス（リラックスハタ など。難易度や説明を持つ）
 * - instructor  インストラクター
 * - lesson      レッスン枠（毎週◯曜◯時のクラス。レッスン表の1マス）
 * - reservation 予約（デモ。管理画面だけで見る）
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 管理画面のラベルを、名前ひとつから組み立てる。
 */
function sly_post_type_labels( string $name ): array {
	return array(
		'name'               => $name,
		'singular_name'      => $name,
		'menu_name'          => $name,
		'all_items'          => $name . '一覧',
		'add_new'            => '新規追加',
		'add_new_item'       => $name . 'を追加',
		'edit_item'          => $name . 'を編集',
		'new_item'           => '新しい' . $name,
		'view_item'          => $name . 'を見る',
		'search_items'       => $name . 'を検索',
		'not_found'          => $name . 'はまだありません',
		'not_found_in_trash' => 'ゴミ箱に' . $name . 'はありません',
	);
}

/**
 * 4種類のカスタム投稿を登録する。
 */
function sly_register_post_types(): void {
	register_post_type(
		'yoga_class',
		array(
			'labels'        => sly_post_type_labels( 'クラス' ),
			'public'        => true,
			'has_archive'   => 'class',
			'rewrite'       => array( 'slug' => 'class', 'with_front' => false ),
			'menu_position' => 20,
			'menu_icon'     => 'dashicons-groups',
			'supports'      => array( 'title', 'thumbnail' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'instructor',
		array(
			'labels'        => sly_post_type_labels( 'インストラクター' ),
			'public'        => true,
			'has_archive'   => 'instructor',
			'rewrite'       => array( 'slug' => 'instructor', 'with_front' => false ),
			'menu_position' => 21,
			'menu_icon'     => 'dashicons-id',
			'supports'      => array( 'title', 'thumbnail' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'lesson',
		array(
			'labels'        => sly_post_type_labels( 'レッスン枠' ),
			'public'        => true,
			'has_archive'   => 'lesson',
			'rewrite'       => array( 'slug' => 'lesson', 'with_front' => false ),
			'menu_position' => 19,
			'menu_icon'     => 'dashicons-calendar-alt',
			'supports'      => array( 'title' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'reservation',
		array(
			'labels'          => sly_post_type_labels( '予約' ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=lesson',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'sly_register_post_types' );

/**
 * レッスン枠とインストラクターは1件ずつのページを持たない。開かれたら一覧へ移す。
 */
function sly_redirect_single_lesson(): void {
	foreach ( array( 'lesson', 'instructor' ) as $type ) {
		if ( is_singular( $type ) ) {
			wp_safe_redirect( get_post_type_archive_link( $type ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'sly_redirect_single_lesson' );

/**
 * レッスン枠の一覧ページの名前は「スケジュール」にする（ブラウザのタブなどに出る）。
 */
function sly_lesson_archive_title( string $title, string $post_type ): string {
	return 'lesson' === $post_type ? 'スケジュール' : $title;
}
add_filter( 'post_type_archive_title', 'sly_lesson_archive_title', 10, 2 );

/**
 * テーマを有効にしたとき、新しい URL（/class/ など）を WordPress に覚えさせる。
 */
function sly_flush_rewrite_on_activate(): void {
	sly_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'sly_flush_rewrite_on_activate' );
