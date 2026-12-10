<?php
/**
 * 메인 페이지 템플릿 (설정 → 읽기에서 "최신 글"이든 "정적인 페이지"든 첫 화면에 사용됩니다)
 *
 * @package jnj-theme
 */

get_header();
?>
  <main id="main">
    <!-- ============ Hero ============ -->
    <section class="hero hero--single" aria-label="메인 비주얼">
      <div class="hero__slide is-kb">
        <div class="hero__bg"><img src="https://images.unsplash.com/photo-1743611847941-79f1b9bd5626?w=2400&q=80&auto=format&fit=crop" alt="노을 진 바다 앞에 나란히 앉은 청년들" /></div>
        <div class="hero__content"><div class="container"><div class="hero__copy">
          <span class="overline hero__fade">Journey &amp; Joining</span>
          <h1 class="hero__title"><span class="line"><span>함께 걷고, 연결하고,</span></span><span class="line"><span>함께 세워갑니다.</span></span></h1>
          <p class="hero__desc hero__fade">자립준비청년과 이주민 다음 세대의 삶에 동행하며 <br />사람과 사람, 교회와 선교현장을 연결합니다. <br />한 번의 지원보다 계속되는 관계를 <br />프로그램보다 한 사람을 소중히 여깁니다.</p>
          <div class="hero__btns hero__fade">
            <a href="<?php echo esc_url( jnj_link( 'about' ) ); ?>" class="btn btn--donate btn--l">J&amp;J 소개<svg class="i-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--inverse-ghost btn--l">함께하기</a>
          </div>
        </div></div></div>
      </div>
      <!-- 오른쪽 손글씨 문구 -->
      <p class="hero__script" aria-label="한 사람의 오늘이 또 다른 누군가의 내일이 되도록">
        <span class="hero__script-line" aria-hidden="true">한 사람의</span>
        <span class="hero__script-line" aria-hidden="true">오늘이</span>
        <span class="hero__script-line" aria-hidden="true">또 다른 누군가의</span>
        <span class="hero__script-line" aria-hidden="true">내일이 되도록</span>
        <svg class="hero__script-stroke" viewBox="0 0 200 60" aria-hidden="true"><path d="M4 54 C 60 30, 120 14, 196 4" /></svg>
      </p>
      <div class="hero__scroll" aria-hidden="true">SCROLL<i></i></div>
    </section>

    <!-- ============ 4대 사역 ============ -->
    <section class="ministry" aria-label="제이앤제이 4대 사역">
      <div class="container">
        <div class="ministry__grid" data-anim="stagger">
          <a href="<?php echo esc_url( jnj_link( 'about', array(), '#ministry' ) ); ?>" class="m-card">
            <div class="m-card__thumb"><img src="https://images.unsplash.com/photo-1699730148132-1409a3728479?w=900&q=80&auto=format&fit=crop" alt="" loading="lazy" /></div>
            <div class="m-card__body">
              <span class="m-card__icon" aria-hidden="true"><svg><use href="#i-footprints"/></svg></span>
              <span class="m-card__label">Youth</span>
              <h2 class="m-card__title">자립준비청년 동행</h2>
              <p class="m-card__desc">혼자 서야 하는 순간, <br />함께 걷습니다.</p>
              <span class="m-card__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
            </div>
          </a>
          <a href="<?php echo esc_url( jnj_link( 'about', array(), '#ministry' ) ); ?>" class="m-card">
            <div class="m-card__thumb"><img src="https://images.unsplash.com/photo-1614113036347-9f60df80730a?w=900&q=80&auto=format&fit=crop" alt="" loading="lazy" /></div>
            <div class="m-card__body">
              <span class="m-card__icon" aria-hidden="true"><svg><use href="#i-backpack"/></svg></span>
              <span class="m-card__label">Next Generation</span>
              <h2 class="m-card__title">고려인 · 이주민 다음세대</h2>
              <p class="m-card__desc">아이들의 이름을 기억하고, <br />다시 찾아갑니다.</p>
              <span class="m-card__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
            </div>
          </a>
          <a href="<?php echo esc_url( jnj_link( 'about', array(), '#ministry' ) ); ?>" class="m-card">
            <div class="m-card__thumb"><img src="https://images.unsplash.com/photo-1627764940620-90393d0e8c34?w=900&q=80&auto=format&fit=crop" alt="" loading="lazy" /></div>
            <div class="m-card__body">
              <span class="m-card__icon" aria-hidden="true"><svg><use href="#i-hand-heart"/></svg></span>
              <span class="m-card__label">Community</span>
              <h2 class="m-card__title">탈북민 · 다문화 공동체</h2>
              <p class="m-card__desc">도움받던 사람이 <br />다시 누군가를 섬기도록.</p>
              <span class="m-card__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
            </div>
          </a>
          <a href="<?php echo esc_url( jnj_link( 'about', array(), '#ministry' ) ); ?>" class="m-card">
            <div class="m-card__thumb"><img src="https://images.unsplash.com/photo-1653133672754-82025e7e9074?w=900&q=80&auto=format&fit=crop" alt="" loading="lazy" /></div>
            <div class="m-card__body">
              <span class="m-card__icon" aria-hidden="true"><svg><use href="#i-church"/></svg></span>
              <span class="m-card__label">Church &amp; Mission</span>
              <h2 class="m-card__title">교회 · 선교현장 동역</h2>
              <p class="m-card__desc">필요한 곳을 찾아가 <br />함께 세웁니다.</p>
              <span class="m-card__more link-arrow">자세히 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- ============ 재능동행 ============ -->
    <section class="section section--subtle hp" aria-labelledby="hp-talent-title">
      <div class="container hp__grid">
        <div class="hp__text">
          <div data-anim="fade-up">
            <span class="overline">Talent Sharing</span>
            <h2 class="sec-title" id="hp-talent-title" style="margin-top:12px">전문인의 재능이 <br />필요한 곳에 닿도록</h2>
            <p class="sec-desc">재능동행은 전문인의 재능이 그 재능을 필요로 하는 사람과 공동체에 닿도록 연결하는 J&amp;J의 사역입니다. 첫 협력으로 음악원의 전문 성악가들과 함께 문화예술을 접할 기회가 적었던 이웃을 찾아갑니다.</p>
          </div>
          <ul class="hp__chips" data-anim="stagger">
            <li><svg aria-hidden="true"><use href="#i-church"/></svg>찾아가는 작은 음악회</li>
            <li><svg aria-hidden="true"><use href="#i-star"/></svg>공연 초청</li>
            <li><svg aria-hidden="true"><use href="#i-users"/></svg>음악원 방문 체험</li>
            <li><svg aria-hidden="true"><use href="#i-sprout"/></svg>캠프 연계</li>
          </ul>
          <div class="hp__btn" data-anim="fade-up">
            <a href="<?php echo esc_url( jnj_link( 'talent' ) ); ?>" class="btn btn--primary btn--l">재능동행 자세히 보기<svg class="i-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
          </div>
        </div>
        <div class="hp__visual">
          <div class="img-reveal hp__img hp__img--main" data-anim="img"><img src="https://images.unsplash.com/photo-1758525865228-7ead2d650b60?w=1000&q=80&auto=format&fit=crop" alt="기타 반주에 맞춰 함께 노래하는 모습" loading="lazy" /></div>
          <div class="img-reveal hp__img hp__img--sub" data-anim="img"><img src="https://images.unsplash.com/photo-1597169428801-7c1adf2623bd?w=600&q=80&auto=format&fit=crop" alt="무대에서 노래하는 성악가" loading="lazy" /></div>
          <p class="hp__formula" data-anim="fade-up"><b>Talent</b><i>+</i><b>Connect</b><i>→</i><b>Journey</b></p>
        </div>
      </div>
    </section>

    <!-- ============ 선교 인턴십 ============ -->
    <section class="section hp hp--rev" aria-labelledby="hp-intern-title">
      <div class="container hp__grid">
        <div class="hp__text">
          <div data-anim="fade-up">
            <span class="overline">Mission Internship</span>
            <h2 class="sec-title" id="hp-intern-title" style="margin-top:12px">신학생이 현장에서 <br />선교 동역자로 자라도록</h2>
            <p class="sec-desc">선교 인턴십은 신학생이 고려인 교회 현장에서 실제 사역을 경험하고, 지속적인 디아스포라 선교 동역자로 성장하도록 돕는 교육·현장 연결 사역입니다.</p>
          </div>
          <ol class="hp__flow" data-anim="stagger">
            <li><span>01</span>학기 전<small>사역현장 연결</small></li>
            <li><span>02</span>학기 중<small>정기 현장 사역</small></li>
            <li><span>03</span>방학 중<small>디아스포라 캠프</small></li>
            <li><span>04</span>다음 학기<small>지속적인 동역</small></li>
          </ol>
          <div class="hp__btn" data-anim="fade-up">
            <a href="<?php echo esc_url( jnj_link( 'internship' ) ); ?>" class="btn btn--primary btn--l">선교 인턴십 자세히 보기<svg class="i-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
          </div>
        </div>
        <div class="hp__visual">
          <div class="img-reveal hp__img hp__img--main" data-anim="img"><img src="https://images.unsplash.com/photo-1527821468487-b724210d296a?w=1000&q=80&auto=format&fit=crop" alt="함께 뛰노는 아이들" loading="lazy" /></div>
          <div class="img-reveal hp__img hp__img--sub" data-anim="img"><img src="https://images.unsplash.com/photo-1698827623362-f10eadf55a18?w=600&q=80&auto=format&fit=crop" alt="아이들을 가르치는 모습" loading="lazy" /></div>
          <div class="hp__badge" data-anim="fade-up"><b>학기 중 정기 참여</b><span>+ 방학 중 캠프</span></div>
        </div>
      </div>
    </section>

    <!-- ============ Story ============ -->
    <?php $jnj_story = jnj_story_post( 'n090' ); ?>
    <section class="section story" aria-labelledby="story-title">
      <div class="story__bg" data-parallax-bg aria-hidden="true">
        <img src="https://images.unsplash.com/photo-1476231682828-37e571bc172f?w=2000&q=70&auto=format&fit=crop" alt="" loading="lazy" />
      </div>
      <div class="container story__grid">
        <div>
          <div data-anim="fade-up">
            <span class="overline" id="story-title">Letter from the Field</span>
            <blockquote class="story__quote">
              <svg class="story__quote-mark" aria-hidden="true"><use href="#i-quote"/></svg>
              “네가 해온 일을 <br />함께 기뻐해!”
            </blockquote>
          </div>
          <p class="story__text" data-anim="fade-up">취업 후 첫 월급을 받은 자립준비청년 H는 그동안 곁을 지켜 준 이모들과 친구들에게 직접 저녁을 대접했습니다. 제이앤제이는 재정관리 계획을 함께 세우고, ‘첫 월급 축하 인증서’와 응원의 메시지로 새로운 출발을 축하했습니다.</p>
          <p class="story__who" data-anim="fade-up">2026년 10월, 자립준비청년 동행 이야기 중에서</p>
          <div class="story__btns" data-anim="fade-up">
            <a href="<?php echo esc_url( $jnj_story['url'] ); ?>" class="btn btn--inverse btn--l">이야기 전체 보기<svg class="i-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
          </div>
        </div>
        <div class="img-reveal story__photo" data-anim="img">
          <img src="<?php echo esc_url( $jnj_story['img'] ); ?>" alt="자립준비청년 첫 월급 축하 모임" loading="lazy" />
        </div>
      </div>
    </section>

    <!-- ============ 소식 · 공지사항 ============ -->
    <section class="section" aria-label="소식과 공지사항">
      <div class="container home-board">
        <div>
          <div class="home-board__head" data-anim="fade-up">
            <div><span class="overline">News</span><h2 style="margin-top:8px">사역 소식</h2></div>
            <a href="<?php echo esc_url( jnj_link( 'news' ) ); ?>" class="link-arrow">전체 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
          </div>
          <div class="home-news" id="home-news">
            <?php jnj_home_news(); ?>
          </div>
        </div>
        <div>
          <div class="home-board__head" data-anim="fade-up">
            <div><span class="overline">Notice</span><h2 style="margin-top:8px">공지사항</h2></div>
            <a href="<?php echo esc_url( jnj_link( 'news', array( 'category' => '공지' ) ) ); ?>" class="link-arrow">전체 보기<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
          </div>
          <div class="home-notice" id="home-notice">
            <?php jnj_home_notice(); ?>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ CTA band ============ -->
    <section class="cta-band" aria-labelledby="cta-title">
      <div class="container" data-anim="fade-up">
        <span class="overline">Join Us</span>
        <h2 id="cta-title">함께하는 한 걸음이 <br />누군가의 사역이 됩니다</h2>
        <p>작은 교회와 선교지, 탈북민 이웃, 그리고 홀로 서는 청년 곁에 당신의 마음을 더해주세요.</p>
        <div class="cta-band__btns">
          <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--donate btn--l" data-donate><svg class="i-heart" aria-hidden="true"><use href="#i-heart"/></svg>후원 참여하기</a>
          <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--inverse-ghost btn--l">후원 안내 보기</a>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
