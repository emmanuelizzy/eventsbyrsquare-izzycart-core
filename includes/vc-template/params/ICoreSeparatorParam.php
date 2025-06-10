<?php

if ( ! class_exists( 'ICoreSeparatorParam' ) ) {

    class ICoreSeparatorParam
    {
        /**
         * Constructor: Hooks into WPBakery to register the custom parameter.
         */
        public function __construct()
        {
            add_action( 'vc_after_init', [ $this, 'register' ] );
        }

        /**
         * Registers the custom parameter type with WPBakery.
         */
        public function register()
        {
            if ( function_exists( 'vc_add_shortcode_param' ) ) {
                vc_add_shortcode_param( 'ic_separator', [ $this, 'render' ] );
            }
        }

        /**
         * Renders the custom separator parameter type.
         *
         * @param array $settings The settings for the parameter.
         * @param string $value The current value of the parameter.
         * @return string The HTML output for the parameter.
         */
        public function render( array $settings, $value ): string
        {
            // Extract settings with default values
            $heading     = $settings['text'] ?? '';
            $description = $settings['sub_text'] ?? '';

            // Begin output buffering
            ob_start();
            ?>
            <div class="icore-separator-field">
                <?php if ( ! empty( $heading ) ) : ?>
                    <h4 class="icore-separator-heading"><?php echo esc_html( $heading ); ?></h4>
                <?php endif; ?>
                <?php if ( ! empty( $description ) ) : ?>
                    <p class="icore-separator-description"><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>
            </div>
            <?php

            // Return the buffered content
            return ob_get_clean();
        }
    }
}

// Instantiate the class
if ( class_exists( 'ICoreSeparatorParam' ) ) {
    new ICoreSeparatorParam();
}