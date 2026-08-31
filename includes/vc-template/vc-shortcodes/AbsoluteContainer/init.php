<?php

if( ! class_exists('AbsoluteContainer') ) {

    class AbsoluteContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'zindex'            => 0,
                'opacity'           => 1,
                'blur_intensity'    => 0,
                'position'          => '0px|0px|auto|auto',
                'section_id'        => '',
                'extracss'          => '',
                'css'               => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_absolute_container';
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
                'name'          => __( 'Absolute Container', 'eventsbyrsquare-core' ),
                'description'   => 'Add absolute container to page',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName}"
                ), // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addNumberParam(__('ZIndex', 'eventsbyrsquare-core'), 'zindex', 0, 0, 99999, '', [
                        'group' => __('General', 'eventsbyrsquare-core'),
                        'description' => __('Adjust container z-index', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Opacity', 'eventsbyrsquare-core'), 'opacity', 1, 0, 1, '', [
                        'group'         => __('General', 'eventsbyrsquare-core'),
                        'description'   => __('Adjust container opacity level', 'eventsbyrsquare-core'),
                        'step'          => 0.1
                    ]);

                    $this->addNumberParam(__('Blur effect', 'eventsbyrsquare-core'), 'blur_intensity', 0, 0, 100, 'px', [
                        'group'         => __('General', 'eventsbyrsquare-core'),
                        'description'   => __('Blur out the content', 'eventsbyrsquare-core'),
                        'step'          => 1
                    ]);

                    $this->addSpacingParam(__('Position', 'eventsbyrsquare-core'), 'position', '0px|0px|auto|auto');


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

            $dynamicId = "icore-absolute-container-{$this->helper->uniqueId()}";

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $css_class = $this->getShortcodeCssClass($css, $atts);

            ob_start();
            ?>
            <style type="text/css" id="<?php echo esc_attr($dynamicId); ?>-css"><?php echo $this->renderInlineStyling(esc_attr($dynamicId), $params); ?></style>
            <div id="<?php echo $dynamicId; ?>" class="icore-absolute-container<?php echo (!empty($extracss)) ? ' '.$extracss : ''; ?><?php echo (!empty($css_class)) ? ' '.esc_attr( $css_class ) : ''; ?>">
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

            $sizing = $this->helper->resolveSpacing($position);

            $styling = "
                .icore-absolute-container {
                    position: absolute;
                    opacity: {$opacity};
                }
                .icore-absolute-container,
                .icore-absolute-container * {
                    pointer-events: none;
                }

                #{$elementId} {
                    top: {$sizing->top};
                    right: {$sizing->right};
                    bottom: {$sizing->bottom};
                    left: {$sizing->left};
                    -webkit-filter: blur({$blur_intensity}px);
                            filter: blur({$blur_intensity}px);
                }
            ";

            return ICoreSanitizer::sanitizeCSS($styling);
        }
    }

    new AbsoluteContainer();
}
