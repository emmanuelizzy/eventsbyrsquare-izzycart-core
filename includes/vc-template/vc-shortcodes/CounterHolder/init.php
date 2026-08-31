<?php

if( ! class_exists('ICoreCounterHolder') ) {

    class ICoreCounterHolder extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'counter_style' => 'style1',
                'section_id'    => '',
                'extracss'      => '',
                'css'           => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_counter_holder',
                $this->vcAssetUrl('counter-holder.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_counter_holder';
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
                'name'          => __( 'Counter Holder', 'eventsbyrsquare-core' ),
                'description'   => 'Counter holder container shortcode',
                "as_parent"     => array(
                    'only' => 'icore_counter_holder_item'
                ),
                'params'        => $this->loadParam(function() {

                    $this->addDropdownParam( __('Counter Style', 'eventsbyrsquare-core'), 'counter_style', [
                        __('Style 1', 'eventsbyrsquare-core') => 'style1',
                    ], 'style1' );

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

            $randId = $this->helper->uniqueId();
            $dynamicId = "icore-counter-holder-el-{$randId}";

            $preparedCss = [
                'icore-counter-holder--' . $counter_style
            ];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $params['counter_items'] = [];

            ShortcodeData()->setParam($dynamicId, $params);
            $content = str_replace('[icore_counter_holder_item', '[icore_counter_holder_item parent_id="' . esc_attr($dynamicId) . '"', $content);

            do_shortcode($content);

            $counterItems = ShortcodeData()->getParam($dynamicId)['counter_items'];

            ob_start();
            ?>

            <div id="<?php echo $dynamicId; ?>" class="icore-counter-holder<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                <div class="icore-counter-holder__inner">
                    <?php if( is_array($counterItems) && count($counterItems) > 0 ) : ?>
                        <?php foreach( $counterItems as $counterItem ) : ?>
                            <div class="icore-counter-column">
                                <div class="icore-counter-item">
                                    <div class="icore-counter-item__media-group">
                                        <div class="icore-counter-item__counter">
                                            <span class="icore-counter-item__counter-text">
                                                <?php echo $counterItem['counter_text']; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="icore-counter-item__detail-group">
                                        <div class="icore-counter-item__counter-label">
                                            <?php echo $counterItem['counter_label']; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render inline styles
         *
         * @param string $dynamicId
         * @param array $params
         * @return string
         */
        private function renderStyling(string $dynamicId, array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $css = "
                #{$dynamicId} {
                    background-color: {$backgrnd_color};
                }
            ";

            if ( !empty($backgrnd_img) ) {
                $imageUrl = wp_get_attachment_image_src($backgrnd_img, 'full')[0];
                $css .= "
                    #{$dynamicId} {
                        background-image: url('{$imageUrl}');
                        background-size: {$backgrnd_size};
                        background-repeat: {$backgrnd_repeat};
                        background-position: {$backgrnd_position};
                    }
                ";
            }

            if ( $this->helper->toBoolean($enable_union) ) {
                $unionImageUrl = $this->vcAssetUrl('union.png');
                $css .= "
                    #{$dynamicId}:before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background-color: {$union_bg_color};
                        background-image: url('{$unionImageUrl}');
                        background-size: {$union_bg_size};
                        background-repeat: {$union_bg_repeat};
                        background-position: {$union_bg_position};
                        opacity: {$union_opacity};
                    }
                ";
            }

            return ICoreSanitizer::sanitizeCSS($css);
        }
    }

    new ICoreCounterHolder();
}
