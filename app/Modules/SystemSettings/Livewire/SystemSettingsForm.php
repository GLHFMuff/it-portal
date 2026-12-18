<?php

namespace App\Modules\SystemSettings\Livewire;

use App\Modules\SystemSettings\Services\SettingsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('System Settings — IT Operations Portal')]
class SystemSettingsForm extends Component
{
    public string $portalName = '';
    public string $organization = '';
    public string $timezone = 'UTC';
    public int $maxAttachmentSizeMb = 25;

    public function mount(SettingsService $service): void
    {
        abort_unless(auth()->user()->can('settings.view'), 403);

        $this->portalName = (string) $service->get('portal.name', 'IT Operations Portal');
        $this->organization = (string) $service->get('portal.organization', 'Internal IT Department');
        $this->timezone = (string) $service->get('portal.timezone', 'UTC');
        $this->maxAttachmentSizeMb = (int) $service->get('attachments.max_size_mb', 25);
    }

    public function save(SettingsService $service): void
    {
        abort_unless(auth()->user()->can('settings.update'), 403);

        $this->validate([
            'portalName' => ['required', 'string', 'max:120'],
            'organization' => ['required', 'string', 'max:120'],
            'timezone' => ['required', 'string', 'max:64'],
            'maxAttachmentSizeMb' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $service->setMany([
            'portal.name' => $this->portalName,
            'portal.organization' => $this->organization,
            'portal.timezone' => $this->timezone,
            'attachments.max_size_mb' => $this->maxAttachmentSizeMb,
        ], auth()->id());

        session()->flash('success', 'System settings saved.');
    }

    public function render()
    {
        return view('modules.system-settings.index');
    }
}
