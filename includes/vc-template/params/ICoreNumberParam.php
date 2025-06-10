<?php

if( ! class_exists('ICoreNumberParam') ) {

    class ICoreNumberParam
    {
        /**
         * Constructor: Hooks into WPBakery to register the custom parameter.
         */
        public function __construct()
        {
            add_action( 'vc_after_init', [$this, 'register'] );
        }

        /**
         * Registers the custom parameter type with WPBakery.
         */
        public function register()
        {
            if ( function_exists( 'vc_add_shortcode_param' ) ) {
                vc_add_shortcode_param( 'ic_number', [ $this, 'render' ] );
            }
        }

        /**
         * Callback for the number input parameter type
         *
         * @param array $settings The settings for the parameter
         * @param string $value The current value
         * @return string HTML for the parameter
         */
        public function render(array $settings, $value): string
        {
            // Extract settings with default values
            $param_name = isset( $settings['param_name'] ) ? $settings['param_name'] : '';
            $type       = isset( $settings['type'] ) ? $settings['type'] : '';
            $min        = isset( $settings['min'] ) ? $settings['min'] : '';
            $max        = isset( $settings['max'] ) ? $settings['max'] : '';
            $step       = isset( $settings['step'] ) ? $settings['step'] : '';
            $suffix     = isset( $settings['suffix'] ) ? $settings['suffix'] : '';
            $class      = isset( $settings['class'] ) ? $settings['class'] : '';

            // Start output buffering
            ob_start();
            ?>
            <div class="icore-number-setting-field" style="display: flex; align-items: center; gap: 10px;">
                <input
                    type="number"
                    name="<?php echo esc_attr( $param_name ); ?>"
                    class="wpb_vc_param_value <?php echo esc_attr( $param_name ); ?> <?php echo esc_attr( $type ); ?> <?php echo esc_attr( $class ); ?>"
                    value="<?php echo esc_attr( $value ); ?>"
                    min="<?php echo esc_attr( $min ); ?>"
                    max="<?php echo esc_attr( $max ); ?>"
                    step="<?php echo esc_attr( $step ); ?>"
                    style="max-width: 100px; padding: 5px;"
                />
                <?php if ( ! empty( $suffix ) ) : ?>
                    <span class="icore-number-suffix"><?php echo esc_html( $suffix ); ?></span>
                <?php endif; ?>
            </div>
            <?php

            // Return the buffered content
            return ob_get_clean();
        }
    }

}

if ( class_exists( 'ICoreNumberParam' ) ) {
	new ICoreNumberParam();
}