<?php

namespace App\Modules\Assignments\Services;

use App\Models\User;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use App\Modules\Assignments\Models\Assignment;
use App\Modules\Assignments\Models\AssignmentComment;
use Illuminate\Support\Facades\DB;

class AssignmentService
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function create(
        array $data,
        array $assigneeIds,
        array $physicalServerIds,
        array $virtualMachineIds,
        User $actor
    ): Assignment {
        return DB::transaction(function () use ($data, $assigneeIds, $physicalServerIds, $virtualMachineIds, $actor): Assignment {
            $assignment = Assignment::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'priority' => $data['priority'] ?? 'medium',
                'status' => $data['status'] ?? 'open',
                'due_date' => ! empty($data['due_date']) ? $data['due_date'] : null,
                'created_by' => $actor->id,
                'completed_at' => ($data['status'] ?? 'open') === 'completed' ? now() : null,
            ]);

            $assignment->assignees()->sync(array_values(array_unique($assigneeIds)));
            $assignment->physicalServers()->sync(array_values(array_unique($physicalServerIds)));
            $assignment->virtualMachines()->sync(array_values(array_unique($virtualMachineIds)));

            $this->logger->log(
                'assignments',
                'created',
                "Created assignment #{$assignment->id}: {$assignment->title}",
                subject: $assignment,
                properties: [
                    'assignees' => count($assigneeIds),
                    'physical_servers' => count($physicalServerIds),
                    'virtual_machines' => count($virtualMachineIds),
                ],
                actorId: $actor->id
            );

            return $assignment;
        });
    }

    public function update(
        Assignment $assignment,
        array $data,
        array $assigneeIds,
        array $physicalServerIds,
        array $virtualMachineIds,
        User $actor
    ): Assignment {
        return DB::transaction(function () use ($assignment, $data, $assigneeIds, $physicalServerIds, $virtualMachineIds, $actor): Assignment {
            $oldStatus = $assignment->status;
            $newStatus = $data['status'] ?? $oldStatus;

            $assignment->update([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'priority' => $data['priority'] ?? $assignment->priority,
                'status' => $newStatus,
                'due_date' => ! empty($data['due_date']) ? $data['due_date'] : null,
                'completed_at' => $newStatus === 'completed' ? ($assignment->completed_at ?? now()) : null,
            ]);

            $assignment->assignees()->sync(array_values(array_unique($assigneeIds)));
            $assignment->physicalServers()->sync(array_values(array_unique($physicalServerIds)));
            $assignment->virtualMachines()->sync(array_values(array_unique($virtualMachineIds)));

            $this->logger->log(
                'assignments',
                $oldStatus !== $newStatus ? 'status_changed' : 'updated',
                "Updated assignment #{$assignment->id}: {$assignment->title}",
                subject: $assignment,
                properties: ['old_status' => $oldStatus, 'new_status' => $newStatus],
                actorId: $actor->id
            );

            return $assignment;
        });
    }

    public function updateStatus(Assignment $assignment, string $status, User $actor): Assignment
    {
        return DB::transaction(function () use ($assignment, $status, $actor): Assignment {
            $oldStatus = $assignment->status;
            $assignment->update([
                'status' => $status,
                'completed_at' => $status === 'completed' ? now() : null,
            ]);

            $this->logger->log(
                'assignments',
                'status_changed',
                "Changed assignment #{$assignment->id} status from {$oldStatus} to {$status}",
                subject: $assignment,
                properties: ['old_status' => $oldStatus, 'new_status' => $status],
                actorId: $actor->id
            );

            return $assignment;
        });
    }

    public function addComment(Assignment $assignment, string $body, User $actor): AssignmentComment
    {
        return DB::transaction(function () use ($assignment, $body, $actor): AssignmentComment {
            $comment = AssignmentComment::create([
                'assignment_id' => $assignment->id,
                'user_id' => $actor->id,
                'body' => $body,
            ]);

            $this->logger->log(
                'assignments',
                'comment_added',
                "Commented on assignment #{$assignment->id}",
                subject: $assignment,
                actorId: $actor->id
            );

            return $comment;
        });
    }

    public function delete(Assignment $assignment, User $actor): void
    {
        DB::transaction(function () use ($assignment, $actor): void {
            $title = $assignment->title;
            $assignment->delete();

            $this->logger->log(
                'assignments',
                'deleted',
                "Archived assignment #{$assignment->id}: {$title}",
                subject: $assignment,
                actorId: $actor->id
            );
        });
    }
}
