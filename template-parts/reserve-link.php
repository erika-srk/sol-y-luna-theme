<?php
/**
 * 「予約」のリンク。空きのある枠（空きあり・残りわずか）のときだけ出す。
 * 受け取る値: $args['row']（sly_lesson_row() の1行）、$args['class_name']（読み上げ用。省略時は row のクラス名）
 */

$row = $args['row'] ?? null;
if ( ! is_array( $row ) || ! in_array( $row['availability']['status'], array( 'open', 'few' ), true ) ) {
	return;
}
$for = SLY_WEEKDAYS[ (string) $row['weekday'] ] . '曜 ' . $row['start'] . ' ' . ( $args['class_name'] ?? $row['class_name'] );
?>
<a class="reserve-link" href="<?php echo esc_url( add_query_arg( 'pick', $row['id'], home_url( '/trial/' ) ) . '#reserve' ); ?>">予約<span class="screen-reader-text">（<?php echo esc_html( $for ); ?>）</span></a>
