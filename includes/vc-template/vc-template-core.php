<?php
/**
* @package Izzycart Function Code
**/

if ( ! defined( 'ABSPATH' ) )
	exit;

final class ICoreVCTemplateCore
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
     * @var ICoreVCTemplateCore
     */
    private static $_instance = null;

    public $vcCategory = "By Izzycart";

    private static string $vcShortcodeFolder = "vc-shortcodes";

    /**
     * Main plugin instance.
     *
     * @return ICoreVCTemplateCore
     */
    public static function instance()
    {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
            self::register();
        }
        return self::$_instance;
    }

    /**
     * Require all Shortcode files in vc-shortcode folder
     *
     * @return void
     */
    public static function register() : void
    {
        self::$_instance->path = trailingslashit( dirname(__FILE__) );

        $shortcodeDir = self::$vcShortcodeFolder;

        $paramsFiles = array_diff( scandir( self::$_instance->path . 'params' ), array('..', '.'));
        self::$_instance->requireAllInDirectory($paramsFiles, 'params');

        require_once __DIR__ . "/{$shortcodeDir}/ICoreShortcodeHelper.php";
        require_once __DIR__ . "/{$shortcodeDir}/ICoreWPBakeryParamBuilder.php";
        require_once __DIR__ . "/{$shortcodeDir}/ICoreWPBakeryShortcode.php";
        require_once __DIR__ . "/{$shortcodeDir}/ICoreWPBakeryShortCodesContainer.php";

        $vcShortcodesFiles = array_diff(
            scandir( __DIR__ . "/{$shortcodeDir}" ),
            array(
                '..',
                '.',
                'index.php',
                'HillstarVCBase.php',
                '.deprecated',
                'ICoreShortcodeHelper.php',
                'ICoreWPBakeryShortcode.php'
            )
        );

        foreach ($vcShortcodesFiles as $shortodeFile) {
            $filename = __DIR__ . "/{$shortcodeDir}/{$shortodeFile}";
            $extension = pathinfo($filename, PATHINFO_EXTENSION);

            if ( is_file( $filename ) ) {
                if ( strtolower($extension) === 'php' ) {
                    require_once $filename;
                }
            } else {

                if ( is_dir($filename) ) {
                    $directorInitFile = "{$filename}/init.php";
                    $directorInitFileExt = pathinfo($directorInitFile, PATHINFO_EXTENSION);

                    if (
                        is_file($directorInitFile) &&
                        strtolower($directorInitFileExt) === 'php'
                    ) {
                        require_once $directorInitFile;
                    }
                }
            }
        }
    }

    /**
     * VC Shortcode Image Directory URL
     *
     * @return string
     */
    public function imageDir() : string
    {
        return trailingslashit( IzzycartCore()->plugin_url() . 'includes/vc-template/images' );
    }

    /**
     * Get an icon url from images directory for VC Shortcode
     *
     * @param string $image
     * @return string
     */
    public function getIconURL(string $image)
    {
        return $this->imageDir() . $image;
    }

    /**
     * Get the asset for param assets.
     *
     * @param string $file
     * @return string
     */
    public function assetForParam(string $file): string
    {
        $basePath = trailingslashit( IzzycartCore()->plugin_url() . 'includes/vc-template/assets/params' );
        return $basePath . $file;
    }

    public function furtherQuestionText()
    {
        return "Reach out to Emmanuel if you are have any further question.";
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
}


function ICoreVCTemplateCore()
{
    return ICoreVCTemplateCore::instance();
}
ICoreVCTemplateCore();
