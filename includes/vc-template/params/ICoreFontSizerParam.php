<?php

if ( ! class_exists( 'ICoreFontSizerParam' ) ) {

    class ICoreFontSizerParam {

        /**
         * Constructor: Hooks into WPBakery to register the custom parameter.
         */
        public function __construct() {
            add_action( 'vc_after_init', [ $this, 'register' ] );
        }

        /**
         * Registers the custom parameter type with WPBakery.
         */
        public function register() {
            if ( function_exists( 'vc_add_shortcode_param' ) ) {
                vc_add_shortcode_param( 'ic_font_sizer', [ $this, 'render' ], ICoreVCTemplateCore()->assetForParam('icore-font.min.js') );
            }
        }

        /**
         * Renders the custom font parameter type.
         *
         * @param array $settings The settings for the parameter.
         * @param string $value The current value of the parameter.
         * @return string The HTML output for the parameter.
         */
        public function render( array $settings, $value ): string {
            // Parse the current value into individual fields (fontSize|lineHeight|fontWeight)
            $values = explode( '|', $value );
            $font_size   = $values[0] ?? '';
            $line_height = $values[1] ?? '';
            $font_weight = $values[2] ?? '400';

            $param_name = $settings['param_name'] ?? '';

            // Begin output buffering
            ob_start();
            ?>
            <div class="icore-font-field-wrapper" data-param-name="<?php echo esc_attr( $param_name ); ?>">
                <!-- Font Size -->
                <div class="icore-font-field">
                    <label for="<?php echo esc_attr( $param_name . '_font_size' ); ?>"><?php echo __('Font Size', 'eventsbyrsquare-core'); ?></label>
                    <input
                        type="text"
                        id="<?php echo esc_attr( $param_name . '_font_size' ); ?>"
                        class="icore-font-input"
                        data-font-key="fontSize"
                        value="<?php echo esc_attr( $font_size ); ?>"
                        placeholder="e.g., 16px"
                    />
                </div>
                <!-- Line Height -->
                <div class="icore-font-field">
                    <label for="<?php echo esc_attr( $param_name . '_line_height' ); ?>"><?php echo __('Line Height', 'eventsbyrsquare-core'); ?></label>
                    <input
                        type="text"
                        id="<?php echo esc_attr( $param_name . '_line_height' ); ?>"
                        class="icore-font-input"
                        data-font-key="lineHeight"
                        value="<?php echo esc_attr( $line_height ); ?>"
                        placeholder="e.g., 1.5"
                    />
                </div>
                <!-- Font Weight -->
                <div class="icore-font-field">
                    <label for="<?php echo esc_attr( $param_name . '_font_weight' ); ?>"><?php echo __('Font Weight', 'eventsbyrsquare-core'); ?></label>
                    <select
                        id="<?php echo esc_attr( $param_name . '_font_weight' ); ?>"
                        class="icore-font-input"
                        data-font-key="fontWeight"
                    >
                        <?php for ( $i = 100; $i <= 900; $i += 100 ) : ?>
                            <option value="<?php echo $i; ?>" <?php selected( $font_weight, $i ); ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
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
if ( class_exists( 'ICoreFontSizerParam' ) ) {
    new ICoreFontSizerParam();
}