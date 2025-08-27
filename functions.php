<?php
/**
 * KD Portfolio Block Theme functions.
 *
 * Sets up theme defaults and registers block patterns and other features.
 *
 * @package kd-portfolio-block-theme
 */

if ( ! function_exists( 'kd_theme_setup' ) ) {
	/**
	 * Set up theme defaults and registers support for various WordPress features.
	 *
	 * @return void
	 */
	function kd_theme_setup() {
		// Make theme available for translation.
		load_theme_textdomain( 'kd-portfolio-block-theme', get_template_directory() . '/languages' );

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		// Enqueue editor styles for proper fonts and colors.
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'kd_theme_setup' );

/**
 * Register custom block pattern categories and patterns.
 */
function kd_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	// Register custom pattern category.
	register_block_pattern_category( 'kd-sections', array( 'label' => __( 'KD Sections', 'kd-portfolio-block-theme' ) ) );

	// Hero pattern: kicker + H1 + subhead + CTA.
	// Build the pattern content piece‑by‑piece to avoid quoting issues.
	$hero_content  = '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--xl)","bottom":"var(--wp--preset--spacing--xl)"}},"color":{"background":"var(--wp--preset--color--background")}}} -->';
	$hero_content .= '<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl);background-color:var(--wp--preset--color--background)">';
	// Kicker
	$hero_content .= '<!-- wp:paragraph {"textColor":"secondary","fontSize":"small","className":"kicker"} -->';
	$hero_content .= '<p class="kicker has-secondary-color has-text-color has-small-font-size">' . esc_html__( 'Introduction', 'kd-portfolio-block-theme' ) . '</p>';
	$hero_content .= '<!-- /wp:paragraph -->';
	// Heading
	$hero_content .= '<!-- wp:heading {"level":1,"textColor":"primary","style":{"typography":{"lineHeight":"var(--wp--custom--line-height--heading)"}}} -->';
	$hero_content .= '<h1 class="has-primary-color has-text-color" style="line-height:var(--wp--custom--line-height--heading)">' . esc_html__( 'Welcome to My Portfolio', 'kd-portfolio-block-theme' ) . '</h1>';
	$hero_content .= '<!-- /wp:heading -->';
	// Subheading
	$hero_content .= '<!-- wp:paragraph {"fontSize":"medium"} -->';
	$hero_content .= '<p class="has-medium-font-size">' . esc_html__( 'I build accessible WordPress sites and Gutenberg experiences.', 'kd-portfolio-block-theme' ) . '</p>';
	$hero_content .= '<!-- /wp:paragraph -->';
	// Buttons wrapper
	$hero_content .= '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"flex-start"},"style":{"spacing":{"margin":{"top":"var(--wp--preset--spacing--s)"}}}} -->';
	$hero_content .= '<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--s)">';
	// Button
	$hero_content .= '<!-- wp:button {"style":{"color":{"background":"var(--wp--preset--color--primary)","text":"var(--wp--preset--color--background)"},"border":{"radius":"4px"}}} -->';
	$hero_content .= '<div class="wp-block-button"><a class="wp-block-button__link has-background has-primary-background-color has-text-color" href="#portfolio">' . esc_html__( 'View Work', 'kd-portfolio-block-theme' ) . '</a></div>';
	$hero_content .= '<!-- /wp:button -->';
	$hero_content .= '</div>';
	$hero_content .= '<!-- /wp:buttons -->';
	// Close group
	$hero_content .= '</div>';
	$hero_content .= '<!-- /wp:group -->';

	register_block_pattern(
		'kd-portfolio-block-theme/hero',
		array(
			'title'       => __( 'Hero Section', 'kd-portfolio-block-theme' ),
			'description' => __( 'A hero section with a kicker, heading, subheading and call‑to‑action button.', 'kd-portfolio-block-theme' ),
			'categories'  => array( 'kd-sections' ),
			'keywords'    => array( 'hero', 'header', 'intro' ),
			'content'     => $hero_content,
		)
	);
}
add_action( 'init', 'kd_register_block_patterns' );

/**
 * Deregister the front‑end jQuery to improve performance.
 * If another plugin needs jQuery it will enqueue it itself.
 */
function kd_dequeue_jquery() {
	if ( ! is_admin() ) {
		wp_deregister_script( 'jquery' );
	}
}
add_action( 'wp_enqueue_scripts', 'kd_dequeue_jquery', 100 );

/**
 * Enqueue skip link focus fix for older browsers (optional). This ensures skip
 * links are focusable and visible when keyboard navigating.
 */
function kd_enqueue_skip_link_script() {
	$script = "(function(){var skipLink=document.querySelector('.skip-link');if(!skipLink)return;skipLink.addEventListener('focus',function(){this.style.position='static';},false);skipLink.addEventListener('blur',function(){this.style.position='absolute';},false);})();";
	wp_add_inline_script( 'wp-block-library', $script );
}
add_action( 'wp_enqueue_scripts', 'kd_enqueue_skip_link_script' );
