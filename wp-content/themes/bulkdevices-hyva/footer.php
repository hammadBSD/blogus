<?php
/**
 * Footer — mirrors BulkDevices Hyvä Magento storefront.
 */

$social_links = [
    ['label' => 'Facebook', 'url' => 'https://www.facebook.com/bulkdevices', 'icon' => 'facebook'],
    ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/bulk-devices-us', 'icon' => 'linkedin'],
];

$footer_groups = bdus_footer_link_groups();
?>
</main>

<footer class="site-footer">
    <section class="site-footer-top" aria-label="Newsletter and social">
        <div class="site-footer-top__container">
            <div class="site-footer-top__inner">
                <div class="site-footer-top__newsletter">
                    <p class="site-footer-top__label">Sign Up For Newsletter</p>
                    <form
                        class="site-footer-top__form"
                        action="<?php echo esc_url(bdus_store_url('newsletter/subscriber/new/')); ?>"
                        method="post"
                        id="footer-newsletter-form"
                    >
                        <label class="sr-only" for="footer-newsletter-email">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            id="footer-newsletter-email"
                            class="site-footer-top__input"
                            placeholder="Enter Your Email Here.."
                            title="Email"
                            required
                        >
                        <button type="submit" class="site-footer-top__submit" title="Subscribe">Subscribe</button>
                    </form>
                </div>

                <div class="site-footer-top__social-wrap">
                    <p class="site-footer-top__social-label">Follow Us</p>
                    <ul class="site-footer-top__social">
                        <?php foreach ($social_links as $social) : ?>
                            <li>
                                <a
                                    href="<?php echo esc_url($social['url']); ?>"
                                    class="site-footer-top__social-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?php echo esc_attr($social['label']); ?>"
                                >
                                    <?php echo bdus_social_icon($social['icon']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="site-footer-middle" aria-label="Site footer">
        <div class="site-footer-middle__container">
            <div class="site-footer-middle__grid">
                <div class="site-footer-middle__column">
                    <h2 class="site-footer-middle__title">About Bulk Devices</h2>
                    <ul class="site-footer-middle__links">
                        <?php foreach ($footer_groups['about'] as $link) : ?>
                            <li>
                                <a href="<?php echo esc_url(bdus_link_href($link)); ?>" class="site-footer-middle__link">
                                    <?php echo esc_html($link['label']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="site-footer-middle__extra">
                        <p class="site-footer-middle__extra-title">Follow us</p>
                        <ul class="site-footer-middle__social">
                            <?php foreach ($social_links as $social) : ?>
                                <li>
                                    <a
                                        href="<?php echo esc_url($social['url']); ?>"
                                        class="site-footer-middle__social-link"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?php echo esc_attr($social['label']); ?>"
                                    >
                                        <?php echo bdus_social_icon($social['icon']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="site-footer-middle__column">
                    <h2 class="site-footer-middle__title">Featured Categories</h2>
                    <ul class="site-footer-middle__links">
                        <?php foreach ($footer_groups['categories'] as $link) : ?>
                            <li>
                                <a href="<?php echo esc_url(bdus_link_href($link)); ?>" class="site-footer-middle__link">
                                    <?php echo esc_html($link['label']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="site-footer-middle__extra">
                        <p class="site-footer-middle__extra-title">Shipping Partners</p>
                        <figure class="site-footer-middle__figure">
                            <img
                                src="<?php echo esc_url(bdus_static_url('images/shipping-partners.webp')); ?>"
                                alt="Shipping partners"
                                width="220"
                                height="40"
                                loading="lazy"
                                decoding="async"
                            >
                        </figure>
                    </div>
                </div>

                <div class="site-footer-middle__column">
                    <h2 class="site-footer-middle__title">Account</h2>
                    <ul class="site-footer-middle__links">
                        <?php foreach ($footer_groups['account'] as $link) : ?>
                            <li>
                                <a href="<?php echo esc_url(bdus_link_href($link)); ?>" class="site-footer-middle__link">
                                    <?php echo esc_html($link['label']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="site-footer-middle__extra">
                        <p class="site-footer-middle__extra-title">Secure Payment</p>
                        <figure class="site-footer-middle__figure">
                            <img
                                src="<?php echo esc_url(bdus_static_url('images/secure-payment-methods.webp')); ?>"
                                alt="Secure payment methods"
                                width="220"
                                height="40"
                                loading="lazy"
                                decoding="async"
                            >
                        </figure>
                    </div>
                </div>

                <div class="site-footer-middle__column">
                    <h2 class="site-footer-middle__title">Contact info</h2>
                    <ul class="site-footer-middle__contact">
                        <li class="site-footer-middle__contact-item">
                            <span class="site-footer-middle__contact-icon" aria-hidden="true"><?php echo bdus_icon('phone', 18, 18); ?></span>
                            <a href="tel:+19036774333" class="site-footer-middle__link">(903) 677-4333</a>
                        </li>
                        <li class="site-footer-middle__contact-item">
                            <span class="site-footer-middle__contact-icon" aria-hidden="true"><?php echo bdus_icon('mail', 18, 18); ?></span>
                            <a href="mailto:support@bulkdevices.com" class="site-footer-middle__link">support@bulkdevices.com</a>
                        </li>
                        <li class="site-footer-middle__contact-item">
                            <span class="site-footer-middle__contact-icon" aria-hidden="true"><?php echo bdus_icon('map-pin', 18, 18); ?></span>
                            <address class="site-footer-middle__address">13207 Lone Creek Pearland, TX 77548</address>
                        </li>
                    </ul>
                    <div class="site-footer-middle__hours">
                        <p class="site-footer-middle__hours-title">Working hours:</p>
                        <p class="site-footer-middle__hours-text">Mon - Fri / 8:00 am - 5:00 pm (EST)</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <p class="site-footer__copyright">
                &copy; <?php echo esc_html(gmdate('Y')); ?> BulkDevices. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
