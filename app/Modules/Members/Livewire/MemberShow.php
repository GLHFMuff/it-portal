<?php

namespace App\Modules\Members\Livewire;

use App\Modules\Members\Models\MemberProfile;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Member Profile — IT Members')]
class MemberShow extends Component
{
    use AuthorizesRequests;

    public MemberProfile $member;

    public function mount(MemberProfile $member): void
    {
        $this->authorize('view', $member);
        $this->member = $member->load('user.roles');
    }

    public function render()
    {
        return view('modules.members.show');
    }
}
