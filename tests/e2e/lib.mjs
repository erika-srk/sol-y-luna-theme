// 画面テストの共通部品。パソコンの Chrome でローカルのサイトを開く。
import { chromium } from 'playwright-core';

export const BASE_URL = process.env.SLY_BASE_URL || 'http://localhost:8881';

/**
 * ページを開いて、コンソールエラーを集める。
 * @param {string} path 例: '/lesson/'
 * @param {{width?: number, timeOfDay?: string, javaScriptEnabled?: boolean}} opts
 *   timeOfDay は 'HH:MM'。指定すると端末の時刻をその時間に固定する。
 */
export async function openPage(path, opts = {}) {
  const width = opts.width ?? 1440;
  const browser = await chromium.launch({ channel: 'chrome' });
  const context = await browser.newContext({
    viewport: { width, height: 900 },
    javaScriptEnabled: opts.javaScriptEnabled ?? true,
  });
  const page = await context.newPage();
  const errors = [];
  page.on('console', (msg) => { if (msg.type() === 'error') errors.push(msg.text()); });
  page.on('pageerror', (err) => errors.push(err.message));

  if (opts.timeOfDay) {
    const [h, m] = opts.timeOfDay.split(':').map(Number);
    const d = new Date();
    d.setHours(h, m, 0, 0);
    await page.clock.setFixedTime(d);
  }

  const response = await page.goto(BASE_URL + path, { waitUntil: 'networkidle' });
  return {
    page,
    errors,
    status: response ? response.status() : 0,
    close: () => browser.close(),
  };
}

/** 横スクロールが出ていないか。 */
export async function hasNoHorizontalScroll(page) {
  return page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth);
}

/** 条件を確かめて、だめならテストを止める。 */
export function check(condition, message) {
  if (!condition) {
    console.error('NG  ' + message);
    process.exitCode = 1;
    throw new Error(message);
  }
}
