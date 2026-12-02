<?php
/**
 * お知らせの一覧（表示設定で「投稿ページ」にした固定ページ = /news/）。
 */

get_header();
?>

<div class="container container--narrow">
	<header class="page-header">
		<p class="page-header__en">News</p>
		<h1 class="page-title">お知らせ</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<ul class="news-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="news-item">
					<time class="news-item__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'm.d' ) ); ?><small><?php echo esc_html( get_the_date( 'Y' ) ); ?></small></time>
					<a class="news-item__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p>お知らせはまだありません。</p>
	<?php endif; ?>
</div>

<?php
get_footer();
