<?php

if( ! class_exists('ICoreFeatureBanner') ) {

    class ICoreFeatureBanner extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'image'                     => '',
                'banner_label'              => '',
                'button_text'               => 'View Showcase & Case Study',
                'show_arrow'                => '_yes',
                'modal_block'               => '',
                'modal_content_padding'     => '0|0|0|0',

                'label_font'                => '12px|150%|500',
                'label_color'               => 'rgba(0,0,0,0.65)',
                'label_position_left'       => 'clamp(20px, 4vw, 40px)',
                'label_position_bottom'     => 'clamp(72px, 10vw, 96px)',
                'enable_label_bleed'        => '_yes',
                'label_bleed_start'         => 'rgba(255,255,255,0.85)',
                'label_bleed_end'           => 'rgba(255,255,255,0)',
                'label_bleed_height'        => '120px',

                'banner_height_desktop'     => '480px',
                'banner_height_tab_l'       => '420px',
                'banner_height_tab_p'       => '380px',
                'banner_height_mobile_l'    => '340px',
                'banner_height_mobile_p'    => '300px',

                'background_size'           => 'cover',
                'background_pos'            => 'center center',
                'border_radius'             => '20px|20px|20px|20px',

                'section_id'                => '',
                'extracss'                  => '',
                'css'                       => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_icore_feature_banner',
                $this->vcAssetUrl('feature-banner.min.css'),
                [],
                '1.0.0'
            );

            wp_enqueue_script(
                $this->prefix . '_icore_feature_banner_js',
                $this->vcAssetUrl('feature-banner.min.js'),
                [ $this->prefix . '-app-js' ],
                '1.0.0',
                true
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-feature-banner';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            if ( !defined( 'WPB_VC_VERSION' ) ) {
                return;
            }

            $this->vcMapper([
                'name'          => __( 'Feature Banner', 'eventsbyrsquare-core' ),
                'description'   => 'Image banner with CTA that opens a modal with reusable block content',
                'params'        => $this->loadParam(function() {
                    $this->addImageParam(__('Banner Image', 'eventsbyrsquare-core'), 'image', '', [
                        'holder'      => 'img',
                        'class'       => 'icore_attach_image',
                        'description' => __('Select the banner background image.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Banner Label', 'eventsbyrsquare-core'), 'banner_label', '', [
                        'description' => __('Optional caption shown at the bottom-left of the banner.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addFontSizer(__('Label Font', 'eventsbyrsquare-core'), 'label_font', '12px|150%|500', [
                        'group'       => __('Banner Label', 'eventsbyrsquare-core'),
                        'description' => __('Set the font size, line height and font weight for the banner label.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addColorParam(__('Label Color', 'eventsbyrsquare-core'), 'label_color', 'rgba(0,0,0,0.65)', [
                        'group' => __('Banner Label', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Label position (left)', 'eventsbyrsquare-core'), 'label_position_left', 'clamp(20px, 4vw, 40px)', [
                        'group'       => __('Banner Label', 'eventsbyrsquare-core'),
                        'description' => __('Distance from the left edge. Accepts px, rem, %, or clamp(), e.g. 20px or clamp(20px, 4vw, 40px).', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Label position (bottom)', 'eventsbyrsquare-core'), 'label_position_bottom', 'clamp(72px, 10vw, 96px)', [
                        'group'       => __('Banner Label', 'eventsbyrsquare-core'),
                        'description' => __('Distance from the bottom edge. Accepts px, rem, %, or clamp(), e.g. 20px or clamp(72px, 10vw, 96px).', 'eventsbyrsquare-core'),
                    ]);

                    $this->addCheckboxParam(__('Enable bottom bleed', 'eventsbyrsquare-core'), 'enable_label_bleed', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '_yes', [
                        'group'       => __('Banner Label', 'eventsbyrsquare-core'),
                        'description' => __('Adds a small bottom gradient behind the label and button for readability.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addColorParam(__('Bleed start color', 'eventsbyrsquare-core'), 'label_bleed_start', 'rgba(255,255,255,0.85)', [
                        'group'       => __('Banner Label', 'eventsbyrsquare-core'),
                        'description' => __('Color at the bottom edge of the bleed (more opaque).', 'eventsbyrsquare-core'),
                        'dependency'  => [
                            'element' => 'enable_label_bleed',
                            'value'   => ['_yes'],
                        ],
                    ]);

                    $this->addColorParam(__('Bleed end color', 'eventsbyrsquare-core'), 'label_bleed_end', 'rgba(255,255,255,0)', [
                        'group'       => __('Banner Label', 'eventsbyrsquare-core'),
                        'description' => __('Color at the top of the bleed (usually transparent).', 'eventsbyrsquare-core'),
                        'dependency'  => [
                            'element' => 'enable_label_bleed',
                            'value'   => ['_yes'],
                        ],
                    ]);

                    $this->addTextParam(__('Bleed height', 'eventsbyrsquare-core'), 'label_bleed_height', '120px', [
                        'group'       => __('Banner Label', 'eventsbyrsquare-core'),
                        'description' => __('Height of the bottom gradient zone (e.g. 120px).', 'eventsbyrsquare-core'),
                        'dependency'  => [
                            'element' => 'enable_label_bleed',
                            'value'   => ['_yes'],
                        ],
                    ]);

                    $this->addTextParam(__('Button Text', 'eventsbyrsquare-core'), 'button_text', __('View Showcase & Case Study', 'eventsbyrsquare-core'), [
                        'admin_label' => true,
                    ]);

                    $this->addCheckboxParam(__('Show arrow icon', 'eventsbyrsquare-core'), 'show_arrow', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '_yes');

                    $this->addDropdownParam(__('Modal Content (Reusable Block)', 'eventsbyrsquare-core'), 'modal_block', $this->getReuseableBlockOptions(), '', [
                        'group'         => __('Modal', 'eventsbyrsquare-core'),
                        'admin_label'   => true,
                        'description'   => __('Select the reusable block to render inside the modal. Required for button click action.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSpacingParam(__('Modal content padding', 'eventsbyrsquare-core'), 'modal_content_padding', '0|0|0|0', [
                        'group'       => __('Modal', 'eventsbyrsquare-core'),
                        'description' => __('Padding inside the modal content area. Use 0|25px|0|25px for horizontal-only padding.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Banner Height (Desktop)', 'eventsbyrsquare-core'), 'banner_height_desktop', '480px', [
                        'group' => __('Banner Height', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Banner Height (Tablet Landscape)', 'eventsbyrsquare-core'), 'banner_height_tab_l', '420px', [
                        'group' => __('Banner Height', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Banner Height (Tablet Portrait)', 'eventsbyrsquare-core'), 'banner_height_tab_p', '380px', [
                        'group' => __('Banner Height', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Banner Height (Mobile Landscape)', 'eventsbyrsquare-core'), 'banner_height_mobile_l', '340px', [
                        'group' => __('Banner Height', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Banner Height (Mobile Portrait)', 'eventsbyrsquare-core'), 'banner_height_mobile_p', '300px', [
                        'group' => __('Banner Height', 'eventsbyrsquare-core'),
                    ]);

                    $this->addDropdownParam(__('Background Size', 'eventsbyrsquare-core'), 'background_size', [
                        __('Cover', 'eventsbyrsquare-core')   => 'cover',
                        __('Contain', 'eventsbyrsquare-core') => 'contain',
                    ], 'cover', [
                        'group' => __('Image Sizing', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Background Position', 'eventsbyrsquare-core'), 'background_pos', 'center center', [
                        'group' => __('Image Sizing', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSpacingParam(__('Border Radius', 'eventsbyrsquare-core'), 'border_radius', '20px|20px|20px|20px', [
                        'group' => __('Image Sizing', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSectionIdParam();
                    $this->addExtraCssParam();
                    $this->addDesignOptionParam();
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

            $dynamicId = "icore-feature-banner-el-{$this->helper->uniqueId()}";
            $modalWrapId = "{$dynamicId}-modal-wrap";

            if ($section_id) {
                $dynamicId = $section_id;
                $modalWrapId = "{$dynamicId}-modal-wrap";
            }

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(' ', $preparedCss);
            $cssClass = $this->getShortcodeCssClass($css, $atts);
            $border = $this->helper->resolveSpacing($border_radius);
            $modalPadding = $this->helper->resolveSpacing($modal_content_padding);
            $hasModal = (int) $modal_block > 0;
            $showArrow = $this->helper->toBoolean($show_arrow);
            $showBleed = !empty($banner_label) && $this->helper->toBoolean($enable_label_bleed);
            $labelFont = $this->helper->resolveFontSizer($label_font);

            $styleProps = $this->styleProp([
                '--icore-fb-height'         => $banner_height_desktop,
                '--icore-fb-border-rtl'     => $border->top,
                '--icore-fb-border-rtr'     => $border->right,
                '--icore-fb-border-rbr'     => $border->bottom,
                '--icore-fb-border-rbl'     => $border->left,
                '--icore-fb-image-bg-size'  => $background_size,
                '--icore-fb-image-bg-pos'   => $background_pos,
                '--icore-fb-label-size'     => $labelFont->font_size,
                '--icore-fb-label-lh'       => $labelFont->line_height,
                '--icore-fb-label-weight'   => $labelFont->font_weight,
                '--icore-fb-label-color'    => $label_color,
                '--icore-fb-label-left'     => $label_position_left,
                '--icore-fb-label-bottom'   => $label_position_bottom,
                '--icore-fb-bleed-start'    => $label_bleed_start,
                '--icore-fb-bleed-end'      => $label_bleed_end,
                '--icore-fb-bleed-height'   => $label_bleed_height,
            ]);

            $modalStyleProps = $this->styleProp([
                '--icore-fb-modal-pt' => $modalPadding->top,
                '--icore-fb-modal-pr' => $modalPadding->right,
                '--icore-fb-modal-pb' => $modalPadding->bottom,
                '--icore-fb-modal-pl' => $modalPadding->left,
            ]);

            ob_start();
            ?>
            <style type="text/css" id="<?php echo esc_attr($dynamicId); ?>-css"><?php echo $this->renderInlineStyling(esc_attr($dynamicId), $params); ?></style>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="icore-feature-banner-container<?php echo (!empty($preparedCss)) ? ' ' . esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' ' . esc_attr($cssClass) : ''; ?>">
                <div class="icore-feature-banner" style="<?php echo esc_attr($styleProps); ?>">
                    <div class="icore-feature-banner__media">
                        <?php echo $this->renderBannerImage($image); ?>
                    </div>
                    <div class="icore-feature-banner__overlay">
                        <?php if ( $showBleed ) : ?>
                            <div class="icore-feature-banner__bleed" aria-hidden="true"></div>
                        <?php endif; ?>
                        <?php if ( !empty($banner_label) ) : ?>
                            <span class="icore-feature-banner__label"><?php echo esc_html($banner_label); ?></span>
                        <?php endif; ?>
                        <?php if ( !empty($button_text) ) : ?>
                            <button
                                type="button"
                                class="icore-feature-banner__trigger<?php echo $showArrow ? ' icore-feature-banner__trigger--has-arrow' : ''; ?><?php echo !$hasModal ? ' icore-feature-banner__trigger--disabled' : ''; ?>"
                                <?php if ( $hasModal ) : ?>
                                    data-modal-wrap="<?php echo esc_attr($modalWrapId); ?>"
                                    onclick="$iCore.actions.openFeatureBannerModal(this, event);"
                                <?php else : ?>
                                    disabled
                                    title="<?php echo esc_attr__('Select a reusable block in Modal settings to enable this button.', 'eventsbyrsquare-core'); ?>"
                                <?php endif; ?>
                            >
                                <span class="icore-feature-banner__trigger-text"><?php echo esc_html($button_text); ?></span>
                                <?php if ( $showArrow ) : ?>
                                    <span class="icore-feature-banner__trigger-arrow" aria-hidden="true">&rarr;</span>
                                <?php endif; ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ( $hasModal ) : ?>
                    <?php echo $this->renderModalMarkup($modalWrapId, (int) $modal_block, $modalStyleProps); ?>
                <?php endif; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render the banner image element.
         *
         * @param string|int $imageId
         * @return string
         */
        private function renderBannerImage($imageId): string
        {
            if ( empty($imageId) ) {
                return '';
            }

            return wp_get_attachment_image($imageId, 'full', false, [
                'class' => 'icore-feature-banner__img attachment-full',
            ]);
        }

        /**
         * Render inline responsive height styles.
         *
         * @param string $elementId
         * @param array $params
         * @return string
         */
        private function renderInlineStyling(string $elementId, array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $styling = "
                body.icore-eventsbyrsquare-popup--is-active .pswp {
                    z-index: 999500;
                }

                @media screen and (max-width: 1024px) {
                    #{$elementId} .icore-feature-banner {
                        --icore-fb-height: {$banner_height_tab_l} !important;
                    }
                }
                @media screen and (max-width: 800px) {
                    #{$elementId} .icore-feature-banner {
                        --icore-fb-height: {$banner_height_tab_p} !important;
                    }
                }
                @media screen and (max-width: 767px) {
                    #{$elementId} .icore-feature-banner {
                        --icore-fb-height: {$banner_height_mobile_l} !important;
                    }
                }
                @media screen and (max-width: 599px) {
                    #{$elementId} .icore-feature-banner {
                        --icore-fb-height: {$banner_height_mobile_p} !important;
                    }
                }
            ";

            return ICoreSanitizer::sanitizeCSS($styling);
        }

        /**
         * Render the full-width modal shell markup.
         *
         * @param string $modalWrapId
         * @param int $blockId
         * @param string $modalStyleProps
         * @return string
         */
        private function renderModalMarkup(string $modalWrapId, int $blockId, string $modalStyleProps = ''): string
        {
            ob_start();
            ?>
            <div
                id="<?php echo esc_attr($modalWrapId); ?>"
                class="icore-eventsbyrsquare-popup-modal-wrap icore-feature-banner-modal-wrap"
                data-icore-popup-modal
                <?php if ( !empty($modalStyleProps) ) : ?>style="<?php echo esc_attr($modalStyleProps); ?>"<?php endif; ?>
            >
                <div class="icore-eventsbyrsquare-popup-modal__backdrop"></div>
                <div class="icore-eventsbyrsquare-popup-modal icore-feature-banner-modal">
                    <div class="icore-eventsbyrsquare-popup-modal__inner">
                        <div class="icore-eventsbyrsquare-popup-modal__close">
                            <button type="button" class="icore-eventsbyrsquare-popup-modal__close-btn" aria-label="<?php echo esc_attr__('Close modal', 'eventsbyrsquare-core'); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </button>
                        </div>
                        <div class="icore-eventsbyrsquare-popup-modal__content">
                            <?php echo $this->renderModalContent($blockId); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render reusable block content for the modal.
         *
         * @param int $blockId
         * @return string
         */
        private function renderModalContent(int $blockId): string
        {
            $blockData = get_post($blockId);

            if ( !$blockData || !($blockData instanceof WP_Post) ) {
                return sprintf(
                    '<div class="icore-eventsbyrsquare-popup-modal__content-empty">%s</div>',
                    esc_html__('Modal content not found.', 'eventsbyrsquare-core')
                );
            }

            $shortcodeStyling = get_post_meta($blockId, '_wpb_shortcodes_custom_css', true);
            $postStyling = get_post_meta($blockId, '_wpb_post_custom_css', true);
            $styling = wp_strip_all_tags("{$shortcodeStyling}{$postStyling}");

            ob_start();
            ?>
            <?php if ( !empty($styling) ) : ?>
                <div style="display: none;">
                    <style type="text/css" id="feature-banner-modal-content-css-<?php echo esc_attr($blockId); ?>"><?php echo $styling; ?></style>
                </div>
            <?php endif; ?>
            <?php echo do_shortcode($blockData->post_content); ?>
            <?php
            return ob_get_clean();
        }

        /**
         * Get reusable block options for the dropdown.
         *
         * @return array
         */
        private function getReuseableBlockOptions(): array
        {
            $options = [
                __('- Select -', 'eventsbyrsquare-core') => '',
            ];

            $customPosts = get_posts([
                'post_type'      => 'icore_reuseable',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'fields'         => 'ids',
            ]);

            if ( !empty($customPosts) ) {
                foreach ($customPosts as $postId) {
                    $options[get_the_title($postId)] = $postId;
                }
            }

            return $options;
        }
    }

    new ICoreFeatureBanner();
}
