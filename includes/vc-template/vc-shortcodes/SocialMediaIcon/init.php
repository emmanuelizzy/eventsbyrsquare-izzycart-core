<?php

if( ! class_exists('SocialMediaIcon') ) {

    class SocialMediaIcon extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'icon'          => '',
                'icon_size'     => 24,
                'link'          => '',
                'title'         => '',
                'size'          => '14px|21px|400',
                'text_color'    => '#000000',
                'icon_color'    => '#000000',
                'link_padding'  => '8px|0px|8px|0px',
                'icon_text_gap' => 12,
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_social_media_icon',
                $this->vcAssetUrl('social-media-icon.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'socialmedia-icon';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            // Stop all if VC is not enabled
            if ( !defined( 'WPB_VC_VERSION' ) ) {
                return;
            }

            $this->vcMapper([
                'name'                      => __( 'Social Media Icon', 'eventsbyrsquare-core' ),
                'description'               => 'Add social media icon to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addIconManagerParam(__('Icon', 'eventsbyrsquare-core'), 'icon', '');

                    $this->addNumberParam(__('Icon size', 'eventsbyrsquare-core'), 'icon_size', 24, 1, 200, 'px');

                    $this->addLinkParam(__('Link', 'eventsbyrsquare-core'), 'link', '');

                    $this->addTextParam(__('Link title', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addSeparator(__('Typography', 'eventsbyrsquare-core'));

                    $this->addFontSizer(__('Size', 'eventsbyrsquare-core'), 'size', '14px|21px|400', [
                        'description' => __('Select the font size, line height and font weight for this title', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSeparator(__('Color', 'eventsbyrsquare-core'));

                    $this->addColorParam(__('Text color', 'eventsbyrsquare-core'), 'text_color', '#000000');

                    $this->addColorParam(__('Icon color', 'eventsbyrsquare-core'), 'icon_color', '#000000');

                    $this->addSeparator(__('Styling', 'eventsbyrsquare-core'));

                    $this->addSpacingParam(__('Padding', 'eventsbyrsquare-core'), 'link_padding', '8px|0px|8px|0px');

                    $this->addNumberParam(__('Gap', 'eventsbyrsquare-core'), 'icon_text_gap', 12, 0, 100, 'px');

                }),
            ]);
        }

        /**
         * {@inheritDoc}
         */
        public function html($params, $atts, $content = null)
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $dynamicId = "social-media-icon-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            $paddingObj = $this->helper->resolveSpacing($link_padding);
            $sizerObj = $this->helper->resolveFontSizer($size);

            $styleProps = $this->styleProp([
                '--social-micon-pt'     => $paddingObj->top,
                '--social-micon-pr'     => $paddingObj->right,
                '--social-micon-pb'     => $paddingObj->bottom,
                '--social-micon-pl'     => $paddingObj->left,
                '--social-micon-fz'     => $sizerObj->font_size,
                '--social-micon-lh'     => $sizerObj->line_height,
                '--social-micon-fw'     => $sizerObj->font_weight,
                '--social-micon-gap'    => $icon_text_gap . 'px',
                '--social-micon-size'   => $icon_size . 'px',
                '--social-micon-icolor' => $icon_color,
                '--social-micon-tcolor' => $text_color,
            ]);

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="social-media-icon-wrapper<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <a <?php echo $this->helper->renderLinkAttributes($link); ?> class="social-media-icon__link">
                    <span class="social-media-icon__link-icon icore-display-flex"><?php echo $this->renderSocialMediaIcon($icon) ?></span>
                    <?php if( !empty($title) ) : ?>
                        <span class="social-media-icon__link-text"><?php echo $title ?></span>
                    <?php endif; ?>
                </a>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render selected social media icon
         *
         * @param string $icon
         * @return string
         */
        private function renderSocialMediaIcon(string $icon): string
        {
            $processedIcon = $icon;

            ob_start();
            ?>
            <i class="<?php echo $processedIcon ?>"></i>
            <?php
            return ob_get_clean();
        }
    }

    new SocialMediaIcon();
}
