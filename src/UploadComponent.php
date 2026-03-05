<?php

namespace Uploader;

use yii\base\Component;

class UploadComponent extends Component
{
    public function image($file)
    {
        return (new UploadService())->upload($file,'images');
    }

    public function document($file)
    {
        return (new UploadService())->upload($file,'documents');
    }
}