<?php

namespace Upload\contract;
use interfaces\DataLoad;
use upload\instances\contracts\FileBootstrapper;
use upload\instances\contracts\ImageBootstrapper;

interface Bootstrapper
{
    public function getImageUploadInstance(array $file): DataLoad & ImageBootstrapper;
    public function getFileUploadInstance(string $file): DataLoad & FileBootstrapper;
}
