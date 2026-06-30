<?php
/**
 * Blog homepage — Figma layout.
 */

get_header();

$list_per_page = 6;
$current_page = max(1, (int) get_query_var('paged'));
$is_blog_home = is_home() || is_front_page();
$is_first_page = $current_page === 1;
$main_class = 'bdus-blog-main' . ($is_blog_home && $is_first_page ? '' : ' bdus-blog-main--list-only');
?>

<div class="<?php echo esc_attr($main_class); ?>">
    <div class="bdus-blog-toolbar">
        <ol class="bdus-breadcrumbs">
            <li><a href="<?php echo esc_url(bdus_store_url()); ?>">Home</a></li>
            <li class="bdus-breadcrumbs__sep" aria-hidden="true">&raquo;</li>
            <li aria-current="page">Our Latest Blogs</li>
        </ol>

        <div class="bdus-blog-search">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="screen-reader-text" for="bdus-blog-search-input">Search blog</label>
                <input id="bdus-blog-search-input" type="search" name="s" placeholder="Search ..." value="<?php echo esc_attr(get_search_query()); ?>">
                <button type="submit" aria-label="Search">
                    <?php echo bdus_icon('search', 18, 18); ?>
                </button>
            </form>
        </div>
    </div>

    <?php if ($is_blog_home && $is_first_page) : ?>
        <?php
        $recent = bdus_get_recent_posts(8);
        $featured = array_slice($recent, 0, 3);
        $row_posts = array_slice($recent, 3, 3);
        $trending = array_slice($recent, 6, 2);
        ?>

        <?php
        if (!empty($featured)) {
            $posts = $featured;
            include locate_template('template-parts/blog/featured-hero.php');
        }
        ?>

        <?php
        if (!empty($row_posts)) {
            $posts = $row_posts;
            include locate_template('template-parts/blog/post-row.php');
        }
        ?>

        <?php include locate_template('template-parts/blog/features-banner.php'); ?>

        <?php
        if (!empty($trending)) {
            $posts = $trending;
            include locate_template('template-parts/blog/trending-section.php');
        }
        ?>
    <?php endif; ?>

    <?php
    $list_posts = bdus_get_list_posts($list_per_page, $current_page);
    $total_pages = bdus_list_total_pages($list_per_page);
    $posts = $list_posts;
    include locate_template('template-parts/blog/categories-list.php');
    ?>
</div>

<?php
get_footer();
