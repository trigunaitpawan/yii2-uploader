<?php

namespace Uploader\storage;

use Yii;

class LocalStorage implements StorageInterface
{
    public function upload($tmp,$path)
    {
        $base = Yii::getAlias('@app/storage/uploads/');

        $full = $base.$path;

        $dir = dirname($full);

        if(!is_dir($dir)){
            mkdir($dir,0777,true);
        }

        move_uploaded_file($tmp,$full);
    }
}