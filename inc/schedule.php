<?php
/**
 * レッスン表のデータを組む関数と、空き状況・難易度・時間帯の判定。
 * 表示（HTML）は template-parts/ の部品が受け持つ。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** この時刻より前に始まる枠は Sol（午前）、以降は Luna（夕方）。 */
const SLY_LUNA_FROM = '16:00';

/**
 * 時刻（'9:30' や '09:30'）を 'HH:MM' にそろえる。
 */
function sly_normalize_time( string $time ): string {
	$parts = explode( ':', trim( $time ) );
	return sprintf( '%02d:%02d', (int) ( $parts[0] ?? 0 ), (int) ( $parts[1] ?? 0 ) );
}

/**
 * 開始時刻から、その枠が Sol か Luna かを決める。
 *
 * @return string 'sol' か 'luna'
 */
function sly_time_slot( string $start_time ): string {
	return sly_normalize_time( $start_time ) < SLY_LUNA_FROM ? 'sol' : 'luna';
}

/**
 * 定員と予約数から、空き状況を決める。
 * 入力ミス（予約数 > 定員、定員0）でも、残りはマイナスにせず「満席」にする。
 *
 * @return array{status:string, remaining:int, label:string}
 */
function sly_availability( int $capacity, int $booked, bool $canceled = false ): array {
	$remaining = max( 0, $capacity - $booked );

	if ( $canceled ) {
		return array( 'status' => 'canceled', 'remaining' => $remaining, 'label' => '休講' );
	}
	if ( $remaining >= 4 ) {
		return array( 'status' => 'open', 'remaining' => $remaining, 'label' => '空きあり' );
	}
	if ( $remaining >= 1 ) {
		return array( 'status' => 'few', 'remaining' => $remaining, 'label' => '残りわずか' );
	}
	return array( 'status' => 'full', 'remaining' => 0, 'label' => '満席' );
}

/**
 * 難易度の数字を言葉にする。
 */
function sly_difficulty_label( int $level ): string {
	$labels = array(
		1 => 'やさしい',
		2 => 'ふつう',
		3 => 'しっかり',
	);
	return $labels[ $level ] ?? '';
}

/**
 * レッスン枠1つを、表に出す形（row）にする。
 *
 * @return array|null 曜日か開始時刻がない枠は表に出せないので null。
 */
function sly_lesson_row( int $lesson_id, bool $acf_available ): ?array {
	$weekday = (int) sly_field_raw( 'weekday', $lesson_id, $acf_available );
	$start   = (string) sly_field_raw( 'start_time', $lesson_id, $acf_available );
	if ( $weekday < 1 || $weekday > 6 || '' === $start ) {
		return null;
	}

	$class_id      = (int) sly_field_raw( 'yoga_class', $lesson_id, $acf_available );
	$class_ok      = $class_id && 'yoga_class' === get_post_type( $class_id ) && 'publish' === get_post_status( $class_id );
	$instructor_id = (int) sly_field_raw( 'instructor', $lesson_id, $acf_available );
	$instructor_ok = $instructor_id && 'instructor' === get_post_type( $instructor_id ) && 'publish' === get_post_status( $instructor_id );
	$end           = (string) sly_field_raw( 'end_time', $lesson_id, $acf_available );

	return array(
		'id'              => $lesson_id,
		'weekday'         => $weekday,
		'start'           => sly_normalize_time( $start ),
		'end'             => '' === $end ? '' : sly_normalize_time( $end ),
		'slot'            => sly_time_slot( $start ),
		'class_id'        => $class_ok ? $class_id : 0,
		'class_name'      => $class_ok ? get_the_title( $class_id ) : 'クラス未設定',
		'difficulty'      => $class_ok ? (int) sly_field_raw( 'difficulty', $class_id, $acf_available ) : 0,
		'instructor_name' => $instructor_ok ? get_the_title( $instructor_id ) : '',
		'availability'    => sly_availability(
			(int) sly_field_raw( 'capacity', $lesson_id, $acf_available ),
			(int) sly_field_raw( 'booked', $lesson_id, $acf_available ),
			(bool) sly_field_raw( 'canceled', $lesson_id, $acf_available )
		),
	);
}

/**
 * 1週間分のレッスン表を組む。
 *
 * @param bool|null $acf_available null なら ACF があるかを自動で調べる（テスト用に指定もできる）。
 * @return array<int, array> [1 => 月曜の枠の配列, …, 6 => 土曜]。各曜日は開始時刻順。
 */
function sly_get_week_schedule( ?bool $acf_available = null ): array {
	$acf_available = $acf_available ?? function_exists( 'get_field' );
	$week          = array_fill_keys( array_keys( SLY_WEEKDAYS ), array() );
	$week          = array_combine( array_map( 'intval', array_keys( $week ) ), $week );

	$ids = get_posts(
		array(
			'post_type'   => 'lesson',
			'post_status' => 'publish',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);

	foreach ( $ids as $id ) {
		$row = sly_lesson_row( (int) $id, $acf_available );
		if ( $row ) {
			$week[ $row['weekday'] ][] = $row;
		}
	}

	foreach ( $week as &$rows ) {
		usort( $rows, static fn( $a, $b ) => strcmp( $a['start'], $b['start'] ) );
	}
	unset( $rows );

	return $week;
}

/**
 * あるクラスが、週のどこで開かれているか（曜日順・時刻順）。
 *
 * @return array sly_lesson_row() の配列。クラスがなければ空。
 */
function sly_lessons_for_class( int $class_id ): array {
	if ( ! $class_id ) {
		return array();
	}
	$rows = array();
	foreach ( sly_get_week_schedule() as $day_rows ) {
		foreach ( $day_rows as $row ) {
			if ( $class_id === $row['class_id'] ) {
				$rows[] = $row;
			}
		}
	}
	return $rows;
}

/**
 * クラスの一覧は、難易度のやさしい順に並べる。
 */
function sly_order_class_archive( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'yoga_class' ) ) {
		return;
	}
	$query->set( 'meta_key', 'difficulty' );
	$query->set( 'orderby', array( 'meta_value_num' => 'ASC', 'date' => 'ASC' ) );
	$query->set( 'posts_per_page', -1 );
}
add_action( 'pre_get_posts', 'sly_order_class_archive' );

/**
 * インストラクターの一覧は、登録した順（午前の Hina → 夕方の Mio）。トップページと同じ並び。
 */
function sly_order_instructor_archive( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'instructor' ) ) {
		return;
	}
	$query->set( 'orderby', array( 'date' => 'ASC', 'ID' => 'ASC' ) );
}
add_action( 'pre_get_posts', 'sly_order_instructor_archive' );
