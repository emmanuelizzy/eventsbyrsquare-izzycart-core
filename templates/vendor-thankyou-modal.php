<?php
$config = ICoreConfig();
$content = get_post($config->vendor_form_thankyou_reuseable_id);
$showElement = false;

if ($content && $content instanceof WP_Post) {
    $shortcodesCustomCss = get_post_meta( $content->ID, '_wpb_shortcodes_custom_css', true );
    $shortcodesCustomCss = $shortcodesCustomCss? wp_strip_all_tags($shortcodesCustomCss) : '';
    $showElement = true;
}
?>
<?php if( $showElement ) : ?>
    <div id="icore-eventsbyrsquare-vendor-ty-modal-wrap" class="icore-eventsbyrsquare-thankyou-popup-modal-wrap">
        <div class="icore-eventsbyrsquare-thankyou-popup-modal__backdrop"></div>
        <div id="icore-eventsbyrsquare-vendor-ty-modal" class="icore-eventsbyrsquare-thankyou-popup-modal">
            <div class="icore-eventsbyrsquare-thankyou-popup-modal__inner">
                <div class="icore-eventsbyrsquare-thankyou-popup-modal__close">
                    <button type="button" class="icore-eventsbyrsquare-thankyou-popup-modal__close-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
                <div class="icore-eventsbyrsquare-thankyou-popup-modal__content">
                    <?php if( $content ) : ?>
                        <div style="display: none;">
                            <style type="text/css" id="client-thankyou-content-css"><?php echo $shortcodesCustomCss;?></style>
                        </div>
                        <?php echo do_shortcode($content->post_content); ?>
                    <?php else : ?>
                        <div class="icore-eventsbyrsquare-thankyou-popup-modal__content-empty">
                            <?php echo esc_html__('Vendor thank you popup content not found', 'izzycart-core'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>