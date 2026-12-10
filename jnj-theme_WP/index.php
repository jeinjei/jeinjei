<?php
/**
 * 기본 템플릿 — 위의 전용 템플릿에 해당하지 않는 페이지·글 목록·404에 사용
 *
 * @package jnj-theme
 */

get_header();
?>
  <main id="main">
    <section class="sub-visual">
      <div class="sub-visual__bg" aria-hidden="true"><img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?w=2000&q=75&auto=format&fit=crop" alt="" /></div>
      <div class="sub-visual__inner">
        <span class="overline hero__fade">Jei&amp;Jei</span>
        <h1><span class="line"><span><?php echo esc_html( is_404() ? '페이지를 찾을 수 없습니다' : ( is_singular() ? get_the_title() : wp_strip_all_tags( get_the_archive_title() ) ) ); ?></span></span></h1>
        <ol class="breadcrumb hero__fade"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">홈</a></li><li><?php echo esc_html( is_404() ? '404' : ( is_singular() ? get_the_title() : wp_strip_all_tags( get_the_archive_title() ) ) ); ?></li></ol>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <?php if ( is_404() ) : ?>
          <div class="empty"><strong>페이지를 찾을 수 없습니다</strong>주소가 바뀌었거나 삭제된 페이지입니다.<div style="margin-top:32px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--ghost">홈으로</a></div></div>
        <?php elseif ( is_singular() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <div class="detail"><div class="detail__body"><?php the_content(); ?></div></div>
          <?php endwhile; ?>
        <?php elseif ( have_posts() ) : ?>
          <div class="news-grid">
            <?php
            while ( have_posts() ) {
              the_post();
              jnj_news_card( get_post() );
            }
            ?>
          </div>
        <?php else : ?>
          <div class="empty"><strong>등록된 글이 없습니다</strong></div>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php
get_footer();
