<?php

namespace Upload;
use Verot\Upload\Upload;

class ImageUpload extends Upload
{
    protected string $errorMessage;
    public final function setAttributes(string $name, $convertToFormat, $minWidth = 400, $minHeight = 400): bool
    {
        $this->file_new_name_body = $name;
        $this->image_convert = $convertToFormat;
        $this->image_min_width = $minWidth;
        $this->image_min_height = $minHeight;

        return true;
    }

    public final function moveImageToCatalog(string $dirname): bool
    {
        $path = PUBLIC_DIR . "images/catalog/$dirname";
        $this->process($path);

        if ($this->processed) {
            return true;
        } else {
            $this->errorMessage = $this->error;
            return false;
        }
    }
}
