// Sol / Luna の切り替えスイッチ。
// 時間帯そのものは <head> の小さなスクリプトが先に決めている（ちらつき防止）。ここではスイッチだけ受け持つ。
const root = document.documentElement;
const group = document.querySelector('.time-switch');

if (group) {
  const buttons = group.querySelectorAll('button[data-time]');

  const sync = () => {
    const now = root.getAttribute('data-time');
    buttons.forEach((btn) => btn.setAttribute('aria-pressed', String(btn.dataset.time === now)));
  };

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      root.setAttribute('data-time', btn.dataset.time);
      try {
        localStorage.setItem('sly-time', btn.dataset.time);
      } catch (e) {
        // 保存できない環境（プライベートモードなど）では、このページを見ている間だけ切り替える
      }
      sync();
    });
  });

  group.hidden = false; // JavaScript が動くときだけスイッチを見せる
  sync();
}
