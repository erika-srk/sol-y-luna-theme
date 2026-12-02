<?php
/**
 * トップページ（表示設定で「ホームページ」にした固定ページ）。
 * 並び：FV → 推しカード → 今週のレッスン表 → クラスとインストラクター → 料金 → アクセス → お知らせ → 体験予約
 */

get_header();

$sly_front_id = (int) get_option( 'page_on_front' );
$sly_trial    = home_url( '/trial/' );
$sly_first    = home_url( '/first/' );
?>

<section class="fv">
	<div class="fv__inner">
		<div class="fv__text">
			<p class="fv__time fv__time--sol">MORNING · SOL</p>
			<p class="fv__time fv__time--luna">EVENING · LUNA</p>
			<h1 class="fv__copy">
				<span class="fv-copy--sol"><?php echo nl2br( esc_html( (string) sly_field( 'fv_copy_sol', $sly_front_id ) ), false ); ?></span>
				<span class="fv-copy--luna"><?php echo nl2br( esc_html( (string) sly_field( 'fv_copy_luna', $sly_front_id ) ), false ); ?></span>
			</h1>
			<p class="fv__lead">女性専用・定員8名の小さなヨガスタジオ。<br>午前の Sol と、夕方の Luna。</p>
			<p class="fv__actions">
				<a class="button button--primary" href="<?php echo esc_url( $sly_trial ); ?>">体験レッスンを予約する</a>
				<a class="button button--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'lesson' ) ); ?>">スケジュールを見る</a>
			</p>
		</div>
		<?php
		// 時間帯の写真。見えないほうは loading="lazy" なので読み込まれない
		$sly_fv_photos = array_filter(
			array(
				'sol'  => (int) sly_field( 'fv_image_sol', $sly_front_id ),
				'luna' => (int) sly_field( 'fv_image_luna', $sly_front_id ),
			)
		);
		if ( $sly_fv_photos ) :
			?>
			<div class="fv__photo">
				<?php
				foreach ( $sly_fv_photos as $sly_slot => $sly_image_id ) {
					echo wp_get_attachment_image(
						$sly_image_id,
						'full',
						false,
						array(
							'class'   => 'fv-photo--' . $sly_slot,
							'sizes'   => '100vw',
							'loading' => 'lazy',
						)
					);
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>

<div class="container">
	<ul class="features">
		<li class="features__item"><span class="features__icon"><?php echo sly_icon( 'car' ); // phpcs:ignore WordPress.Security.EscapeOutput -- 固定の SVG ?></span><span class="features__big">駐車場 8台</span><span>定員と同じ台数。全員が車で来られます</span></li>
		<li class="features__item"><span class="features__icon"><?php echo sly_icon( 'hands' ); // phpcs:ignore WordPress.Security.EscapeOutput -- 固定の SVG ?></span><span class="features__big">手ぶらでOK</span><span>マットとタオルは無料で貸し出し</span></li>
		<li class="features__item"><span class="features__icon"><?php echo sly_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput -- 固定の SVG ?></span><span class="features__big">振替OK</span><span>休んだ回は同じ月のほかの枠へ</span></li>
		<li class="features__item"><a class="features__link" href="<?php echo esc_url( $sly_first ); ?>"><span class="features__icon"><?php echo sly_icon( 'leaf' ); // phpcs:ignore WordPress.Security.EscapeOutput -- 固定の SVG ?></span><span class="features__big">はじめての方へ</span><span>体が硬くても大丈夫。持ち物と当日の流れ</span></a></li>
	</ul>

	<?php
	$sly_photos = array_filter( array( (int) sly_field( 'photo_1', $sly_front_id ), (int) sly_field( 'photo_2', $sly_front_id ) ) );
	if ( $sly_photos ) :
		?>
		<div class="front-photos">
			<?php
			foreach ( $sly_photos as $sly_image_id ) {
				echo wp_get_attachment_image( $sly_image_id, 'large', false, array( 'sizes' => '(min-width: 900px) 540px, 100vw' ) );
			}
			?>
		</div>
	<?php endif; ?>

	<section class="front-section front-schedule">
		<p class="page-header__en">Schedule</p>
		<h2>今週のレッスン</h2>
		<?php get_template_part( 'template-parts/schedule-table', null, array( 'heading' => 'h3' ) ); ?>
	</section>

	<section class="front-section">
		<p class="page-header__en">Class &amp; Instructor</p>
		<h2>クラスとインストラクター</h2>
		<ul class="front-classes">
			<?php
			$sly_classes = get_posts(
				array(
					'post_type'   => 'yoga_class',
					'numberposts' => -1,
					'meta_key'    => 'difficulty',
					'orderby'     => array( 'meta_value_num' => 'ASC', 'date' => 'ASC' ),
				)
			);
			foreach ( $sly_classes as $sly_class ) :
				?>
				<li class="front-classes__item">
					<a class="front-classes__card" href="<?php echo esc_url( get_permalink( $sly_class ) ); ?>">
						<?php echo get_the_post_thumbnail( $sly_class, 'medium_large', array( 'class' => 'front-classes__photo', 'sizes' => '(min-width: 1120px) 210px, (min-width: 768px) 30vw, 45vw' ) ); ?>
						<span class="front-classes__name"><?php echo esc_html( get_the_title( $sly_class ) ); ?><span class="front-classes__arrow" aria-hidden="true">→</span></span>
						<?php get_template_part( 'template-parts/difficulty', null, array( 'level' => (int) sly_field( 'difficulty', $sly_class->ID ) ) ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<ul class="front-instructors">
			<?php foreach ( get_posts( array( 'post_type' => 'instructor', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'ASC' ) ) as $sly_person ) : ?>
				<li>
					<?php echo get_the_post_thumbnail( $sly_person, 'thumbnail', array( 'class' => 'front-instructors__photo' ) ); ?>
					<span class="instructor-card__name"><?php echo esc_html( get_the_title( $sly_person ) ); ?></span>
					<span class="instructor-card__slot"><?php echo 'luna' === sly_field( 'slot', $sly_person->ID ) ? 'Luna（夕方）' : 'Sol（午前）'; ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="front-links">
			<a class="button button--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'yoga_class' ) ); ?>">クラス紹介を見る</a>
			<a class="button button--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'instructor' ) ); ?>">インストラクター紹介を見る</a>
		</p>
	</section>

	<section class="front-section front-price">
		<p class="page-header__en">Price</p>
		<h2>料金</h2>
		<?php get_template_part( 'template-parts/price-table' ); ?>
		<p><a href="<?php echo esc_url( home_url( '/price/' ) ); ?>">料金のくわしい説明 →</a></p>
	</section>

	<section class="front-section">
		<p class="page-header__en">Access</p>
		<h2>アクセス</h2>
		<p>〇〇市（架空）の住宅街。〇〇IC から車で5分、スタジオの前に駐車場が8台分あります。</p>
		<p><a href="<?php echo esc_url( home_url( '/access/' ) ); ?>">駐車場の場所を見る →</a></p>
	</section>

	<section class="front-section front-news">
		<p class="page-header__en">News</p>
		<h2>お知らせ</h2>
		<?php get_template_part( 'template-parts/front-news' ); ?>
		<p class="front-links">
			<a class="button button--ghost" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/news/' ) ); ?>">お知らせの一覧を見る</a>
		</p>
	</section>

</div>

<section class="front-cta">
	<h2>まずは体験レッスンから</h2>
	<p>体験レッスンは 2,000円。体験した日に入会すると、入会金が無料になります。</p>
	<p><a class="button button--primary" href="<?php echo esc_url( $sly_trial ); ?>">体験レッスンを予約する</a></p>
</section>

<?php
get_footer();
