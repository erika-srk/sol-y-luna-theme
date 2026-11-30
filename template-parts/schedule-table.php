<?php
/**
 * 週のレッスン表。PC は曜日を横に6列、スマホは曜日ごとに縦に並べる（同じ HTML を CSS で並べ替える）。
 * 受け取る値: $args['heading'] 曜日の見出しのタグ（初期値 h2）
 */

$heading = $args['heading'] ?? 'h2';
if ( ! in_array( $heading, array( 'h2', 'h3' ), true ) ) {
	$heading = 'h2';
}

// ACF が無効だと入力欄の値を正しく読めないので、表の代わりにお知らせを出す
if ( ! function_exists( 'get_field' ) ) {
	echo '<p class="schedule-notice">';
	echo current_user_can( 'activate_plugins' )
		? 'スケジュールを表示するには、プラグイン「Advanced Custom Fields」を有効にしてください。'
		: 'スケジュールは準備中です。';
	echo '</p>';
	return;
}

$week = sly_get_week_schedule();
?>
<div class="schedule">
	<?php foreach ( $week as $weekday => $rows ) : ?>
		<section class="schedule__day" aria-labelledby="schedule-day-<?php echo esc_attr( (string) $weekday ); ?>">
			<<?php echo esc_html( $heading ); ?> class="schedule__day-name" id="schedule-day-<?php echo esc_attr( (string) $weekday ); ?>">
				<?php echo esc_html( SLY_WEEKDAYS[ (string) $weekday ] ); ?><span class="screen-reader-text">曜日</span>
			</<?php echo esc_html( $heading ); ?>>

			<?php if ( ! $rows ) : ?>
				<p class="schedule__empty">レッスンはありません</p>
			<?php else : ?>
				<ul class="schedule__list">
					<?php foreach ( $rows as $row ) : ?>
						<li class="lesson-card lesson-card--<?php echo esc_attr( $row['availability']['status'] ); ?>" data-slot="<?php echo esc_attr( $row['slot'] ); ?>" data-lesson-id="<?php echo esc_attr( (string) $row['id'] ); ?>">
							<p class="lesson-card__time">
								<span>
									<span class="lesson-card__slot"><?php echo 'sol' === $row['slot'] ? 'Sol' : 'Luna'; ?></span>
									<?php echo esc_html( $row['start'] . ( $row['end'] ? '–' . $row['end'] : '' ) ); ?>
								</span>
								<?php // 予約へのリンクは時間の行の右はし（行が増えず、カードの高さがそろう）。満席・休講では出ない ?>
								<?php get_template_part( 'template-parts/reserve-link', null, array( 'row' => $row ) ); ?>
							</p>
							<p class="lesson-card__class">
								<?php if ( $row['class_id'] ) : ?>
									<?php // クラス名はクラスのページへ（そのクラスの他の曜日も見られる） ?>
									<a href="<?php echo esc_url( get_permalink( $row['class_id'] ) ); ?>"><?php echo esc_html( $row['class_name'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $row['class_name'] ); ?>
								<?php endif; ?>
							</p>
							<?php get_template_part( 'template-parts/difficulty', null, array( 'level' => $row['difficulty'] ) ); ?>
							<?php if ( $row['instructor_name'] ) : ?>
								<p class="lesson-card__instructor">担当 <?php echo esc_html( $row['instructor_name'] ); ?></p>
							<?php endif; ?>
							<?php get_template_part( 'template-parts/availability', null, array( 'availability' => $row['availability'] ) ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>
	<?php endforeach; ?>
</div>
