<?php
/**
 * What's Trending section + sidebar.
 *
 * @var WP_Post[] $posts
 */

if (empty($posts)) {
    return;
}
?>
<section class="bdus-trending-layout" aria-label="What's trending">
    <div>
        <?php bdus_render_section_heading("What's Trending"); ?>
        <div class="bdus-trending-grid">
            <?php foreach ($posts as $post) : ?>
                <a class="bdus-trending-card" href="<?php echo esc_url(get_permalink($post)); ?>">
                    <div class="bdus-trending-card__media">
                        <img src="<?php echo esc_url(bdus_post_thumbnail_url($post, 'medium_large')); ?>" alt="" loading="lazy">
                        <span class="bdus-trending-card__cat"><?php echo esc_html(bdus_post_categories_label($post)); ?></span>
                    </div>
                    <h3 class="bdus-trending-card__title"><?php echo esc_html(get_the_title($post)); ?></h3>
                    <p class="bdus-trending-card__date"><?php echo esc_html(get_the_date('F j, Y', $post)); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php get_template_part('template-parts/blog/support', 'sidebar'); ?>
</section>
