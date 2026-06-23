<?php
/**
 * Page template.
 */

get_header();
?>

<?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('bdus-blog-single'); ?> id="post-<?php the_ID(); ?>">
        <h1 class="entry-title"><?php the_title(); ?></h1>
        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </article>
<?php endwhile; ?>

<?php
get_footer();
