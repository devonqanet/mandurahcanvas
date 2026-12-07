<?php

namespace App\Helpers;

class Userhelper
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function imageuploadHelper($file, $path = '')
    {
        // Validate uploaded file
        if (!$file instanceof \Illuminate\Http\UploadedFile) {
            throw new \InvalidArgumentException('Invalid uploaded file.');
        }

        if (!$file->isValid()) {
            throw new \Exception('File upload failed.');
        }

        $tempPath = $file->getRealPath();
        
        // Check actual image data instead of trusting client extension
        $imageInfo = @getimagesize($tempPath);
        if ($imageInfo === false) {
            throw new \Exception('The uploaded file is not a valid image.');
        }
        
        // Map IMAGETYPE constants to extensions
        $allowedTypes = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG  => 'png',
            IMAGETYPE_WEBP => 'webp',
        ];
        
        $detectedType = $imageInfo[2];
        if (!array_key_exists($detectedType, $allowedTypes)) {
            throw new \Exception('Only JPG, PNG, and WEBP image types are allowed.');
        }
        
        $extension = $allowedTypes[$detectedType];
        
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); 
        $name = date("Y-m-d") . "-" . rand(100, 999) . "-" . preg_replace('/[^A-Za-z0-9\-]/', '', $originalName);
        $filename = $name . '.' . $extension;
        
        $destinationDirectory = public_path("images/" . $path . "/");
        if (!file_exists($destinationDirectory)) {
            mkdir($destinationDirectory, 0755, true);
        }
        
        $destinationPath = $destinationDirectory . $filename;
        
        self::compressImage($tempPath, $destinationPath, $extension);
    
        return $filename;
    }

    private static function compressImage($sourcePath, $destinationPath, $extension)
    {
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $image = imagecreatefromjpeg($sourcePath);
                // Quality 82 is the industry sweet spot: visually indistinguishable from 100% but drastically smaller file size
                $result = imagejpeg($image, $destinationPath, 82);
                imagedestroy($image);
                return $result;
    
            case 'png':
                $image = imagecreatefrompng($sourcePath);
                imagealphablending($image, false);
                imagesavealpha($image, true);
                
                // Level 6 provides maximum safe lossless compression without heavy CPU spikes
                $result = imagepng($image, $destinationPath, 6);
                imagedestroy($image);
                return $result;
    
            case 'webp':
                $image = imagecreatefromwebp($sourcePath);
                // WebP natively handles high compression efficiently at quality 80
                $result = imagewebp($image, $destinationPath, 80);
                imagedestroy($image);
                return $result;
    
            default:
                return copy($sourcePath, $destinationPath);
        }
    }
}
