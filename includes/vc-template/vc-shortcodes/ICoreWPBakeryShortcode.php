<?php

if( ! class_exists('ICoreWPBakeryShortcode') ) {

    if (! class_exists('WPBakeryShortCode') ) {
        return;
    }

    abstract class ICoreWPBakeryShortcode extends WPBakeryShortCode
    {
        use ICoreWPBakeryParamBuilder;

        /**
         * Create a new RemedialPay WPBakery Shortcode
         */
        public function __construct()
        {
            $this->beginShortcodeSequence();
        }
    }

}