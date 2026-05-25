<?php
function shriya_fallback_nav() { ?>
    <a href="#about">About</a>
    <a href="#portfolio">Portfolio</a>
    <a href="#services">Services</a>
    <a href="#testimonials">Testimonials</a>
<?php }

class Shriya_Nav_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $url     = $item->url;
        $output .= '<a href="' . esc_url( $url ) . '">' . esc_html( $item->title ) . '</a>';
    }
}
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

<header id="site-header">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
        <span class="logo-icon">&#10022;</span>
        <span><?php bloginfo( 'name' ); ?></span>
    </a>

    <nav class="main-nav" id="main-nav">
        <?php wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new Shriya_Nav_Walker(),
            'fallback_cb'    => 'shriya_fallback_nav',
        )); ?>
        <a href="#contact" class="nav-cta">Let's Talk</a>
    </nav>

    <button class="hamburger" id="hamburger" aria-label="Toggle menu">
        <span></span>
        <span></span>
        <span></span>
    </button>
</header>