<?php
/**
 * クラス1件のページ（/class/クラス名/）。
 * そのクラスが週のどこにあるかは、レッスン枠のデータから自動で出す。
 */

get_header();

while ( have_posts() ) :
	the_post();
	$sly_times = sly_lessons_for_class( get_the_ID() );
	?>
	<div class="container container--narrow">
		<p class="breadcrumb"><a href="<?php echo esc_url( get_post_type_archive_link( 'yoga_class' ) ); ?>">クラス紹介</a></p>

		<header class="page-header">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<?php get_template_part( 'template-parts/difficulty', null, array( 'level' => (int) sly_field( 'difficulty' ) ) ); ?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="class-detail__photo"><?php the_post_thumbnail( 'large' ); ?></div>
		<?php endif; ?>

		<p class="class-detail__summary"><?php echo esc_html( (string) sly_field( 'summary' ) ); ?></p>

		<?php if ( sly_field( 'feeling' ) ) : ?>
			<p class="class-card__feeling class-detail__feeling"><span>受けたあと</span><?php echo esc_html( (string) sly_field( 'feeling' ) ); ?></p>
		<?php endif; ?>

		<section class="class-detail__section">
			<h2>このクラスがある日</h2>
			<?php if ( $sly_times ) : ?>
				<ul class="class-times">
					<?php foreach ( $sly_times as $sly_row ) : ?>
						<li>
							<span class="class-times__when">
								<?php echo esc_html( SLY_WEEKDAYS[ (string) $sly_row['weekday'] ] . '曜 ' . $sly_row['start'] . ( $sly_row['end'] ? '–' . $sly_row['end'] : '' ) ); ?>
								<span class="lesson-card__slot"><?php echo 'sol' === $sly_row['slot'] ? 'Sol' : 'Luna'; ?></span>
							</span>
							<?php if ( $sly_row['instructor_name'] ) : ?>
								<span class="class-times__who">担当 <?php echo esc_html( $sly_row['instructor_name'] ); ?></span>
							<?php endif; ?>
							<?php get_template_part( 'template-parts/availability', null, array( 'availability' => $sly_row['availability'] ) ); ?>
							<?php get_template_part( 'template-parts/reserve-link', null, array( 'row' => $sly_row ) ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p>今は開講していません。</p>
			<?php endif; ?>
			<p><a class="button button--primary" href="<?php echo esc_url( get_post_type_archive_link( 'lesson' ) ); ?>">スケジュールを見る</a></p>
		</section>
	</div>
	<?php
endwhile;

get_footer();
