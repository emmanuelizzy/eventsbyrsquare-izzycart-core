<?php

if( ! class_exists('FeaturedImageDTO') ) {

    class FeaturedImageDTO
    {
        /** @var string $thumbnail */
        private $thumbnail;

        /** @var string $full */
        private $full;

        /**
         * Create new instance of thie DTO class.
         *
         * @param string $thumbnailUrl
         * @param string $fullImageUrl
         */
        public function __construct(string $thumbnailUrl, string $fullImageUrl)
        {
            $this->thumbnail = $thumbnailUrl;
            $this->full = $fullImageUrl;
        }

        /**
         * Make new instance of thie DTO class.
         *
         * @param string $thumbnailUrl
         * @param string $fullImageUrl
         * @return FeaturedImageDTO
         */
        public static function make(string $thumbnailUrl, string $fullImageUrl): FeaturedImageDTO
        {
            return new static($thumbnailUrl, $fullImageUrl);
        }

        /**
         * Create a new instance of this DTO from Post ID.
         *
         * @param integer $postId
         * @return FeaturedImageDTO
         */
        public static function createFromPostId(int $postId): FeaturedImageDTO
        {
            $thumbnailId = get_post_thumbnail_id($postId);

            if ($thumbnailId) {
                return self::make(
                    wp_get_attachment_image_src($thumbnailId, 'thumbnail')[0] ?? '',
                    wp_get_attachment_image_src($thumbnailId, 'full')[0] ?? ''
                );
            }

            return self::make('', '');
        }

        /**
         * Get the thumbmail image url.
         *
         * This returns an empty string if the image is not available
         *
         * @return string
         */
        public function getThumbnailUrl(): string
        {
            return $this->thumbnail;
        }

        /**
         * Get the full image url.
         *
         * This returns an empty string if the image is not available
         *
         * @return string
         */
        public function getFullImageUrl(): string
        {
            return $this->full;
        }
    }

}