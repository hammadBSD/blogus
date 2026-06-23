<?php
/**
 * Blog homepage helpers.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return WP_Post[]
 */
function bdus_get_recent_posts(int $count = 8): array
{
    return get_posts([
        'numberposts' => $count,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
        'suppress_filters' => false,
    ]);
}

/**
 * @return WP_Post[]
 */
function bdus_get_list_posts(int $per_page, int $paged): array
{
    $upper_count = 8;
    $offset = $upper_count + (($paged - 1) * $per_page);

    return get_posts([
        'numberposts' => $per_page,
        'offset' => $offset,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
        'suppress_filters' => false,
    ]);
}

function bdus_count_list_posts(): int
{
    $total = (int) wp_count_posts()->publish;
    return max(0, $total - 8);
}

function bdus_list_total_pages(int $per_page): int
{
    $list_count = bdus_count_list_posts();
    return max(1, (int) ceil($list_count / $per_page));
}

function bdus_post_categories_label(WP_Post $post): string
{
    $terms = get_the_category($post->ID);
    if (empty($terms)) {
        return '';
    }

    return implode(', ', wp_list_pluck($terms, 'name'));
}

function bdus_post_author_line(WP_Post $post): string
{
    $author = get_the_author_meta('display_name', (int) $post->post_author);
    $date = get_the_date('F j, Y', $post);

    return sprintf('By %s | Last Updated: %s', $author, $date);
}

function bdus_post_thumbnail_url(WP_Post $post, string $size = 'large'): string
{
    $thumb = get_the_post_thumbnail_url($post, $size);
    if ($thumb) {
        return $thumb;
    }

    return get_template_directory_uri() . '/assets/images/blog-placeholder.jpg';
}

function bdus_render_section_heading(string $title): void
{
    ?>
    <div class="bdus-section-heading">
        <h2 class="bdus-section-heading__title"><?php echo esc_html($title); ?></h2>
        <span class="bdus-section-heading__line" aria-hidden="true"></span>
    </div>
    <?php
}

function bdus_render_pagination(int $current_page, int $total_pages): void
{
    if ($total_pages <= 1) {
        return;
    }

    $base = trailingslashit(home_url('/')) . '%_%';
    $format = 'page/%#%/';

    $links = paginate_links([
        'base' => $base,
        'format' => $format,
        'current' => $current_page,
        'total' => $total_pages,
        'type' => 'array',
        'prev_text' => '&lsaquo;',
        'next_text' => '&rsaquo;',
        'mid_size' => 1,
        'end_size' => 1,
    ]);

    if (empty($links) || !is_array($links)) {
        return;
    }

    echo '<nav class="bdus-pagination" aria-label="Blog pages"><ul class="bdus-pagination__list">';
    foreach ($links as $link) {
        $is_current = str_contains($link, 'current');
        $item_class = 'bdus-pagination__item' . ($is_current ? ' is-active' : '');
        echo '<li class="' . esc_attr($item_class) . '">' . $link . '</li>';
    }
    echo '</ul></nav>';
}
