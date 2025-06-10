<?php
/**
* @package Sendmunk Core
**/

if ( ! defined( 'ABSPATH' ) )
	exit;

if ( ! class_exists('AplaSocialIconShortcode') ) {

    class AplaSocialIconShortcode
    {
        private $shortcode = 'apla-social-icons';

        private $options;

        public function __construct() {
            $this->options = ICoreConfig()->socialIcons();

            add_shortcode($this->shortcode, array($this, 'renderShortcode'));
        }


        public function renderShortcode($atts)
        {
            $atts = shortcode_atts( array(
                'bg_color'  => '',
                'no_bg'     => 'yes',
            ), $atts, $this->shortcode );

            if ( is_array($atts) && count($atts) ) {
                extract($atts);
            }

            if ($bg_color == 'light') {
                $bgColor = 'overLight';
            }elseif ($bg_color == 'dark') {
                $bgColor = 'overDark';
            }else {
                $bgColor = 'overDark';
            }

            $socialIcons = $this->socialIconsArray();

            ob_start();
            ?>
            <div class="apla-social-media-connect-wrapper">
                <ul class="apla-social-media-connect__inner apla-list-unstyled apla-m-0 remedialpay-display-flex">
                    <?php foreach( $socialIcons as $key => $socialIcon ) : ?>
                        <?php if( ! empty($socialIcon['url']) && filter_var($socialIcon['url'], FILTER_VALIDATE_URL) !== false ) : ?>
                            <li class="social-media-icon-item icon--<?php echo $key; ?>">
                                <a href="<?php echo $socialIcon['url']; ?>" class="social-media-icon-link link-icon--<?php echo $key; ?><?php echo ' '.$bgColor; ?>" target="_blank" title="<?php echo $socialIcon['name']; ?>">
                                    <span class="<?php echo $socialIcon['icon']; ?> apla-icons"></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
                <span>
                    <script type="text/javascript">
                        <?php if((bool)$no_bg) : ?>
                            if (document.querySelector('#bottom-bar')) {
                                document.querySelector('#bottom-bar').classList.add('socialmediaicons--nobg');
                            }
                        <?php endif; ?>
                    </script>
                </span>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * List social icons array
         *
         * @return array
         */
        public function socialIconsArray() : array
        {
            return array(
                'facebook'  => array(
                    'name'  => 'Facebook',
                    'icon'  => 'remixicons-facebook-circle-fill',
                    'url'   => $this->options->has('facebook_link') ? $this->options->facebook_link : '',
                ),
                'twitter'  => array(
                    'name'  => 'Twitter',
                    'icon'  => 'remixicons-twitter-x-line',
                    'url'   => $this->options->has('twitter_link') ? $this->options->twitter_link : '',
                ),
                'instagram'  => array(
                    'name'  => 'Instagram',
                    'icon'  => 'remixicons-instagram-line',
                    'url'   => $this->options->has('instagram_link') ? $this->options->instagram_link : '',
                ),
                'pinterest'  => array(
                    'name'  => 'Pinterest',
                    'icon'  => 'remixicons-pinterest-fill',
                    'url'   => $this->options->has('pinterest_link') ? $this->options->pinterest_link : '',
                ),
                'linkedin'  => array(
                    'name'  => 'LinkedIn',
                    'icon'  => 'remixicons-linkedin-box-fill',
                    'url'   => $this->options->has('linkedin_link') ? $this->options->linkedin_link : '',
                ),
                'youtube'  => array(
                    'name'  => 'YouTube',
                    'icon'  => 'remixicons-youtube-fill',
                    'url'   => $this->options->has('youtube_link') ? $this->options->youtube_link : '',
                ),
                'googleplus'  => array(
                    'name'  => 'Google Plus',
                    'icon'  => 'remixicons-google-fill',
                    'url'   => $this->options->has('google_plus_link') ? $this->options->google_plus_link : '',
                ),
                'whatsapp'  => array(
                    'name'  => 'WhatsApp',
                    'icon'  => 'remixicons-whatsapp-fill',
                    'url'   => $this->options->has('whatsapp_link') ? $this->options->whatsapp_link : '',
                ),
                'tiktok'  => array(
                    'name'  => 'TikTok',
                    'icon'  => 'remixicons-tiktok-fill',
                    'url'   => $this->options->has('tiktok_link') ? $this->options->tiktok_link : '',
                ),
            );
        }

    }

}

new AplaSocialIconShortcode;
