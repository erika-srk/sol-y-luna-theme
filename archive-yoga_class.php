<?php
/**
 * クラスの一覧（/class/）。難易度のやさしい順（inc/schedule.php で並べ替え）。
 */

get_header();
?>

<div class="container">
	<header class="page-header">
		<p class="page-header__en">Class</p>
		<h1 class="page-title">クラス紹介</h1>
		<p class="page-header__lead">体が硬い方のための「はじめてのヨガ」から、逆転のポーズに取り組む「アドバンス」まで。難易度を目安に選んでください。</p>
	</header>

	<?php if ( have_posts() ) : ?>
		<ul class="card-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="class-card">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="class-card__photo"><?php the_post_thumbnail( 'medium_large' ); ?></div>
					<?php endif; ?>
					<h2 class="class-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php get_template_part( 'template-parts/difficulty', null, array( 'level' => (int) sly_field( 'difficulty' ) ) ); ?>
					<p class="class-card__summary"><?php echo esc_html( (string) sly_field( 'summary' ) ); ?></p>
					<?php if ( sly_field( 'feeling' ) ) : ?>
						<p class="class-card__feeling"><span>受けたあと</span><?php echo esc_html( (string) sly_field( 'feeling' ) ); ?></p>
					<?php endif; ?>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php else : ?>
		<p>クラスはまだありません。</p>
	<?php endif; ?>
</div>

<?php
get_footer();
