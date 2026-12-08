<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploader
{
    public function __construct(
        private string $targetDirectory,
        private SluggerInterface $slugger,
    ) {
    }

    /** Déplace le fichier dans public/uploads et renvoie son nom (à stocker en base). */
    public function upload(UploadedFile $file): string
    {
        $base = $this->slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $name = $base.'-'.uniqid().'.'.$file->guessExtension();
        $file->move($this->targetDirectory, $name);

        return $name;
    }

    public function remove(?string $filename): void
    {
        if ($filename && is_file($path = $this->targetDirectory.'/'.$filename)) {
            unlink($path);
        }
    }
}
