<?php

namespace App\Modules\Assignments\Livewire;

use App\Modules\Assignments\Models\Assignment;
use App\Modules\Assignments\Services\AssignmentService;
use App\Modules\Attachments\Services\AttachmentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Assignment Details — IT Operations Portal')]
class AssignmentShow extends Component
{
    use AuthorizesRequests, WithFileUploads;

    public Assignment $assignment;
    public string $newStatus = '';
    public string $commentBody = '';
    public $uploadFile = null;

    public function mount(Assignment $assignment): void
    {
        $this->authorize('view', $assignment);
        $this->assignment = $assignment;
        $this->newStatus = $assignment->status;
    }

    public function updateStatus(AssignmentService $service): void
    {
        $this->authorize('update', $this->assignment);
        $this->validate(['newStatus' => ['required', 'in:'.implode(',', Assignment::STATUSES)]]);

        $service->updateStatus($this->assignment, $this->newStatus, auth()->user());
        session()->flash('success', 'Status updated.');
    }

    public function addComment(AssignmentService $service): void
    {
        $this->authorize('view', $this->assignment);
        $this->validate(['commentBody' => ['required', 'string', 'min:2', 'max:2000']]);

        $service->addComment($this->assignment, $this->commentBody, auth()->user());
        $this->commentBody = '';
        session()->flash('success', 'Comment added.');
    }

    public function uploadAttachment(AttachmentService $service): void
    {
        $this->authorize('view', $this->assignment);
        abort_unless(auth()->user()->can('attachments.upload'), 403);

        $this->validate([
            'uploadFile' => [
                'required',
                'file',
                'max:25600',
                'mimes:'.implode(',', AttachmentService::ALLOWED_EXTENSIONS),
            ],
        ]);

        $service->upload($this->assignment, $this->uploadFile, auth()->user());
        $this->uploadFile = null;
        session()->flash('success', 'Attachment uploaded.');
    }

    public function render()
    {
        $this->assignment->load([
            'creator:id,name',
            'assignees:id,full_name,employee_id',
            'physicalServers:id,hostname,asset_code,deleted_at',
            'virtualMachines.physicalServer:id,hostname,deleted_at',
            'comments.author:id,name',
            'attachments.uploader:id,name',
        ]);

        return view('modules.assignments.show');
    }
}
