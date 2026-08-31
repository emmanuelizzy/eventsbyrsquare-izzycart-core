<?php
$config = ICoreConfig();
$content = get_post($config->vendor_form_reuseable_id);
$showElement = false;

if ($content && $content instanceof WP_Post) {
    $shortcodesCustomCss = get_post_meta( $content->ID, '_wpb_shortcodes_custom_css', true );
    $shortcodesCustomCss = $shortcodesCustomCss? wp_strip_all_tags($shortcodesCustomCss) : '';
    $showElement = true;
}
?>
<?php if( $showElement ) : ?>
    <div id="icore-eventsbyrsquare-modal-wrap" class="icore-eventsbyrsquare-popup-modal-wrap">
        <div class="icore-eventsbyrsquare-popup-modal__backdrop"></div>
        <div id="icore-eventsbyrsquare-modal" class="icore-eventsbyrsquare-popup-modal">
            <div class="icore-eventsbyrsquare-popup-modal__inner">
                <div class="icore-eventsbyrsquare-popup-modal__header">
                    <div class="icore-eventsbyrsquare-popup-modal__header-inner">
                        <h2 class="icore-eventsbyrsquare-popup-modal__title"><?php echo esc_html__('Partner with Us', 'izzycart-core'); ?></h2>
                        <div class="icore-eventsbyrsquare-popup-modal__close">
                            <button type="button" class="icore-eventsbyrsquare-popup-modal__close-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="icore-eventsbyrsquare-popup-modal__content">
                    <?php if( $content ) : ?>
                        <div style="display: none;">
                            <style type="text/css" id="vendor-application-content-css"><?php echo $shortcodesCustomCss;?></style>
                        </div>
                        <?php echo do_shortcode($content->post_content); ?>
                    <?php else : ?>
                        <div class="icore-eventsbyrsquare-popup-modal__content-empty">
                            <?php echo esc_html__('Vendor application popup content not found', 'izzycart-core'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>