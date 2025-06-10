<?php


if( ! class_exists('ICEncrypter') ) {

    class ICEncrypter
    {
        private $key;

        private $cipher = "AES-256-CBC";

        /**
         * Create new instance of this encrypter class.
         */
        public function __construct()
        {
            if ( !defined('IC_ENCRYPTION_KEY') ) {
                throw new Exception('IC_ENCRYPTION_KEY is not defined');
            }
            $this->key = IC_ENCRYPTION_KEY;
        }

        /**
         * Make new instance of this encryper class
         *
         * @return ICEncrypter
         */
        public static function make() : ICEncrypter
        {
            return new static();
        }

        /**
         * Encrypt a data
         *
         * @param mixed $data
         * @return string
         */
        public function encryptString($data)
        {
            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cipher));
            $encrypted = openssl_encrypt($data, $this->cipher, $this->key, 0, $iv);
            $encrypted = base64_encode($iv . $encrypted);

            return $encrypted;
        }

        /**
         * Decrypt a string
         *
         * @param string $data
         * @return mixed
         */
        public function decryptString($data)
        {
            $data = base64_decode($data);
            $iv_length = openssl_cipher_iv_length($this->cipher);
            $iv = substr($data, 0, $iv_length);
            $data = substr($data, $iv_length);

            $decrypted = openssl_decrypt($data, $this->cipher, $this->key, 0, $iv);
            return $decrypted;
        }

        /**
         * Encrypt a data
         *
         * @param mixed $data
         * @return string
         */
        public function encrypt($data)
        {
            return $this->encryptString($data);
        }

        /**
         * Decrypt a string
         *
         * @param string $data
         * @return mixed
         */
        public function decrypt($data)
        {
            return $this->decryptString($data);
        }
    }

}