<?php
/**
 * Sidebar recent posts widget.
 */

$current_id = get_the_ID();
$recent = bdus_get_recent_posts(3, is_int($current_id) ? $current_id : 0);
if (empty($recent)) {
    return;
}
?>
<div class="bdus-sidebar-widget">
    <h2 class="bdus-sidebar-widget__title">Recent Posts</h2>
    <ul class="bdus-sidebar-recent">
        <?php foreach ($recent as $post) : ?>
            <li>
                <a class="bdus-sidebar-recent__link" href="<?php echo esc_url(get_permalink($post)); ?>">
                    <span class="bdus-sidebar-recent__thumb">
                        <img src="<?php echo esc_url(bdus_post_thumbnail_url($post, 'thumbnail')); ?>" alt="" loading="lazy" width="72" height="72">
                    </span>
                    <span class="bdus-sidebar-recent__body">
                        <span class="bdus-sidebar-recent__title"><?php echo esc_html(get_the_title($post)); ?></span>
                        <span class="bdus-sidebar-recent__date">
                            <span class="bdus-sidebar-recent__date-icon" aria-hidden="true"><?php echo bdus_icon('calendar', 14, 14); ?></span>
                            <?php echo esc_html(get_the_date('F j, Y', $post)); ?>
                        </span>
                    </span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
