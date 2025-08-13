<?php
/**
 * Schooletics Theme V2 functions and definitions
 *
 * @package schooletics-v2
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define theme constants
define('SCHOOLETICS_V2_VERSION', '2.0.0');
define('SCHOOLETICS_V2_DIR', get_template_directory());
define('SCHOOLETICS_V2_URI', get_template_directory_uri());

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function schooletics_v2_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // Register navigation menus
    register_nav_menus(
        array(
            'primary' => esc_html__('Primary Menu', 'schooletics-v2'),
            'footer' => esc_html__('Footer Menu', 'schooletics-v2'),
        )
    );

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for editor styles.
    add_theme_support('editor-styles');

    // Add support for responsive embeds.
    add_theme_support('responsive-embeds');

    // Add support for full and wide align images.
    add_theme_support('align-wide');

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 350,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'schooletics_v2_setup');

/**
 * Enqueue scripts and styles.
 */
function schooletics_v2_scripts() {
    // Tailwind CSS
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', array(), SCHOOLETICS_V2_VERSION, false);
    
    // Tailwind config
    wp_add_inline_script('tailwindcss', '
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        "inter": ["Inter", "sans-serif"],
                        "poppins": ["Poppins", "sans-serif"]
                    }
                }
            }
        }
    ');
    
    // Theme stylesheet
    wp_enqueue_style('schooletics-v2-style', get_stylesheet_uri(), array(), SCHOOLETICS_V2_VERSION);
    
    // Custom CSS - check if file exists
    $custom_css_path = SCHOOLETICS_V2_DIR . '/assets/css/custom.css';
    if (file_exists($custom_css_path)) {
        wp_enqueue_style('schooletics-v2-custom', SCHOOLETICS_V2_URI . '/assets/css/custom.css', array(), SCHOOLETICS_V2_VERSION);
    }
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap', array(), SCHOOLETICS_V2_VERSION);
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), SCHOOLETICS_V2_VERSION);
    
    // jQuery
    wp_enqueue_script('jquery');
    
    // Theme JavaScript - check if file exists
    $script_path = SCHOOLETICS_V2_DIR . '/assets/js/script.js';
    if (file_exists($script_path)) {
        wp_enqueue_script('schooletics-v2-script', SCHOOLETICS_V2_URI . '/assets/js/script.js', array('jquery'), SCHOOLETICS_V2_VERSION, true);
    }

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'schooletics_v2_scripts');

/**
 * Register widget area.
 */
function schooletics_v2_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__('Sidebar', 'schooletics-v2'),
            'id'            => 'sidebar-1',
            'description'   => esc_html__('Add widgets here.', 'schooletics-v2'),
            'before_widget' => '<section id="%1$s" class="widget %2$s mb-8">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title text-xl font-bold mb-4">',
            'after_title'   => '</h2>',
        )
    );
    
    register_sidebar(
        array(
            'name'          => esc_html__('Footer 1', 'schooletics-v2'),
            'id'            => 'footer-1',
            'description'   => esc_html__('Add footer widgets here.', 'schooletics-v2'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4 text-white">',
            'after_title'   => '</h3>',
        )
    );
    
    register_sidebar(
        array(
            'name'          => esc_html__('Footer 2', 'schooletics-v2'),
            'id'            => 'footer-2',
            'description'   => esc_html__('Add footer widgets here.', 'schooletics-v2'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4 text-white">',
            'after_title'   => '</h3>',
        )
    );
    
    register_sidebar(
        array(
            'name'          => esc_html__('Footer 3', 'schooletics-v2'),
            'id'            => 'footer-3',
            'description'   => esc_html__('Add footer widgets here.', 'schooletics-v2'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4 text-white">',
            'after_title'   => '</h3>',
        )
    );
}
add_action('widgets_init', 'schooletics_v2_widgets_init');

/**
 * Custom login logo
 */
function schooletics_v2_login_logo() {
    echo '<style type="text/css">
        #login h1 a, .login h1 a {
            background-image: url(' . get_template_directory_uri() . '/assets/images/Schoolestics-2.svg);
            height: 80px;
            width: 320px;
            background-size: contain;
            background-repeat: no-repeat;
            padding-bottom: 30px;
        }
    </style>';
}
add_action('login_enqueue_scripts', 'schooletics_v2_login_logo');

/**
 * Include additional files
 */
$template_functions = SCHOOLETICS_V2_DIR . '/inc/template-functions.php';
if (file_exists($template_functions)) {
    require_once $template_functions;
}

$navwalker = SCHOOLETICS_V2_DIR . '/inc/class-wp-bootstrap-navwalker.php';
if (file_exists($navwalker)) {
    require_once $navwalker;
}