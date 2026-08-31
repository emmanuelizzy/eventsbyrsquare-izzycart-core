<?php

if( ! class_exists('ICoreHoverInfoBoxItem') ) {

    class ICoreHoverInfoBoxItem extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'parent_id' => '',
                'eicon'     => 'remixicons-cloud-windy-line',
                'eheading'  => '',
                'bgimage'   => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_hover_info_box_item';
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
                'name'        => __( 'Hover Box Item', 'eventsbyrsquare-core' ),
                'description' => 'Hover box item shortcode',
                "as_child"    => array(
                    'only'  => 'icore_hover_info_box'
                ),
                'params'        => $this->loadParam(function() {

                    $this->addIconManagerParam(__('Icon', 'eventsbyrsquare-core'), 'eicon', '', [
                        'description' => __('Select icon for the info box item.', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);

                    $this->addTextParam( __('Heading', 'eventsbyrsquare-core'), 'eheading', '', [
                        'description' => __('Enter the title for the info box item.', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addWysiwygParam( __('Content', 'eventsbyrsquare-core'), '', [
                        'description' => __('Enter a short description for this item', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);

                    $this->addImageParam( __('Background Image', 'eventsbyrsquare-core'), 'bgimage', '', [
                        'description' => __('Select background image for this info box item.', 'eventsbyrsquare-core'),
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
                'content' => $content,
            ]);
            ShortcodeData()->pushToParam($parent_id, 'items', $childParam);
        }
    }

    new ICoreHoverInfoBoxItem();
}
