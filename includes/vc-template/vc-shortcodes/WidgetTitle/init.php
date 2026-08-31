<?php

if( ! class_exists('ICoreWidgetTitle') ) {

    class ICoreWidgetTitle extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'title'                     => '',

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
            //
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-widget-title';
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
                'name'                      => __( 'Widget Title', 'eventsbyrsquare-core' ),
                'description'               => 'Add widget title to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Text', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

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

            $dynamicId = "icore-widget-title-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-widget-title widget-title<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>"><?php echo $title; ?></div>
            <?php
            return ob_get_clean();
        }
    }

    new ICoreWidgetTitle();
}
