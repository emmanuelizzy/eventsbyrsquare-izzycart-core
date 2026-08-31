<?php

if( ! class_exists('ICoreFlexBanner') ) {

    class ICoreFlexBanner extends ICoreWPBakeryShortCodesContainer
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
                $this->prefix . '_flex_banner',
                $this->vcAssetUrl('flex-banner.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_flex_banner';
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
                'name'          => __( 'Flex Banner', 'eventsbyrsquare-core' ),
                'description'   => 'Flex banner container shortcode',
                "as_parent"     => array(
                    'only' => 'icore_flex_banner_item',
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
            $dynamicId = "icore-flex-banner-el-{$randId}";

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
            $content = str_replace('[icore_flex_banner_item', '[icore_flex_banner_item parent_id="' . esc_attr($dynamicId) . '"', $content);

            do_shortcode($content);

            $flexBannerItems = ShortcodeData()->getParam($dynamicId)['items'];

            ob_start();
            ?>

            <div id="<?php echo $dynamicId; ?>" class="icore-flex-banner<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                <div class="icore-flex-banner__inner">
                    <?php if( is_array($flexBannerItems) && count($flexBannerItems) > 0 ) : ?>
                        <?php foreach( $flexBannerItems as $index => $item ) : ?>
                            <div class="icore-flex-banner-item<?php echo $index === 0 ? ' is--active' : ''; ?>" data-idx="<?php echo esc_attr($index) + 1; ?>">
                                <div class="icore-flex-banner-item__label">
                                    <div class="icore-flex-banner-item__title"><?php echo esc_attr( $item['heading'] ); ?></div>
                                    <div class="icore-flex-banner-item__info">
                                        <div class="icore-flex-banner-item__title"><?php echo esc_attr( $item['heading'] ); ?></div>
                                        <div class="icore-flex-banner-item__image">
                                            <?php echo wp_get_attachment_image($item['bgimage'], 'full', false, [
                                                'class' => 'icore-flex-banner-item__image-img lazy',
                                                'alt'   => esc_attr( $item['heading'] ),
                                            ]) ?>
                                        </div>
                                        <div class="icore-flex-banner-item__content"><?php echo $item['content']; ?></div>
                                        <div class="icore-flex-banner-item__button">
                                            <a href="#"><?php echo esc_html( $item['button_text'] ); ?></a>
                                        </div>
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
                    var flexBannerEl = $('#{$dynamicId}');
                    var flexBannerItems = flexBannerEl.find('.icore-flex-banner-item');
                    var actionButtons = flexBannerEl.find('.icore-flex-banner-item__button a');

                    flexBannerItems.on('click', function() {
                        if (!$(this).hasClass('is--active')) {
                            flexBannerItems.removeClass('is--active');
                            $(this).addClass('is--active');
                        }
                    });

                    actionButtons.on('click', function(e) {
                        e.preventDefault();
                        window.\$iCore.actions.scheduleAConsultation($(this), e);
                    });
                });
            ";

            return ICoreSanitizer::sanitizeJS($script);
        }
    }

    new ICoreFlexBanner();
}
