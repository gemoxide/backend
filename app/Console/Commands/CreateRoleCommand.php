<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Exception;
use App\Models\Role;
use App\Models\User;

class CreateRoleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'roles:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create roles for the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('Creating roles for the application...');
            $this->exec();
            $this->info('Roles created successfully');
            return Command::SUCCESS;
        } catch (Exception $e) {
            return Command::FAILURE;
            activity('commands[create-role]')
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
                    'type' => User::USER_TYPE_USER,
                    'guard_name' => 'api',
                ]
            );
        }
    }
}
