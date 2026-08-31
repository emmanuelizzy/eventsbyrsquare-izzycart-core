<?php

if( ! class_exists('ICoreFlexBannerItem') ) {

    class ICoreFlexBannerItem extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'parent_id'   => '',
                'heading'     => '',
                'bgimage'     => '',
                'button_text' => __('Schedule a Consultation', 'eventsbyrsquare-core'),
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_flex_banner_item';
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
                'name'        => __( 'Flex Banner Item', 'eventsbyrsquare-core' ),
                'description' => 'Flex banner item shortcode',
                "as_child"    => array(
                    'only'  => 'icore_flex_banner'
                ),
                'params'        => $this->loadParam(function() {

                    $this->addImageParam( __('Background Image', 'eventsbyrsquare-core'), 'bgimage', '', [
                        'description' => __('Select background image for this flex banner item.', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);

                    $this->addTextParam( __('Heading', 'eventsbyrsquare-core'), 'heading', '', [
                        'description' => __('Enter the title for the flex banner item.', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addWysiwygParam( __('Content', 'eventsbyrsquare-core'), '', [
                        'description' => __('Enter a short description for this item', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);

                    $this->addTextParam( __('Button Text', 'eventsbyrsquare-core'), 'button_text', __('Schedule a Consultation', 'eventsbyrsquare-core'), [
                        'description' => __('Enter the button text for this flex banner item.', 'eventsbyrsquare-core'),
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

    new ICoreFlexBannerItem();
}
