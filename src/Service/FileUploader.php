<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Stocke les fichiers envoyés HORS du dossier public (var/uploads/<dossier>),
 * sous un nom aléatoire : impossible de les exécuter ou de deviner leur URL.
 */
final class FileUploader
{
    public function __construct(private readonly string $uploadDir)
    {
    }

    /** @return array{0: string, 1: string} [nom stocké, nom d'origine nettoyé] */
    public function upload(UploadedFile $file, string $folder): array
    {
        $extension = $file->guessExtension() ?: 'bin';
        $storedName = bin2hex(random_bytes(16)).'.'.$extension;
        $file->move($this->getDir($folder), $storedName);

        $original = preg_replace('/[^A-Za-z0-9._\-]/', '_', $file->getClientOriginalName()) ?: 'fichier.'.$extension;

        return [$storedName, mb_substr($original, 0, 200)];
    }

    public function getPath(string $folder, string $storedName): string
    {
        // basename() empêche toute traversée de répertoire (../)
        return $this->getDir($folder).'/'.basename($storedName);
    }

    public function remove(string $folder, ?string $storedName): void
    {
        if ($storedName && is_file($path = $this->getPath($folder, $storedName))) {
            unlink($path);
        }
    }

    public function getDir(string $folder): string
    {
        $dir = $this->uploadDir.'/'.basename($folder);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        return $dir;
    }
}
