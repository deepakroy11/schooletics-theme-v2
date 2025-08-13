<?php
/**
 * The template for displaying all pages
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        <!-- Hero Section -->
        <section class="relative h-96 bg-gradient-to-r from-blue-600 to-blue-800 flex items-center justify-center">
            <div class="absolute inset-0 bg-black bg-opacity-30"></div>
            <div class="relative z-10 text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-4"><?php the_title(); ?></h1>
                <?php if (function_exists('yoast_breadcrumb')) : ?>
                    <div class="text-blue-100">
                        <?php yoast_breadcrumb('<p class="text-sm">', '</p>'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Page Content -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-2xl shadow-lg p-8 lg:p-12'); ?>>
                        <div class="entry-content prose prose-lg max-w-none">
                            <?php
                            the_content();

                            wp_link_pages(
                                array(
                                    'before' => '<div class="page-links mt-8 p-4 bg-gray-50 rounded-lg"><span class="font-semibold">' . esc_html__('Pages:', 'schooletics-v2') . '</span>',
                                    'after'  => '</div>',
                                )
                            );
                            ?>
                        </div>

                        <?php if (get_edit_post_link()) : ?>
                            <footer class="entry-footer mt-8 pt-8 border-t border-gray-200">
                                <?php
                                edit_post_link(
                                    sprintf(
                                        wp_kses(
                                            __('Edit <span class="sr-only">%s</span>', 'schooletics-v2'),
                                            array(
                                                'span' => array(
                                                    'class' => array(),
                                                ),
                                            )
                                        ),
                                        wp_kses_post(get_the_title())
                                    ),
                                    '<span class="edit-link inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">',
                                    '</span>'
                                );
                                ?>
                            </footer>
                        <?php endif; ?>
                    </article>

                    <?php
                    // If comments are open or we have at least one comment, load up the comment template.
                    if (comments_open() || get_comments_number()) :
                        comments_template();
                    endif;
                    ?>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php
get_footer();