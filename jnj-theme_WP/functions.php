<?php
/**
 * 제이앤제이 테마 기능 설정
 *
 * @package jnj-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/board.php';
require get_template_directory() . '/inc/import-fix.php';

/**
 * 메뉴 키 = 고정 페이지 슬러그
 * 관리자 화면에서 이 슬러그로 고정 페이지를 만들면 각 page-{슬러그}.php 템플릿이 자동으로 쓰입니다.
 */
function jnj_pages() {
	return array(
		'about'      => 'J&J 소개',
		'talent'     => '재능동행',
		'internship' => '선교 인턴십',
		'news'       => '동행의 기록',
		'donate'     => '함께하기',
	);
}

/**
 * 동행의 기록 분류 (워드프레스 '카테고리' 이름)
 */
function jnj_news_categories() {
	return array( '자립준비청년', '고려인 · 이주민 다음세대', '탈북민 · 다문화 공동체', '선교현장', '재능동행', '선교 인턴십', '공지' );
}

/**
 * 테마 기본 기능 등록
 */
function jnj_theme_setup() {
	// <title> 태그를 워드프레스가 자동으로 출력
	add_theme_support( 'title-tag' );

	// 글·페이지 대표 이미지 사용 (동행의 기록 썸네일)
	add_theme_support( 'post-thumbnails' );

	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'jnj_theme_setup' );

/**
 * 예전 사이트용 Elementor(Pro)가 설치되어 있어도 이 테마 화면에 끼어들지 않게 합니다.
 * - 머리글·바닥글 위치를 테마가 가진 것으로 등록 → Elementor Pro가 기존 머리글/바닥글을 덧씌우지 않음
 * - 화면(프런트)에서는 Elementor 스타일·스크립트와 body 클래스를 빼서 글꼴·여백이 바뀌지 않게 함
 */
function jnj_elementor_locations( $manager ) {
	if ( method_exists( $manager, 'register_all_core_location' ) ) {
		$manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'jnj_elementor_locations' );

function jnj_elementor_off_assets() {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wp_styles, $wp_scripts;
	foreach ( array( $wp_styles, $wp_scripts ) as $deps ) {
		if ( ! $deps ) {
			continue;
		}
		foreach ( $deps->queue as $handle ) {
			$src = isset( $deps->registered[ $handle ] ) ? (string) $deps->registered[ $handle ]->src : '';
			if ( 0 === strpos( $handle, 'elementor' ) || false !== strpos( $src, '/plugins/elementor' ) || false !== strpos( $src, '/uploads/elementor/' ) ) {
				if ( $deps === $wp_styles ) {
					wp_dequeue_style( $handle );
				} else {
					wp_dequeue_script( $handle );
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'jnj_elementor_off_assets', 999 );
add_action( 'wp_print_footer_scripts', 'jnj_elementor_off_assets', 1 );

function jnj_elementor_body_class( $classes ) {
	return array_values(
		array_filter(
			$classes,
			function ( $c ) {
				return 0 !== strpos( $c, 'elementor' ) && 0 !== strpos( $c, 'e--ua' );
			}
		)
	);
}
add_filter( 'body_class', 'jnj_elementor_body_class', 999 );

/**
 * 테마를 활성화하면 필요한 고정 페이지와 분류를 한 번에 만들어 둡니다. (이미 있으면 건너뜀)
 */
function jnj_theme_activate() {
	foreach ( jnj_pages() as $slug => $title ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post(
				array(
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_type'   => 'page',
					'post_status' => 'publish',
				)
			);
		}
	}
	foreach ( jnj_news_categories() as $name ) {
		if ( ! term_exists( $name, 'category' ) ) {
			wp_insert_term( $name, 'category' );
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'jnj_theme_activate' );

/**
 * 메뉴 키 → 워드프레스 주소
 */
function jnj_page_url( $key ) {
	if ( 'home' === $key ) {
		return home_url( '/' );
	}
	if ( 'admin' === $key ) {
		return admin_url();
	}
	$page = get_page_by_path( $key );
	return $page ? get_permalink( $page ) : home_url( '/' . $key . '/' );
}

/**
 * 주소 + 검색 조건 + #위치
 */
function jnj_link( $key, $args = array(), $hash = '' ) {
	$url = jnj_page_url( $key );
	if ( $args ) {
		$url = add_query_arg( array_map( 'rawurlencode', $args ), $url );
	}
	return $url . $hash;
}

/**
 * 현재 화면의 메뉴 키 (<body data-page> 값 → 상단 메뉴 표시·페이지 제목 동기화)
 */
function jnj_page_key() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_singular( 'post' ) || is_category() || is_archive() || is_search() ) {
		return 'news';
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		return array_key_exists( $slug, jnj_pages() ) ? $slug : '';
	}
	return '';
}

/**
 * 스타일시트 · 스크립트 불러오기
 */
function jnj_theme_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );
	$uri     = get_template_directory_uri();
	$page    = jnj_page_key();

	// 글꼴
	wp_enqueue_style( 'jnj-pretendard', 'https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/variable/pretendardvariable-dynamic-subset.css', array(), null );
	// 영문 제목(Plus Jakarta Sans) + 손글씨(Nanum Pen Script: 메인 첫 화면 · J&J 소개 인사말)
	wp_enqueue_style( 'jnj-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Nanum+Pen+Script&display=swap', array(), null );

	// 명조체(MaruBuri: 메인 현장 이야기 인용문 · J&J 소개 인사말)
	wp_enqueue_style( 'jnj-maruburi', 'https://hangeul.pstatic.net/hangeul_static/css/maru-buri.css', array(), null );

	// 디자인
	wp_enqueue_style( 'jnj-site', $uri . '/assets/css/site.css', array( 'jnj-pretendard' ), $version );
	wp_enqueue_style( 'jnj-wp', $uri . '/assets/css/wp.css', array( 'jnj-site' ), $version );

	// 애니메이션 라이브러리
	wp_enqueue_script( 'gsap', 'https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js', array(), null, true );
	wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js', array( 'gsap' ), null, true );
	wp_enqueue_script( 'lenis', 'https://cdn.jsdelivr.net/npm/lenis@1/dist/lenis.min.js', array(), null, true );

	// 사이트 설정(단체 정보·후원 주소) + 워드프레스 주소 전달
	wp_enqueue_script( 'jnj-config', $uri . '/assets/js/config.js', array(), $version, true );
	$links = array();
	foreach ( array_merge( array( 'home', 'admin' ), array_keys( jnj_pages() ) ) as $key ) {
		$links[ $key ] = jnj_page_url( $key );
	}
	wp_add_inline_script(
		'jnj-config',
		'window.JNJ_CONFIG.links = ' . wp_json_encode( $links ) . ';' .
		'window.JNJ_CONFIG.assetsUrl = ' . wp_json_encode( $uri . '/assets/' ) . ';'
	);

	// 헤더 · 푸터 · 공통 동작
	wp_enqueue_script( 'jnj-layout', $uri . '/assets/js/layout.js', array( 'jnj-config' ), $version, true );
	wp_enqueue_script( 'jnj-org', $uri . '/assets/js/org.js', array( 'jnj-layout' ), $version, true );
	wp_enqueue_script( 'jnj-main', $uri . '/assets/js/main.js', array( 'jnj-org', 'gsap-scrolltrigger', 'lenis' ), $version, true );

	// 페이지 전용 애니메이션
	if ( in_array( $page, array( 'talent', 'internship' ), true ) ) {
		wp_enqueue_script( 'jnj-' . $page, $uri . '/assets/js/' . $page . '.js', array( 'jnj-main' ), $version, true );
	}
}
add_action( 'wp_enqueue_scripts', 'jnj_theme_enqueue_assets' );

/**
 * <head> 추가 출력: 파비콘, 테마 색, 애니메이션 준비 클래스
 */
function jnj_theme_head() {
	$img = get_template_directory_uri() . '/assets/images/';
	echo '<meta name="theme-color" content="#0A1F4A" />' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $img . 'favicon-32.png' ) . '" />' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'apple-touch-icon.png' ) . '" />' . "\n";
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', 'jnj_theme_head', 1 );

/**
 * 탭 제목: "재능동행 | 제이앤제이(J&J)" 형식
 */
function jnj_theme_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'jnj_theme_title_separator' );

/**
 * 워드프레스 기본 이모지 변환 끄기 (일부 문자를 이미지로 바꿔 글꼴이 달라 보이는 것 방지)
 */
function jnj_theme_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'jnj_theme_disable_emoji' );
