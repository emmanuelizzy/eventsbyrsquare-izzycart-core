<?php

if( ! class_exists('ICorePricingPlanBoxItem') ) {

    class ICorePricingPlanBoxItem extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'parent_id'   => '',
                'title'       => '',
                'deal'        => '',
                'service_fee' => '',
                'favorite'    => '',
                'button_text' => 'Schedule A Consultation',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_pricing_plan_box_item';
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
                'name'        => __( 'Pricing Plan Box Item', 'eventsbyrsquare-core' ),
                'description' => 'Pricing plan box item shortcode',
                "as_child"    => array(
                    'only'  => 'icore_pricing_plan_box'
                ),
                'params'        => $this->loadParam(function() {

                    $this->addTextParam( __('Plan Title', 'eventsbyrsquare-core'), 'title', '', [
                        'description' => __('Enter the title for the plan', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addTextParam( __('Plan Deal', 'eventsbyrsquare-core'), 'deal', '', [
                        'description' => __('Enter the deal for the plan', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addTextParam( __('Service Fee', 'eventsbyrsquare-core'), 'service_fee', '', [
                        'description' => __('Enter the service fee for the plan', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addWysiwygParam( __('Plan Description (optional)', 'eventsbyrsquare-core'), '', [
                        'description' => __('Enter the description for the plan', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                    ]);

                    $this->addCheckboxParam( __('Highlight as Favorite', 'eventsbyrsquare-core'), 'favorite', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', [
                        'description' => __('Check to highlight this plan as a favorite', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addTextParam( __('Button Text', 'eventsbyrsquare-core'), 'button_text', 'Schedule A Consultation', [
                        'description' => __('Enter the button text for the plan', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);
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
            ShortcodeData()->pushToParam($parent_id, 'plans', $childParam);
        }
    }

    new ICorePricingPlanBoxItem();
}
