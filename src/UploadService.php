<?php

namespace Uploader;

use Uploader\helpers\FilePathHelper;
use Uploader\services\HashService;
use Uploader\storage\LocalStorage;

class UploadService
{
    public function upload($file,$folder)
    {
        $hash = (new HashService())->generate($file->tempName);

        $path = FilePathHelper::generate($hash,$file->extension,$folder);

        $driver = new LocalStorage();

        $driver->upload($file->tempName,$path);

        return $path;
    }
}