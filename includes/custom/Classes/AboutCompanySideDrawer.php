<?php

if( ! class_exists('AboutCompanySideDrawer') ) {

    class AboutCompanySideDrawer
    {
        public function __construct()
        {
            add_action('wp_footer', [$this, 'handle'], 200, 1);
        }

        public function handle(): void
        {
            $aboutCompanyReusableId = 65;
            $aboutCompanyReusable = get_post($aboutCompanyReusableId);
            $shortcodesCustomCSS = '';

            if ($aboutCompanyReusable) {
                $shortcodesCustomCSS = get_post_meta( $aboutCompanyReusable->ID, '_wpb_shortcodes_custom_css', true );
                $shortcodesCustomCSS = $shortcodesCustomCSS ? wp_strip_all_tags($shortcodesCustomCSS) : '';
            }

            ob_start();
            ?>
            <div id="icore-about-company-drawer-overlay" class="about-company-drawer__overlay" onclick="$iCore.actions.closeAboutCompanyDrawer(this, event);"></div>
            <div id="icore-about-company-drawer" class="about-company-drawer">
                <div class="about-company-drawer__inner">
                    <button type="button" class="about-company-drawer__closeBtn" onclick="$iCore.actions.closeAboutCompanyDrawer(this, event);">
                        <svg width="24px" height="24px" stroke-width="1.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" color="currentColor"><path d="M6.75827 17.2426L12.0009 12M17.2435 6.75736L12.0009 12M12.0009 12L6.75827 6.75736M12.0009 12L17.2435 17.2426" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                    <div class="about-company-drawer__content">
                        <div class="about-company-drawer__content-inner">
                            <?php if( $aboutCompanyReusable ) : ?>
                                <div class="about-company-drawer__content-body"><?php echo do_shortcode($aboutCompanyReusable->post_content); ?></div>
                            <?php else : ?>
                                <div class="about-company-drawer__content-inner-empty"><?php echo esc_html__('About company content not found', 'igxhealth-core'); ?></div>
                            <?php endif; ?>
                        </div>
                        <div style="display: none;">
                            <style type="text/css" id="lre-registration-drawer-content-css"><?php echo $shortcodesCustomCSS;?></style>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            echo ob_get_clean();
        }
    }

    new AboutCompanySideDrawer();

}