<?php

if( ! class_exists('ICoreShortcodeHelper') ) {

    class ICoreShortcodeHelper
    {
        /**
         * Make a new instance of this helper class.
         *
         * @return ICoreShortcodeHelper
         */
        public static function make(): ICoreShortcodeHelper
        {
            return new static();
        }

        /**
         * Generate random number between a minimum and maximum range.
         *
         * @param integer $min
         * @param integer $max
         * @return integer
         */
        public function randNumber(int $min, int $max): int
        {
            return mt_rand($min, $max);
        }

        /**
         * Get the Unique ID to be used for the shortcode
         *
         * @return string
         */
        public function uniqueId(): string
        {
            return uniqid($this->randNumber(100000, 999999));
        }

        /**
         * Check if a checkboxx option key is checked
         *
         * @param string $optionKey
         * @access private
         * @return boolean
         */
        public function isOptionChecked($optionKey)
        {
            return ( $optionKey == '_yes' || !empty($optionKey) );
        }

        /**
         * convert string to boolean value of an option Key
         *
         * @param string $optionKey
         * @access private
         * @return boolean
         */
        public function toBoolean($optionKey) : bool
        {
            return ( $optionKey == '_yes' || !empty($optionKey) ) ? true : false;
        }

        /**
         * Get the URL of a media file
         *
         * @param string $mediaId
         * @param string $size
         * @return string
         */
        public function mediaUrl(string $mediaId, $size = 'full'): string
        {
            return wp_get_attachment_image_src($mediaId, $size, false)[0];
        }

        /**
         * convert string to number value of an option Key
         *
         * @param string $optionKey
         * @access private
         * @return integer
         */
        public function toNumber($optionKey) : int
        {
            return (int)$optionKey;
        }

        /**
         * Convert a spacing string to an object
         *
         * @param string $spacingStr
         * @return ICoreFluent<top,right,bottom,left>
         */
        public function resolveSpacing( string $spacingStr ): ICoreFluent
        {
            $spacing = explode('|', '0px|0px|0px|0px');

            if ( !empty($spacingStr) ) {
                $spacing = explode('|', $spacingStr);
            }

            return new ICoreFluent([
                'top'       => $spacing[0],
                'right'     => $spacing[1],
                'bottom'    => $spacing[2],
                'left'      => $spacing[3],
            ]);
        }

        /**
         * Convert a font-sizer string to an object
         *
         * @param string $fontSizer
         * @return ICoreFluent<font_size,line_height,font_weight>
         */
        public function resolveFontSizer( string $fontSizer ): ICoreFluent
        {
            $sizer = explode('|', '0px|0px|0px');

            if ( !empty($fontSizer) ) {
                $sizer = explode('|', $fontSizer);
            }

            return new ICoreFluent([
                'font_size'     => $sizer[0],
                'line_height'   => $sizer[1],
                'font_weight'   => $sizer[2],
            ]);
        }

        /**
         * Build visual composer link data
         *
         * @param string $param
         * @return RPayFluent
         */
        public function buildLink($param): ICoreFluent
        {
            return new ICoreFluent(vc_build_link($param));
        }

        /**
         * Render anchor link attributes from a visual composer link parameter
         *
         * @param string $param
         * @return string
         */
        public function renderLinkAttributes($param): string
        {
            $url = $this->buildLink($param);

            $attributes = collect([
                'href'      => $url->url,
                'target'    => $url->target ?? '_blank',
            ]);

            if ( $url->offsetExists('rel') && !empty($url->rel) ) {
                $attributes->put('rel', $url->rel);
            }

            $htmlAttributes = '';

            foreach ($attributes->toArray() as $key => $value) {
                if (!empty($value)) {
                    $htmlAttributes .= sprintf('%s="%s" ', htmlspecialchars($key), htmlspecialchars($value));
                }
            }

            return trim($htmlAttributes);
        }

        /**
         * Render selected icon
         *
         * @param string $icon
         * @return string
         */
        public function renderIcon(string $icon): string
        {
            $processedIcon = $icon;

            ob_start();
            ?>
            <i class="<?php echo $processedIcon ?>"></i>
            <?php
            return ob_get_clean();
        }
    }

}