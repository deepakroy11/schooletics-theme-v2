<?php
/**
 * The main template file
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main container mx-auto px-4 py-12">
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <?php if (have_posts()) : ?>
                <div class="space-y-8">
                    <?php while (have_posts()) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-2xl shadow-lg overflow-hidden'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="h-64 bg-cover bg-center" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>');">
                                </div>
                            <?php endif; ?>
                            
                            <div class="p-8">
                                <header class="entry-header mb-4">
                                    <?php the_title('<h2 class="text-2xl font-bold text-gray-900 mb-2"><a href="' . esc_url(get_permalink()) . '" class="hover:text-blue-600 transition-colors">', '</a></h2>'); ?>
                                    
                                    <div class="flex items-center text-sm text-gray-500 space-x-4">
                                        <span><i class="fas fa-calendar mr-1"></i><?php echo get_the_date(); ?></span>
                                        <span><i class="fas fa-user mr-1"></i><?php the_author(); ?></span>
                                        <?php if (has_category()) : ?>
                                            <span><i class="fas fa-folder mr-1"></i><?php the_category(', '); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </header>

                                <div class="entry-content text-gray-600 leading-relaxed">
                                    <?php the_excerpt(); ?>
                                </div>

                                <footer class="entry-footer mt-6">
                                    <a href="<?php echo esc_url(get_permalink()); ?>" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors">
                                        <?php esc_html_e('Read More', 'schooletics-v2'); ?>
                                    </a>
                                </footer>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                // Pagination
                the_posts_navigation(array(
                    'prev_text' => '<i class="fas fa-arrow-left mr-2"></i>' . __('Older posts', 'schooletics-v2'),
                    'next_text' => __('Newer posts', 'schooletics-v2') . '<i class="fas fa-arrow-right ml-2"></i>',
                    'class' => 'flex justify-between mt-12',
                ));
                ?>

            <?php else : ?>
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4"><?php esc_html_e('Nothing here', 'schooletics-v2'); ?></h2>
                    <p class="text-gray-600"><?php esc_html_e('It looks like nothing was found at this location. Maybe try a search?', 'schooletics-v2'); ?></p>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="lg:col-span-1">
            <?php get_sidebar(); ?>
        </aside>
    </div>
</main>

<?php
get_footer();