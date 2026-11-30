<?php
/**
 * 難易度の表示（●○○ ＋ 言葉）。
 * 受け取る値: $args['level']（1〜3）
 */

$level = (int) ( $args['level'] ?? 0 );
if ( $level < 1 || $level > 3 ) {
	return;
}
$word = sly_difficulty_label( $level );
?>
<span class="difficulty difficulty--<?php echo esc_attr( (string) $level ); ?>">
	<span class="difficulty__dots" aria-hidden="true"><?php echo esc_html( str_repeat( '●', $level ) . str_repeat( '○', 3 - $level ) ); ?></span>
	<span class="difficulty__word"><span class="screen-reader-text">難易度 </span><?php echo esc_html( $word ); ?></span>
</span>
