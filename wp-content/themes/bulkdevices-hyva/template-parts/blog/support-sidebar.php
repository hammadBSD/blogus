<?php
/**
 * Expert Team Support sidebar — matches Magento PDP sidebar (sidebar.phtml).
 */

$contact_form_action = bdus_store_url('contact/index/post/');
$support_avatar = get_template_directory_uri() . '/assets/images/support-avatar.png';
?>
<aside class="bb-pdp-sidebar pb-6 md:py-6" aria-label="<?php esc_attr_e('Expert team support', 'bulkdevices-hyva'); ?>">
    <div class="bb-pdp-sidebar__inner bb-pdp-page">
        <div class="bb-pdp-sidebar__support">
            <img
                class="bb-pdp-sidebar__support-avatar"
                src="<?php echo esc_url($support_avatar); ?>"
                width="85"
                height="85"
                alt="<?php esc_attr_e('Expert Team Support', 'bulkdevices-hyva'); ?>"
                loading="lazy"
                decoding="async"
            >
            <div class="bb-pdp-sidebar__support-body">
                <p class="bb-pdp-sidebar__support-heading"><?php esc_html_e('Expert Team Support', 'bulkdevices-hyva'); ?></p>
                <div class="bb-pdp-sidebar__support-links">
                    <button
                        type="button"
                        class="bb-pdp-sidebar__support-link bb-pdp-sidebar__support-link--chat"
                    ><?php esc_html_e('Chat', 'bulkdevices-hyva'); ?></button>
                    <a
                        class="bb-pdp-sidebar__support-link bb-pdp-sidebar__support-link--whatsapp bb-pdp-sidebar__support-link--desktop"
                        href="https://web.whatsapp.com/send?phone=19036774333&amp;text=<?php echo rawurlencode('Hello, I would like a quote for bulk quantity.'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    ><?php esc_html_e('Whatsapp', 'bulkdevices-hyva'); ?></a>
                    <a
                        class="bb-pdp-sidebar__support-link bb-pdp-sidebar__support-link--whatsapp bb-pdp-sidebar__support-link--mobile"
                        href="https://wa.me/19036774333?text=<?php echo rawurlencode('Hello, I would like a quote for bulk quantity.'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    ><?php esc_html_e('Whatsapp', 'bulkdevices-hyva'); ?></a>
                    <a
                        class="bb-pdp-sidebar__support-link bb-pdp-sidebar__support-link--email"
                        href="mailto:support@bulkdevices.com"
                    ><?php esc_html_e('Email', 'bulkdevices-hyva'); ?></a>
                </div>
                <p class="bb-pdp-sidebar__support-note"><?php esc_html_e('Looking for a quote for special price or bulk quantity', 'bulkdevices-hyva'); ?></p>
            </div>
        </div>

        <form
            class="bb-pdp-sidebar__form form contact"
            action="<?php echo esc_url($contact_form_action); ?>"
            id="blog-contact-form"
            method="post"
        >
            <input type="hidden" name="comment" value="<?php echo esc_attr__('Request for quote from blog', 'bulkdevices-hyva'); ?>">
            <input type="hidden" name="rfq_submission" value="1">
            <input type="hidden" name="rfq_source" value="blog_sidebar">
            <fieldset class="bb-pdp-sidebar__fieldset">
                <legend class="sr-only"><?php esc_html_e('Write Us', 'bulkdevices-hyva'); ?></legend>
                <div class="bb-pdp-sidebar__fields">
                    <div class="field name required">
                        <label class="sr-only" for="blog-contact-name"><?php esc_html_e('Full Name', 'bulkdevices-hyva'); ?></label>
                        <input
                            name="name"
                            id="blog-contact-name"
                            class="bb-pdp-sidebar__input"
                            type="text"
                            placeholder="<?php esc_attr_e('Full Name', 'bulkdevices-hyva'); ?>"
                            required
                        >
                    </div>
                    <div class="field email required">
                        <label class="sr-only" for="blog-contact-email"><?php esc_html_e('Email Address', 'bulkdevices-hyva'); ?></label>
                        <input
                            name="email"
                            id="blog-contact-email"
                            class="bb-pdp-sidebar__input"
                            type="email"
                            placeholder="<?php esc_attr_e('Email Address', 'bulkdevices-hyva'); ?>"
                            required
                        >
                    </div>
                    <div class="field telephone">
                        <label class="sr-only" for="blog-contact-telephone"><?php esc_html_e('Phone Number', 'bulkdevices-hyva'); ?></label>
                        <input
                            name="telephone"
                            id="blog-contact-telephone"
                            class="bb-pdp-sidebar__input"
                            type="text"
                            placeholder="<?php esc_attr_e('Phone Number', 'bulkdevices-hyva'); ?>"
                        >
                    </div>
                    <div class="field partnum">
                        <label class="sr-only" for="blog-contact-partnum"><?php esc_html_e('Part Number', 'bulkdevices-hyva'); ?></label>
                        <input
                            name="partnum"
                            id="blog-contact-partnum"
                            class="bb-pdp-sidebar__input"
                            type="text"
                            placeholder="<?php esc_attr_e('Part Number', 'bulkdevices-hyva'); ?>"
                        >
                    </div>
                </div>
            </fieldset>
            <div class="bb-pdp-sidebar__actions">
                <input type="hidden" name="hideit" value="">
                <button type="submit" class="bb-pdp-sidebar__submit" title="<?php esc_attr_e('Submit', 'bulkdevices-hyva'); ?>">
                    <span><?php esc_html_e('Submit Now', 'bulkdevices-hyva'); ?></span>
                </button>
            </div>
        </form>
    </div>
</aside>
