<?php
/**
 * サンプルの内容を入れる（何度実行しても同じ状態になる）。
 *
 * 実行: studio wp eval-file wp-content/themes/sol-y-luna/sample-content/seed.php
 *
 * - 作るものには全部メタ _sly_sample = 1 を付け、作り直すときに消すのはその印があるものだけ。
 * - ユーザーが自分で作った投稿は消さない。同じ名前のクラス・インストラクターがあれば、それを使う。
 * - 文章は宗教・スピリチュアルを連想させる言葉を使わない（設計書2章）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 公開済みの投稿をタイトルで探す。見つからなければ 0。
 */
function sly_seed_find( string $post_type, string $title ): int {
	$found = get_posts(
		array(
			'post_type'   => $post_type,
			'title'       => $title,
			'post_status' => 'publish',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * 入力欄に値を入れる（ACF があれば ACF の形で保存し、管理画面で正しく表示されるようにする）。
 */
function sly_seed_set( int $post_id, string $name, $value ): void {
	if ( function_exists( 'update_field' ) ) {
		// 名前だと「そのページに入力欄があるか」の判定に左右されるので、キー（field_sly_◯◯）があればキーで保存する
		$key = 'field_sly_' . $name;
		update_field( acf_get_field( $key ) ? $key : $name, $value, $post_id );
	} else {
		update_post_meta( $post_id, $name, $value );
	}
}

/**
 * 投稿を作り、サンプルの印を付ける。
 */
function sly_seed_insert( array $args ): int {
	$id = wp_insert_post( array_merge( array( 'post_status' => 'publish' ), $args ), true );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}
	update_post_meta( $id, '_sly_sample', 1 );
	return (int) $id;
}

/**
 * テーマの sample-content/images/ にある画像を、メディアに入れて ID を返す。
 * 同じファイルを前に入れていれば、それを使い回す（何度実行しても画像は増えない）。
 */
function sly_seed_image( string $file, string $alt ): int {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_sly_sample_file',
			'meta_value'  => $file,
		)
	);
	$attachment_id = $found ? (int) $found[0] : 0;

	if ( ! $attachment_id ) {
		$source = get_template_directory() . '/sample-content/images/' . $file;
		$upload = wp_upload_bits( $file, null, (string) file_get_contents( $source ) );
		if ( ! empty( $upload['error'] ) ) {
			throw new RuntimeException( $upload['error'] );
		}
		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => wp_check_filetype( $upload['file'] )['type'],
				'post_title'     => pathinfo( $file, PATHINFO_FILENAME ),
				'post_status'    => 'inherit',
			),
			$upload['file']
		);
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
		update_post_meta( $attachment_id, '_sly_sample_file', $file );
	}

	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
	return $attachment_id;
}

/**
 * 画像をメディアに入れて、投稿のアイキャッチにする。
 */
function sly_seed_thumbnail( int $post_id, string $file, string $alt ): void {
	set_post_thumbnail( $post_id, sly_seed_image( $file, $alt ) );
}

/**
 * サンプルの内容を全部入れ直す。
 *
 * @return array 作った数。
 */
function sly_seed_sample_content(): array {
	// 1. 前に入れたサンプルを消す（印のあるものだけ）
	$old = get_posts(
		array(
			'post_type'   => array( 'post', 'page', 'yoga_class', 'instructor', 'lesson', 'reservation' ),
			'post_status' => 'any',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => '_sly_sample',
			'meta_value'  => '1',
		)
	);
	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}

	// 2. クラス（設計書3章）
	$classes = array(
		'はじめてのヨガ' => array( '1', '呼吸のしかたと、基本のポーズをひとつずつ確かめます。体が硬い方、運動から離れていた方のためのクラスです。', '呼吸が深くなる' ),
		'リラックスハタ' => array( '1', 'ゆっくり伸ばして、こわばった体をほどきます。ポーズを長めにとり、力を抜く感覚をつかみます。', '肩と腰が軽い' ),
		'ベーシックハタ' => array( '2', 'ハタヨガの基本のポーズを一通り行います。立つ・ねじる・反るをバランスよく組み合わせます。', '姿勢がすっと伸びる' ),
		'ハタフロー'     => array( '2', '呼吸に合わせて、ポーズからポーズへ流れるように動きます。少し汗ばむくらいの運動量です。', '体がぽかぽかする' ),
		'アドバンス'     => array( '3', 'アシュタンガのフローを取り入れ、ショルダースタンドやヘッドスタンドなどの逆転のポーズに取り組みます。ベーシックハタに慣れた方向け。', '芯が強くなる' ),
	);
	$class_photos = array(
		'はじめてのヨガ' => array( 'class-hajimete.jpg', 'マットに座り、笑顔で肩をほぐす女性' ),
		'リラックスハタ' => array( 'class-relax.jpg', 'ブランケットを使って、仰向けで休む女性' ),
		'ベーシックハタ' => array( 'class-basic.jpg', '戦士のポーズをとる女性' ),
		'ハタフロー'     => array( 'class-flow.jpg', 'ダウンドッグのポーズをとる女性' ),
		'アドバンス'     => array( 'class-advance.jpg', 'ショルダースタンドをする女性' ),
	);
	$class_ids = array();
	foreach ( $classes as $title => list( $difficulty, $summary, $feeling ) ) {
		$id = sly_seed_find( 'yoga_class', $title );
		if ( ! $id ) {
			$id = sly_seed_insert( array( 'post_type' => 'yoga_class', 'post_title' => $title ) );
		}
		sly_seed_set( $id, 'difficulty', $difficulty );
		sly_seed_set( $id, 'summary', $summary );
		sly_seed_set( $id, 'feeling', $feeling );
		// クラスの写真（AI で作成）。ファイルがあるクラスだけ入れる
		$photo = $class_photos[ $title ] ?? '';
		if ( $photo && file_exists( get_template_directory() . '/sample-content/images/' . $photo[0] ) ) {
			sly_seed_thumbnail( $id, $photo[0], $photo[1] );
		}
		$class_ids[ $title ] = $id;
	}

	// 3. インストラクター
	$instructors = array(
		'Hina' => array( 'sol', '午前のクラスを担当。子育てをしながらヨガを続けてきた経験から、限られた時間でも続けやすい、やさしいハタヨガを大切にしています。' ),
		'Mio'  => array( 'luna', '夕方のクラスを担当。デスクワークの多い日々の中でヨガに出会いました。仕事帰りの体をほどくフローと、少しずつ挑戦するアドバンスを担当しています。' ),
	);
	$instructor_ids = array();
	foreach ( $instructors as $name => list( $slot, $bio ) ) {
		$id = sly_seed_find( 'instructor', $name );
		if ( ! $id ) {
			$id = sly_seed_insert( array( 'post_type' => 'instructor', 'post_title' => $name ) );
		}
		sly_seed_set( $id, 'slot', $slot );
		sly_seed_set( $id, 'bio', $bio );
		sly_seed_thumbnail( $id, 'instructor-' . strtolower( $name ) . '.jpg', "インストラクターの{$name}" ); // AI で作った画像（架空の人物）
		$instructor_ids[ $name ] = $id;
	}

	// 4. レッスン枠（23枠）：曜日, 開始, 終了, クラス, 担当, 予約数, 休講
	$lessons = array(
		array( '1', '09:30', '10:30', 'リラックスハタ', 'Hina', 2, false ),
		array( '1', '10:45', '11:45', 'はじめてのヨガ', 'Hina', 4, false ),
		array( '1', '17:30', '18:30', 'ハタフロー', 'Mio', 3, false ),
		array( '1', '19:00', '20:00', 'アドバンス', 'Mio', 8, false ),
		array( '2', '09:30', '10:30', 'ベーシックハタ', 'Hina', 1, false ),
		array( '2', '10:45', '11:45', 'リラックスハタ', 'Hina', 3, false ),
		array( '2', '17:30', '18:30', 'リラックスハタ', 'Mio', 5, false ),
		array( '2', '19:00', '20:00', 'ハタフロー', 'Mio', 2, false ),
		array( '3', '09:30', '10:30', 'はじめてのヨガ', 'Hina', 0, false ),
		array( '3', '10:45', '11:45', 'ハタフロー', 'Hina', 4, false ),
		array( '3', '17:30', '18:30', 'ベーシックハタ', 'Mio', 3, false ),
		array( '3', '19:00', '20:00', 'アドバンス', 'Mio', 6, false ),
		array( '4', '09:30', '10:30', 'リラックスハタ', 'Hina', 2, false ),
		array( '4', '10:45', '11:45', 'ベーシックハタ', 'Hina', 0, true ),
		array( '4', '17:30', '18:30', 'はじめてのヨガ', 'Mio', 1, false ),
		array( '4', '19:00', '20:00', 'ハタフロー', 'Mio', 4, false ),
		array( '5', '09:30', '10:30', 'ハタフロー', 'Hina', 3, false ),
		array( '5', '10:45', '11:45', 'リラックスハタ', 'Hina', 2, false ),
		array( '5', '17:30', '18:30', 'リラックスハタ', 'Mio', 4, false ),
		array( '5', '19:00', '20:00', 'アドバンス', 'Mio', 8, false ),
		array( '6', '09:30', '10:30', 'ベーシックハタ', 'Hina', 7, false ),
		array( '6', '11:00', '12:00', 'ハタフロー', 'Mio', 3, false ),
		array( '6', '13:30', '14:45', 'はじめてのヨガ', 'Hina', 2, false ),
	);
	foreach ( $lessons as list( $weekday, $start, $end, $class, $instructor, $booked, $canceled ) ) {
		$id = sly_seed_insert(
			array(
				'post_type'  => 'lesson',
				'post_title' => SLY_WEEKDAYS[ $weekday ] . ' ' . $start . ' ' . $class,
			)
		);
		sly_seed_set( $id, 'weekday', $weekday );
		sly_seed_set( $id, 'start_time', $start );
		sly_seed_set( $id, 'end_time', $end );
		sly_seed_set( $id, 'yoga_class', $class_ids[ $class ] );
		sly_seed_set( $id, 'instructor', $instructor_ids[ $instructor ] );
		sly_seed_set( $id, 'capacity', 8 );
		sly_seed_set( $id, 'booked', $booked );
		sly_seed_set( $id, 'canceled', $canceled ? 1 : 0 );
	}

	// 5. 固定ページ
	$pages = array(
		'home'    => array( 'トップ', '', '' ),
		'news'    => array( 'お知らせ', '', '' ),
		'price'   => array( '料金', '', 'page-price.php' ),
		'first'   => array( 'はじめての方へ', sly_seed_text_first(), '' ),
		'access'  => array( 'アクセス', sly_seed_text_access(), '' ),
		'faq'     => array( 'よくある質問', sly_seed_text_faq(), '' ),
		'trial'   => array( '体験予約', '<p>はじめての方は、体験レッスン（2,000円）からどうぞ。スケジュールから、ご都合のよい枠を選んでください。</p>', '' ),
		'contact' => array( 'お問い合わせ', '<p>ご質問は、こちらのフォームからお送りください。2日以内にお返事します。</p>', '' ),
	);
	$page_ids = array();
	foreach ( $pages as $slug => list( $title, $content, $template ) ) {
		$page_ids[ $slug ] = sly_seed_insert(
			array(
				'post_type'    => 'page',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
			)
		);
		// テンプレートのファイルがまだなくても入れられるよう、作ったあとに直接設定する
		if ( $template ) {
			update_post_meta( $page_ids[ $slug ], '_wp_page_template', $template );
		}
	}

	// サイト名
	update_option( 'blogname', 'Sol y Luna' );
	update_option( 'blogdescription', '女性専用・定員8名の小さなヨガスタジオ（Concept Work）' );

	// トップと、お知らせの一覧を表示設定に割り当てる
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['home'] );
	update_option( 'page_for_posts', $page_ids['news'] );

	sly_seed_set( $page_ids['home'], 'fv_copy_sol', "朝の光の中で\nからだをほどく" ); // 改行した所で、表示も改行する
	sly_seed_set( $page_ids['home'], 'fv_copy_luna', "一日の終わりに\n深く息をする" );

	// トップの写真（Unsplash の写真。作者は作品ページに記載）
	foreach ( array(
		'fv_image_sol'  => array( 'fv-sol.jpg', '朝の光が入る、大きな窓のスタジオ' ),
		'fv_image_luna' => array( 'fv-luna.jpg', '夕方の部屋に灯る、やわらかなランプ' ),
		'photo_1'       => array( 'feature-stretch.jpg', 'マットの上で、脚を伸ばしてストレッチする女性' ),
		'photo_2'       => array( 'feature-pose.jpg', '三角のポーズをとる女性' ),
	) as $name => list( $file, $alt ) ) {
		sly_seed_set( $page_ids['home'], $name, sly_seed_image( $file, $alt ) );
	}
	sly_seed_thumbnail( $page_ids['first'], 'first-room.jpg', '丸い窓と観葉植物のある、明るい部屋' );

	foreach ( array(
		'price_trial'     => 2000,
		'price_4'         => 9900,
		'price_8'         => 15400,
		'price_12'        => 19800,
		'price_unlimited' => 22000,
		'price_admission' => 5500,
	) as $name => $yen ) {
		sly_seed_set( $page_ids['price'], $name, $yen );
	}

	// 6. お知らせ
	$news = array(
		array( '12月の休講のお知らせ', '<p>12月の第2木曜日、10:45 のベーシックハタはお休みです。振替をご利用ください。</p>', '-3 days' ),
		array( '土曜の午後に「はじめてのヨガ」を増やしました', '<p>平日に通いにくい方のために、土曜 13:30 から「はじめてのヨガ」を始めました。体験レッスンも受け付けています。</p>', '-10 days' ),
		array( 'マットとタオルの貸し出しを始めました', '<p>仕事帰りにも手ぶらで来られるように、マットとタオルを無料でお貸ししています。</p>', '-20 days' ),
	);
	foreach ( $news as list( $title, $content, $ago ) ) {
		sly_seed_insert(
			array(
				'post_type'    => 'post',
				'post_title'   => $title,
				'post_content' => $content,
				'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( $ago ) + 9 * HOUR_IN_SECONDS ),
			)
		);
	}

	// 7. ヘッダーのメニュー（「ヘッダー」というメニューを作り直して、ヘッダーの位置に割り当てる）
	$menu    = wp_get_nav_menu_object( 'ヘッダー' );
	$menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( 'ヘッダー' );
	foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
		wp_delete_post( $item->ID, true );
	}
	$menu_items = array(
		array( 'post_type_archive', 'lesson', 0 ),
		array( 'post_type_archive', 'yoga_class', 0 ),
		array( 'post_type_archive', 'instructor', 0 ),
		array( 'post_type', 'page', $page_ids['price'] ),
		array( 'post_type', 'page', $page_ids['first'] ),
		array( 'post_type', 'page', $page_ids['access'] ),
		array( 'post_type', 'page', $page_ids['news'] ),
	);
	$titles = array( 'lesson' => 'スケジュール', 'yoga_class' => 'クラス', 'instructor' => 'インストラクター' );
	foreach ( $menu_items as $i => list( $type, $object, $object_id ) ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-type'      => $type,
				'menu-item-object'    => $object,
				'menu-item-object-id' => $object_id,
				'menu-item-title'     => $titles[ $object ] ?? '',
				'menu-item-position'  => $i + 1,
				'menu-item-status'    => 'publish',
			)
		);
	}
	set_theme_mod( 'nav_menu_locations', array_merge( (array) get_theme_mod( 'nav_menu_locations', array() ), array( 'primary' => $menu_id ) ) );

	flush_rewrite_rules();

	return array(
		'classes'     => count( $class_ids ),
		'instructors' => count( $instructor_ids ),
		'lessons'     => count( $lessons ),
		'pages'       => count( $page_ids ),
		'news'        => count( $news ),
	);
}

function sly_seed_text_first(): string {
	return <<<HTML
<h2>体が硬くても大丈夫</h2>
<p>ヨガは、体の柔らかさを競うものではありません。最初はできる範囲で、呼吸に合わせて動くことから始めます。「はじめてのヨガ」と「リラックスハタ」は、運動から離れていた方にもおすすめです。</p>
<h2>持ち物・服装</h2>
<p>動きやすい服装でお越しください。マットとタオルは無料でお貸ししているので、手ぶらで大丈夫です。お水は各自でご用意ください。</p>
<h2>当日の流れ</h2>
<p>レッスンの10分前までにお越しください。更衣室とパウダールームがあります。レッスンは60分（土曜 13:30 は75分）です。</p>
<h2>休んだときは</h2>
<p>月のプランで休んだ回は、同じ月のほかの枠に振り替えられます。お子さんの急な発熱などでも、気兼ねなくご連絡ください。</p>
HTML;
}

function sly_seed_text_access(): string {
	return <<<HTML
<p>〇〇市（架空）の住宅街にある、小さなスタジオです。〇〇IC から車で5分。</p>
<h2>駐車場</h2>
<p>スタジオの前に8台分あります。定員と同じ台数なので、全員が車で来ても大丈夫です。</p>
<h2>営業時間</h2>
<p>平日 9:00〜12:00 / 17:00〜20:00、土曜 9:00〜15:00。日曜・祝日はお休みです。</p>
HTML;
}

function sly_seed_text_faq(): string {
	return <<<HTML
<h2>男性も通えますか？</h2>
<p>女性専用のスタジオです。</p>
<h2>産後はいつから通えますか？</h2>
<p>体の回復には個人差があります。医師に運動の許可をもらってから、「はじめてのヨガ」か「リラックスハタ」でお試しください。</p>
<h2>生理中でも参加できますか？</h2>
<p>体調に合わせて参加できます。逆転のポーズなど、つらい動きは休んで大丈夫です。インストラクターに一言お伝えください。</p>
<h2>振替はできますか？</h2>
<p>月のプランなら、同じ月のほかの枠に振り替えられます。</p>
HTML;
}

// 直接実行されたとき（wp eval-file）は、そのまま入れる。テストから読むときは実行しない。
if ( ! defined( 'SLY_SEED_NO_RUN' ) ) {
	$sly_result = sly_seed_sample_content();
	foreach ( $sly_result as $sly_key => $sly_n ) {
		echo "{$sly_key}: {$sly_n}" . PHP_EOL;
	}
	echo 'サンプルの内容を入れました。' . PHP_EOL;
}
