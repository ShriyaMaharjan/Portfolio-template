<?php get_header(); ?>

<!-- HERO -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid-overlay"></div>
  <div class="hero-content">

    <div class="hero-badge">
      <span class="dot"></span>
      <?php echo js_option( 'hero_badge_text', 'Available for Freelance Work' ); ?>
    </div>

    <h1>
      <?php echo js_option( 'hero_title_line1', 'Freelance Web Developer' ); ?><br>
      <em><?php echo js_option( 'hero_title_line2', 'Based in New York' ); ?></em>
    </h1>

    <p class="hero-desc">
      <?php echo js_option( 'hero_description', 'Expert development services by NYC-based freelancer for your website needs.' ); ?>
    </p>

    <div class="hero-btns">
      <a href="<?php echo js_option_url( 'hero_btn1_url', '#contact' ); ?>" class="btn btn-primary">
        <?php echo js_option( 'hero_btn1_text', "Let's Connect" ); ?>
      </a>
      <a href="<?php echo js_option_url( 'hero_btn2_url', '#portfolio' ); ?>" class="btn btn-outline">
        <?php echo js_option( 'hero_btn2_text', 'Check My Work' ); ?>
      </a>
    </div>

  </div>
</section>

<!-- BRANDS -->
<section id="brands">
  <div class="container">
    <p class="brands-label">Proudly Collaborated With</p>
    <div class="brands-logos">
      <span class="brand-logo">&#9678; Logo</span>
      <span class="brand-logo">&#8734;&#8734;&#8734; Brand</span>
      <span class="brand-logo">&#11041; Startup</span>
      <span class="brand-logo">&#9635; Agency</span>
      <span class="brand-logo">&#9675; Client</span>
      <span class="brand-logo">&#9671; Ipsum</span>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="container">
    <div class="about-grid">

      <div class="about-image-wrap fade-up">
        <?php
        $about_img_id = get_theme_mod( 'about_image' );
        if ( $about_img_id ) {
            echo wp_get_attachment_image( $about_img_id, 'shriya-about', false, array( 'alt' => js_option( 'about_name', 'Shriya' ) ) );
        } else { ?>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/2.jpg"
            alt="<?php echo js_option( 'about_name', 'Shriya Maharjan' ); ?>">
        <?php } ?>

        <div class="about-socials">
          <?php if ( get_theme_mod( 'about_twitter' ) ) { ?>
            <a href="<?php echo js_option_url( 'about_twitter', '#' ); ?>" class="social-icon" target="_blank" rel="noopener" aria-label="Twitter">X</a>
          <?php } ?>
          <?php if ( get_theme_mod( 'about_facebook' ) ) { ?>
            <a href="<?php echo js_option_url( 'about_facebook', '#' ); ?>" class="social-icon" target="_blank" rel="noopener" aria-label="Facebook">f</a>
          <?php } ?>
          <?php if ( get_theme_mod( 'about_linkedin' ) ) { ?>
            <a href="<?php echo js_option_url( 'about_linkedin', '#' ); ?>" class="social-icon" target="_blank" rel="noopener" aria-label="LinkedIn">in</a>
          <?php } ?>
          <?php if ( get_theme_mod( 'about_github' ) ) { ?>
            <a href="<?php echo js_option_url( 'about_github', '#' ); ?>" class="social-icon" target="_blank" rel="noopener" aria-label="GitHub">GH</a>
          <?php } ?>
        </div>
      </div>

      <div class="about-text fade-up">
        <span class="section-label">About Me</span>
        <h2 class="section-title">
          <?php echo js_option( 'about_headline', "I'm passionate about crafting exceptional websites." ); ?>
        </h2>
        <p class="about-desc">
          <?php echo js_option( 'about_description', 'With a blend of design skills and coding expertise, I create unique online experiences that captivate users.' ); ?>
        </p>

        <a href="#contact" class="btn btn-primary">Work With Me</a>

        <div class="about-stats">
          <div class="stat-card">
            <div class="stat-number"><?php echo js_option( 'about_stat1_num', '5+' ); ?></div>
            <div class="stat-label"><?php echo js_option( 'about_stat1_label', 'Years Experience' ); ?></div>
          </div>
          <div class="stat-card">
            <div class="stat-number"><?php echo js_option( 'about_stat2_num', '80+' ); ?></div>
            <div class="stat-label"><?php echo js_option( 'about_stat2_label', 'Projects Done' ); ?></div>
          </div>
          <div class="stat-card">
            <div class="stat-number"><?php echo js_option( 'about_stat3_num', '30+' ); ?></div>
            <div class="stat-label"><?php echo js_option( 'about_stat3_label', 'Happy Clients' ); ?></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SERVICES -->
<section id="services">
  <div class="container">
    <span class="section-label fade-up">What I Do</span>
    <h2 class="section-title fade-up">Services</h2>
    <p class="section-subtitle fade-up">I provide end-to-end web development services from beautiful frontends to robust backends.</p>

    <div class="services-grid">

      <div class="service-card fade-up">
        <div class="service-icon">&#127912;</div>
        <h3>Front End</h3>
        <p>Proficient in designing beautiful and intuitive interfaces that enhance user experience, making your website a pleasure to navigate.</p>
        <ul>
          <li>HTML5, CSS3, JavaScript</li>
          <li>React, Vue, Alpine.js</li>
          <li>Responsive and Mobile-First</li>
        </ul>
      </div>

      <div class="service-card fade-up">
        <div class="service-icon">&#9881;</div>
        <h3>Back End</h3>
        <p>Building powerful, scalable server-side applications and APIs that power your digital products reliably.</p>
        <ul>
          <li>PHP, Node.js, Python</li>
          <li>REST APIs and GraphQL</li>
          <li>MySQL, PostgreSQL, MongoDB</li>
        </ul>
      </div>

      <div class="service-card fade-up">
        <div class="service-icon">&#128241;</div>
        <h3>WordPress</h3>
        <p>Custom WordPress theme and plugin development, WooCommerce stores, and performance optimization.</p>
        <ul>
          <li>Custom Themes and Plugins</li>
          <li>WooCommerce Stores</li>
          <li>Speed and SEO Optimization</li>
        </ul>
      </div>

      <div class="service-card fade-up">
        <div class="service-icon">&#128722;</div>
        <h3>E-Commerce</h3>
        <p>End-to-end online store development with seamless checkout, payment integrations, and inventory management.</p>
        <ul>
          <li>WooCommerce, Shopify</li>
          <li>Payment Gateways</li>
          <li>Conversion Optimization</li>
        </ul>
      </div>

      <div class="service-card fade-up">
        <div class="service-icon">&#128640;</div>
        <h3>Performance</h3>
        <p>Optimizing web applications for blazing speed, perfect Core Web Vitals scores, and top search rankings.</p>
        <ul>
          <li>Core Web Vitals</li>
          <li>Caching and CDN Setup</li>
          <li>Technical SEO</li>
        </ul>
      </div>

      <div class="service-card fade-up">
        <div class="service-icon">&#128295;</div>
        <h3>Maintenance</h3>
        <p>Ongoing website maintenance, updates, security monitoring, and technical support.</p>
        <ul>
          <li>Security Monitoring</li>
          <li>Regular Updates</li>
          <li>24/7 Support</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio">
  <div class="container">
    <span class="section-label fade-up">My Work</span>
    <h2 class="section-title fade-up">Portfolio</h2>
    <p class="section-subtitle fade-up">A selection of projects I have designed and developed for clients worldwide.</p>

    <div class="portfolio-filter fade-up">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="web">Web Design</button>
      <button class="filter-btn" data-filter="ecom">E-Commerce</button>
      <button class="filter-btn" data-filter="wp">WordPress</button>
    </div>

    <div class="portfolio-grid" id="portfolio-grid">
      <?php
      $portfolio_query = new WP_Query( array(
          'post_type'      => 'portfolio',
          'posts_per_page' => 6,
          'post_status'    => 'publish',
      ));

      if ( $portfolio_query->have_posts() ) :
          while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post(); ?>
            <div class="portfolio-item fade-up">
              <?php if ( has_post_thumbnail() ) {
                  the_post_thumbnail( 'shriya-portfolio', array( 'alt' => get_the_title() ) );
              } else { ?>
                <div style="width:100%;height:100%;background:var(--navy-light);display:flex;align-items:center;justify-content:center;font-size:3rem;">&#128421;</div>
              <?php } ?>
              <div class="portfolio-overlay">
                <h4><?php the_title(); ?></h4>
                <span>View Project</span>
              </div>
            </div>
          <?php endwhile;
          wp_reset_postdata();
      else :
          $placeholders = array(
              array( 'title' => 'E-Commerce Website',  'cat' => 'Web Design' ),
              array( 'title' => 'Bird Species Identification',     'cat' => 'Python' ),
              array( 'title' => 'HamroMart',   'cat' => 'Web Design' ),
              array( 'title' => 'BMI Calculator',      'cat' => 'Android' ),
              array( 'title' => 'Weather App', 'cat' => 'Android' ),
              array( 'title' => 'Travel Website','cat' => 'React.js' ),
          );
          foreach ( $placeholders as $p ) { ?>
            <div class="portfolio-item fade-up">
              <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--navy-light),var(--navy-card));display:flex;align-items:center;justify-content:center;font-size:3rem;">&#128421;</div>
              <div class="portfolio-overlay">
                <h4><?php echo esc_html( $p['title'] ); ?></h4>
                <span><?php echo esc_html( $p['cat'] ); ?></span>
              </div>
            </div>
          <?php }
      endif; ?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section id="testimonials">
  <div class="container">
    <span class="section-label fade-up">Kind Words</span>
    <h2 class="section-title fade-up">Client Testimonials</h2>
    <p class="section-subtitle fade-up">Here is what clients say about working with me.</p>

    <div class="testimonials-grid">
      <?php
      $testimonial_query = new WP_Query( array(
          'post_type'      => 'testimonial',
          'posts_per_page' => 6,
          'post_status'    => 'publish',
      ));

      if ( $testimonial_query->have_posts() ) :
          while ( $testimonial_query->have_posts() ) : $testimonial_query->the_post(); ?>
            <div class="testimonial-card fade-up">
              <div class="testimonial-stars">
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
              </div>
              <blockquote><?php the_content(); ?></blockquote>
              <div class="testimonial-author">
                <?php if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'thumbnail', array( 'class' => 'author-avatar', 'alt' => get_the_title() ) );
                } else { ?>
                  <div class="author-avatar-placeholder"><?php echo esc_html( substr( get_the_title(), 0, 1 ) ); ?></div>
                <?php } ?>
                <div class="author-info">
                  <strong><?php the_title(); ?></strong>
                  <span><?php echo esc_html( get_post_meta( get_the_ID(), '_testimonial_role', true ) ); ?></span>
                </div>
              </div>
            </div>
          <?php endwhile;
          wp_reset_postdata();
      else :
          $testimonials = array(
              array( 'quote' => 'Shriya delivered our website ahead of schedule and exceeded every expectation. The design is stunning and performance is incredible.', 'name' => 'Sarah Johnson',  'role' => 'CEO, TechStart Inc.' ),
              array( 'quote' => 'Working with Shriya was a pleasure. He understood our vision perfectly and transformed it into a beautiful, functional website.',    'name' => 'Michael Chen',   'role' => 'Founder, Nomad Studio' ),
              array( 'quote' => 'Our hotel website traffic doubled after Shriya redesigned it. Professional, reliable, and incredibly talented developer.',            'name' => 'Emma Williams', 'role' => 'Marketing Manager' ),
          );
          foreach ( $testimonials as $t ) { ?>
            <div class="testimonial-card fade-up">
              <div class="testimonial-stars">
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
                <span class="star">&#9733;</span>
              </div>
              <blockquote><?php echo esc_html( $t['quote'] ); ?></blockquote>
              <div class="testimonial-author">
                <div class="author-avatar-placeholder"><?php echo esc_html( substr( $t['name'], 0, 1 ) ); ?></div>
                <div class="author-info">
                  <strong><?php echo esc_html( $t['name'] ); ?></strong>
                  <span><?php echo esc_html( $t['role'] ); ?></span>
                </div>
              </div>
            </div>
          <?php }
      endif; ?>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="container">
    <div class="contact-wrap">

      <div class="contact-info fade-up">
        <span class="section-label">Get In Touch</span>
        <h2 class="section-title">Let's Work Together</h2>
        <p><?php echo js_option( 'contact_intro', "Have a project in mind? Let's talk. I'm available for freelance projects and full-time roles." ); ?></p>

        <div class="contact-items">
          <div class="contact-item">
            <div class="contact-item-icon">&#9993;</div>
            <div class="contact-item-text">
              <strong>Email</strong>
              <span><?php echo js_option( 'contact_email', 'shriya@example.com' ); ?></span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">&#128222;</div>
            <div class="contact-item-text">
              <strong>Phone</strong>
              <span><?php echo js_option( 'contact_phone', '+977 1000000000' ); ?></span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">&#128205;</div>
            <div class="contact-item-text">
              <strong>Location</strong>
              <span><?php echo js_option( 'contact_location', 'Kathmandu, Nepal' ); ?></span>
            </div>
          </div>
        </div>
      </div>

      <div class="contact-form fade-up">
        <h3>Send a Message</h3>
        <p>Fill out the form and I will get back to you within 24 hours.</p>

        <div id="form-message" style="display:none;padding:.9rem 1.2rem;border-radius:8px;margin-bottom:1.2rem;font-size:.9rem;"></div>

        <form id="contact-form" novalidate>
          <?php wp_nonce_field( 'shriya_nonce', 'nonce' ); ?>

          <div class="form-row">
            <div class="form-group">
              <label for="contact-name">Your Name *</label>
              <input type="text" id="contact-name" name="name" placeholder="Enter your Name" required>
            </div>
            <div class="form-group">
              <label for="contact-email">Email Address *</label>
              <input type="email" id="contact-email" name="email" placeholder="Enter your email" required>
            </div>
          </div>

          <div class="form-group">
            <label for="contact-subject">Subject</label>
            <select id="contact-subject" name="subject">
              <option value="">Select a service</option>
              <option value="Front End Development">Front End Development</option>
              <option value="Back End Development">Back End Development</option>
              <option value="WordPress Development">WordPress Development</option>
              <option value="E-Commerce">E-Commerce</option>
              <option value="Performance Optimization">Performance Optimization</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label for="contact-message">Message *</label>
            <textarea id="contact-message" name="message" placeholder="Tell me about your project" required></textarea>
          </div>

          <button type="submit" class="form-submit" id="form-submit">Send Message</button>
        </form>
      </div>

    </div>
  </div>
</section>

<?php get_footer(); ?>