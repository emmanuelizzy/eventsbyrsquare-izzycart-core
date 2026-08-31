<?php

if( ! class_exists('SVGIcons') ) {

    class SVGIcons extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'title'      => '',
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
            //
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-svg-icon';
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
                'name'        => __( 'SVG Icon', 'izzycart-core' ),
                'description' => 'Add Raw SVG icon to page',
                'params'      => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Text', 'izzycart-core'), 'title', '', ['admin_label' => true]);

                    $this->addTextareaAceParam(
                        __('SVG Code', 'izzycart-core'),
                        base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M10 3H14C18.4183 3 22 6.58172 22 11C22 15.4183 18.4183 19 14 19V22.5C9 20.5 2 17.5 2 11C2 6.58172 5.58172 3 10 3ZM12 17H14C17.3137 17 20 14.3137 20 11C20 7.68629 17.3137 5 14 5H10C6.68629 5 4 7.68629 4 11C4 14.61 6.46208 16.9656 12 19.4798V17Z"></path></svg>'),
                        [
                            'admin_label' => false,
                            'holder'      => ''
                        ]
                    );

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

            $dynamicId = "icore-svg-icon-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $decodedContent = rawurldecode( base64_decode( $content ) );

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-svg-icon<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>"><?php echo $decodedContent; ?></div>
            <?php
            return ob_get_clean();
        }
    }

    new SVGIcons();
}
