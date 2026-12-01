<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class PopupMediaStorage
{
    public function store(UploadedFile $file): string
    {
        $path = $file->store('uploads', 'r2');

        if (!$path) {
            throw new \RuntimeException('Unable to store the popup media on R2.');
        }

        return $path;
    }
}
