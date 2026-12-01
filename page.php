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
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large', array( 'class' => 'page-photo', 'sizes' => '(min-width: 760px) 720px, 100vw' ) ); ?>
			<?php endif; ?>
			<div class="prose">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
