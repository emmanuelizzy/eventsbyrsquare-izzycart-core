<?php

/**
 * Reposition an array element by its index.
 *
 * @param array $array The array being reordered.
 * @param int   $fromIndex The index of the element you want to reposition.
 * @param int   $toIndex The position in the array you want to move the element to. (0 is first)
 *
 * @throws \Exception
 */
function repositionArrayElement(array &$array, int $fromIndex, int $toIndex)
{
    // Check if fromIndex exists
    if (!array_key_exists($fromIndex, $array)) {
        throw new \Exception("The index {$fromIndex} cannot be found in the given array.");
    }

    // Check if toIndex is within bounds
    if ($toIndex < 0 || $toIndex >= count($array)) {
        throw new \Exception("The target index {$toIndex} is out of bounds.");
    }

    // Reposition the element
    $element = array_splice($array, $fromIndex, 1);
    array_splice($array, $toIndex, 0, $element);

    return $array;
}

if (! function_exists('icore_value')) {
    /**
     * Return the default value of the given value.
     *
     * @param  mixed  $value
     * @param  mixed  ...$args
     * @return mixed
     */
    function icore_value($value, ...$args)
    {
        return $value instanceof Closure ? $value(...$args) : $value;
    }
}

/**
 * Generate a URL friendly "slug" from a given string.
 *
 * @param  string  $title
 * @param  string  $separator
 * @param  string|null  $language
 * @return string
 */
function icore_slug($title, $separator = '-', $language = 'en')
{
    // Convert all dashes/underscores into separator
    $flip = $separator === '-' ? '_' : '-';

    $title = preg_replace('!['.preg_quote($flip).']+!u', $separator, $title);

    // Replace @ with the word 'at'
    $title = str_replace('@', $separator.'at'.$separator, $title);

    // Remove all characters that are not the separator, letters, numbers, or whitespace.
    $title = preg_replace('![^'.preg_quote($separator).'\pL\pN\s]+!u', '', strtolower($title));

    // Replace all separator characters and whitespace by a single separator
    $title = preg_replace('!['.preg_quote($separator).'\s]+!u', $separator, $title);

    return trim($title, $separator);
}

if ( !function_exists('ic_encrypt') ) {
    /**
     * Encrypt a data
     *
     * @param mixed $data
     * @return string
     */
    function ic_encrypt($data) {
        return ICEncrypter::make()->encrypt($data);
    }
}

if (!function_exists('ic_decrypt') ) {
    /**
     * Decrypt a string
     *
     * @param string $data
     * @return mixed
     */
    function ic_decrypt($data) {
        return ICEncrypter::make()->decrypt($data);
    }

}

if (!function_exists('write_log')) {

    function write_log($log) {
        if (true === WP_DEBUG) {
            if (is_array($log) || is_object($log)) {
                error_log(print_r($log, true));
            } else {
                error_log($log);
            }
        }
    }

}

function emailTemplatePath($template) {
    return IzzycartCore()->plugin_path() . "includes/custom/Email/{$template}.php";
}

function getEmailTemplate() {
    $template = emailTemplatePath('WPCF7EmailTemplate');
    if ( !file_exists( $template )) {
        return '[izzycart-core-wpcf7-content-spot]';
    }

    ob_start();

    include( $template );

    $content = ob_get_clean();
    return $content;
}

if (!function_exists('abort404') ) {
    /**
     * Get the site domain name
     *
     * @return string
     */
    function abort404() {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();

        include(get_query_template('404'));
        exit();
    }

}