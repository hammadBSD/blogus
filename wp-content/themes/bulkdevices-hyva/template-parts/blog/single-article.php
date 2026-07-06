<?php
/**
 * Single post article body.
 */

$post = get_post();
if (!$post instanceof WP_Post) {
    return;
}

$excerpt = bdus_post_excerpt_text($post);
$comments_url = get_comments_link($post);
?>

<header class="bdus-single-header">
    <h1 class="bdus-single-header__title entry-title"><?php the_title(); ?></h1>

    <!-- <?php if ($excerpt !== '') : ?>
        <p class="bdus-single-header__excerpt"><?php echo esc_html($excerpt); ?></p>
    <?php endif; ?> -->
</header>

<?php if (has_post_thumbnail()) : ?>
    <div class="bdus-blog-single__thumb">
        <?php the_post_thumbnail('large'); ?>
    </div>
<?php endif; ?>

<ul class="bdus-single-meta">
    <li class="bdus-single-meta__item">
        <span class="bdus-single-meta__icon" aria-hidden="true"><?php echo bdus_icon('calendar', 16, 16); ?></span>
        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('F j, Y')); ?></time>
    </li>
    <li class="bdus-single-meta__item">
        <span class="bdus-single-meta__icon" aria-hidden="true"><?php echo bdus_icon('message-circle', 16, 16); ?></span>
        <a href="<?php echo esc_url($comments_url); ?>"><?php echo esc_html(bdus_post_comments_label($post)); ?></a>
    </li>
    <li class="bdus-single-meta__item">
        <span class="bdus-single-meta__icon" aria-hidden="true"><?php echo bdus_icon('user', 16, 16); ?></span>
        <span>By: <?php the_author(); ?></span>
    </li>
</ul>

<div class="entry-content bdus-single-content">
    <?php the_content(); ?>
</div>
