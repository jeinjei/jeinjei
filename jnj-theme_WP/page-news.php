<?php
/**
 * 동행의 기록 페이지 템플릿 — 고정 페이지 슬러그 'news'
 * 글은 관리자 화면의 '글'에서 작성하고, 분류는 '카테고리'로 지정합니다.
 * 주소 조건: ?category=분류이름  ?q=검색어  ?pg=페이지
 *
 * @package jnj-theme
 */

get_header();

$jnj_per_page = 9;
$jnj_category = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$jnj_q        = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$jnj_page     = isset( $_GET['pg'] ) ? max( 1, absint( $_GET['pg'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification

$jnj_args = array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => $jnj_per_page,
	'paged'          => $jnj_page,
);
if ( $jnj_q ) {
	$jnj_args['s'] = $jnj_q;
}
if ( $jnj_category ) {
	$jnj_term             = get_term_by( 'name', $jnj_category, 'category' );
	$jnj_args['cat']      = $jnj_term ? $jnj_term->term_id : -1;
	$jnj_args['post__in'] = $jnj_term ? array() : array( 0 );
}
$jnj_query = new WP_Query( $jnj_args );
$jnj_base  = jnj_page_url( 'news' );

// 현재 조건을 유지한 주소
$jnj_url = function ( $changes ) use ( $jnj_base, $jnj_category, $jnj_q ) {
	$args = array_filter(
		array_merge( array( 'category' => $jnj_category, 'q' => $jnj_q ), $changes ),
		function ( $v ) {
			return '' !== $v && null !== $v && 1 !== $v;
		}
	);
	return add_query_arg( array_map( 'rawurlencode', array_map( 'strval', $args ) ), $jnj_base );
};
?>
  <main id="main">
<?php get_template_part( 'template-parts/sub-visual-news' ); ?>

    <section class="section">
      <div class="container">
        <div id="list-view">
          <div class="board-top">
            <nav class="filter" id="filter" aria-label="분류">
              <?php foreach ( array_merge( array( '' ), jnj_news_categories() ) as $jnj_cat ) : ?>
                <a href="<?php echo esc_url( $jnj_url( array( 'category' => $jnj_cat, 'pg' => null ) ) ); ?>" aria-current="<?php echo $jnj_cat === $jnj_category ? 'true' : 'false'; ?>"><?php echo esc_html( $jnj_cat ? $jnj_cat : '전체' ); ?></a>
              <?php endforeach; ?>
            </nav>
            <form class="search" id="search-form" role="search" method="get" action="<?php echo esc_url( $jnj_base ); ?>">
              <?php if ( $jnj_category ) : ?>
                <input type="hidden" name="category" value="<?php echo esc_attr( $jnj_category ); ?>" />
              <?php endif; ?>
              <?php if ( false !== strpos( $jnj_base, '?page_id=' ) ) : // 기본 주소 형식일 때 페이지 유지 ?>
                <input type="hidden" name="page_id" value="<?php echo esc_attr( get_queried_object_id() ); ?>" />
              <?php endif; ?>
              <label class="sr-only" for="q">소식 검색</label>
              <input type="search" id="q" name="q" placeholder="검색어를 입력하세요" value="<?php echo esc_attr( $jnj_q ); ?>" />
              <button type="submit" class="btn btn--primary"><svg aria-hidden="true"><use href="#i-search"/></svg><span class="sr-only">검색</span></button>
            </form>
          </div>
          <p class="board-count" id="board-count" style="margin-bottom:16px">총 <b><?php echo esc_html( number_format_i18n( $jnj_query->found_posts ) ); ?></b>건</p>

          <?php if ( $jnj_query->have_posts() ) : ?>
            <div class="news-grid" id="board-list">
              <?php
              foreach ( $jnj_query->posts as $jnj_post ) {
                jnj_news_card( $jnj_post );
              }
              ?>
            </div>
          <?php else : ?>
            <div class="empty"><strong><?php echo $jnj_q ? '검색 결과가 없습니다' : '등록된 소식이 없습니다'; ?></strong><?php echo $jnj_q ? '다른 검색어로 다시 찾아보세요.' : ''; ?></div>
          <?php endif; ?>

          <?php
          $jnj_pages = (int) $jnj_query->max_num_pages;
          if ( $jnj_pages > 1 ) :
            $jnj_start = max( 1, min( $jnj_page - 2, $jnj_pages - 4 ) );
            $jnj_end   = min( $jnj_pages, $jnj_start + 4 );
            ?>
            <nav class="pagination" id="pagination" aria-label="페이지">
              <?php if ( $jnj_page > 1 ) : ?>
                <a href="<?php echo esc_url( $jnj_url( array( 'pg' => $jnj_page - 1 ) ) ); ?>" aria-label="이전 페이지"><svg aria-hidden="true"><use href="#i-chev-left"/></svg></a>
              <?php else : ?>
                <span class="is-disabled" aria-hidden="true"><svg><use href="#i-chev-left"/></svg></span>
              <?php endif; ?>
              <?php for ( $jnj_i = $jnj_start; $jnj_i <= $jnj_end; $jnj_i++ ) : ?>
                <a href="<?php echo esc_url( $jnj_url( array( 'pg' => $jnj_i ) ) ); ?>"<?php echo $jnj_i === $jnj_page ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $jnj_i ); ?></a>
              <?php endfor; ?>
              <?php if ( $jnj_page < $jnj_pages ) : ?>
                <a href="<?php echo esc_url( $jnj_url( array( 'pg' => $jnj_page + 1 ) ) ); ?>" aria-label="다음 페이지"><svg aria-hidden="true"><use href="#i-chev-right"/></svg></a>
              <?php else : ?>
                <span class="is-disabled" aria-hidden="true"><svg><use href="#i-chev-right"/></svg></span>
              <?php endif; ?>
            </nav>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

<?php
wp_reset_postdata();
get_footer();
