<?php

namespace Upload;
use Interfaces\DataLoad;
use Upload\instances\FileUpload;
use Upload\instances\ImageUpload;
use Upload\contract\Bootstrapper;
use Upload\instances\contracts\FileBootstrapper;
use Upload\instances\contracts\ImageBootstrapper;
use Verot\Upload\Upload as VerotUpload;

class Upload implements Bootstrapper
{
    public final function getImageUploadInstance(array $file): DataLoad & ImageBootstrapper & VerotUpload
    {
        return new ImageUpload($file, 'ru_RU');
    }

    public final function getFileUploadInstance(string $file): DataLoad & FileBootstrapper
    {
        return new FileUpload($file);
    }
}
