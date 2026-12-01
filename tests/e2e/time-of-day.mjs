// Task 8：光の移ろい（見る時間帯で Sol / Luna が切り替わる）。
import { openPage, check } from './lib.mjs';

const timeOf = (page) => page.getAttribute('html', 'data-time');

// 1. 時刻で自動的に決まる（5:00〜15:59 は Sol、16:00〜翌4:59 は Luna）
for (const [clock, expected] of [['09:00', 'sol'], ['15:59', 'sol'], ['16:00', 'luna'], ['04:59', 'luna'], ['05:00', 'sol']]) {
  const { page, close } = await openPage('/', { timeOfDay: clock });
  try {
    check((await timeOf(page)) === expected, `${clock} なのに ${await timeOf(page)}（期待 ${expected}）`);
  } finally {
    await close();
  }
}

// 2. スイッチで切り替えると、再読み込みしても覚えている
{
  const { page, errors, close } = await openPage('/', { timeOfDay: '09:00' });
  try {
    check(await page.locator('.time-switch button').count() === 2, 'Sol / Luna のスイッチが2つない');
    check((await page.getAttribute('.time-switch__btn--sol', 'aria-pressed')) === 'true', '午前なのに Sol のスイッチが押された状態になっていない');
    await page.click('.time-switch__btn--luna');
    check((await timeOf(page)) === 'luna', 'Luna を押しても切り替わらない');
    check((await page.getAttribute('.time-switch__btn--luna', 'aria-pressed')) === 'true', 'Luna のスイッチが押された状態にならない');
    await page.reload();
    check((await timeOf(page)) === 'luna', '再読み込みすると選んだ時間帯を忘れる');
    check(errors.length === 0, `コンソールエラー ${errors.join(' / ')}`);
  } finally {
    await close();
  }
}

// 3. トップの一言は、今の時間帯のものだけ見える
for (const [clock, show, hide] of [['09:00', 'sol', 'luna'], ['19:00', 'luna', 'sol']]) {
  const { page, close } = await openPage('/', { timeOfDay: clock });
  try {
    check(await page.locator(`.fv-copy--${show}`).isVisible(), `${clock}: ${show} の一言が見えない`);
    check(!(await page.locator(`.fv-copy--${hide}`).isVisible()), `${clock}: ${hide} の一言まで見えている`);
  } finally {
    await close();
  }
}

// 4. スケジュールで、今の時間帯の枠が目立つ（左の線）
for (const [clock, now, other] of [['09:00', 'sol', 'luna'], ['19:00', 'luna', 'sol']]) {
  const { page, close } = await openPage('/lesson/', { timeOfDay: clock });
  try {
    const marked = (slot) => page.locator(`.lesson-card[data-slot="${slot}"]`).first().evaluate((el) => getComputedStyle(el).boxShadow !== 'none');
    check(await marked(now), `${clock}: ${now} の枠が目立っていない`);
    check(!(await marked(other)), `${clock}: ${other} の枠まで目立っている`);
  } finally {
    await close();
  }
}

// 5. 両方の時間帯で、文字と背景のコントラストが 4.5 以上
const contrastCheck = () => {
  const toRgb = (c) => (c.match(/[\d.]+/g) || []).slice(0, 3).map(Number);
  const lum = ([r, g, b]) => {
    const f = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4; };
    return 0.2126 * f(r) + 0.7152 * f(g) + 0.0722 * f(b);
  };
  const bgOf = (el) => {
    for (let e = el; e; e = e.parentElement) {
      const c = getComputedStyle(e).backgroundColor;
      if (c && !c.startsWith('rgba(0, 0, 0, 0)') && c !== 'transparent') return c;
    }
    return getComputedStyle(document.body).backgroundColor;
  };
  const selectors = ['body', '.fv__copy', '.fv__lead', '.features__item span', '.button--primary', '.lesson-card__class a', '.lesson-card__instructor', '.availability', '.availability__rest', '.reserve-link', '.price-plan__note', '.price-plan__for', '.price-trial__label', '.price-plan__badge', '.site-footer__note'];
  const bad = [];
  for (const sel of selectors) {
    for (const el of document.querySelectorAll(sel)) {
      if (!el.offsetParent && sel !== 'body') continue;
      const a = lum(toRgb(getComputedStyle(el).color));
      const b = lum(toRgb(bgOf(el)));
      const ratio = (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
      if (ratio < 4.5) { bad.push(`${sel}（${ratio.toFixed(2)}）`); break; }
    }
  }
  return bad;
};
for (const clock of ['09:00', '19:00']) {
  const { page, close } = await openPage('/', { timeOfDay: clock });
  try {
    await page.emulateMedia({ reducedMotion: 'reduce' }); // 色の切り替えの途中を測らないように
    const bad = await page.evaluate(contrastCheck);
    check(bad.length === 0, `${clock}: コントラストが足りない → ${bad.join(' / ')}`);
  } finally {
    await close();
  }
}

// 6. JavaScript が動かないときは Sol で表示される
{
  const { page, close } = await openPage('/', { timeOfDay: '19:00', javaScriptEnabled: false });
  try {
    check((await timeOf(page)) === 'sol', 'JavaScript なしで Sol になっていない');
  } finally {
    await close();
  }
}

console.log('PASS time-of-day');
