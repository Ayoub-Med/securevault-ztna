<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_refuse_hors_local_sans_creer_ni_effacer_de_donnees(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('réservées à APP_ENV=local');

        (new DatabaseSeeder())->run();
    }

    public function test_seeder_local_cree_des_donnees_fictives_et_peut_etre_relance(): void
    {
        $this->app->detectEnvironment(fn () => 'local');
        Storage::fake('local');

        (new DatabaseSeeder())->run();
        (new DatabaseSeeder())->run();

        $this->assertSame(3, User::where('email', 'like', 'demo.%@securevault.test')->count());
        $this->assertSame(3, Document::count());
        $this->assertDatabaseHas('users', ['email' => 'demo.admin@securevault.test', 'role' => 'admin', 'status' => 'active']);
        $this->assertDatabaseHas('documents', ['confidentiality' => 'direction']);
        $this->assertDatabaseHas('documents', ['confidentiality' => 'confidentiel']);
        $this->assertDatabaseHas('documents', ['confidentiality' => 'public_interne']);
        $this->assertTrue(Storage::disk('local')->exists('documents/demo-demo-admin.txt'));
    }
}
