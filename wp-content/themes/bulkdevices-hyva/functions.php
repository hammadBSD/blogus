<?php
/**
 * BulkDevices Hyvä blog theme bootstrap.
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/config.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/categories-menu.php';
require_once get_template_directory() . '/inc/blog-helpers.php';

add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    add_image_size('bdus-blog-row', 280, 200, true);
    add_image_size('bdus-blog-list', 440, 300, true);
});

add_action('wp_enqueue_scripts', static function (): void {
    $hyva_styles = [
        'bdus-hyva-styles' => 'css/styles.css',
        'bdus-hyva-top-bar' => 'css/top-bar.css',
        'bdus-hyva-header' => 'css/header.css',
        'bdus-hyva-desktop-menu' => 'css/desktop-menu.css',
        'bdus-hyva-footer-top' => 'css/footer-top.css',
        'bdus-hyva-footer-middle' => 'css/footer-middle.css',
        'bdus-hyva-frontendff' => 'css/frontendff.css',
    ];

    foreach ($hyva_styles as $handle => $relative_path) {
        wp_enqueue_style(
            $handle,
            bdus_static_url($relative_path),
            [],
            null
        );
    }

    wp_style_add_data('bdus-hyva-desktop-menu', 'media', 'screen and (min-width: 1024px)');

    $theme_version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'bulkdevices-hyva',
        get_stylesheet_uri(),
        array_keys($hyva_styles),
        $theme_version
    );

    if (is_home() || is_front_page() || is_single() || is_page() || is_archive() || is_search()) {
        wp_enqueue_style(
            'bdus-blog-home',
            get_template_directory_uri() . '/css/blog-home.css',
            ['bulkdevices-hyva'],
            $theme_version
        );

        wp_enqueue_style(
            'bdus-hyva-pdp',
            bdus_static_url('css/pdp.css'),
            ['bdus-hyva-styles'],
            null
        );
    }

    wp_enqueue_script(
        'bdus-megamenu',
        get_template_directory_uri() . '/js/megamenu.js',
        [],
        $theme_version,
        true
    );

    wp_localize_script('bdus-megamenu', 'bdusMegamenu', [
        'firstCategoryWithChildren' => bdus_first_category_with_children_index(),
    ]);

    wp_enqueue_script(
        'bdus-alpine',
        bdus_static_url('Hyva_Theme/js/alpine3.min.js'),
        ['bdus-megamenu'],
        null,
        ['in_footer' => true, 'strategy' => 'defer']
    );
});

add_filter('body_class', static function (array $classes): array {
    $classes[] = 'bdus-blog-body';

    return $classes;
});

remove_action('wp_head', 'wp_global_styles_render_svg_filters');
add_filter('should_load_separate_core_block_assets', '__return_true');

add_action('wp_head', static function (): void {
    echo '<style>[x-cloak]{display:none!important}</style>' . "\n";
}, 1);
