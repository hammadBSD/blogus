<?php
/**
 * Sidebar search widget.
 */
?>
<div class="bdus-sidebar-widget bdus-sidebar-widget--search">
    <form role="search" method="get" class="bdus-sidebar-search" action="<?php echo esc_url(home_url('/')); ?>">
        <label class="screen-reader-text" for="bdus-sidebar-search-input">Search blog</label>
        <input
            id="bdus-sidebar-search-input"
            type="search"
            name="s"
            placeholder="Search ..."
            value="<?php echo esc_attr(get_search_query()); ?>"
        >
        <button type="submit" aria-label="Search">
            <?php echo bdus_icon('search', 18, 18); ?>
        </button>
    </form>
</div>
