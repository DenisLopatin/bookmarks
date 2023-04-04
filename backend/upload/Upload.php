<?php

namespace Upload;
use interfaces\DataLoad;
use upload\instances\FileUpload;
use upload\instances\ImageUpload;
use Upload\contract\Bootstrapper;
use upload\instances\contracts\FileBootstrapper;
use upload\instances\contracts\ImageBootstrapper;

class Upload implements Bootstrapper
{
    public final function getImageUploadInstance(array $file): DataLoad & ImageBootstrapper
    {
        return new ImageUpload($file, 'ru_RU');
    }

    public final function getFileUploadInstance(string $file): DataLoad & FileBootstrapper
    {
        return new FileUpload($file);
    }
}
