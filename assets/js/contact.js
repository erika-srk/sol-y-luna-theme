// お問い合わせフォーム：作品なので送信せず、デモである案内を出す。
const form = document.querySelector('.contact-form');

if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const notice = form.querySelector('.contact-form__notice');
    notice.textContent = 'このサイトはデモのため、お問い合わせは送信されません。';
  });
}
