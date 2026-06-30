<?php
/**
 * Category, tag, search, and other archive layouts.
 */

$archive_title = '';
$archive_description = '';
$breadcrumb_current = '';

if (is_category()) {
    $archive_title = single_cat_title('', false);
    $archive_description = category_description();
    $breadcrumb_current = $archive_title;
} elseif (is_tag()) {
    $archive_title = single_tag_title('', false);
    $archive_description = tag_description();
    $breadcrumb_current = $archive_title;
} elseif (is_search()) {
    $archive_title = 'Search Results';
    $breadcrumb_current = sprintf('Search: %s', get_search_query());
} elseif (is_author()) {
    $archive_title = get_the_author();
    $breadcrumb_current = $archive_title;
} elseif (is_date()) {
    if (is_year()) {
        $archive_title = get_the_date('Y');
    } elseif (is_month()) {
        $archive_title = get_the_date('F Y');
    } else {
        $archive_title = get_the_date();
    }
    $breadcrumb_current = $archive_title;
} else {
    $archive_title = post_type_archive_title('', false) ?: __('Archives', 'bulkdevices-hyva');
    $breadcrumb_current = $archive_title;
}
?>

<div class="bdus-blog-main bdus-blog-main--archive">
    <nav class="bdus-blog-toolbar bdus-blog-toolbar--single" aria-label="Breadcrumb">
        <ol class="bdus-breadcrumbs">
            <li><a href="<?php echo esc_url(bdus_store_url()); ?>">Home</a></li>
            <li class="bdus-breadcrumbs__sep" aria-hidden="true">&rsaquo;</li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Our Latest Blogs</a></li>
            <li class="bdus-breadcrumbs__sep" aria-hidden="true">&rsaquo;</li>
            <li aria-current="page"><?php echo esc_html($breadcrumb_current); ?></li>
        </ol>
    </nav>

    <div class="bdus-single-layout">
        <div class="bdus-archive-main">
            <header class="bdus-archive-header">
                <h1 class="bdus-archive-header__title"><?php echo esc_html($archive_title); ?></h1>
                <?php if ($archive_description !== '') : ?>
                    <div class="bdus-archive-header__description"><?php echo wp_kses_post($archive_description); ?></div>
                <?php endif; ?>
            </header>

            <section class="bdus-archive-list" aria-label="<?php echo esc_attr($archive_title); ?>">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <?php
                        $post = get_post();
                        include locate_template('template-parts/blog/list-card.php');
                        ?>
                    <?php endwhile; ?>

                    <?php bdus_render_query_pagination(); ?>
                <?php else : ?>
                    <p class="bdus-archive-empty">No posts found.</p>
                <?php endif; ?>
            </section>
        </div>

        <aside class="bdus-single-sidebar" aria-label="Blog sidebar">
            <?php
            get_template_part('template-parts/blog/sidebar', 'search');
            get_template_part('template-parts/blog/sidebar', 'categories');
            get_template_part('template-parts/blog/sidebar', 'recent-posts');
            ?>
        </aside>
    </div>
</div>
