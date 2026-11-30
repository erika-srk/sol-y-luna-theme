<?php
/**
 * 体験予約のフォーム（デモ）。
 * 静的に書き出したサイトでは送れないので、フォームの代わりに Playground のデモへの案内を出す。
 */

if ( sly_is_static_mode() ) :
	$sly_playground = (string) get_option( 'sly_playground_url', '' );
	?>
	<div class="reserve-static" id="reserve">
		<p>このページは、WordPress から書き出した見本です。予約の体験は、管理画面まで触れる WordPress Playground のデモでどうぞ。</p>
		<?php if ( $sly_playground ) : ?>
			<p><a class="button button--primary" href="<?php echo esc_url( $sly_playground ); ?>">Playground のデモを開く</a></p>
		<?php endif; ?>
	</div>
	<?php
	return;
endif;

// 選べる枠（空きがあるものだけ）
$sly_options = array();
foreach ( sly_get_week_schedule() as $sly_day ) {
	foreach ( $sly_day as $sly_row ) {
		if ( in_array( $sly_row['availability']['status'], array( 'open', 'few' ), true ) ) {
			$sly_options[] = $sly_row;
		}
	}
}
$sly_selected = isset( $_GET['pick'] ) ? absint( $_GET['pick'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示用
$sly_result   = isset( $_GET['reserve'] ) ? sanitize_key( wp_unslash( $_GET['reserve'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示用
?>
<form class="reserve-form" id="reserve" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
	<h2>体験レッスンを予約する</h2>
	<p class="reserve-form__demo">※ デモのため実際の予約にはなりません。予約すると、スケジュールの空き状況が変わります。</p>

	<?php if ( $sly_result ) : ?>
		<p class="reserve-notice reserve-notice--<?php echo 'ok' === $sly_result ? 'ok' : 'error'; ?>" role="status"><?php echo esc_html( sly_reserve_message( $sly_result ) ); ?></p>
	<?php endif; ?>

	<input type="hidden" name="action" value="sly_reserve">
	<?php wp_nonce_field( 'sly_reserve', '_sly_nonce' ); ?>

	<p class="form-field">
		<label for="reserve-lesson">予約日時</label>
		<select id="reserve-lesson" name="lesson_id" required>
			<option value="">選んでください</option>
			<?php foreach ( $sly_options as $sly_row ) : ?>
				<option value="<?php echo esc_attr( (string) $sly_row['id'] ); ?>" <?php selected( $sly_selected, $sly_row['id'] ); ?>>
					<?php echo esc_html( SLY_WEEKDAYS[ (string) $sly_row['weekday'] ] . '曜 ' . $sly_row['start'] . ' ' . $sly_row['class_name'] . '（' . $sly_row['availability']['label'] . '）' ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<p class="form-field">
		<label for="reserve-name">お名前</label>
		<input id="reserve-name" name="reserve_name" type="text" autocomplete="name" required>
	</p>
	<p class="form-field">
		<label for="reserve-email">メールアドレス</label>
		<input id="reserve-email" name="reserve_email" type="email" autocomplete="email" required>
	</p>
	<p><button class="button button--primary" type="submit">予約する</button></p>
</form>
