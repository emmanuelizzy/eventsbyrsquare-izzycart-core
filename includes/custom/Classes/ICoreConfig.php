<?php

require_once __DIR__ . '/ICoreFluent.php';

if( ! class_exists('ICoreConfig') ) {

    class ICoreConfig extends ICoreFluent
    {
        /**
         * The single instance of the class.
         *
         * @var ICoreConfig
         */
        private static $_instance = null;

        /**
         * Main plugin instance.
         *
         * @return ICoreConfig
         */
        public static function instance()
        {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        /**
         * create new instance of this config class.
         */
        public function __construct()
        {
            $options = get_option('eventsbyrsquare_global_config');
            if ( is_array($options) && count($options) > 0 ) {
                unset($options['last_tab']);

                $attributes = $options;
                parent::__construct($attributes);

            } else {
                parent::__construct([]);
            }
        }

        /**
         * Get the URL to the remedialpay application
         *
         * @return string|null
         */
        public function appUrl(): ?string
        {
            return $this->rpay_app_url;
        }

        /**
         * Determine if the WhatsApp Chat Icon is enabled or not.
         *
         * @return boolean
         */
        public function whatsAppIsEnabled(): bool
        {
            return $this->enable_whatsapp_chat ? true : false;
        }

        /**
         * Get all the data needed to render whatsapp Icon.
         *
         * @return ICoreFluent
         */
        public function whatsAppChatData(): ICoreFluent
        {
            return new ICoreFluent([
                'number'            => $this->whatsapp_number,
                'default_message'   => $this->whatsapp_default_message,
                'icon_dimension'    => new ICoreFluent([
                    'width'     => $this->whatsapp_icon_dimensions['width'],
                    'height'    => $this->whatsapp_icon_dimensions['height'],
                ]),
                'icon_offset'    => new ICoreFluent([
                    'right'     => $this->whatsapp_icon_left_offset['width'],
                    'bottom'    => $this->whatsapp_icon_left_bottom['width'],
                ]),
                'visibility'    => new ICoreFluent([
                    'desktop'   => $this->whatsapp_chat_display_desktop ? true : false,
                    'tablet'    => $this->whatsapp_chat_display_tablet ? true : false,
                    'mobile'    => $this->whatsapp_chat_display_mobile ? true : false,
                ])
            ]);
        }

        public function headerScripts()
        {
            return $this->header_scripts;
        }

        public function bodyScripts()
        {
            return $this->body_scripts;
        }

        public function footerScripts()
        {
            return $this->footer_scripts;
        }

        /**
         * Add unit to a given value.
         *
         * @param string|integer|float $value
         * @param string $unit
         * @return string
         */
        public function addUnit($value, string $unit = 'px'): string
        {
            return $value . $unit;
        }

        /**
         * Get the list of all social icons links
         *
         * @return ICoreFluent
         */
        public function socialIcons(): ICoreFluent
        {
            return new ICoreFluent([
                'facebook_link'     => $this->linkAdded($this->facebook_link),
                'twitter_link'      => $this->linkAdded($this->twitter_link),
                'instagram_link'    => $this->linkAdded($this->instagram_link),
                'google_plus_link'  => $this->linkAdded($this->google_plus_link),
                'linkedin_link'     => $this->linkAdded($this->linkedin_link),
                'youtube_link'      => $this->linkAdded($this->youtube_link),
                'pinterest_link'    => $this->linkAdded($this->pinerest_link),
                'whatsapp_link'     => $this->linkAdded($this->whatsapp_link),
                'tiktok_link'       => $this->linkAdded($this->tiktok_link),
            ]);
        }

        private function linkAdded($link): ?string
        {
            if ( empty($link) ) {
                return null;
            }
            return $link;
        }
    }

    /**
     * ICore Configuration
     *
     * @return ICoreConfig
     */
    function ICoreConfig(): ICoreConfig
    {
        return ICoreConfig::instance();
    }
    ICoreConfig();

}