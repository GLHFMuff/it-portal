<?php

namespace App\Modules\Attachments\Contracts;

use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

interface AttachmentStorageInterface
{
    /**
     * Store an uploaded file and return [disk, storage_path, stored_name, checksum_sha256].
     */
    public function store(UploadedFile $file, string $directory = 'attachments'): array;

    public function download(string $disk, string $storagePath, string $originalName, string $mimeType): StreamedResponse;

    public function delete(string $disk, string $storagePath): void;
}
