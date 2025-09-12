<?php
/**
 * Lightweight stubs for Intervention Image used only to please static analyzers / IDEs.
 * These are defined only if the real vendor classes are not present so they are safe at runtime.
 */

namespace Intervention\Image;

if (!class_exists('\Intervention\Image\ImageManagerStatic')) {
    class ImageManagerStatic
    {
        /**
         * @param mixed $data
         * @return Image
         */
        public static function make($data)
        {
            return new Image();
        }
    }
}

if (!class_exists('\\Intervention\\Image\\ImageManager')) {
    class ImageManager
    {
        public function __construct($driver = null, $config = [])
        {
        }

        /**
         * @param mixed $data
         * @return Image
         */
        public function make($data)
        {
            return new Image($data, 0, 0);
        }
    }
}

if (!class_exists('\\Intervention\\Image\\Image')) {
    class Image
    {
        public function __construct($data = null, $w = 0, $h = 0)
        {
        }

        public function fit($width, $height)
        {
            return $this;
        }

        public function encode($format = 'jpg', $quality = 90)
        {
            return '';
        }
    }
}
