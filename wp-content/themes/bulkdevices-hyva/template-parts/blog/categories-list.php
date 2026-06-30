<?php
/**
 * Categories list section.
 *
 * @var WP_Post[] $posts
 * @var int       $current_page
 * @var int       $total_pages
 */
?>
<section class="bdus-categories-list" aria-label="Categories">
    <?php bdus_render_section_heading('Categories'); ?>

    <?php if (empty($posts)) : ?>
        <p>No posts found.</p>
    <?php else : ?>
        <?php foreach ($posts as $post) : ?>
            <?php include locate_template('template-parts/blog/list-card.php'); ?>
        <?php endforeach; ?>

        <?php bdus_render_pagination($current_page, $total_pages); ?>
    <?php endif; ?>
</section>
