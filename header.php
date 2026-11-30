<?php
/**
 * すべてのページの頭の部分（<head> とサイトのヘッダー）。
 * data-time は時間帯（sol / luna）。最初は sol で出し、Task 8 で JS が切り替える。
 */
?>
<!doctype html>
<html <?php language_attributes(); ?> data-time="sol">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">本文へ移動</a>

<header class="site-header">
	<div class="site-header__inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Sol y Luna</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
			<span class="nav-toggle__label">メニュー</span>
		</button>

		<nav id="site-nav" class="site-nav" aria-label="メインメニュー">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
			<?php // サイトの色を切り替えるスイッチ（見る時間帯で自動で決まるが、もう一方も見られる） ?>
			<div class="time-switch" role="group" aria-label="サイトの色（時間帯）" hidden>
				<button type="button" class="time-switch__btn time-switch__btn--sol" data-time="sol" aria-pressed="true">Sol<span class="screen-reader-text">（午前の色）</span></button>
				<button type="button" class="time-switch__btn time-switch__btn--luna" data-time="luna" aria-pressed="false">Luna<span class="screen-reader-text">（夕方の色）</span></button>
			</div>
		</nav>

		<a class="button button--primary site-header__cta" href="<?php echo esc_url( home_url( '/trial/' ) ); ?>">体験予約</a>
	</div>
</header>

<main id="main" class="site-main">
