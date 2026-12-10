/* ==========================================================================
   재능동행 페이지 전용 애니메이션 (style-guide §5 — 부드럽고 차분한 모션)
   ========================================================================== */
(() => {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
  gsap.registerPlugin(ScrollTrigger);
  const mobile = window.matchMedia('(max-width: 767px)').matches;

  /* 1. 소개 제목: 줄마다 아래에서 떠오르기 */
  const title = document.querySelector('.ts-intro__title');
  if (title) {
    title.innerHTML = title.innerHTML.split(/<br\s*\/?>/i)
      .map((t) => `<span class="ts-line"><span>${t.trim()}</span></span>`).join('');
    gsap.from(title.querySelectorAll('.ts-line > span'), {
      yPercent: 110, duration: 1.2, ease: 'expo.out', stagger: 0.12,
      scrollTrigger: { trigger: title, start: 'top 85%', once: true },
    });
  }

  /* 2. 가운데 사진: 살짝 작게 시작해 커지며 나타나고, 태그 줄은 양옆에서 스며들기 */
  const stage = document.querySelector('.ts-stage');
  if (stage) {
    gsap.timeline({ scrollTrigger: { trigger: stage, start: 'top 80%', once: true } })
      .from('.ts-stage__img', { scale: 0.82, opacity: 0, duration: 1.2, ease: 'expo.out' }, 0)
      .from('.ts-stage__chips', { opacity: 0, x: mobile ? 0 : 60, duration: 1.4, ease: 'expo.out' }, 0.3);
    gsap.fromTo('.ts-stage__img img', { scale: 1.15 }, {
      scale: 1, ease: 'none',
      scrollTrigger: { trigger: stage, start: 'top bottom', end: 'bottom top', scrub: true },
    });
  }

  /* 3. 큰 배너: 가운데에서 펼쳐지듯 열리고, Talent → Connect → Journey 순서로 등장 */
  const banner = document.querySelector('.ts-banner__box');
  if (banner) {
    gsap.timeline({ scrollTrigger: { trigger: banner, start: 'top 80%', once: true } })
      .from(banner, { clipPath: 'inset(12% 18% round 32px)', duration: 1.3, ease: 'power2.inOut' }, 0)
      .from(banner.querySelectorAll('.ts-banner__term strong'), { yPercent: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.25 }, 0.6)
      .from(banner.querySelectorAll('.ts-banner__formula i'), { scale: 0, opacity: 0, duration: 0.6, ease: 'power3.out', stagger: 0.25 }, 0.85)
      .from(banner.querySelectorAll('.ts-banner__term span'), { y: 16, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.25 }, 1.1);
    gsap.fromTo(banner.querySelector('img'), { scale: 1.2, yPercent: -6 }, {
      scale: 1.05, yPercent: 6, ease: 'none',
      scrollTrigger: { trigger: banner, start: 'top bottom', end: 'bottom top', scrub: true },
    });
  }

  /* 4. 강조 문장: 사진 알약이 열리고, 강조 단어에 색이 차오르기 */
  const statement = document.querySelector('.ts-statement__text');
  if (statement) {
    gsap.timeline({ scrollTrigger: { trigger: statement, start: 'top 75%', once: true } })
      .from(statement.querySelectorAll('.ts-pill'), { width: 0, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.2 }, 0.3);
    gsap.fromTo(statement.querySelectorAll('em'), { color: '#9CA3AF' }, {
      color: '#184CB3', stagger: 0.3, ease: 'none',
      scrollTrigger: { trigger: statement, start: 'top 80%', end: 'bottom 45%', scrub: true },
    });
  }

  /* 5. 물결선: 스크롤에 따라 그려지기 */
  const wave = document.querySelector('.ts-wave path');
  if (wave) {
    const len = wave.getTotalLength();
    gsap.set(wave, { strokeDasharray: len, strokeDashoffset: len });
    gsap.to(wave, {
      strokeDashoffset: 0, ease: 'none',
      scrollTrigger: { trigger: '.ts-programs', start: 'top 70%', end: 'bottom 70%', scrub: true },
    });
  }

  /* 6. 프로그램: 사진은 아래에서 위로 열리고, 글은 옆에서 들어오기 */
  document.querySelectorAll('.ts-prog').forEach((prog) => {
    const rev = prog.classList.contains('ts-prog--rev');
    const media = prog.querySelector('.ts-prog__media');
    gsap.timeline({ scrollTrigger: { trigger: prog, start: 'top 78%', once: true } })
      .from(media, { clipPath: 'inset(100% 0 0 0 round 20px)', duration: 1.2, ease: 'power2.inOut' }, 0)
      .from(media.querySelector('img'), { scale: 1.25, duration: 1.6, ease: 'expo.out' }, 0)
      .from(prog.querySelector('.ts-prog__no'), { opacity: 0, y: 20, duration: 0.8, ease: 'expo.out' }, 0.2)
      .from(prog.querySelector('.ts-prog__title'), { opacity: 0, x: mobile ? 0 : (rev ? 40 : -40), y: mobile ? 24 : 0, duration: 1, ease: 'expo.out' }, 0.3)
      .from(prog.querySelectorAll('.ts-prog__desc, .ts-field__desc, .ts-facts > div'), { opacity: 0, y: 24, duration: 1, ease: 'expo.out', stagger: 0.08 }, 0.45)
      .from(media.querySelector('figcaption'), { opacity: 0, y: -10, duration: 0.8, ease: 'expo.out' }, 0.9);
  });

  /* 7. 실행 계획: 카드 위 색 선이 왼쪽부터 그어지기 */
  document.querySelectorAll('.ts-plan__steps li').forEach((li, i) => {
    gsap.from(li, {
      '--line': 0, duration: 1, ease: 'power2.out', delay: 0.3 + i * 0.15,
      scrollTrigger: { trigger: li, start: 'top 85%', once: true },
    });
  });

  window.addEventListener('load', () => ScrollTrigger.refresh());
})();
