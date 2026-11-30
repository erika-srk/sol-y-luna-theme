<?php
/**
 * 駐車場の図（8台）。画像ファイルを使わず SVG で描く。
 */
?>
<figure class="parking">
	<svg class="parking-map" viewBox="0 0 360 200" role="img" aria-label="駐車場の配置図。スタジオの入口の前に、車8台分の区画が横一列に並んでいます。">
		<rect x="10" y="10" width="340" height="56" rx="8" class="parking-map__studio" />
		<text x="180" y="44" text-anchor="middle" class="parking-map__label">スタジオ</text>
		<rect x="160" y="62" width="40" height="8" rx="2" class="parking-map__door" />
		<?php for ( $sly_i = 0; $sly_i < 8; $sly_i++ ) : ?>
			<rect x="<?php echo esc_attr( (string) ( 14 + $sly_i * 42 ) ); ?>" y="96" width="36" height="72" rx="4" class="parking-map__space" />
			<text x="<?php echo esc_attr( (string) ( 32 + $sly_i * 42 ) ); ?>" y="138" text-anchor="middle" class="parking-map__num"><?php echo esc_html( (string) ( $sly_i + 1 ) ); ?></text>
		<?php endfor; ?>
		<text x="180" y="192" text-anchor="middle" class="parking-map__note">道路</text>
	</svg>
	<figcaption>スタジオの前に8台分。定員と同じ台数なので、全員が車で来ても大丈夫です。</figcaption>
</figure>
