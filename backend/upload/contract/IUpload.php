<?php

namespace Upload\contract;
use Upload\FileUpload;
use Upload\ImageUpload;

interface IUpload
{
    public function getImageUploadInstance(array $file): ImageUpload;
    public function getFileUploadInstance(string $file): FileUpload;
}
