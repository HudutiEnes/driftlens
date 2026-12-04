<?php

namespace Database\Seeders;

use App\Models\Resource;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $resources = [
            ['name' => 'Web Server', 'os' => 'debian-linux', 'provider' => 'AWS', 'region' => 'eu-central-1', 'cpu_cores' => 2, 'memory_mb' => 4096, 'storage_gb' => 50],
            ['name' => 'Database Server', 'os' => 'fedora-linux', 'provider' => 'AWS', 'region' => 'eu-west-1', 'cpu_cores' => 4, 'memory_mb' => 8192, 'storage_gb' => 200],
            ['name' => 'API Server', 'os' => 'ubuntu-linux', 'provider' => 'Azure', 'region' => 'westeurope', 'cpu_cores' => 4, 'memory_mb' => 8192, 'storage_gb' => 100],
            ['name' => 'Monitoring Server', 'os' => 'mint-linux', 'provider' => 'Hetzner', 'region' => 'fsn1', 'cpu_cores' => 2, 'memory_mb' => 4096, 'storage_gb' => 80],
            ['name' => 'Worker Node', 'os' => 'Pop-os', 'provider' => 'GCP', 'region' => 'eurpe-west-3', 'cpu_cores' => 8, 'memory_mb' => 16384, 'storage_gb' => 250],
        ];

        foreach ($resources as $resource) {
            Resource::firstOrCreate($resource);
        }

    }
}
