<?php
/**
 * Fallback template (posts, pages, search, 404).
 *
 * @package NODIE
 */

get_header();
?>

<section class="section">
  <div class="container" style="max-width:820px;">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?> style="margin-bottom:48px;">
          <h1 class="block-title" style="font-size:26px;"><span class="bar"></span><?php the_title(); ?></h1>
          <div class="about-text" style="max-width:none;">
            <?php
            if ( is_singular() ) {
              the_content();
            } else {
              the_excerpt();
              echo '<p><a class="btn btn--line" href="' . esc_url( get_permalink() ) . '">続きを読む →</a></p>';
            }
            ?>
          </div>
        </article>
      <?php endwhile; ?>
      <?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '← 前へ', 'next_text' => '次へ →' ) ); ?>
    <?php else : ?>
      <h1 class="block-title"><span class="bar"></span>ページが見つかりません</h1>
      <p class="about-text"><a class="btn btn--line" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップへ戻る →</a></p>
    <?php endif; ?>
  </div>
</section>

<?php
get_footer();
