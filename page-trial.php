<?php
/**
 * 体験予約（スラッグ trial）。上にスケジュール、下に予約のフォーム（デモ）。
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="container container--wide">
		<header class="page-header">
			<p class="page-header__en">Trial</p>
			<h1 class="page-title"><?php the_title(); ?></h1>
		</header>

		<div class="prose trial-intro"><?php the_content(); ?></div>

		<div class="trial-layout">
			<div class="trial-layout__form">
				<?php get_template_part( 'template-parts/reserve-form' ); ?>
			</div>
			<div class="trial-layout__schedule">
				<?php get_template_part( 'template-parts/schedule-table', null, array( 'heading' => 'h3' ) ); ?>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
