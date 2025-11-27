<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Exception;
use App\Models\Permission;
use App\Models\User;

class CreatePermissionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create permissions for the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('Creating permissions for the application...');
            $this->exec();
            $this->info('Permissions created successfully');
            return Command::SUCCESS;
        } catch (Exception $e) {
            activity('commands[create-permissions]')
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

        foreach (Permission::USER_PERMISSIONS as $permission => $name) {
            Permission::updateOrCreate(
                [
                    'name' => $permission,
                    'guard_name' => 'api',
                ],
                [
                    'type' => User::USER_TYPE_USER,
                    'description' => $name,
                ]
            );
        }
    }
}
