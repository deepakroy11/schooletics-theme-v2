<?php
/**
 * The header for our theme
 *
 * @package schooletics-v2
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class('font-inter bg-white'); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site min-h-screen flex flex-col">
    <a class="skip-link sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-blue-600 text-white px-4 py-2 rounded" href="#primary"><?php esc_html_e('Skip to content', 'schooletics-v2'); ?></a>

    <header id="masthead" class="site-header bg-gradient-to-r from-purple-900 via-blue-900 to-indigo-900 fixed w-full top-0 z-50">
        <nav class="container mx-auto px-6">
            <div class="flex items-center justify-between h-16">
                <div class="site-branding">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/logo/Extra-Bold-Italic-White-cropped.svg" alt="<?php bloginfo('name'); ?>" class="h-10 w-auto">
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'flex space-x-8',
                        'fallback_cb'    => '__return_false',
                    ));
                    ?>
                </div>

                <button id="mobile-menu-toggle" class="md:hidden text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <div id="mobile-menu" class="md:hidden hidden py-4">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'space-y-2',
                    'fallback_cb'    => '__return_false',
                ));
                ?>
            </div>
        </nav>
    </header><!-- #masthead -->