<?php
/**
*@package Izzycart Function Code
*/

if ( ! defined( 'ABSPATH' ) )
exit;


if ( ! class_exists('EnqueueScripts') ) {

    class EnqueueScripts
    {

        public $prefix = 'igxtrust';

        public $afterScripts = [];

        /**
		 * The single instance of the class.
		 *
		 * @var EnqueueScripts
		 */
		private static $_instance = null;

		/**
		 * Main plugin instance.
		 *
		 * @return EnqueueScripts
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
            // Enqueue FontAwesome
            add_action( 'wp_enqueue_scripts', array($this, 'registerFontAwesomeCss') );

            add_action( 'wp_enqueue_scripts', array($this, 'registerSlickJs') );
            add_action( 'wp_enqueue_scripts', array($this, 'registerPlyrAndWavesurfer') );
            add_action( 'wp_enqueue_scripts', array($this, 'registerICoreApp') );
            add_action( 'wp_enqueue_scripts', array($this, 'registerIziToastJS') );

            // Enqueue Global Fontend CSS
            add_action( 'wp_enqueue_scripts', array($this, 'registerGlobalFrontendCss') );

            // Dynamic Script Enqueuing for Shortcodes
            add_action( 'wp_enqueue_scripts', array($this, 'enqueueShortcodeAssetsDynamically') );

            //Admin Assets
            add_action( 'admin_enqueue_scripts', array($this, 'registerAdminCss'), PHP_INT_MAX);
            add_action( 'admin_enqueue_scripts', array($this, 'registerAdminJs') );
        }

        public function registerIziToastJS()
        {
            wp_register_style(
                "{$this->prefix}-lreToastCss",
                IzzycartCore()->plugin_url() . 'lib/toastable/css/toastable.min.css',
                array(), '1.4.0', 'all'
            );

            wp_register_script(
                "{$this->prefix}-lreToastJs",
                IzzycartCore()->plugin_url() . "lib/toastable/js/toastable.min.js",
                array('jquery'), '1.4.0', true
            );

            wp_enqueue_style( "{$this->prefix}-lreToastCss" );
            wp_enqueue_script( "{$this->prefix}-lreToastJs" );
        }

        public function registerSlickJs()
        {
            wp_register_style(
                "{$this->prefix}-slickcss",
                IzzycartCore()->plugin_url() . 'lib/slick-carousel/slick-bundle.min.css',
                array(), '1.8.1', 'all'
            );

            wp_register_script(
                "{$this->prefix}-slickjs",
                IzzycartCore()->plugin_url() . "lib/slick-carousel/slick.min.js",
                array('jquery'), '1.8.1', true
            );

            if ( is_front_page() ) {
                wp_enqueue_style( "{$this->prefix}-slickcss" );
                wp_enqueue_script( "{$this->prefix}-slickjs" );
            }
        }

        /**
         * Register Sendmunk App CSS and JS
         * @return void
         */
        public function registerICoreApp()
        {
            wp_enqueue_style(
                "{$this->prefix}-app",
                IzzycartCore()->plugin_url() . "assets/css/icore-app/icore-app{$this->assetType()}.css",
                array("{$this->prefix}-fontawesome"), '1.0.0', 'all'
            );

            $this->registerLenisAndGSAP();

            wp_enqueue_script(
                "{$this->prefix}-app-js",
                IzzycartCore()->plugin_url() . "assets/js/icore-app{$this->assetType()}.js",
                array('jquery', "{$this->prefix}_lenis-js"), '1.0.1', true
            );

            wp_localize_script("{$this->prefix}-app-js", 'iCoreAppJs', array(
                'toast_baseUrl' => IzzycartCore()->plugin_url() . 'images/toast',
                'is_mobile'     => wp_is_mobile(),
                'ajax_url'      => admin_url('admin-ajax.php')
            ));
        }

        /**
         * Register Plyr and WaveSurfer for the testimonial overlays.
         */
        public function registerPlyrAndWavesurfer()
        {
            wp_register_style(
                "{$this->prefix}-plyr-css",
                IzzycartCore()->plugin_url() . 'lib/plyr/plyr.min.css',
                [],
                '3.7.8',
                'all'
            );

            wp_register_script(
                "{$this->prefix}-plyr-js",
                IzzycartCore()->plugin_url() . 'lib/plyr/plyr.min.js',
                [],
                '3.7.8',
                true
            );

            wp_register_script(
                "{$this->prefix}-wavesurfer-js",
                IzzycartCore()->plugin_url() . 'lib/wavesurfer/wavesurfer.min.js',
                [],
                '7.12.11',
                true
            );

            wp_localize_script("{$this->prefix}-plyr-js", 'iCoreTestimonialSlider', [
                'plyrIconUrl' => IzzycartCore()->plugin_url() . 'lib/plyr/plyr.svg',
            ]);
        }

        /**
         * Register LENIS
         *
         * @return void
         */
        public function registerLenisAndGSAP()
        {
            wp_enqueue_style(
                "{$this->prefix}_lenis-css",
                IzzycartCore()->plugin_url() . 'lib/lenis/lenis.min.css',
                array(), '1.1.13', 'all'
            );

            wp_enqueue_script(
                "{$this->prefix}_gsap-js",
                IzzycartCore()->plugin_url() . "lib/gsap/gsap-combined.js",
                array(), '3.12.5', true
            );

            wp_enqueue_script(
                "{$this->prefix}_lenis-js",
                IzzycartCore()->plugin_url() . "lib/lenis/lenis.min.js",
                array(), '1.1.13', true
            );
        }

        /**
         * Register Sendmunk App CSS and JS
         * @return void
         */
        public function registerGlobalFrontendCss()
        {
            wp_enqueue_style(
                "{$this->prefix}-frontend-css",
                IzzycartCore()->plugin_url() . "assets/css/frontend-css{$this->assetType()}.css",
                array(
                    "the7-css-vars",
                    "dt-custom",
                ), '1.0.1', 'all'
            );
        }

        /**
         * Register FontAwesome CSS
         *
         * @return void
         */
        public function registerFontAwesomeCss()
        {
            wp_enqueue_style(
                "{$this->prefix}-fontawesome",
                IzzycartCore()->plugin_url() . 'lib/font-awesome/css/font-awesome.min.css',
                array(), '4.6.0', 'all'
            );
        }

        /**
         * Register Admin CSS
         * @return void
         */
        public function registerAdminCss()
        {
            wp_enqueue_style(
                "{$this->prefix}-admin-css",
                IzzycartCore()->plugin_url() . "assets/css/admincss{$this->assetType()}.css",
                array(), '1.0.1', 'all'
            );
        }

        /**
         * Register Admin JS
         * @return void
         */
        public function registerAdminJs()
        {
            wp_enqueue_script(
                "{$this->prefix}-admin-js",
                IzzycartCore()->plugin_url() . 'assets/js/admin-script.js',
                array('jquery'), false, true
            );
        }

        /**
         * Determine if to load minified asset or not based on WP_DEBUG value
         *
         * @return string
         */
        private function assetType() : string
        {
            return $this->wpDebugVal() ? '' : '.min';
        }

        /**
         * Get Wordpress Debug Value
         *
         * @return boolean
         */
        public function wpDebugVal() : bool
        {
            return defined('WP_ENV') && ( WP_ENV === 'local' ) ? true : false;
        }

        public function enqueueShortcodeAssetsDynamically()
        {
            global $post;

            if ( isset( $post ) && has_shortcode( $post->post_content, 'sendmunk_owl_carousel_container' ) ) {
                wp_enqueue_style( "{$this->prefix}-owlcarousel-css" );
                wp_enqueue_style( "{$this->prefix}-owlcarousel-theme-css" );
                wp_enqueue_script( "{$this->prefix}-owlcarousel-js" );
            }

            wp_enqueue_script( 'ultimate-vc-addons-googleapis' );
        }

        public function loadInlineScripts()
        {
            foreach ( $this->afterScripts as $scriptData ) {
                wp_add_inline_script(
                    $scriptData['afterscript'],
                    $scriptData['script'],
                    'after'
                );
            }
        }

    }

}