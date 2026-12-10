<?php
/**
 * 동행의 기록 — 카드 · 날짜 · 메인 페이지 목록
 *
 * @package jnj-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 날짜: 2026.11.03
 */
function jnj_date( $post = null ) {
	return get_the_date( 'Y.m.d', $post );
}

/**
 * 3일 이내 새 글인지
 */
function jnj_is_new( $post = null ) {
	return ( time() - get_post_time( 'U', true, $post ) ) < 3 * DAY_IN_SECONDS;
}

/**
 * 글의 대표 분류 이름 (지정 분류 중 첫 번째)
 */
function jnj_post_category( $post = null ) {
	$cats = get_the_category( $post ? $post->ID : 0 );
	foreach ( $cats as $cat ) {
		if ( in_array( $cat->name, jnj_news_categories(), true ) ) {
			return $cat->name;
		}
	}
	return $cats && 'uncategorized' !== $cats[0]->slug ? $cats[0]->name : '소식';
}

/**
 * 대표 이미지 <img> (없으면 빈 문자열)
 */
function jnj_thumb( $post = null ) {
	return has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, 'large', array( 'alt' => '', 'loading' => 'lazy' ) ) : '';
}

/**
 * 동행의 기록 목록 카드
 */
function jnj_news_card( $post ) {
	?>
	<a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="n-card">
		<div class="n-card__thumb"><?php echo jnj_thumb( $post ); // phpcs:ignore ?></div>
		<div class="n-card__body">
			<span class="chip"><?php echo esc_html( jnj_post_category( $post ) ); ?></span>
			<h2 class="n-card__title"><?php echo esc_html( get_the_title( $post ) ); ?></h2>
			<time class="n-card__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $post ) ); ?>"><?php echo esc_html( jnj_date( $post ) ); ?></time>
		</div>
	</a>
	<?php
}

/**
 * 메인 — 최근 소식 3건
 */
function jnj_home_news() {
	$posts = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
	if ( ! $posts ) {
		echo '<p class="empty">등록된 소식이 없습니다.</p>';
		return;
	}
	foreach ( $posts as $post ) {
		?>
		<a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="h-news">
			<div class="h-news__thumb"><?php echo jnj_thumb( $post ); // phpcs:ignore ?></div>
			<div>
				<span class="chip"><?php echo esc_html( jnj_post_category( $post ) ); ?></span>
				<h3 class="n-card__title"><?php echo esc_html( get_the_title( $post ) ); ?></h3>
				<time class="n-card__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $post ) ); ?>"><?php echo esc_html( jnj_date( $post ) ); ?></time>
			</div>
		</a>
		<?php
	}
}

/**
 * 메인 — 공지 5건 (동행의 기록 '공지' 분류)
 */
function jnj_home_notice() {
	$term  = get_term_by( 'name', '공지', 'category' );
	$posts = $term ? get_posts( array( 'numberposts' => 5, 'cat' => $term->term_id ) ) : array();
	if ( ! $posts ) {
		echo '<p class="empty">등록된 공지사항이 없습니다.</p>';
		return;
	}
	foreach ( $posts as $post ) {
		?>
		<a href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			<span class="t"><span><?php echo esc_html( get_the_title( $post ) ); ?></span><?php echo jnj_is_new( $post ) ? '<i class="new-badge" aria-label="새 글">N</i>' : ''; ?></span>
			<span class="d"><?php echo esc_html( jnj_date( $post ) ); ?></span>
		</a>
		<?php
	}
}

/**
 * 메인 "Letter from the Field"에 쓸 소식 (가져온 글의 _jnj_import_id로 찾음)
 * 글이 없으면 동행의 기록 목록과 기본 사진으로 대신합니다.
 */
function jnj_story_post( $import_id ) {
	$story = array(
		'url' => jnj_link( 'news' ),
		'img' => 'https://ohhanil.github.io/jeinjei/images/news/' . $import_id . '/01.jpg',
	);
	$found = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_jnj_import_id', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $import_id, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
		)
	);
	if ( $found ) {
		$story['url'] = get_permalink( $found[0] );
		$img          = get_the_post_thumbnail_url( $found[0], 'large' );
		if ( $img ) {
			$story['img'] = $img;
		}
	}
	return $story;
}
