<?php

namespace Upload;
use Upload\contract\IUpload;

class Upload implements IUpload
{
    public final function getImageUploadInstance(array $file): ImageUpload
    {
        return new ImageUpload($file, 'ru_RU');
    }

    public final function getFileUploadInstance(string $file): FileUpload
    {
        return new FileUpload($file);
    }
}
