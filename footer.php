<?php
/**
 * すべてのページのおしまいの部分（サイトのフッター）。
 */
?>
</main>

<footer class="site-footer">
	<div class="site-footer__inner">
		<p class="site-footer__logo">Sol y Luna</p>
		<p class="site-footer__note">女性専用・定員8名の小さなヨガスタジオ</p>
		<p class="site-footer__links"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ</a><a href="<?php echo esc_url( get_post_type_archive_link( 'instructor' ) ); ?>">インストラクター</a></p>
		<p class="site-footer__credit">
			<span class="concept-label">Concept Work（自主制作）</span>
			このサイトは架空のヨガスタジオです。デザイン・制作：'ilo
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
