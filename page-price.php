<?php
/**
 * Template Name: 料金
 *
 * 料金ページ。金額は管理画面の入力欄（ACF）で変えられる。
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="container">
		<header class="page-header">
			<p class="page-header__en">Price</p>
			<h1 class="page-title"><?php the_title(); ?></h1>
			<p class="page-header__lead">月のプランは、休んだ回を同じ月のほかの枠に振り替えられます。</p>
		</header>

		<?php get_template_part( 'template-parts/price-table' ); ?>

		<ul class="price-notes">
			<li>マット・タオルの貸し出しは無料です。</li>
			<li>月の途中から始める場合は、その月の残りの回数で計算します。</li>
		</ul>
	</div>
	<?php
endwhile;

get_footer();
