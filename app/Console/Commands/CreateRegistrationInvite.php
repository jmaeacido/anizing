<?php

namespace App\Console\Commands;

use App\Models\RegistrationInvite;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('anizing:invite {email? : Restrict the invitation to this email} {--hours=72 : Hours until the invitation expires}')]
#[Description('Create a single-use registration invitation')]
class CreateRegistrationInvite extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $hours = max(1, (int) $this->option('hours'));
        $token = Str::random(48);
        RegistrationInvite::create([
            'email' => $this->argument('email'),
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addHours($hours),
        ]);
        $this->info(route('register', ['token' => $token]));
        $this->line("Expires in {$hours} hours and can be used once.");

        return self::SUCCESS;
    }
}
