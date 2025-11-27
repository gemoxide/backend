<?php

namespace App\Console\Commands\Admin;

use Illuminate\Console\Command;
use Exception;
use App\Models\Permission;
use App\Models\User;

class AddAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:add-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add admin permissions to the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('Adding admin permissions to the application...');
            $this->exec();
            $this->info('Admin permissions added successfully');
            return Command::SUCCESS;
        } catch (Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
            activity('commands[add-admin-permissions]')
                ->withProperties([
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                ])
                ->log($e->getMessage());
            return Command::FAILURE;
        }
    }

    private function exec(): void
    {
        foreach (Permission::ADMIN_PERMISSIONS as $permission => $name) {
            Permission::updateOrCreate(
                [
                    'name' => $permission,
                    'guard_name' => 'api',
                ],
                [
                    'type' => User::USER_TYPE_ADMIN,
                    'description' => $name,
                ]
            );
        }
    }
}
