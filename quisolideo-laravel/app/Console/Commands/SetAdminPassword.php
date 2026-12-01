<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetAdminPassword extends Command
{
    protected $signature = 'admin:password {email=admin@quisolideo.com}';

    protected $description = "Définit le mot de passe d'un compte administrateur";

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! str_contains((string) $user->role, 'admin')) {
            $this->error("Aucun compte administrateur n'utilise l'adresse {$email}.");

            return self::FAILURE;
        }

        $password = (string) $this->secret('Nouveau mot de passe (12 caractères minimum)');

        if (mb_strlen($password) < 12) {
            $this->error('Le mot de passe doit contenir au moins 12 caractères.');

            return self::FAILURE;
        }

        if ($password !== (string) $this->secret('Confirmez le mot de passe')) {
            $this->error('Les deux saisies ne correspondent pas.');

            return self::FAILURE;
        }

        $user->password = $password;
        $user->save();

        $this->info("Mot de passe mis à jour pour {$email}.");

        return self::SUCCESS;
    }
}
