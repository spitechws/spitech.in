<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:reset-password';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset admin password to admin123';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::where('email', 'superadmin@admin.com')->first();

        if (!$user) {
            $this->error('❌ Admin user not found!');
            return 1;
        }

        // Update password
        $user->password = Hash::make('admin123');
        $user->save();

        $this->info('✅ Admin password reset successfully!');
        $this->info('📧 Email: superadmin@admin.com');
        $this->info('🔑 Password: admin123');
        
        return 0;
    }
}
