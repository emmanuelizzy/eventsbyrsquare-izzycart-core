<?php

if( ! class_exists('PaddingContainer') ) {

    class PaddingContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'd_padding'     => '20px|20px|20px|20px',
                'padding_tab_v' => '20px|20px|20px|20px',
                'padding_tab_h' => '20px|20px|20px|20px',
                'padding_mob_v' => '20px|20px|20px|20px',
                'padding_mob_h' => '20px|20px|20px|20px',
                'section_id'    => '',
                'extracss'      => '',
                'css'           => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_padding_container';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            if ( !defined( 'WPB_VC_VERSION' ) ) {
                return;
            }

            $this->vcMapper( array(
                'name'          => __( 'Padding Container', 'eventsbyrsquare-core' ),
                'description'   => 'Add padding container to page',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName}"
                ),
                'params'                    => $this->loadParam(function() {
                    $this->addSpacingParam(
                        __("Padding <i class='dashicons dashicons-desktop'></i>", 'eventsbyrsquare-core'),
                        'd_padding',
                        '20px|20px|20px|20px',
                        [
                            'description' => __('Enter empty space height (Note: CSS measurement units allowed).', 'eventsbyrsquare-core'),
                            'admin_label' => true
                        ]
                    );

                    $this->addSpacingParam(
                        __("Padding <i class='dashicons dashicons-tablet'></i>", 'eventsbyrsquare-core'),
                        'padding_tab_v',
                        '20px|20px|20px|20px',
                        [
                            'description' => __('Tablet height for vertical orientation. Enter empty space height (Note: CSS measurement units allowed).', 'eventsbyrsquare-core'),
                        ]
                    );
                    $this->addSpacingParam(
                        __("Padding <i class='dashicons dashicons-tablet' style='transform: rotate(90deg);'></i>", 'eventsbyrsquare-core'),
                        'padding_tab_h',
                        '20px|20px|20px|20px',
                        [
                            'description' => __('Tablet height for horizontal orientation. Enter empty space height (Note: CSS measurement units allowed).', 'eventsbyrsquare-core'),
                        ]
                    );

                    $this->addSpacingParam(
                        __("Padding <i class='dashicons dashicons-smartphone'></i>", 'eventsbyrsquare-core'),
                        'padding_mob_v',
                        '20px|20px|20px|20px',
                        [
                            'description' => __('Mobile height for vertical orientation. Enter empty space height (Note: CSS measurement units allowed).', 'eventsbyrsquare-core'),
                        ]
                    );
                    $this->addSpacingParam(
                        __("Padding <i class='dashicons dashicons-smartphone' style='transform: rotate(90deg);'></i>", 'eventsbyrsquare-core'),
                        'padding_mob_h',
                        '20px|20px|20px|20px',
                        [
                            'description' => __('Mobile height for horizontal orientation. Enter empty space height (Note: CSS measurement units allowed).', 'eventsbyrsquare-core'),
                        ]
                    );

                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();


                    // Design Options Group Settings
                    $this->addDesignOptionParam();
                }),
                "js_view" => 'VcColumnView'
            ) );
        }

        /**
         * {@inheritDoc}
         */
        public function html($params, $atts, $content = null)
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $dynamicId = "icore-padding-container-{$this->helper->uniqueId()}";

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $css_class = $this->getShortcodeCssClass($css, $atts);

            ob_start();
            ?>
            <style type="text/css" id="<?php echo esc_attr($dynamicId); ?>-css"><?php echo $this->renderInlineStyling(esc_attr($dynamicId), $params); ?></style>
            <div id="<?php echo $dynamicId; ?>" class="icore-padding-container<?php echo (!empty($extracss)) ? ' '.$extracss : ''; ?><?php echo (!empty($css_class)) ? ' '.esc_attr( $css_class ) : ''; ?>">
                <?php echo do_shortcode($content); ?>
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

            $paddingMain = $this->helper->resolveSpacing($d_padding);

            $styling = "
                #{$elementId}.icore-padding-container {
                    position: relative;
                    padding: {$paddingMain->top} {$paddingMain->right} {$paddingMain->bottom} {$paddingMain->left};
                }
            ";

            if ( !empty($padding_mob_v) ) {
                $paddingMobV = $this->helper->resolveSpacing($padding_mob_v);
                $styling .= "
                    @media screen and (max-width: 767px) and (orientation: portrait) {
                        #{$elementId}.icore-padding-container {
                            padding: {$paddingMobV->top} {$paddingMobV->right} {$paddingMobV->bottom} {$paddingMobV->left};
                        }
                    }
                ";
            }

            if ( !empty($padding_mob_h) ) {
                $paddingMobH = $this->helper->resolveSpacing($padding_mob_h);
                $styling .= "
                    @media screen and (max-width: 767px) and (orientation: landscape) {
                        #{$elementId}.icore-padding-container {
                            padding: {$paddingMobH->top} {$paddingMobH->right} {$paddingMobH->bottom} {$paddingMobH->left};
                        }
                    }
                ";
            }

            if ( !empty($padding_tab_v) ) {
                $paddingTabV = $this->helper->resolveSpacing($padding_tab_v);
                $styling .= "
                    @media screen and (min-width: 768px) and (max-width: 1024px) and (orientation: portrait) {
                        #{$elementId}.icore-padding-container {
                            padding: {$paddingTabV->top} {$paddingTabV->right} {$paddingTabV->bottom} {$paddingTabV->left};
                        }
                    }
                ";
            }

            if ( !empty($padding_tab_h) ) {
                $paddingTabH = $this->helper->resolveSpacing($padding_tab_h);
                $styling .= "
                    @media screen and (min-width: 768px) and (max-width: 1024px) and (orientation: landscape) {
                        #{$elementId}.icore-padding-container {
                            padding: {$paddingTabH->top} {$paddingTabH->right} {$paddingTabH->bottom} {$paddingTabH->left};
                        }
                    }
                ";
            }

            return ICoreSanitizer::sanitizeCSS($styling);
        }
    }

    new PaddingContainer();
}
