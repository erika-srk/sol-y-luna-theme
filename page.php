<?php
/**
 * 固定ページ（はじめての方へ・よくある質問 など）の基本の形。
 */

get_header();
?>

<div class="container container--narrow">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'page-body' ); ?>>
			<h1 class="page-title"><?php the_title(); ?></h1>
			<div class="prose">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
