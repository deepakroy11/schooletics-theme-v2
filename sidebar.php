<?php
/**
 * The sidebar containing the main widget area
 *
 * @package schooletics-v2
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area space-y-8">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside><!-- #secondary -->