<?php
/**
 * Single orphanage (拠点詳細)
 *
 * @package NODIE
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pid = get_the_ID();

	$hero_bg   = has_post_thumbnail() ? get_the_post_thumbnail_url( $pid, 'nodie-hero' ) : nodie_img( 'detail/01_left_hero_orphanage.jpg' );
	$city_en   = nodie_meta( '_nodie_city_en', $pid );
	$lead      = nodie_meta( '_nodie_lead', $pid );
	$year      = nodie_meta( '_nodie_year', $pid );
	$children  = nodie_meta( '_nodie_children', $pid );
	$staff     = nodie_meta( '_nodie_staff', $pid );
	$age       = nodie_meta( '_nodie_age', $pid );
	$need      = nodie_meta( '_nodie_need', $pid );

	$thumbs    = array_filter( array_map( 'intval', explode( ',', (string) nodie_meta( '_nodie_thumbs', $pid ) ) ) );
	$gallery   = array_filter( array_map( 'intval', explode( ',', (string) nodie_meta( '_nodie_gallery', $pid ) ) ) );

	$owner_name    = nodie_meta( '_nodie_owner_name', $pid );
	$owner_name_en = nodie_meta( '_nodie_owner_name_en', $pid );
	$owner_photo   = nodie_image_url( get_post_meta( $pid, '_nodie_owner_photo', true ), 'detail/10_right_owner_portrait.jpg', 'large' );
	$owner_text    = nodie_meta( '_nodie_owner_text', $pid );
	$owner_quote   = nodie_meta( '_nodie_owner_quote', $pid );

	$supporters = get_post_meta( $pid, '_nodie_supporters', true );
	$supporters = is_array( $supporters ) ? $supporters : array();
	?>

<!-- ============ BREADCRUMB ============ -->
<div class="container">
  <nav class="breadcrumb">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="sep">›</span>
    <a href="<?php echo esc_url( get_post_type_archive_link( 'orphanage' ) ); ?>">拠点一覧</a><span class="sep">›</span>
    <span><?php the_title(); ?></span>
  </nav>
</div>

<!-- ============ DETAIL HERO ============ -->
<div class="container">
  <section class="detail-hero">
    <img class="bg" src="<?php echo esc_url( $hero_bg ); ?>" alt="<?php the_title_attribute(); ?>">
    <div class="veil"></div>
    <div class="detail-hero__inner">
      <h1 class="detail-hero__title"><?php the_title(); ?></h1>
      <?php if ( $city_en ) : ?><p class="detail-hero__en"><?php echo esc_html( $city_en ); ?></p><?php endif; ?>
      <?php if ( $lead ) : ?><p class="detail-hero__lead"><?php echo nl2br( esc_html( $lead ) ); ?></p><?php endif; ?>
    </div>
  </section>
</div>

<!-- ============ STATS CARD ============ -->
<?php if ( $year || $children || $staff || $age ) : ?>
<div class="container">
  <div class="stats-card">
    <ul>
      <li>
        <span class="s-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>開設年</span>
        <span class="s-val"><?php echo esc_html( $year ); ?><small> 年</small></span>
      </li>
      <li>
        <span class="s-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 6.5a3 3 0 010 5"/></svg>子どもたちの数</span>
        <span class="s-val"><?php echo esc_html( $children ); ?><small> 名</small></span>
      </li>
      <li>
        <span class="s-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="3.2"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>スタッフ数</span>
        <span class="s-val"><?php echo esc_html( $staff ); ?><small> 名</small></span>
      </li>
      <li>
        <span class="s-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>対象年齢</span>
        <span class="s-val"><?php echo esc_html( $age ); ?></span>
      </li>
    </ul>
  </div>
</div>
<?php endif; ?>

<!-- ============ ABOUT ============ -->
<section class="section">
  <div class="container">
    <h2 class="block-title"><span class="bar"></span>この孤児院について</h2>
    <div class="about-text"><?php the_content(); ?></div>
    <?php if ( $thumbs ) : ?>
    <div class="thumb-row">
      <?php foreach ( array_slice( $thumbs, 0, 3 ) as $tid ) : echo wp_get_attachment_image( $tid, 'large' ); endforeach; ?>
    </div>
    <div class="center-btn"><a href="<?php echo esc_url( get_post_type_archive_link( 'orphanage' ) ); ?>" class="btn btn--line">写真をもっと見る →</a></div>
    <?php endif; ?>
  </div>
</section>

<!-- ============ GALLERY ============ -->
<?php if ( $gallery ) : ?>
<section class="section section--tight">
  <div class="container">
    <h2 class="block-title"><span class="bar"></span>孤児院の様子</h2>
    <div class="gallery-grid">
      <?php foreach ( $gallery as $gid ) : echo wp_get_attachment_image( $gid, 'large' ); endforeach; ?>
    </div>
    <div class="center-btn"><a href="<?php echo esc_url( get_post_type_archive_link( 'orphanage' ) ); ?>" class="btn btn--line">もっと見る →</a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ USAGE ============ -->
<section class="section section--tight">
  <div class="container">
    <h2 class="block-title"><span class="bar"></span>支援の使い道</h2>
    <div class="usage-grid">
      <div class="usage-item">
        <svg class="u-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 11h16a8 8 0 01-16 0z"/><path d="M6 11V8a6 6 0 0112 0v3M3 20h18"/></svg>
        <p class="u-name">食事・栄養支援</p>
      </div>
      <div class="usage-item">
        <svg class="u-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 6c-2-1.3-4.7-1.5-7-1v13c2.3-.5 5-.3 7 1 2-1.3 4.7-1.5 7-1V5c-2.3-.5-5-.3-7 1z"/><path d="M12 6v13"/></svg>
        <p class="u-name">教育・学用品</p>
      </div>
      <div class="usage-item">
        <svg class="u-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 21s-7-4.3-9.3-8.6C1.2 9.5 2.6 6 6 6c1.9 0 3.1 1 4 2.2C10.9 7 12.1 6 14 6c3.4 0 4.8 3.5 3.3 6.4C15 16.7 12 21 12 21z"/><path d="M12 10v4M10 12h4"/></svg>
        <p class="u-name">医療・衛生ケア</p>
      </div>
      <div class="usage-item">
        <svg class="u-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 21V10l9-6 9 6v11"/><path d="M9 21v-6h6v6"/></svg>
        <p class="u-name">施設修繕・改善</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ NEED / CTA ============ -->
<?php if ( $need ) : ?>
<section class="section section--tight">
  <div class="container">
    <div class="need-box">
      <h3>今、必要な支援</h3>
      <p><?php echo nl2br( esc_html( $need ) ); ?></p>
      <a href="<?php echo nodie_donate_url(); ?>" class="btn btn--red"><?php echo nodie_heart_svg(); ?>寄付で支援する</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ OWNER ============ -->
<?php if ( $owner_name || $owner_text ) : ?>
<section class="section">
  <div class="container">
    <h2 class="block-title"><span class="bar"></span>オーナー紹介</h2>
    <div class="owner">
      <div class="owner__photo">
        <img src="<?php echo esc_url( $owner_photo ); ?>" alt="<?php echo esc_attr( $owner_name ); ?>">
      </div>
      <div class="owner__info">
        <p class="owner__eyebrow">OWNER</p>
        <p class="owner__name"><?php echo esc_html( $owner_name ); ?><?php if ( $owner_name_en ) : ?><small><?php echo esc_html( $owner_name_en ); ?></small><?php endif; ?></p>
        <?php if ( $owner_text ) : ?><p class="owner__text"><?php echo nl2br( esc_html( $owner_text ) ); ?></p><?php endif; ?>
        <?php if ( $owner_quote ) : ?><p class="owner__quote">「<?php echo esc_html( $owner_quote ); ?>」</p><?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ SUPPORTERS ============ -->
<?php if ( $supporters ) : ?>
<section class="section section--tight">
  <div class="container">
    <h2 class="block-title" style="justify-content:center;"><span class="bar"></span>支えてくれているサポーターの皆さま</h2>
    <p style="text-align:center; color:var(--ink-soft); font-size:14px; margin:-6px 0 30px;">この孤児院の活動は、たくさんの温かいご支援によって支えられています。</p>
    <div class="supporters-grid">
      <?php foreach ( $supporters as $sup ) :
        $sp = isset( $sup['photo'] ) ? (int) $sup['photo'] : 0;
        $su = $sp ? wp_get_attachment_image_url( $sp, 'thumbnail' ) : nodie_img( 'supporters/left_supporter_01.jpg' );
        ?>
        <div class="sup-item">
          <img src="<?php echo esc_url( $su ); ?>" alt="">
          <p class="sup-name"><?php echo esc_html( $sup['name'] ); ?></p>
          <p class="sup-loc"><?php echo esc_html( $sup['loc'] ); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="center-btn"><a href="<?php echo nodie_donate_url(); ?>" class="btn btn--line">すべてのサポーターを見る →</a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ DETAIL CTA ============ -->
<section class="section section--tight" id="detail-cta">
  <div class="container">
    <div class="detail-cta">
      <div class="detail-cta__photo">
        <img src="<?php echo esc_url( nodie_img( 'detail/11_right_footer_child.jpg' ) ); ?>" alt="">
      </div>
      <div class="detail-cta__body">
        <p class="detail-cta__title">子どもたちの未来のために、<br>あなたの力を貸してください。</p>
        <div class="cta-actions">
          <a href="<?php echo nodie_donate_url(); ?>" class="btn btn--red"><?php echo nodie_heart_svg(); ?>寄付で支援する</a>
          <a href="<?php echo esc_url( home_url( '/#worldwide' ) ); ?>" class="btn btn--ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5h7v15H4zM13 5h7v15h-7z"/></svg>
            活動をもっと知る
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
endwhile;
get_footer();
