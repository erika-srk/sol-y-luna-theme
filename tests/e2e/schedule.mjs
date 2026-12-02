// Task 4：レッスン表のページ。
import { openPage, hasNoHorizontalScroll, check, BASE_URL } from './lib.mjs';

for (const width of [1440, 1280, 1024, 390]) {
  const where = `/lesson/ @${width}`;
  const { page, errors, status, close } = await openPage('/lesson/', { width });
  try {
    check(status === 200, `${where}: ステータスが 200 ではない（${status}）`);
    check(errors.length === 0, `${where}: コンソールエラー ${errors.join(' / ')}`);
    check(await hasNoHorizontalScroll(page), `${where}: 横スクロールが出ている`);

    check((await page.locator('h1').innerText()).trim() === 'スケジュール', `${where}: 見出しが「スケジュール」ではない`);
    check((await page.title()).startsWith('スケジュール'), `${where}: タブの名前が「スケジュール」で始まらない`);

    const cards = page.locator('.lesson-card');
    check(await cards.count() === 23, `${where}: 枠が23個ではない（${await cards.count()}）`);

    const text = await page.locator('.schedule').innerText();
    for (const word of ['空きあり', '残りわずか', '満席', '休講', 'やさしい', 'ふつう', 'しっかり']) {
      check(text.includes(word), `${where}: 「${word}」がない`);
    }

    // 曜日の見出しが6つ（月〜土）
    check(await page.locator('.schedule__day-name').count() === 6, `${where}: 曜日の見出しが6つではない`);

    // カードが曜日の列からはみ出さない（縦の線にぶつからない）
    const colOverflow = await page.locator('.schedule__day').evaluateAll((days) => days.filter((day) => {
      const right = day.getBoundingClientRect().right;
      return [...day.querySelectorAll('.lesson-card')].some((c) => c.getBoundingClientRect().right > right + 0.5 || c.scrollWidth > c.clientWidth);
    }).length);
    check(colOverflow === 0, `${where}: 列からはみ出すカードがある曜日が ${colOverflow} つ`);

    // 枠に Sol / Luna の印がある
    check(await page.locator('.lesson-card[data-slot="sol"]').count() > 0, `${where}: Sol の枠がない`);
    check(await page.locator('.lesson-card[data-slot="luna"]').count() > 0, `${where}: Luna の枠がない`);

    // 空き状況は色だけでなく文字でも分かる（バッジに文字がある）
    const emptyBadges = await page.locator('.availability').evaluateAll((els) => els.filter((el) => !el.textContent.trim()).length);
    check(emptyBadges === 0, `${where}: 文字のない空き状況バッジがある`);

    // 空き状況の行は、どのカードでも同じ高さ（「残りN名」や休講の枠線で高さが変わらない）
    const rowHeights = await page.locator('.availability-wrap').evaluateAll((els) => [...new Set(els.map((el) => Math.round(el.getBoundingClientRect().height)))]);
    check(rowHeights.length === 1, `${where}: 空き状況の行の高さがそろっていない（${rowHeights.join(', ')}px）`);

    // 空き状況の行の右はしと、カードの右はしの間に、16px 以上の余白がある
    const tight = await page.locator('.lesson-card').evaluateAll((cards) => cards.filter((card) => {
      const row = card.querySelector('.availability-wrap');
      const last = row.lastElementChild;
      return card.getBoundingClientRect().right - last.getBoundingClientRect().right < 16;
    }).length);
    check(tight === 0, `${where}: 右の余白が 16px 未満のカードが ${tight} 枚`);

    // クラス名がリンクだと見て分かる（下線がある）
    const plainLinks = await page.locator('.lesson-card__class a').evaluateAll((els) => els.filter((el) => !getComputedStyle(el).textDecorationLine.includes('underline')).length);
    check(plainLinks === 0, `${where}: 下線のないクラス名のリンクが ${plainLinks} 個`);

    // 時間の行は折り返さない（どのカードも同じ高さ）
    const timeHeights = await page.locator('.lesson-card__time').evaluateAll((els) => [...new Set(els.map((el) => Math.round(el.getBoundingClientRect().height)))]);
    check(timeHeights.length === 1, `${where}: 時間の行の高さがそろっていない（${timeHeights.join(', ')}px）`);

    // 「予約」は押せる範囲が十分（高さ 36px 以上）
    const small = await page.locator('a.reserve-link').evaluateAll((els) => els.filter((el) => el.getBoundingClientRect().height < 36).length);
    check(small === 0, `${where}: 押せる範囲が 36px 未満の予約リンクが ${small} 個`);

    // スマホでも、1枠のカードが画面からはみ出さない
    const overflow = await cards.evaluateAll((els) => els.filter((el) => el.getBoundingClientRect().right > window.innerWidth + 1).length);
    check(overflow === 0, `${where}: 画面からはみ出すカードが ${overflow} 個`);
  } finally {
    await close();
  }
}

// レッスン枠1件ずつのページは、レッスン表へ移る
{
  const res = await fetch(`${BASE_URL}/?post_type=lesson&p=999999`, { redirect: 'manual' });
  check(res.status !== 500, '存在しないレッスン枠でエラーになる');
}

console.log('PASS schedule');

// トップのスケジュールは列が狭い（コンテナが細い）ので、カードが縦線にぶつからないかを別に見る
for (const width of [1440, 1280]) {
  const where = `/ @${width}`;
  const { page, close } = await openPage('/', { width });
  try {
    const hit = await page.locator('.front-schedule .schedule__day').evaluateAll((days) => days.filter((day) => {
      const right = day.getBoundingClientRect().right;
      return [...day.querySelectorAll('.lesson-card')].some((c) => c.getBoundingClientRect().right > right - 4 || c.scrollWidth > c.clientWidth);
    }).length);
    check(hit === 0, `${where}: 縦線にぶつかるカードがある曜日が ${hit} つ`);
  } finally {
    await close();
  }
}
console.log('PASS schedule (top)');
