<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetupEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup email configuration for password reset feature';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up email configuration for password reset...');

        // Check if .env file exists
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            $this->error('.env file not found! Please create it first.');
            return 1;
        }

        // Read current .env content
        $envContent = File::get($envPath);

        // Email configuration
        $emailConfig = [
            'MAIL_MAILER=smtp',
            'MAIL_HOST=smtp.gmail.com',
            'MAIL_PORT=587',
            'MAIL_USERNAME=parfumebgone@gmail.com',
            'MAIL_PASSWORD=pbzvylxcrdsllxzz',
            'MAIL_ENCRYPTION=tls',
            'MAIL_FROM_ADDRESS=parfumebgone@gmail.com',
            'MAIL_FROM_NAME="Toko Parfum"'
        ];

        $this->info('Adding email configuration to .env file...');

        foreach ($emailConfig as $config) {
            $key = explode('=', $config)[0];

            if (str_contains($envContent, $key)) {
                // Update existing config
                $envContent = preg_replace(
                    "/^{$key}=.*/m",
                    $config,
                    $envContent
                );
                $this->line("Updated: {$key}");
            } else {
                // Add new config
                $envContent .= "\n{$config}";
                $this->line("Added: {$key}");
            }
        }

        // Write back to .env file
        File::put($envPath, $envContent);

        $this->info('Email configuration has been added to .env file!');
        $this->info('');
        $this->info('Next steps:');
        $this->info('1. Make sure 2FA is enabled on your Gmail account');
        $this->info('2. Verify the app password is correct');
        $this->info('3. Test the forgot password feature');
        $this->info('');
        $this->info('You can now use the forgot password feature at: /forgot-password');

        return 0;
    }
}
