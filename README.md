# Sol y Luna（WordPress テーマ）

架空の女性専用ヨガスタジオ「Sol y Luna」のサイトを、WordPress のオリジナルテーマ（クラシックテーマ）として作った **Concept Work** です。
テーマは「光の移ろい」。朝の Sol（5:00〜15:59）と夕方の Luna（16:00〜4:59）で、サイトの色・写真の色味・背景が変わります。

> 実在のスタジオではありません。人物の写真は AI で作ったもの、背景などの写真は Unsplash のものです（出典は `sample-content/images/CREDITS.md`）。

## 触ってみる

- **管理画面まで触れるデモ（WordPress Playground）**
  [Playground で開く](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/erika-srk/sol-y-luna-theme/main/blueprint.json)
  ブラウザの中だけで動きます。レッスンを足す → 表に出る、予約する → 空き状況が変わる、を試せます（元のデータは壊れません）。
- **静的なデモ**: https://ilo-design.pages.dev/demo/sol-y-luna/

## 中身

- カスタム投稿：レッスン（枠）・クラス・インストラクター。入力欄は ACF（無料版）を PHP で登録しているので、テーマと一緒に持ち運べます。
- レッスン表と体験予約（nonce・入力の無害化・満席の拒否）。**割り切り**：枠は「毎週の枠」で、予約数は日付ごとに分けていません（今週分として扱います）。本番運用では日付ごとの管理が必要です。
- 時間帯の切り替え（Sol / Luna）。JavaScript が動かないときは Sol。`prefers-reduced-motion` のときはアニメーションなし。
- カスタマイズ画面から、トップの一言の書体を選べます。
- ライブラリは使っていません（JavaScript は時間帯の切り替えなど小さな動きだけ）。

## 使い方

1. WordPress にこのフォルダを `wp-content/themes/sol-y-luna/` として置いて有効化。
2. プラグイン **Advanced Custom Fields**（無料版）を入れて有効化。
3. サンプルの内容を入れる：`wp eval-file wp-content/themes/sol-y-luna/sample-content/seed.php`（何度実行しても同じ状態になります）。

## テスト

```
php:   wp eval-file wp-content/themes/sol-y-luna/tests/php/run.php
画面:  npm install && node tests/e2e/base.mjs   （pages / schedule / reserve / time-of-day も同様）
```

画面のテストは Chrome とローカルの WordPress（既定 `http://localhost:8881`、`SLY_BASE_URL` で変更可）が必要です。
`reserve.mjs` は WordPress Studio の CLI を使います（`SLY_STUDIO_RESOURCES`・`SLY_SITE_PATH` で場所を指定）。

## ライセンス

テーマのコードは GPL-2.0-or-later（WordPress と同じ）。写真は上記の出典に従います。
