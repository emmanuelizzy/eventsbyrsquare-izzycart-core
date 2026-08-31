<?php

if( ! class_exists('CalendlyIntegration') ) {

    class CalendlyIntegration
    {
        public function __construct()
        {
            add_action('wp_footer', array($this, 'handle'), 400);
        }

        /**
         * Handle rendering the Calendly inline widget
         *
         * @return void
         */
        public function handle()
        {
            ob_start();
            ?>
            <!-- Calendly badge widget begin -->
            <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
            <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
            <!-- Calendly badge widget end -->
            <?php
            echo ob_get_clean();
        }
    }

    new CalendlyIntegration();

}