<?php
/**
 * 동행의 기록 — 글 상세
 *
 * @package jnj-theme
 */

get_header();
?>
  <main id="main">
<?php get_template_part( 'template-parts/sub-visual-news' ); ?>

    <section class="section">
      <div class="container">
        <?php
        while ( have_posts() ) :
          the_post();
          $jnj_newer = get_next_post();
          $jnj_older = get_previous_post();
          ?>
          <article class="detail">
            <header class="detail__head">
              <span class="chip"><?php echo esc_html( jnj_post_category() ); ?></span>
              <h2 class="detail__title"><?php the_title(); ?></h2>
              <div class="detail__meta"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( jnj_date() ); ?></time></div>
            </header>
            <?php if ( has_post_thumbnail() ) : ?>
              <figure class="detail__cover"><?php the_post_thumbnail( 'full', array( 'alt' => '' ) ); ?></figure>
            <?php endif; ?>
            <div class="detail__body"><?php the_content(); ?></div>
            <nav class="detail__nav" aria-label="이전 글 다음 글">
              <?php foreach ( array( '다음 글' => $jnj_newer, '이전 글' => $jnj_older ) as $jnj_label => $jnj_item ) : ?>
                <?php if ( $jnj_item ) : ?>
                  <a href="<?php echo esc_url( get_permalink( $jnj_item ) ); ?>"><span><?php echo esc_html( $jnj_label ); ?></span><strong><?php echo esc_html( get_the_title( $jnj_item ) ); ?></strong></a>
                <?php else : ?>
                  <a aria-disabled="true" style="pointer-events:none"><span><?php echo esc_html( $jnj_label ); ?></span><strong style="color:var(--text-disabled)"><?php echo esc_html( $jnj_label ); ?>이 없습니다</strong></a>
                <?php endif; ?>
              <?php endforeach; ?>
            </nav>
            <div class="detail__foot"><a href="<?php echo esc_url( jnj_page_url( 'news' ) ); ?>" class="btn btn--ghost"><svg aria-hidden="true"><use href="#i-list"/></svg>목록</a></div>
          </article>
        <?php endwhile; ?>
      </div>
    </section>
  </main>

<?php
get_footer();
