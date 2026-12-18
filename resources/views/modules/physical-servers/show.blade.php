<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('servers.index') }}" class="text-xs text-indigo-600 hover:underline">&larr; Back to Physical Servers</a>
            <h1 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">{{ $server->hostname }}</h1>
            <p class="text-xs text-slate-500">Asset: {{ $server->asset_code }} · IP: {{ $server->ip_address ?? 'N/A' }} · Public IP: {{ $server->public_ip ?? 'N/A' }}</p>
        </div>
        <x-badge :variant="$server->status === 'active' ? 'success' : 'warning'">{{ ucfirst($server->status) }}</x-badge>
    </div>

    <x-card title="Hardware & OS Specifications">
        <dl class="grid gap-4 text-sm sm:grid-cols-3">
            <div><dt class="text-xs text-slate-500">Manufacturer / Model</dt><dd class="font-medium">{{ trim($server->manufacturer.' '.$server->model) ?: '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Serial Number</dt><dd class="font-medium font-mono">{{ $server->serial_number ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Location</dt><dd class="font-medium">{{ $server->location ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Processor</dt><dd class="font-medium">{{ $server->processor ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">RAM</dt><dd class="font-medium">{{ $server->ram ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Storage</dt><dd class="font-medium">{{ $server->storage ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Operating System</dt><dd class="font-medium">{{ $server->operating_system ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Login Username</dt><dd class="font-medium font-mono">{{ $server->login_username ?? '—' }}</dd></div>
            <div x-data="{ showPwd: false }">
                <dt class="text-xs text-slate-500">Login Password</dt>
                <dd class="font-medium font-mono flex items-center gap-2">
                    @if($server->login_password)
                        <span x-show="!showPwd">••••••••</span>
                        <span x-show="showPwd" style="display: none;">{{ $server->login_password }}</span>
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

    <x-card title="Hosted Virtual Machines" :subtitle="$server->virtualMachines->count().' virtual machine(s) assigned'">
        <x-slot:actions>
            <a href="{{ route('vms.index', ['hostFilter' => $server->id]) }}"
               class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                Open in VMs &rarr;
            </a>
        </x-slot:actions>
        @if($server->virtualMachines->isEmpty())
            <x-empty-state title="No virtual machines" description="No VMs are currently assigned to this physical host." />
        @else
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($server->virtualMachines as $vm)
                    <div class="flex items-center justify-between py-2.5 text-sm">
                        <div>
                            <a href="{{ route('vms.show', $vm->id) }}" class="font-medium text-indigo-600 hover:underline">{{ $vm->vm_name }}</a>
                            <span class="ml-2 text-xs text-slate-500">{{ $vm->ip_address ?? 'No IP' }} · {{ $vm->cpu_cores }} vCPU · {{ $vm->ram ?? '—' }}</span>
                        </div>
                        <x-badge :variant="$vm->status === 'running' ? 'success' : 'neutral'">{{ ucfirst($vm->status) }}</x-badge>
                    </div>
                @endforeach
            </div>
        @endif
    </x-card>
</div>
