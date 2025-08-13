<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id=\"primary\" class=\"site-main\">
    <!-- 404 Hero Section -->
    <section class=\"relative h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800\">
        <div class=\"absolute inset-0 bg-black bg-opacity-20\"></div>
        <div class=\"relative z-10 text-center text-white max-w-2xl mx-auto px-4\">
            <div class=\"mb-8\">
                <h1 class=\"text-8xl md:text-9xl font-bold mb-4 text-blue-200\">404</h1>
                <h2 class=\"text-3xl md:text-4xl font-bold mb-6\"><?php esc_html_e('Page Not Found', 'schooletics-v2'); ?></h2>
                <p class=\"text-xl text-blue-100 mb-8\"><?php esc_html_e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'schooletics-v2'); ?></p>
            </div>
            
            <div class=\"space-y-4 sm:space-y-0 sm:space-x-4 sm:flex sm:justify-center\">
                <a href=\"<?php echo esc_url(home_url('/')); ?>\" class=\"inline-block bg-white text-blue-600 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold transition-colors\">
                    <i class=\"fas fa-home mr-2\"></i><?php esc_html_e('Go Home', 'schooletics-v2'); ?>
                </a>
                <button onclick=\"history.back()\" class=\"inline-block bg-blue-500 hover:bg-blue-400 text-white px-8 py-4 rounded-lg font-semibold transition-colors\">
                    <i class=\"fas fa-arrow-left mr-2\"></i><?php esc_html_e('Go Back', 'schooletics-v2'); ?>
                </button>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class=\"py-16 bg-gray-50\">
        <div class=\"container mx-auto px-4\">
            <div class=\"max-w-2xl mx-auto text-center\">
                <h3 class=\"text-2xl font-bold text-gray-900 mb-6\"><?php esc_html_e('Try searching for what you need', 'schooletics-v2'); ?></h3>
                <div class=\"bg-white rounded-2xl shadow-lg p-8\">
                    <?php get_search_form(); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Pages -->
    <section class=\"py-16\">
        <div class=\"container mx-auto px-4\">
            <div class=\"text-center mb-12\">
                <h3 class=\"text-2xl font-bold text-gray-900 mb-4\"><?php esc_html_e('Popular Pages', 'schooletics-v2'); ?></h3>
                <p class=\"text-gray-600\"><?php esc_html_e('Here are some popular pages you might be interested in', 'schooletics-v2'); ?></p>
            </div>
            
            <div class=\"grid md:grid-cols-2 lg:grid-cols-3 gap-8\">
                <!-- Home -->
                <a href=\"<?php echo esc_url(home_url('/')); ?>\" class=\"bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow p-6 text-center group\">
                    <div class=\"bg-blue-100 group-hover:bg-blue-200 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors\">
                        <i class=\"fas fa-home text-blue-600 text-2xl\"></i>
                    </div>
                    <h4 class=\"text-lg font-semibold text-gray-900 mb-2\"><?php esc_html_e('Home', 'schooletics-v2'); ?></h4>
                    <p class=\"text-gray-600\"><?php esc_html_e('Return to our homepage', 'schooletics-v2'); ?></p>
                </a>
                
                <!-- About Us -->
                <a href=\"<?php echo esc_url(home_url('/about-us')); ?>\" class=\"bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow p-6 text-center group\">
                    <div class=\"bg-green-100 group-hover:bg-green-200 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors\">
                        <i class=\"fas fa-users text-green-600 text-2xl\"></i>
                    </div>
                    <h4 class=\"text-lg font-semibold text-gray-900 mb-2\"><?php esc_html_e('About Us', 'schooletics-v2'); ?></h4>
                    <p class=\"text-gray-600\"><?php esc_html_e('Learn more about our company', 'schooletics-v2'); ?></p>
                </a>
                
                <!-- Contact -->
                <a href=\"<?php echo esc_url(home_url('/contact-us')); ?>\" class=\"bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow p-6 text-center group\">
                    <div class=\"bg-yellow-100 group-hover:bg-yellow-200 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors\">
                        <i class=\"fas fa-envelope text-yellow-600 text-2xl\"></i>
                    </div>
                    <h4 class=\"text-lg font-semibold text-gray-900 mb-2\"><?php esc_html_e('Contact Us', 'schooletics-v2'); ?></h4>
                    <p class=\"text-gray-600\"><?php esc_html_e('Get in touch with us', 'schooletics-v2'); ?></p>
                </a>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();