<?php
/**
 * Shared Magento store URLs and asset paths for the blog theme.
 */

if (!defined('BDUS_STORE_URL')) {
    define('BDUS_STORE_URL', 'https://bulkdevices.com');
}

if (!defined('BDUS_STATIC_URL')) {
    define('BDUS_STATIC_URL', BDUS_STORE_URL . '/static/frontend/BulkDevices/hyva/en_US');
}

if (!defined('BDUS_LOGO_URL')) {
    define('BDUS_LOGO_URL', BDUS_STORE_URL . '/media/logo/stores/1/bdlogo.webp');
}

/**
 * Store logo URL (matches Magento admin upload).
 */
function bdus_logo_url(): string
{
    return BDUS_LOGO_URL;
}

/**
 * Build a Magento storefront URL from a relative path.
 */
function bdus_store_url(string $path = ''): string
{
    $path = ltrim($path, '/');

    return $path === '' ? trailingslashit(BDUS_STORE_URL) : trailingslashit(BDUS_STORE_URL) . $path;
}

/**
 * Build a Magento static asset URL.
 */
function bdus_static_url(string $path): string
{
    return trailingslashit(BDUS_STATIC_URL) . ltrim($path, '/');
}

/**
 * Header quick links (mirrors Magento desktop.phtml).
 *
 * @return array<int, array{label: string, path: string, external?: bool}>
 */
function bdus_header_quick_links(): array
{
    return [
        ['label' => 'Hard Drive', 'path' => 'storage-devices/internal-storage'],
        ['label' => 'Memory', 'path' => 'memory'],
        ['label' => 'CPU', 'path' => 'cpus'],
        ['label' => 'Power Supply', 'path' => 'power/power-classification/power-supplies'],
        ['label' => 'Motherboards', 'path' => 'motherboards'],
        ['label' => 'Switches', 'path' => 'networking-devices/switches'],
        ['label' => 'Storage', 'path' => 'storage-devices'],
    ];
}

/**
 * Footer link groups (mirrors Magento footer/middle.phtml).
 *
 * @return array<string, array<int, array{label: string, path: string, external?: bool, magento_route?: bool}>>
 */
function bdus_footer_link_groups(): array
{
    return [
        'about' => [
            ['label' => 'About Us', 'path' => 'about'],
            ['label' => 'Term and Condition', 'path' => 'terms-conditions'],
            ['label' => 'Privacy Policy', 'path' => 'privacy-policy'],
            ['label' => 'Warranty', 'path' => 'warranty-info'],
            ['label' => 'Contact Us', 'path' => 'contact'],
            ['label' => 'Blog', 'path' => 'blog'],
            ['label' => 'Sitemap', 'path' => 'sitemap.xml', 'external' => true],
        ],
        'categories' => [
            ['label' => 'Server Hard Drives', 'path' => 'storage-devices/internal-storage/server-hard-drive'],
            ['label' => 'Server Memory', 'path' => 'memory/memory-classification/server-memory'],
            ['label' => 'Power Supplies', 'path' => 'power/power-classification/power-supplies'],
            ['label' => 'Server Motherboards', 'path' => 'motherboards/motherboards-classification/server-motherboards'],
            ['label' => 'Processors', 'path' => 'cpus/processors'],
            ['label' => 'Network Switches', 'path' => 'networking-devices/switches/network-switches'],
        ],
        'account' => [
            ['label' => 'User Login', 'path' => 'customer/account/login', 'magento_route' => true],
            ['label' => 'User Registration', 'path' => 'customer/account/create', 'magento_route' => true],
            ['label' => 'My Account', 'path' => 'customer/account', 'magento_route' => true],
            ['label' => 'Shipping Policy', 'path' => 'shipping-policy'],
            ['label' => 'Order History', 'path' => 'sales/order/history', 'magento_route' => true],
        ],
    ];
}

/**
 * Resolve a footer/header link href.
 */
function bdus_link_href(array $link): string
{
    if (!empty($link['external'])) {
        return bdus_store_url($link['path']);
    }

    if (($link['path'] ?? '') === 'blog') {
        return home_url('/');
    }

    if (!empty($link['magento_route'])) {
        return bdus_store_url($link['path']);
    }

    return bdus_store_url($link['path']);
}

/**
 * Whether a quick link should be marked active on the blog.
 */
function bdus_is_current_nav_link(string $path): bool
{
    return $path === 'blog';
}
