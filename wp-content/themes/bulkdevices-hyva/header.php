<?php
/**
 * Header — mirrors BulkDevices Hyvä Magento storefront.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="bdus-top-bar" role="region" aria-label="Store announcements">
    <div class="bdus-top-bar__inner container mx-auto px-6">
        <ul class="bdus-top-bar__list">
            <li class="bdus-top-bar__item">
                <span class="bdus-top-bar__icon" aria-hidden="true"><?php echo bdus_icon('truck', 20, 20); ?></span>
                <span class="bdus-top-bar__text">Fast &amp; Tracked US Shipping On All Full Systems</span>
            </li>
            <li class="bdus-top-bar__item">
                <span class="bdus-top-bar__icon" aria-hidden="true"><?php echo bdus_icon('plane', 20, 20); ?></span>
                <span class="bdus-top-bar__text">Cheapest Worldwide Delivery Rates Anywhere</span>
            </li>
        </ul>
    </div>
</div>

<div id="header" class="bdus-header relative z-30 w-full">
    <div class="bdus-header__container">
        <div class="bdus-header__main">
            <div class="bdus-header__logo-wrap">
                <a class="flex items-center justify-center text-xl font-medium" href="<?php echo esc_url(bdus_store_url()); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    <img
                        src="<?php echo esc_url(bdus_static_url('images/logo.svg')); ?>"
                        alt="BulkDevices"
                        width="189"
                        height="64"
                        loading="eager"
                    >
                </a>
            </div>

            <div class="bdus-header__search">
                <div class="bdus-header-search">
                    <search title="Store" role="search">
                        <form
                            id="search_mini_form"
                            class="form minisearch input-group"
                            action="<?php echo esc_url(bdus_store_url('catalogsearch/result/')); ?>"
                            method="get"
                        >
                            <div class="input-group relative grow">
                                <label class="sr-only" for="search">Search</label>
                                <input
                                    id="search"
                                    type="search"
                                    name="q"
                                    placeholder="Search Keyword, LN or model number"
                                    class="form-input grow"
                                    autocomplete="off"
                                >
                            </div>
                            <button type="submit" class="btn shrink-0" title="Search" aria-label="Search">
                                <?php echo bdus_icon('search', 20, 20); ?>
                            </button>
                        </form>
                    </search>
                </div>
            </div>

            <div class="bdus-header__actions">
                <a href="tel:+19036774333" class="bdus-header__phone">
                    <span class="bdus-header__phone-icon" aria-hidden="true"><?php echo bdus_icon('phone', 32, 32); ?></span>
                    <span class="bdus-header__phone-text">
                        <span class="bdus-header__phone-label">Call Us at</span>
                        <span class="bdus-header__phone-number">(903) 677-4333</span>
                    </span>
                </a>

                <a
                    id="menu-cart-icon"
                    class="bdus-header__cart"
                    href="<?php echo esc_url(bdus_store_url('checkout/cart/')); ?>"
                    aria-label="View cart"
                >
                    <span class="bdus-header__cart-icon" aria-hidden="true">
                        <?php echo bdus_icon('shopping-cart', 32, 32); ?>
                    </span>
                    <span class="bdus-header__cart-text">
                        <span class="bdus-header__cart-count">item(s) - 0</span>
                        <span class="bdus-header__cart-total">$0.00</span>
                    </span>
                </a>
            </div>
        </div>

        <div class="bdus-header__nav">
            <?php get_template_part('template-parts/megamenu', 'desktop'); ?>
        </div>
    </div>
</div>

<main class="page-main" id="maincontent">
