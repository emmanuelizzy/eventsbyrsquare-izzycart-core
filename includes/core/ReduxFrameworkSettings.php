<?php
/**
*@package Izzycart Function Code
*/

if ( ! defined( 'ABSPATH' ) )
exit;

if ( ! class_exists('ReduxFrameworkSettings') ) {

    class ReduxFrameworkSettings
    {
        /**
		 * The single instance of the class.
		 *
		 * @var ReduxFrameworkSettings
		 */
		private static $_instance = null;

        /** @var string $optionKey */
        private $optionKey;

        /** @var string $version */
        private $version;

        /** @var array $ksesExceptions */
        private $ksesExceptions;

        /**
         * Make a new instance of this class.
         *
         * @return ReduxFrameworkSettings
         */
        public static function make(): ReduxFrameworkSettings
        {
            return new static();
        }

        /**
         * Class constructor.
         */
        public function __construct()
        {
            $this->optionKey = 'eventsbyrsquare_global_config';
            $this->version = 'v1.0.0';

            $this->ksesExceptions = [
                'a'      => [
                    'href' => [],
                ],
                'strong' => [],
                'br'     => [],
                'code'   => [],
            ];


        }

        /**
         * Register this service class.
         *
         * @return void
         */
        public function register()
        {
            if ( !class_exists('Redux') ) {
                return;
            }

            Redux::set_args($this->optionKey, $this->prepareArgs());

            $this->setupReduxSettingOptions();
        }

        /**
         * Setup Redux Setting options.
         *
         * @return void
         */
        private function setupReduxSettingOptions(): void
        {
            \Redux::set_section($this->optionKey, [
                'title'  => esc_html__( 'General', 'eventsbyrsquare-core' ),
                'id'     => 'general-settings',
                'desc'   => esc_html__( 'General settings.', 'eventsbyrsquare-core' ),
                'icon'   => 'el el-cog',
                'fields' => [
                    [
                        'id'       => 'email_logo',
                        'type'     => 'media',
                        'title'    => esc_html__('Email Logo', 'eventsbyrsquare-core'),
                        'desc'     => esc_html__('Select the logo to be used for email template', 'eventsbyrsquare-core'),
                        'default'  => [],
                    ],
                    [
                        'id'       => 'vendor_form_reuseable_id',
                        'type'     => 'select',
                        'title'    => esc_html__('Select Vendor Modal Content', 'eventsbyrsquare-core'),
                        'desc'     => esc_html__('The selected reuseable will be used to render vendor form modal content', 'eventsbyrsquare-core'),
                        'options'  => $this->getReuseablePostTypeOptions(),
                        'default'  => '',
                    ],
                    [
                        'id'       => 'vendor_form_thankyou_reuseable_id',
                        'type'     => 'select',
                        'title'    => esc_html__('Select Vendor Thank You Content', 'eventsbyrsquare-core'),
                        'desc'     => esc_html__('The selected reuseable will be used to render vendor form modal content', 'eventsbyrsquare-core'),
                        'options'  => $this->getReuseablePostTypeOptions(),
                        'default'  => '',
                    ],
                    [
                        'id'       => 'client_form_thankyou_reuseable_id',
                        'type'     => 'select',
                        'title'    => esc_html__('Select Client Thank You Content', 'eventsbyrsquare-core'),
                        'desc'     => esc_html__('The selected reuseable will be used to render vendor form modal content', 'eventsbyrsquare-core'),
                        'options'  => $this->getReuseablePostTypeOptions(),
                        'default'  => '',
                    ],
                ],
            ]);

            \Redux::set_section($this->optionKey, [
                'title'  => esc_html__( 'WhatsApp Chat', 'eventsbyrsquare-core' ),
                'id'     => 'whatsapp-chat',
                'desc'   => esc_html__( 'WhatsApp Chat settings.', 'eventsbyrsquare-core' ),
                'icon'   => 'el el-phone-alt',
                'fields' => [
                    [
                        'id'                => 'enable_whatsapp_chat',
                        'type'              => 'switch',
                        'title'             => esc_html__( 'Enable WhatsApp Chat', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enable the option to display whatsapp chat icon on the frontend.', 'eventsbyrsquare-core' ),
                        'subtitle'          => esc_html__( 'Enable WhatsApp Chat', 'eventsbyrsquare-core' ),
                        'on'                => 'Yes',
                        'off'               => 'No',
                        'default'           => true,
                        'validate_callback' => [$this, 'validateBoolean'],
                    ],
                    [
                        'id'                => 'whatsapp_number',
                        'type'              => 'text',
                        'title'             => esc_html__( 'WhatsApp Number', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'WhatsApp number like that 919806886806 (with country code but without any plus, preceding zero, hyphen, brackets, space)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                        'validate_callback' => [$this, 'validateSingleNumeric']
                    ],
                    [
                        'id'                => 'whatsapp_default_message',
                        'type'              => 'textarea',
                        'title'             => esc_html__( 'WhatsApp Default Message', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enter the default message.', 'eventsbyrsquare-core' ),
                        'default'           => 'I\'m inquiring about a Edenbrooks listing'
                    ],
                    [
                        'id'                => 'whatsapp_icon_dimensions',
                        'type'              => 'dimensions',
                        'units'             => array('px', 'em'),
                        'title'             => esc_html__( 'WhatsApp Chat Icon Dimension', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enter the width and height for the WhatsApp chat icon.', 'eventsbyrsquare-core' ),
                        'default'           => array(
                            'width'     => '60',
                            'height'    => '60',
                            'units'     => 'px',
                        )
                    ],
                    [
                        'id'                => 'whatsapp_icon_left_offset',
                        'type'              => 'dimensions',
                        'units'             => array('px'),
                        'title'             => esc_html__( 'WhatsApp Chat Icon Right Offset', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enter the distance at which the WhatsApp icon will be pushed from the right', 'eventsbyrsquare-core' ),
                        'width'             => true,
                        'height'            => false,
                        'mode'           => array(
                            'width'     => 'Right Offset',
                        ),
                        'default'           => array(
                            'width'     => '10',
                            'units'     => 'px',
                        )
                    ],
                    [
                        'id'                => 'whatsapp_icon_left_bottom',
                        'type'              => 'dimensions',
                        'units'             => array('px'),
                        'title'             => esc_html__( 'WhatsApp Chat Icon Bottom Offset', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enter the distance at which the WhatsApp icon will be pushed from the bottom', 'eventsbyrsquare-core' ),
                        'width'             => true,
                        'height'            => false,
                        'mode'           => array(
                            'width'     => 'Bottom Offset',
                        ),
                        'default'           => array(
                            'width'     => '75',
                            'units'     => 'px',
                        )
                    ],
                    [
                        'id'        => 'whatsapp_chat_visibility_section-start',
                        'type'      => 'section',
                        'title'     => esc_html__('WhatsApp Chat Icon Visibility Settings', 'cjt-rewards'),
                        'indent'    => true
                    ],
                    [
                        'id'                => 'whatsapp_chat_display_desktop',
                        'type'              => 'switch',
                        'title'             => esc_html__( 'Show WhatsApp Chat On Desktop?', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enable the option to display whatsapp chat icon on desktop screens.', 'eventsbyrsquare-core' ),
                        'on'                => 'Yes',
                        'off'               => 'No',
                        'default'           => true,
                        'validate_callback' => [$this, 'validateBoolean'],
                    ],
                    [
                        'id'                => 'whatsapp_chat_display_tablet',
                        'type'              => 'switch',
                        'title'             => esc_html__( 'Show WhatsApp Chat On Tablet?', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enable the option to display whatsapp chat icon on tablet screens.', 'eventsbyrsquare-core' ),
                        'on'                => 'Yes',
                        'off'               => 'No',
                        'default'           => true,
                        'validate_callback' => [$this, 'validateBoolean'],
                    ],
                    [
                        'id'                => 'whatsapp_chat_display_mobile',
                        'type'              => 'switch',
                        'title'             => esc_html__( 'Show WhatsApp Chat On Mobile?', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Enable the option to display whatsapp chat icon on mobile screens.', 'eventsbyrsquare-core' ),
                        'on'                => 'Yes',
                        'off'               => 'No',
                        'default'           => true,
                        'validate_callback' => [$this, 'validateBoolean'],
                    ],
                    [
                        'id'        => 'whatsapp_chat_visibility_section-end',
                        'type'      => 'section',
                        'indent'    => false
                    ],
                ]
            ]);

            \Redux::set_section($this->optionKey, [
                'title'  => esc_html__( 'Header & Footer Scripts', 'eventsbyrsquare-core' ),
                'id'     => 'header-footer-scripts',
                'icon'   => 'el el-website',
                'fields' => [
                    [
                        'id'                => 'header_scripts',
                        'type'              => 'ace_editor',
                        'title'             => esc_html__( 'Header Scripts', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'These scripts will be printed in the `<head>` section.', 'eventsbyrsquare-core' ),
                        'mode'              => 'html',
                        'theme'             => 'monokai',
                    ],
                    [
                        'id'                => 'body_scripts',
                        'type'              => 'ace_editor',
                        'title'             => esc_html__( 'After Body Tag Scripts', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'These scripts will be printed just below the opening `<body>` tag.', 'eventsbyrsquare-core' ),
                        'mode'              => 'html',
                        'theme'             => 'monokai',
                    ],
                    [
                        'id'                => 'footer_scripts',
                        'type'              => 'ace_editor',
                        'title'             => esc_html__( 'Footer Scripts', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'These scripts will be printed above the closing `</body>` tag.', 'eventsbyrsquare-core' ),
                        'mode'              => 'html',
                        'theme'             => 'monokai',
                    ],
                ]
            ]);

            \Redux::set_section($this->optionKey, [
                'title'  => esc_html__( 'Social Media Links', 'eventsbyrsquare-core' ),
                'id'     => 'social-media-links',
                'icon'   => 'el el-link',
                'fields' => [
                    [
                        'id'                => 'facebook_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'Facebook Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Facebook Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'twitter_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'Twitter Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Twitter Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'instagram_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'Instagram Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Instagram Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'google_plus_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'Google+ Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Google+ Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'linkedin_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'LinkedIn Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'LinkedIn Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'youtube_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'YouTube Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'YouTube Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'pinerest_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'Pinerest Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Pinerest Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'whatsapp_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'WhatsApp Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'WhatsApp Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                    [
                        'id'                => 'tiktok_link',
                        'type'              => 'text',
                        'title'             => esc_html__( 'Tiktok Link', 'eventsbyrsquare-core' ),
                        'desc'              => esc_html__( 'Tiktok Social Media Icon Link. (must include http:// or https://)', 'eventsbyrsquare-core' ),
                        'default'           => '',
                    ],
                ]
            ]);
        }

        /**
         * Get all testimonail taxonomy for dropdown options
         *
         * @return array
         */
        private function getReuseablePostTypeOptions() : array
        {
            $options = array();
            $args = array(
                'post_type'         => 'icore_reuseable',
                'posts_per_page'    => -1,
                'post_status'       => 'publish',
                'fields'            => 'ids'
            );

            $custom_posts = get_posts($args);

            if (!empty($custom_posts)) {
                foreach ($custom_posts as $postId) {
                    $options[$postId] = get_the_title($postId);
                }
            }

            return $options;
        }

        /**
         * Validate single field ensuring it is a boolean value
         *
         * @param mixed $field
         * @param mixed $value
         * @param mixed $existing_value
         * @return mixed
         */
        public function validateBoolean($field, $value, $existing_value)
        {
            $error = false;
            $warning = false;

            // Check if the value is numeric
            if ($this->toBoolean($value) === null) {
                $error = true;
                $value = $existing_value;
            }

            $return['value'] = $this->toBoolean($value) ? true : false;
            if ($error == true) {
                $field['msg'] = 'The value must be a boolean value.';
                $return['error'] = $field;
            } elseif ($warning == true) {
                $field['msg'] = 'Something is not right with the number.';
                $return['warning'] = $field;
            }

            return $return;
        }

        /**
         * Validate single field ensuring it is numeric.
         *
         * @param mixed $field
         * @param mixed $value
         * @param mixed $existing_value
         * @return mixed
         */
        public function validateSingleNumeric($field, $value, $existing_value)
        {
            $error = false;
            $warning = false;

            // Check if the value is numeric
            if (!is_numeric($value)) {
                $error = true;
                $value = $existing_value;
            }

            if ( strlen($value) > 1 ) {
                $return['value'] = intval($value);
            } else {
                $return['value'] = '';
            }

            if ($error == true) {
                $field['msg'] = 'The value must be a numeric value.';
                $return['error'] = $field;
            } elseif ($warning == true) {
                $field['msg'] = 'Something is not right with the number.';
                $return['warning'] = $field;
            }

            return $return;
        }

        /**
         * Validate URL.
         *
         * @param mixed $field
         * @param mixed $value
         * @param mixed $existing_value
         * @return mixed
         */
        public function validateUrl($field, $value, $existing_value)
        {
            // Check if the URL is valid
            if (filter_var($value, FILTER_VALIDATE_URL)) {
                return $value; // Valid URL, return the new value
            } else {
                // Return error message and keep existing value
                $field['msg'] = 'Please enter a valid URL, including http:// or https://';
                return $existing_value;
            }
        }

        /**
         * Prepare Redex framework configuration arguments
         *
         * @return array
         */
        private function prepareArgs(): array
        {
            return [
                'opt_name'                  => $this->optionKey,
                'display_name'              => esc_html__( 'Events By Rsquare Global Settings', 'eventsbyrsquare-core' ),
                'display_version'           => $this->version,
                'menu_type'                 => 'menu',
                'page_priority'             => 2,
                'page_permissions'          => 'manage_options',
                'allow_sub_menu'            => false,
                'page_slug'                 => 'eventsbyrsquare-global-settings',
                'open_expanded'             => false,
                'global_variable'           => $this->optionKey,
                'menu_title'                => esc_html__( 'EventsByRsquare Options', 'eventsbyrsquare-core' ),
                'page_title'                => esc_html__( 'EventsByRsquare Options', 'eventsbyrsquare-core' ),
                'disable_google_fonts_link' => false,
                'admin_bar'                 => false,
                'dev_mode'                  => false,
                'customizer'                => false,
                'save_defaults'             => true,
                'font_display'              => 'swap',
                'show_import_export'        => false,
                'transient_time'            => 60 * MINUTE_IN_SECONDS,
                'footer_credit'             => 'By <a href="https://fiverr.com/izzycart">Izzycart</a>',
            ];
        }

        /**
         * Convert a vlue to a boolean.
         *
         * @param mixed $value
         * @return boolean
         */
        public function toBoolean($value): bool
        {
            return filter_var( $value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE );
        }
    }

}