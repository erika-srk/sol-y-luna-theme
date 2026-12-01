<?php
/**
 * ACF の入力欄（PHP で登録するので、テーマと一緒に持ち運べる）と、
 * ACF が無効でも壊れない読み出し口 sly_field()。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 曜日の番号と表示名（1＝月 … 6＝土）。日曜・祝日は休み。 */
const SLY_WEEKDAYS = array(
	'1' => '月',
	'2' => '火',
	'3' => '水',
	'4' => '木',
	'5' => '金',
	'6' => '土',
);

/**
 * 入力欄の値を読む（中身）。ACF があれば ACF で、なければ保存された値をそのまま読む。
 * テストで「ACF がないとき」を再現できるように、$acf_available を引数で受け取る。
 *
 * @return mixed 値がなければ空文字。
 */
function sly_field_raw( string $name, int $post_id, bool $acf_available ) {
	if ( $acf_available && function_exists( 'get_field' ) ) {
		$value = get_field( $name, $post_id );
		return ( null === $value || false === $value && 'canceled' !== $name ) ? '' : $value;
	}
	return get_post_meta( $post_id, $name, true );
}

/**
 * 入力欄の値を読む。テンプレートからはこれを使う。
 *
 * @return mixed
 */
function sly_field( string $name, ?int $post_id = null ) {
	$post_id = $post_id ?? (int) get_the_ID();
	return sly_field_raw( $name, $post_id, function_exists( 'get_field' ) );
}

/**
 * 入力欄のグループを登録する。
 */
function sly_register_field_groups(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// クラス
	acf_add_local_field_group(
		array(
			'key'      => 'group_sly_class',
			'title'    => 'クラスの情報',
			'fields'   => array(
				array(
					'key'           => 'field_sly_difficulty',
					'name'          => 'difficulty',
					'label'         => '難易度',
					'type'          => 'select',
					'choices'       => array(
						'1' => '1 やさしい',
						'2' => '2 ふつう',
						'3' => '3 しっかり',
					),
					'default_value' => '1',
					'required'      => 1,
				),
				array(
					'key'          => 'field_sly_summary',
					'name'         => 'summary',
					'label'        => '説明',
					'type'         => 'textarea',
					'rows'         => 4,
					'instructions' => 'どんなクラスか。2〜3文くらい。',
				),
				array(
					'key'          => 'field_sly_feeling',
					'name'         => 'feeling',
					'label'        => '受けたあとの感覚',
					'type'         => 'text',
					'instructions' => '短い言葉で。例：肩が軽い・ぐっすり眠れる',
				),
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'yoga_class' ) ) ),
		)
	);

	// インストラクター
	acf_add_local_field_group(
		array(
			'key'      => 'group_sly_instructor',
			'title'    => 'インストラクターの情報',
			'fields'   => array(
				array(
					'key'     => 'field_sly_slot',
					'name'    => 'slot',
					'label'   => '担当する時間帯',
					'type'    => 'select',
					'choices' => array(
						'sol'  => 'Sol（午前）',
						'luna' => 'Luna（夕方）',
						'both' => '両方',
					),
				),
				array(
					'key'   => 'field_sly_bio',
					'name'  => 'bio',
					'label' => '紹介文',
					'type'  => 'textarea',
					'rows'  => 5,
				),
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'instructor' ) ) ),
		)
	);

	// レッスン枠（レッスン表の1マス）
	acf_add_local_field_group(
		array(
			'key'      => 'group_sly_lesson',
			'title'    => 'レッスン枠の情報',
			'fields'   => array(
				array(
					'key'      => 'field_sly_weekday',
					'name'     => 'weekday',
					'label'    => '曜日',
					'type'     => 'select',
					'choices'  => SLY_WEEKDAYS,
					'required' => 1,
					'wrapper'  => array( 'width' => '34' ),
				),
				array(
					'key'            => 'field_sly_start_time',
					'name'           => 'start_time',
					'label'          => '開始時刻',
					'type'           => 'time_picker',
					'display_format' => 'H:i',
					'return_format'  => 'H:i',
					'required'       => 1,
					'wrapper'        => array( 'width' => '33' ),
				),
				array(
					'key'            => 'field_sly_end_time',
					'name'           => 'end_time',
					'label'          => '終了時刻',
					'type'           => 'time_picker',
					'display_format' => 'H:i',
					'return_format'  => 'H:i',
					'required'       => 1,
					'wrapper'        => array( 'width' => '33' ),
				),
				array(
					'key'           => 'field_sly_lesson_class',
					'name'          => 'yoga_class',
					'label'         => 'クラス',
					'type'          => 'post_object',
					'post_type'     => array( 'yoga_class' ),
					'return_format' => 'id',
					'allow_null'    => 1,
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_sly_lesson_instructor',
					'name'          => 'instructor',
					'label'         => '担当',
					'type'          => 'post_object',
					'post_type'     => array( 'instructor' ),
					'return_format' => 'id',
					'allow_null'    => 1,
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_sly_capacity',
					'name'          => 'capacity',
					'label'         => '定員',
					'type'          => 'number',
					'default_value' => 8,
					'min'           => 0,
					'max'           => 20,
					'wrapper'       => array( 'width' => '34' ),
				),
				array(
					'key'           => 'field_sly_booked',
					'name'          => 'booked',
					'label'         => '予約数',
					'type'          => 'number',
					'default_value' => 0,
					'min'           => 0,
					'wrapper'       => array( 'width' => '33' ),
				),
				array(
					'key'     => 'field_sly_canceled',
					'name'    => 'canceled',
					'label'   => '休講',
					'type'    => 'true_false',
					'ui'      => 1,
					'wrapper' => array( 'width' => '33' ),
				),
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'lesson' ) ) ),
		)
	);

	// トップページ（FV の一言）
	acf_add_local_field_group(
		array(
			'key'      => 'group_sly_front',
			'title'    => 'トップページの一言と写真',
			'fields'   => array(
				array(
					'key'          => 'field_sly_fv_copy_sol',
					'name'         => 'fv_copy_sol',
					'label'        => '午前（Sol）の一言',
					'type'         => 'textarea',
					'rows'         => 2,
					'new_lines'    => '',
					'instructions' => '5:00〜15:59 に見たときに出る。改行した所で、そのまま改行される',
				),
				array(
					'key'          => 'field_sly_fv_copy_luna',
					'name'         => 'fv_copy_luna',
					'label'        => '夕方（Luna）の一言',
					'type'         => 'textarea',
					'rows'         => 2,
					'new_lines'    => '',
					'instructions' => '16:00〜翌4:59 に見たときに出る。改行した所で、そのまま改行される',
				),
				array(
					'key'           => 'field_sly_fv_image_sol',
					'name'          => 'fv_image_sol',
					'label'         => '午前（Sol）の写真',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_sly_fv_image_luna',
					'name'          => 'fv_image_luna',
					'label'         => '夕方（Luna）の写真',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_sly_photo_1',
					'name'          => 'photo_1',
					'label'         => 'カードの下の写真（左）',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_sly_photo_2',
					'name'          => 'photo_2',
					'label'         => 'カードの下の写真（右）',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'wrapper'       => array( 'width' => '50' ),
				),
			),
			'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
		)
	);

	// 料金ページ（テンプレート「料金」を選んだ固定ページ）
	$price_fields = array();
	foreach ( array(
		'price_trial'     => '体験レッスン',
		'price_4'         => '月4回',
		'price_8'         => '月8回',
		'price_12'        => '月12回',
		'price_unlimited' => '通い放題（1日1回まで）',
		'price_admission' => '入会金',
	) as $name => $label ) {
		$price_fields[] = array(
			'key'     => 'field_sly_' . $name,
			'name'    => $name,
			'label'   => $label . '（円・税込）',
			'type'    => 'number',
			'min'     => 0,
			'wrapper' => array( 'width' => '33' ),
		);
	}
	acf_add_local_field_group(
		array(
			'key'      => 'group_sly_price',
			'title'    => '料金',
			'fields'   => $price_fields,
			'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-price.php' ) ) ),
		)
	);
}
add_action( 'acf/include_fields', 'sly_register_field_groups' );

/**
 * レッスン枠のタイトルを自動でつける（例：月 09:30 リラックスハタ）。
 * オーナーはタイトルを考えなくていい。
 */
function sly_lesson_auto_title( $post_id ): void {
	if ( ! is_numeric( $post_id ) || 'lesson' !== get_post_type( (int) $post_id ) ) {
		return;
	}
	$post_id  = (int) $post_id;
	$weekday  = (string) sly_field( 'weekday', $post_id );
	$start    = (string) sly_field( 'start_time', $post_id );
	$class_id = (int) sly_field( 'yoga_class', $post_id );
	$title    = trim( ( SLY_WEEKDAYS[ $weekday ] ?? '' ) . ' ' . $start . ' ' . ( $class_id ? get_the_title( $class_id ) : 'クラス未設定' ) );

	if ( $title !== get_the_title( $post_id ) ) {
		remove_action( 'acf/save_post', 'sly_lesson_auto_title', 20 );
		wp_update_post( array( 'ID' => $post_id, 'post_title' => $title ) );
		add_action( 'acf/save_post', 'sly_lesson_auto_title', 20 );
	}
}
add_action( 'acf/save_post', 'sly_lesson_auto_title', 20 );

/**
 * 管理画面のレッスン枠一覧に「曜日・時間・クラス・予約」の列を出す。
 */
function sly_lesson_columns( array $columns ): array {
	return array(
		'cb'          => $columns['cb'],
		'title'       => 'レッスン枠',
		'sly_weekday' => '曜日',
		'sly_time'    => '時間',
		'sly_booking' => '予約数 / 定員',
		'sly_status'  => '状態',
	);
}
add_filter( 'manage_lesson_posts_columns', 'sly_lesson_columns' );

function sly_lesson_column_content( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'sly_weekday':
			echo esc_html( SLY_WEEKDAYS[ (string) sly_field( 'weekday', $post_id ) ] ?? '—' );
			break;
		case 'sly_time':
			echo esc_html( sly_field( 'start_time', $post_id ) . '〜' . sly_field( 'end_time', $post_id ) );
			break;
		case 'sly_booking':
			echo esc_html( (int) sly_field( 'booked', $post_id ) . ' / ' . (int) sly_field( 'capacity', $post_id ) );
			break;
		case 'sly_status':
			if ( function_exists( 'sly_availability' ) ) {
				$a = sly_availability( (int) sly_field( 'capacity', $post_id ), (int) sly_field( 'booked', $post_id ), (bool) sly_field( 'canceled', $post_id ) );
				echo esc_html( $a['label'] );
			}
			break;
	}
}
add_action( 'manage_lesson_posts_custom_column', 'sly_lesson_column_content', 10, 2 );
