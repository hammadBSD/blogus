<?php
/**
 * Featured hero grid — 1 large + 2 side posts.
 *
 * @var WP_Post[] $posts
 */

if (empty($posts)) {
    return;
}

$main = $posts[0];
$side = array_slice($posts, 1, 2);
?>
<section class="bdus-featured-grid" aria-label="Featured blog posts">
    <a class="bdus-hero-card bdus-hero-card--main" href="<?php echo esc_url(get_permalink($main)); ?>">
        <div class="bdus-hero-card__media">
            <img src="<?php echo esc_url(bdus_post_thumbnail_url($main, 'large')); ?>" alt="" loading="eager">
        </div>
        <div class="bdus-hero-card__overlay" aria-hidden="true"></div>
        <div class="bdus-hero-card__content">
            <p class="bdus-hero-card__cats"><?php echo esc_html(bdus_post_categories_label($main)); ?></p>
            <h2 class="bdus-hero-card__title"><?php echo esc_html(get_the_title($main)); ?></h2>
            <p class="bdus-hero-card__meta"><?php echo esc_html(bdus_post_author_line($main)); ?></p>
        </div>
    </a>

    <div class="bdus-featured-grid__side">
        <?php foreach ($side as $post) : ?>
            <a class="bdus-hero-card bdus-hero-card--side" href="<?php echo esc_url(get_permalink($post)); ?>">
                <div class="bdus-hero-card__media">
                    <img src="<?php echo esc_url(bdus_post_thumbnail_url($post, 'medium_large')); ?>" alt="" loading="lazy">
                </div>
                <div class="bdus-hero-card__overlay" aria-hidden="true"></div>
                <div class="bdus-hero-card__content">
                    <p class="bdus-hero-card__cats"><?php echo esc_html(bdus_post_categories_label($post)); ?></p>
                    <h3 class="bdus-hero-card__title"><?php echo esc_html(get_the_title($post)); ?></h3>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
