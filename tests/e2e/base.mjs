// Task 1：テーマの土台の画面テスト。
// トップと固定ページを PC（1440）とスマホ（390）で開いて、基本がそろっているか確かめる。
import { openPage, hasNoHorizontalScroll, check } from './lib.mjs';

const paths = ['/', '/sample-page/'];
const widths = [1440, 1120, 390];

for (const path of paths) {
  for (const width of widths) {
    const where = `${path} @${width}`;
    const { page, errors, status, close } = await openPage(path, { width, timeOfDay: '09:00' }); // 時刻を午前に固定（Sol）
    try {
      check(status === 200, `${where}: ステータスが 200 ではない（${status}）`);
      check(errors.length === 0, `${where}: コンソールエラー ${errors.join(' / ')}`);
      check(await hasNoHorizontalScroll(page), `${where}: 横スクロールが出ている`);

      const text = await page.locator('body').innerText();
      check(text.includes('Concept Work（自主制作）'), `${where}: 「Concept Work（自主制作）」の表記がない`);

      const dataTime = await page.getAttribute('html', 'data-time');
      check(dataTime === 'sol', `${where}: html の data-time が sol ではない（${dataTime}）`);

      // 見出しは Hina Mincho、本文は Zen Kaku Gothic New が使われている
      const bodyFont = await page.evaluate(() => getComputedStyle(document.body).fontFamily);
      check(bodyFont.includes('Zen Kaku Gothic New'), `${where}: 本文の書体が Zen Kaku Gothic New ではない（${bodyFont}）`);

      // PC：ヘッダーが1行におさまる（体験予約ボタンが2行目に落ちない）
      if (width >= 1120) {
        const drop = await page.evaluate(() => document.querySelector('.site-header__cta').getBoundingClientRect().top - document.querySelector('.site-logo').getBoundingClientRect().top);
        check(Math.abs(drop) < 20, `${where}: 体験予約ボタンが2行目に落ちている（${Math.round(drop)}px）`);
      }

      // PC：メニューの最後の項目と「体験予約」ボタンの間は 40px 以上あける
      if (width >= 1120) {
        const gap = await page.evaluate(() => {
          const last = [...document.querySelectorAll('.site-nav__list a')].pop();
          const cta = document.querySelector('.site-header__cta');
          return cta.getBoundingClientRect().left - last.getBoundingClientRect().right;
        });
        check(gap >= 40, `${where}: メニューと体験予約ボタンの間が狭い（${Math.round(gap)}px）`);
      }

      const logo = page.locator('.site-logo');
      check(await logo.count() === 1, `${where}: ロゴ（.site-logo）がない`);
      const logoFont = await logo.evaluate((el) => getComputedStyle(el).fontFamily);
      check(logoFont.includes('Italiana'), `${where}: ロゴの書体が Italiana ではない（${logoFont}）`);
    } finally {
      await close();
    }
  }
}

console.log('PASS base');
