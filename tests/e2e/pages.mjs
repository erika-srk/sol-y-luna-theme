// Task 5・6：クラス・インストラクター・お知らせ・固定ページ。
import { openPage, hasNoHorizontalScroll, check } from './lib.mjs';

/** 共通のチェック（ステータス・コンソールエラー・横スクロール） */
async function visit(path, width, fn) {
  const where = `${path} @${width}`;
  const { page, errors, status, close } = await openPage(path, { width });
  try {
    check(status === 200, `${where}: ステータスが 200 ではない（${status}）`);
    check(errors.length === 0, `${where}: コンソールエラー ${errors.join(' / ')}`);
    check(await hasNoHorizontalScroll(page), `${where}: 横スクロールが出ている`);
    await fn(page, where);
  } finally {
    await close();
  }
}

for (const width of [1440, 390]) {
  await visit('/class/', width, async (page, where) => {
    check(await page.locator('.class-card').count() === 5, `${where}: クラスが5件ではない`);
    const text = await page.locator('main').innerText();
    for (const w of ['やさしい', 'ふつう', 'しっかり', 'アドバンス']) check(text.includes(w), `${where}: 「${w}」がない`);
  });

  await visit('/class/アドバンス/', width, async (page, where) => {
    const text = await page.locator('main').innerText();
    check(text.includes('芯が強くなる'), `${where}: 受けたあとの感覚がない`);
    check(await page.locator('.class-times li').count() === 3, `${where}: 開講日時が3つではない`);
    check(text.includes('19:00'), `${where}: 開講時刻がない`);
  });

  await visit('/instructor/', width, async (page, where) => {
    check(await page.locator('.instructor-card').count() === 2, `${where}: インストラクターが2名ではない`);
    const text = await page.locator('main').innerText();
    check(text.includes('Hina') && text.includes('Mio'), `${where}: 名前がない`);
  });

  await visit('/news/', width, async (page, where) => {
    check(await page.locator('.news-item').count() >= 3, `${where}: お知らせが3件ない`);
  });
}

// --- Task 6：トップと固定ページ ---
for (const width of [1440, 390]) {
  await visit('/', width, async (page, where) => {
    check(await page.locator('.fv-copy--sol').count() === 1, `${where}: Sol の一言がない`);
    check(await page.locator('.fv-copy--luna').count() === 1, `${where}: Luna の一言がない`);
    check(await page.locator('.fv__photo img:visible').count() === 1, `${where}: FV の写真が1枚だけ見えていない`);
    check(await page.locator('.front-photos img').count() === 2, `${where}: カードの下の写真が2枚ではない`);
    check(await page.locator('.front-classes__photo').count() === 5, `${where}: トップのクラスの写真が5枚ではない`);
    const features = await page.locator('.features').innerText();
    for (const w of ['駐車場', '8台', '手ぶらでOK', '振替OK', 'はじめての方へ']) check(features.includes(w), `${where}: 推しカードに「${w}」がない`);
    check(await page.locator('.front-schedule .lesson-card').count() === 23, `${where}: トップのレッスン表が23枠ではない`);
    const price = await page.locator('.front-price').innerText();
    check(price.includes('9,900円'), `${where}: トップに料金がない`);
    check(await page.locator('.front-news .news-item').count() === 3, `${where}: トップのお知らせが3件ではない`);
    check(await page.locator('a[href$="/trial/"]').count() >= 2, `${where}: 体験予約へのボタンが足りない`);
  });

  await visit('/price/', width, async (page, where) => {
    const text = await page.locator('main').innerText();
    for (const yen of ['2,000円', '9,900円', '15,400円', '19,800円', '22,000円', '5,500円']) check(text.includes(yen), `${where}: 「${yen}」がない`);
  });

  await visit('/access/', width, async (page, where) => {
    const text = await page.locator('main').innerText();
    check(text.includes('8台'), `${where}: 駐車場の台数がない`);
    const alt = await page.locator('.parking-map').getAttribute('aria-label');
    check(!!alt && alt.includes('8'), `${where}: 駐車場の図に説明（aria-label）がない`);
    const mapSrc = await page.locator('iframe.map__frame').getAttribute('src');
    check(!!mapSrc && mapSrc.startsWith('https://www.google.com/maps') && mapSrc.includes('output=embed'), `${where}: Google マップの埋め込みがない`);
    check(!!(await page.locator('iframe.map__frame').getAttribute('title')), `${where}: 地図に title がない`);
  });

  for (const path of ['/first/', '/faq/', '/trial/']) {
    await visit(path, width, async () => {});
  }

  await visit('/contact/', width, async (page, where) => {
    check(await page.locator('form.contact-form').count() === 1, `${where}: お問い合わせのフォームがない`);
  });
}

// お問い合わせ：送っても送信されず、デモの案内が出る
{
  const { page, errors, close } = await openPage('/contact/');
  try {
    await page.fill('#contact-name', 'テスト');
    await page.fill('#contact-email', 'test@example.com');
    await page.fill('#contact-message', 'テストです');
    await page.click('.contact-form button[type="submit"]');
    const msg = await page.locator('.contact-form__notice').innerText();
    check(msg.includes('デモ'), '/contact/: 送信ボタンを押してもデモの案内が出ない');
    check(page.url().endsWith('/contact/'), '/contact/: ページが移動してしまった');
    check(errors.length === 0, `/contact/: コンソールエラー ${errors.join(' / ')}`);
  } finally {
    await close();
  }
}

console.log('PASS pages');
