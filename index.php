<?php
/**
 * どのテンプレートにも当てはまらないときに使われる、最後の受け皿。
 * Task 1 でヘッダー・フッター付きのちゃんとした形にする。
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<p>Sol y Luna（準備中）</p>
	<?php wp_footer(); ?>
</body>
</html>
