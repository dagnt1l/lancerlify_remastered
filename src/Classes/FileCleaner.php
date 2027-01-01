<?php

class FileCleaner
{
    protected $thisDir;

    // Construct function
    public function __construct()
    {
        // If there's not uploads file

        $globalDir = dirname(__DIR__, 2) . '/public/uploads/';

        if (!is_dir($globalDir)) {
            umask(0);
            mkdir($globalDir, 0755, true);
        }
    }

    public function checkDir($dir)
    {
        // If there's not uploads file
        if (!is_dir($dir)) {
            umask(0);
            mkdir($dir, 0755, true);
        }
    }

    public function checkFileType($file)
    {
        // Strat using variables out of function
        global $errors;

        // Allowed Types Array
        $allowedFileTypes = [
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'bmp' => 'image/bmp',
        ];

        // Show Real File Type
        $mimedFile = mime_content_type($file['tmp_name']);

        // If The Type Not In Allowed Array
        if (!in_array($mimedFile, $allowedFileTypes)) {
            // Push the value in array
            array_push($errors, 'نوع الملف غير مسموح به');
        }
    }

    public function checkFileSize($file)
    {
        // Strat using variables out of function
        global $errors;

        // Maximum File Size
        $maximumFileSize = 5 * 1048576;

        // If File Size Greater Than Maximum File Size
        if ($file['size'] > $maximumFileSize) {
            // Push the value in array
            array_push($errors, 'حجم الملف غير مسموح به');
        }
    }

    public function uploadFile($file, $folder, $fileName)
    {
        // Strat using variables out of function
        global $errors;
        $globalDir = dirname(__DIR__, 2) . '/public/uploads/';

        // Upload Dir
        $dir = $globalDir . "$folder/$fileName";

        $this->checkDir($globalDir . $folder);

        move_uploaded_file($file['tmp_name'], $dir);

        $this->thisDir = $dir;
    }

    public function returnFileDir()
    {
        // return $this -> thisDir;
        return 'uploads/' . basename(dirname($this->thisDir)) . '/' . basename($this->thisDir);
    }
}
