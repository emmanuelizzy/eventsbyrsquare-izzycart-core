<?php

if( ! class_exists('ICoreInfoBanner') ) {

    class ICoreInfoBanner extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'source'                => 'media_library',
                'image'                 => '',
                'external_image_link'   => '',
                'image_size'            => 'full',
                'image_alt'             => '',
                'bx_padding'            => '40px|40px|40px|40px',
                'border_radius'         => '20px|20px|20px|20px',

                'background_size'       => 'cover',
                'background_pos'        => 'center center',

                'title'                 => '',
                'min_height'            => '560px',

                'section_id'            => '',
                'extracss'              => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_icore_info_banner',
                $this->vcAssetUrl('icore-info-banner.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-info-banner';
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
                'name'                      => __( 'iCore Info Banner', 'eventsbyrsquare-core' ),
                'description'               => 'Add icore info banner element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addDropdownParam(__('Image source', 'eventsbyrsquare-core'), 'source', [
                        __('Media Library', 'eventsbyrsquare-core')   => 'media_library',
                        __('External Link', 'eventsbyrsquare-core')   => 'ext_link',
                        __('Featured Image', 'eventsbyrsquare-core')  => 'featured_image',
                    ], 'media_library');

                    $this->addImageParam(__('Select Image', 'eventsbyrsquare-core'), 'image', '', [
                        'holder'        => 'img',
                        'class'         => 'icore_attach_image',
                        'description'   => __('Select image from media library.', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element' => 'source',
                            'value'   => ['media_library'],
                        ]
                    ]);

                    $this->addTextParam(__('External link', 'eventsbyrsquare-core'), 'external_image_link', '', [
                        'description' => __('Select external link.', 'eventsbyrsquare-core'),
                        'dependency' => [
                            'element' => 'source',
                            'value'   => ['ext_link'],
                        ]
                    ]);

                    $this->addTextParam(__('Image size', 'eventsbyrsquare-core'), 'image_size', 'full', [
                        'description' => __('Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Example: 200x100 (Width x Height)).', 'eventsbyrsquare-core')
                    ]);

                    $this->addTextParam(__('Title', 'eventsbyrsquare-core'), 'title', '', [
                        'admin_label' =>  true
                    ]);

                    $this->addWysiwygParam(__('Content', 'eventsbyrsquare-core'), '', []);

                    $this->addSpacingParam(__('Padding', 'eventsbyrsquare-core'), 'bx_padding', '40px|40px|40px|40px');

                    $this->addSpacingParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', '20px|20px|20px|20px');

                    // Image Sizing Group Settings
                    $this->addTextParam(__('Min Height', 'eventsbyrsquare-core'), 'min_height', '560px', [
                        'group' => __('Image Sizing', 'eventsbyrsquare-core')
                    ]);

                    $this->addDropdownParam(__('Background Size', 'eventsbyrsquare-core'), 'background_size', [
                        __('Cover', 'eventsbyrsquare-core')    => 'cover',
                        __('Contain', 'eventsbyrsquare-core')  => 'contain',
                        __('Normal', 'eventsbyrsquare-core')   => 'normal',
                    ], 'cover', [
                        'group' => __('Image Sizing', 'eventsbyrsquare-core')
                    ]);


                    $this->addTextParam(__('Background Position', 'eventsbyrsquare-core'), 'background_pos', 'center center', [
                        'group' => __('Image Sizing', 'eventsbyrsquare-core')
                    ]);

                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();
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

            $dynamicId = "icore-info-banner-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $border = $this->helper->resolveSpacing($border_radius);
            $bxPadding = $this->helper->resolveSpacing($bx_padding);

            $styleProps = $this->styleProp([]);

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="icore-info-banner-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <div class="icore-info-banner__inner">
                    <div class="icore-info-banner__content-box">
                        <div class="icore-info-banner__content-top">
                            <h3 class="icore-info-banner__content-heading"><?php echo $title; ?></h3>
                        </div>
                        <div class="icore-info-banner__content-bottom">
                            <div class="icore-info-banner__content-subheading">
                                <?php echo wpautop($content); ?>
                            </div>
                            <div class="icore-info-banner__content-action"><?php echo do_shortcode('[icore-fancy-button title="Book a Consultation" link="url:https%3A%2F%2Flogin.meevo.com%2FHausofHair%2Fob%3FlocationId%3D101918|rel:nofollow" border_radius="20" border_width="2" text_size="16" text_line_height="20" font_weight="500" scheme_color="#FFFFFF" background_color="#FFFFFF00" background_hover_color="#FFFFFF00" text_hover_color="#906270" icon_color="#906270" icon_hover_color="#906270" border_color="#FFFFFF" border_hover_color="#FFFFFF" icon_gap="8"]'); ?></div>
                        </div>
                    </div>
                </div>
                <span iCoreHidden>
                    <style type="text/css" id="<?php echo esc_attr($dynamicId); ?>-css"><?php echo $this->renderInlineStyling(esc_attr($dynamicId), $params); ?></style>
                </span>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Handle inline styling for the shortcode.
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

            $bxPadding = $this->helper->resolveSpacing($bx_padding);
            $border = $this->helper->resolveSpacing($border_radius);

            $styling = "
                #{$elementId} .icore-info-banner__inner {
                    background: #000000 url('{$this->resolveImageUrl($params)}');
                    background-position: {$background_pos};
                    background-repeat: no-repeat;
                    background-size: {$background_size};
                    height: calc({$min_height} - {$bxPadding->top}*2);
                    min-height: {$min_height};
                    padding: {$bxPadding->top} {$bxPadding->right} {$bxPadding->bottom} {$bxPadding->left};
                    border-radius: {$border->top} {$border->right} {$border->bottom} {$border->left};
                }
            ";

            return ICoreSanitizer::sanitizeCSS($styling);
        }

        private function resolveImageUrl(array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            switch ($source) {
                case 'ext_link':
                    return $external_image_link;
                case 'featured_image':
                    $postId = intval(vc_post_param( 'post_id' ));
                    return get_the_post_thumbnail_url($postId, 'full');
                default:
                    return wp_get_attachment_image_url($image, 'full');
            }
        }
    }

    new ICoreInfoBanner();
}
