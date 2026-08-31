<?php

if( ! class_exists('ICoreStepBox') ) {

    class ICoreStepBox extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'step_style' => 'style1',
                'section_id' => '',
                'extracss'   => '',
                'css'        => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_step_box',
                $this->vcAssetUrl('step-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_step_box';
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
                'name'          => __( 'Step Box', 'eventsbyrsquare-core' ),
                'description'   => 'Step box container shortcode',
                "as_parent"     => array(
                    'only' => 'icore_step_box_item'
                ),
                'params'        => $this->loadParam(function() {

                    $this->addDropdownParam( __('Step Style', 'eventsbyrsquare-core'), 'step_style', [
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
            $dynamicId = "icore-step-box-el-{$randId}";

            $preparedCss = [
                'icore-step-box--' . $step_style
            ];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $params['step_items'] = [];

            ShortcodeData()->setParam($dynamicId, $params);
            $content = str_replace('[icore_step_box_item', '[icore_step_box_item parent_id="' . esc_attr($dynamicId) . '"', $content);

            do_shortcode($content);

            $stepItems = ShortcodeData()->getParam($dynamicId)['step_items'];

            ob_start();
            ?>

            <div id="<?php echo $dynamicId; ?>" class="icore-step-box<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                <div class="icore-step-box__inner">
                    <?php if( is_array($stepItems) && count($stepItems) > 0 ) : ?>
                        <?php foreach( $stepItems as $stepItem ) : ?>
                            <div class="icore-step-box-content-item">
                                <div class="icore-step-box-content-media-group">
                                    <div class="icore-step-box-content-image-wrapper ">
                                        <div class="icore-step-box-content-image">
                                            <?php echo wp_get_attachment_image( $stepItem['bgimg'], 'full' ); ?>
                                        </div>
                                    </div>
                                    <div class="icore-step-box-content-icon-wrapper">
                                        <div class="icore-step-box-content-icon">
                                            <span><?php echo rawurldecode( base64_decode( $stepItem['svgIcon'] ) ); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="icore-step-box-content-detail-group">
                                    <div class="icore-step-box-content-title">
                                        <h5><?php echo esc_html($stepItem['title']); ?></h5>
                                    </div>
                                    <div class="icore-step-box-content-description"><p><?php echo esc_html($stepItem['desc']); ?></p>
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
    }

    new ICoreStepBox();
}
