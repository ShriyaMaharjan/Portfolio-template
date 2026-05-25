<footer id="site-footer" role="contentinfo">
  <div class="container">
    <div class="footer-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
        <span class="logo-icon">&#10022;</span>
        <?php bloginfo( 'name' ); ?>
      </a>
      <nav class="footer-links">
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#portfolio">Portfolio</a>
        <a href="#contact">Contact</a>
      </nav>
      <p class="footer-copy">
        &copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.
      </p>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>