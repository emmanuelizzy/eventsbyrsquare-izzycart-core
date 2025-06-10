<?php

if( ! class_exists('RPayTestimonialAuthorDTO') ) {

    class RPayTestimonialAuthorDTO
    {
        /** @var FeaturedImageDTO $image */
        public $image;

        /** @var string $name */
        private $name;

        /** @var string $position */
        private $position;

        /**
         * Create new instance of this DTO class.
         *
         * @param string $name
         * @param string $position
         * @param FeaturedImageDTO $image
         */
        public function __construct(string $name, string $position, FeaturedImageDTO $image)
        {
            $this->name = $name;
            $this->position = $position;
            $this->image = $image;
        }

        /**
         * Make new instance of this DTO class.
         *
         * @param string $name
         * @param string $position
         * @param FeaturedImageDTO $image
         * @return RPayTestimonialAuthorDTO
         */
        public static function make(string $name, string $position, FeaturedImageDTO $image): RPayTestimonialAuthorDTO
        {
            return new static($name, $position, $image);
        }

        /**
         * Get Author Name
         *
         * @return string
         */
        public function getName(): string
        {
            return $this->name;
        }

        /**
         * Get Author Position
         *
         * @return string
         */
        public function getPosition(): string
        {
            return $this->position;
        }

        /**
         * Get Author Image
         *
         * @return FeaturedImageDTO
         */
        public function getImage(): FeaturedImageDTO
        {
            return $this->image;
        }
    }

}