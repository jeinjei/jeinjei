/* 단체 정보 채우기 (config.js의 org 값) — J&J 소개 · 함께하기 */
(() => {
  const org = (window.JNJ_CONFIG || {}).org || {};
  document.querySelectorAll('[data-org]').forEach((el) => (el.textContent = org[el.dataset.org] || ''));

  // 함께하기 — 후원 계좌 목록 + 복사 버튼
  const list = document.getElementById('bank-list');
  if (!list) return;
  (org.accounts || []).forEach((a) => {
    const li = document.createElement('li');
    li.innerHTML = '<span class="bank__name"></span><strong class="bank__no"></strong><span class="bank__holder"></span><button type="button" class="btn btn--ghost btn--s">계좌번호 복사</button>';
    li.querySelector('.bank__name').textContent = a.bank;
    li.querySelector('.bank__no').textContent = a.number;
    li.querySelector('.bank__holder').textContent = `예금주 ${org.accountHolder}`;
    const btn = li.querySelector('button');
    btn.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(a.number); btn.textContent = '복사했습니다'; }
      catch (e) { btn.textContent = '복사 실패 — 직접 입력해 주세요'; }
      setTimeout(() => (btn.textContent = '계좌번호 복사'), 2000);
    });
    list.appendChild(li);
  });
})();
