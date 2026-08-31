<?php

if( ! class_exists('ICoreSimpleImage') ) {

    class ICoreSimpleImage extends ICoreWPBakeryShortcode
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
                'alignment'             => 'center',
                'border_radius'         => '20px|20px|20px|20px',

                'card_height_desktop'   => '620px',
                'card_height_tab_l'     => '620px',
                'card_height_tab_p'     => '500px',
                'card_height_mobile_l'  => '380px',
                'card_height_mobile_p'  => '380px',

                'background_size'       => 'cover',
                'background_pos'        => 'center center',
                'image_max_width'       => '100%',

                'section_id'            => '',
                'extracss'              => '',

                'css'                   => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_icore_simple_image',
                $this->vcAssetUrl('icore-simple-image.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-simple-image';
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
                'name'                      => __( 'Simple Image', 'eventsbyrsquare-core' ),
                'description'               => 'Add icore simple image element to page',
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

                    $this->addTextParam(__('Image Alt', 'eventsbyrsquare-core'), 'image_alt', '');

                    $this->addAlignmentParam(__('Image alignment', 'eventsbyrsquare-core'), 'alignment', 'center', [
                        'description' => __('Select image alignment.', 'eventsbyrsquare-core')
                    ]);

                    $this->addSpacingParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', '20px|20px|20px|20px');


                    // Card Height Group Settings
                    $this->addTextParam(__('Card Spacer (Desktop)', 'eventsbyrsquare-core'), 'card_height_desktop', '620px', [
                        'group' => __('Card Spacer', 'eventsbyrsquare-core')
                    ]);

                    $this->addTextParam(__('Card Spacer (Tablet Landscape)', 'eventsbyrsquare-core'), 'card_height_tab_l', '620px', [
                        'group' => __('Card Spacer', 'eventsbyrsquare-core')
                    ]);

                    $this->addTextParam(__('Card Spacer (Table Portrait)', 'eventsbyrsquare-core'), 'card_height_tab_p', '500px', [
                        'group' => __('Card Spacer', 'eventsbyrsquare-core')
                    ]);

                    $this->addTextParam(__('Card Spacer (Mobile Landscape)', 'eventsbyrsquare-core'), 'card_height_mobile_l', '380px', [
                        'group' => __('Card Spacer', 'eventsbyrsquare-core')
                    ]);

                    $this->addTextParam(__('Card Spacer (Mobile Portrait)', 'eventsbyrsquare-core'), 'card_height_mobile_p', '380px', [
                        'group' => __('Card Spacer', 'eventsbyrsquare-core')
                    ]);


                    // Image Sizing Group Settings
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

                    $this->addTextParam(__('Image Max Width', 'eventsbyrsquare-core'), 'image_max_width', '100%', [
                        'group' => __('Image Sizing', 'eventsbyrsquare-core')
                    ]);

                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();


                    // Design Options Group Settings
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

            $dynamicId = "icore-simple-image-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss[] = 'icore-simple-image-align--' . $alignment;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);
            $border = $this->helper->resolveSpacing($border_radius);

            $styleProps = $this->styleProp([
                '--icore-si-border-rtl'      => $border->top,
                '--icore-si-border-rtr'      => $border->right,
                '--icore-si-border-rbr'      => $border->bottom,
                '--icore-si-border-rbl'      => $border->left,
                '--icore-si-card-spacer'     => $card_height_desktop,
                '--icore-si-image-bg-size'   => $background_size,
                '--icore-si-image-bg-pos'    => $background_pos,
                '--icore-si-image-max-width' => $image_max_width,
            ]);

            ob_start();
            ?>
            <style type="text/css" id="<?php echo esc_attr($dynamicId); ?>-css"><?php echo $this->renderInlineStyling(esc_attr($dynamicId), $params); ?></style>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="icore-simple-image-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <div class="icore-simple-image__inner">
                    <div class="icore-simple-image__imagewrap">
                        <?php echo $this->renderImageElement($params) ?>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Handle Rendering Image Element
         *
         * @param array $params
         * @return string
         */
        private function renderImageElement(array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $altText = !empty($image_alt) ? $image_alt : '';
            $altText = str_replace(
                [':pageTitle:', ':page-title:', ':pagetitle:'],
                [get_the_title(), get_the_title(), get_the_title()],
                $altText
            );

            switch ($source) {
                case 'ext_link':

                case 'featured_image':
                    $postId = intval(vc_post_param( 'post_id' ));

                    return get_the_post_thumbnail($postId, $image_size, [
                        'class' => 'icore-simple-image__img attachment-'.$image_size,
                        'alt'   => $altText
                    ]);
                default:
                    return wp_get_attachment_image($image, $image_size, false, [
                        'class' => 'icore-simple-image__img attachment-'.$image_size,
                        'alt'   => $altText
                    ]);
            }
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

            $styling = "
                @media screen and (max-width: 1024px) {
                    #$elementId {
                        --icore-si-card-spacer: $card_height_tab_l !important;
                    }
                }
                @media screen and (max-width: 800px) {
                    #$elementId {
                        --icore-si-card-spacer: $card_height_tab_p !important;
                    }
                }
                @media screen and (max-width: 767px) {
                    #$elementId {
                        --icore-si-card-spacer: $card_height_mobile_l !important;
                    }
                }
                @media screen and (max-width: 599px) {
                    #$elementId {
                        --icore-si-card-spacer: $card_height_mobile_p !important;
                    }
                }
            ";

            return ICoreSanitizer::sanitizeCSS($styling);
        }
    }

    new ICoreSimpleImage();
}
