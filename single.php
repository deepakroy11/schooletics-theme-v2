<?php
/**
 * The template for displaying all single posts
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        <!-- Hero Section -->
        <section class="relative h-96 bg-gradient-to-r from-gray-800 to-gray-900 flex items-center justify-center">
            <?php if (has_post_thumbnail()) : ?>
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>');">
                    <div class="absolute inset-0 bg-black bg-opacity-60"></div>
                </div>
            <?php endif; ?>
            <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
                <h1 class="text-3xl md:text-5xl font-bold mb-4"><?php the_title(); ?></h1>
                <div class="flex items-center justify-center space-x-6 text-sm text-gray-200">
                    <span><i class="fas fa-calendar mr-2"></i><?php echo get_the_date(); ?></span>
                    <span><i class="fas fa-user mr-2"></i><?php the_author(); ?></span>
                    <?php if (has_category()) : ?>
                        <span><i class="fas fa-folder mr-2"></i><?php the_category(', '); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Post Content -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-2">
                        <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-2xl shadow-lg p-8 lg:p-12'); ?>>
                            <div class="entry-content prose prose-lg max-w-none">
                                <?php
                                the_content(
                                    sprintf(
                                        wp_kses(
                                            __('Continue reading<span class="sr-only"> "%s"</span>', 'schooletics-v2'),
                                            array(
                                                'span' => array(
                                                    'class' => array(),
                                                ),
                                            )
                                        ),
                                        wp_kses_post(get_the_title())
                                    )
                                );

                                wp_link_pages(
                                    array(
                                        'before' => '<div class="page-links mt-8 p-4 bg-gray-50 rounded-lg"><span class="font-semibold">' . esc_html__('Pages:', 'schooletics-v2') . '</span>',
                                        'after'  => '</div>',
                                    )
                                );
                                ?>
                            </div>

                            <?php if (has_tag()) : ?>
                                <footer class="entry-footer mt-8 pt-8 border-t border-gray-200">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-gray-600 font-medium"><?php esc_html_e('Tags:', 'schooletics-v2'); ?></span>
                                        <?php
                                        $tags = get_the_tags();
                                        if ($tags) {
                                            foreach ($tags as $tag) {
                                                echo '<a href="' . get_tag_link($tag->term_id) . '" class="bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-1 rounded-full text-sm font-medium transition-colors">' . $tag->name . '</a>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </footer>
                            <?php endif; ?>
                        </article>

                        <!-- Author Bio -->
                        <?php if (get_the_author_meta('description')) : ?>
                            <div class="bg-white rounded-2xl shadow-lg p-8 mt-8">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', array('class' => 'rounded-full')); ?>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?php the_author(); ?></h3>
                                        <p class="text-gray-600"><?php the_author_meta('description'); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Navigation -->
                        <nav class="flex justify-between mt-8">
                            <?php
                            $prev_post = get_previous_post();
                            $next_post = get_next_post();
                            ?>
                            
                            <?php if ($prev_post) : ?>
                                <a href="<?php echo get_permalink($prev_post); ?>" class="flex items-center space-x-3 bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow group max-w-sm">
                                    <div class="bg-gray-100 group-hover:bg-gray-200 p-3 rounded-full transition-colors">
                                        <i class="fas fa-arrow-left text-gray-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 mb-1"><?php esc_html_e('Previous Post', 'schooletics-v2'); ?></p>
                                        <h4 class="font-semibold text-gray-900 line-clamp-2"><?php echo get_the_title($prev_post); ?></h4>
                                    </div>
                                </a>
                            <?php else : ?>
                                <div></div>
                            <?php endif; ?>

                            <?php if ($next_post) : ?>
                                <a href="<?php echo get_permalink($next_post); ?>" class="flex items-center space-x-3 bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow group max-w-sm text-right">
                                    <div>
                                        <p class="text-sm text-gray-500 mb-1"><?php esc_html_e('Next Post', 'schooletics-v2'); ?></p>
                                        <h4 class="font-semibold text-gray-900 line-clamp-2"><?php echo get_the_title($next_post); ?></h4>
                                    </div>
                                    <div class="bg-gray-100 group-hover:bg-gray-200 p-3 rounded-full transition-colors">
                                        <i class="fas fa-arrow-right text-gray-600"></i>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </nav>

                        <?php
                        // If comments are open or we have at least one comment, load up the comment template.
                        if (comments_open() || get_comments_number()) :
                            comments_template();
                        endif;
                        ?>
                    </div>

                    <aside class="lg:col-span-1">
                        <?php get_sidebar(); ?>
                    </aside>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php
get_footer();