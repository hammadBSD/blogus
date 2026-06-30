<?php
/**
 * Single post — Figma blog detail layout.
 */

get_header();
?>

<div class="bdus-blog-main bdus-blog-main--single">
    <?php while (have_posts()) : the_post(); ?>
        <nav class="bdus-blog-toolbar bdus-blog-toolbar--single" aria-label="Breadcrumb">
            <ol class="bdus-breadcrumbs">
                <li><a href="<?php echo esc_url(bdus_store_url()); ?>">Home</a></li>
                <li class="bdus-breadcrumbs__sep" aria-hidden="true">&rsaquo;</li>
                <li aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>

        <div class="bdus-single-layout">
            <article <?php post_class('bdus-blog-single'); ?> id="post-<?php the_ID(); ?>">
                <?php get_template_part('template-parts/blog/single', 'article'); ?>
            </article>

            <aside class="bdus-single-sidebar" aria-label="Blog sidebar">
                <?php
                get_template_part('template-parts/blog/sidebar', 'search');
                get_template_part('template-parts/blog/sidebar', 'categories');
                get_template_part('template-parts/blog/sidebar', 'recent-posts');
                ?>
            </aside>
        </div>
    <?php endwhile; ?>
</div>

<?php
get_footer();
