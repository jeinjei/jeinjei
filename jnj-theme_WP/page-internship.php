<?php
/**
 * 선교 인턴십 페이지 템플릿 — 고정 페이지 슬러그 'internship'
 *
 * @package jnj-theme
 */

get_header();
?>
  <main id="main">
    <section class="sub-visual">
      <div class="sub-visual__bg" aria-hidden="true"><img src="https://images.unsplash.com/photo-1715741281686-61eeaf709de7?w=2000&q=75&auto=format&fit=crop" alt="" /></div>
      <div class="sub-visual__inner">
        <span class="overline hero__fade">Mission Internship</span>
        <h1><span class="line"><span>선교 인턴십</span></span></h1>
        <ol class="breadcrumb hero__fade"><li><a href="<?php echo esc_url( jnj_link( 'home' ) ); ?>">홈</a></li><li>선교 인턴십</li></ol>
      </div>
    </section>

    <div class="ib">
    <!-- 1. 소개 -->
    <section class="ib-sec" aria-labelledby="ib-title">
      <div class="container">
        <div class="ib-head">
          <p class="ib-kicker" data-ib="pop">J&amp;J 선교 인턴십 프로젝트 <a href="#ib-flow" class="ib-chip ib-chip--dark">운영 흐름</a></p>
          <h2 class="ib-title" id="ib-title" data-ib="lines">신학생이 <span class="ib-u">현장</span>에서 <br />선교 동역자로 자라도록.</h2>
          <p class="ib-sub" data-ib="up">신학생이 고려인 교회 현장에서 실제 사역을 경험하고, 지속적인 디아스포라 선교 동역자로 성장하도록 돕는 교육·현장 연결 사역입니다.</p>
        </div>

        <div class="ib-bento" data-ib="bento">
          <div class="ib-bento__col ib-bento__col--wide">
            <div class="ib-label"><span class="ib-chip">About 선교 인턴십</span><a href="#ib-why" class="ib-round ib-round--sm" aria-label="차별점 보기"><svg class="ib-ne" aria-hidden="true"><use href="#i-arrow-up"/></svg></a></div>
            <article class="ib-card ib-card--img ib-hero-card">
              <img src="https://images.unsplash.com/photo-1527821468487-b724210d296a?w=1400&q=80&auto=format&fit=crop" alt="함께 뛰노는 아이들" />
              <div class="ib-glass">
                <strong>현장에서 배우는 <br />선교 교육</strong>
                <p>교실을 넘어 고려인 교회 현장에서 예배와 교육, 찬양과 교사훈련에 함께합니다.</p>
                <a href="#ib-flow" class="ib-chip ib-chip--light">자세히 <svg class="ib-ne" aria-hidden="true"><use href="#i-arrow-up"/></svg></a>
              </div>
              <a href="#ib-flow" class="ib-round ib-round--lg ib-magnet" aria-label="운영 흐름 보기"><svg class="ib-ne" aria-hidden="true"><use href="#i-arrow-up"/></svg></a>
            </article>
          </div>
          <div class="ib-bento__col">
            <div class="ib-label"><span class="ib-chip">Our partners</span></div>
            <article class="ib-card ib-card--white ib-center-card">
              <strong>네 기관이 <br />함께 세웁니다.</strong>
              <p>J&amp;J, 횃불재단, 횃불트리니티신학대학원, 고려인 교회가 각자의 자리를 맡습니다.</p>
              <a href="#ib-partners" class="ib-pill">협력 구조 <span class="ib-pill__dot"><svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span></a>
            </article>
          </div>
          <div class="ib-bento__col">
            <div class="ib-label"><span class="ib-chip">Our field</span><a href="#ib-pilot" class="ib-link">시범 운영</a></div>
            <article class="ib-card ib-card--white ib-loop-card">
              <figure><img src="https://images.unsplash.com/photo-1663162550932-f67b561e656f?w=700&q=80&auto=format&fit=crop" alt="성경을 함께 읽는 신학생" loading="lazy" /><span class="ib-chip ib-chip--light">디아스포라 선교</span></figure>
              <strong>지속적인 동역.</strong>
              <p>인턴십에서 캠프로, 캠프에서 지역교회로.</p>
            </article>
          </div>
        </div>
        <div class="ib-center" data-ib="pop"><a href="#ib-partners" class="ib-chip ib-chip--dark">자세히 보기</a></div>
      </div>
    </section>

    <!-- 2. 협력 구조 -->
    <section class="ib-sec" id="ib-partners" aria-labelledby="ib-partners-title">
      <div class="container">
        <div class="ib-head">
          <span class="ib-chip" data-ib="pop">partners</span>
          <h2 class="ib-title ib-title--md" id="ib-partners-title" data-ib="lines">각자의 자리에서 <br />함께 세우는 협력 구조.</h2>
        </div>
      </div>
      <div class="ib-rail-wrap">
        <div class="ib-rail" data-ib="rail" tabindex="0" aria-label="협력 기관 (옆으로 넘겨 보기)">
          <article class="ib-card ib-card--white ib-feature">
            <figure class="ib-feature__img"><img src="https://images.unsplash.com/photo-1663162550938-60f70fab5d31?w=900&q=80&auto=format&fit=crop" alt="함께 걷는 청년들" loading="lazy" /></figure>
            <div class="ib-feature__body">
              <div class="ib-badges">
                <span class="ib-badge"><svg aria-hidden="true"><use href="#i-calendar-heart"/></svg></span>
                <span class="ib-badge"><b>학기 중</b><small>기획·운영</small></span>
                <span class="ib-badge ib-badge--plus" aria-hidden="true">+</span>
              </div>
              <h3>J&amp;J</h3>
              <p>학기 중 인턴십을 기획하고 운영하는 주체입니다. 사람과 교회를 잇고 현장실습을 설계합니다.</p>
              <a href="#ib-flow" class="ib-more">운영 흐름 더 보기 <span class="ib-round ib-round--dark ib-magnet"><svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span></a>
            </div>
          </article>
          <article class="ib-tall">
            <img src="https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?w=700&q=80&auto=format&fit=crop" alt="" loading="lazy" />
            <span class="ib-chip ib-chip--glass">MOU 준비 중</span>
            <div class="ib-tall__body"><h3>횃불재단</h3><p>고려인 교회 목회자 연결 · 현장 상황 파악 · 방학 중 디아스포라 캠프 운영</p></div>
          </article>
          <article class="ib-tall">
            <img src="https://images.unsplash.com/photo-1728206313441-281ef4ea5d62?w=700&q=80&auto=format&fit=crop" alt="" loading="lazy" />
            <span class="ib-chip ib-chip--glass">협의 예정</span>
            <div class="ib-tall__body"><h3>횃불트리니티신학대학원</h3><p>신학생 모집 · 교육과정 협의 · 학사 운영 및 평가 검토</p></div>
          </article>
          <article class="ib-tall">
            <img src="https://images.unsplash.com/photo-1588075592405-d3d4f0846961?w=700&q=80&auto=format&fit=crop" alt="" loading="lazy" />
            <span class="ib-chip ib-chip--glass">현장</span>
            <div class="ib-tall__body"><h3>고려인 교회</h3><p>현장실습 기회 제공 · 목회자 지도 · 실제 사역 참여</p></div>
          </article>
        </div>
        <div class="ib-drag" aria-hidden="true">DRAG</div>
      </div>
      <div class="container">
        <p class="ib-note" data-ib="up">현재 횃불재단과는 MOU 체결에 필요한 서류를 확인하고 있습니다. 인턴십의 정규 교육과정 편성과 학점 인정은 횃불트리니티신학대학원과 협의할 예정입니다.</p>
      </div>
    </section>

    <!-- 3. 운영 흐름 -->
    <section class="ib-sec" id="ib-flow" aria-labelledby="ib-flow-title">
      <div class="container">
        <div class="ib-head">
          <span class="ib-chip" data-ib="pop">flow</span>
          <h2 class="ib-title ib-title--md" id="ib-flow-title" data-ib="lines">한 학기에서 <br />다음 학기까지.</h2>
          <p class="ib-sub" data-ib="up">학기 중 정기적인 현장 참여와 방학 중 캠프를 하나의 흐름으로 잇습니다.</p>
        </div>
        <div class="ib-flow-pin">
        <div class="ib-tabs" role="tablist" aria-label="운영 단계" data-ib="pop"><button type="button" role="tab" class="ib-chip ib-tab is-active" id="ib-tab-0" aria-selected="true" aria-controls="ib-step-0"><sup>01</sup>학기 전</button><button type="button" role="tab" class="ib-chip ib-tab" id="ib-tab-1" aria-selected="false" aria-controls="ib-step-1" tabindex="-1"><sup>02</sup>학기 중</button><button type="button" role="tab" class="ib-chip ib-tab" id="ib-tab-2" aria-selected="false" aria-controls="ib-step-2" tabindex="-1"><sup>03</sup>방학 중</button><button type="button" role="tab" class="ib-chip ib-tab" id="ib-tab-3" aria-selected="false" aria-controls="ib-step-3" tabindex="-1"><sup>04</sup>다음 학기</button></div>
        <div class="ib-flow-bar" aria-hidden="true"><span></span></div>
        <p class="ib-flow-hint">한 학기의 만남이 다음 학기의 동역으로 이어집니다.</p>
        <div class="ib-steps">
          <div class="ib-step is-active" id="ib-step-0" role="tabpanel" aria-labelledby="ib-tab-0">
            <article class="ib-card ib-card--white ib-step__main">
              <figure class="ib-step__img"><img src="https://images.unsplash.com/photo-1599950833329-ec730b714e38?w=800&q=80&auto=format&fit=crop" alt="" loading="lazy" /></figure>
              <div class="ib-step__text">
                <span class="ib-step__kicker">STEP 01 · 학기 전</span>
                <h3 class="ib-step__title">사역현장 연결</h3>
                <p>J&amp;J는 횃불재단과 함께 협력하며 고려인 교회 목회자와 현장 상황을 파악해 나갑니다. J&amp;J는 교회별 필요를 확인해 인턴 배치를 준비합니다.</p>
                <p class="ib-step__plan">고려인 교회 2~3곳과 신학생 5~20명 정도로 계획 중입니다. 인턴십 과정을 신청하는 신학생 인원에 따라 운영 규모가 달라질 수 있습니다.</p>
              </div>
            </article>
            <article class="ib-card ib-card--navy ib-step__big">
              <span class="ib-chip ib-chip--glass">교회별 필요 확인 · 인턴 배치 준비</span>
              <strong class="ib-step__word">연결</strong>
              <ol class="ib-step__dots" aria-hidden="true"><li class="on"></li><li class=""></li><li class=""></li><li class=""></li></ol>
            </article>
          </div>
          <div class="ib-step" id="ib-step-1" role="tabpanel" aria-labelledby="ib-tab-1" hidden>
            <article class="ib-card ib-card--white ib-step__main">
              <figure class="ib-step__img"><img src="https://images.unsplash.com/photo-1698827623362-f10eadf55a18?w=800&q=80&auto=format&fit=crop" alt="" loading="lazy" /></figure>
              <div class="ib-step__text">
                <span class="ib-step__kicker">STEP 02 · 학기 중</span>
                <h3 class="ib-step__title">정기 현장 사역</h3>
                <p>J&amp;J 선교 인턴십 신학생들이 고려인 교회를 정기적으로 방문해 예배, 말씀교육, 찬양, 교사훈련 등 필요한 사역에 참여합니다.</p>
              </div>
            </article>
            <article class="ib-card ib-card--navy ib-step__big">
              <span class="ib-chip ib-chip--glass">예배 · 말씀교육 · 찬양 · 교사훈련</span>
              <strong class="ib-step__word">참여</strong>
              <ol class="ib-step__dots" aria-hidden="true"><li class="on"></li><li class="on"></li><li class=""></li><li class=""></li></ol>
            </article>
          </div>
          <div class="ib-step" id="ib-step-2" role="tabpanel" aria-labelledby="ib-tab-2" hidden>
            <article class="ib-card ib-card--white ib-step__main">
              <figure class="ib-step__img"><img src="https://images.unsplash.com/photo-1638202951770-2240942c7d1c?w=800&q=80&auto=format&fit=crop" alt="" loading="lazy" /></figure>
              <div class="ib-step__text">
                <span class="ib-step__kicker">STEP 03 · 방학 중</span>
                <h3 class="ib-step__title">디아스포라 캠프</h3>
                <p>학기 중 고려인 선교에 관심을 갖게 된 신학생들이 횃불재단이 주관하는 횃불트리니티신학대학원 모듈 수업 과정, 디아스포라 캠프에 지원하도록 연결합니다.</p>
              </div>
            </article>
            <article class="ib-card ib-card--navy ib-step__big">
              <span class="ib-chip ib-chip--glass">횃불트리니티신학대학원 모듈 수업 과정</span>
              <strong class="ib-step__word">확장</strong>
              <ol class="ib-step__dots" aria-hidden="true"><li class="on"></li><li class="on"></li><li class="on"></li><li class=""></li></ol>
            </article>
          </div>
          <div class="ib-step" id="ib-step-3" role="tabpanel" aria-labelledby="ib-tab-3" hidden>
            <article class="ib-card ib-card--white ib-step__main">
              <figure class="ib-step__img"><img src="https://images.unsplash.com/photo-1502781252888-9143ba7f074e?w=800&q=80&auto=format&fit=crop" alt="" loading="lazy" /></figure>
              <div class="ib-step__text">
                <span class="ib-step__kicker">STEP 04 · 다음 학기</span>
                <h3 class="ib-step__title">지속적인 동역</h3>
                <p>인턴십과 캠프에서 맺은 관계를 지역교회 사역으로 이어가고, 다음 기수 인턴십 운영에도 그 경험을 반영합니다.</p>
              </div>
            </article>
            <article class="ib-card ib-card--navy ib-step__big">
              <span class="ib-chip ib-chip--glass">지역교회 사역 · 다음 기수에 경험 반영</span>
              <strong class="ib-step__word">동역</strong>
              <ol class="ib-step__dots" aria-hidden="true"><li class="on"></li><li class="on"></li><li class="on"></li><li class="on"></li></ol>
            </article>
          </div>
        </div>
        </div>
      </div>
    </section>

    <!-- 4. 차별점 -->
    <section class="ib-sec" id="ib-why" aria-labelledby="ib-why-title">
      <div class="container">
        <div class="ib-head">
          <span class="ib-chip" data-ib="pop">why</span>
          <h2 class="ib-title ib-title--md" id="ib-why-title" data-ib="lines">일회성 봉사가 아닌, <br /><span class="ib-u">하나의 흐름</span>으로.</h2>
        </div>
        <div class="ib-why" data-ib="bento">
          <article class="ib-card ib-card--white ib-why__compare">
            <span class="ib-chip">difference</span>
            <div class="ib-vs">
              <div><small>일반적인 방식</small><b>단기선교 · 일회성 봉사</b></div>
              <span class="ib-vs__arw" aria-hidden="true"><svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
              <div class="on"><small>선교 인턴십</small><b>학기 중 정기 참여 + 방학 중 캠프</b></div>
            </div>
          </article>
          <article class="ib-card ib-card--img ib-why__quote">
            <img src="https://images.unsplash.com/photo-1550633600-4cfc6929e592?w=900&q=80&auto=format&fit=crop" alt="두 손 모아 기도하는 모습" loading="lazy" />
            <p>“J&amp;J는 단순한 후원기관이 아니라, 현장실습을 기획하고 사람과 교회를 연결하는 운영 주체가 됩니다.”</p>
          </article>
          <article class="ib-card ib-card--white ib-who"><span class="ib-who__icon"><svg aria-hidden="true"><use href="#i-book-open"/></svg></span><strong>신학생</strong><p>현장을 배웁니다.</p></article>
          <article class="ib-card ib-card--white ib-who ib-who--pink"><span class="ib-who__icon"><svg aria-hidden="true"><use href="#i-church"/></svg></span><strong>고려인 교회</strong><p>지속적인 사역 인력을 연결받습니다.</p></article>
          <article class="ib-card ib-card--white ib-who ib-who--green"><span class="ib-who__icon"><svg aria-hidden="true"><use href="#i-users"/></svg></span><strong>횃불재단</strong><p>캠프와 지역교회를 연결할 수 있습니다.</p></article>
        </div>
      </div>
    </section>

    <!-- 5. 시범 운영 -->
    <section class="ib-sec" id="ib-pilot" aria-labelledby="ib-pilot-title">
      <div class="container">
        <div class="ib-head">
          <span class="ib-chip" data-ib="pop">pilot</span>
          <h2 class="ib-title ib-title--md" id="ib-pilot-title" data-ib="lines">첫 학기, <br />작게 시작해 깊이 걷습니다.</h2>
        </div>
        <div class="ib-pilot" data-ib="bento">
          <article class="ib-card ib-card--white ib-pilot__card">
            <figure><img src="https://images.unsplash.com/photo-1591851395349-6d8c2fe76e24?w=700&q=80&auto=format&fit=crop" alt="" loading="lazy" /></figure>
            <div>
              <span class="ib-step__kicker">첫 학기 시범 운영</span>
              <p class="ib-pilot__lead">고려인 교회 2곳과 신학생 4명 정도로 시범 운영한 뒤, 차츰 넓혀 갈 계획입니다.</p>
              <p class="ib-pilot__small">시범 운영 규모는 아직 확정되지 않았으며, 협의에 따라 달라질 수 있습니다.</p>
            </div>
          </article>
          <article class="ib-card ib-card--white ib-stat">
            <span class="ib-chip">고려인 교회</span>
            <p class="ib-stat__num"><span class="num" data-ib-count="2">2</span><em>곳</em></p>
          </article>
          <article class="ib-card ib-card--navy ib-stat">
            <span class="ib-chip ib-chip--glass">신학생</span>
            <p class="ib-stat__num"><span class="num" data-ib-count="4">4</span><em>명</em></p>
          </article>
        </div>
      </div>
    </section>
    </div>

    <section class="cta-band" aria-labelledby="mi-cta-title">
      <div class="container" data-anim="fade-up">
        <span class="overline">Join Us</span>
        <h2 id="mi-cta-title">현장에서 배우고, <br />함께 세워 갈 동역자를 기다립니다</h2>
        <p>선교 인턴십에 함께하고 싶은 신학생과 교회는 대표 전화로 문의해 주세요.</p>
        <div class="cta-band__btns">
          <a href="<?php echo esc_url( jnj_link( 'about', array(), '#location' ) ); ?>" class="btn btn--donate btn--l">대표 전화로 문의하기</a>
          <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--inverse-ghost btn--l">함께하기</a>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
