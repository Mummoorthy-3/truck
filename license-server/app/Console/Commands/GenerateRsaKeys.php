<?php

namespace App\Console\Commands;

use App\Services\LicenseService;
use Illuminate\Console\Command;

class GenerateRsaKeys extends Command
{
    protected $signature = 'license:generate-keys {--force : Overwrite existing keys}';
    protected $description = 'Generate RSA-4096 key pair for MoMo Truck license signing';

    public function __construct(private LicenseService $licenseService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        if ($this->licenseService->keysExist() && !$this->option('force')) {
            $this->error('RSA keys already exist. Use --force to overwrite.');
            return self::FAILURE;
        }

        $this->info('Generating RSA-4096 key pair (this may take a moment)...');

        $this->licenseService->generateKeys();

        $this->info('✓ Private key: ' . storage_path('keys/private.pem'));
        $this->info('✓ Public key:  ' . storage_path('keys/public.pem'));
        $this->newLine();
        $this->warn('IMPORTANT: Keep private.pem secret and backed up securely.');
        $this->warn('Copy public.pem into the Electron desktop-client/resources/ folder.');

        return self::SUCCESS;
    }
}
