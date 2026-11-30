<?php
/**
 * 体験予約（スラッグ trial）。Task 7 で予約フォームを入れる。
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="container">
		<header class="page-header">
			<p class="page-header__en">Trial</p>
			<h1 class="page-title"><?php the_title(); ?></h1>
		</header>

		<div class="prose container--narrow"><?php the_content(); ?></div>

		<?php get_template_part( 'template-parts/schedule-table' ); ?>
	</div>
	<?php
endwhile;

get_footer();
