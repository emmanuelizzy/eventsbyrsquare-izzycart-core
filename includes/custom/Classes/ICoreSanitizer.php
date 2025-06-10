<?php

declare(strict_types=1);

if (!class_exists('ICoreSanitizer')) {

    class ICoreSanitizer
    {
        /** @var array Regex patterns for JavaScript minification */
        private const JS_PATTERNS = [
            'comments' => '/(?:(?:\/\*(?:[^*]|(?:\*+[^*\/]))*\*+\/)|(?:(?<!\:|\\\|\'|\")\/\/.*))/m',
            'whitespace' => '/\s+/',
            'unnecessary_whitespace' => '/\s*([,;{}()])\s*/',
            'multiple_semicolons' => '/;;+/',
            'unnecessary_semicolons' => '/;}/',
        ];

        /** @var array Regex patterns for CSS minification */
        private const CSS_PATTERNS = [
            'comments' => '/\/\*.*?\*\//s',
            'whitespace' => '/\s+/',
            'unnecessary_whitespace' => '/\s*([{};,:])\s*/',
            'unnecessary_semicolons' => '/;}/',
            'hex_colors' => '/([^0-9a-fA-F\#])(\#([0-9a-fA-F])\3([0-9a-fA-F])\4([0-9a-fA-F])\5)/',
        ];

        /** @var array Regex patterns for HTML minification */
        private const HTML_PATTERNS = [
            'comments' => '/<!--(?!\[if|\<!\[endif).*?-->/s',
            'whitespace' => '/\s+/',
            'unnecessary_whitespace' => '/>\s+</',
            'quote_whitespace' => '/(\"|\')\s+>/',
            'equals_whitespace' => '/=\s+(\"|\')/',
        ];

        /** @var array Default configuration options */
        private static array $config = [
            'remove_comments' => true,
            'remove_whitespace' => true,
            'aggressive_minification' => false,
            'preserve_ie_comments' => true,
            'preserve_json_scripts' => true,
            'max_input_size' => 5242880, // 5MB
            'encoding' => 'UTF-8',
        ];

        /** @var array Cache for compiled regex patterns */
        private static array $compiledPatterns = [];

        /**
         * Set configuration options
         *
         * @param array $options Configuration options to set
         * @return void
         */
        public static function setConfig(array $options): void
        {
            self::$config = array_merge(self::$config, $options);
        }

        /**
         * Validate input before processing
         *
         * @param string $input Input to validate
         * @return void
         * @throws InvalidArgumentException If input is invalid
         */
        private static function validateInput(string $input): void
        {
            if (strlen($input) > self::$config['max_input_size']) {
                throw new InvalidArgumentException(
                    sprintf('Input size exceeds maximum allowed size of %d bytes', self::$config['max_input_size'])
                );
            }
        }

        /**
         * Compile and cache regex patterns
         *
         * @param array $patterns Patterns to compile
         * @param string $key Cache key
         * @return array Compiled patterns
         */
        private static function compilePatterns(array $patterns, string $key): array
        {
            if (!isset(self::$compiledPatterns[$key])) {
                self::$compiledPatterns[$key] = array_map(function($pattern) {
                    return '/' . str_replace('/', '\/', $pattern) . '/u';
                }, $patterns);
            }
            return self::$compiledPatterns[$key];
        }

        /**
         * Generic code sanitizer
         *
         * @param string $code Input code to sanitize
         * @param array $options Optional configuration override
         * @return string Sanitized code
         * @throws InvalidArgumentException|RuntimeException
         */
        public static function sanitize_code(string $code, array $options = []): string
        {
            if (empty($code)) {
                return '';
            }

            try {
                self::validateInput($code);
                $config = array_merge(self::$config, $options);

                $search = [
                    '/(\n|^)(\x20+|\t)/',
                    '/(\n|^)\/\/(.*?)(\n|$)/',
                    '/\n/',
                    '/(\x20+|\t)/',
                    '/\>\s+\</',
                    '/(\"|\')\s+\>/',
                    '/=\s+(\"|\')/'
                ];

                $replace = [
                    "\n",
                    "\n",
                    " ",
                    " ",
                    "><",
                    "$1>",
                    "=$1"
                ];

                $result = preg_replace($search, $replace, $code);

                if ($result === null) {
                    throw new RuntimeException('Regex operation failed: ' . preg_last_error_msg());
                }

                return $result;
            } catch (Exception $e) {
                throw new RuntimeException("Failed to sanitize code: " . $e->getMessage(), 0, $e);
            }
        }

        /**
         * Minify JavaScript code
         *
         * @param string $input JavaScript code
         * @param array $options Optional configuration override
         * @return string Minified JavaScript
         * @throws InvalidArgumentException|RuntimeException
         */
        public static function sanitizeJS(string $input, array $options = []): string
        {
            if (empty($input)) {
                return '';
            }

            try {
                self::validateInput($input);
                $config = array_merge(self::$config, $options);

                // Remove comments if enabled
                if ($config['remove_comments']) {
                    $input = preg_replace(self::JS_PATTERNS['comments'], '', $input);
                    if ($input === null) {
                        throw new RuntimeException('Failed to remove comments: ' . preg_last_error_msg());
                    }
                }

                // Normalize whitespace
                $input = preg_replace(self::JS_PATTERNS['whitespace'], ' ', $input);
                if ($input === null) {
                    throw new RuntimeException('Failed to normalize whitespace: ' . preg_last_error_msg());
                }

                // Remove unnecessary whitespace
                $input = preg_replace(self::JS_PATTERNS['unnecessary_whitespace'], '$1', $input);
                if ($input === null) {
                    throw new RuntimeException('Failed to remove unnecessary whitespace: ' . preg_last_error_msg());
                }

                // Additional aggressive minification if enabled
                if ($config['aggressive_minification']) {
                    $input = preg_replace(self::JS_PATTERNS['multiple_semicolons'], ';', $input);
                    $input = preg_replace(self::JS_PATTERNS['unnecessary_semicolons'], '}', $input);
                }

                return trim($input);
            } catch (Exception $e) {
                throw new RuntimeException("Failed to sanitize JavaScript: " . $e->getMessage(), 0, $e);
            }
        }

        /**
         * Minify CSS code
         *
         * @param string $input CSS code
         * @param array $options Optional configuration override
         * @return string Minified CSS
         * @throws InvalidArgumentException|RuntimeException
         */
        public static function sanitizeCSS(string $input, array $options = []): string
        {
            if (empty($input)) {
                return '';
            }

            try {
                self::validateInput($input);
                $config = array_merge(self::$config, $options);

                // Remove comments if enabled
                if ($config['remove_comments']) {
                    $input = preg_replace(self::CSS_PATTERNS['comments'], '', $input);
                    if ($input === null) {
                        throw new RuntimeException('Failed to remove comments: ' . preg_last_error_msg());
                    }
                }

                // Normalize whitespace
                $input = preg_replace(self::CSS_PATTERNS['whitespace'], ' ', $input);
                if ($input === null) {
                    throw new RuntimeException('Failed to normalize whitespace: ' . preg_last_error_msg());
                }

                // Remove unnecessary whitespace
                $input = preg_replace(self::CSS_PATTERNS['unnecessary_whitespace'], '$1', $input);
                if ($input === null) {
                    throw new RuntimeException('Failed to remove unnecessary whitespace: ' . preg_last_error_msg());
                }

                // Additional aggressive minification if enabled
                if ($config['aggressive_minification']) {
                    $input = preg_replace(self::CSS_PATTERNS['unnecessary_semicolons'], '}', $input);
                    $input = preg_replace(self::CSS_PATTERNS['hex_colors'], '$1#$3$4$5', $input);
                }

                return trim($input);
            } catch (Exception $e) {
                throw new RuntimeException("Failed to sanitize CSS: " . $e->getMessage(), 0, $e);
            }
        }

        /**
         * Minify HTML code
         *
         * @param string $input HTML code
         * @param array $options Optional configuration override
         * @return string Minified HTML
         * @throws InvalidArgumentException|RuntimeException
         */
        public static function sanitizeHTML(string $input, array $options = []): string
        {
            if (empty($input)) {
                return '';
            }

            try {
                self::validateInput($input);
                $config = array_merge(self::$config, $options);

                // Use DOMDocument for safer HTML parsing
                $dom = new DOMDocument();
                libxml_use_internal_errors(true);
                $dom->loadHTML($input, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

                // Process script tags
                $scripts = $dom->getElementsByTagName('script');
                foreach ($scripts as $script) {
                    $type = $script->getAttribute('type');
                    if ($type === 'application/json' && $config['preserve_json_scripts']) {
                        continue;
                    }
                    $content = $script->textContent;
                    $script->textContent = self::sanitizeJS($content);
                }

                // Process style tags
                $styles = $dom->getElementsByTagName('style');
                foreach ($styles as $style) {
                    $content = $style->textContent;
                    $style->textContent = self::sanitizeCSS($content);
                }

                $html = $dom->saveHTML();
                if ($html === false) {
                    throw new RuntimeException('Failed to save HTML document');
                }

                // Remove comments if enabled (except IE conditionals if preserved)
                if ($config['remove_comments']) {
                    $pattern = $config['preserve_ie_comments'] ?
                        '/<!--(?!\[if|\<!\[endif).*?-->/s' :
                        '/<!--.*?-->/s';
                    $html = preg_replace($pattern, '', $html);
                    if ($html === null) {
                        throw new RuntimeException('Failed to remove comments: ' . preg_last_error_msg());
                    }
                }

                // Remove unnecessary whitespace
                $html = preg_replace(self::HTML_PATTERNS['unnecessary_whitespace'], '><', $html);
                if ($html === null) {
                    throw new RuntimeException('Failed to remove unnecessary whitespace: ' . preg_last_error_msg());
                }

                return trim($html);
            } catch (Exception $e) {
                throw new RuntimeException("Failed to sanitize HTML: " . $e->getMessage(), 0, $e);
            }
        }
    }
}