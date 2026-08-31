<?php
/**
* @package Izzycart Function Code
**/

use Symfony\Component\VarDumper\VarDumper;

if ( ! defined( 'ABSPATH' ) )
    exit;


/**********************************************
********ADD YOUR CUSTOM CODE BELOW*************
**********************************************/

if ( ! class_exists('ICoreCustomCode')  ) {

    class ICoreCustomCode
    {
        /**
         * Path to this file with trailing slash
         *
         * @var string
         */
        private $path;

        /**
		 * The single instance of the class.
		 *
		 * @var ICoreCustomCode
		 */
		private static $_instance = null;

		/**
		 * Main plugin instance.
		 *
		 * @return ICoreCustomCode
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
            $this->path = trailingslashit( dirname(__FILE__) );

            add_action('wp_head', array($this, 'addHeaderScriptsToHeader'));
            add_action('wp_body_open', array($this, 'addScriptToBody'));
            add_action('wp_footer', array($this, 'addFooterScriptsToFooter'));

            add_action('init', array($this, 'register_menus'));
            add_filter( 'body_class', array($this, 'remove_body_classes'), 99, 2 );
            add_filter( 'body_class', array($this, 'add_body_classes') );

            add_action( 'admin_enqueue_scripts', array($this, 'ds_admin_theme_style') );
            add_action( 'login_enqueue_scripts', array($this, 'ds_admin_theme_style') );

            add_filter( 'bsf_product_activation_notice_6892199', array($this, 'disable_uavc'), 10, 1);

            // Disables the block editor from managing widgets in the Gutenberg plugin.
            add_filter( 'gutenberg_use_widgets_block_editor', '__return_false', 100 );

            // Disables the block editor from managing widgets. renamed from wp_use_widgets_block_editor
            add_filter( 'use_widgets_block_editor', '__return_false' );

            // Require all Classes and Shortcode Files
            $this->init_files();

            // Override Default Theme and Wordpress core Bahvaiours
            $this->overrideThemeAndWordpressCore();
        }

        public function addHeaderScriptsToHeader()
        {
            $scripts = ICoreConfig()->headerScripts();
            if (!empty($scripts)) {
                echo $scripts;
            }
        }

        public function addScriptToBody()
        {
            $scripts = ICoreConfig()->bodyScripts();
            if (!empty($scripts)) {
                echo $scripts;
            }
        }

        public function addFooterScriptsToFooter()
        {
            $scripts = ICoreConfig()->footerScripts();
            if (!empty($scripts)) {
                echo $scripts;
            }
        }

        /**
         * Require all necessary Files
         *
         * @return void
         */
        private function init_files()
        {
            require_once $this->path . 'Support/Collection/init.php';
            require_once $this->path . 'Support/String/init.php';

            require_once $this->path . 'CustomPostTypes/Reuseables/cpt-init.php';
            // require_once $this->path . 'Routing/ICoreRouter.php';

            $shortcodesFiles = array_diff( scandir( $this->path . 'Shortcodes' ), array('..', '.'));
            $classesFiles = array_diff( scandir( $this->path . 'Classes' ), array('..', '.'));
            $widgetsFiles = array_diff( scandir( $this->path . 'Widgets' ), array('..', '.'));

            $this->requireAllInDirectory($classesFiles, 'Classes');
            $this->requireAllInDirectory($widgetsFiles, 'Widgets');
            $this->requireAllInDirectory($shortcodesFiles, 'Shortcodes');
        }

        /**
         * Loop through all files in a directory and require them if file is PHP
         *
         * @param array $dirFiles
         * @param string $folderName
         * @return void
         */
        private function requireAllInDirectory(array $dirFiles, string $folderName)
        {
            foreach ($dirFiles as $file) {
                $filename = $this->path . "{$folderName}/{$file}";
                $extension = pathinfo($filename, PATHINFO_EXTENSION);

                $fileCheck = "{$folderName}/{$file}";

                if ( is_file( $filename ) && $fileCheck !== "{$folderName}/index.php" ) {
                    if ( strtolower($extension) === 'php' ) {
                        require_once $filename;
                    }
                }
            }
        }

        /**
        * Blacklist Body Classes
        *
        * @param  array $wp_classes
        * @return array
        */
        public function remove_body_classes($wp_classes)
        {
            // The classes you wish to remove
            $blacklist[] = 'the7-core-ver-'.The7PT()->version();
            $blacklist[] = 'sendmunk-core-ver-'.The7PT()->version();

            $blacklist[] = 'js-comp-ver-'.WPB_VC_VERSION;
            if ( defined('WPB_VC_VERSION') ) {
            }

            if (defined('THE7_VERSION')) {
                $blacklist[] = 'the7-ver-' . THE7_VERSION;
            }
            // Remove classes from array
            $wp_classes = array_diff( $wp_classes, $blacklist );
            // Return modified body class array
            return $wp_classes;
        }


        /**
        * Add Body Classes
        *
        * @param  array $classes
        * @return array
        */
        public function add_body_classes($classes)
        {
            global $post;

            $classes[] = 'eventsbyrsquare-body-layout';
            $classes[] = 'izzycart-page';
            $classes[] = 'eventsbyrsquare';
            $classes[] = 'web-by-izzycart';

            return $classes;
        }


        /**
         * Register Menu Locations
         *
         * @return void
         */
        public function register_menus()
        {
            register_nav_menu( 'lang_switcher', __('Language Switcher', 'eventsbyrsquare-core') );
        }

        /**
         * Hide all notices by default and let JS enable them accordingly
         * This is to disable UAVC nag completely
         *
         * @return void
         */
        public function ds_admin_theme_style()
        {
            ob_start();
            ?>
            <style>
                .notice {display: none;}
            </style>
            <?php
            echo ob_get_clean();
        }

        /**
         * Disable Ultimate Addon for Visual Composer Nag Message
         *
         * @param string $message
         * @return string
         */
        public function disable_uavc($message)
        {
            $message = 'sendmunk_clear_notice';
            return $message;
        }

        /**
         * Override default wordpress and theme behaviour
         *
         * @return void
         */
        public function overrideThemeAndWordpressCore()
        {
            OverrideThemeAndWordpressCore::instance();
        }

    }

}

function ICoreCustomCode() {
	return ICoreCustomCode::instance();
}

ICoreCustomCode();

function dump($content) {
    return VarDumper::dump($content);
}

function dd($content) {
    dump($content);
    die();
}

// Allow SVG
add_filter( 'wp_check_filetype_and_ext', function($data, $file, $filename, $mimes) {
    global $wp_version;
    if ( $wp_version !== '4.7.1' ) {
       return $data;
    }

    $filetype = wp_check_filetype( $filename, $mimes );

    return [
        'ext'             => $filetype['ext'],
        'type'            => $filetype['type'],
        'proper_filename' => $data['proper_filename']
    ];

}, 10, 4 );

function cc_mime_types( $mimes ){
    if ( ! current_user_can( 'manage_options' ) ) {
        return $mimes;
    }

    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'cc_mime_types', 11 );

function fix_svg() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    echo '<style type="text/css">
          .attachment-266x266, .thumbnail img {
               width: 100% !important;
               height: auto !important;
          }
          </style>';
}
add_action( 'admin_head', 'fix_svg' );