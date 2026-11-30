<?php
/**
 * どのテンプレートにも当てはまらないときに使われる、最後の受け皿。
 * 記事の一覧（タイトルと抜粋）を出す。
 */

get_header();
?>

<div class="container">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'entry' ); ?>>
				<h2 class="entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="entry__excerpt"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p>まだ記事がありません。</p>
	<?php endif; ?>
</div>

<?php
get_footer();
