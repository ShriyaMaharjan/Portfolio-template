<?php
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'SHRIYA_VERSION', '1.0.0' );

function shriya_setup() {
    load_theme_textdomain( 'shriya-freelancer', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ));
    add_theme_support( 'customize-selective-refresh-widgets' );

    register_nav_menus( array(
        'primary' => 'Primary Navigation',
        'footer'  => 'Footer Navigation',
    ));

    add_image_size( 'shriya-portfolio', 800, 600, true );
    add_image_size( 'shriya-about',     500, 625, true );
}
add_action( 'after_setup_theme', 'shriya_setup' );

/* ============================================================
   ENQUEUE STYLES & SCRIPTS
   ============================================================ */
function shriya_assets() {
    wp_enqueue_style(
        'shriya-fonts',
        'https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'shriya-style',
        get_stylesheet_uri(),
        array( 'shriya-fonts' ),
        SHRIYA_VERSION
    );

    wp_enqueue_script(
        'shriya-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        SHRIYA_VERSION,
        true
    );

    wp_localize_script( 'shriya-main', 'shriyaData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'shriya_nonce' ),
    ));
}
add_action( 'wp_enqueue_scripts', 'shriya_assets' );

/* ============================================================
   CUSTOMIZER SETTINGS
   ============================================================ */
function shriya_customizer( $wp_customize ) {

    // HERO SECTION
    $wp_customize->add_section( 'shriya_hero', array(
        'title'    => 'Hero Section',
        'priority' => 30,
    ));

    $fields_hero = array(
        'hero_badge_text'  => array( 'label' => 'Badge Text',            'default' => 'Available for Freelance Work' ),
        'hero_title_line1' => array( 'label' => 'Title Line 1',          'default' => 'Freelance Web Developer' ),
        'hero_title_line2' => array( 'label' => 'Title Line 2 (Accent)', 'default' => 'Based in New York' ),
        'hero_description' => array( 'label' => 'Hero Description',      'default' => 'Expert development services by NYC-based freelancer for your website needs.' ),
        'hero_btn1_text'   => array( 'label' => 'Button 1 Text',         'default' => "Let's Connect" ),
        'hero_btn1_url'    => array( 'label' => 'Button 1 URL',          'default' => '#contact' ),
        'hero_btn2_text'   => array( 'label' => 'Button 2 Text',         'default' => 'Check My Work' ),
        'hero_btn2_url'    => array( 'label' => 'Button 2 URL',          'default' => '#portfolio' ),
    );

    foreach ( $fields_hero as $key => $args ) {
        $wp_customize->add_setting( $key, array( 'default' => $args['default'], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( $key, array( 'label' => $args['label'], 'section' => 'shriya_hero', 'type' => 'text' ) );
    }

    // ABOUT SECTION
    $wp_customize->add_section( 'shriya_about', array(
        'title'    => 'About Section',
        'priority' => 35,
    ));

    $fields_about = array(
        'about_name'        => array( 'label' => 'Your Name',         'default' => 'Shriya' ),
        'about_headline'    => array( 'label' => 'About Headline',    'default' => "I'm passionate about crafting exceptional websites." ),
        'about_description' => array( 'label' => 'About Description', 'default' => 'With a blend of design skills and coding expertise, I create unique online experiences that captivate users.' ),
        'about_stat1_num'   => array( 'label' => 'Stat 1 Number',     'default' => '5+' ),
        'about_stat1_label' => array( 'label' => 'Stat 1 Label',      'default' => 'Years Experience' ),
        'about_stat2_num'   => array( 'label' => 'Stat 2 Number',     'default' => '80+' ),
        'about_stat2_label' => array( 'label' => 'Stat 2 Label',      'default' => 'Projects Done' ),
        'about_stat3_num'   => array( 'label' => 'Stat 3 Number',     'default' => '30+' ),
        'about_stat3_label' => array( 'label' => 'Stat 3 Label',      'default' => 'Happy Clients' ),
        'about_twitter'     => array( 'label' => 'Twitter URL',       'default' => '#' ),
        'about_facebook'    => array( 'label' => 'Facebook URL',      'default' => '#' ),
        'about_linkedin'    => array( 'label' => 'LinkedIn URL',      'default' => '#' ),
        'about_github'      => array( 'label' => 'GitHub URL',        'default' => '#' ),
    );

    foreach ( $fields_about as $key => $args ) {
        $wp_customize->add_setting( $key, array( 'default' => $args['default'], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( $key, array( 'label' => $args['label'], 'section' => 'shriya_about', 'type' => 'text' ) );
    }

    $wp_customize->add_setting( 'about_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control(
        new WP_Customize_Media_Control(
            $wp_customize,
            'about_image',
            array(
                'label'     => 'About Photo',
                'section'   => 'shriya_about',
                'mime_type' => 'image',
            )
        )
    );

    // CONTACT SECTION
    $wp_customize->add_section( 'shriya_contact', array(
        'title'    => 'Contact Section',
        'priority' => 50,
    ));

    $fields_contact = array(
        'contact_email'    => array( 'label' => 'Email',         'default' => 'hello@shriya.com' ),
        'contact_phone'    => array( 'label' => 'Phone',         'default' => '+1 (555) 000-0000' ),
        'contact_location' => array( 'label' => 'Location',      'default' => 'New York, NY, USA' ),
        'contact_intro'    => array( 'label' => 'Contact Intro', 'default' => "Have a project in mind? Let's talk." ),
    );

    foreach ( $fields_contact as $key => $args ) {
        $wp_customize->add_setting( $key, array( 'default' => $args['default'], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( $key, array( 'label' => $args['label'], 'section' => 'shriya_contact', 'type' => 'text' ) );
    }
}
add_action( 'customize_register', 'shriya_customizer' );

/* ============================================================
   CONTACT FORM AJAX HANDLER
   ============================================================ */
function shriya_contact_form() {
    check_ajax_referer( 'shriya_nonce', 'nonce' );

    $name    = sanitize_text_field( isset( $_POST['name'] )    ? $_POST['name']    : '' );
    $email   = sanitize_email(      isset( $_POST['email'] )   ? $_POST['email']   : '' );
    $subject = sanitize_text_field( isset( $_POST['subject'] ) ? $_POST['subject'] : '' );
    $message = sanitize_textarea_field( isset( $_POST['message'] ) ? $_POST['message'] : '' );

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
        return;
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
        return;
    }

    $to      = get_option( 'admin_email' );
    $headers = array( 'Content-Type: text/html; charset=UTF-8', "Reply-To: {$name} <{$email}>" );
    $body    = '<p><strong>Name:</strong> ' . $name . '</p><p><strong>Email:</strong> ' . $email . '</p><p><strong>Subject:</strong> ' . $subject . '</p><p><strong>Message:</strong><br>' . nl2br( $message ) . '</p>';

    $sent = wp_mail( $to, 'Contact Form: ' . $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( array( 'message' => 'Message sent successfully! I will get back to you soon.' ) );
    } else {
        wp_send_json_error( array( 'message' => 'Something went wrong. Please try again.' ) );
    }
}
add_action( 'wp_ajax_shriya_contact',        'shriya_contact_form' );
add_action( 'wp_ajax_nopriv_shriya_contact', 'shriya_contact_form' );

/* ============================================================
   HELPER FUNCTIONS
   ============================================================ */
function js_option( $key, $fallback ) {
    return esc_html( get_theme_mod( $key, $fallback ) );
}

function js_option_url( $key, $fallback ) {
    return esc_url( get_theme_mod( $key, $fallback ) );
}