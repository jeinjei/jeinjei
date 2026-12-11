# 제이앤제이(J&J) 홈페이지 — Claude Code 작업 안내

이 파일은 Claude Code가 이 폴더에서 작업을 시작할 때 자동으로 읽습니다.
사람용 인수인계 문서는 `docs/인수인계.md`, 고객사 직원용 소식 올리기 안내는 `docs/소식-올리기-안내.md`에 있습니다.

## 1. 사이트 구성 (중요)

| 구분 | 주소 | 역할 |
|---|---|---|
| **운영 사이트 (실제 공개)** | https://jeinjei.or.kr | 카페24 매니지드 워드프레스. 테마 원본 = `jnj-theme_WP/` |
| 정적 사이트 (디자인 원본·미리보기) | https://ohhanil.github.io/jeinjei/ | GitHub Pages. 루트의 `*.html`, `css/`, `js/`, `images/` |

- **글(동행의 기록)은 워드프레스가 원본**입니다. 고객사가 관리자 화면에서 직접 올립니다. 정적 사이트의 `js/seed.js`는 이전 당시(2026-12) 101건 기준 사본이며 이후 새 글과 동기화되지 않습니다.
- **디자인·문구·기능은 이 저장소가 원본**입니다. 화면을 바꿀 때는 정적 사이트와 워드프레스 테마 **양쪽을 같이** 고칩니다.

## 2. 폴더 구조

```
index.html about.html talent.html internship.html news.html donate.html   정적 페이지
css/style.css            공통 스타일 (= jnj-theme_WP/assets/css/site.css 와 같은 파일)
js/config.js             기관 정보·후원 링크·분류 (= 테마 assets/js/config.js). donors는 현재 화면에 쓰이지 않음 (메인 후원자 섹션 제거됨)
js/layout.js             머리글·바닥글을 JS로 그림 (테마 쪽은 link()/asset() 보조 함수가 추가된 수정본)
js/main.js talent.js internship.js   애니메이션 (GSAP + ScrollTrigger + Lenis)
js/board.js store.js seed.js         정적 사이트의 소식 게시판 (데모 저장소)
images/news/nNNN/        이전한 소식 사진 원본 (워드프레스 가져오기 때 이 주소에서 내려받음)
jnj-theme_WP/            워드프레스 테마 "제이앤제이" (폴더 이름은 설치 시 jnj-theme)
  functions.php          페이지·분류 자동 생성, 스크립트 등록, Elementor 차단
  inc/board.php          소식 카드·목록·메인 소식·메인 현장 이야기(jnj_story_post)
  inc/import-fix.php     도구 → "소식 가져오기 정리" 버튼
  front-page.php page-*.php single.php   각 화면 템플릿
  assets/                css/js/images (정적 사이트 파일 복사본 + wp.css)
jnj-theme_WP-tools/      테마 zip·가져오기 파일을 만드는 스크립트 (LocalWP용)
style-guide.md           디자인 원칙·색·글꼴
```

## 3. 작업 규칙 (사용자와 합의된 것)

- **바꾸기 전에 미리보기를 먼저 보여주고, 확인을 받은 뒤 반영**합니다.
- "커밋해줘" = 커밋 **그리고 푸시**까지.
- 기존 톤 앤 매너를 유지합니다. 새 섹션도 기존 클래스(`section`, `container`, `overline`, `chip`, `btn` …)를 재사용합니다.
- **동행의 기록(소식) 페이지의 레이아웃은 바꾸지 않습니다.** 데이터·문구만 바꿉니다.
- 분류 필터가 한 줄을 넘지 않게 분류 이름은 짧게 유지합니다.
- 비밀번호·인증 정보는 Claude가 입력하지 않습니다. 로그인은 사람이 직접 합니다.

## 4. 수정 → 반영 절차

### 정적 사이트
1. 파일 수정 → 로컬 미리보기로 확인. 이 폴더에서 `python3 -m http.server 5173` 실행 후 http://localhost:5173
   (Claude Code 데스크톱 앱이면 `.claude/launch.json`에 같은 명령으로 "jnj-site" 설정을 만들어 미리보기 창에서 띄웁니다)
2. CSS/JS를 바꿨다면 **모든 html의 `?v=` 값을 새 숫자로** 올립니다 (캐시 무효화):
   `re.sub(r'\?v=\d+"', '?v=새숫자"', s)` 를 모든 `*.html`에 적용
3. 커밋·푸시 → 1~2분 뒤 GitHub Pages 반영

### 워드프레스 (운영 사이트)
1. `jnj-theme_WP/`에서 수정. 정적 사이트와 공유하는 파일(`css/style.css`, `js/config.js`, `js/main.js` 등)은 **양쪽에 같은 내용**으로 복사합니다.
2. `jnj-theme_WP/style.css`의 `Version:`을 올립니다 (예: 1.2.3 → 1.2.4). 이 값이 CSS/JS 캐시 버전으로도 쓰입니다.
3. PHP 문법 검사 후 zip 만들기 — 압축 안의 최상위 폴더 이름은 **`jnj-theme`** 이어야 합니다:
   ```bash
   T=$(mktemp -d); mkdir -p $T/jnj-theme; rsync -a --exclude .DS_Store jnj-theme_WP/ $T/jnj-theme/
   (cd $T && zip -qr -X "$OLDPWD/jnj-theme_WP-tools/upload/jnj-theme.zip" jnj-theme)
   ```
4. 사람이 관리자 화면에서 업로드: **모양 → 테마 → 테마 추가 → 테마 업로드 → 지금 설치 → [업로드본으로 설치본 교체]**
5. https://jeinjei.or.kr 에서 확인 (curl로 `ver=새버전`이 붙었는지, 바뀐 문구가 있는지)

## 5. 알아둘 함정

- **Elementor(Pro)가 설치되어 있음** (예전 사이트용, 지우지 않음). Pro의 머리글 덮어쓰기와 스타일이 테마 화면을 깨뜨리므로 `functions.php`에서 위치 등록(`elementor/theme/register_locations`)과 프런트 스타일 제거로 막고 있습니다. 이 코드를 지우지 마세요.
- 기존 플러그인: Rank Math SEO(페이지 제목 형식 "제목 - 제이앤제이(J&J)", 메인 제목은 Rank Math 설정값), KBoard, WPForms, Smart Slider, WPCode 등. 테마와 무관하게 남아 있습니다.
- **워드프레스 가져오기(WXR) 시 따옴표 앞에 역슬래시(`\'`, `\"`)가 붙는 서버**입니다. 가져온 뒤 **도구 → 소식 가져오기 정리 → [정리 실행]**을 누르면 역슬래시 제거·중복 글 휴지통·대표 이미지 연결이 됩니다. (가져오는 동안 막는 필터는 이 서버에서 효과가 없었음)
- **워드프레스 가져오기는 본문 사진 주소를 망가뜨립니다.** 여러 파일로 나눠 가져오면 주소 바꾸기가 이미 들어온 글에도 다시 적용되어 `…/02-6.jpgwp-content/uploads/…`처럼 주소가 이어 붙습니다. 같은 버튼(정리 실행)이 첨부 이름(`nXXX-02`…)으로 본문 사진 주소를 바로잡고, 없는 사진은 정적 사이트에서 다시 받습니다. 한 번에 다 못 하면 여러 번 누릅니다. 가져온 뒤에는 **본문 사진까지** 확인하세요.
- 가져오기 파일은 **파일당 사진 40장 이하**로 나눕니다. 많으면 시간 초과로 끊깁니다.
- **카페24 웹방화벽(ModSecurity)**: 짧은 시간에 요청이 많거나 로그인 실패가 반복되면 `wp-login.php`가 "Not Acceptable"(406)로 잠시 막힙니다. curl로 사이트를 확인할 때 반복 요청을 줄이세요.
- 대표 도메인을 바꾸면 카페24가 워드프레스 사이트 주소를 함께 바꿉니다. 대표 도메인을 임시 주소(`jeinjei.mycafe24.com`)로 두면 관리자도 그 주소로 바뀝니다.
- 소식 상세에서 **대표 이미지 = 맨 위 큰 사진**, 본문 사진은 그 아래에 이어집니다. 같은 사진을 본문에 또 넣으면 두 번 나옵니다.
- 분류를 지정하지 않은 글은 카드에 분류 칩이 비어 보입니다.
- 브라우저 미리보기 창이 숨겨져 있으면 애니메이션(RAF)이 멈춰 화면이 비어 보일 수 있습니다. 확인할 때는 `ScrollTrigger.getAll().forEach(t=>t.kill())`, `<html>`의 `js`/`lenis` 클래스 제거, `gsap.set('*',{clearProps:'all'})` 후 확인합니다.
- Python 3.11 환경: f-string 안에 역슬래시를 쓰지 마세요.

## 6. 남은 할 일 (2026-12-11 기준)

`docs/인수인계.md`의 "남은 할 일"을 참고하세요.
