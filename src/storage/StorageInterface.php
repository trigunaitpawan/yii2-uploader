<?php

namespace Uploader\storage;

interface StorageInterface
{
    public function upload($tmp,$path);
}