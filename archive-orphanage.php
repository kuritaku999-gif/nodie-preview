<?php
/**
 * Archive: orphanage (拠点一覧)
 *
 * @package NODIE
 */

get_header();
?>

<div class="container">
  <div class="archive-head">
    <h1>グローバル拠点一覧</h1>
    <p>世界中に広がる、子どもたちの居場所。</p>
  </div>
</div>

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="bases__grid">
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post();
        $flag  = nodie_image_url( get_post_meta( get_the_ID(), '_nodie_flag', true ), '', 'thumbnail' );
        $photo = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'nodie-card' ) : nodie_img( 'photos/02_nepal_kathmandu_photo.png' );
        ?>
        <a href="<?php the_permalink(); ?>" class="base-card">
          <div class="base-card__head"><?php if ( $flag ) : ?><img src="<?php echo esc_url( $flag ); ?>" alt=""><?php endif; ?><?php the_title(); ?></div>
          <div class="base-card__photo">
            <img src="<?php echo esc_url( $photo ); ?>" alt="<?php the_title_attribute(); ?>">
          </div>
          <div class="base-card__body">
            <p class="base-card__desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
          </div>
        </a>
      <?php endwhile; else : ?>
        <p>拠点がまだ登録されていません。</p>
      <?php endif; ?>
    </div>
    <?php
    the_posts_pagination( array(
      'mid_size'  => 1,
      'prev_text' => '← 前へ',
      'next_text' => '次へ →',
    ) );
    ?>
  </div>
</section>

<?php
get_footer();
