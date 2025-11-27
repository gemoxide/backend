<?php

namespace App\Console\Commands\Admin;

use Illuminate\Console\Command;
use Exception;
use App\Models\Role;
use App\Models\User;

class AddAdminRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:add-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add admin roles to the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('Adding admin roles to the application...');
            $this->exec();
            $this->info('Admin roles added successfully');
            return Command::SUCCESS;
        } catch (Exception $e) {
            activity('commands[add-admin-roles]')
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
        foreach (Role::USER_ROLES as $role) {
            Role::updateOrCreate(
                [
                    'name' => $role,
                    'guard_name' => 'api',
                ],
                [
                    'name' => $role,
                    'type' => User::USER_TYPE_ADMIN,
                    'guard_name' => 'api',
                ]
            );
        }
    }
}
