<?php
/**
 * The template for displaying comments
 *
 * @package schooletics-v2
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area bg-white rounded-2xl shadow-lg p-8 mt-8">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title text-2xl font-bold text-gray-900 mb-6">
            <?php
            $schooletics_v2_comment_count = get_comments_number();
            if ('1' === $schooletics_v2_comment_count) {
                printf(
                    /* translators: 1: title. */
                    esc_html__('One thought on &ldquo;%1$s&rdquo;', 'schooletics-v2'),
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            } else {
                printf(
                    /* translators: 1: comment count number, 2: title. */
                    esc_html(_nx('%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $schooletics_v2_comment_count, 'comments title', 'schooletics-v2')),
                    number_format_i18n($schooletics_v2_comment_count), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            }
            ?>
        </h2>

        <ol class="comment-list space-y-6">
            <?php
            wp_list_comments(
                array(
                    'style'      => 'ol',
                    'short_ping' => true,
                    'callback'   => 'schooletics_v2_comment_callback',
                )
            );
            ?>
        </ol>

        <?php
        the_comments_navigation(
            array(
                'prev_text' => '<i class="fas fa-arrow-left mr-2"></i>' . __('Older Comments', 'schooletics-v2'),
                'next_text' => __('Newer Comments', 'schooletics-v2') . '<i class="fas fa-arrow-right ml-2"></i>',
            )
        );
        ?>

    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
        <p class="no-comments text-gray-600 text-center py-8"><?php esc_html_e('Comments are closed.', 'schooletics-v2'); ?></p>
    <?php endif; ?>

    <?php
    comment_form(
        array(
            'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title text-xl font-bold text-gray-900 mb-6">',
            'title_reply_after'  => '</h3>',
            'class_form'         => 'comment-form space-y-6',
            'class_submit'       => 'submit bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors cursor-pointer',
        )
    );
    ?>
</div>