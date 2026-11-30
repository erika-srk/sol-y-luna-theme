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

console.log('PASS pages');
