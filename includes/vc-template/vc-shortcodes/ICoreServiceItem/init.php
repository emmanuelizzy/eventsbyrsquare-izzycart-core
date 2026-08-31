<?php

if( ! class_exists('ICoreServiceItem') ) {

    class ICoreServiceItem extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'title'       => '',
                'description' => '',
                'image_bg'    => '',
                'is_active'   => '',
                'section_id'  => '',
                'extracss'    => '',
                'css'         => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_icore_service_item',
                $this->vcAssetUrl('icore-service-item.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-service-item';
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
                'name'                      => __( 'iCore Service Item', 'eventsbyrsquare-core' ),
                'description'               => 'Add service item element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Text', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addTextareaParam(__('Description', 'eventsbyrsquare-core'), 'description', '', [
                        'admin_label' => false,
                        'holder'      => 'div',
                    ]);

                    $this->addImageParam(__( 'Background Image', 'eventsbyrsquare-core' ), 'image_bg', '', [
                        'description' => __( 'Select background image for this service item.', 'eventsbyrsquare-core' ),
                        'holder'      => 'img',
                        'class'       => 'icore_attach_image',
                    ]);

                    $this->addCheckboxParam(__('Is Active', 'eventsbyrsquare-core'), 'is_active', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes'
                    ], '', [
                        'description' => __('Check to make this service item active.', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);


                    $this->addTextareaAceParam(__('SVG Icon', 'izzycart-core'), '', [
                        'description' => __('Add raw SVG code for the icon.', 'izzycart-core'),
                        'admin_label' => false,
                        'group'       => __('SVG Icon', 'izzycart-core'),
                        'holder'      => ''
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

            $dynamicId = "icore-service-item-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);
            $styleProps = $this->styleProp([
                '--icore-s-item-desc-height'                => '124.6666px',
                '--icore-s-item-border-radius'              => '20px',
                '--icore-s-item-transition'                 => 'all 0.35s ease-in-out 0s',
                '--icore-s-item-background-color'           => '#FFFFFF',
                '--icore-s-item-heading-color'              => '#000000',
                '--icore-s-item-icon-size'                  => '50px',
                '--icore-s-item-icon-color'                 => '#000000',
                '--icore-s-item-icon-hover-color'           => '#C9A74D',
                '--icore-s-item-icon-hover-drop-shdw-color' => 'rgba(201,167,77,0.2)',
                '--icore-s-item-description-color'          => 'rgba(0,0,0,1)',
                '--icore-s-item-description-border-color'   => 'rgba(208,208,208, 0.4)',
            ]);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-service-item-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                <div
                    class="icore-service-item<?php echo $this->helper->toBoolean($is_active) ? ' is-active' : ''; ?>"
                    style="<?php echo $styleProps; ?>"
                >
                    <div class="icore-service-item-media-group">
                        <div class="icore-service-item-image">
                            <?php echo wp_get_attachment_image( $image_bg, 'full' ); ?>
                        </div>
                    </div>
                    <div class="icore-service-item-detail-group">
                        <div class="icore-service-item-content-group">
                            <div class="icore-service-item-title">
                                <h5><?php echo esc_html($title); ?></h5>
                            </div>
                            <div class="icore-service-item-type-icon svg-icon">
                                <?php echo rawurldecode( base64_decode( $content ) ); ?>
                            </div>
                        </div>
                        <div class="icore-service-item-description"><?php echo esc_html($description); ?></div>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new ICoreServiceItem();
}
