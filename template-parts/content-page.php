<?php
/**
 * Template part for displaying page content
 *
 * @package schooletics-v2
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-2xl shadow-lg p-8 mb-8'); ?>>
    <header class="entry-header mb-6">
        <?php the_title('<h1 class="text-4xl font-bold text-gray-900 mb-4">', '</h1>'); ?>
    </header><!-- .entry-header -->

    <?php if (has_post_thumbnail()) : ?>
        <div class="entry-thumbnail mb-6">
            <?php the_post_thumbnail('large', array('class' => 'w-full h-64 object-cover rounded-lg')); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content prose prose-lg max-w-none">
        <?php
        the_content();

        wp_link_pages(
            array(
                'before' => '<div class="page-links mt-8 pt-6 border-t border-gray-200">' . esc_html__('Pages:', 'schooletics-v2'),
                'after'  => '</div>',
            )
        );
        ?>
    </div><!-- .entry-content -->

    <?php if (get_edit_post_link()) : ?>
        <footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
            <?php
            edit_post_link(
                sprintf(
                    wp_kses(
                        /* translators: %s: Name of current post. Only visible to screen readers */
                        __('Edit <span class="sr-only">%s</span>', 'schooletics-v2'),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    wp_kses_post(get_the_title())
                ),
                '<span class="edit-link bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">',
                '</span>'
            );
            ?>
        </footer><!-- .entry-footer -->
    <?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->