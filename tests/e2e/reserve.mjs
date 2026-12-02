// Task 7：予約のデモ（体験予約ページのフォーム → スケジュールの空き状況が変わる）。
import { execFileSync } from 'node:child_process';
import { openPage, check } from './lib.mjs';

// WordPress Studio の場所とサイトの場所。違う環境では環境変数で指定する
//   SLY_STUDIO_RESOURCES … Studio の resources フォルダ（bin/node.exe と cli/main.mjs がある所）
//   SLY_SITE_PATH       … WordPress のフォルダ（既定はこのテーマの 3 つ上）
const STUDIO = process.env.SLY_STUDIO_RESOURCES || `${process.env.LOCALAPPDATA}/studio_app/app-2.4.0/resources`.replaceAll('\\', '/');
const SITE = process.env.SLY_SITE_PATH || new URL('../../../../../', import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, '$1').replace(/\/$/, '');
const wp = (...args) => execFileSync(`${STUDIO}/bin/node.exe`, [`${STUDIO}/cli/main.mjs`, 'wp', '--path', SITE, ...args], { encoding: 'utf8' });

// サンプルの内容を最初の状態に戻してから始める
wp('eval-file', 'wp-content/themes/sol-y-luna/sample-content/seed.php');

/** スケジュールのページで、ある枠の「残りN名」の N を読む（満席なら 0、空きありなら null）。 */
async function remainingOf(id) {
  const { page, close } = await openPage('/lesson/');
  try {
    const card = page.locator(`.lesson-card[data-lesson-id="${id}"]`);
    if (await card.locator('.availability--full').count()) return 0;
    const rest = card.locator('.availability__rest');
    return (await rest.count()) ? Number((await rest.innerText()).replace(/\D/g, '')) : null;
  } finally {
    await close();
  }
}

// 1. 「残り2名」の枠を探す
let targetId;
{
  const { page, close } = await openPage('/lesson/');
  try {
    const card = page.locator('.lesson-card', { has: page.locator('.availability__rest', { hasText: '残り2名' }) }).first();
    targetId = await card.getAttribute('data-lesson-id');
    check(!!targetId, '「残り2名」の枠に data-lesson-id がない');
    check(await card.locator('a.reserve-link').count() === 1, '空きのある枠に、予約ボタンがない');
    check((await card.locator('a.reserve-link').innerText()).includes('予約'), '予約リンクに「予約」がない');
    check(await card.locator('.lesson-card__class a').count() === 1, 'クラス名がクラスのページへのリンクになっていない');
    const full = page.locator('.lesson-card--full').first();
    check(await full.locator('a.reserve-link').count() === 0, '満席の枠に予約ボタンがある');
  } finally {
    await close();
  }
}

// 2. 体験予約ページで予約する
{
  const { page, errors, close } = await openPage(`/trial/?pick=${targetId}`);
  try {
    check((await page.locator('#reserve-lesson').inputValue()) === targetId, 'リンクで選んだ枠がフォームで選ばれていない');
    check((await page.locator('.reserve-form').innerText()).includes('デモのため実際の予約にはなりません'), 'デモの注意書きがない');
    check((await page.locator('label[for="reserve-lesson"]').innerText()).trim() === '予約日時', '選ぶ欄の名前が「予約日時」ではない');
    const pad = await page.locator('#reserve-lesson').evaluate((el) => parseFloat(getComputedStyle(el).paddingRight));
    check(pad >= 40, `選ぶ欄の右の余白（⌄ の場所）が狭い（${pad}px）`);
    await page.fill('#reserve-name', 'テスト用 花子');
    await page.fill('#reserve-email', 'hanako@example.com');
    await Promise.all([page.waitForNavigation(), page.click('.reserve-form button[type="submit"]')]);
    check(await page.locator('.reserve-notice--ok').count() === 1, '予約の完了メッセージが出ない');
    check(!(await page.content()).includes('hanako@example.com'), 'メールアドレスが画面に出ている');

    check((await remainingOf(targetId)) === 1, '予約したあと、残りが 2 → 1 にならない');

    // 完了ページを再読み込みしても、二重に予約されない
    await page.reload();
    check((await remainingOf(targetId)) === 1, '再読み込みで二重に予約された');
    check(errors.length === 0, `コンソールエラー ${errors.join(' / ')}`);
  } finally {
    await close();
  }
}

// 3. 満席の枠に送ると、満席のメッセージが出る（選択肢にない枠を無理に送った場合）
{
  const fullId = wp('eval', "foreach(sly_get_week_schedule() as $d){foreach($d as $r){if('full'===$r['availability']['status']){echo $r['id'];exit;}}}").trim();
  const { page, close } = await openPage('/trial/');
  try {
    await page.evaluate((id) => {
      const select = document.querySelector('#reserve-lesson');
      select.add(new Option('満席の枠', id));
      select.value = id;
    }, fullId);
    await page.fill('#reserve-name', 'テスト用 花子');
    await page.fill('#reserve-email', 'hanako@example.com');
    await Promise.all([page.waitForNavigation(), page.click('.reserve-form button[type="submit"]')]);
    check((await page.locator('.reserve-notice--error').innerText()).includes('満席'), '満席の枠でエラーが出ない');
  } finally {
    await close();
  }
}

// 4. 静的書き出し用の設定のときは、フォームの代わりに案内が出る
wp('option', 'update', 'sly_static_mode', '1');
try {
  const { page, close } = await openPage('/trial/');
  try {
    check(await page.locator('.reserve-form').count() === 0, '静的モードなのにフォームが出ている');
    check((await page.locator('.reserve-static').innerText()).includes('Playground'), '静的モードの案内がない');
  } finally {
    await close();
  }
} finally {
  wp('option', 'update', 'sly_static_mode', '0');
}

// 後片付け（テスト用の予約を消し、サンプルを戻す）
wp('eval-file', 'wp-content/themes/sol-y-luna/sample-content/seed.php');

console.log('PASS reserve');
