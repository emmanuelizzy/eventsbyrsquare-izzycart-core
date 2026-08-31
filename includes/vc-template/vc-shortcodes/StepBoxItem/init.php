<?php

if( ! class_exists('ICoreStepBoxItem') ) {

    class ICoreStepBoxItem extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'parent_id' => '',
                'title'     => '',
                'desc'      => '',
                'bgimg'     => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_step_box_item';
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
                'name'        => __( 'Step Box Item', 'eventsbyrsquare-core' ),
                'description' => 'Step box item shortcode',
                "as_child"    => array(
                    'only'  => 'icore_step_box'
                ),
                'params'        => $this->loadParam(function() {

                    $this->addTextParam( __('Heading', 'eventsbyrsquare-core'), 'title', '', [
                        'description' => __('Enter the title for the info box item.', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addTextareaParam( __('Short Description', 'eventsbyrsquare-core'), 'desc', '', [
                        'description' => __('Enter a short description for this item', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);

                    $this->addTextareaAceParam(__('SVG Icon', 'izzycart-core'), '', [
                        'description' => __('Add raw SVG code for the icon.', 'izzycart-core'),
                        'admin_label' => false,
                        'group'       => __('SVG Icon', 'izzycart-core'),
                        'holder'      => ''
                    ]);

                    $this->addImageParam( __('Background Image', 'eventsbyrsquare-core'), 'bgimg', '', [
                        'description' => __('Select background image for this step item.', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);

                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();

                    // Design Options Group Settings
                    $this->addDesignOptionParam();
                }),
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

            $childParam = array_merge($params, [
                'svgIcon' => $content,
            ]);
            ShortcodeData()->pushToParam($parent_id, 'step_items', $childParam);
        }
    }

    new ICoreStepBoxItem();
}
