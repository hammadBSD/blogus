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
            <a class="bdus-list-card" href="<?php echo esc_url(get_permalink($post)); ?>">
                <div class="bdus-list-card__thumb">
                    <img src="<?php echo esc_url(bdus_post_thumbnail_url($post, 'medium_large')); ?>" alt="" loading="lazy">
                </div>
                <div>
                    <p class="bdus-list-card__cat"><?php echo esc_html(bdus_post_categories_label($post)); ?></p>
                    <h3 class="bdus-list-card__title"><?php echo esc_html(get_the_title($post)); ?></h3>
                    <span class="bdus-list-card__more">Read More</span>
                </div>
            </a>
        <?php endforeach; ?>

        <?php bdus_render_pagination($current_page, $total_pages); ?>
    <?php endif; ?>
</section>
