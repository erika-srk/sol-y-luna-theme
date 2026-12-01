<?php
/**
 * アクセスのページ（スラッグ access の固定ページで自動的に使われる）。
 * 本文は管理画面で編集でき、駐車場の図はテーマが出す。
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="container container--narrow">
		<header class="page-header">
			<p class="page-header__en">Access</p>
			<h1 class="page-title"><?php the_title(); ?></h1>
		</header>

		<?php get_template_part( 'template-parts/google-map' ); ?>
		<?php get_template_part( 'template-parts/parking-map' ); ?>

		<div class="prose"><?php the_content(); ?></div>
	</div>
	<?php
endwhile;

get_footer();
