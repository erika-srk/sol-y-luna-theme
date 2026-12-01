<?php
/**
 * 料金表。トップと料金ページで使う。
 * 上に体験レッスン（横長のカード）、下に月のプラン（カード4枚）。
 * 競合10件の調査から：1回あたりの金額を出す／「人気」は1つだけ／入会金は「通常→0円」で見せる。
 */

$sly_rows      = sly_price_rows();
$sly_trial     = $sly_rows[0];
$sly_plans     = array_filter( array_slice( $sly_rows, 1 ), static fn( $r ) => '' !== $r['price'] );
$sly_admission = sly_price_admission();
$sly_number    = static fn( string $yen ): string => str_replace( '円', '', $yen ); // 「9,900円」→「9,900」
?>
<div class="price">
	<?php if ( $sly_trial['price'] ) : ?>
		<div class="price-trial">
			<div class="price-trial__body">
				<p class="price-trial__label">はじめての方</p>
				<p class="price-trial__name"><?php echo esc_html( $sly_trial['name'] ); ?></p>
				<p class="price-trial__price"><?php echo esc_html( $sly_number( $sly_trial['price'] ) ); ?><small>円</small></p>
				<?php if ( $sly_admission ) : ?>
					<p class="price-trial__admission">体験した日に入会すると、<span class="price-trial__nowrap">入会金 <s><?php echo esc_html( $sly_admission ); ?></s> → <strong>0円</strong></span></p>
				<?php endif; ?>
			</div>
			<a class="button button--primary" href="<?php echo esc_url( home_url( '/trial/' ) ); ?>">体験レッスンを予約する</a>
		</div>
	<?php endif; ?>

	<?php if ( $sly_plans ) : ?>
		<ul class="price-plans">
			<?php foreach ( $sly_plans as $sly_plan ) : ?>
				<li class="price-plan<?php echo $sly_plan['popular'] ? ' is-popular' : ''; ?>">
					<?php if ( $sly_plan['popular'] ) : ?>
						<span class="price-plan__badge">人気</span>
					<?php endif; ?>
					<p class="price-plan__name"><?php echo esc_html( $sly_plan['name'] ); ?></p>
					<p class="price-plan__note"><?php echo esc_html( $sly_plan['note'] ); ?></p>
					<p class="price-plan__price"><?php echo esc_html( $sly_number( $sly_plan['price'] ) ); ?><small>円／月</small></p>
					<?php if ( $sly_plan['unit'] ) : ?>
						<p class="price-plan__unit">1回あたり <?php echo esc_html( $sly_plan['unit'] ); ?></p>
					<?php endif; ?>
					<p class="price-plan__for"><?php echo esc_html( $sly_plan['for'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<p class="price-tax">金額はすべて税込です。</p>
</div>
