<?php
/**
 * Template part for displaying single posts
 *
 * @package schooletics-v2
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-2xl shadow-lg overflow-hidden mb-8'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="entry-thumbnail">
            <?php the_post_thumbnail('large', array('class' => 'w-full h-64 object-cover')); ?>
        </div>
    <?php endif; ?>

    <div class="p-8">
        <header class="entry-header mb-6">
            <?php the_title('<h1 class="text-4xl font-bold text-gray-900 mb-4">', '</h1>'); ?>
            
            <div class="entry-meta flex items-center text-sm text-gray-500 space-x-4 mb-4">
                <span><i class="fas fa-calendar mr-1"></i><?php echo get_the_date(); ?></span>
                <span><i class="fas fa-user mr-1"></i><?php the_author(); ?></span>
                <?php if (has_category()) : ?>
                    <span><i class="fas fa-folder mr-1"></i><?php the_category(', '); ?></span>
                <?php endif; ?>
                <?php if (has_tag()) : ?>
                    <span><i class="fas fa-tags mr-1"></i><?php the_tags('', ', '); ?></span>
                <?php endif; ?>
            </div>
        </header><!-- .entry-header -->

        <div class="entry-content prose prose-lg max-w-none">
            <?php
            the_content(
                sprintf(
                    wp_kses(
                        /* translators: %s: Name of current post. Only visible to screen readers */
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
                    'before' => '<div class="page-links mt-8 pt-6 border-t border-gray-200">' . esc_html__('Pages:', 'schooletics-v2'),
                    'after'  => '</div>',
                )
            );
            ?>
        </div><!-- .entry-content -->

        <footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
            <?php
            // Post navigation
            the_post_navigation(
                array(
                    'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'schooletics-v2') . '</span> <span class="nav-title">%title</span>',
                    'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'schooletics-v2') . '</span> <span class="nav-title">%title</span>',
                )
            );
            ?>
        </footer><!-- .entry-footer -->
    </div>
</article><!-- #post-<?php the_ID(); ?> -->