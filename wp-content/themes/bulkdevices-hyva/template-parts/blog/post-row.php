<?php
/**
 * Three-column post row.
 *
 * @var WP_Post[] $posts
 */

if (empty($posts)) {
    return;
}
?>
<section class="bdus-post-row" aria-label="Recent blog posts">
    <?php foreach ($posts as $post) : ?>
        <a class="bdus-post-row__item" href="<?php echo esc_url(get_permalink($post)); ?>">
            <div class="bdus-post-row__thumb">
                <img src="<?php echo esc_url(bdus_post_thumbnail_url($post, 'medium')); ?>" alt="" loading="lazy">
            </div>
            <div>
                <h3 class="bdus-post-row__title"><?php echo esc_html(get_the_title($post)); ?></h3>
                <p class="bdus-post-row__cats">
                    Categories: <span><?php echo esc_html(bdus_post_categories_label($post)); ?></span>
                </p>
            </div>
        </a>
    <?php endforeach; ?>
</section>
