<?php

if ( ! class_exists( 'ICoreSpacingParam' ) ) {

    class ICoreSpacingParam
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
                vc_add_shortcode_param( 'ic_spacing', [ $this, 'render' ], ICoreVCTemplateCore()->assetForParam('icore-spacing.min.js') );
            }
        }

        /**
         * Renders the custom spacing parameter type.
         *
         * @param array $settings The settings for the parameter.
         * @param string $value The current value of the parameter.
         * @return string The HTML output for the parameter.
         */
        public function render( array $settings, $value ): string
        {
            // Parse the current value into individual fields (top|right|bottom|left)
            $values = explode( '|', $value );
            $top    = $values[0] ?? '';
            $right  = $values[1] ?? '';
            $bottom = $values[2] ?? '';
            $left   = $values[3] ?? '';

            $param_name = $settings['param_name'] ?? '';

            // Begin output buffering
            ob_start();
            ?>
            <div class="icore-spacing-field-wrapper" data-param-name="<?php echo esc_attr( $param_name ); ?>">
                <div class="icore-spacing-field">
                    <label for="<?php echo esc_attr( $param_name . '_top' ); ?>">Top</label>
                    <input
                        type="text"
                        id="<?php echo esc_attr( $param_name . '_top' ); ?>"
                        class="icore-spacing-input"
                        data-spacing-key="top"
                        value="<?php echo esc_attr( $top ); ?>"
                        placeholder="e.g., 10px"
                    />
                </div>
                <div class="icore-spacing-field">
                    <label for="<?php echo esc_attr( $param_name . '_right' ); ?>">Right</label>
                    <input
                        type="text"
                        id="<?php echo esc_attr( $param_name . '_right' ); ?>"
                        class="icore-spacing-input"
                        data-spacing-key="right"
                        value="<?php echo esc_attr( $right ); ?>"
                        placeholder="e.g., 10px"
                    />
                </div>
                <div class="icore-spacing-field">
                    <label for="<?php echo esc_attr( $param_name . '_bottom' ); ?>">Bottom</label>
                    <input
                        type="text"
                        id="<?php echo esc_attr( $param_name . '_bottom' ); ?>"
                        class="icore-spacing-input"
                        data-spacing-key="bottom"
                        value="<?php echo esc_attr( $bottom ); ?>"
                        placeholder="e.g., 10px"
                    />
                </div>
                <div class="icore-spacing-field">
                    <label for="<?php echo esc_attr( $param_name . '_left' ); ?>">Left</label>
                    <input
                        type="text"
                        id="<?php echo esc_attr( $param_name . '_left' ); ?>"
                        class="icore-spacing-input"
                        data-spacing-key="left"
                        value="<?php echo esc_attr( $left ); ?>"
                        placeholder="e.g., 10px"
                    />
                </div>
                <!-- Hidden input to store the concatenated value -->
                <input
                    type="hidden"
                    name="<?php echo esc_attr( $param_name ); ?>"
                    class="wpb_vc_param_value <?php echo esc_attr( $param_name ); ?>"
                    value="<?php echo esc_attr( $value ); ?>"
                />
            </div>
            <?php

            // Return the buffered content
            return ob_get_clean();
        }
    }
}

// Instantiate the class
if ( class_exists( 'ICoreSpacingParam' ) ) {
    new ICoreSpacingParam();
}