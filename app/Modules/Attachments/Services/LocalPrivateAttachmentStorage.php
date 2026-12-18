<?php

namespace App\Modules\Attachments\Services;

use App\Modules\Attachments\Contracts\AttachmentStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LocalPrivateAttachmentStorage implements AttachmentStorageInterface
{
    private const DISK = 'local';

    public function store(UploadedFile $file, string $directory = 'attachments'): array
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $storedName = Str::uuid()->toString().'.'.$extension;
        $storagePath = $file->storeAs($directory, $storedName, self::DISK);
        $checksum = hash_file('sha256', $file->getRealPath());

        return [
            'disk' => self::DISK,
            'storage_path' => $storagePath,
            'stored_name' => $storedName,
            'checksum_sha256' => $checksum,
        ];
    }

    public function download(string $disk, string $storagePath, string $originalName, string $mimeType): StreamedResponse
    {
        abort_unless(Storage::disk($disk)->exists($storagePath), 404, 'Attachment file not found.');

        return Storage::disk($disk)->download($storagePath, $originalName, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function delete(string $disk, string $storagePath): void
    {
        if (Storage::disk($disk)->exists($storagePath)) {
            Storage::disk($disk)->delete($storagePath);
        }
    }
}
