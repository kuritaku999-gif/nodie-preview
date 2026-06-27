<?php
/**
 * Front page (top)
 *
 * @package NODIE
 */

get_header();

/** Multiline → safe <br> output. */
function nodie_multiline( $text ) {
	return nl2br( esc_html( $text ) );
}

$hero_img    = nodie_image_url( get_theme_mod( 'nodie_hero_image' ), 'photos/01_hero_children_hugging.png', 'full' );
$hero_img_t  = nodie_image_url( get_theme_mod( 'nodie_hero_image_tablet' ), 'photos/hero_mobile.png', 'full' );
$belief_img  = nodie_image_url( get_theme_mod( 'nodie_belief_photo' ), 'photos/about_children.png', 'large' );
$story_img   = nodie_image_url( get_theme_mod( 'nodie_story_image' ), 'photos/our_story_kids.png', 'large' );
$promise_img = nodie_image_url( get_theme_mod( 'nodie_promise_image' ), 'photos/07_our_promise_hands.png', 'large' );
$ww_map      = nodie_image_url( get_theme_mod( 'nodie_ww_map' ), 'graphics/world_map_graphic.png', 'full' );
$cta_img     = nodie_image_url( get_theme_mod( 'nodie_cta_image' ), 'photos/08_bottom_bubble_girl.png', 'large' );
$ns_icons    = array( 'graphics/1.png', 'graphics/2.png', 'graphics/3.png', 'graphics/4.png' );
?>

<!-- ============ HERO ============ -->
<style>
  .hero {
    background-image:
      linear-gradient(100deg, var(--cream-bg) 30%, rgba(251,247,240,.5) 48%, rgba(251,247,240,0) 70%),
      url('<?php echo esc_url( $hero_img ); ?>');
  }
  @media (max-width: 980px) {
    .hero {
      background-image:
        linear-gradient(118deg, rgba(251,247,240,.93) 0%, rgba(251,247,240,.55) 46%, rgba(251,247,240,.12) 100%),
        url('<?php echo esc_url( $hero_img_t ); ?>');
    }
  }
</style>
<section class="hero">
  <div class="container hero__inner">
    <h1 class="hero__title"><?php echo nodie_multiline( nodie_opt( 'nodie_hero_title' ) ); ?></h1>
    <p class="hero__sub"><?php echo nodie_multiline( nodie_opt( 'nodie_hero_sub' ) ); ?></p>
  </div>
</section>

<!-- ============ GLOBAL BASES ============ -->
<section class="section bases" id="bases">
  <div class="container">
    <div class="sec-head">
      <p class="ja"><span class="accent">NØDiE</span> <?php echo esc_html( nodie_opt( 'nodie_bases_head' ) ); ?></p>
      <p class="lead"><?php echo esc_html( nodie_opt( 'nodie_bases_lead' ) ); ?></p>
    </div>
    <div class="bases__grid">
      <?php
      $bases = new WP_Query( array(
        'post_type'      => 'orphanage',
        'posts_per_page' => 8,
        'orderby'        => 'menu_order date',
        'order'          => 'ASC',
      ) );
      if ( $bases->have_posts() ) :
        while ( $bases->have_posts() ) : $bases->the_post();
          $flag    = nodie_image_url( get_post_meta( get_the_ID(), '_nodie_flag', true ), '', 'thumbnail' );
          $photo   = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'nodie-card' ) : nodie_img( 'photos/02_nepal_kathmandu_photo.png' );
          ?>
          <a href="<?php the_permalink(); ?>" class="base-card">
            <div class="base-card__head"><?php if ( $flag ) : ?><img src="<?php echo esc_url( $flag ); ?>" alt=""><?php endif; ?><?php the_title(); ?></div>
            <div class="base-card__photo">
              <img src="<?php echo esc_url( $photo ); ?>" alt="<?php the_title_attribute(); ?>">
            </div>
            <div class="base-card__body">
              <p class="base-card__desc"><?php echo nodie_multiline( get_the_excerpt() ); ?></p>
            </div>
          </a>
          <?php
        endwhile;
        wp_reset_postdata();
      else :
        echo '<p>拠点がまだ登録されていません。「拠点（孤児院）」から追加してください。</p>';
      endif;
      ?>
    </div>
  </div>
</section>

<!-- ============ BELIEF / NAME STORY ============ -->
<section class="section" id="belief">
  <div class="container">
    <div class="card-panel belief-namestory">

      <div class="bn-belief">
        <div class="bn-belief__text">
          <h2 class="panel-title">
            <svg class="panel-icon" viewBox="0 0 48 40" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M24 35C9 25 4 18 7.5 12.5 10 8.6 15.6 9 19 13l5 6 5-6c3.4-4 9-4.4 11.5-.5C44 18 39 25 24 35z"/><path d="M19 13c-2.4 2.2-2.4 6.8 0 9M29 13c2.4 2.2 2.4 6.8 0 9"/></svg>
            <span class="pt-pc"><?php echo esc_html( nodie_opt( 'nodie_belief_title' ) ); ?></span>
            <span class="pt-tablet">NØDiE について</span>
          </h2>
          <p class="belief-text"><?php echo nodie_multiline( nodie_opt( 'nodie_belief_text' ) ); ?></p>
        </div>
        <div class="bn-belief__photo">
          <img src="<?php echo esc_url( $belief_img ); ?>" alt="">
        </div>
      </div>

      <div class="bn-namestory">
        <div class="namestory__head">
          <h3><?php echo esc_html( nodie_opt( 'nodie_ns_head' ) ); ?></h3>
          <p><?php echo esc_html( nodie_opt( 'nodie_ns_sub' ) ); ?></p>
        </div>
        <div class="namestory__grid">
          <?php foreach ( array( 1, 2, 3, 4 ) as $n ) : ?>
          <div class="ns-item">
            <p class="ns-key"><?php echo esc_html( nodie_opt( "nodie_ns{$n}_key" ) ); ?></p>
            <img src="<?php echo esc_url( nodie_img( $ns_icons[ $n - 1 ] ) ); ?>" alt="">
            <p class="ns-word"><?php echo esc_html( nodie_opt( "nodie_ns{$n}_word" ) ); ?></p>
            <p class="ns-desc"><?php echo nodie_multiline( nodie_opt( "nodie_ns{$n}_desc" ) ); ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ STORY / PROMISE ============ -->
<section class="section section--tight">
  <div class="container">
    <div class="story-row">

      <div class="story-card story-card--story">
        <img class="bg" src="<?php echo esc_url( $story_img ); ?>" alt="">
        <div class="veil"></div>
        <div class="story-card__inner">
          <p class="story-card__label">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5h7v15H4zM13 5h7v15h-7z"/></svg>
            Our Story
          </p>
          <p><?php echo nodie_multiline( nodie_opt( 'nodie_story_text' ) ); ?></p>
        </div>
      </div>

      <div class="story-card story-card--promise">
        <img class="bg" src="<?php echo esc_url( $promise_img ); ?>" alt="">
        <div class="veil"></div>
        <div class="story-card__inner">
          <p class="promise-eyebrow"><?php echo esc_html( nodie_opt( 'nodie_promise_eyebrow' ) ); ?></p>
          <p class="promise-big"><?php echo nodie_multiline( nodie_opt( 'nodie_promise_big' ) ); ?></p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ WORLDWIDE ============ -->
<section class="section worldwide" id="worldwide">
  <div class="container">
    <div class="ww-grid">
      <div class="ww-left">
        <h2 class="panel-title">
          <svg class="panel-icon" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 2.5 15.5 0 18M12 3c-2.5 2.5-2.5 15.5 0 18"/></svg>
          Worldwide
        </h2>
        <p class="ww-lead">世界中に、居場所を。</p>
        <p><?php echo nodie_multiline( nodie_opt( 'nodie_ww_text' ) ); ?></p>
        <a href="<?php echo esc_url( nodie_opt( 'nodie_ww_more_url' ) ); ?>" class="btn btn--line">もっと見る →</a>
      </div>
      <div class="ww-map">
        <img src="<?php echo esc_url( $ww_map ); ?>" alt="NØDiE 拠点マップ">
      </div>
      <div class="ww-stats">
        <p class="ww-stats__head">いま、つながっている未来</p>
        <?php
        $stat_icons = array(
          '<svg class="stat__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21s-6-5.2-6-10a6 6 0 1112 0c0 4.8-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>',
          '<svg class="stat__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 6.5a3 3 0 010 5M19 20c0-2.4-1-4.5-2.6-5.6"/></svg>',
          '<svg class="stat__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="3.2"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>',
          '<svg class="stat__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20s-6-4-6-9a6 6 0 0112 0c0 5-6 9-6 9z" opacity=".4"/><path d="M8.5 11l2 2 4.5-4.5"/></svg>',
        );
        foreach ( array( 1, 2, 3, 4 ) as $n ) : ?>
        <div class="stat">
          <?php echo $stat_icons[ $n - 1 ]; // phpcs:ignore ?>
          <div>
            <p class="stat__label"><?php echo esc_html( nodie_opt( "nodie_stat{$n}_label" ) ); ?></p>
            <p class="stat__num"><?php echo esc_html( nodie_opt( "nodie_stat{$n}_num" ) ); ?><small> <?php echo esc_html( nodie_opt( "nodie_stat{$n}_small" ) ); ?></small></p>
            <?php $stat_note = nodie_opt( "nodie_stat{$n}_note" ); if ( $stat_note ) : ?><p class="stat__note"><?php echo esc_html( $stat_note ); ?></p><?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ============ CTA BANNER ============ -->
<section class="section section--tight" id="cta">
  <div class="container">
    <div class="cta-banner">
      <div class="cta-banner__photo">
        <img src="<?php echo esc_url( $cta_img ); ?>" alt="">
      </div>
      <div class="cta-banner__body">
        <p class="cta-banner__title"><?php echo esc_html( nodie_opt( 'nodie_cta_title' ) ); ?></p>
        <p class="cta-banner__sub"><?php echo esc_html( nodie_opt( 'nodie_cta_sub' ) ); ?></p>
        <div class="cta-actions">
          <a href="<?php echo nodie_donate_url(); ?>" class="btn btn--red"><?php echo nodie_heart_svg(); ?>寄付で支援する</a>
          <a href="<?php echo esc_url( nodie_opt( 'nodie_cta_btn2_url' ) ); ?>" class="btn btn--ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5h7v15H4zM13 5h7v15h-7z"/></svg>
            <?php echo esc_html( nodie_opt( 'nodie_cta_btn2_label' ) ); ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ BELIEVERS / NØDiE の想い ============ -->
<section class="section believers" id="believers">
  <div class="container">
    <div class="believers-head">
      <h2>NØDiE の想い</h2>
      <p>子どもたちの未来のために、共に歩んでくれる仲間たちです。</p>
    </div>
    <div class="believers-grid">
      <?php
      $nodie_believers = array(
        array( 'supporters/left_supporter_01.jpg', '山本 優子さん', '東京都' ),
        array( 'supporters/left_supporter_02.jpg', '佐藤 健一さん', '大阪府' ),
        array( 'supporters/right_supporter_03.jpg', '田中 翔太さん', '福岡県' ),
        array( 'supporters/right_supporter_01.jpg', 'Emily Brown さん', 'Australia' ),
        array( 'supporters/right_supporter_02.jpg', '鈴木ファミリー', '愛知県' ),
        array( 'supporters/right_supporter_04.jpg', '(株)グローバルリンク', '東京都' ),
      );
      foreach ( $nodie_believers as $b ) : ?>
      <div class="believer">
        <img src="<?php echo esc_url( nodie_img( $b[0] ) ); ?>" alt="">
        <p class="b-name"><?php echo esc_html( $b[1] ); ?></p>
        <p class="b-loc"><?php echo esc_html( $b[2] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
get_footer();
