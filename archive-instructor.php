<?php
/**
 * インストラクターの一覧（/instructor/）。
 */

get_header();

$sly_slot_labels = array(
	'sol'  => 'Sol（午前）担当',
	'luna' => 'Luna（夕方）担当',
	'both' => '午前・夕方 担当',
);
?>

<div class="container">
	<header class="page-header">
		<p class="page-header__en">Instructor</p>
		<h1 class="page-title">インストラクター</h1>
		<p class="page-header__lead">午前と夕方で、それぞれ担当のインストラクターがいます。</p>
	</header>

	<?php if ( have_posts() ) : ?>
		<ul class="card-grid card-grid--2">
			<?php
			while ( have_posts() ) :
				the_post();
				$sly_slot = (string) sly_field( 'slot' );
				?>
				<li class="instructor-card">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="instructor-card__photo"><?php the_post_thumbnail( 'medium_large' ); ?></div>
					<?php endif; ?>
					<h2 class="instructor-card__name"><?php the_title(); ?></h2>
					<?php if ( isset( $sly_slot_labels[ $sly_slot ] ) ) : ?>
						<p class="instructor-card__slot"><?php echo esc_html( $sly_slot_labels[ $sly_slot ] ); ?></p>
					<?php endif; ?>
					<p class="instructor-card__bio"><?php echo esc_html( (string) sly_field( 'bio' ) ); ?></p>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php endif; ?>
</div>

<?php
get_footer();
