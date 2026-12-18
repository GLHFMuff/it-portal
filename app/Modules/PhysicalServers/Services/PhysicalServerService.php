<?php

namespace App\Modules\PhysicalServers\Services;

use App\Models\User;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use App\Modules\PhysicalServers\Models\PhysicalServer;
use Illuminate\Support\Facades\DB;

class PhysicalServerService
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function create(array $data, User $actor): PhysicalServer
    {
        return DB::transaction(function () use ($data, $actor): PhysicalServer {
            $server = PhysicalServer::create($data);

            $this->logger->log(
                'physical_servers',
                'created',
                "Added physical server {$server->hostname} ({$server->asset_code})",
                subject: $server,
                actorId: $actor->id
            );

            return $server;
        });
    }

    public function update(PhysicalServer $server, array $data, User $actor): PhysicalServer
    {
        return DB::transaction(function () use ($server, $data, $actor): PhysicalServer {
            $server->update($data);

            $this->logger->log(
                'physical_servers',
                'updated',
                "Updated physical server {$server->hostname}",
                subject: $server,
                properties: ['status' => $server->status],
                actorId: $actor->id
            );

            return $server;
        });
    }

    public function delete(PhysicalServer $server, User $actor): void
    {
        DB::transaction(function () use ($server, $actor): void {
            $hostname = $server->hostname;
            $server->delete();

            $this->logger->log(
                'physical_servers',
                'deleted',
                "Archived physical server {$hostname}",
                subject: $server,
                actorId: $actor->id
            );
        });
    }

    public function getStatistics(): array
    {
        $counts = PhysicalServer::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'total' => (int) $counts->sum(),
            'active' => (int) ($counts['active'] ?? 0),
            'maintenance' => (int) ($counts['maintenance'] ?? 0),
            'offline' => (int) ($counts['offline'] ?? 0),
            'total_vms' => \App\Modules\VirtualMachines\Models\VirtualMachine::query()->count(),
        ];
    }
}
