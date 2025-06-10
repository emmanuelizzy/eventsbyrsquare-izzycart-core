<?php

if( ! class_exists('ICoreWPBakeryShortCodesContainer') ) {

    if (! class_exists('WPBakeryShortCode') ) {
        return;
    }

    abstract class ICoreWPBakeryShortCodesContainer extends WPBakeryShortCode
    {
        use ICoreWPBakeryParamBuilder;

        /**
         * Create a new RemedialPay WPBakery Shortcode Container
         */
        public function __construct()
        {
            $this->beginShortcodeSequence();

            if (class_exists('WPBakeryShortCodesContainer')) {
                $dynamicClassName = 'WPBakeryShortCode_' . $this->shortcodeName;
                if (!class_exists($dynamicClassName)) {
                    eval("class $dynamicClassName extends WPBakeryShortCodesContainer {}");
                }
            }
        }
    }

}