<?php

namespace App\Modules\Attachments\Services;

use App\Models\User;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use App\Modules\Assignments\Models\Assignment;
use App\Modules\Assignments\Models\AssignmentAttachment;
use App\Modules\Attachments\Contracts\AttachmentStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentService
{
    public const ALLOWED_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'txt', 'md', 'log',
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'zip',
    ];

    public function __construct(
        private readonly AttachmentStorageInterface $storage,
        private readonly ActivityLogger $logger
    ) {}

    public function upload(Assignment $assignment, UploadedFile $file, User $actor): AssignmentAttachment
    {
        $stored = $this->storage->store($file, 'attachments/'.$assignment->id);

        return DB::transaction(function () use ($assignment, $file, $actor, $stored): AssignmentAttachment {
            $attachment = AssignmentAttachment::create([
                'assignment_id' => $assignment->id,
                'uploaded_by' => $actor->id,
                'original_name' => $file->getClientOriginalName(),
                'stored_name' => $stored['stored_name'],
                'disk' => $stored['disk'],
                'storage_path' => $stored['storage_path'],
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'extension' => strtolower($file->getClientOriginalExtension() ?: 'bin'),
                'size_bytes' => $file->getSize(),
                'checksum_sha256' => $stored['checksum_sha256'],
            ]);

            $this->logger->log(
                'attachments',
                'uploaded',
                "Uploaded attachment {$attachment->original_name} to assignment #{$assignment->id}",
                subject: $attachment,
                actorId: $actor->id
            );

            return $attachment;
        });
    }

    public function download(AssignmentAttachment $attachment, User $actor): StreamedResponse
    {
        $this->logger->log(
            'attachments',
            'downloaded',
            "Downloaded attachment {$attachment->original_name}",
            subject: $attachment,
            actorId: $actor->id
        );

        return $this->storage->download(
            $attachment->disk,
            $attachment->storage_path,
            $attachment->original_name,
            $attachment->mime_type
        );
    }

    public function delete(AssignmentAttachment $attachment, User $actor): void
    {
        DB::transaction(function () use ($attachment, $actor): void {
            $name = $attachment->original_name;
            $this->storage->delete($attachment->disk, $attachment->storage_path);
            $attachment->delete();

            $this->logger->log(
                'attachments',
                'deleted',
                "Deleted attachment {$name}",
                actorId: $actor->id
            );
        });
    }
}
