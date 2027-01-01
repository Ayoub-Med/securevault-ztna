<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('Les données de démonstration sont réservées à APP_ENV=local.');
        }

        $users = [
            'demo.admin@securevault.test' => ['Administrateur démo', 'admin'],
            'demo.manager@securevault.test' => ['Manager démo', 'manager'],
            'demo.employe@securevault.test' => ['Employé démo', 'employe'],
        ];

        foreach ($users as $email => [$name, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill(['name' => $name, 'role' => $role, 'status' => 'active']);
            $user->save();

            $level = match ($role) {
                'admin' => 'direction',
                'manager' => 'confidentiel',
                default => 'public_interne',
            };
            $slug = str_replace('.', '-', explode('@', $email)[0]);
            $path = 'documents/demo-'.$slug.'.txt';
            Storage::disk('local')->put($path, "Document fictif SecureVault\nNiveau : {$level}\nCompte : {$email}\n");

            $document = Document::firstOrNew(['file_path' => $path]);
            $document->forceFill([
                'title' => 'Exemple '.$level,
                'description' => 'Fichier fictif créé uniquement pour la démonstration locale.',
                'category' => 'Démonstration',
                'confidentiality' => $level,
                'file_path' => $path,
                'original_name' => 'exemple-'.$level.'.txt',
                'mime_type' => 'text/plain',
                'size' => Storage::disk('local')->size($path),
                'owner_id' => $user->id,
            ])->save();
        }
    }
}
