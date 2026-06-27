<?php
/**
 * Header
 *
 * @package NODIE
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ============ HEADER ============ -->
<header class="site-header">
  <div class="container site-header__inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
      <?php if ( has_custom_logo() ) :
        the_custom_logo();
      else : ?>
        <img src="<?php echo esc_url( nodie_img( 'graphics/logo.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>">
      <?php endif; ?>
      <small>ノーディ</small>
    </a>

    <nav class="site-nav">
      <?php
      if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array(
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => '',
          'depth'          => 1,
        ) );
      } else {
        echo '<ul>';
        echo '<li><a href="' . esc_url( home_url( '/#bases' ) ) . '">グローバル拠点</a></li>';
        echo '<li><a href="' . esc_url( home_url( '/#belief' ) ) . '">想い</a></li>';
        echo '<li><a href="' . esc_url( home_url( '/#worldwide' ) ) . '">活動</a></li>';
        echo '<li><a href="' . esc_url( get_post_type_archive_link( 'orphanage' ) ) . '">拠点一覧</a></li>';
        echo '</ul>';
      }
      ?>
    </nav>

    <div class="header-actions">
      <a href="<?php echo nodie_donate_url(); ?>" class="btn btn--red btn--sm">
        <?php echo nodie_heart_svg(); ?>
        寄付する
      </a>
      <button class="hamburger" aria-label="メニュー" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>

<!-- ============ MOBILE NAV ============ -->
<div class="mobile-nav">
  <?php
  if ( has_nav_menu( 'primary' ) ) {
    wp_nav_menu( array(
      'theme_location' => 'primary',
      'container'      => false,
      'depth'          => 1,
    ) );
  } else {
    echo '<ul>';
    echo '<li><a href="' . esc_url( home_url( '/#bases' ) ) . '">グローバル拠点</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/#belief' ) ) . '">想い</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/#worldwide' ) ) . '">活動</a></li>';
    echo '<li><a href="' . esc_url( get_post_type_archive_link( 'orphanage' ) ) . '">拠点一覧</a></li>';
    echo '</ul>';
  }
  ?>
  <a href="<?php echo nodie_donate_url(); ?>" class="btn btn--red"><?php echo nodie_heart_svg(); ?>寄付で支援する</a>
</div>
