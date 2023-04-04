<?php

namespace Upload\contract;
use interfaces\DataLoad;
use upload\instances\contracts\FileBootstrapper;
use upload\instances\contracts\ImageBootstrapper;
use Verot\Upload\Upload;

interface Bootstrapper
{
    public function getImageUploadInstance(array $file): DataLoad & ImageBootstrapper & Upload;
    public function getFileUploadInstance(string $file): DataLoad & FileBootstrapper;
}
