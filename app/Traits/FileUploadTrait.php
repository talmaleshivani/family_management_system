<?php

namespace App\Traits;

use Illuminate\Support\Facades\File;

trait FileUploadTrait
{
    public function uploadFile($file, $folder, $fileName = null)
    {
        if (!$file) {
            return null;
        }

        $destinationPath = public_path($folder);

        // Create folder if not exists
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        // Extension
        $extension = $file->getClientOriginalExtension();

        // File name
        if (!$fileName) {
            $fileName = time();
        }

        $finalName = $fileName . '.' . $extension;

        // Move file
        $file->move($destinationPath, $finalName);

        // ✅ ONLY return file name
        return $finalName;
    }
}