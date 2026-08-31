<?php

if ( ! defined( 'ABSPATH' ) )
	exit;

if( ! class_exists('ContactForm7Custom') ) {

    class ContactForm7Custom
    {
        /**
		 * The single instance of the class.
		 *
		 * @var ContactForm7Custom
		 */
		private static $_instance = null;

		/**
		 * Main plugin instance.
		 *
		 * @return ContactForm7Custom
		 */
		public static function instance()
        {
			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}
			return self::$_instance;
		}

        public function __construct()
        {
            add_filter('wpcf7_form_elements', 'do_shortcode');

            add_shortcode('izzy_form_wrapper', array($this, 'formWrapper'));
            add_shortcode('izzy_form_field', array($this, 'formField'));
            add_shortcode('izzy_form_fields', array($this, 'formFields'));
            add_shortcode('icore-cf7-conditional-logic', array($this, 'icoreConditionalLogic'));

            remove_action( 'wpcf7_init', 'wpcf7_add_form_tag_submit' );
            add_action( 'wpcf7_init', array($this, 'wpcf7AddShortcodeSubmitButton') ,20 );

            add_filter('wpcf7_mail_components', array($this, 'makeAllContactFormsHtmlByDefault'));
        }

        public function makeAllContactFormsHtmlByDefault($components)
        {
            $components['body'] = str_replace(
                ['[izzycart-core-wpcf7-content-spot]', '[izzycart-core-wpcf7-title-spot]'],
                [$components['body'], 'Contact Form Submission'],
                getEmailTemplate()
            );

            $components['content_type'] = 'text/html';

            return $components;
        }

        public function wpcf7AddShortcodeSubmitButton()
        {
            wpcf7_add_form_tag( 'submit', array($this, 'wpcf7AddShortcodeSubmitButtonHandler') );
        }

        public function wpcf7AddShortcodeSubmitButtonHandler($tag)
        {
            $class = wpcf7_form_controls_class( $tag->type, 'has-lw-spinner' );

            $atts = array();

            $atts['class'] = $tag->get_class_option( $class ) . ' lw-wpcf7-submit-button';
            $atts['id'] = $tag->get_id_option();
            $atts['tabindex'] = $tag->get_option( 'tabindex', 'signed_int', true );

            $value = isset( $tag->values[0] ) ? $tag->values[0] : '';

            if ( empty( $value ) ) {
                $value = __( 'Send', 'contact-form-7' );
            }

            $atts['type'] = 'submit';

            $atts = wpcf7_format_atts( $atts );

            ob_start();
            ?>
            <div class="lw-wpcf7-submit-button-wrap">
                <button <?php echo $atts; ?>>
                    <div class="lw-wpcf7-submit-button__label"><?php echo $value ?></div>
                    <div class="lw-wpcf7-submit-button__spinner">
                        <div class="circle-container">
                            <svg version="1.1" id="L4" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 100 100" enable-background="new 0 0 0 0" xml:space="preserve"><circle fill="#fff" stroke="none" cx="6" cy="50" r="6"><animate attributeName="opacity" dur="1s" values="0;1;0" repeatCount="indefinite" begin="0.1"/></circle><circle fill="#fff" stroke="none" cx="26" cy="50" r="6"><animate attributeName="opacity" dur="1s" values="0;1;0" repeatCount="indefinite" begin="0.2"/></circle><circle fill="#fff" stroke="none" cx="46" cy="50" r="6"><animate attributeName="opacity" dur="1s" values="0;1;0" repeatCount="indefinite" begin="0.3"/></circle></svg>
                        </div>
                    </div>
                </button>
            </div>
            <?php
            return wpb_js_remove_wpautop( ob_get_clean(), false );
        }

        public function formWrapper($atts, $content = null)
        {
            $params = shortcode_atts( array(
                'class'        => '',
            ), $atts, 'izzy_form_fields' );

            if (is_array($params) && count($params)) {
                extract($params);
            }

            ob_start();
            ?>
            <div class="izzycart-lw-form<?php echo $class ? ' '.$class : '' ?>">
                <div class="izzycart-lw-form__inner">
                    <?php echo wpb_js_remove_wpautop($content, true); ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        public function formFields($atts, $content = null)
        {
            $params = shortcode_atts( array(
                'flex'        => 'false',
                'gap'         => '0px',
            ), $atts, 'izzy_form_fields' );

            if (is_array($params) && count($params)) {
                extract($params);
            }

            $isFlexed = $this->toBoolean($flex) ? true : false;

            $styleProps = '';
            $cssProperties = [
                '--icore-formfield-gap' => "{$gap}",
            ];

            foreach ($cssProperties as $key => $value) {
                $styleProps .= "{$key}:{$value};";
            }

            ob_start();
            ?>
            <div class="lw-form-item izzycart-lw-formfields<?php echo $isFlexed ? ' izzycart-lw-formfields-flexed' : '' ?>" style="<?php echo $styleProps; ?>">
                <?php echo wpb_js_remove_wpautop($content, true); ?>
            </div>
            <?php
            return ob_get_clean();
        }

        public function formField($atts, $content = null)
        {
            $params = shortcode_atts( array(
                'for'        => '',
                'label'      => '',
                'required'   => 'false',
                'class'      => '',
            ), $atts, 'izzy_form_field' );

            if (is_array($params) && count($params)) {
                extract($params);
            }

            $isRequired = $this->toBoolean($required) ? true : false;

            ob_start();
            ?>
            <div class="lw-form-item izzycart-lw-formfield<?php echo $class ? ' '.$class : '' ?>">
                <?php if( !empty($label) ) : ?>
                    <label class="izzycart-lw-label" for="<?php echo $for; ?>">
                        <?php echo $label; ?>
                        <?php if( $isRequired ) : ?>
                            <span class="izzycart-lw-label__required"></span>
                        <?php endif; ?>
                    </label>
                <?php endif; ?>
                <?php echo wpb_js_remove_wpautop($content, true); ?>
            </div>
            <?php
            return ob_get_clean();
        }

        public function icoreConditionalLogic($atts, $content = null)
        {
            $params = shortcode_atts( array(
                'show' => '',
            ), $atts, 'icore-cf7-conditional-logic' );

            if (is_array($params) && count($params)) {
                extract($params);
            }

            ob_start();
            ?>
            <icore-cf7-conditional-logic show="<?php echo esc_attr($show); ?>" class="icore-conditional-logic-init">
                <?php echo wpb_js_remove_wpautop($content, true); ?>
            </icore-cf7-conditional-logic>
            <?php
            return ob_get_clean();
        }

        private function toBoolean($value): bool
        {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }
    }

    ContactForm7Custom::instance();
}
