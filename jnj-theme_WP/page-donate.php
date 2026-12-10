<?php
/**
 * 함께하기 페이지 템플릿 — 고정 페이지 슬러그 'donate'
 *
 * @package jnj-theme
 */

get_header();
?>
  <main id="main">
    <section class="sub-visual">
      <div class="sub-visual__bg" aria-hidden="true"><img src="https://images.unsplash.com/photo-1506869640319-fe1a24fd76dc?w=2000&q=75&auto=format&fit=crop" alt="" /></div>
      <div class="sub-visual__inner">
        <span class="overline hero__fade">Support Us</span>
        <h1><span class="line"><span>함께하기</span></span></h1>
        <ol class="breadcrumb hero__fade"><li><a href="<?php echo esc_url( jnj_link( 'home' ) ); ?>">홈</a></li><li>함께하기</li></ol>
      </div>
    </section>

    <nav class="page-tabs" aria-label="후원 페이지 목차">
      <ul>
        <li><a href="#use" class="is-active">후원금 사용</a></li>
        <li><a href="#ways">후원 방법</a></li>
        <li><a href="#steps">참여 절차</a></li>
        <li><a href="#together">재능·인턴십</a></li>
        <li><a href="#faq">자주 묻는 질문</a></li>
      </ul>
    </nav>

    <!-- 후원금이 쓰이는 곳 -->
    <section class="section section--subtle" id="use" aria-labelledby="use-title">
      <div class="container use-lead">
        <div data-anim="fade-up">
          <span class="overline">Where Your Gift Goes</span>
          <h2 class="sec-title" id="use-title" style="margin-top:12px">하나의 후원이<br />네 곳의 사역으로<br />흘러갑니다</h2>
          <p class="sec-desc">제이앤제이는 후원을 분야별로 나누어 받지 않습니다. 모든 후원금은 하나로 모아, 네 가지 사역 현장의 필요에 따라 가장 필요한 곳에 사용됩니다.</p>
          <div style="margin-top:40px">
            <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--donate btn--l" data-donate><svg class="i-heart" aria-hidden="true"><use href="#i-heart"/></svg>후원 참여하기<svg aria-hidden="true"><use href="#i-external"/></svg></a>
          </div>
        </div>
        <div>
          <div class="use-grid" data-anim="stagger" data-anim-start="top 45%" data-anim-delay="0.15">
            <div class="use-card">
              <span class="use-card__icon" aria-hidden="true"><svg><use href="#i-users"/></svg></span>
              <h3>자립준비청년 동행</h3>
              <p>보호 종료 이후 새로운 삶을 시작하는 청년들과 지속적인 관계를 맺으며 자립과 성장을 함께합니다.</p>
            </div>
            <div class="use-card">
              <span class="use-card__icon" aria-hidden="true"><svg><use href="#i-heart"/></svg></span>
              <h3>고려인 · 이주민 다음세대</h3>
              <p>고려인과 이주배경 아동·청소년이 믿음 안에서 자라 다음세대를 세우는 사람이 되도록 함께합니다.</p>
            </div>
            <div class="use-card">
              <span class="use-card__icon" aria-hidden="true"><svg><use href="#i-globe"/></svg></span>
              <h3>탈북민 · 다문화 공동체</h3>
              <p>탈북민과 이주민, 한국인이 함께 살아가는 이웃과 동역자가 되도록 만남의 장을 만듭니다.</p>
            </div>
            <div class="use-card">
              <span class="use-card__icon" aria-hidden="true"><svg><use href="#i-church"/></svg></span>
              <h3>교회 · 선교현장 동역</h3>
              <p>작은 교회와 이주민 교회, 다음세대 선교현장을 찾아가 필요한 사람과 자원을 연결합니다.</p>
            </div>
          </div>
          <p class="use-note" data-anim="fade-up" data-anim-start="top 70%" data-anim-delay="0.5"><svg aria-hidden="true"><use href="#i-file-check"/></svg><span>후원금 사용 내역은 <b>매년 결산 후 공지</b>를 통해 투명하게 보고드립니다.</span></p>
        </div>
      </div>
    </section>

    <!-- 후원 방법 -->
    <section class="section" id="ways" aria-labelledby="ways-title">
      <div class="container">
        <div class="sec-head" data-anim="fade-up">
          <span class="overline">How to Give</span>
          <h2 class="sec-title" id="ways-title">후원 방법</h2>
          <p class="sec-desc">정기후원과 일시후원 중 편하신 방법을 선택해 주세요. 두 방법 모두 같은 후원 신청 페이지에서 진행됩니다.</p>
        </div>
        <div class="d-ways" data-anim="stagger">
          <div class="d-way d-way--main">
            <span class="d-way__icon" aria-hidden="true"><svg><use href="#i-calendar-heart"/></svg></span>
            <span class="badge badge--blue d-way__tag">추천</span>
            <h3>정기후원</h3>
            <p>매월 정해진 날짜에 자동으로 후원됩니다. 꾸준한 후원은 사역을 안정적으로 이어가는 가장 큰 힘이 됩니다.</p>
            <dl>
              <div><dt>결제 수단</dt><dd>자동이체(계좌) 또는 신용카드</dd></div>
              <div><dt>결제일</dt><dd>매월 10일 · 15일 · 25일 중 선택</dd></div>
              <div><dt>후원 금액</dt><dd>원하시는 금액을 직접 입력</dd></div>
              <div><dt>변경·해지</dt><dd>대표 전화로 연락 주세요</dd></div>
            </dl>
            <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--donate btn--l" data-donate><svg class="i-heart" aria-hidden="true"><use href="#i-heart"/></svg>정기후원 신청하기<svg aria-hidden="true"><use href="#i-external"/></svg></a>
          </div>
          <div class="d-way">
            <span class="d-way__icon" aria-hidden="true"><svg><use href="#i-hand-coins"/></svg></span>
            <h3>일시후원</h3>
            <p>원하시는 때에 원하시는 금액으로 한 번 후원합니다. 특별한 날을 기념하거나 마음이 닿을 때 함께해 주세요.</p>
            <dl>
              <div><dt>결제 수단</dt><dd>신용카드</dd></div>
              <div><dt>결제 시점</dt><dd>신청 즉시 1회 결제</dd></div>
              <div><dt>후원 금액</dt><dd>원하시는 금액을 직접 입력</dd></div>
            </dl>
            <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--secondary btn--l" data-donate>일시후원 신청하기<svg aria-hidden="true"><use href="#i-external"/></svg></a>
          </div>
        </div>

        <div class="bank" data-anim="fade-up">
          <div class="bank__head">
            <span class="d-way__icon" aria-hidden="true"><svg><use href="#i-landmark"/></svg></span>
            <div>
              <h3>계좌로 후원하기</h3>
              <p>온라인 신청 없이 아래 계좌로 직접 보내주셔도 됩니다. 입금 후 대표 전화로 연락 주시면 확인해 드립니다.</p>
            </div>
          </div>
          <ul class="bank__list" id="bank-list"></ul>
        </div>
      </div>
    </section>

    <!-- 참여 절차 -->
    <section class="section section--subtle" id="steps" aria-labelledby="steps-title">
      <div class="container">
        <div class="sec-head" data-anim="fade-up">
          <span class="overline">Step by Step</span>
          <h2 class="sec-title" id="steps-title">이렇게 참여하실 수 있어요</h2>
          <p class="sec-desc">후원 신청은 온라인 모금 서비스 ‘해피나눔’을 통해 안전하게 진행됩니다.</p>
        </div>
        <ol class="steps" data-anim="stagger">
          <li class="step">
            <span class="step__no">STEP 01</span>
            <h3>후원 신청 페이지로 이동</h3>
            <p>이 페이지의 ‘후원 참여하기’ 버튼을 누르면 제이앤제이 후원 신청 페이지가 새 창으로 열립니다.</p>
          </li>
          <li class="step">
            <span class="step__no">STEP 02</span>
            <h3>회원정보 입력</h3>
            <p>이름, 휴대전화, 이메일, 주소를 입력합니다. 후원 안내와 소식 전달에 사용됩니다.</p>
          </li>
          <li class="step">
            <span class="step__no">STEP 03</span>
            <h3>정기·일시 선택과 결제정보 입력</h3>
            <p>후원 방법과 금액을 정하고, 정기후원은 결제일(10·15·25일)과 결제 수단을 선택합니다.</p>
          </li>
          <li class="step">
            <span class="step__no">STEP 04</span>
            <h3>동의 · 서명 후 신청 완료</h3>
            <p>필수 항목에 동의하고, 자동이체의 경우 예금주 이름으로 전자서명하면 신청이 완료됩니다.</p>
          </li>
        </ol>
        <div class="steps__foot" data-anim="fade-up">
          <p>신청 중 어려움이 있으시면 <b>대표 전화(<span data-org="tel"></span>)</b>로 연락 주세요.</p>
          <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--donate" data-donate><svg class="i-heart" aria-hidden="true"><use href="#i-heart"/></svg>후원 참여하기<svg aria-hidden="true"><use href="#i-external"/></svg></a>
        </div>
      </div>
    </section>

    <!-- 재능동행 · 선교 인턴십으로 함께하기 -->
    <section class="section section--subtle" id="together" aria-labelledby="together-title">
      <div class="container">
        <div class="sec-head" data-anim="fade-up">
          <span class="overline">More Ways to Join</span>
          <h2 class="sec-title" id="together-title">후원 외에도 함께하는 방법</h2>
          <p class="sec-desc">당신의 재능과 배움의 시간도 누군가의 내일이 됩니다. J&amp;J가 필요한 현장과 이어 드립니다.</p>
        </div>
        <div class="join-grid" data-anim="stagger">
          <article class="join-card">
            <div class="join-card__img"><img src="https://images.unsplash.com/photo-1744960146432-93ec9e95c755?w=900&q=80&auto=format&fit=crop" alt="함께 벽에 그림을 그리는 아이들과 어른" loading="lazy" /><span class="join-card__tag">Talent Sharing</span></div>
            <div class="join-card__body">
              <h3>재능으로 함께하기</h3>
              <p class="join-card__lead">재능동행</p>
              <p>음악, 미술, 영상, 디자인, 법률, 진로교육까지. 전문인의 재능이 그 재능을 필요로 하는 사람과 공동체에 닿도록 J&amp;J가 연결합니다.</p>
              <ul>
                <li>이런 분과 함께해요 — 전문인·예술인, 재능을 나누고 싶은 기관</li>
                <li>예: 찾아가는 작은 음악회, 공연 초청, 음악원 방문 체험</li>
              </ul>
              <div class="join-card__btns">
                <a href="<?php echo esc_url( jnj_link( 'talent' ) ); ?>" class="btn btn--primary">재능동행 알아보기<svg class="i-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
                <a href="<?php echo esc_url( jnj_link( 'about', array(), '#location' ) ); ?>" class="btn btn--ghost">대표 전화로 문의</a>
              </div>
            </div>
          </article>
          <article class="join-card">
            <div class="join-card__img"><img src="https://images.unsplash.com/photo-1715741281686-61eeaf709de7?w=900&q=80&auto=format&fit=crop" alt="아이들을 가르치는 교실" loading="lazy" /><span class="join-card__tag">Mission Internship</span></div>
            <div class="join-card__body">
              <h3>현장에서 함께하기</h3>
              <p class="join-card__lead">선교 인턴십</p>
              <p>신학생은 고려인 교회 현장에서 실제 사역을 배우고, 교회는 지속적인 동역자를 만납니다. 학기 중 현장 참여에서 방학 중 캠프까지 하나의 흐름으로 함께합니다.</p>
              <ul>
                <li>이런 분과 함께해요 — 신학생, 고려인 교회·지역교회</li>
                <li>예: 예배·말씀교육·찬양·교사훈련, 디아스포라 캠프</li>
              </ul>
              <div class="join-card__btns">
                <a href="<?php echo esc_url( jnj_link( 'internship' ) ); ?>" class="btn btn--primary">선교 인턴십 알아보기<svg class="i-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
                <a href="<?php echo esc_url( jnj_link( 'about', array(), '#location' ) ); ?>" class="btn btn--ghost">대표 전화로 문의</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="section" id="faq" aria-labelledby="faq-title">
      <div class="container" style="max-width:960px">
        <div class="sec-head" data-anim="fade-up">
          <span class="overline">FAQ</span>
          <h2 class="sec-title" id="faq-title">자주 묻는 질문</h2>
        </div>
        <div class="acc" data-anim="fade-up">
          <div class="acc__item">
            <button type="button" class="acc__btn" aria-expanded="false"><span class="q">Q</span><span>후원금 말고 다른 방법으로도 함께할 수 있나요?</span><svg aria-hidden="true"><use href="#i-plus"/></svg></button>
            <div class="acc__panel"><div><p>네. 전문 분야의 재능이 있으시다면 <a href="<?php echo esc_url( jnj_link( 'talent' ) ); ?>">재능동행</a>으로, 신학생이나 고려인 교회라면 <a href="<?php echo esc_url( jnj_link( 'internship' ) ); ?>">선교 인턴십</a>으로 함께하실 수 있습니다. 대표 전화로 문의해 주시면 안내해 드립니다.</p></div></div>
          </div>
          <div class="acc__item">
            <button type="button" class="acc__btn" aria-expanded="false"><span class="q">Q</span><span>특정 사역을 지정해서 후원할 수 있나요?</span><svg aria-hidden="true"><use href="#i-plus"/></svg></button>
            <div class="acc__panel"><div><p>제이앤제이는 후원을 분야별로 나누어 받지 않습니다. 모든 후원금은 하나로 모아 자립준비청년 동행, 고려인·이주민 다음세대, 탈북민·다문화 공동체, 교회·선교현장 동역 가운데 그때그때 가장 필요한 곳에 사용됩니다. 특정 사역을 위해 기도하며 후원하고 싶으시다면 대표 전화로 마음을 전해 주세요.</p></div></div>
          </div>
          <div class="acc__item">
            <button type="button" class="acc__btn" aria-expanded="false"><span class="q">Q</span><span>후원금은 어떻게 사용되고, 어디서 확인할 수 있나요?</span><svg aria-hidden="true"><use href="#i-plus"/></svg></button>
            <div class="acc__panel"><div><p>후원금은 네 가지 사역에 사용되며, 매년 결산을 마친 뒤 사용 내역을 공지를 통해 공개합니다. 현장 소식은 ‘동행의 기록’에서 보실 수 있습니다.</p></div></div>
          </div>
          <div class="acc__item">
            <button type="button" class="acc__btn" aria-expanded="false"><span class="q">Q</span><span>정기후원 금액이나 결제일을 바꾸거나 해지하고 싶어요.</span><svg aria-hidden="true"><use href="#i-plus"/></svg></button>
            <div class="acc__panel"><div><p>대표 전화 또는 이메일로 연락 주시면 금액·결제일·결제 수단 변경과 해지를 도와드립니다.</p></div></div>
          </div>
          <div class="acc__item">
            <button type="button" class="acc__btn" aria-expanded="false"><span class="q">Q</span><span>교회나 단체 이름으로도 후원할 수 있나요?</span><svg aria-hidden="true"><use href="#i-plus"/></svg></button>
            <div class="acc__panel"><div><p>교회·선교회·기업 등 단체 명의 후원은 대표 전화로 먼저 연락 주시면 안내해 드립니다.</p></div></div>
          </div>
          <div class="acc__item">
            <button type="button" class="acc__btn" aria-expanded="false"><span class="q">Q</span><span>기부금 영수증을 받을 수 있나요?</span><svg aria-hidden="true"><use href="#i-plus"/></svg></button>
            <div class="acc__panel"><div><p>기부금 영수증 발급은 대표 전화로 문의해 주세요. 성함과 연락처, 후원 기간을 알려주시면 안내해 드립니다.</p></div></div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-band" aria-labelledby="cta-title">
      <div class="container" data-anim="fade-up">
        <span class="overline">Join Us</span>
        <h2 id="cta-title">기도와 후원으로<br />함께 걸어주세요</h2>
        <p>궁금한 점은 언제든 대표 전화로 문의해 주세요.</p>
        <div class="cta-band__btns">
          <a href="<?php echo esc_url( jnj_link( 'donate' ) ); ?>" class="btn btn--donate btn--l" data-donate><svg class="i-heart" aria-hidden="true"><use href="#i-heart"/></svg>후원 참여하기</a>
          <a href="<?php echo esc_url( jnj_link( 'about', array(), '#location' ) ); ?>" class="btn btn--inverse-ghost btn--l">대표 전화</a>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
