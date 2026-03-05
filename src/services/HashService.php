<?php

namespace Uploader\services;

class HashService
{
    public function generate($file)
    {
        return hash_file('sha256',$file);
    }
}