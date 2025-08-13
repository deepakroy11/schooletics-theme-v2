<?php
/**
 * Template functions
 *
 * @package schooletics-v2
 */

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function schooletics_v2_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'schooletics_v2_pingback_header');

/**
 * Adds custom classes to the array of body classes.
 */
function schooletics_v2_body_classes($classes) {
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }
    return $classes;
}
add_filter('body_class', 'schooletics_v2_body_classes');

/**
 * Custom excerpt length
 */
function schooletics_v2_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'schooletics_v2_excerpt_length');

/**
 * Custom excerpt more
 */
function schooletics_v2_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'schooletics_v2_excerpt_more');

/**
 * Custom comment callback
 */
function schooletics_v2_comment_callback($comment, $args, $depth) {
    $tag = ('div' === $args['style']) ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('comment bg-gray-50 rounded-lg p-6'); ?>>
        <div class="comment-body">
            <div class="comment-meta flex items-start space-x-4 mb-4">
                <div class="comment-author-avatar">
                    <?php echo get_avatar($comment, 50, '', '', array('class' => 'rounded-full')); ?>
                </div>
                <div class="comment-metadata flex-1">
                    <div class="comment-author font-semibold text-gray-900">
                        <?php comment_author_link(); ?>
                    </div>
                    <div class="comment-date text-sm text-gray-500">
                        <a href="<?php echo esc_url(get_comment_link($comment, $args)); ?>" class="hover:text-blue-600 transition-colors">
                            <?php comment_date(); ?> at <?php comment_time(); ?>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="comment-content text-gray-700 mb-4">
                <?php comment_text(); ?>
            </div>
            
            <div class="comment-reply">
                <?php
                comment_reply_link(
                    array_merge(
                        $args,
                        array(
                            'add_below' => 'comment',
                            'depth'     => $depth,
                            'max_depth' => $args['max_depth'],
                            'class'     => 'text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors',
                        )
                    )
                );
                ?>
            </div>
        </div>
    <?php
}