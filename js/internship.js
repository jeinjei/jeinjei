/* ==========================================================================
   선교 인턴십 페이지 — 벤토 레이아웃 인터랙션 · 애니메이션
   (style-guide §5: 부드럽게 멈추는 움직임, 회전·튕김 없음, 동작 줄이기 존중)
   ========================================================================== */
(() => {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const hasGsap = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
  if (hasGsap) gsap.registerPlugin(ScrollTrigger);
  const anim = hasGsap && !reduce;

  /* ---------- 1. 운영 흐름: 스크롤하면 화면에 고정된 채 한 단계씩 옆으로 ---------- */
  const tabs = [...document.querySelectorAll('.ib-tab')];
  const steps = [...document.querySelectorAll('.ib-step')];
  const pinEl = document.querySelector('.ib-flow-pin');
  const bar = document.querySelector('.ib-flow-bar span');
  let cur = 0;
  let stepTl = null;
  let flowST = null;

  const showStep = (i, focus) => {
    if (i === cur) return;
    const prev = steps[cur];
    const next = steps[i];
    const dir = i > cur ? 1 : -1;
    cur = i;
    tabs.forEach((t, k) => {
      t.classList.toggle('is-active', k === i);
      t.setAttribute('aria-selected', String(k === i));
      t.tabIndex = k === i ? 0 : -1;
    });
    if (focus) tabs[i].focus();
    if (stepTl) stepTl.progress(1).kill();
    if (!anim) { prev.hidden = true; next.hidden = false; return; }
    // 이전 카드는 반대쪽으로 빠지고, 다음 카드가 옆에서 밀려 들어옴
    stepTl = gsap.timeline()
      .to(prev, { xPercent: -10 * dir, opacity: 0, duration: 0.3, ease: 'power2.in' })
      .add(() => { prev.hidden = true; gsap.set(prev, { clearProps: 'transform,opacity' }); next.hidden = false; })
      .fromTo(next, { xPercent: 12 * dir, opacity: 0 }, { xPercent: 0, opacity: 1, duration: 0.8, ease: 'expo.out' })
      .from(next.querySelector('.ib-step__img img'), { scale: 1.2, duration: 1.1, ease: 'expo.out' }, '<')
      .from(next.querySelectorAll('.ib-step__kicker, .ib-step__title, .ib-step__text p'), { x: 30 * dir, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.06 }, '<0.1')
      .from(next.querySelector('.ib-step__word'), { yPercent: 40, opacity: 0, duration: 0.8, ease: 'expo.out' }, '<0.05')
      .fromTo(next.querySelectorAll('.ib-step__dots li.on'), { '--fill': 0 }, { '--fill': 1, duration: 0.5, ease: 'power2.out', stagger: 0.08 }, '<0.1');
  };

  // 탭을 누르면: 고정 모드에서는 그 단계 위치로 스크롤, 아니면 바로 전환
  const goStep = (i, focus) => {
    if (flowST) {
      const n = steps.length;
      window.JNJ.scrollTo(flowST.start + (flowST.end - flowST.start) * (i / (n - 1)));
      if (focus) tabs[i].focus();
    } else {
      showStep(i, focus);
    }
  };
  tabs.forEach((t, i) => {
    t.addEventListener('click', () => goStep(i));
    t.addEventListener('keydown', (e) => {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
      e.preventDefault();
      goStep((cur + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length, true);
    });
  });

  // PC(충분히 넓고 높은 화면)에서만 고정 + 스크롤 전환. 모바일·태블릿은 네 단계를 세로로 모두 펼침
  const wideScreen = window.matchMedia('(min-width: 1024px) and (min-height: 680px)').matches;
  if (pinEl && anim && wideScreen) {
    const n = steps.length;
    pinEl.classList.add('is-pinned-mode');
    flowST = ScrollTrigger.create({
      trigger: pinEl,
      start: 'top 104px',
      // 한 단계당 화면 높이의 약 115%만큼 스크롤해야 넘어감 (너무 빨리 지나가지 않도록)
      end: () => `+=${Math.round(window.innerHeight * 1.15 * (n - 1))}`,
      pin: true,
      anticipatePin: 1,
      onUpdate: (self) => {
        // 가장 가까운 단계를 보여줌 — 절반 이상 스크롤해야 다음 단계로 넘어감
        showStep(Math.min(n - 1, Math.round(self.progress * (n - 1))));
        if (bar) bar.style.transform = `scaleX(${self.progress})`;
      },
    });

    // 스크롤을 멈추면 가장 가까운 단계 위치로 부드럽게 자리 잡기
    // (사이트의 부드러운 스크롤(Lenis)과 충돌하지 않도록 같은 스크롤 함수로 이동)
    let snapping = false;
    ScrollTrigger.addEventListener('scrollEnd', () => {
      if (!flowST || snapping) return;
      const y = window.scrollY;
      if (y <= flowST.start + 2 || y >= flowST.end - 2) return; // 구간 밖이나 양 끝이면 그대로
      const p = (y - flowST.start) / (flowST.end - flowST.start);
      const target = flowST.start + (flowST.end - flowST.start) * (Math.round(p * (n - 1)) / (n - 1));
      if (Math.abs(target - y) < 6) return;
      snapping = true;
      window.JNJ.scrollTo(target);
      setTimeout(() => { snapping = false; }, 1300);
    });
  } else if (pinEl && !wideScreen) {
    pinEl.classList.add('is-stacked');
    steps.forEach((s) => { s.hidden = false; });
  }

  /* ---------- 2. 협력 기관 카드: 끌어서 넘기기 + DRAG 커서 ---------- */
  const rail = document.querySelector('.ib-rail');
  const drag = document.querySelector('.ib-drag');
  if (rail) {
    let down = false, moved = false, startX = 0, startLeft = 0, vx = 0, lastX = 0, raf = null;
    rail.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse') return; // 터치는 기본 스크롤 사용
      down = true; moved = false; startX = lastX = e.clientX; startLeft = rail.scrollLeft; vx = 0;
      cancelAnimationFrame(raf);
    });
    window.addEventListener('pointermove', (e) => {
      if (!down) return;
      const dx = e.clientX - startX;
      if (Math.abs(dx) > 4) { moved = true; rail.classList.add('is-dragging'); }
      vx = e.clientX - lastX; lastX = e.clientX;
      rail.scrollLeft = startLeft - dx;
    });
    window.addEventListener('pointerup', () => {
      if (!down) return;
      down = false;
      rail.classList.remove('is-dragging');
      // 손을 뗀 뒤 부드럽게 미끄러지기
      const glide = () => { vx *= 0.92; rail.scrollLeft -= vx; if (Math.abs(vx) > 0.5 && !reduce) raf = requestAnimationFrame(glide); };
      if (moved && !reduce) glide();
    });
    rail.addEventListener('click', (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
    rail.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') rail.scrollBy({ left: 260, behavior: reduce ? 'auto' : 'smooth' });
      if (e.key === 'ArrowLeft') rail.scrollBy({ left: -260, behavior: reduce ? 'auto' : 'smooth' });
    });
    if (fine && drag) {
      let x = 0, y = 0, cx = 0, cy = 0, loop = null;
      const follow = () => { cx += (x - cx) * 0.18; cy += (y - cy) * 0.18; drag.style.left = `${cx}px`; drag.style.top = `${cy}px`; loop = requestAnimationFrame(follow); };
      rail.addEventListener('mouseenter', (e) => { cx = x = e.clientX; cy = y = e.clientY; drag.classList.add('is-on'); if (!loop) follow(); });
      rail.addEventListener('mousemove', (e) => {
        x = e.clientX; y = e.clientY;
        drag.classList.toggle('is-on', !e.target.closest('a'));
      });
      rail.addEventListener('mouseleave', () => { drag.classList.remove('is-on'); cancelAnimationFrame(loop); loop = null; });
    }
  }

  /* ---------- 3. 자석처럼 따라오는 원형 버튼 ---------- */
  if (fine && !reduce) {
    document.querySelectorAll('.ib-magnet').forEach((el) => {
      el.addEventListener('mousemove', (e) => {
        const r = el.getBoundingClientRect();
        el.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.3}px, ${(e.clientY - r.top - r.height / 2) * 0.3}px)`;
      });
      el.addEventListener('mouseleave', () => { el.style.transform = ''; });
    });
  }

  if (!anim) return;
  const st = (trigger, start = 'top 82%') => ({ trigger, start, once: true });

  /* ---------- 4. 작은 라벨 알약: 살짝 커지며 나타나기 ---------- */
  gsap.utils.toArray('[data-ib="pop"]').forEach((el) => {
    gsap.from(el, { scale: 0.85, opacity: 0, duration: 0.8, ease: 'expo.out', scrollTrigger: st(el, 'top 88%') });
  });

  /* ---------- 5. 큰 제목: 줄마다 떠오르고, 밑줄이 그어지기 ---------- */
  gsap.utils.toArray('[data-ib="lines"]').forEach((el) => {
    el.innerHTML = el.innerHTML.split(/<br\s*\/?>/i).map((t) => `<span class="ts-line"><span>${t.trim()}</span></span>`).join('');
    const tl = gsap.timeline({ scrollTrigger: st(el, 'top 85%') });
    tl.from(el.querySelectorAll('.ts-line > span'), { yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.12 });
    const u = el.querySelectorAll('.ib-u');
    if (u.length) tl.fromTo(u, { '--u': 0 }, { '--u': 1, duration: 0.9, ease: 'power3.out' }, 0.6);
  });

  /* ---------- 6. 설명 문장: 위로 스며들기 ---------- */
  gsap.utils.toArray('[data-ib="up"]').forEach((el) => {
    gsap.from(el, { y: 32, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: st(el, 'top 88%') });
  });

  /* ---------- 7. 벤토 카드: 차례로 솟아오르고, 안의 사진은 천천히 줌아웃 ---------- */
  gsap.utils.toArray('[data-ib="bento"]').forEach((grid) => {
    const cards = grid.querySelectorAll('.ib-card, .ib-label');
    gsap.from(cards, { y: 60, opacity: 0, scale: 0.97, duration: 1.1, ease: 'expo.out', stagger: 0.08, scrollTrigger: st(grid) });
    grid.querySelectorAll('.ib-card img').forEach((img) => {
      gsap.from(img, { scale: 1.18, duration: 1.8, ease: 'expo.out', scrollTrigger: st(grid) });
    });
  });

  /* 소개 큰 카드: 반투명 글 상자가 흐림과 함께 들어오고, 사진은 스크롤에 따라 천천히 움직임 */
  const heroCard = document.querySelector('.ib-hero-card');
  if (heroCard) {
    gsap.from(heroCard.querySelector('.ib-glass'), { x: -40, opacity: 0, filter: 'blur(8px)', duration: 1.2, ease: 'expo.out', delay: 0.3, scrollTrigger: st(heroCard) });
    gsap.from(heroCard.querySelector('.ib-round--lg'), { scale: 0.5, opacity: 0, duration: 0.9, ease: 'expo.out', delay: 0.6, scrollTrigger: st(heroCard) });
    gsap.fromTo(heroCard.querySelector(':scope > img'), { yPercent: -4 }, { yPercent: 4, ease: 'none', scrollTrigger: { trigger: heroCard, start: 'top bottom', end: 'bottom top', scrub: true } });
  }

  /* ---------- 8. 가로 카드: 오른쪽에서 줄지어 들어오기 ---------- */
  if (rail) {
    gsap.from(rail.children, { x: 140, opacity: 0, duration: 1.2, ease: 'expo.out', stagger: 0.1, scrollTrigger: st(rail) });
    gsap.from(rail.querySelectorAll('.ib-badge:not(.ib-badge--plus)'), { scale: 0.6, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.12, delay: 0.5, scrollTrigger: st(rail) });
  }

  /* ---------- 9. 첫 흐름 카드 등장 ---------- */
  const first = document.querySelector('.ib-step.is-active');
  if (first) {
    gsap.timeline({ scrollTrigger: st(first) })
      .from(first.querySelector('.ib-step__img'), { clipPath: 'inset(100% 0 0 0 round 20px)', duration: 1.1, ease: 'power2.inOut' }, 0)
      .from(first.querySelector('.ib-step__word'), { yPercent: 50, opacity: 0, duration: 1, ease: 'expo.out' }, 0.3)
      .fromTo(first.querySelectorAll('.ib-step__dots li.on'), { '--fill': 0 }, { '--fill': 1, duration: 0.8, ease: 'power2.out' }, 0.5);
  }

  /* ---------- 10. 차별점: 이전 방식에 줄이 그어지고, 새 방식 칸이 채워지기 ---------- */
  const vs = document.querySelector('.ib-vs');
  if (vs) {
    gsap.timeline({ scrollTrigger: st(vs, 'top 78%') })
      .from(vs.querySelector('div:first-child b'), { textDecorationColor: 'rgba(107,114,128,0)', duration: 0.6 }, 0.4)
      .from(vs.querySelector('.ib-vs__arw'), { x: -20, opacity: 0, duration: 0.8, ease: 'expo.out' }, 0.6)
      .from(vs.querySelector('.on'), { clipPath: 'inset(0 100% 0 0 round 20px)', duration: 1, ease: 'power2.inOut' }, 0.8);
  }

  /* ---------- 11. 숫자: 0부터 올라가기 ---------- */
  document.querySelectorAll('[data-ib-count]').forEach((el) => {
    const obj = { v: 0 };
    const to = +el.dataset.ibCount;
    el.textContent = '0';
    gsap.to(obj, { v: to, duration: 1.6, ease: 'power2.out', onUpdate: () => (el.textContent = Math.round(obj.v)), scrollTrigger: st(el, 'top 85%') });
  });

  window.addEventListener('load', () => ScrollTrigger.refresh());
})();
