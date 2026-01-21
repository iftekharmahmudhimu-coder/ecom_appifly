<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PermissionService;

class SyncPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:sync';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Sync permissions from all controllers to the database';

    /**
     * Execute the console command.
     */
    public function handle(PermissionService $permissionService)
    {
        $this->info('Scanning controllers for permissions...');

        try {
            $extracted = $permissionService->extractPermissionsFromControllers();

            $this->info('Found ' . count($extracted) . ' permissions in controllers');

            $permissionService->syncPermissionsToDatabase();

            $this->info('Permissions synchronized successfully!');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
