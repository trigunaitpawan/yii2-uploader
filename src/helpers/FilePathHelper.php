<?php

namespace Uploader\helpers;

class FilePathHelper
{
    public static function generate($hash,$ext,$folder)
    {
        $f1 = substr($hash,0,2);
        $f2 = substr($hash,2,2);

        return "$folder/$f1/$f2/$hash.$ext";
    }
}