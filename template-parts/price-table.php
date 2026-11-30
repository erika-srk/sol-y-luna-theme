<?php
/**
 * 料金表。トップと料金ページで使う。
 */

$rows = sly_price_rows();
?>
<dl class="price-table">
	<?php foreach ( $rows as $row ) : ?>
		<?php if ( $row['price'] ) : ?>
			<div class="price-table__row price-table__row--<?php echo esc_attr( $row['key'] ); ?>">
				<dt>
					<span class="price-table__name"><?php echo esc_html( $row['name'] ); ?></span>
					<span class="price-table__note"><?php echo esc_html( $row['note'] ); ?></span>
				</dt>
				<dd class="price-table__price"><?php echo esc_html( $row['price'] ); ?><?php echo 'price_trial' === $row['key'] ? '' : '<small>／月</small>'; ?></dd>
			</div>
		<?php endif; ?>
	<?php endforeach; ?>
</dl>
