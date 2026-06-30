<?php
/**
 * Sidebar categories widget.
 */

$categories = bdus_get_blog_categories();
if (empty($categories)) {
    return;
}
?>
<div class="bdus-sidebar-widget">
    <h2 class="bdus-sidebar-widget__title">Categories</h2>
    <ul class="bdus-sidebar-categories">
        <?php foreach ($categories as $category) : ?>
            <li>
                <a href="<?php echo esc_url(get_category_link($category)); ?>">
                    <span class="bdus-sidebar-categories__icon" aria-hidden="true"><?php echo bdus_icon('folder', 16, 16); ?></span>
                    <span><?php echo esc_html($category->name); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
