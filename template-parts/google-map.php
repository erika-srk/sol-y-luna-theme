<?php
/**
 * Google マップ（埋め込み）。場所は sly_map_query() で決める。
 * スタジオは架空なので、実在の場所は目安。本番では住所に差し替える（フィルター sly_map_query）。
 */
$sly_query = sly_map_query();
$sly_src   = add_query_arg(
	array(
		'q'      => $sly_query,
		'z'      => 15,
		'hl'     => 'ja',
		'output' => 'embed',
	),
	'https://www.google.com/maps'
);
?>
<figure class="map">
	<iframe class="map__frame" src="<?php echo esc_url( $sly_src ); ?>" title="Google マップ：スタジオの周辺" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	<figcaption>スタジオは架空のため、地図は目安の場所です。</figcaption>
</figure>
