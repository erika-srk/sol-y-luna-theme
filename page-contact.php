<?php
/**
 * お問い合わせ（スラッグ contact）。作品なので、フォームは見た目だけで送信しない。
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="container container--narrow">
		<header class="page-header">
			<p class="page-header__en">Contact</p>
			<h1 class="page-title"><?php the_title(); ?></h1>
		</header>

		<div class="prose"><?php the_content(); ?></div>

		<form class="contact-form" action="#" method="post" novalidate>
			<p class="form-field">
				<label for="contact-name">お名前</label>
				<input id="contact-name" name="name" type="text" autocomplete="name" required>
			</p>
			<p class="form-field">
				<label for="contact-email">メールアドレス</label>
				<input id="contact-email" name="email" type="email" autocomplete="email" required>
			</p>
			<p class="form-field">
				<label for="contact-message">お問い合わせ内容</label>
				<textarea id="contact-message" name="message" rows="6" required></textarea>
			</p>
			<p><button class="button button--primary" type="submit">送信する</button></p>
			<p class="contact-form__notice" role="status" aria-live="polite"></p>
		</form>
	</div>
	<?php
endwhile;

get_footer();
