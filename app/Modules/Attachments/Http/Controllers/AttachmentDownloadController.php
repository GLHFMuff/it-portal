<?php

namespace App\Modules\Attachments\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Assignments\Models\AssignmentAttachment;
use App\Modules\Attachments\Services\AttachmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentDownloadController extends Controller
{
    public function __invoke(
        Request $request,
        AssignmentAttachment $attachment,
        AttachmentService $service
    ): StreamedResponse {
        $user = $request->user();
        abort_unless($user->can('attachments.download'), 403);
        Gate::authorize('view', $attachment->assignment);

        return $service->download($attachment, $user);
    }
}
