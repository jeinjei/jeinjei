<?php
/**
 * J&J 소개 페이지 템플릿 — 고정 페이지 슬러그 'about'
 *
 * @package jnj-theme
 */

get_header();
?>
  <main id="main">
    <section class="sub-visual">
      <div class="sub-visual__bg" aria-hidden="true"><img src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?w=2000&q=75&auto=format&fit=crop" alt="" /></div>
      <div class="sub-visual__inner">
        <span class="overline hero__fade">About Us</span>
        <h1><span class="line"><span>J&amp;J 소개</span></span></h1>
        <ol class="breadcrumb hero__fade"><li><a href="<?php echo esc_url( jnj_link( 'home' ) ); ?>">홈</a></li><li>J&amp;J 소개</li></ol>
      </div>
    </section>

    <nav class="page-tabs" aria-label="소개 페이지 목차">
      <ul>
        <li><a href="#greeting" class="is-active">인사말</a></li>
        <li><a href="#vision">비전</a></li>
        <li><a href="#ministry">주요 사역</a></li>
        <li><a href="#history">연혁</a></li>
        <li><a href="#location">오시는 길</a></li>
      </ul>
    </nav>

    <!-- 인사말 -->
    <section class="section about-intro" id="greeting" aria-labelledby="greeting-title">
      <div class="container about-intro__grid">
        <div class="about-intro__text">
          <div data-anim="fade-up">
            <span class="overline">About J&amp;J</span>
            <h2 class="sec-title" id="greeting-title" style="margin-top:12px">한 사람의 곁에서 <br />시작했습니다.</h2>
          </div>
          <div class="about-intro__body" data-anim="fade-up">
            <p>J&amp;J의 시작은 거창한 계획이 아니었습니다. <br />한 사람과 밥을 먹고, 이야기를 듣고, <br />필요한 순간 곁에 있고, 다시 만나기로 약속하는 것. <br />그 작은 동행이 J&amp;J의 시작이었습니다.</p>
            <p>자립준비청년과 함께 걷기 시작한 길은 <br />고려인과 이주민 다음세대, 탈북민과 다문화 이웃, <br />작은 교회와 선교현장을 만나는 길로 이어지고 있습니다.</p>
            <p>우리는 누군가를 일방적으로 돕는 사람이 되기보다 <br />사람과 사람을 연결하고, 교회와 교회를 연결하고 <br />세대와 세대를 연결하는 공동체가 되기를 소망합니다.</p>
            <p>그래서 필요한 곳을 직접 찾아갑니다. <br />함께 식탁에 앉고, 아이들의 이름을 기억하고, <br />다시 찾아가 예배하며 관계를 이어갑니다.</p>
            <p>그리고 언젠가 우리가 함께했던 사람이 <br />또 다른 누군가의 곁에 서는 사람이 되기를 기다립니다.</p>
            <p class="about-intro__key">한 번의 지원보다 계속되는 관계를. <br />도움받는 사람에서 함께 세우는 사람으로.</p>
            <p>그 여정을 J&amp;J가 함께 걷겠습니다.</p>
          </div>
          <p class="about-intro__sign hand" data-anim="fade-up"><span class="about-intro__sign-en">JOURNEY &amp; JOINING</span>동행하고, 연결되고, 함께 세워가는 선교공동체 J&amp;J</p>
          <p class="about-intro__chair" data-anim="fade-up">이사장 <strong>조현진</strong></p>
        </div>

        <div class="about-intro__photos" aria-label="J&amp;J 사역 사진">
          <figure class="polaroid polaroid--1" data-anim="fade-up"><img src="https://images.unsplash.com/photo-1784120865596-20da2d200fef?w=900&q=80&auto=format&fit=crop" alt="풍경을 함께 바라보는 두 청년의 뒷모습" loading="lazy" /></figure>
          <figure class="polaroid polaroid--2" data-anim="fade-up"><img src="https://images.unsplash.com/photo-1764738130385-182c58353131?w=900&q=80&auto=format&fit=crop" alt="함께 모여 웃고 있는 아이들" loading="lazy" /></figure>
          <figure class="polaroid polaroid--3" data-anim="fade-up"><img src="https://images.unsplash.com/photo-1742659655740-4f352a66c6dd?w=900&q=80&auto=format&fit=crop" alt="두 손을 모아 기도하는 청년" loading="lazy" /></figure>
          <p class="about-intro__note hand" data-anim="fade-up">사람을 만나고 <br /><span>관계를 잇는 일,</span><br />그 길에 <br />J&amp;J가 함께합니다.<svg viewBox="0 0 120 16" aria-hidden="true"><path d="M3 13 C 40 6, 80 3, 117 2" /></svg></p>
        </div>
      </div>
    </section>

    <!-- 비전 -->
    <section class="vision2" id="vision" aria-labelledby="vision-title">
      <div class="vision2__bg" aria-hidden="true"><img src="https://images.unsplash.com/photo-1604223190546-a43e4c7f29d7?w=2400&q=75&auto=format&fit=crop" alt="" loading="lazy" /></div>
      <div class="container">
        <div class="vision2__head">
          <div data-anim="fade-up">
            <span class="overline">Vision <span class="overline__ko">| 우리의 비전</span></span>
            <h2 class="sec-title" id="vision-title" style="margin-top:12px">함께 걷는 사람이 <br />다시 누군가를 세우는 사람으로.</h2>
            <p class="sec-desc vision2__desc">J&amp;J가 꿈꾸는 변화는 도움을 주는 사람과 받는 사람을 나누는 데 있지 않습니다. <br />한 사람과 함께 걷고, 건강한 공동체와 연결하고, 그 사람이 자신의 자리에서 성장하여 <br />다시 다른 사람의 곁에 서는 것. 그 선순환을 만들어가는 것이 J&amp;J의 비전입니다.</p>
          </div>
          <p class="vision2__note hand" data-anim="fade-up">지금, 여기서 <br />누군가의 내일을 <br />함께 만드는 선교<svg viewBox="0 0 120 30" aria-hidden="true"><path d="M3 27 C 40 16, 80 8, 117 3" /></svg></p>
        </div>

        <div class="vision2__panel" data-anim="fade-up">
          <div class="vision2__values">
            <div class="v-item v-item--journey">
              <span class="v-item__icon" aria-hidden="true"><svg><use href="#i-footprints"/></svg></span>
              <span class="v-item__en">Journey</span>
              <h3 class="v-item__title">함께 걷습니다.</h3>
              <p class="v-item__desc">한 번의 만남으로 <br />끝내지 않고 삶의 시간과 <br />일상을 함께합니다.</p>
            </div>
            <div class="v-item v-item--joining">
              <span class="v-item__icon" aria-hidden="true"><svg><use href="#i-link"/></svg></span>
              <span class="v-item__en">Joining</span>
              <h3 class="v-item__title">서로 연결합니다.</h3>
              <p class="v-item__desc">사람과 사람, 세대와 세대, <br />교회와 교회, 필요한 현장과 <br />자원을 연결합니다.</p>
            </div>
            <div class="v-item v-item--growing">
              <span class="v-item__icon" aria-hidden="true"><svg><use href="#i-sprout"/></svg></span>
              <span class="v-item__en">Growing</span>
              <h3 class="v-item__title">함께 세웁니다.</h3>
              <p class="v-item__desc">자신의 은사와 가능성을 <br />발견하여 공동체를 <br />세우는 사람으로 <br />성장하도록 돕습니다.</p>
            </div>
            <div class="v-item v-item--sending">
              <span class="v-item__icon" aria-hidden="true"><svg><use href="#i-send"/></svg></span>
              <span class="v-item__en">Sending</span>
              <h3 class="v-item__title">다시 보냅니다.</h3>
              <p class="v-item__desc">J&amp;J 안에 머무르게 하는 것이 <br />목적이 아닙니다. 각자의 <br />교회와 학교, 일터와 선교 현장에 <br />다시 보냅니다.</p>
            </div>
          </div>
          <ol class="v-flow" aria-label="J&amp;J가 일하는 방식"><li class="v-flow__step v-flow__step--journey"><svg aria-hidden="true"><use href="#i-map-pin"/></svg><span>찾아갑니다</span></li><li class="v-flow__step v-flow__step--journey"><svg aria-hidden="true"><use href="#i-users"/></svg><span>만납니다</span></li><li class="v-flow__step v-flow__step--joining"><svg aria-hidden="true"><use href="#i-heart"/></svg><span>동행합니다</span></li><li class="v-flow__step v-flow__step--joining"><svg aria-hidden="true"><use href="#i-link"/></svg><span>연결합니다</span></li><li class="v-flow__step v-flow__step--growing"><svg aria-hidden="true"><use href="#i-sprout"/></svg><span>함께 세웁니다</span></li><li class="v-flow__step v-flow__step--sending"><svg aria-hidden="true"><use href="#i-send"/></svg><span>다시 보냅니다</span></li></ol>
        </div>
      </div>
    </section>

    <!-- 주요 사역 -->
    <section class="section section--subtle" id="ministry" aria-labelledby="ministry-title">
      <div class="container">
        <div class="sec-head" data-anim="fade-up">
          <span class="overline">Our Ministry</span>
          <h2 class="sec-title" id="ministry-title" style="margin-top:12px">주요 사역</h2>
          <p class="ministry2__lead">찾아가고, 만나고, 연결하고, 함께 세워갑니다.</p>
          <p class="sec-desc" style="margin-top:12px">제이앤제이는 자립준비청년과 이주민 다음세대의 삶에 동행하며, <br />사람과 사람, 교회와 선교현장을 연결하는 선교공동체입니다.</p>
        </div>
        <div class="ministry2" data-anim="stagger">
          <article class="mc mc--blue">
            <div class="mc__thumb"><img src="https://images.unsplash.com/photo-1765582870011-ff3cfdb06700?w=900&q=80&auto=format&fit=crop" alt="둘러앉아 함께 식사하는 청년들" loading="lazy" /></div>
            <div class="mc__body">
              <div class="mc__head">
                <span class="mc__icon" aria-hidden="true"><svg><use href="#i-users"/></svg></span>
                <div>
                  <span class="mc__no">01</span>
                  <h3 class="mc__title">자립준비청년 동행</h3>
                </div>
              </div>
              <p class="mc__tag">혼자 서야 하는 순간, 함께 걷습니다.</p>
              <p class="mc__desc">보호 종료 이후 새로운 삶을 시작하는 청년들과 지속적인 관계를 맺으며 건강한 자립과 성장을 함께합니다.</p>
              <ul class="mc__list"><li><svg aria-hidden="true"><use href="#i-users"/></svg>정기모임 · 식탁교제</li><li><svg aria-hidden="true"><use href="#i-graduation-cap"/></svg>학업 · 진로 · 취업 멘토링</li><li><svg aria-hidden="true"><use href="#i-house"/></svg>생활 · 자립 과정 동행</li><li><svg aria-hidden="true"><use href="#i-heart"/></svg>후원자 · 신앙공동체 연결</li></ul>
              <a href="<?php echo esc_url( jnj_link( 'news', array( 'category' => '자립준비청년' ) ) ); ?>" class="mc__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            </div>
          </article>
          <article class="mc mc--pink">
            <div class="mc__thumb"><img src="https://images.unsplash.com/photo-1786293424429-c181dea1d5f3?w=900&q=80&auto=format&fit=crop" alt="선생님과 함께 그림책을 보는 아이들" loading="lazy" /></div>
            <div class="mc__body">
              <div class="mc__head">
                <span class="mc__icon" aria-hidden="true"><svg><use href="#i-heart"/></svg></span>
                <div>
                  <span class="mc__no">02</span>
                  <h3 class="mc__title">고려인 · 이주민 다음세대</h3>
                </div>
              </div>
              <p class="mc__tag">아이들의 이름을 기억하고, 다시 찾아갑니다.</p>
              <p class="mc__desc">고려인과 이주배경 아동·청소년이 믿음 안에서 성장하고 다음세대를 다시 세우는 사람으로 자라도록 함께합니다.</p>
              <ul class="mc__list"><li><svg aria-hidden="true"><use href="#i-book-open"/></svg>연합예배 · 신앙교육</li><li><svg aria-hidden="true"><use href="#i-users"/></svg>말씀암송 · 소그룹</li><li><svg aria-hidden="true"><use href="#i-star"/></svg>문화체험 · 캠프</li><li><svg aria-hidden="true"><use href="#i-sprout"/></svg>청소년 · 대학생 예비교사 세움</li></ul>
              <a href="<?php echo esc_url( jnj_link( 'news', array( 'category' => '고려인 · 이주민 다음세대' ) ) ); ?>" class="mc__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            </div>
          </article>
          <article class="mc mc--green">
            <div class="mc__thumb"><img src="https://images.unsplash.com/photo-1670272506160-bdf0c7a45d2b?w=900&q=80&auto=format&fit=crop" alt="서로 다른 배경의 이웃들이 함께 이야기하는 모습" loading="lazy" /></div>
            <div class="mc__body">
              <div class="mc__head">
                <span class="mc__icon" aria-hidden="true"><svg><use href="#i-globe"/></svg></span>
                <div>
                  <span class="mc__no">03</span>
                  <h3 class="mc__title">탈북민 · 다문화 공동체</h3>
                </div>
              </div>
              <p class="mc__tag">도움받던 사람이 다시 누군가를 섬기도록 세워갑니다.</p>
              <p class="mc__desc">탈북민과 이주민, 한국인이 서로의 이야기를 나누고 함께 살아가는 이웃과 동역자가 되도록 만남의 장을 만듭니다.</p>
              <ul class="mc__list"><li><svg aria-hidden="true"><use href="#i-users"/></svg>탈북민 · 이주민 · 한국인 교류</li><li><svg aria-hidden="true"><use href="#i-utensils"/></svg>식탁공동체</li><li><svg aria-hidden="true"><use href="#i-message-circle"/></svg>공감토크 · 문화교류</li><li><svg aria-hidden="true"><use href="#i-heart"/></svg>다문화 아웃리치</li></ul>
              <a href="<?php echo esc_url( jnj_link( 'news', array( 'category' => '탈북민 · 다문화 공동체' ) ) ); ?>" class="mc__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            </div>
          </article>
          <article class="mc mc--purple">
            <div class="mc__thumb"><img src="https://images.unsplash.com/photo-1622598453695-4fbaf151aadc?w=900&q=80&auto=format&fit=crop" alt="손을 들고 함께 예배하는 회중" loading="lazy" /></div>
            <div class="mc__body">
              <div class="mc__head">
                <span class="mc__icon" aria-hidden="true"><svg><use href="#i-church"/></svg></span>
                <div>
                  <span class="mc__no">04</span>
                  <h3 class="mc__title">교회 · 선교현장 동역</h3>
                </div>
              </div>
              <p class="mc__tag">필요한 곳을 찾아가 함께 세웁니다.</p>
              <p class="mc__desc">작은 교회와 이주민 교회, 다음세대 선교현장을 찾아가 필요한 사람과 자원, 교회와 사역을 연결합니다.</p>
              <ul class="mc__list"><li><svg aria-hidden="true"><use href="#i-church"/></svg>교회 · 선교현장 방문</li><li><svg aria-hidden="true"><use href="#i-book-open"/></svg>다음세대 예배 · 교육 지원</li><li><svg aria-hidden="true"><use href="#i-graduation-cap"/></svg>교사 · 사역자 훈련과 리트릿</li><li><svg aria-hidden="true"><use href="#i-link"/></svg>한국교회와 선교현장 연결</li></ul>
              <a href="<?php echo esc_url( jnj_link( 'news' ) ); ?>" class="mc__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 연혁 -->
    <section class="section" id="history" aria-labelledby="history-title">
      <div class="container">
        <div class="sec-head" data-anim="fade-up">
          <span class="overline">History <span class="overline__ko">| 걸어온 길</span></span>
          <h2 class="sec-title" id="history-title">작은 만남이 길이 되었습니다.</h2>
          <p class="sec-desc">J&amp;J의 연혁은 행사의 기록보다 사람을 만나고 관계가 이어져 온 이야기입니다.</p>
        </div>
        <div class="timeline">
          <div class="tl-year" data-anim="fade-up">
            <h3>2024</h3>
            <ul>
              <li class="tl-item">
                <span class="tl-item__stage">Starting</span>
                <strong class="tl-item__title">작은 필요에서 시작하다</strong>
                <p>도움이 필요한 이웃과 선교현장을 만나며 J&amp;J의 첫걸음을 시작했습니다.</p><p>사람과 현장을 연결하는 작은 시도와 함께 자립준비청년이 제작에 참여한 J&amp;J 홈페이지를 만들고 앞으로의 사역 방향을 고민하기 시작했습니다.</p>
              </li>
            </ul>
          </div>
          <div class="tl-year" data-anim="fade-up">
            <h3>2025</h3>
            <ul>
              <li class="tl-item">
                <span class="tl-item__stage">Journey</span>
                <strong class="tl-item__title">사람들의 삶으로 들어가다</strong>
                <p>자립준비청년과 정기적으로 만나며 식탁과 문화활동, 여행과 삶의 이야기를 나누는 관계 중심의 동행을 본격화했습니다.</p><p>탈북민과 한국인, 이주민이 함께하는 선교현장을 만나면서 J&amp;J의 사역도 점차 확장되었습니다.</p>
              </li>
            </ul>
          </div>
          <div class="tl-year" data-anim="fade-up">
            <h3>2026</h3>
            <ul>
              <li class="tl-item">
                <span class="tl-item__stage">Joining</span>
                <strong class="tl-item__title">사람과 사람, 교회와 현장을 연결하다</strong>
                <p>자립준비청년과의 동행을 이어가는 동시에 고려인·이주민 다음세대, 이주민 교회와 한국교회, 사역자와 선교현장을 연결하는 사역으로 확장했습니다.</p><p>현장에서 만난 인재와 이들의 성장을 도울 전문기관을 연결하는 일도 시작했습니다.</p>
              </li>
              <li class="tl-item">
                <span class="tl-item__stage">Growing</span>
                <strong class="tl-item__title">다음세대를 세우다</strong>
                <p>청소년과 대학생이 예배의 참여자에서 예비교사와 섬김의 사람으로 성장하도록 돕고, 교회와 사역자가 지속적으로 다음세대를 세울 수 있도록 함께하고 있습니다.</p><p>자립준비청년이 직접 J&amp;J 홈페이지를 리뉴얼하며, 도움받는 사람에서 함께 세우는 사람으로 자라가고 있습니다.</p>
              </li>
            </ul>
          </div>
          <div class="tl-year tl-year--next" data-anim="fade-up">
            <h3>NEXT</h3>
            <ul>
              <li class="tl-item">
                <span class="tl-item__stage">Sending</span>
                <strong class="tl-item__title">함께 걸었던 사람이 다시 누군가의 곁으로</strong>
                <p>J&amp;J가 꿈꾸는 다음 이야기는 더 많은 사업을 만드는 것이 아닙니다.</p><p>함께 걸었던 청년과 다음세대가 또 다른 누군가의 곁에 서고, 연결된 교회가 또 다른 선교현장을 섬기며, 동행이 또 다른 동행을 낳는 선교공동체가 되는 것입니다.</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- 오시는 길 -->
    <section class="section section--subtle" id="location" aria-labelledby="location-title">
      <div class="container">
        <div class="sec-head" data-anim="fade-up">
          <span class="overline">Location</span>
          <h2 class="sec-title" id="location-title">오시는 길</h2>
        </div>
        <div class="location" data-anim="fade-up">
          <div class="map">
            <iframe src="https://maps.google.com/maps?q=%EC%84%9C%EC%9A%B8%20%EA%B0%95%EB%82%A8%EA%B5%AC%20%EB%82%A8%EB%B6%80%EC%88%9C%ED%99%98%EB%A1%9C%202621&z=16&output=embed" title="제이앤제이 위치 지도" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
          <ul class="contact-list" id="contact-list">
            <li><svg aria-hidden="true"><use href="#i-map-pin"/></svg><div><strong>주소</strong><span data-org="address"></span></div></li>
            <li><svg aria-hidden="true"><use href="#i-phone"/></svg><div><strong>대표전화</strong><span data-org="tel"></span></div></li>
            <li><svg aria-hidden="true"><use href="#i-mail"/></svg><div><strong>이메일</strong><span data-org="email"></span></div></li>
            <li><svg aria-hidden="true"><use href="#i-calendar-heart"/></svg><div><strong>운영 시간</strong><span data-org="hours"></span></div></li>
          </ul>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
