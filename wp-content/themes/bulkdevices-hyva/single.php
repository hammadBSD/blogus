<?php
/**
 * Single post template.
 */

get_header();
?>

<div class="bdus-blog-main">
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('bdus-blog-single'); ?> id="post-<?php the_ID(); ?>">
            <h1 class="entry-title"><?php the_title(); ?></h1>
            <p class="bdus-blog-meta"><?php echo esc_html(get_the_date()); ?> · <?php echo esc_html(bdus_post_categories_label(get_post())); ?></p>
            <?php if (has_post_thumbnail()) : ?>
                <div class="bdus-blog-single__thumb">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php
get_footer();
