<?php

if( ! class_exists('ICoreHoverInfoBox') ) {

    class ICoreHoverInfoBox extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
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
                $this->prefix . '_hover_info_box',
                $this->vcAssetUrl('hover-info-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_hover_info_box';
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
                'name'          => __( 'Hover Info Box', 'eventsbyrsquare-core' ),
                'description'   => 'Hover info box container shortcode',
                "as_parent"     => array(
                    'only' => 'icore_hover_info_box_item',
                ),
                'params'        => $this->loadParam(function() {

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
            $dynamicId = "icore-hover-info-box-el-{$randId}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $params['items'] = [];

            ShortcodeData()->setParam($dynamicId, $params);
            $content = str_replace('[icore_hover_info_box_item', '[icore_hover_info_box_item parent_id="' . esc_attr($dynamicId) . '"', $content);

            do_shortcode($content);

            $hoverInfoBoxItems = ShortcodeData()->getParam($dynamicId)['items'];

            ob_start();
            ?>

            <div id="<?php echo $dynamicId; ?>" class="icore-hover-info-box<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                <div class="icore-hover-info-box__inner">
                    <?php if( is_array($hoverInfoBoxItems) && count($hoverInfoBoxItems) > 0) : ?>
                        <?php foreach( $hoverInfoBoxItems as $key => $item ) : ?>
                            <div class="icore-hover-info-box__column<?php echo $key === 0 ? ' is--active' : ''; ?>">
                                <div class="icore-hover-info-box-item">
                                    <div class="icore-hover-info-box-item__media-group">
                                        <div class="icore-hover-info-box-image-wrapper">
                                            <div class="icore-hover-info-box-image">
                                                <?php echo wp_get_attachment_image($item['bgimage'], 'full', false, [
                                                    'class' => 'icore-hover-info-box-item__bg-image',
                                                    'alt'   => esc_attr( $item['eheading'] ),
                                                ]) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icore-hover-info-box-item__detail-group">
                                        <div class="icore-hover-info-box-item__icon-wrapper">
                                            <div class="icore-hover-info-box-item__icon">
                                                <div class="icore-hover-info-box-item__icon-box">
                                                    <span class="<?php echo $item['eicon'] ?>"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="icore-hover-info-box-item__title">
                                            <h5><?php echo $item['eheading']; ?></h5>
                                        </div>
                                        <div class="icore-hover-info-box-item__description"><?php echo $item['content']; ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <script type="text/javascript" id="<?php echo esc_attr($dynamicId); ?>-js"><?php echo $this->renderScript(esc_attr($dynamicId), $params); ?></script>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render Script
         *
         * @param string $dynamicId
         * @param array $params
         * @return string
         */
        private function renderScript(string $dynamicId, array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $script = "
                jQuery(document).ready(function($) {
                    var hoverInfoBoxEl = $('#{$dynamicId}');
                    var columns = hoverInfoBoxEl.find('.icore-hover-info-box__column');

                    columns.on('mouseenter', function() {
                        columns.removeClass('is--active');
                        $(this).addClass('is--active');
                    });
                });
            ";

            return ICoreSanitizer::sanitizeJS($script);
        }
    }

    new ICoreHoverInfoBox();
}
