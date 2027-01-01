<?php

namespace Tests\Feature;

use App\Http\Middleware\CloudflareAccess;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccessPolicyTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $status = 'active'): User
    {
        $user = new User();
        $user->forceFill([
            'name' => ucfirst($role),
            'email' => $role.'@example.test',
            'role' => $role,
            'status' => $status,
        ])->save();

        return $user;
    }

    public function test_acces_securite_et_audit_selon_le_role(): void
    {
        $employee = $this->user('employe');
        $this->actingAs($employee)->withoutMiddleware(CloudflareAccess::class)
            ->get('/security')->assertForbidden();

        $manager = $this->user('manager');
        $this->actingAs($manager)->withoutMiddleware(CloudflareAccess::class)
            ->get('/security')->assertOk();
        $this->actingAs($manager)->get('/audit')->assertForbidden();

        $admin = $this->user('admin');
        $this->actingAs($admin)->get('/audit')->assertOk();
    }

    public function test_telechargement_respecte_les_niveaux_de_confidentialite(): void
    {
        Storage::fake('local');
        $owner = $this->user('admin');
        $document = new Document();
        $document->forceFill([
            'title' => 'Dossier confidentiel',
            'confidentiality' => 'confidentiel',
            'file_path' => 'documents/confidentiel.txt',
            'original_name' => 'confidentiel.txt',
            'owner_id' => $owner->id,
        ])->save();
        Storage::disk('local')->put($document->file_path, 'exemple');

        $employee = $this->user('employe');
        $this->actingAs($employee)->withoutMiddleware(CloudflareAccess::class)
            ->get(route('documents.download', $document))->assertForbidden();

        $manager = $this->user('manager');
        $this->actingAs($manager)->get(route('documents.download', $document))->assertOk();
    }
}
