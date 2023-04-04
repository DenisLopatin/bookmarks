<?php

namespace upload\instances;
use interfaces\DataLoad;
use upload\instances\contracts\FileBootstrapper;

class FileUpload implements DataLoad, FileBootstrapper
{
    public function __construct(private string $file) {}

    public final function uploadTo(string $dirname): bool
    {
        return true;
    }
}
