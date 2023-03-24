<?php

namespace ImageUpload;

use Verot\Upload\Upload;

class ImageUpload extends Upload
{
    final public function setAttributes(string $name): bool
    {
        $this->file_new_name_body = $name;
        $this->image_convert = 'webp';
        $this->image_max_width = 800;
        $this->image_max_height = 800;
        $this->image_min_width = 250;
        $this->image_min_height = 250;

        return true;
    }

    final public function moveImageToCatalog(string $dirname): bool
    {
        $path = PUBLIC_DIR . "/images/catalog/$dirname/";
        $this->process($path);

        return true;
    }
}
