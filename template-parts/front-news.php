<?php
/**
 * トップページの「お知らせの最新3件」。
 * （あなたが書いたコードを元に、動くように直したもの）
 */

// ① 取ってくる：お知らせ（post）を、新しい順に3件
$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3 ) );
?>
<ul class="news-list">
	<?php
	// ② 1件ずつ取り出す
	while ( $news->have_posts() ) :
		$news->the_post();
		?>
		<li class="news-item">
			<?php // ③ 日付とタイトル（リンク付き）を表示する ?>
			<span class="news-item__date"><?php echo esc_html( get_the_date( 'm.d' ) ); ?><small><?php echo esc_html( get_the_date( 'Y' ) ); ?></small></span>
			<a class="news-item__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</li>
	<?php endwhile; ?>
</ul>
<?php
// ④ 後片付け
wp_reset_postdata();
