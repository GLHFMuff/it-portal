<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('vms.index') }}" class="text-xs text-indigo-600 hover:underline">&larr; Back to Virtual Machines</a>
            <h1 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">{{ $vm->vm_name }}</h1>
            <p class="text-xs text-slate-500">
                Host:
                @if($vm->physicalServer)
                    <a href="{{ route('servers.show', $vm->physicalServer->id) }}" class="text-indigo-600 hover:underline">{{ $vm->physicalServer->hostname }}</a>
                @else
                    Unassigned
                @endif
                · IP: {{ $vm->ip_address ?? 'N/A' }} · Public IP: {{ $vm->public_ip ?? 'N/A' }}
            </p>
        </div>
        <x-badge :variant="$vm->status === 'running' ? 'success' : 'neutral'">{{ ucfirst($vm->status) }}</x-badge>
    </div>

    <x-card title="Virtual Machine Specifications">
        <dl class="grid gap-4 text-sm sm:grid-cols-3">
            <div><dt class="text-xs text-slate-500">Hypervisor</dt><dd class="font-medium">{{ $vm->hypervisor ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">CPU Cores</dt><dd class="font-medium">{{ $vm->cpu_cores }} vCPU</dd></div>
            <div><dt class="text-xs text-slate-500">RAM</dt><dd class="font-medium">{{ $vm->ram ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Storage</dt><dd class="font-medium">{{ $vm->storage ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Operating System</dt><dd class="font-medium">{{ $vm->operating_system ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Purpose</dt><dd class="font-medium">{{ $vm->purpose ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">VM Directory Location</dt><dd class="font-medium font-mono">{{ $vm->vm_directory ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Login Username</dt><dd class="font-medium font-mono">{{ $vm->login_username ?? '—' }}</dd></div>
            <div x-data="{ showPwd: false }">
                <dt class="text-xs text-slate-500">Login Password</dt>
                <dd class="font-medium font-mono flex items-center gap-2">
                    @if($vm->login_password)
                        <span x-show="!showPwd">••••••••</span>
                        <span x-show="showPwd" style="display: none;">{{ $vm->login_password }}</span>
                        <button @click="showPwd = !showPwd" type="button" class="text-xs text-indigo-600 hover:underline">
                            <span x-text="showPwd ? 'Hide' : 'Show'"></span>
                        </button>
                    @else
                        —
                    @endif
                </dd>
            </div>
        </dl>
    </x-card>
</div>
