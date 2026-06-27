<?php
/**
 * Footer
 *
 * @package NODIE
 */

$socials = array(
	'instagram' => array( 'Instagram', '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.3 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1 .4-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.3-2.2-.4a3.7 3.7 0 01-1.4-.9 3.7 3.7 0 01-.9-1.4c-.2-.4-.4-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.4 2.2-.4C8.4 2.2 8.8 2.2 12 2.2zm0 1.8c-3.1 0-3.5 0-4.7.1-1.1.1-1.7.2-2.1.4-.5.2-.9.4-1.3.8-.4.4-.6.8-.8 1.3-.2.4-.3 1-.4 2.1C2.6 8.5 2.6 8.9 2.6 12s0 3.5.1 4.7c.1 1.1.2 1.7.4 2.1.2.5.4.9.8 1.3.4.4.8.6 1.3.8.4.2 1 .3 2.1.4 1.2.1 1.6.1 4.7.1s3.5 0 4.7-.1c1.1-.1 1.7-.2 2.1-.4.5-.2.9-.4 1.3-.8.4-.4.6-.8.8-1.3.2-.4.3-1 .4-2.1.1-1.2.1-1.6.1-4.7s0-3.5-.1-4.7c-.1-1.1-.2-1.7-.4-2.1a3.5 3.5 0 00-.8-1.3 3.5 3.5 0 00-1.3-.8c-.4-.2-1-.3-2.1-.4-1.2-.1-1.6-.1-4.7-.1zM12 7.2a4.8 4.8 0 100 9.6 4.8 4.8 0 000-9.6zm0 7.9a3.1 3.1 0 110-6.2 3.1 3.1 0 010 6.2zm6.1-8.1a1.1 1.1 0 11-2.2 0 1.1 1.1 0 012.2 0z"/></svg>' ),
	'facebook'  => array( 'Facebook', '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.3-1.5 1.6-1.5h1.6V3.6c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.3H8.2V13h2.4v8h2.9z"/></svg>' ),
	'x'         => array( 'X', '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 3h3l-6.6 7.5L21.8 21h-6l-4.7-6.1L5.7 21h-3l7-8L2.5 3h6.1l4.2 5.6L17.5 3zm-1 16h1.6L8.1 4.7H6.4L16.5 19z"/></svg>' ),
	'youtube'   => array( 'YouTube', '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12s0-3-.4-4.4c-.2-.8-.8-1.4-1.6-1.6C18.5 5.5 12 5.5 12 5.5s-6.5 0-8 .5c-.8.2-1.4.8-1.6 1.6C2 9 2 12 2 12s0 3 .4 4.4c.2.8.8 1.4 1.6 1.6 1.5.5 8 .5 8 .5s6.5 0 8-.5c.8-.2 1.4-.8 1.6-1.6.4-1.4.4-4.4.4-4.4zM10 15V9l5.2 3-5.2 3z"/></svg>' ),
);
?>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
  <div class="container site-footer__inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
      <?php if ( has_custom_logo() ) {
        the_custom_logo();
      } else { ?>
        <img src="<?php echo esc_url( nodie_img( 'graphics/logo.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>">
      <?php } ?>
    </a>
    <p class="copy"><?php echo wp_kses_post( nodie_opt( 'nodie_footer_copy' ) ); ?></p>
    <div class="socials">
      <?php foreach ( $socials as $key => $data ) :
        $url = get_theme_mod( 'nodie_sns_' . $key, '' );
        $href = $url ? $url : '#'; ?>
        <a href="<?php echo esc_url( $href ); ?>" aria-label="<?php echo esc_attr( $data[0] ); ?>"<?php echo $url ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo $data[1]; // phpcs:ignore ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
