<?php
/**
 * 空き状況のバッジ。色だけに頼らず、記号と言葉でも分かるようにする。
 * 受け取る値: $args['availability']（sly_availability() の戻り値）
 */

$a = $args['availability'] ?? null;
if ( ! is_array( $a ) ) {
	return;
}
$marks = array(
	'open'     => '○',
	'few'      => '△',
	'full'     => '×',
	'canceled' => '－',
);
?>
<span class="availability-wrap">
	<span class="availability availability--<?php echo esc_attr( $a['status'] ); ?>">
		<span class="availability__mark" aria-hidden="true"><?php echo esc_html( $marks[ $a['status'] ] ?? '' ); ?></span>
		<?php echo esc_html( $a['label'] ); ?>
	</span>
	<?php if ( 'few' === $a['status'] ) : ?>
		<span class="availability__rest">残り<?php echo esc_html( (string) $a['remaining'] ); ?>名</span>
	<?php endif; ?>
</span>
