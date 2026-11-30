<?php
/**
 * お知らせ1件のページ。
 */

get_header();

while ( have_posts() ) :
	the_post();
	$sly_news_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
	?>
	<div class="container container--narrow">
		<p class="breadcrumb"><a href="<?php echo esc_url( $sly_news_url ); ?>">お知らせ</a></p>
		<article <?php post_class( 'page-body' ); ?>>
			<time class="news-item__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
			<h1 class="page-title"><?php the_title(); ?></h1>
			<div class="prose"><?php the_content(); ?></div>
		</article>
	</div>
	<?php
endwhile;

get_footer();
