<?php
/**
 * レッスン表のページ（/lesson/）。
 */

get_header();
?>

<div class="container container--wide">
	<header class="page-header">
		<p class="page-header__en">Schedule</p>
		<h1 class="page-title">スケジュール</h1>
		<p class="page-header__lead">午前の Sol と、夕方の Luna。定員8名なので、空き状況を見てご予約ください。</p>
	</header>

	<dl class="schedule-legend">
		<div>
			<dt>難易度</dt>
			<dd>●○○ やさしい ／ ●●○ ふつう ／ ●●● しっかり</dd>
		</div>
		<div>
			<dt>空き状況</dt>
			<dd>○ 空きあり ／ △ 残りわずか（残り1〜3名） ／ × 満席</dd>
		</div>
	</dl>

	<?php get_template_part( 'template-parts/schedule-table' ); ?>
</div>

<?php
get_footer();
