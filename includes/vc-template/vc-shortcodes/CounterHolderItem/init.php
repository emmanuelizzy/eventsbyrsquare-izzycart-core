<?php

if( ! class_exists('ICoreCounterHolderItem') ) {

    class ICoreCounterHolderItem extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'parent_id'     => '',
                'counter_text'  => '96%',
                'counter_label' => 'Customer Retention Rate',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_counter_holder_item';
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
                'name'        => __( 'Counter Item', 'eventsbyrsquare-core' ),
                'description' => 'Counter holder item shortcode',
                "as_child"    => array(
                    'only'  => 'icore_counter_holder'
                ),
                'params'        => $this->loadParam(function() {

                    $this->addTextParam( __('Counter Text', 'eventsbyrsquare-core'), 'counter_text', '96%', [
                        'description' => __('Enter the counter text that you want to display. You can use numbers and percentage signs.', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addTextParam( __('Counter Label', 'eventsbyrsquare-core'), 'counter_label', 'Customer Retention Rate', [
                        'description' => __('Enter the label for the counter item.', 'eventsbyrsquare-core'),
                        'admin_label' => true,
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

            $childParam = array_merge($params, []);
            ShortcodeData()->pushToParam($parent_id, 'counter_items', $childParam);
        }
    }

    new ICoreCounterHolderItem();
}
